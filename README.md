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
- Reporte de ventas y productos más vendidos
- Exportación de ventas a Excel y facturas en PDF
- Habilitar y deshabilitar productos

## Tecnologías

| Capa | Herramientas |
|---|---|
| Backend | PHP 8, PDO |
| Base de datos | MySQL / MariaDB |
| Frontend | HTML, CSS, JavaScript, Bootstrap 4, jQuery |
| Librerías | FPDF (PDF), PHPMailer (mails), DataTables, Toastr |

## Arquitectura

El código está organizado en capas:

```
Entidades/       Clases que representan las tablas (Usuarios, Productos...)
Datos/           Acceso a la base de datos (DAO) con consultas preparadas
Controladores/   Validaciones y lógica de negocio
templates/       Encabezado, menú y pie reutilizables
database/        Script SQL con estructura y datos de ejemplo
```

## Seguridad

- Contraseñas guardadas con `password_hash` (bcrypt). Las cuentas viejas en `sha1` se actualizan solas en el primer inicio de sesión.
- Consultas preparadas con PDO para evitar inyección SQL.
- Credenciales de base de datos y mail fuera del código, en un archivo `config.php` que no se sube al repositorio.

## Cómo ejecutarlo

1. Instalá [XAMPP](https://www.apachefriends.org/) (Apache + PHP + MySQL).
2. Cloná el repositorio dentro de `C:\xampp\htdocs\`:
   ```bash
   git clone https://github.com/Leonelfarias/tienda_beltran
   ```
3. En phpMyAdmin creá una base llamada `tienda` e importá `database/tienda.sql`.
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
