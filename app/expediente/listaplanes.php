<?php
/**
 * Created by alfonso sandoval.
 * User: Administrator
 * Date: 2/27/14
 * Time: 6:52 AM
 */
include("../db.php");
session_start();

$sql = mysqli_query("SELECT practica_id FROM users WHERE username='".$_SESSION["username"]."' AND password='".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];
if (empty($practica_id)) die();
$id=$_GET['id'];

echo "<table>";
$sql = mysqli_query("SELECT * FROM plandetx WHERE expediente_id='$id' AND practica_id='$practica_id' ORDER BY fecha");
if (mysql_num_rows($sql)>0){
    $i = 0;
    while ($row = mysql_fetch_assoc($sql)){
        $sqldr = mysqli_query("SELECT * FROM users WHERE id='".$row["doctor_id"]."' AND practica_id='$practica_id'") or die();
        $rowdr = mysql_fetch_assoc($sqldr);
        $dratendio = (mysql_num_rows($sqldr)>0)?'<a href="index.php?a=administracion&t=personal&id='.$rowdr["id"].'">'.htmlentities($rowdr["apellidop"]).", ".htmlentities($rowdr["nombre"]).'</a>':'N/A';
        $color = ($i % 2 == 0)?"#f0f0f0":"#ffffff";

        $option .= '<tr style="background-color:'.$color.'"><td style="padding:10px;">'.date("j \d\e M, Y (g:ia)",strtotime(htmlentities($row["fecha"]))).'</td>
		<td style="padding:10px;"><a href="#" class="getplandetx" id="'.$row["id"].'&id='.$id.'">'.htmlentities($row["plan_nombre"]).'</a></td>';

        $i++;
    }
    echo '<tr><th style="padding:10px;">Fecha</th><th style="padding:10px;">Plan de tratamiento</th></tr>'
        .$option;
} else {
    echo "<tr><td colspan=2>No hay plan de tratamiento todav&iacute;a.</td></tr>";
}
echo "</table>";

?>