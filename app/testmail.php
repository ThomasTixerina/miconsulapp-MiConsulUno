<?php


function send_welcome($nombre,$apellidop,$genero,$username,$email,$nombrecon){
    $aogender = ($genero=="femenino"?"a":"o");

    $to = $email;

    $subject = '¡Bienvenid'.$aogender.' a MiConsul!';

    $headers = "From: MiConsul <miconsul@miconsul.com> \r\n";
    $headers .= "Reply-To: MiConsul <miconsul@miconsul.com> \r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";

    if ($_SESSION["practica_id"]<>""){
        $submsg = 'Usted ha sido registrad'.$aogender.' en <i>'.htmlentities($nombrecon).'</i> por el administrador de sistema.<br />';
    }else{$submsg='';}
    $message = '<html>
        <body style="font-family:sans-serif;">
            <div style="width:650px;">
                <img src="http://miconsul.com/images/logoEmail.jpg" alt="MiConsul" />
                <br />
                <p>Estimad'.$aogender.' <b>'.htmlentities($nombre).' '.htmlentities($apellidop).'</b>,<br />
                '.$submsg.'
                <br />&iexcl;Bienvenid'.$aogender.' al sistema
                <a href="http://miconsul.com">MiConsul</a>! Con &eacute;l podr&aacute; administrar de manera integral y total su
                consultorio odontol&oacute;gico.<br />Creemos que un consultorio eficiente y exitoso es aquel que mantiene organizada la informaci&oacute;n
                de los servicios, los pacientes y el equipo de trabajo.
                <br>
                </p>
                <p>Nombre de usuario: <i>'.htmlentities($username).'</i></p>
                <p>Por motivos de seguridad, no mostramos su contrase&ntilde;a en cualquiera de nuestros correos electr&oacute;nicos.<br />
                Recuerde que MiConsul <b>nunca</b> le pedir&aacute; su contrase&ntilde;a, incluso cuando solicite soporte t&eacute;cnico.<br />

                <br />
                <p>Si tiene cualquier duda, cont&aacute;ctenos por correo electr&oacute;nico,
                <a href="mailto:miconsul@miconsul.com">miconsul@miconsul.com</a>, o por nuestro
                <a href="http://miconsul.com/?a=contacto">formulario de contacto</a>
                y con gusto l'.$aogender.' atenderemos.
                </p>
                <br />
                <p>&iexcl;Muchas gracias por utilizar MiConsul!
                &iexcl;Le deseamos mucho &eacute;xito en su pr&aacute;ctica!
                </p>
                <br />
                --------------------------------------------------------------------<br />
                Lea nuestra <a href="http://miconsul.com/?a=privacidad">Pol&iacute;tica de privacidad</a>
                <br />


            </div>
        </body>
    </html>';

    mail($to,$subject,$message,$headers);
    return $message;

}
echo send_welcome("emmanuel", "trevino", "masculino", "etg","emmanuel.trevino@gmail.com","udem");

?>
