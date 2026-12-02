<?php

require __DIR__ . '/_api.php';
require __DIR__ . '/../conexion/conexion.php';
soloPost();
$datos = cuerpo();
$id = entero($datos['variante_id'] ?? null);
$cantidad = entero($datos['cantidad'] ?? null);
if ($id === null || $cantidad === null) {
    errorApi('Variante o cantidad no válida.', 400);
}

try {
    $consulta = $pdo->prepare('SELECT v.stock FROM variantes v JOIN productos p ON p.id = v.producto_id
        WHERE v.id = :id AND p.activo = 1');
    $consulta->execute(['id' => $id]);
    $variante = $consulta->fetch();
    if ($variante === false) {
        errorApi('La variante no está disponible.', 404);
    }
    if ($cantidad > (int) $variante['stock']) {
        errorApi('Stock insuficiente.', 409);
    }
    $_SESSION['level_carrito'][$id] = $cantidad;
    respuesta(['ok' => true, 'mensaje' => 'Cantidad actualizada.']);
} catch (PDOException $error) {
    errorApi('No se pudo actualizar el carrito.', 503);
}
