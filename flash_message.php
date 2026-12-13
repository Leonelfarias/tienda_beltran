<div class="col-md-6 col-center">
	<?php if (isset($_SESSION['message'])) { // mensaje guardado en la sesión (se muestra una sola vez) ?>
		<div class="alert alert-info alert-dismissible fade show text-center" role="alert">
			<?php echo e($_SESSION['message']); ?>
			<button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
				<span aria-hidden="true">&times;</span>
			</button>
		</div>
		<?php unset($_SESSION['message']); ?>
	<?php } ?>
</div>
