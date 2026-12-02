<?php

require __DIR__ . '/_pedidos.php';

$pedidos = [];
$error = '';
try {
    $comprobarLineas = $pdo->prepare('SELECT id FROM level_pedido_lineas LIMIT 0');
    $comprobarLineas->execute();
    $consulta = $pdo->prepare('SELECT id, fecha, nombre, total_centimos FROM level_pedidos ORDER BY fecha DESC, id DESC');
    $consulta->execute();
    $pedidos = $consulta->fetchAll();
} catch (PDOException $excepcion) {
    $error = errorConsultaPedidos($excepcion);
}
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Gestionar pedidos</title><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="admin.css"></head>
<body class="admin">
<?php require __DIR__ . '/menu.php'; ?>
<h1>Pedidos</h1>
<p>Consulta de pedidos con pago simulado. No se almacena un estado de pago.</p>
<?php if ($error !== ''): ?>
  <p role="alert"><?= e($error) ?></p>
<?php elseif ($pedidos === []): ?>
  <p>No hay pedidos registrados.</p>
<?php else: ?>
<table tabindex="0" aria-label="Tabla de administración">
  <thead><tr><th>Identificador</th><th>Fecha</th><th>Destinatario</th><th>Total</th><th>Detalle</th></tr></thead>
  <tbody>
  <?php foreach ($pedidos as $pedido): ?>
    <tr>
      <td><?= e($pedido['id']) ?></td>
      <td><?= e($pedido['fecha']) ?></td>
      <td><?= e($pedido['nombre']) ?></td>
      <td><?= e(importePedido((int) $pedido['total_centimos'])) ?></td>
      <td><a href="detalle_pedido.php?id=<?= e($pedido['id']) ?>">Consultar detalle</a></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>
</body>
</html>
