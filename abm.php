<?php
// Panel de productos: solo para administradores.
require_once("includes/seguridad.php");
requerirAdmin();

require_once("Controladores/CategoriaControlador.php");
require_once("Controladores/ProductoControlador.php");

/**
 * Valida los datos del formulario de producto.
 * Devuelve la lista de errores (vacía si está todo bien).
 */
function validarProducto(array $datos): array
{
	$errores = [];
	if (trim($datos['Nombre'] ?? '') === '') {
		$errores[] = 'El nombre del producto no puede estar vacío.';
	}
	if (!is_numeric($datos['Precio'] ?? '') || (float) $datos['Precio'] <= 0) {
		$errores[] = 'El precio tiene que ser un número mayor a 0.';
	}
	if (filter_var($datos['Stock'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) === false) {
		$errores[] = 'El stock tiene que ser un número entero, 0 o más.';
	}
	if ((int) ($datos['Categoria'] ?? 0) <= 0) {
		$errores[] = 'El producto debe tener una categoría asignada.';
	}
	if ((int) ($datos['Marca'] ?? 0) <= 0) {
		$errores[] = 'El producto debe tener una marca asignada.';
	}
	if (trim($datos['Descripcion'] ?? '') === '') {
		$errores[] = 'El producto debe tener una descripción.';
	}
	return $errores;
}

// Las acciones se procesan ANTES de mostrar la página y después se redirige
// (patrón Post/Redirect/Get: si el usuario recarga, no se vuelve a enviar el formulario).
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
	verificarCsrf();

	$id = (int) ($_POST['id'] ?? 0);

	switch ($_POST['accion']) {
		case '1': // Alta
			$errores = validarProducto($_POST);
			if (ProductoControlador::Producto_Existe(trim($_POST['Nombre'] ?? ''))) {
				$errores[] = 'Ya existe un producto con ese nombre.';
			}
			if (empty($errores)) {
				$imagen = guardarImagenSubida('Imagen', $errores);
				if ($imagen === null && empty($errores)) {
					$errores[] = 'El producto tiene que tener una imagen.';
				}
			}

			if (empty($errores)) {
				ProductoControlador::agregar_prod(
					(int) $_POST['Marca'],
					(int) $_POST['Categoria'],
					trim($_POST['Nombre']),
					(float) $_POST['Precio'],
					trim($_POST['Descripcion']),
					trim($_POST['Talle'] ?? ''),
					(int) $_POST['Stock'],
					$imagen
				);
				redirigir('abm.php', 'Producto agregado correctamente.');
			}
			redirigir('abm.php', 'No se pudo agregar: ' . implode(' ', $errores));

		case '2': // Edición
			$actual = ProductoControlador::get_prod_id($id);
			if ($actual === null) {
				redirigir('abm.php', 'El producto no existe.');
			}

			$errores = validarProducto($_POST);
			if (empty($errores)) {
				// La imagen es opcional al editar: si no se sube una nueva, queda la que estaba.
				$imagen = guardarImagenSubida('Imagen', $errores) ?? $actual->getImagen();
			}

			if (empty($errores)) {
				ProductoControlador::editar_prod(
					$id,
					(int) $_POST['Marca'],
					(int) $_POST['Categoria'],
					trim($_POST['Nombre']),
					(float) $_POST['Precio'],
					trim($_POST['Descripcion']),
					trim($_POST['Talle'] ?? ''),
					(int) $_POST['Stock'],
					$imagen
				);
				redirigir('abm.php', 'Producto editado correctamente.');
			}
			redirigir('abm.php', 'No se pudo editar: ' . implode(' ', $errores));

		case '3': // Inhabilitar (baja lógica: el producto queda en las ventas viejas)
			ProductoControlador::InhabilitarProducto($id);
			redirigir('abm.php', 'Producto inhabilitado correctamente.');

		case '4': // Volver a habilitar
			ProductoControlador::HabilitarProducto($id);
			redirigir('abm.php', 'Producto habilitado correctamente.');

		default:
			redirigir('abm.php', 'Acción no válida.');
	}
}

$fila1 = CategoriaControlador::mostrar();
$fila2 = CategoriaControlador::mostrar_marca();

require("templates/head.php");
require("templates/header.php");
?>

<section class="productosabm container">
	<div class="row">

		<div class="col-lg-12">
			<span class="btn btn-primary btn_form" data-toggle="modal" data-target="#agregarnuevosdatosmodal">Agregar nuevo producto <span class="fa fa-plus-circle"></span></span>
		</div>

		<div class="col-md-4">
			<?php require("flash_message.php") ?>
		</div>

		<div class="col-lg-12">
			<?php include('tabla.php') ?>
		</div>

	</div>
</section>

<!-- Modal de alta -->
<div class="modal fade" id="agregarnuevosdatosmodal" tabindex="-1" role="dialog" aria-labelledby="tituloModalAlta" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="tituloModalAlta">Agregar productos nuevos</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<form id="frmnuevo" method="POST" action="abm.php" enctype="multipart/form-data">
					<?php echo campoCsrf(); ?>

					<label for="Nombre">Nombre</label>
					<input class="form-control" type="text" name="Nombre" id="Nombre" placeholder="Ingrese nombre" required>
					<br>

					<label for="Precio">Precio</label>
					<input class="form-control" type="number" min="1" step="0.01" name="Precio" id="Precio" placeholder="Precio del producto" required>
					<br>

					<div class="form-group">
						<div class="input-group mb-3">
							<div class="input-group-prepend">
								<label class="input-group-text" for="Categoria">Categorías</label>
							</div>
							<select class="custom-select" id="Categoria" name="Categoria" required>
								<option value="" selected></option>
								<?php foreach ($fila1 as $valores) { ?>
									<option value="<?php echo (int) $valores['id_categoria']; ?>"><?php echo e($valores['nombre']); ?></option>
								<?php } ?>
							</select>
						</div>
					</div>

					<div class="form-group">
						<div class="input-group mb-3">
							<div class="input-group-prepend">
								<label class="input-group-text" for="Marca">Marcas</label>
							</div>
							<select class="custom-select" id="Marca" name="Marca" required>
								<option value="" selected></option>
								<?php foreach ($fila2 as $valores) { ?>
									<option value="<?php echo (int) $valores['id_marca']; ?>"><?php echo e($valores['nombre']); ?></option>
								<?php } ?>
							</select>
						</div>
					</div>

					<label for="Stock">Stock</label>
					<input class="form-control" type="number" min="0" name="Stock" id="Stock" placeholder="Stock inicial" required>
					<br>

					<div class="form-group">
						<label for="Imagen">Imagen (JPG, PNG, GIF o WEBP, hasta 2 MB)</label>
						<input type="file" name="Imagen" id="Imagen" accept="image/jpeg,image/png,image/gif,image/webp" class="form-control" required>
					</div>

					<label for="Talle">Talle</label>
					<input class="form-control" type="text" name="Talle" id="Talle" placeholder="Ej.: M, L, XL" required>
					<br>

					<label for="Descripcion">Descripción</label>
					<input class="form-control" type="text" name="Descripcion" id="Descripcion" placeholder="Descripción del producto" required>

					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
						<input type="hidden" name="accion" value="1">
						<input type="submit" class="btn btn-success" value="Registrar">
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<?php require("templates/footer.php") ?>

<script>
	$(document).ready(function() {
		$('#iddatatable').DataTable();
	});
</script>
