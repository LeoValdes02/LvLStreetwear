# LeVeL Streetwear

## Registro de pedidos simulado

Antes de importar `sql/002_registro_pedidos.sql`, comprueba en phpMyAdmin `SHOW CREATE TABLE productos`, `SHOW CREATE TABLE variantes` y que las tablas `level_pedidos` y `level_pedido_lineas` no existan con otra estructura. La migración crea estas tablas sin modificar `producto_pedido`; para comprobar si ya se aplicó usa `SHOW CREATE TABLE level_pedidos` y `SHOW CREATE TABLE level_pedido_lineas`. No ejecutes el SQL sin hacer antes una copia de seguridad y comprobar compatibilidad.

La copia de trabajo está en `D:\2DAW2026\Clases_Ares\angular_php\level-streetwear`; Apache sirve `C:\xampp\htdocs\level-streetwear`. Sincroniza allí `server/rest/registrar-pedido.php` y la migración necesaria, conservando el `server/conexion/config.local.php` de destino. Angular se ejecuta desde la copia de trabajo. Tras importar la migración y arrancar Apache/MySQL, añade variantes al carrito, entra en «Realizar pedido», rellena los datos ficticios y confirma. Verifica el identificador, las líneas, el stock y el carrito. El pago es simulado: no introduzcas datos reales; solo se almacenan cuatro dígitos.

Catálogo de ropa con Angular, API PHP/PDO y MySQL. Conserva los componentes originales `libros`, `libro-detalles`, `carrito` y `ServicioTienda`, aunque ahora representan productos y variantes de ropa.

## Arranque en XAMPP

1. Copia esta carpeta completa a `C:\xampp\htdocs\level-streetwear`.
2. Inicia Apache y MySQL desde el panel de XAMPP.
3. En phpMyAdmin importa `sql/001_level_streetwear.sql`. El script crea la base `level_streetwear`, no ejecuta `DROP DATABASE` ni borra tablas.
4. Copia `server/conexion/config.example.php` como `server/conexion/config.local.php`.
5. Ajusta el DSN, usuario y clave en `config.local.php` si tu instalación no usa los valores habituales de XAMPP. Este archivo está ignorado por Git.
6. Desde la raíz del proyecto ejecuta `npm ci` y después `npm start`.
7. Abre `http://localhost:4200`. El proxy reenvía `/server/...` a `http://localhost/level-streetwear/server/...` sin reescribir ni quitar `/server`.

Con Apache en marcha se pueden comprobar estas direcciones:

- `http://localhost/level-streetwear/server/rest/obtener-productos.php`
- `http://localhost/level-streetwear/server/rest/obtener-producto.php?id=1`
- `http://localhost/level-streetwear/server/admin/index.php`

## Comandos de desarrollo

```bash
npm ci
npm start
npm run build
npm test -- --watch=false
```

Para revisar sintaxis PHP con XAMPP:

```powershell
C:\xampp\php\php.exe -l server\conexion\conexion.php
C:\xampp\php\php.exe -l server\rest\obtener-productos.php
C:\xampp\php\php.exe -l server\rest\obtener-producto.php
C:\xampp\php\php.exe -l server\rest\obtener-productos-carrito.php
C:\xampp\php\php.exe -l server\admin\index.php
```

Las pruebas unitarias de Angular no requieren Apache ni MySQL. En cambio, la carga real del catálogo, el carrito de sesión, las imágenes del panel y las rutas PHP requieren Apache, PHP, MySQL y una `config.local.php` válida.

## Administración

El panel está en `/server/admin/index.php`. Las altas y ediciones se procesan con PDO, POST y token CSRF. Un producto desactivado se conserva en la base de datos con `activo = 0` y deja de aparecer en el catálogo. Las imágenes aceptan JPG, PNG o WebP de hasta 2 MB; si falla una imagen nueva, la ruta anterior no se reemplaza.
