<?php

require __DIR__ . '/_api.php';
require __DIR__ . '/../conexion/conexion.php';

$carrito = $_SESSION['level_carrito'] ?? [];
if ($carrito === []) {
    respuesta([]);
}

try {
    $ids = array_map('intval', array_keys($carrito));
    $marcas = implode(',', array_fill(0, count($ids), '?'));
    $consulta = $pdo->prepare("SELECT v.id AS variante_id, v.talla, v.color, v.stock,
        p.id AS producto_id, p.nombre, p.precio, p.imagen_principal AS imagenPrincipal
        FROM variantes v JOIN productos p ON p.id = v.producto_id
        WHERE v.id IN ($marcas) AND p.activo = 1 ORDER BY p.nombre, v.talla, v.color");
    $consulta->execute($ids);
    $lineas = [];
    foreach ($consulta as $fila) {
        $id = (int) $fila['variante_id'];
        $cantidad = (int) $carrito[$id];
        $lineas[] = [
            'producto' => [
                'id' => (int) $fila['producto_id'], 'nombre' => $fila['nombre'],
                'precio' => (float) $fila['precio'], 'imagenPrincipal' => $fila['imagenPrincipal'],
            ],
            'variante' => [
                'id' => $id, 'talla' => $fila['talla'], 'color' => $fila['color'],
                'stock' => (int) $fila['stock'],
            ],
            'cantidad' => $cantidad,
            'disponible' => $cantidad <= (int) $fila['stock'],
        ];
    }
    respuesta($lineas);
} catch (PDOException $error) {
    errorApi('No se pudo consultar el carrito.', 503);
}
