<?php
header('Content-Type: text/html; charset=iso-8859-1');
include("../db.php");
$sql = mysqli_query("SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];
if (empty($practica_id)) die();

$numero= htmlentities($_POST['numero']);


$sql = mysqli_query("SELECT
    `events_tt`.`start_date` AS fecha
    , CONCAT( `users`.`nombre`,' ' , `users`.`apellidop`,' ', `users`.`apellidom`) AS doctor
    , CONCAT( `ospos_expedientes`.`nombre`,' ' , `ospos_expedientes`.`apellidop`,' ' , `ospos_expedientes`.`apellidom`) AS paciente
    , `ospos_expedientes`.`telefono`
    , `ospos_expedientes`.`celular`
    , `events_tt`.`event_id`
FROM
    `events_tt`
    INNER JOIN `users` 
        ON (`events_tt`.`section_id` = `users`.`id`)
    INNER JOIN `ospos_expedientes` 
        ON (`events_tt`.`section2_id` = `ospos_expedientes`.`id`)
WHERE (`events_tt`.`event_id`=$numero) and events_tt.practica_id='$practica_id'; ");
$numero = mysql_num_rows($sql);

if ($numero>0){
    $row = mysql_fetch_assoc($sql);
    echo 'Fecha:<b>'.$row['fecha']."</b><br>";
    echo 'Paciente:<b>'.$row['paciente']."</b><br>";
    echo 'Telefono:<b>'.$row['telefono']."</b><br>";
    echo 'Celular:<b>'.$row['celular']."</b><br>";
    echo 'Doctor:<b>'.$row['doctor']."</b><br>";
    exit();
}
