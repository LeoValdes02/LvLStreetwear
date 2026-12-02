<?php

require __DIR__ . '/_pedidos.php';

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$pedido = null;
$lineas = [];
$error = '';
if ($id === false || $id === null) {
    http_response_code(400);
    $error = 'El identificador del pedido no es válido.';
} else {
    try {
        $consulta = $pdo->prepare('SELECT id, fecha, nombre, direccion, codigo_postal, telefono, tipo_tarjeta, ultimos_cuatro, total_centimos FROM level_pedidos WHERE id = :id');
        $consulta->execute(['id' => $id]);
        $pedido = $consulta->fetch();
        if (!$pedido) {
            http_response_code(404);
            $error = 'Pedido no encontrado.';
        } else {
            $consulta = $pdo->prepare('SELECT l.id, l.variante_id, l.cantidad, l.precio_centimos,
                p.nombre, v.talla, v.color
                FROM level_pedido_lineas l
                LEFT JOIN variantes v ON v.id = l.variante_id
                LEFT JOIN productos p ON p.id = v.producto_id
                WHERE l.pedido_id = :id ORDER BY l.id');
            $consulta->execute(['id' => $id]);
            $lineas = $consulta->fetchAll();
        }
    } catch (PDOException $excepcion) {
        $error = errorConsultaPedidos($excepcion);
    }
}
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Detalle del pedido</title><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="admin.css"></head>
<body class="admin">
<?php require __DIR__ . '/menu.php'; ?>
<h1>Detalle del pedido</h1>
<p><a href="gestionar_pedidos.php">Volver al listado de pedidos</a></p>
<?php if ($error !== ''): ?>
  <p role="alert"><?= e($error) ?></p>
<?php elseif ($pedido): ?>
  <h2>Pedido <?= e($pedido['id']) ?></h2>
  <p>Fecha: <?= e($pedido['fecha']) ?></p>
  <h2>Datos de envío</h2>
  <dl>
    <dt>Nombre</dt><dd><?= e($pedido['nombre']) ?></dd>
    <dt>Dirección</dt><dd><?= e($pedido['direccion']) ?></dd>
    <dt>Código postal</dt><dd><?= e($pedido['codigo_postal']) ?></dd>
    <dt>Teléfono</dt><dd><?= e($pedido['telefono']) ?></dd>
  </dl>
  <h2>Pago simulado</h2>
  <p>Tipo: <?= e($pedido['tipo_tarjeta']) ?>. Últimos cuatro dígitos: <?= e($pedido['ultimos_cuatro']) ?>.</p>
  <h2>Líneas del pedido</h2>
  <p>Los precios son los registrados al comprar. El nombre, la talla y el color se consultan del catálogo porque no se guardan en las líneas.</p>
  <?php if ($lineas === []): ?>
    <p>Este pedido no tiene líneas registradas.</p>
  <?php else: ?>
  <table tabindex="0" aria-label="Tabla de administración">
    <thead><tr><th>Producto</th><th>Talla</th><th>Color</th><th>Cantidad</th><th>Precio unitario</th><th>Importe</th></tr></thead>
    <tbody>
    <?php foreach ($lineas as $linea): ?>
      <tr>
        <td><?= e($linea['nombre'] ?? 'Producto no disponible') ?> (variante <?= e($linea['variante_id']) ?>)</td>
        <td><?= e($linea['talla'] ?? 'No disponible') ?></td>
        <td><?= e($linea['color'] ?? 'No disponible') ?></td>
        <td><?= e($linea['cantidad']) ?></td>
        <td><?= e(importePedido((int) $linea['precio_centimos'])) ?></td>
        <td><?= e(importePedido((int) $linea['precio_centimos'] * (int) $linea['cantidad'])) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
  <p><strong>Total registrado: <?= e(importePedido((int) $pedido['total_centimos'])) ?></strong></p>
<?php endif; ?>
</body>
</html>
