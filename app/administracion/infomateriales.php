<?php
session_start();
if(isset($_POST['material']))
{
    $material = htmlspecialchars_decode($_POST['material']);
    include("../db.php");
    $sql = mysqli_query("SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
    $row = mysql_fetch_assoc($sql);
    $practica_id = $row["practica_id"];
    if (empty($practica_id)) die();
    
    $sql = mysqli_query("SELECT * FROM cat_materiales WHERE practica_id='$practica_id'");
    if ($sql){
        $categorias = array();
        while ($row = mysql_fetch_assoc($sql)){
            //array_push($categorias,utf8_encode($row["categoria"]));
            $categorias[$row["id"]]=$row["categoria"];                        
        }        
    }
    
    $sql = mysqli_query("SELECT * FROM materiales WHERE id='$material' AND practica_id='$practica_id'");
    if ($sql){
        $row = mysql_fetch_assoc($sql);
        if($row){
        ?>
        <table class="table table-striped table-condensed table-bordered">
            <tr><th>Nombre:</th><td colspan="3"><?php echo utf8_encode($row["material"]); ?></td></tr>
            <tr><th>Categor&iacute;a:</th><td colspan="3"><i><?php echo utf8_encode($categorias[$row["categoria"]]); ?></i></td></tr>
            <tr><th>Unidad de compra:</th><td style="text-align:right;"><?php echo utf8_encode($row["unidad_compra"]); ?></td><td><?php echo utf8_encode($row["unidad_compra_desc"]); ?></td><td style="color:#aaaaaa;">(cantidad de material que se compra del dep&oacute;sito;<br />i.e. una caja, una jeringa, una bolsa, etc.)</td></tr>
            <tr><th>Rendimiento:</th><td style="text-align:right;"><?php echo utf8_encode($row["unidad_trabajo"]); ?></td><td><?php //echo utf8_encode($row["unidad_trabajo_desc"]); ?>servicio(s)</td><td style="color:#aaaaaa;">(cu&aacute;ntos servicios rinde el<br />material por unidad de compra)</td></tr>
            <tr><th>Precio por<br />unidad de compra:</th><td style="text-align:right;">$<?php echo utf8_encode($row["precio"]); ?></td><td>por <?php echo utf8_encode($row["unidad_compra"])." ".utf8_encode($row["unidad_compra_desc"]); ?></td><td style="color:#aaaaaa;">(precio a la que se compra una caja, jeringa,<br />bolsa, etc. de material)</td></tr>
        </table>
        <input type="button" class="btn btn-primary" onclick="loadmodificarmaterial('<?php echo $row["id"]; ?>','<?php echo $row["material"]; ?>','<?php echo $row["unidad_compra"]; ?>','<?php echo $row["unidad_trabajo"]; ?>','<?php echo $row["precio"]; ?>','<?php echo $row["categoria"]; ?>','<?php echo $row["unidad_compra_desc"]; ?>');return false;" value="Modificar material" id="modificarmaterial" />
                <input type="button" class="btn btn-danger" onclick="borrarmaterial('<?php echo $row["id"]; ?>','<?php echo $row["material"]; ?>');return false;" value="Borrar material" id="borrarmaterial" />
        <?php
        } else {
            echo " - Selecciona un material para ver su informaci&oacute;n.";
        }
    }
}
?>