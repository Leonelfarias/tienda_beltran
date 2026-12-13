<?php
require_once __DIR__ . '/../config_carga.php';




use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
 function enviar($email,$cuerpo){
require 'src/Exception.php';
require 'src/PHPMailer.php';
require 'src/SMTP.php';


 $mail = new PHPMailer(true);

 $mail->IsSMTP(); // enable SMTP
 $mail->SMTPDebug = 0; // debugging: 1 = errors and messages, 2 = messages only
 $mail->SMTPAuth = true; // authentication enabled
 $mail->SMTPSecure = 'tls'; // secure transfer enabled REQUIRED for Gmail
 $mail->Host = "smtp.gmail.com";
 $mail->Port = 587; // or 465
 $mail->IsHTML(true);
 $mail->Username = MAIL_USER;
 $mail->Password = MAIL_PASS;
 $mail->SetFrom(MAIL_USER);
 $mail->Subject = 'Activar Cuenta  - Sistema de Ropa';
 $mail->Body = $cuerpo;
 $mail->AddAddress($email);
 if(!$mail->Send()) {
           echo "<script>alert('El mensaje no fue enviado');</script>";
           echo 'Mailer error: ' . $mail->ErrorInfo;
           } else {
           echo "<script>alert('El ensaje fue enviado');</script>";
                      }
 /*if($mail->Send())
 {
     return true;
 }else
 {
     return false;
 }*/

 

}



?>