<?php
if(isset($_POST)){
    include("../db.php");
    $sql = mysqli_query("SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
    $row = mysql_fetch_assoc($sql);
    $practica_id = $row["practica_id"];

    $mover=$_POST['dato'];
    $id=$_POST['id'];

    $sql = mysqli_query("select nivel from cat_zonas where practica_id='$practica_id' and id='$id'");
    $row = mysql_fetch_assoc($sql);
    $nivel=$row['nivel'];

    $sql = mysqli_query("select max(nivel) as max from cat_zonas where practica_id='$practica_id' ");
    $row = mysql_fetch_assoc($sql);
    $max=$row['max'];

switch($mover){
    case 'i':
        if($nivel!=1){
            $sql = mysqli_query("update cat_zonas set nivel= nivel+1  WHERE practica_id='$practica_id' and nivel<$nivel");
            $sql = mysqli_query("update cat_zonas set nivel=1  WHERE practica_id='$practica_id' and id='$id'");
        }
        break;
    case 'a':
        if($nivel!=1){
            $sql = mysqli_query("update cat_zonas set nivel= $nivel  WHERE practica_id='$practica_id' and nivel=($nivel -1)");
            $sql = mysqli_query("update cat_zonas set nivel= ($nivel-1)  WHERE practica_id='$practica_id' and id='$id'");
        }
        break;
    case 'b':
        if($nivel!=$max){
            $sql = mysqli_query("update cat_zonas set nivel= $nivel  WHERE practica_id='$practica_id' and nivel=($nivel +1)");
            $sql = mysqli_query("update cat_zonas set nivel= ($nivel+1)  WHERE practica_id='$practica_id' and id='$id'");
        }
        break;
    case 'f':
        if($nivel!=$max){
            $sql = mysqli_query("update cat_zonas set nivel= nivel-1  WHERE practica_id='$practica_id' and nivel>$nivel");
            $sql = mysqli_query("update cat_zonas set nivel= $max  WHERE practica_id='$practica_id' and id='$id'");
        }
    break;

}




}
?>