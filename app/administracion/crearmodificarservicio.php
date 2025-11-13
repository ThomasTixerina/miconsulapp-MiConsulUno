<?php
if(isset($_POST['servicio_id'])){
    include("../db.php");
    $sql = mysqli_query("SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
    $row = mysql_fetch_assoc($sql);
    $practica_id = $row["practica_id"];
    if (empty($practica_id)) die();

//    $fields = "";
//    $values = "";
//    foreach($_POST as $k=>$v){
//        if (is_array($v)) $v = implode(",",$v);
//        $$k=mysql_real_escape_string(utf8_decode($v));
//        if ($k<>"precio"){
//            $fields = $fields.$k.", ";
//            $values = $values."'".$$k."', ";
//        }
//    }
//    $fields = $fields."practica_id";
//    $values = $values."'".$practica_id."'";
    
$duracion=$_POST['duracion'];
$especialidad=$_POST['especialidad'];
$unit_price=$_POST['unit_price'];
$duracion=$_POST['duracion'];
$meses=$_POST['meses'];
$iva=$_POST['iva'];
$costo=$_POST['costo'];
$descuento_efectivo=$_POST['descuento_efectivo'];
$servicio_id=$_POST['servicio_id'];

    mysqli_query("UPDATE ospos_items SET duracion='$duracion', especialidad='$especialidad', 
    unit_price='$unit_price', opciones_pago='$opciones_pago', iva='".($iva==''?0:$iva)."', meses='$meses', costo='$costo', descuento_efectivo='$descuento_efectivo' WHERE 
    item_id='$servicio_id' AND practica_id='$practica_id'") or die();

    echo utf8_encode($servicio)." ";
}
?>