<?php
require __DIR__ . '/_admin.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false || $id === null) { redirigir('gestionar_productos.php'); }
$consulta = $pdo->prepare('SELECT * FROM productos WHERE id = :id');
$consulta->execute(['id' => $id]);
$producto = $consulta->fetch();
if ($producto === false) { mensaje('Producto no encontrado.', true); redirigir('gestionar_productos.php'); }
$consulta = $pdo->prepare('SELECT id, talla, color, stock FROM variantes WHERE producto_id = :id ORDER BY id');
$consulta->execute(['id' => $id]);
$variantes = $consulta->fetchAll();
require __DIR__ . '/producto_formulario.php';
