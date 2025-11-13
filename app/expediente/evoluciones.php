<?php
if(isset($_POST['id']))
{
    $id = htmlspecialchars_decode($_POST['id']);
    include("../db.php");
    session_start();

    $sql = mysqli_query("SELECT practica_id FROM users WHERE username='".$_SESSION["username"]."' AND password='".$_SESSION["password"]."'") or die();
    $row = mysql_fetch_assoc($sql);
    $practica_id = $row["practica_id"];
    if (empty($practica_id)) die();
    
    if ($sql){
        $sql = mysqli_query("SELECT * FROM evolucion WHERE expediente_id='$id' AND practica_id='$practica_id' ORDER BY fecha DESC");
        if (mysql_num_rows($sql)>0){
            $i = 0;
            while ($row = mysql_fetch_assoc($sql)){
                $sqldr = mysqli_query("SELECT * FROM users WHERE id='".$row["doctor_id"]."' AND practica_id='$practica_id'") or die();
                $rowdr = mysql_fetch_assoc($sqldr);
                $dratendio = (mysql_num_rows($sqldr)>0)?'<a href="index.php?a=administracion&t=personal&id='.$rowdr["id"].'">'.htmlentities($rowdr["apellidop"]).", ".htmlentities($rowdr["nombre"]).'</a>':'N/A';
                $color = ($i % 2 == 0)?"#f0f0f0":"#ffffff";
                setlocale(LC_TIME, "es_MX");
                $option .= '<tr style="background-color:'.$color.'"><td style="padding:10px;">'.strftime("%d de %b, %Y <br> (%H:%M %p)",strtotime($row['fecha'])).'</td>
                <td style="padding:10px;" data="'."SELECT * FROM evolucion WHERE expediente_id='$id' AND practica_id='$practica_id' ORDER BY fecha DESC".'">'.htmlentities($row["especialidad"]).'</td>
                <td style="padding:10px;">'.$dratendio.'</td>
                <td style="padding:10px;">'.utf8_encode($row["evolucion"]).'</td>
                <td style="padding:10px;">'.$row["proxima_cita"].'</td></tr>';
                $i++;
            }
            echo '<tr><th style="padding:10px;">Fecha</th><th style="padding:10px;">Especialidad</th><th style="padding:10px;">Atendi&oacute;</th><th style="padding:10px;">Nota de evoluci&oacute;n</th><th style="padding:10px;">Pr&oacute;xima cita</th></tr>'
                .$option;
        } else {
            echo "<tr><td> </td></tr>";
        }
    }
}
?>