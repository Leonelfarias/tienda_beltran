<?php
function iniciarSesionSiNoEstaIniciada()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        // La cookie de sesión no se puede leer desde JavaScript (httponly)
        // y no viaja en formularios enviados desde otros sitios (samesite).
        session_set_cookie_params([
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}
