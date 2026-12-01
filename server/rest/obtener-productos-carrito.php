<?php require '_api.php';
require '../conexion/conexion.php';
$cart = $_SESSION['level_carrito'] ?? [];
if (!$cart) respuesta([]);
$ids = array_keys($cart);
$marks = implode(',', array_fill(0, count($ids), '?'));
$q = $pdo->prepare("SELECT v.id variante_id,v.talla,v.color,v.stock,p.id producto_id,p.nombre,p.precio,p.imagen_principal imagenPrincipal FROM variantes v JOIN productos p ON p.id=v.producto_id WHERE v.id IN ($marks) AND p.activo=1");
$q->execute($ids);
$out = [];
foreach ($q as $r) {
    $out[] = ['producto' => ['id' => (int)$r['producto_id'], 'nombre' => $r['nombre'], 'precio' => (float)$r['precio'], 'imagenPrincipal' => $r['imagenPrincipal']], 'variante' => ['id' => (int)$r['variante_id'], 'talla' => $r['talla'], 'color' => $r['color'], 'stock' => (int)$r['stock']], 'cantidad' => (int)$cart[$r['variante_id']], 'disponible' => (int)$cart[$r['variante_id']] <= (int)$r['stock']];
}
respuesta($out);
