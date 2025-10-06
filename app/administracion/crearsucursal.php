<?php
//header('Cache-Control: no-cache, must-revalidate');
//header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
//header('Content-type: application/json');
session_start();
include ("../db.php");

if (isset($_POST['nombre']) && 
    isset($_POST['direccion']) && 
    isset($_POST['telefono']) && 
    isset($_POST['iva'])
    )
{
    //Prevent SQL injections
    $nombre = mysql_real_escape_string(utf8_decode($_POST['nombre']));
    $direccion = mysql_real_escape_string(utf8_decode($_POST['direccion']));
    $telefono = mysql_real_escape_string(utf8_decode($_POST['telefono']));
    $iva = mysql_real_escape_string(utf8_decode($_POST['iva']));
    
    mysql_query("SET AUTOCOMMIT=0");
    mysql_query("START TRANSACTION");
    
    $practica_id = $_SESSION["practica_id"];

    $sucursal = mysql_query("INSERT INTO ospos_sucursales (practica_id,nombre,direccion,telefono,iva) VALUES ('$practica_id','$nombre','$direccion','$telefono','$iva')")
        or die(echo_json("error","Error al registrar a $nombre en la base de datos."));

    if ($sucursal){
        mysql_query("COMMIT");
    } else {        
        mysql_query("ROLLBACK");
    }
//    echo echo_json('ok',utf8_encode($nombre));

}else{
    echo 'error';
}
?>