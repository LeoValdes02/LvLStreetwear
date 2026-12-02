<?php

require __DIR__ . '/_admin.php';
exigirPostCsrf();

try {
    $datos = datosProducto($_POST);
    $variantes = datosVariantes($_POST);
    $imagen = archivoImagen();
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $esEdicion = $id !== false && $id !== null;

    $pdo->beginTransaction();
    if ($esEdicion) {
        $existe = $pdo->prepare('SELECT imagen_principal FROM productos WHERE id = :id FOR UPDATE');
        $existe->execute(['id' => $id]);
        $anterior = $existe->fetch();
        if ($anterior === false) {
            throw new InvalidArgumentException('El producto ya no existe.');
        }
        $rutaImagen = $anterior['imagen_principal'];
    } else {
        $rutaImagen = null;
        $alta = $pdo->prepare('INSERT INTO productos (sku, nombre, descripcion, marca, categoria, precio, activo, imagen_principal)
            VALUES (:sku, :nombre, :descripcion, :marca, :categoria, :precio, :activo, NULL)');
        $alta->execute($datos);
        $id = (int) $pdo->lastInsertId();
    }

    if ($imagen !== null) {
        $nombre = 'producto-' . $id . '-' . time() . '.' . $imagen['extension'];
        $destino = __DIR__ . '/../imagenes/' . $nombre;
        if (!move_uploaded_file($imagen['temporal'], $destino)) {
            throw new RuntimeException('No se pudo guardar la nueva imagen.');
        }
        $rutaImagen = '/server/imagenes/' . $nombre;
    }

    $datos['id'] = $id;
    $datos['imagen'] = $rutaImagen;
    $actualizar = $pdo->prepare('UPDATE productos SET sku = :sku, nombre = :nombre, descripcion = :descripcion,
        marca = :marca, categoria = :categoria, precio = :precio, activo = :activo, imagen_principal = :imagen WHERE id = :id');
    $actualizar->execute($datos);

    $guardarVariante = $pdo->prepare('INSERT INTO variantes (producto_id, talla, color, stock) VALUES (:producto_id, :talla, :color, :stock)
        ON DUPLICATE KEY UPDATE stock = VALUES(stock)');
    $editarVariante = $pdo->prepare('UPDATE variantes SET talla = :talla, color = :color, stock = :stock WHERE id = :id AND producto_id = :producto_id');
    foreach ($variantes as $variante) {
        $variante['producto_id'] = $id;
        if ($esEdicion && $variante['id']) {
            $editarVariante->execute($variante);
        } else {
            unset($variante['id']);
            $guardarVariante->execute($variante);
        }
    }
    $pdo->commit();
    mensaje($esEdicion ? 'Producto actualizado correctamente.' : 'Producto registrado correctamente.');
    redirigir('gestionar_productos.php');
} catch (Throwable $error) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    mensaje($error instanceof PDOException ? 'No se pudo guardar. Revisa que el SKU y las variantes no estén repetidos.' : $error->getMessage(), true);
    redirigir(isset($_POST['id']) ? 'editar_producto.php?id=' . (int) $_POST['id'] : 'nuevo_producto.php');
}
