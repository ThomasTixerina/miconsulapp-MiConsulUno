<?php
require_once('correo1.php');
//include("class.smtp.php"); // optional, gets called from within class.phpmailer.php if not already loaded

$mail             = new PHPMailer();

$mail->IsSMTP(); // telling the class to use SMTP
$mail->Host       = "miconsuluno.com"; // SMTP server
//$mail->SMTPDebug  = 2;                     // enables SMTP debug information (for testing)
// 1 = errors and messages
// 2 = messages only
$mail->SMTPAuth   = true;                  // enable SMTP authentication
$mail->Host       = "miconsuluno.com"; // sets the SMTP server
$mail->Port       = 25;                    // set the SMTP port for the GMAIL server
$mail->Username   = "ticket@miconsuluno.com"; // SMTP account username
$mail->Password   = "Correo2013!";        // SMTP account password
$mail->From ='ticket@miconsuluno.com';
$mail->FromName = "Corporacion Dental";
$mail->Subject    = "Ticket 3";
$mail->MsgHTML("
<BR> ticket@miconsuluno.com
Gracias por solicitar los servicios legales de PRIA Propiedad Intelectual Avanzada, S.C., en un lapso menor a 5 días hábiles, le daremos respuesta y seguimiento a su solicitud de Análisis de Viabilidad de Invención o Aplicación.<br>
<br>
Agradecemos la confianza depositada en nuestros servicios y le reiteramos que PRIA Propiedad Intelectual Avanzada S.C., se compromete a no divulgar la información proporcionada, ni hacer uso de ninguna clase de su idea, reiterándole que fungimos únicamente como proveedores de un servicio de consultoría de Propiedad Intelectual.<br>
<br>
Que tenga buen día!<br>
Atte.<br>
<br>
STAFF.<br>
Batallón de San Patricio 109 Sur, Piso 17, Col. Valle Oriente<br>
San Pedro Garza García, C.P. 66260<br>
www.priaip.com<br>
Facebook: PRIA Propiedad Intelectual Avanzada<br>
Twitter: @PRIAip<br>
Tumblr: www.pria-ip.tumblr.com<br>
Linked In: <a href='http://www.linkedin.com/company/pria-propiedad-intelectual-avanzada-s-c-?trk=company_name'>Priaip</a><br>
<br>
Please reconsider your environmental responsibility before printing this e-mail<br>

");

$mail->AddAddress("alfonsosandoval@prodigy.net.mx", "Alfonso Sandoval");

if(!$mail->Send()) {
echo "Mailer Error: " . $mail->ErrorInfo;
} else {
echo "Message sent!";
}
 ?>