<?php

header('Content-Type: text/html; charset=utf-8');
session_start();
include ("../db.php");



if (isset($_POST['nombre']))
{
    //Prevent SQL injections
    $nombre = mysql_real_escape_string(utf8_decode($_POST['nombre']));
    
    // Get practica_id reliably
    $sql = mysql_query("SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
    $row = mysql_fetch_assoc($sql);
    $practica_id = $row["practica_id"];
    
    if (empty($practica_id)) {
        die(echo_json("error", "Error de sesión: No se pudo obtener practica_id."));
    }

    mysql_query("SET AUTOCOMMIT=0");
    mysql_query("START TRANSACTION");
    

    
    $verificar = mysql_query("select * from cat_zonas where practica_id='$practica_id' and categoria='$nombre'");
    $cantidad=mysql_num_rows($verificar);   

    if($cantidad>0){
        echo echo_json("error","Ya existe $nombre en la base de datos.");
    } else{

        $sql = mysql_query("select max(nivel) as mayor from cat_zonas where practica_id='$practica_id'");
        $row = mysql_fetch_assoc($sql);

        $nivel=($row['mayor']!=null?($row['mayor']+1):1);



        $especialidad = mysql_query("INSERT INTO cat_zonas (practica_id,categoria,nivel,id_pra) VALUES ('$practica_id','$nombre','$nivel','".($nivel - 1)."')")
        or die(echo_json("error","Error al registrar a $nombre en la base de datos."));

    if ($especialidad){
        mysql_query("COMMIT");
    } else {        
        mysql_query("ROLLBACK");
    }
    echo echo_json("ok",utf8_encode($nombre));
    
    }

}

?>