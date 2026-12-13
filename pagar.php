<?php
require_once("includes/seguridad.php");
require_once("Controladores/CompraControlador.php");
require_once("Controladores/DetalleCompraControlador.php");
require_once("Datos/ProductosDao.php");

// Solo se compra con un POST que venga del botón "Proceder a pagar" de este sitio.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  redirigir('mostrar_carrito.php');
}
verificarCsrf();
requerirLogin();

if (empty($_SESSION['CARRITO'])) {
  redirigir('mostrar_carrito.php', 'Tu carrito está vacío.');
}

// Antes de cobrar, se vuelven a leer precio y stock de la base de datos.
$productos = ProductosDao::listar_productos(array_keys($_SESSION['CARRITO']));
$productosPorId = array_column($productos, null, 'id_producto');

$Monto = 0;
foreach ($_SESSION['CARRITO'] as $id => $item) {
  $producto = $productosPorId[$id] ?? null;

  if ($producto === null || (int) $producto['estado'] !== 1) {
    redirigir('mostrar_carrito.php', 'Un producto de tu carrito ya no está disponible.');
  }
  if ($item['cantidad'] > (int) $producto['stock']) {
    redirigir('mostrar_carrito.php', 'No hay stock suficiente de ' . $producto['nombre'] . '.');
  }

  $_SESSION['CARRITO'][$id]['precio'] = (float) $producto['precio'];
  $Monto += (float) $producto['precio'] * $item['cantidad'];
}

$id_compra = (int) CompraControlador::agregar_compra($_SESSION["log"]["id_usuario"], $Monto);
$_SESSION['id_compra'] = $id_compra;

foreach ($_SESSION['CARRITO'] as $id => $item) {
  DetalleCompraControlador::agregar_detalleCompra($id_compra, $id, $item['precio'], $item['cantidad']);
  DetalleCompraControlador::disminuir($id, $item['cantidad']);
}

unset($_SESSION['CARRITO']);

require("templates/head.php");
require("templates/header.php");
?>

<div class="jumbotron container text-center">
  <h1 class="display-4">¡Listo!</h1>
  <hr class="my-4">
  <p class="lead">Pagaste con MercadoPago (simulado) la cantidad de:</p>
  <h4>$ <?php echo number_format($Monto, 2, ',', '.'); ?></h4>
  <p><a href="ExportaPDF.php" target="_blank" class="btn btn-primary"><i class="fa fa-file-pdf-o"></i> Descargar factura</a></p>
  <a href="index.php">Volver al inicio</a>
</div>

<script>
  Swal.fire('Compra exitosa', 'Podés descargar la factura en PDF.', 'success').then((result) => {
    if (result.isConfirmed) {
      window.open('ExportaPDF.php', '_blank');
    }
  });
</script>

<?php require("templates/footer.php") ?>
