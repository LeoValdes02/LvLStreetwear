# LeVeL Streetwear

## Ampliación: /catalogo y panel PHP autónomo

La ruta pública vigente es /catalogo. La raíz y /libros redirigen allí; /libros usa pathMatch: full y cambia la dirección visible. Se actualizaron exclusivamente enlaces de navegación y tests, sin renombrar componentes ni endpoints. /producto/:id, /carrito y /pedido permanecen iguales.

Administración utiliza ahora server/admin/admin.css, enlazado como admin.css en todas las páginas que generan HTML. No depende de public/level.css ni de Angular compilado. La ruta relativa queda bajo /level-streetwear/server/admin/ por Apache y /server/admin/ por el proxy. Alta y edición comparten producto_formulario.php; las páginas de procesamiento y compatibilidad redirigen, sin duplicar hojas CSS.

Incluye cabecera LeVeL, etiqueta Administración, sección activa, retorno a http://localhost:4200/catalogo (la tienda Angular se sirve en ese puerto), accesos de portada, fotografías locales de productos o texto de sustitución, estado, acción de desactivar diferenciada y mensajes accesibles. Se preservan consultas, POST, campos y CSRF. Las tablas tienen desplazamiento interno y acceso por teclado.

Verificación de esta ampliación:
- npm run build: correcto.
- npm test -- --watch=false: 19 pruebas correctas en 6 archivos.
- php -l: correctos los siete PHP modificados, incluido _admin.php.
- Navegador: entrada en /, /libros y /catalogo y recarga terminan en /catalogo.
- Panel sobre servidor PHP temporal en 127.0.0.1:8088: portada, productos, alta, edición y listado de pedidos devuelven 200, cargan la paleta CSS y no desbordan a 360/768/1440 px. Detalle de un pedido existente: 200 y sin desbordamiento a 360/1440 px. Solo consultas, sin enviar formularios ni alterar datos.
- CSS nuevo: disponible en el servidor temporal. Apache y proxy devuelven 404 para admin.css porque la copia servida aún no se ha sincronizado. No se afirma verificado su despliegue. Tras copiar, comprobar Content-Type text/css y respuesta 200 en http://localhost/level-streetwear/server/admin/admin.css y http://localhost:4200/server/admin/admin.css.
- Pendiente evaluación visual exhaustiva de todas las pantallas y pruebas de escritura tras despliegue. Las mediciones de layout no sustituyen esa revisión.

Lista exacta a sincronizar con C:/xampp/htdocs/level-streetwear para el panel, preservando server/conexion/config.local.php:
1. server/admin/admin.css
2. server/admin/_admin.php
3. server/admin/menu.php
4. server/admin/index.php
5. server/admin/producto_formulario.php
6. server/admin/gestionar_productos.php
7. server/admin/gestionar_pedidos.php
8. server/admin/detalle_pedido.php
9. server/admin/_pedidos.php (dependencia de la entrega de pedidos)
10. README.md
11. INFORME_HITO.md

Confirmar la instalación: Apache detectado está en C:/xampp2, cuyo destino equivalente es C:/xampp2/htdocs/level-streetwear. No se copiaron archivos automáticamente. Para Angular se modificaron src/app/app.routes.ts, app.routes.spec.ts, app.html y las plantillas carrito/carrito.html, pedido/pedido.html y producto-detalles/producto-detalles.html. Ejecutar npm start desde la copia de trabajo o reconstruir el despliegue Angular. Los recursos public/level.css y public/producto-placeholder.svg de la entrega visual anterior siguen siendo necesarios para Angular, no para el panel autónomo.

Esta sección actualiza las instrucciones de estilos del panel de las entregas anteriores. Sin commits, push, migraciones ni cambios de datos.


## Identidad visual urbana LeVeL

