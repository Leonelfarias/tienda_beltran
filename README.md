# Tienda WCL · E-commerce de indumentaria deportiva

Sistema web de venta online con catálogo, carrito de compras, panel de administración y reportes de ventas. Proyecto final de la Tecnicatura Superior en Análisis de Sistemas (Instituto Tecnológico Beltrán).

![Catálogo](docs/capturas/catalogo.png)

## Funcionalidades

**Para clientes**
- Catálogo por categorías con buscador
- Carrito de compras: agregar, quitar y modificar cantidades
- Registro de usuarios con activación de cuenta por mail
- Confirmación de compra

**Para el administrador**
- Alta, baja y modificación de productos, con carga de imágenes
- Reporte de ventas y gráfico de los productos más vendidos (datos reales)
- Exportación de ventas a Excel y facturas en PDF
- Habilitar y deshabilitar productos

## Tecnologías

| Capa | Herramientas |
|---|---|
| Backend | PHP 8, PDO |
| Base de datos | MySQL / MariaDB |
| Entorno | Docker y Docker Compose (Apache + PHP 8.3 + MySQL 8) |
| Frontend | HTML, CSS, JavaScript, Bootstrap 4, jQuery, Chart.js |
| Librerías | FPDF (PDF), PHPMailer (mails), DataTables, Toastr, SweetAlert2 |

## Arquitectura

El código está organizado en capas:

```
Entidades/       Clases que representan las tablas (Usuarios, Productos...)
Datos/           Acceso a la base de datos (DAO) con consultas preparadas
Controladores/   Validaciones y lógica de negocio
includes/        Funciones de seguridad compartidas (sesión, roles, CSRF, escape, imágenes)
templates/       Encabezado, menú y pie reutilizables
database/        Script SQL con estructura y datos de ejemplo
```

## Seguridad

| Riesgo | Qué hace el proyecto |
|---|---|
| Acceso indebido al panel | Cada página de administración verifica en el servidor que haya sesión **y** que el usuario sea administrador (`requerirAdmin()`), antes de ejecutar cualquier acción. Ocultar el botón del menú no alcanza. |
| Inyección SQL | Todas las consultas usan PDO con parámetros (`:id`, `?`). Los datos del usuario nunca se pegan dentro del SQL. |
| XSS | Todo lo que se muestra en pantalla pasa por `e()` (`htmlspecialchars`), así un nombre con `<script>` se ve como texto y no se ejecuta. |
| CSRF | Cada formulario que cambia datos lleva un token aleatorio guardado en la sesión. Si el token no coincide, el servidor rechaza el envío. |
| Precios manipulados | El carrito solo recibe el id del producto. Nombre, precio y stock se leen de la base de datos, y se vuelven a validar al pagar. |
| Subida de archivos | Se valida el tipo real del archivo (no la extensión), se limita a 2 MB y se guarda con un nombre aleatorio. |
| Contraseñas | `password_hash` (bcrypt). Las cuentas viejas en `sha1` se actualizan solas en el primer inicio de sesión. |
| Sesiones | Cookie `HttpOnly` y `SameSite=Lax`, nuevo id de sesión al iniciar sesión y cierre de sesión completo. |
| Activación de cuentas | El link del mail lleva un token aleatorio de un solo uso; no alcanza con conocer el id del usuario. |
| Credenciales | Datos de base de datos y mail fuera del código, en `config.php`, que no se sube al repositorio. |

Las funciones de seguridad están juntas en [`includes/seguridad.php`](includes/seguridad.php).

## Cómo ejecutarlo

### Opción 1: con Docker (un solo comando)

Necesitás [Docker Desktop](https://www.docker.com/products/docker-desktop/) abierto.

```bash
git clone https://github.com/Leonelfarias/tienda_beltran
cd tienda_beltran
docker compose up
```

Abrí `http://localhost:8080`. La primera vez, MySQL crea la base y carga los datos demo solo. Para apagarla: `Ctrl + C`. Para empezar con la base limpia otra vez: `docker compose down -v`.

### Opción 2: con XAMPP

1. Instalá [XAMPP](https://www.apachefriends.org/) (Apache + PHP + MySQL).
2. Cloná el repositorio dentro de `C:\xampp\htdocs\`:
   ```bash
   git clone https://github.com/Leonelfarias/tienda_beltran
   ```
3. En phpMyAdmin creá una base llamada `tienda` e importá `database/tienda.sql` (si ya la tenías creada, volvé a importarla: la tabla `usuarios` tiene una columna nueva, `token`).
4. Copiá `config.example.php` como `config.php` y ajustá los datos si hace falta.
5. Abrí `http://localhost/tienda_beltran` en el navegador.

### Usuarios de prueba

| Rol | Usuario | Contraseña |
|---|---|---|
| Administrador | `admin` | `demo1234` |
| Cliente | `cliente` | `demo1234` |

## Capturas

| Carrito | Panel de productos |
|---|---|
| ![Carrito](docs/capturas/carrito.png) | ![Productos](docs/capturas/admin_productos.png) |

| Reporte de ventas | Inicio de sesión |
|---|---|
| ![Ventas](docs/capturas/reporte_ventas.png) | ![Login](docs/capturas/login.png) |

**Factura generada en PDF**

![Factura](docs/capturas/factura.png)

## Autor

**Leonel Farias** · Analista de Sistemas
[LinkedIn](https://www.linkedin.com/in/leonel-farias) · [GitHub](https://github.com/Leonelfarias)
