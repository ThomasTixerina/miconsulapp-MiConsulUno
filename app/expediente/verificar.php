<?php
include("../db.php");
$sql = mysqli_query("SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];
if (empty($practica_id)) die();

$nombre= htmlentities($_POST['nombre']);
$apellidop=htmlentities($_POST['apellidop']);
$apellidom=htmlentities($_POST['apellidom']);
$email=htmlentities($_POST['email']);
$phone=htmlentities($_POST['phone']);

if( $nombre=='' || $apellidop==''  || $apellidom==''   ||
    $nombre=='Nombre(s)' || $apellidop=='Apellido Paterno'  || $apellidom=='Apellido Materno'  ){
    exit();
}




$sql = mysqli_query("SELECT * FROM ospos_expedientes WHERE practica_id='$practica_id'
                    and (nombre='$nombre' and apellidop='$apellidop' and apellidom='$apellidom' ) ");
$numero = mysql_num_rows($sql);

if ($numero>0){
    echo '<span style="color:red;">Ya existe ese nombre completo con el mismo correo<br><br><br></span>';
     exit();
}else {
    if($email=='' || $email=='na' || $email=='NA' || $email=='Email') exit();
    $sql = mysqli_query("SELECT * FROM ospos_expedientes WHERE practica_id='$practica_id' and email='$email'");
    $numero = mysql_num_rows($sql);
     if ($numero>0){
         echo 'correo';
         exit();
    }   
}
echo "Correcto";