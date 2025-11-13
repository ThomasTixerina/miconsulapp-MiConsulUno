<?php
if(isset($_POST)){
    include("../db.php");
    $sql = mysqli_query("SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
    $row = mysql_fetch_assoc($sql);
    $practica_id = $row["practica_id"];

    $nombre=$_POST['nombre'];
    $id=$_POST['id'];
    
    $verificar = mysqli_query("select * from especialidades where practica_id='$practica_id' and especialidad='$nombre' and id<>'$id'");
    $cantidad=mysql_num_rows($verificar);   

    if($cantidad>0){
        echo_json("error","Ya existe $nombre en la base de datos.");
    } else{
    
    
    mysqli_query("UPDATE especialidades SET especialidad='$nombre' WHERE id='$id' AND practica_id='$practica_id'");// or die();
    echo echo_json("ok",utf8_encode("$nombre"));
    }
}
?>