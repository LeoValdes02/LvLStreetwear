# Informe hito vertical LeVeL Streetwear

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


## Consulta de pedidos en el panel (2 de diciembre de 2026)

Estado inicial comprobado: rama `main`, sin cambios locales. Se ha inspeccionado `_admin.php`, el menú y la gestión de productos, la conexión PDO, `registrar-pedido.php` y `002_registro_pedidos.sql` antes de implementar. Esta sección corresponde a la verificación actual; los resultados de entregas anteriores que figuran debajo no son pruebas de esta funcionalidad.

Archivos añadidos: `server/admin/_pedidos.php` (importes en céntimos y errores), `server/admin/gestionar_pedidos.php` (listado sin duplicados) y `server/admin/detalle_pedido.php` (envío, pago simulado y líneas). Archivos modificados: `server/admin/menu.php`, `README.md` y este informe. No se han cambiado Angular, el registro de pedidos, la conexión ni el esquema.

Se usa PDO con consultas preparadas, escape `e()` para valores dinámicos y las convenciones del panel. Los importes se leen del pedido, y las descripciones se completan con `LEFT JOIN` sin filtro de productos activos. El esquema no guarda descripciones históricas ni estado del pago, por lo que no se inventan. Las páginas no escriben datos y los errores SQL no se exponen. El panel existente no tiene autenticación; se reutiliza su inicialización común sin añadir una protección inexistente.

| Comprobación actual | Resultado |
|---|---|
| `php -l` en los cuatro PHP de esta entrega | Primer intento bloqueado: PHP no está en PATH |
| `C:\xampp2\php\php.exe -l` en `_pedidos.php`, `gestionar_pedidos.php`, `detalle_pedido.php`, `menu.php` | Los cuatro sin errores de sintaxis |
| `git diff --check` | Correcto |
| Diagnósticos del editor en `server/admin` | Sin errores; no sustituye pruebas de ejecución |
| Entorno real | Procesos Apache/MySQL en `C:\xampp2`; no existe este proyecto en sus htdocs ni configuración local en el checkout |
| Listado vacío, varias líneas, históricos, producto desactivado, HTTP 400/404 y escape en ejecución | Pendiente: no se dispone de una base de pruebas identificada; no se han insertado pedidos ni modificado la base habitual |

Para sincronizar con `C:\xampp\htdocs\level-streetwear`, copiar exactamente los cuatro PHP anteriores y ambos documentos manteniendo las rutas. Preservar `server/conexion/config.local.php`. Si se utiliza la instalación detectada, el destino equivalente está bajo `C:\xampp2\htdocs`. La instalación debe contar con `_admin.php`, la conexión actual y la migración de pedidos ya comprobada; aplicar la migración manualmente solo si corresponde. El README detalla las URLs, comandos y casos pendientes de comprobación en una base aislada. No se han hecho commits, push, cambios de esquema ni operaciones sobre datos.

## Registro de pedidos (2 de diciembre de 2026)

Se han añadido el formulario de envío y pago simulado, el modelo y servicio Angular, el endpoint PDO y la migración incremental `002_registro_pedidos.sql`. Las tablas nuevas son independientes de `producto_pedido`. El endpoint bloquea variantes, calcula el total con precios de MySQL, guarda líneas y descuenta stock en una transacción; solo vacía el carrito tras confirmar. La clave de confirmación evita duplicados en reenvíos de la misma sesión.

El proyecto de trabajo está en `D:\2DAW2026\Clases_Ares\angular_php\level-streetwear` y Apache usa `C:\xampp\htdocs\level-streetwear`. Para probar, consulta el README y sincroniza el endpoint, preservando `config.local.php`. No se ha ejecutado la migración ni se ha probado la integración con MySQL; quedan pendientes pruebas reales de concurrencia, rollback y reenvío.

Verificación local: `npm run build` correcto; `npm test -- --watch=false` correcto (6 archivos, 15 pruebas); `C:\xampp\php\php.exe -l server/rest/registrar-pedido.php` sin errores de sintaxis. Las pruebas Angular no sustituyen la integración con MySQL.

## Cambios realizados

- La conexión compartida usa PDO con UTF-8, excepciones, `FETCH_ASSOC`, consultas preparadas y configuración opcional en `config.local.php`.
- El proxy conserva `/server` al dirigir Angular a `http://localhost/level-streetwear`.
- El catálogo devuelve solo productos activos, soporta categoría y expone variantes con talla, color y stock. La ficha devuelve 400 para un ID inválido y 404 para un producto no activo o inexistente.
- El carrito usa la sesión `LEVEL_STREETWEAR`, guarda cantidades por `variante_id` y obtiene precio y stock desde MySQL. Las operaciones rechazadas no alteran la línea existente.
- Angular tipa productos, variantes y líneas de carrito; muestra carga, error y vacío, permite filtrar, entrar directamente en `/producto/:id` y muestra el total.
- El panel se ha adaptado de RedBeanPHP a PDO. Ofrece alta, edición, variantes, desactivación lógica, CSRF, salida escapada y validación de imágenes.
- El SQL es repetible sin `DROP DATABASE`, crea claves e índices y aporta productos y variantes de DROP 001.

## Verificación ejecutada

| Comprobación | Resultado |
|---|---|
| `php -l` en conexión, todos los REST y todos los archivos del panel | Correcta: sin errores de sintaxis en 20 archivos PHP |
| `git diff --check` | Sin errores de espacios; Git solo avisa de normalización LF/CRLF en Windows |
| `rg` para `R::` fuera de `rb-mysql.php` | Sin usos de RedBeanPHP en el panel o REST |
| Comprobación de XAMPP | Existen `C:\xampp\php\php.exe`, Apache y MySQL |
| `npm ci` | Bloqueada: Windows mantiene bloqueado `node.napi.node` de `@lmdb` por un proceso Node externo |
| `npm run build` y `npm test -- --watch=false` | Bloqueadas: el `npm ci` parcial dejó Angular CLI sin instalar |
| Peticiones HTTP a `/level-streetwear/server/` | Bloqueadas: este checkout no está instalado en `C:\xampp\htdocs\level-streetwear` y no existe `config.local.php` |

## Pasos pendientes en XAMPP

1. Cierra el proceso Node que bloquea `node_modules\@lmdb\lmdb-win32-x64\node.napi.node` y ejecuta `npm ci` desde este proyecto.
2. Ejecuta `npm run build` y `npm test -- --watch=false`.
3. Copia el proyecto a `C:\xampp\htdocs\level-streetwear`.
4. Inicia Apache y MySQL, importa `sql/001_level_streetwear.sql` desde phpMyAdmin y crea `server/conexion/config.local.php` desde el ejemplo.
5. Inicia Angular con `npm start` y verifica catálogo, ficha, carrito y administración en las URLs del README.

No se ha modificado una base de datos existente ni se ha borrado ningún archivo del proyecto.
