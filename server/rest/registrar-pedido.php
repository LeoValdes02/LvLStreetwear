<?php
require __DIR__ . '/_api.php';
soloPost();
$datos = cuerpo();
$campos = ['nombre', 'direccion', 'codigoPostal', 'telefono', 'tipoTarjeta', 'numeroTarjeta', 'titular', 'caducidad', 'clave'];
foreach ($campos as $campo) {
    if (!isset($datos[$campo]) || !is_string($datos[$campo])) errorApi('Datos de pedido no válidos.', 400);
    $datos[$campo] = trim($datos[$campo]);
}
if (strlen($datos['nombre']) < 2 || strlen($datos['nombre']) > 160 || strlen($datos['direccion']) < 3 || strlen($datos['direccion']) > 255 ||
    !preg_match('/^[0-9]{5}$/', $datos['codigoPostal']) || !preg_match('/^[0-9+ ]{9,20}$/', $datos['telefono']) ||
    !in_array($datos['tipoTarjeta'], ['visa', 'mastercard'], true) || !preg_match('/^[0-9]{16}$/', $datos['numeroTarjeta']) ||
    strlen($datos['titular']) < 2 || strlen($datos['titular']) > 160 || !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $datos['caducidad']) ||
    $datos['caducidad'] < date('Y-m') || !preg_match('/^[a-f0-9-]{36}$/', $datos['clave'])) {
    errorApi('Revisa los datos del formulario.', 400);
}
require __DIR__ . '/../conexion/conexion.php';
try {
    $pdo->beginTransaction();
    $existente = $pdo->prepare('SELECT id FROM level_pedidos WHERE clave = ?');
    $existente->execute([$datos['clave']]);
    if ($id = $existente->fetchColumn()) {
        $pdo->commit();
        respuesta(['ok' => true, 'pedidoId' => (int) $id]);
    }
    $carrito = $_SESSION['level_carrito'] ?? [];
    if (!$carrito) { $pdo->rollBack(); errorApi('El carrito está vacío.', 400); }
    ksort($carrito);
    $lineas = []; $total = 0;
    $consulta = $pdo->prepare('SELECT v.stock, p.precio, p.activo FROM variantes v JOIN productos p ON p.id=v.producto_id WHERE v.id=? FOR UPDATE');
    foreach ($carrito as $variante => $cantidad) {
        if (!entero($variante) || !entero($cantidad)) throw new DomainException('Carrito no válido.');
        $consulta->execute([$variante]); $fila = $consulta->fetch();
        if (!$fila || !(int)$fila['activo'] || (int)$fila['stock'] < $cantidad) throw new DomainException('Algún producto no está disponible o no tiene stock suficiente.');
        [$euros, $centimos] = explode('.', $fila['precio']);
        $precio = (int)$euros * 100 + (int)$centimos;
        $total += $precio * (int)$cantidad;
        $lineas[] = [(int)$variante, (int)$cantidad, $precio];
    }
    $insertar = $pdo->prepare('INSERT INTO level_pedidos (clave,nombre,direccion,codigo_postal,telefono,tipo_tarjeta,titular,caducidad,ultimos_cuatro,total_centimos) VALUES (?,?,?,?,?,?,?,?,?,?)');
    $insertar->execute([$datos['clave'],$datos['nombre'],$datos['direccion'],$datos['codigoPostal'],$datos['telefono'],$datos['tipoTarjeta'],$datos['titular'],$datos['caducidad'],substr($datos['numeroTarjeta'],-4),$total]);
    $id = (int)$pdo->lastInsertId();
    $linea = $pdo->prepare('INSERT INTO level_pedido_lineas (pedido_id,variante_id,cantidad,precio_centimos) VALUES (?,?,?,?)');
    $stock = $pdo->prepare('UPDATE variantes SET stock=stock-? WHERE id=? AND stock>=?');
    foreach ($lineas as [$variante,$cantidad,$precio]) {
        $stock->execute([$cantidad,$variante,$cantidad]);
        if ($stock->rowCount() !== 1) throw new DomainException('Stock insuficiente.');
        $linea->execute([$id,$variante,$cantidad,$precio]);
    }
    $pdo->commit();
    unset($_SESSION['level_carrito']);
    respuesta(['ok' => true, 'pedidoId' => $id], 201);
} catch (Throwable $error) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    if ($error instanceof DomainException) errorApi($error->getMessage(), 409);
    errorApi('No se pudo registrar el pedido.', 503);
}
