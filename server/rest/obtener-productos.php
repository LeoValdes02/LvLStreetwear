<?php

require __DIR__ . '/_api.php';
require __DIR__ . '/../conexion/conexion.php';

$categorias = ['camisetas', 'sudaderas', 'pantalones', 'accesorios'];
$categoria = trim((string) ($_GET['categoria'] ?? ''));
if ($categoria !== '' && !in_array($categoria, $categorias, true)) {
    errorApi('Categoría no válida.', 400);
}

try {
    $sql = 'SELECT p.id, p.sku, p.nombre, p.descripcion, p.marca, p.categoria, p.precio,
                   p.imagen_principal AS imagenPrincipal, v.id AS variante_id, v.talla, v.color, v.stock
            FROM productos p LEFT JOIN variantes v ON v.producto_id = p.id WHERE p.activo = 1';
    $parametros = [];
    if ($categoria !== '') {
        $sql .= ' AND p.categoria = :categoria';
        $parametros['categoria'] = $categoria;
    }
    $sql .= ' ORDER BY p.id DESC, v.talla, v.color';

    $consulta = $pdo->prepare($sql);
    $consulta->execute($parametros);
    $productos = [];
    foreach ($consulta as $fila) {
        $id = (int) $fila['id'];
        if (!isset($productos[$id])) {
            $productos[$id] = [
                'id' => $id, 'sku' => $fila['sku'], 'nombre' => $fila['nombre'],
                'descripcion' => $fila['descripcion'], 'marca' => $fila['marca'],
                'categoria' => $fila['categoria'], 'precio' => (float) $fila['precio'],
                'imagenPrincipal' => $fila['imagenPrincipal'], 'variantes' => [],
            ];
        }
        if ($fila['variante_id'] !== null) {
            $productos[$id]['variantes'][] = [
                'id' => (int) $fila['variante_id'], 'talla' => $fila['talla'],
                'color' => $fila['color'], 'stock' => (int) $fila['stock'],
            ];
        }
    }
    respuesta(array_values($productos));
} catch (PDOException $error) {
    errorApi('No se pudo consultar el catálogo.', 503);
}
