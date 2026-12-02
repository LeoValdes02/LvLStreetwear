# Informe hito vertical LeVeL Streetwear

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
