<?php
require("templates/head.php");
require("templates/header.php");
?>
<div class="listadop container">
	<br>
	<h3>Lista del carrito</h3>

	<?php if ($mensaje != "") { ?>
		<div class="alert alert-info"><?php echo e($mensaje); ?></div>
	<?php } ?>

	<?php if (!empty($_SESSION['CARRITO'])) { ?>

		<table class="table table-hover table-condensed table-bordered table-fixed">
			<tbody>
				<tr>
					<th width="40%">Nombre</th>
					<th width="15%" class="text-center">Cantidad</th>
					<th width="20%" class="text-center">Precio</th>
					<th width="20%" class="text-center">Subtotal</th>
					<th width="5%">--</th>
				</tr>

				<?php $total = 0; ?>

				<?php foreach ($_SESSION['CARRITO'] as $producto) { ?>
					<?php
					$id_producto = (int) $producto['id_producto'];
					$sub = $producto['precio'] * $producto['cantidad'];
					$total += $sub;
					?>

					<tr class="js-productos" data-id="<?php echo $id_producto; ?>">
						<td><?php echo e($producto['nombre']); ?></td>

						<td>
							<input type="number" min="1" max="<?php echo (int) $producto['stock']; ?>" step="1"
								class="js-cantidad cantidad form-control" aria-label="Cantidad"
								value="<?php echo (int) $producto['cantidad']; ?>">
						</td>

						<td class="text-center">$ <?php echo number_format($producto['precio'], 2, ',', '.'); ?></td>

						<td class="text-right" id="subtotal_<?php echo $id_producto; ?>">$ <?php echo number_format($sub, 2, ',', '.'); ?></td>

						<td>
							<form action="" method="post">
								<?php echo campoCsrf(); ?>
								<input type="hidden" name="id_producto" value="<?php echo $id_producto; ?>">
								<button class="btn btn-danger" type="submit" name="btnAccion" value="Eliminar">Eliminar</button>
							</form>
						</td>
					</tr>

				<?php } ?>

				<tr>
					<td colspan="3" class="text-right">
						<h3>Total</h3>
					</td>
					<td class="text-right">
						<h3 id="total">$ <?php echo number_format($total, 2, ',', '.'); ?></h3>
					</td>
					<td></td>
				</tr>

				<tr>
					<td colspan="5">
						<div class="row">
							<div class="col-md-6">
								<form action="" method="post">
									<?php echo campoCsrf(); ?>
									<button class="btn btn-warning btn-lg btn-block" type="submit" name="btnAccion" value="VaciarCarrito">Vaciar carrito</button>
								</form>
							</div>

							<div class="col-md-6">
								<form action="pagar.php" method="post" class="formularioPagar">
									<?php echo campoCsrf(); ?>
									<button class="btn btn-primary btn-lg btn-block" type="submit">Proceder a pagar &raquo;</button>
								</form>
							</div>
						</div>

						<br>

						<div class="alert alert-success">
							<small class="form-text text-muted">
								Los productos se enviarán a este correo:
								<?php if (usuarioLogueado()) { ?>
									<h4><?php echo e($_SESSION["log"]["correo"]); ?></h4>
								<?php } else { ?>
									<h4>Iniciá sesión para comprar</h4>
								<?php } ?>
							</small>
						</div>
					</td>
				</tr>
			</tbody>
		</table>

	<?php } else { ?>

		<div class="alert alert-success">
			No hay productos en el carrito...
		</div>

	<?php } ?>
</div>

<script>
	function formatMoney(amount) {
		return new Intl.NumberFormat('es-AR', {
			style: 'currency',
			currency: 'ARS'
		}).format(amount);
	}

	// Manda las cantidades al servidor; el servidor valida el stock y recalcula los precios.
	function updateCart() {
		const items = {};

		$('.js-productos').each((index, fila) => {
			items[$(fila).data('id')] = $(fila).find('.js-cantidad').val();
		});

		$.ajax({
			type: 'POST',
			url: 'carrito.php',
			data: {
				btnAccion: 'Actualizar',
				items: items,
				csrf_token: $('meta[name="csrf-token"]').attr('content')
			},
			dataType: 'json',
		}).done(function(response) {
			Object.keys(response.items).forEach((productId) => {
				$('#subtotal_' + productId).text(formatMoney(response.items[productId]));
			});
			$('#total').text(formatMoney(response.total));
		}).fail(function(err) {
			const mensaje = err.responseJSON ? err.responseJSON.message : 'No se pudo actualizar el carrito';
			toastr.error(mensaje);
		});
	}

	$(document).ready(function() {
		$('.js-cantidad').change(updateCart);
	});

	$('.formularioPagar').submit(function(e) {
		e.preventDefault();

		Swal.fire({
			title: '¿Confirmás la compra?',
			text: 'Pago simulado con MercadoPago',
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {
			if (result.isConfirmed) {
				this.submit();
			}
		});
	});
</script>

<?php require("templates/footer.php"); ?>
