<?php
    $id = htmlspecialchars_decode($_POST['id']);
    include("../db.php");
    session_start();
        ?><tr class="info"><td class="adminheading">Especialidades</td></tr>
        <?php
    $sql = mysqli_query("SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
    $row = mysql_fetch_assoc($sql);
    $practica_id = $row["practica_id"];
    if (empty($practica_id)) die();


    $sql = mysqli_query("SELECT * FROM especialidades WHERE practica_id='$practica_id' ORDER BY especialidad");
    $rows = mysql_num_rows($sql);
    if ($rows>0){
        ?><tr class="warning">
            <td style="text-align:left;">Nombre</td></tr>
        <?php
        while ($row = mysql_fetch_assoc($sql)){
            echo '<tr onclick="getespecialidad(\'getespecialidad'.$row["id"].'\');" style="cursor:pointer;"><td class="adminth"><a onclick="return false;" href="#" id="getespecialidad'.$row["id"].'">'.utf8_encode($row["especialidad"]).'</a></td></tr>';
        }
    } else {
        ?><tr><td>No existen especialidades dadas de alta en la base de datos.</td></tr><?php
    }

?>
<tr><td><br /><input type="button" class="btn btn-primary" onclick="$('#divcrearespecialidad').show(500);return false;" value="Agregar especialidad" id="crearespecialidad" /></td></tr>
