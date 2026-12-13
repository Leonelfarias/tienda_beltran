<?php
require_once("includes/seguridad.php");
require_once("Controladores/UsuarioControlador.php");

// El link del mail trae el id y un token aleatorio: sin el token correcto no se activa nada.
$id = (int) ($_GET['id'] ?? 0);
$token = (string) ($_GET['token'] ?? '');

if ($id > 0 && $token !== '' && UsuarioControlador::activar($id, $token)) {
	redirigir('login.php', 'Cuenta activada. Ya podés iniciar sesión.');
}

redirigir('login.php', 'El link de activación no es válido o ya se usó.');
