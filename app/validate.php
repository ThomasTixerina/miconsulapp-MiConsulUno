<?php

header('Content-Type: text/html; charset=utf-8');
session_start();
include ("db.php");

$sql3 = mysql_query("SELECT userlimit,nombre FROM practica WHERE id='".$_SESSION["practica_id"]."'");
if (mysql_num_rows($sql3)>0){
    $row3 = mysql_fetch_assoc($sql3);
    $userlimit = $row3["userlimit"];
    $nombre_clinica = $row3["nombre"];
    if ($rows>=$userlimit){
        die(echo_json("error","Ha llegado al l&iacute;mite de creaci&oacute;n de usuarios.".$row3["userlimit"]));
    }
}


function send_welcome($nombre,$apellidop,$genero,$username,$email,$nombrecon){
    $aogender = ($genero=="femenino"?"a":"o");

    $to = $email;

    $subject = '¡Bienvenid'.$aogender.' a MiConsul!';

    $headers = "From: MiConsul <miconsul@miconsul.com> \r\n";
    $headers .= "Reply-To: MiConsul <miconsul@miconsul.com> \r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";

    if ($_SESSION["practica_id"]<>""){
        $submsg = 'Usted ha sido registrad'.$aogender.' en <i>'.htmlentities($nombrecon).'</i> por el administrador de sistema.<br />Si usted no conoce su contrase&ntilde;a, solic&iacute;tela con su administrador.';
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

}











if (isset($_POST['nombre']) && 
    isset($_POST['apellidop']) && 
    isset($_POST['email']) &&
    isset($_POST['username']) && 
    isset($_POST['password'])
    )
{
    //Prevent SQL injections
    $nombre = mysql_real_escape_string(utf8_decode($_POST['nombre']));
    $apellidop = mysql_real_escape_string(utf8_decode($_POST['apellidop']));
    $apellidom = mysql_real_escape_string(utf8_decode($_POST['apellidom']));
    $cargo = mysql_real_escape_string(utf8_decode($_POST['cargo']));
    $email = mysql_real_escape_string(utf8_decode($_POST['email']));
    $username = mysql_real_escape_string(utf8_decode($_POST['username']));
    //$password = mysql_real_escape_string(utf8_decode($_POST['password']);
    $direccion = mysql_real_escape_string(utf8_decode($_POST['direccion']));
    $telefono = mysql_real_escape_string(utf8_decode($_POST['telefono']));
    $celular = mysql_real_escape_string(utf8_decode($_POST['celular']));
    $telefonoalt = mysql_real_escape_string(utf8_decode($_POST['telefonoalt']));
    $nacimiento = mysql_real_escape_string(utf8_decode($_POST['nacimiento']));
    $genero = mysql_real_escape_string(utf8_decode($_POST['genero']));
    $nombrecon = mysql_real_escape_string(utf8_decode($_POST['nombrecon']));
    $ubicacioncon = mysql_real_escape_string(utf8_decode($_POST['ubicacioncon']));
    $direccioncon = mysql_real_escape_string(utf8_decode($_POST['direccioncon']));
    $telefonocon = mysql_real_escape_string(utf8_decode($_POST['telefonocon']));
    if (isset($_POST['sucursal_id'])){
    $sucursal_id = mysql_real_escape_string(utf8_decode(implode(",",$_POST['sucursal_id'])));
    }


    //Get MD5 hash of password
    $password = md5($_POST['password']);

    //Check to see if username exists
    $sql = mysql_query("SELECT * FROM users WHERE username = '" . $username ."'");
    if (mysql_num_rows($sql) > 0)
    {
        die(echo_json("error","Ya existe alguien registrado con ese nombre de usuario: <i>$username</i>."));
    }
    $sql = mysql_query("SELECT * FROM users WHERE email = '" . $email . "'");
    if (mysql_num_rows($sql) > 0)
    {
        die(echo_json("error","Ya existe alguien registrado con ese correo electr&oacute;nico."));
    }


    mysql_query("SET AUTOCOMMIT=0");
    mysql_query("START TRANSACTION");
    
    
    if ($_SESSION["practica_id"]<>""){
        $practica_id = $_SESSION["practica_id"];
    } else {
        $ospospractica = mysql_query("INSERT INTO practica (nombre, direccion, telefono, admin) 
        VALUES ( '$nombrecon', '$direccioncon', '$telefonocon', '$username')") or
        die(echo_json("error","No fue posible registrar a $nombrecon en la base de datos."));
        //$sql = mysql_query("SELECT * FROM practica WHERE admin = '" . $username . "'");
        //$row = mysql_fetch_assoc($sql);
        //$practica_id = $row["id"];
        $practica_id = mysql_insert_id($con);
        $cargo = 1;
        
        function array_categorias(){
            global $practica_id;
            $sql = mysql_query("SELECT * FROM cat_materiales WHERE practica_id='$practica_id'") or die(echo_json("error","Error en la base de datos."));
            $sql2 = mysql_query("SELECT * FROM cat_materiales WHERE practica_id=1") or die(echo_json("error","Error en la base de datos."));
            if ($sql){
                $categorias = array();
                while ($row = mysql_fetch_assoc($sql)){
                $row2 = mysql_fetch_assoc($sql2);
                    array_push($categorias,array($row2["id"],"categoria" => $row["categoria"], "newid" => $row["id"]));
                }
            }
            return $categorias;
        }
        function array_materiales(){
            global $practica_id;
            $sql = mysql_query("SELECT * FROM materiales WHERE practica_id='$practica_id'") or die(echo_json("error","Error en la base de datos."));
            $sql2 = mysql_query("SELECT * FROM materiales WHERE practica_id=1") or die(echo_json("error","Error en la base de datos."));
            if ($sql){
                $categorias = array();
                while ($row = mysql_fetch_assoc($sql)){
                $row2 = mysql_fetch_assoc($sql2);
                    array_push($categorias,array($row2["id"],"material" => $row["material"], "newid" => $row["id"]));
                }
            }
            return $categorias;
        }
        function array_servicios($mats){
            $materiales = explode(",",$mats);
            $arreglo_mats = array_materiales();
            $materiales_arr = array();
            foreach ($materiales as $material){
                array_push($materiales_arr,$arreglo_mats[$material-1]["newid"]);
            }
            return $materiales_arr;
        }
        
        
        function copy_master_table($table,$practica_id){
            $sql = mysql_query("SELECT * FROM $table WHERE practica_id='1'");
            //$i=0;
            while ($row = mysql_fetch_assoc($sql)){
                $row["practica_id"] = $practica_id;
                switch ($table){
                    case "materiales": $catego = array_categorias();$row["categoria"] = $catego[$row["categoria"]-1]["newid"];break;
                    case "ospos_items": $materiales_arr = array_servicios($row["materiales"]);$row["materiales"] = implode(",",$materiales_arr);
                }
                /*if ($row["id"]){$row["id"] = null;}
                if ($row["item_id"]){$row["item_id"] = null;}
                if ($row["supplier_id"]){$row["supplier_id"] = null;}*/
                unset($row["id"]);
                unset($row["item_id"]);
                unset($row["supplier_id"]);
                unset($row["item_number"]);
                $sql2 = "INSERT INTO $table (".mysql_real_escape_string(implode(',',array_keys($row))).") VALUES (".("'".implode('\',\'',array_values($row))."'").")";
                mysql_query($sql2) or die(echo_json("error","No fue posible registrar una copia de la base de datos maestra."));
                
                //echo $table=="ospos_items"?($i==0?$sql2:""):"";
                //$i++;
            }
        }

        // mysql_query("CALL copy_cat_materiales($practica_id)") or die(echo_json("error","Error llamando al SP copy_cat_materiales | DB Error: " . mysql_error()));
        // mysql_query("CALL copy_cat_tipo_usuarios($practica_id)") or die(echo_json("error","Error llamando al SP copy_cat_tipo_usuarios | DB Error: " . mysql_error()));
        // mysql_query("CALL copy_especialidades($practica_id)") or die(echo_json("error","Error llamando al SP copy_especialidades | DB Error: " . mysql_error()));
        
        // if($_POST['db']=="1"){
        //     mysql_query("CALL copy_materiales($practica_id)") or die(echo_json("error","No fue posible hacer el copy_master_table de materiales | DB Error: " . mysql_error()));
        //     mysql_query("CALL copy_ospos_items($practica_id)") or die(echo_json("error","No fue posible hacer el copy_master_table de ospos_item | DB Error: " . mysql_error()));
        // }

        $result = mysql_query("CALL copy_cat_materiales($practica_id)");
        if ($result === false){
            echo_json("error","Error llamando al SP copy_cat_materiales | DB Error: " . mysql_error());
            $safe_log_text = mysql_real_escape_string(mysql_error());
            mysql_query("INSERT INTO logging(log_text, error_type) VALUES('$safe_log_text', 'error')");
        }else{
            mysql_query("INSERT INTO logging(log_text, error_type) VALUES('Successfully called SP copy_cat_materiales','success')");
        }
        $result = mysql_query("CALL copy_cat_tipo_usuarios($practica_id)");
        if ($result === false){
            echo_json("error","Error llamando al SP copy_cat_tipo_usuarios | DB Error: " . mysql_error());
            $safe_log_text = mysql_real_escape_string(mysql_error());
            mysql_query("INSERT INTO logging(log_text, error_type) VALUES('$safe_log_text', 'error')");
        }else{
            mysql_query("INSERT INTO logging(log_text, error_type) VALUES('Successfully called SP copy_cat_tipo_usuarios','success')");
        }
        $result = mysql_query("CALL copy_especialidades($practica_id)");
        if ($result === false){
            echo_json("error","Error llamando al SP copy_especialidades | DB Error: " . mysql_error());
            $safe_log_text = mysql_real_escape_string(mysql_error());
            mysql_query("INSERT INTO logging(log_text, error_type) VALUES('$safe_log_text', 'error')");
        }else{
            mysql_query("INSERT INTO logging(log_text, error_type) VALUES('Successfully called SP copy_especialidades','success')");
        }
        if($_POST['db']=="1"){

            $result = mysql_query("CALL copy_materiales($practica_id)");
            if ($result === false){
                echo_json("error","Error llamando al SP copy_materiales | DB Error: " . mysql_error());
                $safe_log_text = mysql_real_escape_string(mysql_error());
                mysql_query("INSERT INTO logging(log_text, error_type) VALUES('$safe_log_text', 'error')");
            }else{
                mysql_query("INSERT INTO logging(log_text, error_type) VALUES('Successfully called SP copy_materiales','success')");
            }

            $result = mysql_query("CALL copy_ospos_items($practica_id)");
            if ($result === false){
                echo_json("error","Error llamando al SP copy_ospos_items | DB Error: " . mysql_error());
                $safe_log_text = mysql_real_escape_string(mysql_error());
                mysql_query("INSERT INTO logging(log_text, error_type) VALUES('$safe_log_text', 'error')");
            }else{
                mysql_query("INSERT INTO logging(log_text, error_type) VALUES('Successfully called SP copy_ospos_items','success')");
            }

        }
        
    }
    $registerdate = date("Y-m-d H:i:s");
    $person_data = array(
        'practica_id'=>$practica_id,
		'first_name'=>"'".$nombre."'",
		'last_name'=>"'".$apellidop."'",
		'last_name2'=>"'".$apellidom."'",
		'genero'=>"'".$genero."'",
		'phone_number'=>"'".$telefono."'",
		'celular'=>"'".$celular."'",
		'nacimiento'=>"'".$nacimiento."'",
		'address_1'=>"'".$direccion."'"
    );
    
    $ospospeople = mysql_query("INSERT INTO ospos_people (".implode(',',array_keys($person_data)).") VALUES (".implode(',',array_values($person_data)).")")
        or die(echo_json("error","Error al registrar a $nombre $apellidop en la base de datos."));
	$inserted_id = mysql_insert_id();
        
    if ($_SESSION["practica_id"]<>""){
        $practica_id = $_SESSION["practica_id"];
        $sucursales = explode(",",$sucursal_id);
        foreach($sucursales as $value){
            $sql = mysql_query("SELECT personal_ids FROM ospos_sucursales WHERE id='$value' AND practica_id='$practica_id'") or die(echo_json("error","123"));
            $row = mysql_fetch_assoc($sql);
            $personal_ids_orig = explode(",",$row["personal_ids"]);
            $pids = array_push($personal_ids_orig,(string)$inserted_id);
            $personal_ids_orig = array_unique($personal_ids_orig);
            $personal_ids = trim(str_replace(",,",",",implode(",",$personal_ids_orig)),",");
            mysql_query("UPDATE ospos_sucursales SET personal_ids='$personal_ids' WHERE id='$value' AND practica_id='$practica_id'") or die(echo_json("error","aaa"));
            //echo $personal_ids;
            
        }
    } else {
    $ospossucursal = mysql_query("INSERT INTO ospos_sucursales (nombre, direccion, telefono, practica_id, personal_ids)
        VALUES ('$nombrecon', '$direccioncon', '$telefonocon', '$practica_id', '$inserted_id')") or
        die(echo_json("error","No fue posible registrar a $nombrecon en la base de datos."));
    }
        
    $employee_data=array(
        'practica_id'=>"'".$practica_id."'",
        'person_id'=>$inserted_id,
		'username'=>"'".$username."'",
		'password'=>"'".$password."'"
	);
    $osposemployees = mysql_query("INSERT INTO ospos_employees (".implode(',',array_keys($employee_data)).") VALUES (".implode(',',array_values($employee_data)).")")
        or die(echo_json("error","Error al registrar a ".$employee_data["username"].mysql_error()." en la base de datos."));
    //$inserted_id = mysql_insert_id();
    $ospospermissions = mysql_query("INSERT INTO ospos_permissions (module_id,person_id) VALUES ('sales','$inserted_id')")
        or die(echo_json("error","Error al registrar los permisos en la base de datos."));
    $ospospermissions2 = mysql_query("INSERT INTO ospos_permissions (module_id,person_id) VALUES ('customers','$inserted_id')")
        or die(echo_json("error","Error al registrar los permisos en la base de datos."));
    if ($cargo=="1" || $cargo=="2"){
        $ospospermissions3 = mysql_query("INSERT INTO ospos_permissions (module_id,person_id) VALUES ('reports','$inserted_id')")
            or die(echo_json("error","Error al registrar los permisos en la base de datos."));
    } else {
        $ospospermissions3 = 1;
    }
    
    $osposusers = mysql_query("INSERT INTO users (id,practica_id, cargo, nombre, apellidop, apellidom, email, username, password, direccion, telefono, celular, telefonoalt, nacimiento, genero,registerdate, eliminado) 
        VALUES ('$inserted_id', '$practica_id', '$cargo', '$nombre', '$apellidop', '$apellidom', '$email', '$username', '$password', '$direccion', '$telefono', '$celular', '$telefonoalt', '$nacimiento', '$genero', '$registerdate', '')")
         or die(echo_json("error","Error al registrar a $nombre $apellidop en la base de datos."));
    if ($osposusers && $ospospeople && $osposemployees && $ospospermissions && $ospospermissions2 && $ospospermissions3){
        mysql_query("COMMIT");
    } else {        
        mysql_query("ROLLBACK");
    }
    send_welcome($nombre,$apellidop,$genero,$username,$email,$nombre_clinica);
    echo echo_json("ok",$username);

}

?>