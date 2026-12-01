CREATE DATABASE IF NOT EXISTS level_streetwear CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE level_streetwear;

CREATE TABLE IF NOT EXISTS productos (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, sku VARCHAR(40) NOT NULL UNIQUE, nombre VARCHAR(160) NOT NULL,
 descripcion TEXT NOT NULL, categoria ENUM('camisetas','sudaderas','pantalones','accesorios') NOT NULL,
 marca VARCHAR(80) NOT NULL, precio DECIMAL(10,2) NOT NULL, activo TINYINT(1) NOT NULL DEFAULT 1,
 fecha_alta TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, imagen_principal VARCHAR(255) NULL,
 CHECK (precio >= 0), INDEX idx_productos_activo_categoria (activo,categoria)
);
CREATE TABLE IF NOT EXISTS variantes (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, producto_id INT UNSIGNED NOT NULL, talla VARCHAR(12) NOT NULL,
 color VARCHAR(40) NOT NULL, stock INT UNSIGNED NOT NULL DEFAULT 0, UNIQUE KEY uq_variante (producto_id,talla,color),
 CONSTRAINT fk_variante_producto FOREIGN KEY (producto_id) REFERENCES productos(id), CHECK (stock >= 0)
);
INSERT INTO productos (sku,nombre,descripcion,categoria,marca,precio,imagen_principal) VALUES
 ('LVL-D001-HOOD','Hoodie Core 001','Sudadera pesada de algodón para el primer drop.','sudaderas','LeVeL',69.90,'/server/imagenes/hoodie-core-001.jpg'),
 ('LVL-D001-TEE','Logo Tee 001','Camiseta de gramaje medio con identidad LeVeL.','camisetas','LeVeL',29.90,'/server/imagenes/logo-tee-001.jpg')
 ON DUPLICATE KEY UPDATE nombre=VALUES(nombre);
INSERT INTO variantes (producto_id,talla,color,stock) SELECT id,'M','Negro',5 FROM productos WHERE sku='LVL-D001-HOOD' AND NOT EXISTS (SELECT 1 FROM variantes v WHERE v.producto_id=productos.id AND v.talla='M' AND v.color='Negro');
INSERT INTO variantes (producto_id,talla,color,stock) SELECT id,'L','Negro',2 FROM productos WHERE sku='LVL-D001-HOOD' AND NOT EXISTS (SELECT 1 FROM variantes v WHERE v.producto_id=productos.id AND v.talla='L' AND v.color='Negro');
INSERT INTO variantes (producto_id,talla,color,stock) SELECT id,'M','Blanco',8 FROM productos WHERE sku='LVL-D001-TEE' AND NOT EXISTS (SELECT 1 FROM variantes v WHERE v.producto_id=productos.id AND v.talla='M' AND v.color='Blanco');
INSERT INTO variantes (producto_id,talla,color,stock) SELECT id,'L','Blanco',0 FROM productos WHERE sku='LVL-D001-TEE' AND NOT EXISTS (SELECT 1 FROM variantes v WHERE v.producto_id=productos.id AND v.talla='L' AND v.color='Blanco');
