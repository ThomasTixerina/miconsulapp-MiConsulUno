<?php
date_default_timezone_set("America/Monterrey");
if(isset($_POST['apellido'])){
    include("../db.php");
    include("../codigos.php");
    $apellido = htmlspecialchars_decode($_POST['apellido']);
    $sql = mysqli_query("SELECT practica_id FROM users WHERE username='".$_SESSION["username"]."' AND password='".$_SESSION["password"]."'") or die();
    $row = mysql_fetch_assoc($sql);
    $practica_id = $row["practica_id"];
    if (empty($practica_id)) die();
    if ($sql){
        $likes=multilike("concat_ws(nombre,' ',apellidop,' ',apellidom)",$apellido);

        $sql = mysqli_query("SELECT * FROM ospos_expedientes 
        WHERE $likes AND practica_id='$practica_id'");
        if (mysql_num_rows($sql)>0){
                while ($row = mysql_fetch_assoc($sql)){
                    //$option .= '<tr><td style="padding:10px;"><a href="index.php?a=expediente&t=consultar&id='.htmlentities($row["id"]).'"> '.htmlentities($row["apellidop"]).' '.htmlentities($row["apellidom"]).', '.htmlentities($row["nombre"]).'</a></td><td style="padding:10px;">'.date_format(date_create_from_format('Y-m-d H:i:s',htmlentities($row["fecha"])),"j \d\e M, Y (g:ia)").'</td></tr>';
                    $option .= '<tr style="cursor: pointer;" onclick="location.href=\'index.php?a=expediente&t=consultar&id='.htmlentities($row["id"]).'\'"><td style="padding:10px;"><a href="index.php?a=expediente&t=consultar&id='.htmlentities($row["id"]).'"> '.htmlentities($row["apellidop"]).' '.htmlentities($row["apellidom"]).', '.htmlentities($row["nombre"]).'</a></td><td style="padding:10px;">'.date("j \d\e M, Y (g:ia)",strtotime(htmlentities($row["fecha"]))).'</td></tr>';
                }
                echo '<tr class="info"><td style="padding:10px;">Nombre</td><td style="padding:10px;">Fecha de captura</td></tr>'.$option;
        } else {
            echo "<tr><td>-- No se encontraron pacientes con ese nombre. --</td></tr>";
        }
    }
}
?>