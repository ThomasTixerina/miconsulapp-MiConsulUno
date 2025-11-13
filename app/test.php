<?php

header('Content-Type: text/html; charset=utf-8');
session_start();
include ("db.php");

if (1==1)
{
    //Prevent SQL injections
    $nombre = "Gerardo";
    $apellidop = "Garza";
    $apellidom = "Gonzalez";
    $cargo = "4";
    $email = "g@rza.com";
    $username = "gerardo";
    //$password = mysql_real_escape_string(utf8_decode($_POST['password']);
    $direccion = mysql_real_escape_string(utf8_decode($_POST['direccion']));
    $telefono = mysql_real_escape_string(utf8_decode($_POST['telefono']));
    $celular = mysql_real_escape_string(utf8_decode($_POST['celular']));
    $telefonoalt = mysql_real_escape_string(utf8_decode($_POST['telefonoalt']));
    $nacimiento = mysql_real_escape_string(utf8_decode($_POST['nacimiento']));
    $genero = mysql_real_escape_string(utf8_decode($_POST['genero']));
    $nombrecon = mysql_real_escape_string(utf8_decode($_POST['nombrecon']));
    $direccioncon = mysql_real_escape_string(utf8_decode($_POST['direccioncon']));
    $telefonocon = mysql_real_escape_string(utf8_decode($_POST['telefonocon']));


    //Get MD5 hash of password
    $password = md5("gerardo");

    //Check to see if username exists
    $sql = mysqli_query("SELECT * FROM users WHERE username = '" . $username ."'");
    if (mysql_num_rows($sql) > 0)
    {
        die();
    }
    $sql = mysqli_query("SELECT * FROM users WHERE email = '" . $email . "'");
    if (mysql_num_rows($sql) > 0)
    {
        die();
    }


    mysqli_query("SET AUTOCOMMIT=0");
    mysqli_query("START TRANSACTION");
    
    
    if ($_SESSION["practica_id"]<>""){
        $practica_id = $_SESSION["practica_id"];
    } else {
        $ospospractica = mysqli_query("INSERT INTO practica (nombre, direccion, telefono, admin) 
        VALUES ( '$nombrecon', '$direccioncon', '$telefonocon', '$username')") or
        die();
        //$sql = mysqli_query("SELECT * FROM practica WHERE admin = '" . $username . "'");
        //$row = mysql_fetch_assoc($sql);
        //$practica_id = $row["id"];
        $practica_id = mysql_insert_id($con);
    }
    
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
    
    $ospospeople = mysqli_query("INSERT INTO ospos_people (".implode(',',array_keys($person_data)).") VALUES (".implode(',',array_values($person_data)).")") or die();
	$inserted_id = mysql_insert_id();
    $employee_data=array(
        'practica_id'=>"'".$practica_id."'",
        'person_id'=>$inserted_id,
		'username'=>"'".$username."'",
		'password'=>"'".$password."'"
	);
    $osposemployees = mysqli_query("INSERT INTO ospos_employees (".implode(',',array_keys($employee_data)).") VALUES (".implode(',',array_values($employee_data)).")") or die();
    //$inserted_id = mysql_insert_id();
    $ospospermissions = mysqli_query("INSERT INTO ospos_permissions (module_id,person_id) VALUES ('sales','$inserted_id')") or die();
    $ospospermissions2 = mysqli_query("INSERT INTO ospos_permissions (module_id,person_id) VALUES ('customers','$inserted_id')") or die();
    if ($cargo=="1" || $cargo=="2" || $cargo=="3"){
        $ospospermissions3 = mysqli_query("INSERT INTO ospos_permissions (module_id,person_id) VALUES ('reports','$inserted_id')") or die();
    } else {
        $ospospermissions3 = 1;
    }
    
    $osposusers = mysqli_query("INSERT INTO users (practica_id, cargo, nombre, apellidop, apellidom, email, username, password, direccion, telefono, celular, telefonoalt, nacimiento, genero, eliminado) 
        VALUES ( '$practica_id', '$cargo', '$nombre', '$apellidop', '$apellidom', '$email', '$username', '$password', '$direccion', '$telefono', '$celular', '$telefonoalt', '$nacimiento', '$genero', '')")
         or die();
    if ($osposusers && $ospospeople && $osposemployees && $ospospermissions && $ospospermissions2 && $ospospermissions3){
        mysqli_query("COMMIT");
    } else {        
        mysqli_query("ROLLBACK");
    }
    echo $username;

}

?>