<?php
require_once("includes/seguridad.php");
require_once("Controladores/UsuarioControlador.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificarCsrf();

    $usuario = trim($_POST['user'] ?? '');
    $password = $_POST['pass'] ?? '';

    if (UsuarioControlador::isNullLogin($usuario, $password)) {
        redirigir('login.php', 'Completá usuario y contraseña.');
    }

    if (!UsuarioControlador::login($usuario, $password)) {
        // Mismo mensaje si falla el usuario o la contraseña: así no se puede averiguar qué usuarios existen.
        redirigir('login.php', 'Usuario o contraseña incorrectos.');
    }

    $user = UsuarioControlador::get_usuario($usuario, $password);

    if ((int) $user->getId_estado() !== 1) {
        redirigir('login.php', 'Tu cuenta está bloqueada o todavía no la activaste.');
    }

    // Nuevo id de sesión al loguearse: evita el robo de sesión por "session fixation".
    session_regenerate_id(true);

    $_SESSION['log'] = [
        "id_usuario" => $user->getId_usuario(),
        "usuario"    => $user->getUsuario(),
        "nombre"     => $user->getNombre(),
        "correo"     => $user->getCorreo(),
        "id_tipo"    => $user->getId_tipo(),
        "id_estado"  => $user->getId_estado(),
    ];

    UsuarioControlador::last_session($user->getId_usuario());

    redirigir('index.php', 'Bienvenido, ' . $user->getNombre() . '.');
}

require("templates/head.php");
require("templates/header.php");
?>

<section class="listadop container">
    <br>
    <div class="row">
        <div class="col-mx-6 mx-auto">
            <div class="card">
                <div class="card-header">Login de usuario</div>
                <div class="card-body text-center">
                    <div class="card-text">

                        <form action="login.php" method="POST" class="form-login">
                            <?php echo campoCsrf(); ?>

                            <?php if (isset($_SESSION['message'])) { ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <?php echo e($_SESSION['message']); ?>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <?php unset($_SESSION['message']); ?>
                            <?php } ?>

                            <div class="row">
                                <div class="col-lg-4">
                                    <label for="user">Usuario:</label>
                                </div>
                                <div class="col-lg-8">
                                    <input type="text" name="user" id="user" placeholder="Ingrese su usuario..." autocomplete="username" required autofocus>
                                </div>
                            </div>
                            <br>

                            <div class="row">
                                <div class="col-lg-4">
                                    <label for="pass">Contraseña:</label>
                                </div>
                                <div class="col-lg-8">
                                    <input type="password" name="pass" id="pass" placeholder="Ingrese contraseña..." autocomplete="current-password" required>
                                </div>
                            </div>
                            <br><br>

                            <div class="row">
                                <div class="col-lg-5">
                                    <button type="submit" class="btn btn-success"><i class="fa fa-user"></i> Ingresar</button>
                                </div>
                                <div class="col-lg-7">
                                    <a href="recupera_pass.php" class="btn btn-primary"><i class="fa fa-key"></i> Olvidé mi contraseña</a>
                                </div>
                            </div>
                            <br><br>

                            <div class="row">
                                <div class="col-lg-12">
                                    <h6>¿Todavía no te registraste?</h6>
                                    <a href="login_visitante.php" class="btn btn-secondary"><i class="fa fa-pencil"></i> Registrarse</a>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <br>
</section>

<?php require("templates/footer.php") ?>
