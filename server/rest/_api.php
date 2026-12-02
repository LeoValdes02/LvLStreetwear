<?php

declare(strict_types=1);

session_name('LEVEL_STREETWEAR');
session_start();
header('Content-Type: application/json; charset=utf-8');

function respuesta(mixed $datos, int $estado = 200): never
{
    http_response_code($estado);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

function errorApi(string $mensaje, int $estado): never
{
    respuesta(['ok' => false, 'mensaje' => $mensaje], $estado);
}

function cuerpo(): array
{
    $datos = json_decode((string) file_get_contents('php://input'), true);
    if (!is_array($datos)) {
        errorApi('JSON inválido.', 400);
    }
    return $datos;
}

function entero(mixed $valor, int $minimo = 1): ?int
{
    $numero = filter_var($valor, FILTER_VALIDATE_INT);
    return $numero !== false && $numero >= $minimo ? $numero : null;
}

function soloPost(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        errorApi('Método no permitido.', 405);
    }
}
