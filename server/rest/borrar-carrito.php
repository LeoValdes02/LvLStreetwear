<?php

require __DIR__ . '/_api.php';
soloPost();
$_SESSION['level_carrito'] = [];
respuesta(['ok' => true, 'mensaje' => 'Carrito vaciado.']);
