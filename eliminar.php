<?php
// Confirmación antes de inhabilitar un producto. Solo administradores.
require_once("includes/seguridad.php");
requerirAdmin();
verificarCsrf();

require_once("Controladores/ProductoControlador.php");

$prod = ProductoControlador::get_prod_id((int) ($_POST['id'] ?? 0));
if ($prod === null) {
        redirigir('abm.php', 'No existe el producto seleccionado.');
}

require("templates/head.php");
require("templates/header.php");
?>
<section class="listadop container">
        <br>
        <div class="row">
                <div class="col-mx-6 mx-auto">
                        <div class="card">
                                <div class="card-header">¿Desea inhabilitar el producto?</div>
                                <div class="card-body text-center">
                                        <div class="card-text">
                                                <p><?php echo e($prod->getNombre()); ?></p>

                                                <p class="contenedor tamano-1">
                                                        <img src="imagenes/<?php echo e($prod->getImagen()); ?>" alt="<?php echo e($prod->getNombre()); ?>">
                                                </p>

                                                <p>Categoría: <?php echo e($prod->getId_categoria()); ?></p>
                                                <p>Marca: <?php echo e($prod->getId_marca()); ?></p>

                                                <form method="POST" action="abm.php">
                                                        <?php echo campoCsrf(); ?>
                                                        <input type="hidden" name="accion" value="3">
                                                        <input type="hidden" name="id" value="<?php echo (int) $prod->getId_producto(); ?>">
                                                        <button class="btn btn-danger" type="submit"><span class="fa fa-ban"></span> Inhabilitar</button>
                                                        <a href="abm.php" class="btn btn-primary"><i class="fa fa-reply"></i> Volver</a>
                                                </form>
                                        </div>
                                </div>
                        </div>
                </div>
        </div>
        <br>
</section>
<?php require("templates/footer.php") ?>
