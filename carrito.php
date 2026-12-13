<?php
/**
 * Acciones del carrito. Se incluye desde templates/header.php, así que
 * procesa los formularios del carrito en cualquier página.
 *
 * El carrito se guarda en $_SESSION['CARRITO'] con el id del producto como clave.
 * El nombre, el precio y el stock SIEMPRE se leen de la base de datos:
 * nunca se confía en lo que manda el navegador.
 */

require_once __DIR__ . '/includes/seguridad.php';
require_once __DIR__ . '/Datos/ProductosDao.php';

$mensaje = "";

/** Busca un producto habilitado por id. Devuelve el array de la fila o null. */
function buscarProductoActivo(int $id): ?array
{
  if ($id <= 0) {
    return null;
  }
  $filas = ProductosDao::listar_productos([$id]);
  if (empty($filas) || (int) $filas[0]['estado'] !== 1) {
    return null;
  }
  return $filas[0];
}

function responderJson(int $codigo, array $datos): void
{
  http_response_code($codigo);
  header('Content-Type: application/json; charset=utf-8');
  echo json_encode($datos);
  exit;
}

if (isset($_POST['btnAccion'])) {

  $esAjax = $_POST['btnAccion'] === 'Actualizar';

  if (!csrfValido()) {
    if ($esAjax) {
      responderJson(400, ['message' => 'La sesión venció. Recargá la página.']);
    }
    $mensaje = "La sesión venció. Recargá la página e intentá de nuevo.";
  } else {

    switch ($_POST['btnAccion']) {
      case 'Agregar':
        $id = (int) ($_POST['id_producto'] ?? 0);
        $producto = buscarProductoActivo($id);

        if ($producto === null) {
          $mensaje = "El producto no existe o no está disponible.";
        } elseif ((int) $producto['stock'] < 1) {
          $mensaje = "No hay stock de " . $producto['nombre'] . ".";
        } elseif (isset($_SESSION['CARRITO'][$id])) {
          $mensaje = "El producto ya está en el carrito.";
        } else {
          $_SESSION['CARRITO'][$id] = [
            'id_producto' => $id,
            'nombre'      => $producto['nombre'],
            'precio'      => (float) $producto['precio'],
            'stock'       => (int) $producto['stock'],
            'cantidad'    => 1,
          ];
          $mensaje = "Producto agregado al carrito";
        }
        break;

      case 'Eliminar':
        $id = (int) ($_POST['id_producto'] ?? 0);
        unset($_SESSION['CARRITO'][$id]);
        $mensaje = "Producto quitado del carrito";
        break;

      case 'VaciarCarrito':
        unset($_SESSION['CARRITO']);
        $mensaje = "Se vació el carrito";
        break;

      case 'Actualizar':
        $items = $_POST['items'] ?? [];
        if (!is_array($items) || empty($items)) {
          responderJson(400, ['message' => 'No llegaron productos para actualizar.']);
        }

        $data = ['items' => [], 'total' => 0];

        foreach ($items as $idProducto => $cantidad) {
          $idProducto = (int) $idProducto;
          $cantidad = (int) $cantidad;

          if (!isset($_SESSION['CARRITO'][$idProducto])) {
            responderJson(400, ['message' => 'Ese producto no está en tu carrito.']);
          }

          $producto = buscarProductoActivo($idProducto);
          if ($producto === null) {
            responderJson(400, ['message' => 'El producto ya no está disponible.']);
          }
          if ($cantidad < 1) {
            responderJson(400, ['message' => 'La cantidad mínima es 1.']);
          }
          if ($cantidad > (int) $producto['stock']) {
            responderJson(400, ['message' => 'No hay suficiente stock de ' . $producto['nombre'] . '.']);
          }

          $_SESSION['CARRITO'][$idProducto]['cantidad'] = $cantidad;
          $_SESSION['CARRITO'][$idProducto]['precio'] = (float) $producto['precio'];
          $_SESSION['CARRITO'][$idProducto]['stock'] = (int) $producto['stock'];

          $data['items'][$idProducto] = $cantidad * (float) $producto['precio'];
        }

        // El total sale de todo el carrito guardado en la sesión.
        foreach ($_SESSION['CARRITO'] as $item) {
          $data['total'] += $item['precio'] * $item['cantidad'];
        }

        responderJson(200, $data);
    }
  }
}
