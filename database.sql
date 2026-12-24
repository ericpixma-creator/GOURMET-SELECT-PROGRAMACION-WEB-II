CREATE DATABASE IF NOT EXISTS GOURMET CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE GOURMET;
CREATE TABLE IF NOT EXISTS USUARIOS (
 ID INT AUTO_INCREMENT PRIMARY KEY, nombre VARCHAR(100) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE, contrasena VARCHAR(255) NOT NULL,
 direccion VARCHAR(255) NOT NULL, telefono VARCHAR(25) NOT NULL,
 rol ENUM('cliente','admin') NOT NULL DEFAULT 'cliente', creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS PRODUCTOS (
 ID INT AUTO_INCREMENT PRIMARY KEY, nombre VARCHAR(120) NOT NULL,
 descripcion TEXT, categoria ENUM('Vinos','Quesos','Chocolates') NOT NULL,
 precio DECIMAL(12,2) NOT NULL, inventario INT NOT NULL,
 creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT chk_precio CHECK (precio >= 0), CONSTRAINT chk_inventario CHECK (inventario >= 0)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS CARRITO (
 ID INT AUTO_INCREMENT PRIMARY KEY, usuario_id INT NOT NULL, producto_id INT NOT NULL,
 cantidad INT NOT NULL, monto_total DECIMAL(12,2) NOT NULL,
 UNIQUE KEY uk_usuario_producto(usuario_id,producto_id),
 FOREIGN KEY (usuario_id) REFERENCES USUARIOS(ID) ON DELETE CASCADE,
 FOREIGN KEY (producto_id) REFERENCES PRODUCTOS(ID) ON DELETE CASCADE,
 CONSTRAINT chk_cantidad CHECK (cantidad > 0)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS PEDIDOS (
 ID INT AUTO_INCREMENT PRIMARY KEY, usuario_id INT NOT NULL, direccion_envio VARCHAR(255) NOT NULL,
 monto_total DECIMAL(12,2) NOT NULL, estado ENUM('Registrado','Preparando','Enviado','Entregado') NOT NULL DEFAULT 'Registrado',
 creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (usuario_id) REFERENCES USUARIOS(ID)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS PEDIDO_DETALLE (
 ID INT AUTO_INCREMENT PRIMARY KEY, pedido_id INT NOT NULL, producto_id INT NOT NULL,
 cantidad INT NOT NULL, precio_unitario DECIMAL(12,2) NOT NULL,
 FOREIGN KEY (pedido_id) REFERENCES PEDIDOS(ID) ON DELETE CASCADE,
 FOREIGN KEY (producto_id) REFERENCES PRODUCTOS(ID)
) ENGINE=InnoDB;
INSERT INTO PRODUCTOS (nombre,descripcion,categoria,precio,inventario) VALUES
('Vino reserva Cabernet Sauvignon','Botella de 750 ml.','Vinos',10990,15),
('Queso de cabra artesanal','Formato de 250 gramos.','Quesos',6990,20),
('Chocolate amargo 70%','Tableta de 100 gramos.','Chocolates',4590,30);
