<?php
include ("../db.php");
$sql = mysqli_query("SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];
if (empty($practica_id)) die();

$sql = mysqli_query("SELECT * FROM especialidades WHERE practica_id=$practica_id");//'$practica_id'");
if ($sql){
    $especialidades = array();
    while ($row = mysql_fetch_assoc($sql)){
        $especialidades[$row["id"]] = utf8_encode($row["especialidad"]);
    }
}
//echo "SELECT * FROM ospos_items WHERE practica_id='$practica_id' AND eliminado='' ORDER BY especialidad,name";
$sql = mysqli_query("SELECT * FROM ospos_items WHERE deleted=0 and practica_id='$practica_id' AND deleted=0 ORDER BY especialidad,name");
if ($sql){
    $especialidad = "";
    $count = 1;
    $counttotal = mysql_num_rows($sql);
/*    while ($row = mysql_fetch_assoc($sql)){
        if ($especialidad<>$row["especialidad"]){
            $especialidad = $row["especialidad"];
            echo '<optgroup label="'.$especialidades[$row["especialidad"]].'">';
        }
        echo "<option value='".utf8_encode($row["item_id"])."'>".utf8_encode($row["name"])."</option>";
    }*/
    while ($row = mysql_fetch_assoc($sql)){
        if ($especialidad<>$row["especialidad"]){
            $especialidad = $row["especialidad"];
            echo ($count==1)?"":"</ol></div>";
            echo '<h3>'.$especialidades[$row["especialidad"]].'</h3><div><ol class="servicios2">';
        }
        echo "<li value='".utf8_encode($row["item_id"])."'>".utf8_encode($row["name"])."</li>";
        echo ($count==$counttotal)?"</ol></div>":"";
        $count++;
    }
    ?><?php
} else {
    echo "No existen servicios dados de alta en la base de datos.";
}
?>