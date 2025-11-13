<?php
    $id = htmlspecialchars_decode($_POST['id']);
    include("../db.php");
    session_start();
        ?><tr class="info"><td class="adminheading">Sucursales</td></tr>
        <?php
    $sql = mysqli_query("SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
    $row = mysql_fetch_assoc($sql);
    $practica_id = $row["practica_id"];
    if (empty($practica_id)) die();


    $sql = mysqli_query("SELECT * FROM ospos_sucursales WHERE practica_id='$practica_id' ORDER BY nombre");
    $rows = mysql_num_rows($sql);
    if ($rows>0){
        ?><tr class="warning">
            <td style="text-align:left;">Nombre</td></tr>
        <?php
        while ($row = mysql_fetch_assoc($sql)){
            echo '<tr onclick="getsucursal(\'getsucursal'.$row["id"].'\');" style="cursor:pointer;"><td class="adminth"><a onclick="return false;" href="#" id="getsucursal'.$row["id"].'">'.utf8_encode($row["nombre"]).'</a></td></tr>';
        }
    } else {
        ?><tr><td>No existen sucursales dadas de alta en la base de datos.</td></tr><?php
    }

$sql3 = mysqli_query("SELECT userlimit FROM practica WHERE id='$practica_id'");
if ($sql3){
    $row3 = mysql_fetch_assoc($sql3);
    $userlimit = $row3["userlimit"];
}
?>
<tr><td><br /><input type="button" class="btn btn-primary" onclick="$('#divcrearsucursal').show(500);return false;" value="Agregar sucursal" id="crearsucursal" /></td></tr>
