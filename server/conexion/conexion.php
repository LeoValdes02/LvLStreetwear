<?php

declare(strict_types=1);

/**
 * Conexión PDO compartida por los endpoints REST.
 *
 * Los endpoints utilizan PDO::prepare(), por lo que la conexión se expone
 * mediante $pdo y no se inicializa RedBeanPHP en este punto.
 */
$pdo = new PDO(
    'mysql:host=localhost;dbname=level_streetwear;charset=utf8mb4',
    'root',
    '',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
);
