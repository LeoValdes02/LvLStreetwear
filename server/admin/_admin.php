<?php

declare(strict_types=1);

session_name('LEVEL_STREETWEAR');
session_start();
require __DIR__ . '/../conexion/conexion.php';

const CATEGORIAS = ['camisetas', 'sudaderas', 'pantalones', 'accesorios'];

function e(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

function csrf(): string
{
    if (!isset($_SESSION['admin_csrf'])) {
        $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['admin_csrf'];
}

function exigirPostCsrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals(csrf(), (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Solicitud no válida. Vuelve a abrir el formulario.');
    }
}

function mensaje(string $texto, bool $esError = false): void
{
    $_SESSION['admin_mensaje'] = ['texto' => $texto, 'error' => $esError];
}

function mostrarMensaje(): void
{
    $mensaje = $_SESSION['admin_mensaje'] ?? null;
    unset($_SESSION['admin_mensaje']);
    if ($mensaje !== null) {
        $color = $mensaje['error'] ? '#8b0000' : '#166534';
        $rol = $mensaje['error'] ? 'alert' : 'status';
        echo '<p role="' . $rol . '" style="color:' . $color . '">' . e($mensaje['texto']) . '</p>';
    }
}

function redirigir(string $ruta): never
{
    header('Location: ' . $ruta);
    exit;
}

function datosProducto(array $origen): array
{
    $sku = trim((string) ($origen['sku'] ?? ''));
    $nombre = trim((string) ($origen['nombre'] ?? ''));
    $descripcion = trim((string) ($origen['descripcion'] ?? ''));
    $marca = trim((string) ($origen['marca'] ?? ''));
    $categoria = (string) ($origen['categoria'] ?? '');
    $precio = filter_var($origen['precio'] ?? null, FILTER_VALIDATE_FLOAT);
    if ($sku === '' || $nombre === '' || $descripcion === '' || $marca === '' || $precio === false || $precio < 0 || !in_array($categoria, CATEGORIAS, true)) {
        throw new InvalidArgumentException('Revisa los campos obligatorios del producto.');
    }
    return compact('sku', 'nombre', 'descripcion', 'marca', 'categoria', 'precio') + ['activo' => isset($origen['activo']) ? 1 : 0];
}

function datosVariantes(array $origen): array
{
    $tallas = $origen['talla'] ?? [];
    $colores = $origen['color'] ?? [];
    $stocks = $origen['stock'] ?? [];
    $ids = $origen['variante_id'] ?? [];
    $variantes = [];
    foreach ($tallas as $indice => $talla) {
        $talla = trim((string) $talla);
        $color = trim((string) ($colores[$indice] ?? ''));
        $stock = filter_var($stocks[$indice] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
        if ($talla === '' && $color === '' && $stock === false) {
            continue;
        }
        if ($talla === '' || $color === '' || $stock === false) {
            throw new InvalidArgumentException('Cada variante necesita talla, color y stock válido.');
        }
        $variantes[] = ['id' => filter_var($ids[$indice] ?? null, FILTER_VALIDATE_INT), 'talla' => $talla, 'color' => $color, 'stock' => $stock];
    }
    if ($variantes === []) {
        throw new InvalidArgumentException('Añade al menos una variante.');
    }
    return $variantes;
}

function archivoImagen(): ?array
{
    $archivo = $_FILES['imagen'] ?? null;
    if ($archivo === null || $archivo['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($archivo['error'] !== UPLOAD_ERR_OK || $archivo['size'] > 2 * 1024 * 1024) {
        throw new InvalidArgumentException('La imagen no se ha podido subir o supera 2 MB.');
    }
    $extension = strtolower(pathinfo((string) $archivo['name'], PATHINFO_EXTENSION));
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($archivo['tmp_name']);
    $permitidas = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];
    if (!isset($permitidas[$extension]) || $permitidas[$extension] !== $mime) {
        throw new InvalidArgumentException('La imagen debe ser JPG, PNG o WebP.');
    }
    return ['temporal' => $archivo['tmp_name'], 'extension' => $extension];
}
