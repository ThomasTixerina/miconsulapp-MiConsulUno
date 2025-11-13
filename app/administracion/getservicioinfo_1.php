<?php
if(isset($_GET['id']))
{
    $servicio_id = $_GET["id"];

include ("../db.php");
$sql = mysqli_query("SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];
if (empty($practica_id)) die();

$sql = mysqli_query("SELECT * FROM especialidades WHERE practica_id=1");//'$practica_id'");
if ($sql){
    $especialidades = array();
    while ($row = mysql_fetch_assoc($sql)){
        $especialidades[$row["id"]] = utf8_encode($row["especialidad"]);
    }
}
$sql = mysqli_query("SELECT * FROM ospos_items WHERE deleted=0 and practica_id='$practica_id' AND eliminado='' ORDER BY especialidad,name");
if ($sql){
    $especialidad = "";
    $count = 1;
    $counttotal = mysql_num_rows($sql);
/*    while ($row = mysql_fetch_assoc($sql)){
        if ($especialidad<>$row["especialidad"]){
            $especialidad = $row["especialidad"];
            echo '<optgroup label="'.$especialidades[$row["especialidad"]].'">';
        }
        echo "<option value='".utf8_encode($row["item_id"])."'>".utf8_encode($row["name"])."</option>";
    }*/
    $servicioslista = array();
    while ($row = mysql_fetch_assoc($sql)){
        //echo utf8_encode($row["item_id"])." ".utf8_encode($row["name"])."<br>";
        array_push($servicioslista,$row["item_id"]);
    }
}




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
                    $option .= '<li>'.utf8_encode($row["material"]).' ('.
                            to_currency($row["precio"]*$row["unidad_compra"]/$row["unidad_trabajo"]).')</li>';
                }
                return $option;
            }
        }
        return "<option>-- Este servicio no tiene materiales asignados. --</option>";
    }
}


$sql = mysqli_query("SELECT * FROM especialidades WHERE practica_id=1");//'$practica_id'");
if ($sql){
    $especialidades = array();
    while ($row = mysql_fetch_assoc($sql)){
        $especialidades[$row["id"]] = utf8_encode($row["especialidad"]);
    }
}

foreach ($servicioslista as $servicio_id){
$sql = mysqli_query("SELECT * FROM ospos_items WHERE deleted=0 and item_id='$servicio_id' AND practica_id='$practica_id' ORDER BY especialidad");
$row = mysql_fetch_assoc($sql);
if ($row){
    ?>
    

<table style="width:100%;">
<tr><th colspan="2" style="font-size:1.2em;"><?php echo utf8_encode($row["name"]); ?><br />&nbsp;</th></tr>
<tr><th style="padding-right:20px;">Especialidad:</th><td><?php echo $especialidades[$row["especialidad"]]; ?></td>
    <th>Duraci&oacute;n:</th><td><?php echo utf8_encode($row["duracion"]); ?> mins.</td><
    <th>Precio:</th><td>$ <?php echo strlen(utf8_encode($row["unit_price"]))==0?"0.00":utf8_encode($row["unit_price"]); ?></td></tr>


</table><br /><br />

            <b>Materiales utilizados:</b> <a href="#" data-toggle="popover" title="" data-content="La lista de <i>materiales utilizados</i> 
                        se utiliza para el control y manejo de inventario, as&iacute; como para la generaci&oacute;n de reportes.<br /><br />
                        La lista es un aproximado de lo que se utilizar&iacute;a en promedio con cada paciente al cual se le realiza el servicio.
                        <br>" data-title="Materiales utilizados<a href='#' class='f_right' data-toggle='button' data-dismiss='clickover'><i class='icon-remove'></i></a>"><i class="icon-question-sign"></i></a>
            <br />
            <div id="loader" style="display:none;padding:20px;background:url('images/preloader.gif') no-repeat 100px;"><strong>Cargando...</strong></div>
            <ul><?php echo servicio_a_materiales($row["item_id"]); ?></ul>
            <br />
            <div>Cada vez que se realiza, este servicio consume: <b><?php
            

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
            ?></b> por concepto de sus materiales asignados.</div>
            <br><br><hr>
    <?php
}
}
}
?>