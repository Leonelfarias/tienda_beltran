<?php require("templates/head.php"); ?>
<?php require("templates/header.php"); ?>
<?php require_once("Controladores/ProductoControlador.php"); ?>

<section class="listadop container">

  <?php if ($mensaje != "") { ?>
    <div class="alert alert-success">
      <?php echo e($mensaje); ?>
      <a href="mostrar_carrito.php" class="badge badge-success">Ver carrito</a>
    </div>
  <?php } ?>

  <?php
  $idCategoria = (int) ($_GET['id'] ?? 0);
  $productos = $idCategoria > 0 ? ProductoControlador::get_catalogo($idCategoria) : [];
  ?>

  <div>
    <br>
    <input type="text" name="buscador" id="buscador" placeholder="Buscar..." class="text-center" aria-label="Buscar productos">
    <br><br>

    <div class="row">

      <?php if (count($productos) > 0) { ?>
        <?php foreach ($productos as $prod) { ?>

          <div class="col-md-4 articulo">
            <div class="descripcion">
              <div class="card border-black">

                <div class="contenedor-img">
                  <img src="imagenes/<?php echo e($prod['imagen']); ?>" alt="<?php echo e($prod['nombre']); ?>" class="prod-img">
                </div>

                <div class="card-body">
                  <h5 class="featurette-heading2"><?php echo e($prod["nombre"]); ?></h5>
                  <h4 class="featurette-heading2">Precio: $<?php echo number_format((float) $prod["precio"], 2, ',', '.'); ?></h4>
                  <p class="featurette-heading2">Marca: <?php echo e($prod["Marca"]); ?></p>
                  <p class="featurette-heading2">Talle: <?php echo e($prod["talle"]); ?></p>
                  <p class="featurette-heading2">Stock: <?php echo (int) $prod["stock"]; ?></p>

                  <!-- Solo se manda el id: el precio y el nombre los busca el servidor -->
                  <form action="" method="post">
                    <?php echo campoCsrf(); ?>
                    <input type="hidden" name="id_producto" value="<?php echo (int) $prod["id_producto"]; ?>">
                    <button class="btn btn-success btn-block" name="btnAccion" value="Agregar" type="submit">
                      Agregar al carrito
                    </button>
                  </form>

                  <p class="featurette-heading2 oculta-descripcion">Descripción: <?php echo e($prod["descripcion"]); ?></p>
                </div>
              </div>
            </div>
            <br>
          </div>

        <?php } ?>
      <?php } else { ?>
        <p class="col-12">No hay productos en esta categoría.</p>
      <?php } ?>

    </div> <!-- row -->
  </div>
  <br>
</section>

<?php require("templates/footer.php"); ?>
<script src="js/buscar_productos.js"></script>
