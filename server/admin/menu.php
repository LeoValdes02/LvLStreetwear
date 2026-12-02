<?php
$paginaActual = basename($_SERVER['SCRIPT_NAME'] ?? '');
$seccionActual = match ($paginaActual) {
    'nuevo_producto.php' => 'nuevo',
    'gestionar_productos.php', 'editar_producto.php' => 'productos',
    'gestionar_pedidos.php', 'detalle_pedido.php' => 'pedidos',
    default => 'inicio',
};
?>
<header class="admin-header">
  <a class="brand" href="index.php">LeVeL</a><span class="admin-label">Administración</span>
  <a class="store-link" href="http://localhost:4200/catalogo">Volver a la tienda ↗</a>
</header>
<nav aria-label="Administración">
<?php foreach (['inicio' => ['index.php', 'Inicio'], 'productos' => ['gestionar_productos.php', 'Productos'], 'nuevo' => ['nuevo_producto.php', 'Nuevo producto'], 'pedidos' => ['gestionar_pedidos.php', 'Pedidos']] as $seccion => [$ruta, $texto]): ?>
  <a href="<?= e($ruta) ?>" <?= $seccionActual === $seccion ? 'aria-current="page"' : '' ?>><?= e($texto) ?></a>
<?php endforeach; ?>
</nav>
