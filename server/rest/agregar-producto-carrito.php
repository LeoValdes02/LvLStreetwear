<?php

require __DIR__ . '/_api.php';
require __DIR__ . '/../conexion/conexion.php';
soloPost();
$datos = cuerpo();
$id = entero($datos['variante_id'] ?? null);
$cantidad = entero($datos['cantidad'] ?? 1);
if ($id === null || $cantidad === null) {
    errorApi('Variante o cantidad no válida.', 400);
}

try {
    $consulta = $pdo->prepare('SELECT v.stock FROM variantes v JOIN productos p ON p.id = v.producto_id
        WHERE v.id = :id AND p.activo = 1');
    $consulta->execute(['id' => $id]);
    $variante = $consulta->fetch();
    $actual = (int) ($_SESSION['level_carrito'][$id] ?? 0);
    if ($variante === false) {
        errorApi('La variante no está disponible.', 404);
    }
    if ($actual + $cantidad > (int) $variante['stock']) {
        errorApi('Stock insuficiente.', 409);
    }
    $_SESSION['level_carrito'][$id] = $actual + $cantidad;
    respuesta(['ok' => true, 'mensaje' => 'Producto añadido al carrito.']);
} catch (PDOException $error) {
    errorApi('No se pudo actualizar el carrito.', 503);
}
