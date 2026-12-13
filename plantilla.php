<?php
// Exporta a Excel los productos más vendidos. Solo administradores.
require_once("includes/seguridad.php");
requerirAdmin();

require_once("Datos/Conexion.php");
require('Exel.php');

$filados = Exportar::exportarConst();

header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=Ventas.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>
<table border="1">
	<thead>
		<tr>
			<th>Nombre</th>
			<th>Cantidad</th>
			<th>Recaudado</th>
		</tr>
	</thead>
	<tbody>
		<?php foreach ($filados as $pr) { ?>
			<tr>
				<td><?php echo e($pr["nombre"]); ?></td>
				<td><?php echo (int) $pr["cantidad"]; ?></td>
				<td><?php echo e($pr["recaudado"]); ?></td>
			</tr>
		<?php } ?>
	</tbody>
</table>
