<?php
require_once __DIR__ . '/../config_carga.php';
require_once __DIR__ . '/src/Exception.php';
require_once __DIR__ . '/src/PHPMailer.php';
require_once __DIR__ . '/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * Envía el mail de activación de cuenta por Gmail.
 * Devuelve true si se envió y false si falló (sin mostrar errores técnicos al usuario).
 */
function enviar($email, $cuerpo): bool
{
    if (MAIL_USER === '' || MAIL_PASS === '') {
        return false; // falta configurar la cuenta en config.php
    }

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->SMTPAuth = true;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Host = 'smtp.gmail.com';
        $mail->Port = 587;
        $mail->CharSet = 'UTF-8';
        $mail->Username = MAIL_USER;
        $mail->Password = MAIL_PASS;
        $mail->setFrom(MAIL_USER, 'Tienda WCL');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = 'Activá tu cuenta - Tienda WCL';
        $mail->Body = $cuerpo;
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('No se pudo enviar el mail: ' . $mail->ErrorInfo);
        return false;
    }
}
