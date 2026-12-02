<?php

require __DIR__ . '/_api.php';
soloPost();
$datos = cuerpo();
$id = entero($datos['variante_id'] ?? null);
if ($id === null) {
    errorApi('Variante no válida.', 400);
}
unset($_SESSION['level_carrito'][$id]);
respuesta(['ok' => true, 'mensaje' => 'Producto retirado del carrito.']);
