<table  class="table table-striped table-bordered table-hover" style="width:600px;">
<tr>
<td>Fecha</td>
<td>Usuario</td>
<td>Comentario</td>
</tr>
<?php
if(isset($_REQUEST['id']))
{
    $id = htmlspecialchars_decode($_REQUEST['id']);
    include("db.php");

    $sql = mysqli_query("SELECT practica_id FROM users 
    WHERE username='".$_SESSION["username"]."' AND password='".$_SESSION["password"]."'") or die();
    $row = mysql_fetch_assoc($sql);
    $practica_id = $row["practica_id"];
    
    if (empty($practica_id)) die();
        if ($sql){
            $sql = mysqli_query("SELECT
            `trazabilidad`.`fecha`
            , CONCAT(`users`.`nombre`,' ', `users`.`apellidop`,' ', `users`.`apellidom`) AS nombre
            , `trazabilidad`.`cambio`
        FROM
            `users`
            INNER JOIN `trazabilidad` 
                ON (`users`.`id` = `trazabilidad`.`person_id`)
            WHERE trazabilidad.expediente_id='$id' AND trazabilidad.practica_id='$practica_id' ORDER BY fecha ");
            if (mysql_num_rows($sql)>0){
                $i = 0;
            
                while ($row = mysql_fetch_assoc($sql)){
                    $color = ($i % 2 == 0)?"#f0f0f0":"#ffffff";
                    setlocale(LC_TIME, "es_MX");
                    $option .= '
                    <tr style="background-color:'.$color.'">
                    <td style="padding:10px;">'.strftime("%d de %b, %Y <br> (%H:%M %p)",strtotime($row['fecha'])).'</td>
                    <td style="padding:10px;">'.htmlentities($row["nombre"]).'</td>
                    <td style="padding:10px;">'.$row["cambio"].'</td>
                    </tr>';
                    $i++;
                }
            } else {
                $option .= "<tr><td> </td></tr>";
            }
    }
}
echo   $option;
?>
</table>