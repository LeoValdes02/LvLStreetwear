<?php require __DIR__ . '/_admin.php'; ?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><title>Administración LeVeL</title><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="admin.css"></head><body class="admin">
<?php require __DIR__ . '/menu.php'; mostrarMensaje(); ?>
<h1>Panel de control</h1><p>Gestiona los productos y variantes del catálogo DROP 001.</p>
<section class="admin-shortcuts" aria-label="Accesos de administración">
<article><p class="eyebrow">01 / Catálogo</p><h2>Productos</h2><p>Consulta prendas y variantes, edita sus datos o desactívalas del catálogo.</p><a class="button" href="gestionar_productos.php">Gestionar productos ↗</a></article>
<article><p class="eyebrow">02 / Compras</p><h2>Pedidos</h2><p>Consulta destinatarios, líneas e importes registrados.</p><a class="button" href="gestionar_pedidos.php">Consultar pedidos ↗</a></article>
</section></body></html>
