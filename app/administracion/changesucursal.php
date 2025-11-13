<?php
if(isset($_POST)){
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
        //if ($k<>"precio"){
            $fields = $fields.$k.", ";
            $values = $values."'".$$k."', ";
        //}
    }
    $fields = $fields."foto";
    //$values = $values."'".mysql_real_escape_string(file_get_contents($_FILES['foto']['tmp_name']))."', ";
    $values = $values."''";
    if($cargo){$cargosql="cargo='$cargo',";}else{$cargosql="";}
    mysqli_query("UPDATE ospos_sucursales SET nombre='$nombre',direccion='$direccion',telefono='$telefono',iva='$iva' WHERE id='$id' AND practica_id='$practica_id'");// or die();
    echo echo_json("ok",utf8_encode($nombre)." ");
}
?>