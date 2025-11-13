<?php
if(isset($_POST['material_id'])){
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
    
    mysqli_query("UPDATE materiales SET material='$material', categoria='$categoria', precio='$precio', unidad_trabajo='$unidad_trabajo', unidad_compra='$unidad_compra', unidad_compra_desc='$unidad_compra_desc' WHERE id='$material_id' AND practica_id='$practica_id'");
    echo mysql_error();
    echo utf8_encode($material)." ";
}
?>