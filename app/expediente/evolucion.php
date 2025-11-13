<?php
$id = htmlspecialchars_decode($_GET['id']);

if ($_POST){
    include ("../db.php");

    $evolucion=$_POST['evolucion'];
    $sql = mysqli_query("SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
    $row = mysql_fetch_assoc($sql);
    $practica_id = $row["practica_id"];
    if (empty($practica_id)) die();
    $fields = "";
    $values = "";
    foreach($_POST as $k=>$v){
        if (is_array($v)) $v = implode(",",$v);
        $$k=mysql_real_escape_string(utf8_decode($v));
        $fields = $fields.$k.", ";
        $values = $values."'".$$k."', ";
    }
    $fields = $fields."practica_id";
    $values = $values."'".$practica_id."'";
    
    $fields = $fields.",expediente_id";
    $values = $values.",'".$id."'";
    
    $fields = $fields.",doctor_id";
    $values = $values.",'".$_SESSION["userid"]."'";
    
    $fields = $fields.",fecha";
    $values = $values.",'".date("Y-m-d H:i:s")."'";
    
    mysqli_query("INSERT INTO evolucion ($fields) VALUES ($values)") or die();
    $sql = mysqli_query("SELECT * FROM ospos_expedientes WHERE id = '$id' AND  practica_id = '$practica_id'") or die();
    $row = mysql_fetch_assoc($sql);
    $nombre = $row["nombre"];
    $apellidop = $row["apellidop"];
    $apellidom = $row["apellidom"];
    echo htmlentities($nombre)." ".htmlentities($apellidop)." ".htmlentities($apellidom);

    $osposexpedientes = mysqli_query("
INSERT INTO trazabilidad
            (practica_id, `person_id`, `expediente_id`, `cambio`, `fecha`)
VALUES ( '$practica_id', '".$_SESSION["userid"]."', '$id', 'Se agrego evolucion: $evolucion', NOW());") or die(mysql_error());

//echo "
//INSERT INTO trazabilidad
//            (practica_id, `person_id`, `expediente_id`, `cambio`, `fecha`)
//VALUES ( '$practica_id', '".$_SESSION["userid"]."', '$id', 'Se agrego evolucion: $evolucion', NOW());";

} else {


include ("db.php");
        $sql = mysqli_query("SELECT cargo,practica_id FROM users WHERE username='".$_SESSION["username"]."' AND password='".$_SESSION["password"]."'") or die();
        $row = mysql_fetch_assoc($sql);
        $practica_id = $row["practica_id"];
        $cargo_id = $row["cargo"];
        if (empty($practica_id)) die();

?>
<script type="text/javascript">

$(document).ready(function() {
    $('#loader').hide();
    function loadevolucion(){
            //$('#evoluciones').hide();
            //$('#loader').show();
            $.post("expediente/evoluciones.php", {
                    id: <?php echo $id; ?>
            }, function(response){
                    setTimeout("finishAjax('evoluciones', '"+escape(response)+"')", 400);
            });
            return false;
    }
    loadevolucion();
    setInterval(function(){
        
    loadevolucion()},60000);
    
    var validator = $("form#formevolucion").validate({
				submitHandler: function() {
					submitregistro();
				},
				success: function(label) {
					label.html(" ").addClass("checked");
				}
			});
    function submitregistro() {
    	var dataString = $("form#formevolucion").serialize();
    	//alert(dataString);return false;
    	$.ajax({
    		type: "POST",
    		url: "expediente/evolucion.php?id=<?php echo $id; ?>",
    		data: dataString,
    		success: function(echoval) {
    			if (echoval != "") {
    				var n = noty({
    					text: 'Nota de evoluci&oacute;n para <i>' + echoval + '</i> creada con &eacute;xito.',
    					type: 'success',closeWith: ['hover']
    				});
    				document.getElementById("formevolucion").reset();
                    loadevolucion();
    			} else {
    				var n = noty({
    					text: 'Hubo un error creando la nota de evoluci&oacute;n. Por favor intente de nuevo.',
    					type: 'error',closeWith: ['hover']
    				});
    			}
    		}
    	});
    	return false;
    
    }
});
function finishAjax(id, response){
    //$('#loader').hide();
    $('#'+id).html(unescape(response));
    //$('#'+id).fadeIn();
}
</script>
<div id="loader" style="padding:20px;background:url('images/preloader.gif') no-repeat 100px;"><strong>Cargando...</strong></div>
<table id="evoluciones" style="width: 80%;">
<tr><td> </td></tr>
</table>
<?php if ($cargo_id<>"3"){ ?>
<div id="divevolucion">
<form id="formevolucion">
<fieldset><legend>Escribir nota de evoluci&oacute;n:</legend>
<table class="expediente" style="border:4px solid #cccccc;width:99%">
    <tr><th style="padding:10px;text-align:right;">Fecha:</th><td><?php echo date('Y-m-d H:i:s'); ?></td></tr>
    <tr><th style="padding:10px;text-align:right;">Especialidad:</th><td>
        <?php

        $sql = mysqli_query("SELECT cargo,practica_id FROM users WHERE username='".$_SESSION["username"]."' AND password='".$_SESSION["password"]."'") or die();
        $row = mysql_fetch_assoc($sql);
        $practica_id = $row["practica_id"];


        $sql = mysqli_query("SELECT * FROM especialidades WHERE practica_id='$practica_id' ORDER BY especialidad");
        if ($sql){
            $rows = mysql_num_rows($sql);
            //$row = mysql_fetch_assoc($sql);
            echo '<select name="especialidad"><option value=""> -- Seleccione una especialidad --</option>';
            while ($row = mysql_fetch_assoc($sql)){
                echo '<option value="'.htmlentities($row["especialidad"]).'">'.htmlentities($row["especialidad"]).'</option>';
            }
            ?></select><?php
        }
    
    ?></td>
    </tr>
    <tr><th style="padding:10px;text-align:right;">Nota cl&iacute;nica:</th>
   <td style="vertical-align:top;"><textarea name="evolucion" cols="120"  rows="8" class="span9"></textarea></td>
    </tr>
    <tr><th style="padding:10px;text-align:right;">Pr&oacute;xima cita:</th>
        <td ><input type="text" name="proxima_cita" size="60"></td></tr>
    <tr><th style="padding:10px;vertical-align:top;text-align:right;">Dr. que atendi&oacute;:</th>
        <td style="padding:10px;vertical-align:top;"><?php echo htmlentities($_SESSION["apellidop"]).", ".htmlentities($_SESSION["nombre"]); ?></td>
    </tr>
    <tr><th colspan="2" style="padding:10px;vertical-align:top;"><input type="submit" class="btn btn-primary" value="Guardar nota" /></th>
    </tr>
</table>
</fieldset>
</form>
</div>
<?php }?>
<br />



<?php 
}
?>