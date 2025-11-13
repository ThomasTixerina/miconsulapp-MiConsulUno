<?php
if(isset($_POST['servicio']))
{
    $servicio = htmlspecialchars_decode($_POST['servicio']);
    include("../db.php");
    $sql = mysqli_query("SELECT practica_id FROM users WHERE username='".$_SESSION["username"]."' AND password='".$_SESSION["password"]."'") or die();
    $row = mysql_fetch_assoc($sql);
    $practica_id = $row["practica_id"];
    if (empty($practica_id)) die();

    $sql = mysqli_query("SELECT * FROM ospos_items WHERE deleted=0 and item_id='$servicio' AND practica_id='$practica_id'");
    if ($sql){
        $row = mysql_fetch_assoc($sql);
        $sql = mysqli_query("SELECT * FROM materiales WHERE id IN (".$row["materiales"].") AND practica_id='$practica_id' ORDER BY material");
    
        if ($sql){
            //$option .= '<option value="">-- Selecciona un servicio --</option>';
            //if (mysql_num_rows($sql)>0){
                while ($row = mysql_fetch_assoc($sql)){
                    $option .= '<option value="'.utf8_encode($row["id"]).'">'.utf8_encode($row["material"]).' ('.
                            to_currency($row["precio"]*$row["unidad_compra"]/$row["unidad_trabajo"]).')</option>';
                    
                }
                echo $option;
            //}
        }
    }
}
?>