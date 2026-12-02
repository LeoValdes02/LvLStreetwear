CREATE DATABASE IF NOT EXISTS level_streetwear CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE level_streetwear;

CREATE TABLE IF NOT EXISTS productos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  sku VARCHAR(40) NOT NULL UNIQUE,
  nombre VARCHAR(160) NOT NULL,
  descripcion TEXT NOT NULL,
  categoria ENUM('camisetas', 'sudaderas', 'pantalones', 'accesorios') NOT NULL,
  marca VARCHAR(80) NOT NULL,
  precio DECIMAL(10,2) NOT NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  fecha_alta TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  imagen_principal VARCHAR(255) NULL,
  CONSTRAINT chk_producto_precio CHECK (precio >= 0),
  INDEX idx_productos_activo_categoria (activo, categoria)
);

CREATE TABLE IF NOT EXISTS variantes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  producto_id INT UNSIGNED NOT NULL,
  talla VARCHAR(12) NOT NULL,
  color VARCHAR(40) NOT NULL,
  stock INT UNSIGNED NOT NULL DEFAULT 0,
  UNIQUE KEY uq_variante_producto_talla_color (producto_id, talla, color),
  INDEX idx_variantes_producto (producto_id),
  CONSTRAINT fk_variante_producto FOREIGN KEY (producto_id) REFERENCES productos(id),
  CONSTRAINT chk_variante_stock CHECK (stock >= 0)
);

INSERT INTO productos (sku, nombre, descripcion, categoria, marca, precio, imagen_principal) VALUES
  ('LVL-D001-HOOD', 'Hoodie Core 001', 'Sudadera pesada de algodón para el primer drop.', 'sudaderas', 'LeVeL', 69.90, '/server/imagenes/31.jpg'),
  ('LVL-D001-TEE', 'Logo Tee 001', 'Camiseta de gramaje medio con identidad LeVeL.', 'camisetas', 'LeVeL', 29.90, '/server/imagenes/31.jpg'),
  ('LVL-D001-CAP', 'Cap Signal 001', 'Gorra ajustable para completar el DROP 001.', 'accesorios', 'LeVeL', 24.90, '/server/imagenes/31.jpg')
ON DUPLICATE KEY UPDATE
  nombre = VALUES(nombre), descripcion = VALUES(descripcion), categoria = VALUES(categoria),
  marca = VALUES(marca), precio = VALUES(precio), imagen_principal = VALUES(imagen_principal);

INSERT INTO variantes (producto_id, talla, color, stock) SELECT id, 'M', 'Negro', 5 FROM productos WHERE sku = 'LVL-D001-HOOD' ON DUPLICATE KEY UPDATE stock = VALUES(stock);
INSERT INTO variantes (producto_id, talla, color, stock) SELECT id, 'L', 'Negro', 2 FROM productos WHERE sku = 'LVL-D001-HOOD' ON DUPLICATE KEY UPDATE stock = VALUES(stock);
INSERT INTO variantes (producto_id, talla, color, stock) SELECT id, 'XL', 'Gris', 3 FROM productos WHERE sku = 'LVL-D001-HOOD' ON DUPLICATE KEY UPDATE stock = VALUES(stock);
INSERT INTO variantes (producto_id, talla, color, stock) SELECT id, 'S', 'Blanco', 4 FROM productos WHERE sku = 'LVL-D001-TEE' ON DUPLICATE KEY UPDATE stock = VALUES(stock);
INSERT INTO variantes (producto_id, talla, color, stock) SELECT id, 'M', 'Blanco', 8 FROM productos WHERE sku = 'LVL-D001-TEE' ON DUPLICATE KEY UPDATE stock = VALUES(stock);
INSERT INTO variantes (producto_id, talla, color, stock) SELECT id, 'L', 'Negro', 0 FROM productos WHERE sku = 'LVL-D001-TEE' ON DUPLICATE KEY UPDATE stock = VALUES(stock);
INSERT INTO variantes (producto_id, talla, color, stock) SELECT id, 'Única', 'Negro', 6 FROM productos WHERE sku = 'LVL-D001-CAP' ON DUPLICATE KEY UPDATE stock = VALUES(stock);
