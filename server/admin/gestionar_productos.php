<?php

require __DIR__ . '/_admin.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigirPostCsrf();
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false || $id === null) {
        mensaje('Producto no válido.', true);
    } else {
        $consulta = $pdo->prepare('UPDATE productos SET activo = 0 WHERE id = :id');
        $consulta->execute(['id' => $id]);
        mensaje($consulta->rowCount() === 1 ? 'Producto desactivado del catálogo.' : 'Producto no encontrado.', $consulta->rowCount() !== 1);
    }
    redirigir('gestionar_productos.php');
}
$productos = $pdo->query('SELECT p.*, COUNT(v.id) AS variantes FROM productos p LEFT JOIN variantes v ON v.producto_id = p.id GROUP BY p.id ORDER BY p.id DESC')->fetchAll();
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><title>Gestionar productos</title></head><body>
<?php require __DIR__ . '/menu.php'; mostrarMensaje(); ?>
<h1>Productos</h1><p><a href="nuevo_producto.php">Crear producto</a></p>
<table><thead><tr><th>SKU</th><th>Producto</th><th>Categoría</th><th>Precio</th><th>Variantes</th><th>Estado</th><th>Acciones</th></tr></thead><tbody>
<?php foreach ($productos as $producto): ?><tr>
  <td><?= e($producto['sku']) ?></td><td><?= e($producto['nombre']) ?></td><td><?= e($producto['categoria']) ?></td><td><?= number_format((float) $producto['precio'], 2) ?> €</td><td><?= (int) $producto['variantes'] ?></td><td><?= (int) $producto['activo'] ? 'Activo' : 'Inactivo' ?></td>
  <td><a href="editar_producto.php?id=<?= (int) $producto['id'] ?>">Editar</a>
  <?php if ((int) $producto['activo']): ?><form method="post" style="display:inline"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><input type="hidden" name="id" value="<?= (int) $producto['id'] ?>"><button type="submit">Desactivar</button></form><?php endif; ?></td>
</tr><?php endforeach; ?></tbody></table>
</body></html>
