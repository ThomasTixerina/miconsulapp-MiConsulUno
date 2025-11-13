<?php
if(isset($_POST['id']))
{
    $servicio_id = $_POST["id"];
include ("../db.php");

$sql = mysqli_query("SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];
if (empty($practica_id)) die();

function servicio_a_materiales($servicio){
    global $practica_id;
    $sql = mysqli_query("SELECT * FROM ospos_items WHERE deleted=0 and item_id='$servicio' AND practica_id='$practica_id'");
    if ($sql){
        $row = mysql_fetch_assoc($sql);
        $materiales = $row['materiales']==""?"''":$row['materiales'];
        $materiales = implode(",",array_filter(explode(",",$materiales)));
        $sql = mysqli_query("SELECT * FROM materiales WHERE id IN (".$materiales.") AND practica_id='$practica_id' ORDER BY material") or die(mysql_error());
    
        if ($sql){
            //$option .= '<option value="">-- Selecciona un servicio --</option>';
            if (mysql_num_rows($sql)>0){
                while ($row = mysql_fetch_assoc($sql)){
                    $option .= '<option value="'.utf8_encode($row["id"]).'">'.utf8_encode($row["material"]).' ('.
                            to_currency($row["precio"]*$row["unidad_compra"]/$row["unidad_trabajo"]).')</option>';
                }
                return $option;
            }
        }
        return "<option>-- Este servicio no tiene materiales asignados. --</option>";
    }
}


//$sql = mysqli_query("SELECT * FROM especialidades WHERE practica_id=1");//'$practica_id'");
$sql = mysqli_query("SELECT * FROM especialidades WHERE practica_id='$practica_id'");//'$practica_id'");
if ($sql){
    $especialidades = array();
    while ($row = mysql_fetch_assoc($sql)){
        $especialidades[$row["id"]] = utf8_encode($row["especialidad"]);
    }
}
$sql = mysqli_query("SELECT * FROM ospos_items WHERE deleted=0 and item_id='$servicio_id' AND practica_id='$practica_id' ORDER BY especialidad");
$row = mysql_fetch_assoc($sql);
if ($row){
    ?>
    

<table style="width:100%;">
<tr><th colspan="2" style="font-size:1.2em;"><?php echo utf8_encode($row["name"]); ?><br />&nbsp;</th></tr>
<tr><th style="padding-right:20px;">Especialidad:</th><td><?php echo $especialidades[$row["especialidad"]]; ?></td></tr>
<tr><th>Duraci&oacute;n:</th><td><?php echo utf8_encode($row["duracion"]); ?> mins.</td></tr>
<tr><th>Precio:</th><td>$ <?php echo strlen(utf8_encode($row["unit_price"]))==0?"0.00":utf8_encode($row["unit_price"]); ?></td></tr>
<tr><td colspan="2">&nbsp;</td></tr>
<tr><th style="padding-right:20px;">Citas:</th><td><?php echo $row["meses"]; ?></td></tr>
<tr><th style="padding-right:20px;">Costo por cita:</th><td><?php echo $row["costo"]; ?></td></tr>
<tr><td colspan="2">&nbsp;</td></tr>
<tr><th style="padding-right:20px;">Aplica IVA:</th><td><?php echo $row["iva"]==1?'Si aplica':''; ?></td></tr>
<tr><th style="padding-right:20px;">Descuento por pago en efectivo:</th><td><?php echo $row["descuento_efectivo"]; ?>%</td></tr>

<tr style="display: none"><th style="padding-right:20px;">Opciones de pago:</th><td><?php if(!empty($row["opciones_pago"])) {echo implode(" pagos, ",explode(",",utf8_encode($row["opciones_pago"])))." pagos";}else{echo "Contado";} ?></td>
</tr>

</table>
<input type="button" class="btn btn-primary" onclick="modificarservicio('<?php echo $row["item_id"]; ?>','<?php echo $row["especialidad"]; ?>','<?php echo utf8_encode($row["duracion"]); ?>','<?php echo strlen(utf8_encode($row["unit_price"]))==0?"0.00":utf8_encode($row["unit_price"]); ?>',<?php echo $row["meses"].",".$row["iva"].",".($row["descuento_efectivo"]*1).",".$row["costo"]; ?>);return false;" value="Modificar servicio" id="modificarservicio" />
<input type="button" class="btn btn-danger" onclick="borrarservicio('<?php echo $row["item_id"]; ?>','<?php echo $row["name"]; ?>');return false;" value="Borrar servicio" id="borrarservicio" />
<br /><br />

            <b>Materiales utilizados:</b> <a href="#" data-toggle="popover" title="" data-content="La lista de <i>materiales utilizados</i> 
                        se utiliza para el control y manejo de inventario, as&iacute; como para la generaci&oacute;n de reportes.<br /><br />
                        La lista es un aproximado de lo que se utilizar&iacute;a en promedio con cada paciente al cual se le realiza el servicio.
                        <br>" data-title="Materiales utilizados<a href='#' class='f_right' data-toggle='button' data-dismiss='clickover'><i class='icon-remove'></i></a>"><i class="icon-question-sign"></i></a>
            <br />
            <div id="loader" style="display:none;padding:20px;background:url('images/preloader.gif') no-repeat 100px;"><strong>Cargando...</strong></div>
            <select style="width:400px;" size="8" id="materiales"><?php echo servicio_a_materiales($row["item_id"]); ?></select>
            <br />
            <div>Cada vez que se realiza, este servicio consume:<br /><b><?php
            

                    $restamaterial=0;
                    $materiales = $row['materiales']==""?"''":$row['materiales'];
                    $materiales = implode(",",array_filter(explode(",",$materiales)));
                    $sql2 = mysqli_query("SELECT * FROM materiales WHERE id IN (".$materiales.") AND practica_id='".$practica_id."'");
                    while($row2 = mysql_fetch_assoc($sql2)){
                        if ($row2["unidad_trabajo"]>0){
                        $restamaterial=$restamaterial+$row2["precio"]*$row2["unidad_compra"]/$row2["unidad_trabajo"];
                        //echo $row2["material"].$row2["precio"].$row2["practica_id"].$row2["precio"]."<br>";
                        }
                    }
            echo to_currency($restamaterial);
            ?></b><br /> por concepto de sus materiales asignados.</div>
            <input style="" class="btn btn-primary" type="button" onclick="loadagregarmaterial(true,<?php echo $row["item_id"]; ?>)" value="Modificar materiales de este servicio" id="agregarmaterial" />
            
    <?php
}
}
?>

<script type="text/javascript">$("a[data-toggle=popover]").clickover({html:true}).click(function(e){e.preventDefault()});</script>