Se preservaron los cambios locales de pedidos. El sistema compartido está en [public/level.css](public/level.css), con la paleta solicitada, dos familias de sistema, foco visible, controles rectangulares y movimiento reducido. La campaña es tipográfica. Se estudió la jerarquía comercial de https://milfshakes.es/ sin copiar sus fotografías, logotipos o textos.

Cambios: src/styles.css, src/app/app.css, src/app/app.html y las plantillas de catálogo, ficha, carrito y pedido. La ficha admite cantidad mediante el contrato HTTP existente, con validación de enteros y stock y una prueba adicional. El test del carrito incorpora provideRouter([]) porque el estado vacío ahora contiene un enlace; no se eliminaron aserciones. Se conservaron formularios, validación y bloqueo de doble envío.

En PHP se modificó solamente presentación: menu.php, index.php, producto_formulario.php, gestionar_productos.php, gestionar_pedidos.php y detalle_pedido.php. Incorporan CSS compartido, viewport, cuerpo del panel y tablas desplazables con teclado. Sin cambios en consultas, sesiones, CSRF, campos, stock, pagos o esquema.

### Verificación de esta entrega

- npm run build: correcto.
- npm test -- --watch=false: 18 pruebas correctas en 6 archivos. El primer pase falló por falta del proveedor de router en tres pruebas del carrito; corregido incorporando el proveedor, sin eliminar pruebas.
- PHP de C:/xampp2/php/php.exe: los seis PHP modificados pasan php -l.
- Navegador a 360/768/1440 px: catálogo, ficha, carrito vacío y pedido vacío sin desbordamiento horizontal.
- Carrito con contenido y formulario con texto largo: comprobados con respuestas interceptadas solo en navegador, también sin desbordamiento. El envío inválido mostró errores junto a los campos.
- Catálogo vacío y error HTTP 503: comprobados mediante interceptación.
- No se crearon pedidos ni se escribieron datos de pruebas en MySQL. Pendientes: evaluación visual completa de capturas, panel actualizado servido por Apache, confirmación real del pedido y recorrido completo de compra. Las mediciones de layout y compilación no certifican toda la apariencia ni la integración.

### Recursos y sincronización

Faltan fotografías auténticas de campaña y productos: las rutas observadas del backend devolvían 404. La campaña no depende de fotos; [public/producto-placeholder.svg](public/producto-placeholder.svg) sustituye imágenes ausentes o que fallan. No se asignó la foto antigua a una prenda sin confirmar su correspondencia.

Copiar a htdocs/level-streetwear manteniendo rutas:

- public/level.css y public/producto-placeholder.svg.
- server/admin/menu.php, server/admin/index.php, server/admin/producto_formulario.php, server/admin/gestionar_productos.php, server/admin/gestionar_pedidos.php y server/admin/detalle_pedido.php.
- server/admin/_pedidos.php si aún no se sincronizó la entrega anterior.
- README.md e INFORME_HITO.md.

Preservar server/conexion/config.local.php. Confirmar si Apache usa C:/xampp o C:/xampp2 antes de copiar. No se sincronizó automáticamente ninguna carpeta ni se importó SQL. Angular incorpora los cambios al ejecutar npm start; para producción hay que generar nuevamente el build. No se hicieron commits ni push.


## Consulta de pedidos en administración (2 de diciembre de 2026)

Abre `http://localhost/level-streetwear/server/admin/gestionar_pedidos.php` o el enlace «Gestionar pedidos» del menú. El listado ordena por fecha e identificador descendentes, sin unir las líneas para evitar duplicar pedidos. El detalle se abre mediante `detalle_pedido.php?id=ID`.

Los importes proceden de `level_pedido_lineas.precio_centimos` y el total de `level_pedidos.total_centimos`, nunca del precio actual del catálogo. Nombre, talla y color no están almacenados como históricos: se completan mediante relaciones opcionales con variantes y productos, incluso desactivados. Si falta una relación, la línea conserva cantidad, precio e identificador de variante. No hay estado de pago almacenado y no se presenta uno inventado. Solo se muestra tipo de tarjeta y últimos cuatro dígitos.

