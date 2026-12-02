<?php

declare(strict_types=1);

require __DIR__ . '/_admin.php';

function importePedido(int $centimos): string
{
    return number_format(intdiv($centimos, 100), 0, ',', '.') . ','
        . str_pad((string) ($centimos % 100), 2, '0', STR_PAD_LEFT) . ' €';
}

function errorConsultaPedidos(PDOException $error): string
{
    http_response_code(503);
    if (($error->errorInfo[1] ?? null) === 1146) {
        return 'Faltan tablas necesarias para consultar pedidos. Comprueba la estructura y aplica sql/002_registro_pedidos.sql si faltan las tablas de pedidos.';
    }
    return 'No se pudieron consultar los pedidos. Inténtalo de nuevo más tarde.';
}
