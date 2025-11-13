<?php
if(isset($_POST['material'])){
    include("../db.php");
    $sql = mysqli_query("SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
    $row = mysql_fetch_assoc($sql);
    $practica_id = $row["practica_id"];
    if (empty($practica_id)) die();
    
    $fields = "";
    $values = "";
    foreach($_POST as $k=>$v){
        $$k=mysql_real_escape_string(utf8_decode($v));
        $fields = $fields.$k.", ";
        $values = $values."'".$$k."', ";
    }
    $fields = $fields."practica_id";
    $values = $values."'".$practica_id."'";
	$fields = $fields.",eliminado";
    $values = $values.",''";
    mysqli_query("INSERT INTO materiales ($fields) VALUES ($values)") or die();
    echo utf8_encode($material);
}
?>