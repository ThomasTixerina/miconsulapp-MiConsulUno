<?php
define("WEBMASTER_EMAIL", 'miconsul@miconsul.com');
function ValidateEmail($email){
    $regex = '/([a-z0-9_.-]+)'.'@'.'([a-z0-9.-]+){2,255}'.'.'.'([a-z]+){2,10}/i';
    
    if($email == '') { 
    	return false;
    }
    else {
        $eregi = preg_replace($regex, '', $email);
    }
    return empty($eregi) ? true : false;
}
error_reporting (NONE);
$post = (!empty($_POST)) ? true : false;



if($post){
		$name = stripslashes($_POST['name']);
		$email = trim($_POST['email']);
		$message = "Telefono: ".stripslashes($_POST['phone'])."\r\n\r\n".stripslashes($_POST['message']);
        $subject = "Contact Form";

		$error = '';
    
    if(!$name){
        $error .= 'Introducir el nombre.<br />';
    }
    if(!$email){
        $error .= 'Introducir una direcci&oacute;n de correo electr&oacute;nico.<br />';
    }
    if($email && !ValidateEmail($email)){
        $error .= 'Direcci&oacute;n de correo electr&oacute;nico no v&aacute;lida.<br />';
    }
    if(!$error){
        $mail = mail(WEBMASTER_EMAIL, $subject, $message,
     		"From: ".$name." <".$email.">\r\n"
    		."Reply-To: ".$email."\r\n"
    		."X-Mailer: PHP/" . phpversion());
        if($mail){
            echo 'OK';
        }else{
            echo 'NOTOK';
        }
    }else{
		echo '<div class="control-group error"><span class="help-inline">'.$error.'</span></div>';
	}
}
?>