Las páginas son de consulta: no modifican stock, carrito ni pedidos. Reutilizan `_admin.php` y el escape HTML `e()`. El panel existente no dispone de autenticación; esta entrega no añade un sistema de acceso nuevo. Los IDs inválidos reciben HTTP 400, los pedidos inexistentes 404 y los errores de consulta 503 sin detalles internos. Si faltan tablas, se indica revisar y aplicar la migración existente, nunca se ejecuta automáticamente.

### Archivos exactos que sincronizar

Desde la raíz de este proyecto, copia a `C:\xampp\htdocs\level-streetwear`, conservando las mismas rutas:

- `server/admin/_pedidos.php`: formato de importes y errores comunes.
- `server/admin/gestionar_pedidos.php`: listado de cabeceras.
- `server/admin/detalle_pedido.php`: envío, pago simulado y líneas.
- `server/admin/menu.php`: enlace al listado.
- `README.md` e `INFORME_HITO.md`: documentación actualizada.

Preserva `server/conexion/config.local.php` del destino. Los nuevos archivos requieren que allí ya estén las versiones actuales de `_admin.php`, `conexion.php` y las tablas de `sql/002_registro_pedidos.sql`. No sustituyas la configuración ni importes SQL sin comprobar antes la estructura. No se necesitan cambios Angular.

En el equipo de esta revisión XAMPP está realmente en `C:\xampp2`, no en `C:\xampp`: el PHP encontrado es `C:\xampp2\php\php.exe`. Confirma la instalación que sirve Apache antes de sincronizar; si usas esa instalación, el destino equivalente es `C:\xampp2\htdocs\level-streetwear`. No se ha copiado automáticamente el proyecto a ninguna de ellas.

### Verificación

Ejecuta desde la raíz (ajusta `xampp2` si tu instalación usa `xampp`):

```powershell
C:\xampp2\php\php.exe -l server/admin/_pedidos.php
C:\xampp2\php\php.exe -l server/admin/gestionar_pedidos.php
C:\xampp2\php\php.exe -l server/admin/detalle_pedido.php
C:\xampp2\php\php.exe -l server/admin/menu.php
```

Resultado de esta entrega: cuatro archivos sin errores de sintaxis y `git diff --check` correcto. El intento inicial con `php -l` no funcionó porque PHP no está en PATH. No se han ejecutado pruebas de integración MySQL: no hay una base de pruebas identificada ni configuración local en este checkout. Apache y MySQL sí están activos en `xampp2`.

Para verificar funcionalidad, inicia Apache/MySQL, sincroniza los archivos y usa una base de pruebas aislada con el esquema existente y datos autorizados:

1. Con las tablas de pedidos vacías, el listado debe mostrar «No hay pedidos registrados».
2. Con un pedido de varias líneas, comprueba que aparece una sola cabecera y que el detalle conserva todas las líneas.
3. Compara los importes con `precio_centimos × cantidad` y el total con `total_centimos`. Cambiar un precio del catálogo en esa base de pruebas no debe cambiar los importes del pedido.
4. Desactiva un producto únicamente en esa base de pruebas y confirma que su línea sigue visible. Una relación ausente tampoco debe eliminar la línea.
5. Prueba `detalle_pedido.php?id=abc`, `?id=0`, `?id[]=1` y sin ID (400); usa un ID positivo comprobado como inexistente (404).
6. Con nombres/direcciones de prueba que contengan `<script>`, comillas y `&`, comprueba que se muestran como texto y no se ejecutan.
7. En una base aislada sin las tablas de pedidos, confirma el mensaje de migración (503). Abrir las páginas no debe modificar ninguna tabla ni el carrito.

Estas comprobaciones funcionales quedan pendientes; no crees ni borres pedidos en la base habitual para ejecutarlas.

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
