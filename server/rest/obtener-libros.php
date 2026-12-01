<?php require '_api.php';
require '../conexion/conexion.php';
$sql = 'SELECT id,sku,nombre,descripcion,marca,categoria,precio,activo,fecha_alta AS fechaAlta,imagen_principal AS imagenPrincipal FROM productos WHERE activo=1';
$params = [];
if (!empty($_GET['categoria'])) {
    $sql .= ' AND categoria = :categoria';
    $params['categoria'] = $_GET['categoria'];
}
$sql .= ' ORDER BY id DESC';
$rows = $pdo->prepare($sql);
$rows->execute($params);
$products = $rows->fetchAll();
foreach ($products as &$p) {
    $p['id'] = (int)$p['id'];
    $p['precio'] = (float)$p['precio'];
    $q = $pdo->prepare('SELECT id,talla,color,stock FROM variantes WHERE producto_id=:id ORDER BY talla,color');
    $q->execute(['id' => $p['id']]);
    $p['variantes'] = $q->fetchAll();
}
respuesta($products);
