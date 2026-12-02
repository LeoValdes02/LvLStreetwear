<?php
require __DIR__ . '/_admin.php';
$producto = ['sku' => '', 'nombre' => '', 'descripcion' => '', 'marca' => 'LeVeL', 'categoria' => 'camisetas', 'precio' => '', 'activo' => 1];
$variantes = [['id' => '', 'talla' => '', 'color' => '', 'stock' => 0]];
require __DIR__ . '/producto_formulario.php';
