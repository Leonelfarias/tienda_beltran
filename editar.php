<?php
// Formulario de edición de un producto. Solo administradores.
require_once("includes/seguridad.php");
requerirAdmin();
verificarCsrf();

require_once("Controladores/ProductoControlador.php");
require_once("Controladores/CategoriaControlador.php");

$prod = ProductoControlador::get_prod_id((int) ($_POST['id'] ?? 0));
if ($prod === null) {
	redirigir('abm.php', 'No existe el producto seleccionado.');
}

$fila1 = CategoriaControlador::mostrar();
$fila2 = CategoriaControlador::mostrar_marca();

// get_prod_id() trae el NOMBRE de la categoría y de la marca: se usa para dejar elegida la opción actual.
$categoriaActual = $prod->getId_categoria();
$marcaActual = $prod->getId_marca();

require("templates/head.php");
require("templates/header.php");
?>
<section class="listadop container">
	<div class="card">
		<div class="card-header">Editar producto</div>
		<div class="card-body">
			<div class="row">
				<div class="col-md-6 mx-auto">

					<form action="abm.php" method="POST" enctype="multipart/form-data">
						<?php echo campoCsrf(); ?>
						<input type="hidden" name="accion" value="2">
						<input type="hidden" name="id" value="<?php echo (int) $prod->getId_producto(); ?>">

						<div class="form-group">
							<label for="Nombre">Nombre del producto</label>
							<input type="text" name="Nombre" id="Nombre" class="form-control" required value="<?php echo e($prod->getNombre()); ?>" autofocus>
						</div>

						<div class="form-group">
							<label for="Precio">Precio</label>
							<input type="number" min="1" step="0.01" name="Precio" id="Precio" class="form-control" required value="<?php echo e($prod->getPrecio()); ?>">
						</div>

						<div class="form-group">
							<label for="Stock">Stock</label>
							<input type="number" min="0" name="Stock" id="Stock" class="form-control" required value="<?php echo (int) $prod->getStock(); ?>">
						</div>

						<div class="form-group">
							<label for="Categoria">Categoría</label>
							<select class="custom-select" id="Categoria" name="Categoria">
								<?php foreach ($fila1 as $valores) { ?>
									<option value="<?php echo (int) $valores['id_categoria']; ?>" <?php echo $valores['nombre'] === $categoriaActual ? 'selected' : ''; ?>>
										<?php echo e($valores['nombre']); ?>
									</option>
								<?php } ?>
							</select>
						</div>

						<div class="form-group">
							<label for="Marca">Marca</label>
							<select class="custom-select" id="Marca" name="Marca">
								<?php foreach ($fila2 as $valores) { ?>
									<option value="<?php echo (int) $valores['id_marca']; ?>" <?php echo $valores['nombre'] === $marcaActual ? 'selected' : ''; ?>>
										<?php echo e($valores['nombre']); ?>
									</option>
								<?php } ?>
							</select>
						</div>

						<div class="form-group">
							<label for="Imagen">Imagen nueva (opcional, si no elegís ninguna queda la actual)</label>
							<input type="file" name="Imagen" id="Imagen" accept="image/jpeg,image/png,image/gif,image/webp" class="form-control">
							<img src="imagenes/<?php echo e($prod->getImagen()); ?>" alt="Imagen actual" width="200" class="mt-2">
						</div>

						<div class="form-group">
							<label for="Talle">Talle</label>
							<input type="text" name="Talle" id="Talle" class="form-control" required value="<?php echo e($prod->getTalle()); ?>">
						</div>

						<div class="form-group">
							<label for="Descripcion">Descripción</label>
							<input type="text" name="Descripcion" id="Descripcion" class="form-control" required value="<?php echo e($prod->getDescripcion()); ?>">
						</div>

						<button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Guardar</button>
						<a href="abm.php" class="btn btn-primary"><i class="fa fa-reply"></i> Volver</a>
					</form>

				</div>
			</div>
		</div>
	</div>
</section>

<?php require("templates/footer.php") ?>
