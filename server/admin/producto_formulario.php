<!doctype html><html lang="es"><head><meta charset="utf-8"><title><?= isset($producto['id']) ? 'Editar' : 'Nuevo' ?> producto</title><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="admin.css"></head><body class="admin">
<?php require __DIR__ . '/menu.php'; ?>
<h1><?= isset($producto['id']) ? 'Editar producto' : 'Nuevo producto' ?></h1>
<form action="guardar_producto.php" method="post" enctype="multipart/form-data">
  <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
  <?php if (isset($producto['id'])): ?><input type="hidden" name="id" value="<?= (int) $producto['id'] ?>"><?php endif; ?>
  <p><label>SKU <input required maxlength="40" name="sku" value="<?= e($producto['sku']) ?>"></label></p>
  <p><label>Nombre <input required maxlength="160" name="nombre" value="<?= e($producto['nombre']) ?>"></label></p>
  <p><label>Marca <input required maxlength="80" name="marca" value="<?= e($producto['marca']) ?>"></label></p>
  <p><label>Categoría <select name="categoria"><?php foreach (CATEGORIAS as $categoria): ?><option value="<?= e($categoria) ?>" <?= $producto['categoria'] === $categoria ? 'selected' : '' ?>><?= e(ucfirst($categoria)) ?></option><?php endforeach; ?></select></label></p>
  <p><label>Precio <input required type="number" min="0" step="0.01" name="precio" value="<?= e($producto['precio']) ?>"></label></p>
  <p><label>Descripción<br><textarea required maxlength="5000" name="descripcion" rows="5" cols="50"><?= e($producto['descripcion']) ?></textarea></label></p>
  <p><label><input type="checkbox" name="activo" value="1" <?= (int) $producto['activo'] === 1 ? 'checked' : '' ?>> Activo en catálogo</label></p>
  <p><label>Imagen (JPG, PNG o WebP, máximo 2 MB) <input type="file" name="imagen" accept="image/jpeg,image/png,image/webp"></label></p>
  <fieldset><legend>Variantes</legend><?php foreach ($variantes as $variante): ?><p>
    <input type="hidden" name="variante_id[]" value="<?= e($variante['id']) ?>">
    <label>Talla <input required name="talla[]" value="<?= e($variante['talla']) ?>"></label>
    <label>Color <input required name="color[]" value="<?= e($variante['color']) ?>"></label>
    <label>Stock <input required type="number" min="0" name="stock[]" value="<?= e($variante['stock']) ?>"></label>
  </p><?php endforeach; ?></fieldset>
  <?php if (isset($producto['id'])): ?><p>
    <label>Nueva talla <input name="talla[]"></label>
    <label>Nuevo color <input name="color[]"></label>
    <label>Nuevo stock <input type="number" min="0" name="stock[]"></label>
  </p><?php endif; ?>
  <button type="submit">Guardar producto</button>
</form></body></html>
