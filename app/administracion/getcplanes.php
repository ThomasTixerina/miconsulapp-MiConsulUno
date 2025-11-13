<?php
    $id = htmlspecialchars_decode($_POST['id']);
    include("../db.php");
    session_start();
        ?><tr class="info"><td class="adminheading">Zona</td></tr>
        <?php
    $sql = mysqli_query("SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
    $row = mysql_fetch_assoc($sql);
    $practica_id = $row["practica_id"];
    if (empty($practica_id)) die();


    $sql = mysqli_query("SELECT * FROM cat_zonas WHERE practica_id='$practica_id' ORDER BY nivel");
    $rows = mysql_num_rows($sql);
    if ($rows>0){
        ?><tr class="warning">
            <td style="text-align:left;">Nombre</td></tr>
        <?php
        while ($row = mysql_fetch_assoc($sql)){
            echo '<tr onclick="getcmateriales(\'getcmateriales'.$row["id"].'\');" style="cursor:pointer;"><td class="adminth"><a onclick="return false;" href="#" id="getcmateriales'.$row["id"].'">'.utf8_encode($row["categoria"]).'</a></td></tr>';
        }
    } else {
        ?><tr><td>No existen la zona dadas de alta en la base de datos.</td></tr><?php
    }

?>
<tr><td><br /><input type="button" class="btn btn-primary" onclick="$('#divcrearespecialidad').show(500);return false;" value="Agregar zona" id="crearespecialidad" /></td></tr>
