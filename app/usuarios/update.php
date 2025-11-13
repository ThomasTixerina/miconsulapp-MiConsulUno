<?php
include("../db.php");
$sql = mysqli_query("SELECT practica_id,cargo,id FROM users WHERE username='".$_SESSION["username"]."' AND password='".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];
$cargo_id = $row["cargo"];
$user_id = $row["id"];

if(isset($_POST['password'])){
   // header('Content-Type: application/json');
    $pass= md5($_POST['password']);
    $pass2=$_POST['password2'];
    $email=mysql_real_escape_string($_POST['email']);
    $nacimiento=mysql_real_escape_string($_POST['nacimiento']);

    $sql2 = mysqli_query("update users set password='$pass',email='$email' ,nacimiento='$nacimiento'  WHERE username='".$_SESSION["username"]."' AND password='".$_SESSION["password"]."'");

    if(!$sql){
        $contenido=array();
        $contenido[]= array('type' => 'Error en al grabar');
      //  echo json_encode($contenido);
        echo echo_json("error","No se recibio correctamente");
    } else{

    $sql2 = mysqli_query("update ospos_employees set password='$pass'  WHERE person_id='".$user_id."' ");

       echo echo_json("ok","Se grabo correctamente.");
    }

    exit();
}

?>