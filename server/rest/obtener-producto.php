<?php

require __DIR__ . '/_api.php';
require __DIR__ . '/../conexion/conexion.php';

$id = entero($_GET['id'] ?? null);
if ($id === null) {
    errorApi('ID de producto no válido.', 400);
}

try {
    $consulta = $pdo->prepare('SELECT id, sku, nombre, descripcion, marca, categoria, precio,
        imagen_principal AS imagenPrincipal FROM productos WHERE id = :id AND activo = 1');
    $consulta->execute(['id' => $id]);
    $producto = $consulta->fetch();
    if ($producto === false) {
        errorApi('Producto no encontrado.', 404);
    }
    $producto['id'] = (int) $producto['id'];
    $producto['precio'] = (float) $producto['precio'];

    $variantes = $pdo->prepare('SELECT id, talla, color, stock FROM variantes WHERE producto_id = :id ORDER BY talla, color');
    $variantes->execute(['id' => $id]);
    $producto['variantes'] = array_map(static fn (array $variante): array => [
        'id' => (int) $variante['id'], 'talla' => $variante['talla'],
        'color' => $variante['color'], 'stock' => (int) $variante['stock'],
    ], $variantes->fetchAll());
    respuesta($producto);
} catch (PDOException $error) {
    errorApi('No se pudo consultar el producto.', 503);
}
