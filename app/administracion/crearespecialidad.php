<?php

header('Content-Type: text/html; charset=utf-8');
session_start();
include ("../db.php");



if (isset($_POST['nombre']))
{
    //Prevent SQL injections
    $nombre = mysql_real_escape_string(utf8_decode($_POST['nombre']));
    
    mysqli_query("SET AUTOCOMMIT=0");
    mysqli_query("START TRANSACTION");
    
    $practica_id = $_SESSION["practica_id"];

    
    $verificar = mysqli_query("select * from especialidades where practica_id='$practica_id' and especialidad='$nombre'");
    $cantidad=mysql_num_rows($verificar);   

    if($cantidad>0){
        echo_json("error","Ya existe $nombre en la base de datos.");
    } else{
    
    $especialidad = mysqli_query("INSERT INTO especialidades (practica_id,especialidad) VALUES ('$practica_id','$nombre')")
        or die(echo_json("error","Error al registrar a $nombre en la base de datos."));

    if ($especialidad){
        mysqli_query("COMMIT");
    } else {        
        mysqli_query("ROLLBACK");
    }
    echo echo_json("ok",utf8_encode($nombre));
    
    }

}

?>