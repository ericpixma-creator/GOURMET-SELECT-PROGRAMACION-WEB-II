# GOURMET SELECT — Evaluación Final Programación Web II

Tienda gourmet académica construida con HTML, CSS, Bootstrap, JavaScript, PHP 8+ y MySQL 8/MariaDB.

## Instalación local con XAMPP
1. Inicia **Apache** y **MySQL** en XAMPP.
2. Copia la carpeta `GOURMET_FINAL` a `C:\xampp\htdocs\GOURMET_FINAL`.
3. Abre `http://localhost/phpmyadmin/`, entra en **Importar** e importa `database.sql` (crea GOURMET y tablas de ejemplo).
4. Revisa en `config.php` el usuario, contraseña, puerto y host de MySQL. El ejemplo usa `root` sin clave **únicamente en una instalación XAMPP local de laboratorio**.
5. Abre `http://localhost/GOURMET_FINAL/index.php`.
6. Crea un usuario con el formulario **Registrarse**, inicia sesión, agrega productos al carrito, modifica cantidades, elimina productos y registra un pedido.
7. Para demostrar el formulario de administración de productos, en phpMyAdmin ejecuta, cambiando el email por el de tu cuenta de prueba: `UPDATE USUARIOS SET rol='admin' WHERE email='tu-correo-de-prueba@example.com';` Cierra sesión y vuelve a ingresar; aparecerá el formulario de productos.

## Funcionalidades
- Registro de cuentas con `password_hash`, login con `password_verify` y sesiones PHP.
- Bootstrap y diseño responsive, validaciones JS en tiempo real y validaciones PHP autoritativas.
- Consultas PDO parametrizadas, token CSRF, escape HTML, regeneración de ID de sesión.
- CRUD de carrito (agregar, consultar, actualizar, eliminar), persistido en MySQL y asociado al usuario autenticado.
- Pedidos y detalles en transacción, comprobación de inventario y disminución de stock.
- Seguimiento de estado de pedido (estado inicial: `Registrado`; no incluye gestión administrativa de envíos ni pasarela de pago).

## Evidencias auténticas para la entrega
- Captura 1: `database.sql` y tablas GOURMET desde phpMyAdmin.
- Captura 2: portada/catálogo responsive en navegador.
- Captura 3: registro de cuenta e inicio de sesión (usar datos ficticios; **nunca mostrar contraseñas**).
- Captura 4: control de contraseña en JS/DevTools.
- Captura 5: carrito con productos y cantidades; otro estado tras actualizar y eliminar.
- Captura 6: confirmación de pedido y fila en PEDIDOS/PEDIDO_DETALLE.
- Captura 7: vista de productos para rol `admin` y producto recién creado.
- Captura 8: GitHub repo público con todos los archivos en `main`, después de subirlos tú y verificar que no haya credenciales.

## Seguridad y limitaciones
Prototipo académico sin cobro real y sin integración de transportistas. El inventario se valida de nuevo al confirmar el pedido. Para producción se requieren HTTPS, controles de acceso completos, autenticación con MFA, rate limit, auditoría, migraciones de base de datos, secretos en variables de entorno, pruebas automatizadas, políticas de privacidad y pasarela de pago certificada.
