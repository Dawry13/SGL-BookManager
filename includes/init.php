<?php
/**
 * Archivo de arranque: sesión, conexión y carga de modelos.
 * Se incluye al inicio de cada página ANTES de enviar HTML,
 * para que header("Location: ...") funcione después de un POST.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Tienda.php';
require_once __DIR__ . '/../models/Titulo.php';

$database = new Database();
$db = $database->getConnection();

/** Escapa texto para imprimirlo de forma segura en HTML. */
function e(mixed $valor): string
{
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Devuelve la URL de la portada de un libro (assets/img/portadas/{id}.jpg)
 * o null si no existe la imagen.
 */
function portada(string $idTitulo, string $base = ''): ?string
{
    $archivo = 'assets/img/portadas/' . basename($idTitulo) . '.jpg';
    return is_file(__DIR__ . '/../' . $archivo) ? $base . $archivo : null;
}

/** Guarda un mensaje para mostrarlo en la siguiente página. */
function setFlash(string $tipo, string $mensaje): void
{
    $_SESSION['flash'] = ['tipo' => $tipo, 'mensaje' => $mensaje];
}

/** Redirige y termina la ejecución. */
function redirigir(string $url): never
{
    header("Location: $url");
    exit;
}
