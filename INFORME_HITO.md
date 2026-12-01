# Informe hito vertical LeVeL Streetwear

## 1. SQL y arranque

El esquema reproducible está en `sql/001_level_streetwear.sql`. Crea `level_streetwear`, las tablas `productos` y `variantes`, claves/índices, dos prendas y cuatro variantes (incluida una agotada). Crear fuera de Git `server/conexion/config.local.php` a partir de `server/conexion/config.example.php`, con una cuenta limitada a esta BD.

Arranque previsto en XAMPP: copiar esta carpeta a `C:/xampp/htdocs/level-streetwear`, arrancar Apache y MySQL, importar el SQL, crear la configuración local y ejecutar `npm ci` y `npm start`. El proxy usa `/server/` contra `http://localhost/level-streetwear/server/`.

## 2. Cambios

- Router y bootstrap Angular: ruta de entrada, ficha `/producto/:id`, `provideHttpClient`, navegación LeVeL y eliminación de navegación que pisaba URLs.
- Catálogo: modelos de prenda/variante, filtro de categoría, estados carga/error/vacío, imagen y disponibilidad.
- API: listado/ficha de activos, JSON estable, 404 para ID inexistente; carrito de sesión con clave propia, validación de IDs/cantidades/stock, actualización, retirada y vaciado.
- Panel: menú LeVeL y retirada del enlace de pedidos inexistente. La administración completa de alta/edición/CSRF/subida queda pendiente de la disponibilidad de PHP y de adaptar los formularios existentes.
- Configuración: conexión solo a `level_streetwear`, PDO MySQL y RedBean congelado; credenciales fuera de Git.

## 3. Decisiones

Se mantienen los nombres de componentes del profesor (`libros`, `libro-detalles`, `ServicioTienda`) para minimizar la reescritura. La variante es la unidad del carrito; Angular nunca envía precios. No se toca `src.zip` ni la copia original.

## 4. Pruebas

| Comando | Resultado | Estado |
|---|---|---|
| `node --version`, `npm --version`, `npx ng version` | Node 26.13.0, npm 11.20.0, Angular/CLI 22.3.0 | OK |
| `npm run build` | Application bundle generation complete | OK |
| `npm test -- --watch=false` | 6 ficheros, 7 tests, todos pasan | OK |
| `php -l` en PHP modificado | `php` no está en PATH | BLOQUEADA |
| XAMPP `C:/xampp/php/php.exe`, MySQL y Apache | no existen en esas rutas | BLOQUEADA |
| Integración BD, catálogo, panel y carrito real | requiere XAMPP/PHP/MySQL y `config.local.php` | BLOQUEADA |
| Git | solo `git status`, `git branch`, `git log`; sin escritura | OK |

## 5. Pendientes y bloqueos

Configurar XAMPP real y ejecutar el SQL. Después completar el panel con POST+CSRF, alta/edición de variantes, activación sin borrado físico, validación MIME/tamaño de imágenes y preservación de imagen anterior. Ejecutar `php -l` y las pruebas manuales de cookie/sesión con Apache.

## 6. Relación concreta

`LVL-D001-HOOD` identifica una fila de `productos`; sus variantes `(M, Negro, stock 5)` y `(L, Negro, stock 2)` tienen `producto_id`. Si el usuario añade la variante M dos veces, la sesión `LEVEL_STREETWEAR` conserva `{ variante_id: 1, cantidad: 2 }`; el listado vuelve a unir variante y producto, obtiene el precio vigente de BD y rechaza cualquier actualización por encima del stock sin modificar la línea.
