<?php
    $id = htmlspecialchars_decode($_POST['id']);
    include("../db.php");
    session_start();
?><tr class="info"><td colspan="4" class="adminheading">Doctores/Personal</td></tr>
<tr class="warning"><td style="text-align:left;width:300px;">Nombre</td><td style="text-align:left;">Cargo</td><td style="text-align:left;width:300px;">Ubicaci&oacute;n</td><td>Eliminar</td></tr>
<?php
    $sql = mysqli_query("SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
    $row = mysql_fetch_assoc($sql);
    $practica_id = $row["practica_id"];
    if (empty($practica_id)) die();

    $sql2 = mysqli_query("SELECT * FROM cat_tipo_usuarios WHERE practica_id='$practica_id'");// or die(mysql_error());
    if ($sql2){
        $cargos = array();
        while ($row2 = mysql_fetch_assoc($sql2)){
            $cargos[$row2["cat"]] = utf8_encode($row2["tipo_usuario"]);
            //array_push($cargos,utf8_encode($row["tipo_usuario"]));
        }
    }
    $sql = mysqli_query("SELECT * FROM ospos_sucursales WHERE practica_id='$practica_id'");
    if ($sql){
        $sucursales = array();
        while ($row = mysql_fetch_assoc($sql)){
            $sucursales[$row["id"]]["nombre"] = utf8_encode($row["nombre"]);
            $sucursales[$row["id"]]["personal_ids"] = utf8_encode($row["personal_ids"]);
        }
    }
    function listsucursales($id){
        global $sucursales;
        $cnt = (count($sucursales)<5)?count($sucursales):"4";
        foreach($sucursales as $k=>$v){
            echo in_array($id,explode(",",$v["personal_ids"]))?$v["nombre"]."<br/>":"";
        }
        echo '</select>';
    }

    $sql = mysqli_query("SELECT * FROM users WHERE practica_id='$practica_id' AND eliminado='' ORDER BY apellidop");
    if ($sql){
        $rows = mysql_num_rows($sql);
        while ($row = mysql_fetch_assoc($sql)){
            echo '<tr onclick="getdr(\'getdr'.$row["id"].'\');" style="cursor:pointer;"><td class="adminth"><a onclick="return false;" href="#" id="getdr'.$row["id"].'">'.utf8_encode($row["apellidop"]).' '.utf8_encode($row["apellidom"]).', '.utf8_encode($row["nombre"]).'</a></td>
                <td><i>'.$cargos[$row["cargo"]].'</i></td>
                <td>';
            listsucursales($row["id"]);
            echo '</td><td style="text-align:center;">';
            if ($row["cargo"]<>"1"){
                echo '<div onclick="deletedr('.$row["id"].',\''.utf8_encode($row["nombre"]).' '.utf8_encode($row["apellidop"]).'\');return false;" id="deletedr"><i class="icon-remove"></i></div>';
            }
            echo '</td></tr>';
        }
    } else {
        ?><tr><td colspan="3">No existe personal dado de alta en la base de datos.</td></tr><?php
    }

$sql3 = mysqli_query("SELECT userlimit FROM practica WHERE id='$practica_id'");
if ($sql3){
    $row3 = mysql_fetch_assoc($sql3);
    $userlimit = $row3["userlimit"];
}
if ($rows<$userlimit){
?>
<tr><td colspan="3"><br /><input type="button" class="btn btn-primary" onclick="$('#divcreardrpersonal').show(500);return false;" value="Agregar Doctor/Personal" id="creardrpersonal" /></td></tr>
<?php }else{ ?>
<tr><td colspan="3" style="text-align:center"><br /><input type="button" class="btn btn-primary" disabled="disabled" value="Agregar Doctor/Personal" /><br />
Ha llegado al l&iacute;mite de creaci&oacute;n de nuevo personal. <br />
Personal total al momento: <?php echo $rows; ?><br />
L&iacute;mite de personal: <?php echo $userlimit; ?><br /><br />
P&oacute;ngase en <a href="?contacto">contacto</a> con nosotros para recibir informaci&oacute;n sobre c&oacute;mo aumentar este l&iacute;mite.
</td></tr>

<?php } ?>