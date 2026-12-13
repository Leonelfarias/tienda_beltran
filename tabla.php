<?php require_once("Controladores/ProductoControlador.php");


$fila=ProductoControlador::mostrar_prod();


?>


<section class="tabla container">
	<div class="table-responsive">
		<table class="table table-hover table-condensed table-bordered table-fixed" id="iddatatable">
			<thead>
				<tr class="tablat">
					
				<th>Id Producto</th>
				    <th>Nombre</th>
					<th>Precio</th>
					<th>Stock</th>
					<th>Descripcion</th>
					<th>Talle</th>
					<th>Imagen</th>
					<th>Marca</th>
					<th>Categoria</th>
				    
					<th></th>
				</tr>
			</thead>
			<tfoot>
				<tr class="tablab">
				    
				<th>Id Producto</th>
				    <th>Nombre</th>
					<th>Precio</th>
					<th>Stock</th>
					<th>Descripcion</th>
					<th>Talle</th>
					<th>Imagen</th>
					<th>Marca</th>
					<th>Categoria</th>

                    <th></th>
				</tr>
			</tfoot>
			<tbody >
				
					
			<?php
					foreach ($fila as $p) { 
						$estadoProducto = $p["estado"]; ?>
						<tr>
							<td><?php echo (int) $p["id_producto"] ?></td>
							<td><?php echo e($p["nombre"]) ?></td>
							<td><?php echo e($p["precio"]) ?></td>
							<td><?php echo (int) $p["stock"] ?></td>
							<td><?php echo e($p["descripcion"]) ?></td>
							<td><?php echo e($p["talle"]) ?></td>
							<td><img width="150" height="150" src="imagenes/<?php echo e($p["imagen"]) ?>" alt="<?php echo e($p["nombre"]) ?>"></td>
							
							
							<td><?php echo e($p["Marca"]) ?></td>
							<td><?php echo e($p["Categoria"]) ?></td>
						
							<td>
                                
							    
								<?php if (esAdmin()) { ?>
								<?php if ((int) $estadoProducto === 1) { ?>
								
								<form class="formabm" method="POST" action="editar.php">
									<button class="btn btn-warning" type="submit" title="Editar" aria-label="Editar">
										<i class="fa fa-pencil"></i>
									</button>
									<input type="hidden" name="accion" value="2">
									<input type="hidden" name="id" value="<?php echo (int) $p['id_producto']; ?>">
									<?php echo campoCsrf(); ?>

                            	</form>

								<form class="formabm" method="POST" action="eliminar.php">
									<button class="btn btn-danger" type="submit" title="Inhabilitar" aria-label="Inhabilitar">
										<i class="fa fa-trash"></i>
									</button> 
									<input type="hidden" name="accion" value="3">
									<input type="hidden" name="id" value="<?php echo (int) $p['id_producto']; ?>">
									<?php echo campoCsrf(); ?>
								</form>
								
								<?php }else{ ?>
									<form class="formabm" method="POST" action="habilitarProducto.php">
									<button class="btn btn-success" type="submit" title="Habilitar" aria-label="Habilitar">
										<i class="fa fa-check"></i>
									</button> 
									<input type="hidden" name="accion" value="4">
									<input type="hidden" name="id" value="<?php echo (int) $p['id_producto']; ?>">
									<?php echo campoCsrf(); ?>
								</form>
								<?php } //estado ?>
								
								<?php } //existe ?>
							</td>
						</tr> 
					<?php 
						}
				?>

        </tbody>
		</table>
	</div>
</section>





