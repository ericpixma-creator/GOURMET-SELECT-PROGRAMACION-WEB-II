<?php
declare(strict_types=1);
require_once __DIR__.'/functions.php';
if ($_SERVER['REQUEST_METHOD']!=='POST') {http_response_code(405);exit('Método no permitido');}
requireCsrf();
$action=(string)($_POST['action']??'');
try {
 switch ($action) {
 case 'register':
   $nombre=trim((string)($_POST['nombre']??'')); $email=strtolower(trim((string)($_POST['email']??'')));
   $pass=(string)($_POST['password']??''); $dir=trim((string)($_POST['direccion']??'')); $fono=trim((string)($_POST['telefono']??''));
   if (mb_strlen($nombre)<2 || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($pass)<10 || !preg_match('/[A-Z]/',$pass) || !preg_match('/[a-z]/',$pass) || !preg_match('/[0-9]/',$pass) || $dir==='' || $fono==='') throw new RuntimeException('Revisa nombre, email, dirección, teléfono y contraseña (10+ caracteres, mayúscula, minúscula y número).');
   $q=db()->prepare('INSERT INTO USUARIOS(nombre,email,contrasena,direccion,telefono) VALUES(?,?,?,?,?)');
   $q->execute([$nombre,$email,password_hash($pass,PASSWORD_DEFAULT),$dir,$fono]);
   flash('Cuenta registrada. Ahora puedes iniciar sesión.');go('#ingresar');
 case 'login':
   $email=strtolower(trim((string)($_POST['email']??''))); $pw=(string)($_POST['password']??'');
   $q=db()->prepare('SELECT * FROM USUARIOS WHERE email=?');$q->execute([$email]);$u=$q->fetch();
   if (!$u || !password_verify($pw,$u['contrasena'])) throw new RuntimeException('Credenciales incorrectas.');
   session_regenerate_id(true);$_SESSION['user']=['id'=>(int)$u['ID'],'nombre'=>$u['nombre'],'rol'=>$u['rol']];
   flash('Sesión iniciada correctamente.');go();
 case 'logout':
   $_SESSION=[];session_regenerate_id(true);flash('Sesión cerrada.');go();
 case 'product':
   requireLogin();if(currentUser()['rol']!=='admin') throw new RuntimeException('Solo el administrador puede registrar productos.');
   $n=trim((string)($_POST['nombre']??''));$d=trim((string)($_POST['descripcion']??''));$c=(string)($_POST['categoria']??'');
   $p=filter_var($_POST['precio']??null,FILTER_VALIDATE_FLOAT);$s=filter_var($_POST['inventario']??null,FILTER_VALIDATE_INT);
   if($n==='' || !in_array($c,['Vinos','Quesos','Chocolates'],true) || $p===false || $p<0 || $s===false || $s<0) throw new RuntimeException('Datos de producto inválidos.');
   $q=db()->prepare('INSERT INTO PRODUCTOS(nombre,descripcion,categoria,precio,inventario) VALUES(?,?,?,?,?)');$q->execute([$n,$d,$c,$p,$s]);flash('Producto registrado.');go('#catalogo');
 case 'add':case 'update':case 'remove':
   requireLogin();$id=filter_var($_POST['producto_id']??null,FILTER_VALIDATE_INT);
   if(!$id || $id<1)throw new RuntimeException('Producto inválido.');
   $uid=currentUser()['id'];
   if($action==='remove'){ $q=db()->prepare('DELETE FROM CARRITO WHERE usuario_id=? AND producto_id=?');$q->execute([$uid,$id]);flash('Producto eliminado.');go('#carrito'); }
   $cantidad=qty($_POST['cantidad']??null);if($cantidad===null)throw new RuntimeException('Cantidad inválida.');
   $pdo=db();$pdo->beginTransaction();
   try {
     $q=$pdo->prepare('SELECT precio,inventario FROM PRODUCTOS WHERE ID=? FOR UPDATE');$q->execute([$id]);$pr=$q->fetch();
     if(!$pr)throw new RuntimeException('Producto inexistente.');
     $q=$pdo->prepare('SELECT cantidad FROM CARRITO WHERE usuario_id=? AND producto_id=? FOR UPDATE');$q->execute([$uid,$id]);$old=$q->fetch();
     $cantidadFinal=$action==='add' ? ($cantidad+(int)($old['cantidad']??0)) : $cantidad;
     if($cantidadFinal>$pr['inventario'])throw new RuntimeException('Cantidad superior al inventario disponible.');
     $q=$pdo->prepare('INSERT INTO CARRITO(usuario_id,producto_id,cantidad,monto_total) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE cantidad=VALUES(cantidad), monto_total=VALUES(monto_total)');
     $q->execute([$uid,$id,$cantidadFinal,(float)$pr['precio']*$cantidadFinal]);$pdo->commit();
   } catch(Throwable $ex){$pdo->rollBack();throw $ex;}
   flash('Carrito actualizado.');go('#carrito');
 case 'checkout':
   requireLogin();$uid=currentUser()['id'];$pdo=db();$pdo->beginTransaction();
   try {
     $q=$pdo->prepare('SELECT C.producto_id,C.cantidad,P.nombre,P.precio,P.inventario FROM CARRITO C JOIN PRODUCTOS P ON P.ID=C.producto_id WHERE C.usuario_id=? ORDER BY C.producto_id FOR UPDATE');
     $q->execute([$uid]);$items=$q->fetchAll();if(!$items)throw new RuntimeException('El carrito está vacío.');
     $q=$pdo->prepare('SELECT direccion FROM USUARIOS WHERE ID=?');$q->execute([$uid]);$direccion=$q->fetchColumn();
     $total=0;foreach($items as $it){if((int)$it['inventario']<(int)$it['cantidad'])throw new RuntimeException('Inventario insuficiente para '.$it['nombre']);$total+=(float)$it['precio']*(int)$it['cantidad'];}
     $q=$pdo->prepare('INSERT INTO PEDIDOS(usuario_id,direccion_envio,monto_total) VALUES (?,?,?)');$q->execute([$uid,$direccion,$total]);$pedido=(int)$pdo->lastInsertId();
     $detail=$pdo->prepare('INSERT INTO PEDIDO_DETALLE(pedido_id,producto_id,cantidad,precio_unitario) VALUES (?,?,?,?)');
     $stock=$pdo->prepare('UPDATE PRODUCTOS SET inventario=inventario-? WHERE ID=? AND inventario>=?');
     foreach($items as $it){$detail->execute([$pedido,$it['producto_id'],$it['cantidad'],$it['precio']]);$stock->execute([$it['cantidad'],$it['producto_id'],$it['cantidad']]);if($stock->rowCount()!==1)throw new RuntimeException('El inventario cambió. Intenta nuevamente.');}
     $q=$pdo->prepare('DELETE FROM CARRITO WHERE usuario_id=?');$q->execute([$uid]);$pdo->commit();
   }catch(Throwable $ex){$pdo->rollBack();throw $ex;}
   flash('Pedido #'.$pedido.' registrado. No se ha efectuado un pago en línea.');go('#pedidos');
 default:throw new RuntimeException('Acción no reconocida.');
 }
} catch(PDOException $ex) {
 error_log($ex->getMessage());flash($ex->getCode()==='23000'?'Ese email ya está registrado.':'Error de base de datos. Revisa la configuración.','danger');go();
} catch(Throwable $ex){flash($ex->getMessage(),'danger');go();}
