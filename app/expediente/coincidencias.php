<?php
include("../db.php");
include("../codigos.php");
header('Content-Type: text/html; charset=iso-8859-1'); 

$sql = mysqli_query("SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];
if (empty($practica_id)) die();

$nombre= htmlentities($_POST['nombre']);
$apellidop=htmlentities($_POST['apellidop']);
$apellidom=htmlentities($_POST['apellidom']);
$email=htmlentities($_POST['email']);
$phone=htmlentities($_POST['phone']==''?"9999999999":$_POST['phone']);

if( $nombre=='' || $apellidop==''  || $apellidom==''   ||
    $nombre=='Nombre(s)' || $apellidop=='Apellido Paterno'  || $apellidom=='Apellido Materno'  ){
//    echo "Error campos no llenados correctamente";
    exit();
}



$sql = mysqli_query("SELECT * FROM ospos_expedientes WHERE practica_id='$practica_id' 
                    and ((nombre like '%$nombre%' and apellidop='$apellidop' and apellidom='$apellidom') 
                    or  (nombre like '%$nombre%' and (apellidop like '%$apellidop%' or apellidom like '%$apellidom%')) 
                    or (telefono like '%$phone%' ))");
$numero = mysql_num_rows($sql);

if ($numero>0){
echo "
<table class='table report'>
<tr>
<td colspan='4'>Posibles coincidencias</td>
</tr>
<tr>
<td>Nombre</td>
<td>A. Pad.</td>
<td>A. Mat.</td>
<td>Telefono</td>
</tr>
";    
while ($fila = mysql_fetch_assoc($sql)) {
    echo " <tr>
    <td>{$fila['nombre']}</td>
    <td>{$fila['apellidop']}</td>
    <td>{$fila['apellidom']}</td>
    <td>{$fila['telefono']}</td>
    </tr>";
}
echo "</table>";

}
