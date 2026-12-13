<?php
/**
 * Funciones de seguridad que usa todo el sitio:
 *  - e():               escapa texto antes de mostrarlo (evita XSS)
 *  - requerirLogin():   corta el acceso si no hay sesión iniciada
 *  - requerirAdmin():   corta el acceso si el usuario no es administrador
 *  - campoCsrf() / verificarCsrf(): token contra envíos de formularios falsos (CSRF)
 */

require_once __DIR__ . '/../Datos/IniciarSession.php';

iniciarSesionSiNoEstaIniciada();

const TIPO_ADMIN = 1;

/**
 * Escapa un valor para mostrarlo dentro de HTML.
 * Convierte < > " ' & en texto inofensivo, así nadie puede inyectar scripts.
 */
function e($valor): string
{
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

function usuarioLogueado(): bool
{
    return !empty($_SESSION['log']['id_usuario']);
}

function esAdmin(): bool
{
    return usuarioLogueado() && (int) $_SESSION['log']['id_tipo'] === TIPO_ADMIN;
}

function redirigir(string $url, ?string $mensaje = null): void
{
    if ($mensaje !== null) {
        $_SESSION['message'] = $mensaje;
    }
    header('Location: ' . $url);
    exit;
}

/** Llamar al principio de las páginas que necesitan un usuario logueado. */
function requerirLogin(): void
{
    if (!usuarioLogueado()) {
        redirigir('login.php', 'Tenés que iniciar sesión para entrar a esa página.');
    }
}

/** Llamar al principio de las páginas del panel de administración. */
function requerirAdmin(): void
{
    requerirLogin();
    if (!esAdmin()) {
        redirigir('index.php', 'No tenés permiso para entrar a esa página.');
    }
}

/** Devuelve el token CSRF de la sesión (lo crea la primera vez). */
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Campo oculto para poner dentro de cada <form method="POST">. */
function campoCsrf(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

function csrfValido(): bool
{
    $enviado = $_POST['csrf_token'] ?? '';
    return is_string($enviado) && hash_equals(csrfToken(), $enviado);
}

/** Corta la ejecución si un POST llega sin el token correcto. */
function verificarCsrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !csrfValido()) {
        http_response_code(400);
        exit('El formulario venció o no es válido. Volvé atrás, recargá la página e intentá de nuevo.');
    }
}

/**
 * Valida y guarda una imagen subida en la carpeta imagenes/.
 * Devuelve el nombre nuevo del archivo, o null si no se subió nada.
 * Si la imagen no es válida, carga los motivos en $errores.
 */
function guardarImagenSubida(string $campo, array &$errores): ?string
{
    if (empty($_FILES[$campo]['name']) || $_FILES[$campo]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $archivo = $_FILES[$campo];

    if ($archivo['error'] !== UPLOAD_ERR_OK) {
        $errores[] = 'No se pudo subir la imagen.';
        return null;
    }

    if ($archivo['size'] > 2 * 1024 * 1024) {
        $errores[] = 'La imagen tiene que pesar menos de 2 MB.';
        return null;
    }

    // Se mira el contenido real del archivo, no la extensión ni lo que dice el navegador.
    $tiposPermitidos = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp',
    ];
    $tipoReal = (new finfo(FILEINFO_MIME_TYPE))->file($archivo['tmp_name']);

    if (!isset($tiposPermitidos[$tipoReal]) || getimagesize($archivo['tmp_name']) === false) {
        $errores[] = 'El archivo tiene que ser una imagen JPG, PNG, GIF o WEBP.';
        return null;
    }

    // Nombre aleatorio: no se pisan imágenes y nadie elige el nombre ni la extensión.
    $nombreNuevo = bin2hex(random_bytes(8)) . '.' . $tiposPermitidos[$tipoReal];

    if (!move_uploaded_file($archivo['tmp_name'], __DIR__ . '/../imagenes/' . $nombreNuevo)) {
        $errores[] = 'No se pudo guardar la imagen en el servidor.';
        return null;
    }

    return $nombreNuevo;
}
