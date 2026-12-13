<?php
// Configuración de ejemplo. Para usar tus propios datos, copiá este archivo
// como config.php (no se sube a GitHub, está en .gitignore).
// Cada valor se puede pasar también como variable de entorno (así lo usa Docker).

function configuracion(string $nombre, string $porDefecto): string
{
    $valor = getenv($nombre);
    return $valor === false ? $porDefecto : $valor;
}

// Base de datos
define('DB_HOST', configuracion('DB_HOST', 'localhost'));
define('DB_NAME', configuracion('DB_NAME', 'tienda'));
define('DB_USER', configuracion('DB_USER', 'root'));
define('DB_PASS', configuracion('DB_PASS', ''));

// URL donde corre el proyecto (se usa en el mail de activación de cuenta)
define('BASE_URL', configuracion('BASE_URL', 'http://localhost/tienda_beltran'));

// Cuenta de Gmail para enviar mails (usá una contraseña de aplicación, nunca la contraseña real)
define('MAIL_USER', configuracion('MAIL_USER', ''));
define('MAIL_PASS', configuracion('MAIL_PASS', ''));
