# Diseño breve: LeVeL Streetwear

## Objetivo

Completar el catálogo, la ficha de producto, el carrito de sesión y el panel básico de LeVeL Streetwear sin sustituir la arquitectura Angular + PHP existente.

## Alcance

- Angular consume productos activos y variantes mediante `/server/rest/`.
- Las líneas del carrito se identifican por `variante_id`; el servidor obtiene siempre el precio y el stock.
- PHP usa PDO para REST y administración. No quedan usos de `R::` en el panel.
- El panel permite alta, edición y desactivación lógica de productos, con variantes e imagen opcional.
- El SQL crea las tablas de forma repetible sin borrar la base de datos.

## No objetivos

- No se crea una aplicación nueva, autenticación de administradores ni pedidos reales.
- No se ejecutan cambios contra MySQL ni se borra `src.zip` ni la biblioteca RedBeanPHP incluida.

## Enfoques considerados

1. Conservar RedBeanPHP para el panel y PDO para REST. Requeriría dos conexiones y mantendría dos estilos de acceso a datos.
2. Adaptar el panel a PDO, igual que REST. Es el enfoque seleccionado: elimina las referencias sin inicialización a `R::`, reduce configuración y encaja con el esquema SQL existente.

## Contratos principales

- `GET obtener-libros.php?categoria=` devuelve un array de productos activos con `variantes`.
- `GET obtener-libro.php?id=` devuelve un producto activo o un JSON de error con código HTTP.
- Las mutaciones del carrito reciben JSON con `variante_id` y, cuando corresponde, `cantidad`; no admiten precio.
- Las operaciones administrativas mutables se envían por POST con token CSRF de sesión.

## Decisiones de implementación

- `conexion.php` carga `config.local.php` cuando exista; si no, usa valores explícitos y aptos para XAMPP sin guardar credenciales privadas.
- Las imágenes administrativas se guardan bajo `server/imagenes/` tras validar tamaño, extensión y MIME; un error de subida no reemplaza la ruta existente.
- Se mantienen los nombres de componentes actuales para limitar la reescritura, pero los modelos representan productos y variantes de ropa.
