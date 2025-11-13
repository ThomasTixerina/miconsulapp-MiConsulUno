<?php

include ("../db.php");
mysqli_query("INSERT INTO logging(log_text, error_type) VALUES('IN pacientes2.php','info')");

$name = $_POST["name"];
$father_lastname = $_POST["father_lastname"];
$mother_lastname = $_POST["mother_lastname"];

$practica_id = $_SESSION["practica_id"];
mysqli_query("INSERT INTO logging(log_text, error_type) VALUES('Practica found correctly for pacientes2.php','info')");

$query = "SELECT * FROM ospos_people
        INNER JOIN `ospos_expedientes`
        ON (`ospos_people`.`person_id` = `ospos_expedientes`.`id`)
        WHERE 
        1 = 1
        and 
        (
            concat_ws(' ', first_name, last_name, last_name2) LIKE '%$name%'
            OR concat_ws(' ', first_name, last_name, last_name2) LIKE '%$father_lastname%'
            OR concat_ws(' ', first_name, last_name, last_name2) LIKE '%$mother_lastname%'
        )
        and `ospos_expedientes`.`practica_id` = $practica_id
        ORDER BY `ospos_expedientes`.`apellidop` ASC";

$expendientes_result = mysqli_query($query);

if ($expendientes_result === false){
    echo_json("error","Error llamando a pacientes2.php | DB Error: " . mysql_error());
    $safe_log_text = mysql_real_escape_string(mysql_error());
    mysqli_query("INSERT INTO logging(log_text, error_type) VALUES('$safe_log_text', 'error')");
    die();
} else {
    mysqli_query("INSERT INTO logging(log_text, error_type) VALUES('Retrieved data for autocomplete pacientes2.php', 'info')");
}

$suggestions = array();
while ( $row = mysql_fetch_array($expendientes_result) ){
    $suggestions[] = $row;
}

echo json_encode($suggestions);

?>

