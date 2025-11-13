<?php
if(isset($_POST['servicio_id'])){
    include("../db.php");
    $sql = mysqli_query("SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
    $row = mysql_fetch_assoc($sql);
    $practica_id = $row["practica_id"];
    if (empty($practica_id)) die();
    $fields = "";
    $values = "";
    foreach($_POST as $k=>$v){
        if (is_array($v)) $v = implode(",",$v);
        $$k=mysql_real_escape_string(utf8_decode($v));
        if ($k<>"precio"){
            $fields = $fields.$k.", ";
            $values = $values."'".$$k."', ";
        }
    }
    $fields = $fields."practica_id";
    $values = $values."'".$practica_id."'";
    
    mysqli_query("UPDATE ospos_items SET deleted='1', eliminado='".date('Y-m-d H:i:s').", ".$_SESSION["username"]."' WHERE item_id='$servicio_id' AND practica_id='$practica_id'") or die();

    echo utf8_encode($_POST['servicio'])." ";
}
?>