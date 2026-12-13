<?php
// La sesión se inicia antes de mandar cualquier HTML (si no, PHP no puede enviar la cookie).
require_once __DIR__ . '/../includes/seguridad.php';
?>
<!DOCTYPE html>
<html lang="es">

<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="csrf-token" content="<?php echo e(csrfToken()); ?>">
	<title>Indumentaria WCL</title>

	<!-- Estilos: Bootstrap 4, Font Awesome y Toastr (copias locales en addons/) -->
	<link rel="stylesheet" href="addons/bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" href="addons/fa/css/font-awesome.min.css">
	<link rel="stylesheet" href="addons/toastr/toastr.min.css">
	<link rel="stylesheet" href="css/style.css">

	<!-- Scripts: una sola copia de jQuery, cargada antes que todo lo que depende de ella -->
	<script src="addons/jquery/jquery-3.4.1.min.js"></script>
	<script src="addons/popper/popper.min.js"></script>
	<script src="addons/bootstrap/js/bootstrap.min.js"></script>
	<script src="addons/jquery/jquery.dataTables.min.js"></script>
	<script src="addons/bootstrap/js/dataTables.bootstrap4.min.js"></script>
	<script src="addons/toastr/toastr.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
</head>

<body>
