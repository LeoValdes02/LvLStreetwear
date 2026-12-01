<?php
declare(strict_types=1);
session_name('LEVEL_STREETWEAR'); session_start();
header('Content-Type: application/json; charset=utf-8');
function respuesta(mixed $data, int $status = 200): never { http_response_code($status); echo json_encode($data, JSON_UNESCAPED_UNICODE); exit; }
function cuerpo(): array { $data = json_decode(file_get_contents('php://input'), true); if (!is_array($data)) respuesta(['ok'=>false,'mensaje'=>'JSON inválido'], 400); return $data; }
function entero(mixed $value, int $min = 1): ?int { $n = filter_var($value, FILTER_VALIDATE_INT); return $n !== false && $n >= $min ? $n : null; }
