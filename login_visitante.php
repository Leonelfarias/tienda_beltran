<?php
require_once("includes/seguridad.php");
require_once("Controladores/UsuarioControlador.php");
require_once("PHPMailer-master/enviar_mail.php");

$errors = [];
$nombre = $usuario = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	verificarCsrf();

	$nombre = trim($_POST["nombre"] ?? '');
	$usuario = trim($_POST["usuario"] ?? '');
	$password = $_POST["password"] ?? '';
	$con_password = $_POST["con_password"] ?? '';
	$email = trim($_POST["email"] ?? '');

	if (UsuarioControlador::isNull($nombre, $usuario, $password, $con_password, $email)) {
		$errors[] = "Completá todos los campos.";
	}
	if (!UsuarioControlador::isEmail($email)) {
		$errors[] = "El mail no es válido.";
	}
	if (strlen($password) < 8) {
		$errors[] = "La contraseña tiene que tener al menos 8 caracteres.";
	}
	if (!UsuarioControlador::validaPassword($password, $con_password)) {
		$errors[] = "Las contraseñas no coinciden.";
	}
	if (UsuarioControlador::Usuario_Existe($usuario)) {
		$errors[] = "Ese nombre de usuario ya está en uso.";
	}
	if (UsuarioControlador::Email_Existe($email)) {
		$errors[] = "El mail ya está registrado con otro usuario.";
	}

	if (count($errors) === 0) {
		$token = UsuarioControlador::generateToken();
		// Estado 2 = pendiente de activación; tipo 2 = cliente.
		$registro = (int) UsuarioControlador::Insertar($usuario, password_hash($password, PASSWORD_DEFAULT), $nombre, $email, 2, 2, $token);

		if ($registro > 0) {
			$url = BASE_URL . '/activar.php?id=' . $registro . '&token=' . $token;
			$cuerpo = "Hola " . e($nombre) . ":<br><br>Para terminar el registro hacé click en el siguiente link: <a href='" . e($url) . "'>Activar cuenta</a>";

			if (enviar($email, $cuerpo)) {
				redirigir('login.php', 'Te mandamos un mail a ' . $email . ' para activar tu cuenta.');
			}
			redirigir('login.php', 'La cuenta se creó, pero no se pudo enviar el mail de activación. Revisá MAIL_USER y MAIL_PASS en config.php.');
		}
		$errors[] = "Error al registrarse. Probá de nuevo.";
	}
}

require("templates/head.php");
require("templates/header.php");
?>

<section class="listadop container">

<br>
            
<div class= "row">
        <div class= "col-md-6 mx-auto">
 
 <div class="card">
          <div class="card-header">Registrarse</div>
          <div class="card-body text-center">
          <div class="card-text">

            	 
				 <?php require("flash_message.php"); ?>
			
			<?php UsuarioControlador::resultBlock($errors); ?>
			<form action="" method="POST">
				<?php echo campoCsrf(); ?>
              
     
							
							<div class="form-group">
								
								<div class="col-md-12">
									<input type="text" class="form-control" name="nombre" placeholder="Nombre" value="<?php echo e($nombre); ?>" aria-label="Nombre" required >
								</div>
							</div>
							
							<div class="form-group">
								
								<div class="col-md-12">
									<input type="text" class="form-control" name="usuario" placeholder="Usuario" value="<?php echo e($usuario); ?>" aria-label="Usuario" required>
								</div>
							</div>
							
							<div class="form-group">
							
								<div class="col-md-12">
									<input type="password" class="form-control" name="password" placeholder="Contraseña (mínimo 8 caracteres)" minlength="8" autocomplete="new-password" aria-label="Contraseña" required>
								</div>
							</div>
							
							<div class="form-group">
								
								<div class="col-md-12">
									<input type="password" class="form-control" name="con_password" placeholder="Confirmar contraseña" minlength="8" autocomplete="new-password" aria-label="Confirmar contraseña" required>
								</div>
							</div>
							
							<div class="form-group">
						
								<div class="col-md-12">
									<input type="email" class="form-control" name="email" placeholder="Email" value="<?php echo e($email); ?>" aria-label="Email" required>
								</div>
							</div>
							
						
							
							<div class="form-group">                                      
								<div class="col-md-offset-3 col-md-12">
									<button id="btn-signup" name="Guardar" type="submit" class="btn btn-info"><i class="icon-hand-right"></i>Registrar</button> 
								</div>
							</div>
			
          
          </form>
		  
		   </div>
       <!-- card text -->
       </div>
       <!-- text center -->
       </div>
       <!-- card -->
		</div> <!-- /col-md-6 -->

    </div> <!-- row -->

    <br>

  </section>
   <?php require ("templates/footer.php"); ?>