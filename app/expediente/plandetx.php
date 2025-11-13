<?php
$id = htmlspecialchars_decode($_GET['id']);
if ($_GET["crearplan"]=="1"){
    include ("../db.php");
    
    $sql = mysqli_query("SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
    $row = mysql_fetch_assoc($sql);
    $practica_id = $row["practica_id"];
    if (empty($practica_id)) die();
    $fields = "";
    $values = "";
    foreach($_POST as $k=>$v){
        if($k!='servicioslist'){
        if (is_array($v)) $v = implode(",",$v);
        $$k=mysql_real_escape_string(utf8_decode($v));
        $fields = $fields.$k.", ";
        $values = $values."'".$$k."', ";
        }
    }
    $fields = $fields."practica_id";
    $values = $values."'".$practica_id."'";
    
    $fields = $fields.",expediente_id";
    $values = $values.",'".$id."'";
    
    $fields = $fields.",doctor_id";
    $values = $values.",'".$_SESSION["userid"]."'";
    
    $fields = $fields.",fecha";
    $values = $values.",'".date("Y-m-d H:i:s")."'";



    mysqli_query("INSERT INTO plandetx ($fields) VALUES ($values)") or die();
    $sql = mysqli_query("SELECT * FROM ospos_expedientes WHERE id = '$id' AND  practica_id = '$practica_id'") or die();
    $row = mysql_fetch_assoc($sql);
    $nombre = $row["nombre"];
    $apellidop = $row["apellidop"];
    $apellidom = $row["apellidom"];

    $plan_nombre=$_POST['plan_nombre'];

    $osposexpedientes = mysqli_query("
INSERT INTO trazabilidad
            (practica_id, `person_id`, `expediente_id`, `cambio`, `fecha`)
VALUES ( '$practica_id', '".$_SESSION["userid"]."', '$id', 'Se agrego plan: $plan_nombre', NOW());") or die(mysql_error());

    echo htmlentities($plan_nombre)." para ".htmlentities($nombre)." ".htmlentities($apellidop)." ".htmlentities($apellidom);
    
    
} else {
if ($_POST){
	include ("../db.php");
	$sql = mysqli_query("SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
	$row = mysql_fetch_assoc($sql);
	$practica_id = $row["practica_id"];
	if (empty($practica_id)) die();
	
	$fields = "";
	$values = "";
	foreach($_POST as $k=>$v){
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
	mysqli_query("INSERT INTO plandetx ($fields) VALUES ($values)") or die();
	echo $nombre." ".$apellidop.(isset($apellidom)?" ".$apellidom:"");
	
	
} else {
	
	
	
	
	?>

<style>
    @media print {
  body *, #plandetx .hide {
    visibility:hidden;
  }
  #plandetx, #plandetx * {
    visibility:visible;
  }
  #plandetx {
    position:absolute;
    left:0;
    top:0;
  }
}
</style>
<script type="text/javascript">

$(document).ready(function() {
	$(".getplandetx").click(function(){
		$.ajax({
			type: "POST",
			url: "expediente/getplandetx.php",
			data: "plan_id="+$(this).attr("id"),
			success: function(echoval){
				$("#plandetx").html(echoval).fadeIn();
                                $("#imprimirplandetx").show();
			}
		});
		return false;
	});
        $("#crearplan").click(function(){
            $("#planesdetx,#plandetx").hide();
            $("#divcrearplan").show();
            $("#imprimirplandetx").hide();
            modificar=true;
        });
        $("#volveraplanes").click(function(){
            $("#planesdetx,#plandetx").show();
            $("#divcrearplan").hide();
            $("#imprimirplandetx").show();
        });
        
        $("#imprimirplandetx").click(function(){
            window.print();
            $("#imprimirplandetx").show();
        });
    $(window).keydown(function(event){
        if(event.keyCode == 13 && $('#divcrearplan').is(':visible')) {
          event.preventDefault();
          return false;
        }
      });
});
</script>




<?php
$sql = mysqli_query("SELECT practica_id FROM users WHERE username='".$_SESSION["username"]."' AND password='".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];
if (empty($practica_id)) die();
?>

<table id="planesdetx" class="table table-striped table-bordered table-hover" style="width:400px;">
<tr class="info"><td colspan="2"><b>Planes de Tratamiento</b></td></tr>
<tr><td id="infoplanes"></td></tr>
<tr><td colspan=2><div id='crearplan' class='btn btn-primary f_right'>Crear plan de tratamiento</div></td></tr>
</table>

<div id="plandetx" style="display:none;"></div>
<div class="btn btn-info" id="imprimirplandetx" style="display:none;">Imprimir plan de tratamiento</div>
<?php
}
?>
<div id="divcrearplan" style="display: none;">
    <div id='volveraplanes' class='btn btn-primary'>Regresar a planes de tratamiento</div>
    <br/><br/>

        <script>

        var modificar=false;




            function actualizar(){
                $('#infoplanes').html("&nbsp;<br>&nbsp;");
                $('#infoplanes').show();
                $('#infoplanes').addClass('load');
                $.post("expediente/listaplanes.php?id=<?php echo $id; ?>", {registro: ""}, function(data){

                    if(data.length >0) {
                        $('#infoplanes').fadeIn();
                        $('#infoplanes').html(data);
                        $('#infoplanes').removeClass('load');

                        $(".getplandetx").click(function(){
                            $.ajax({
                                type: "POST",
                                url: "expediente/getplandetx.php",
                                data: "plan_id="+$(this).attr("id"),
                                success: function(echoval){
                                    $("#plandetx").html(echoval).fadeIn();
                                    $("#imprimirplandetx").show();
                                }
                            });
                            return false;
                        });


                    }
                });
            }


            actualizar();

            function trim(str, chr) {
                var rgxtrim = (!chr) ? new RegExp('^\\s+|\\s+$', 'g') : new RegExp('^'+chr+'+|'+chr+'+$', 'g');
                return str.replace(rgxtrim, '');
              }
            function removefromplan(ele,str){
                $(ele).parent().parent().remove();
                value = $("#plan_general").val();
                $("#plan_general").val(trim(value.replace(str,""),";"));
                alert($("#plan_general").val());
                value = $("#plan_especifico").val();
                $("#plan_especifico").val(trim(value.replace(str,""),";"));
            }
        $(function() {
            function log( message,zona,tx_id ) {
              $( "#log" ).append( "<tr><td>"+message+"</td><td style='text-align:right;'><a href='#' class='f_right' onclick='removefromplan(this,\""+tx_id+","+zona+"\");'><i class='icon-remove'></i></a></td></tr>" );
              if(zona < -1){
                $( "#plan_general" ).val( trim($( "#plan_general" ).val()+";"+tx_id+","+zona,";"));
              }else{
                  $( "#plan_especifico" ).val( trim($( "#plan_especifico" ).val()+";"+tx_id+","+zona,";"));
              }
              $( "#log" ).scrollTop( 1000 );
            }
$(document).ready(function() {

        $("#servicioslist").autocomplete(
        "expediente/servicioslist.php",
        {
          minLength: 2
          });

$("#servicioslist").result(function(event, data, formatted)
{
//    $("#item").val("");
if (data!='') {
      var n=data[1].split("_");


    $("#zona option").each(function(){
        if($(this).attr('selected') == 'selected')
        {


            log("<b>"+$("#servicioslist" ).val() + "</b>, en <i>" + $(this).text() +"</i>",$(this).val(),n[0]);

        }
    })


//                log("<b>"+$("#servicioslist" ).val() + "</b>, en <i>" + zona+"</i>",$("#zona").val(),n[0]);

                $( "#servicioslist" ).val("");
                $("#zona").val($("#zona option:first").val());
                $("#steptwo").hide(); 

}
});    

          
          
          $("#zona").change(function(){
             $("#steptwo").fadeIn(); 
          });
        });


        var validator = $("form#formcrearplan").validate({
                                rules: {
					plan_nombre: { required: true}
				},
				messages: {
					plan_nombre: { required: " <span style='color:red;'>Introduzca un nombre para el plan de tratamiento.</span>" }
				},
				submitHandler: function() {
					submitregistro();
				},
				success: function(label) {
					label.html(" ").addClass("checked");
				}
			});
    function submitregistro() {
    	var dataString = $("form#formcrearplan").serialize();
        //alert('alfonso');	alert(dataString);        return false;
//        alert("que ond");
    	$.ajax({
    		type: "POST",
    		url: "expediente/plandetx.php?crearplan=1&id=<?php echo $id; ?>",
    		data: dataString,
    		success: function(echoval) {
    			if (echoval != "") {
    				var n = noty({
    					text: 'Plan de tratamiento <i>' + echoval + '</i> creado con &eacute;xito.',
    					type: 'success',closeWith: ['hover']
    				});
                    modificar=false;

    				document.getElementById("formcrearplan").reset();
                                $("#planesdetx,#plandetx").show();
                                $("#divcrearplan").hide();
                                $("#plan_general").val("");
                                $("#plan_especifico").val("");
                    actualizar();
    			} else {
    				var n = noty({
    					text: 'Hubo un error creando el plan de tratamiento. Por favor intente de nuevo.',
    					type: 'error',closeWith: ['hover']
    				});
    			}
    		}
    	});
    	return false;
    
    }
    });
        </script>
        <form id="formcrearplan">
            1. Seleccione un nombre para el plan de tratamiento.<br>
            2. Especifique el &aacute;rea en donde se a&ntilde;adir&aacute; un tratamiento al plan.<br>
            3. Busque el tratamiento y selecci&oacute;nelo de la lista para agregarlo.<br>
            4. Repita los pasos 2 y 3 para completar el plan.<br><br>
        <table>
            <tr><th style="font-size:200%;padding:10px;">1.</th><td colspan="3">
                <input type="text" id="plan_nombre" name="plan_nombre" class="default-value" value="Nombre de plan de tratamiento" />
            </td></tr>
            <tr><th style="font-size:200%;padding:10px;">2.</th><td>
                <label for="diente">Zona/diente: </label>

<?php
$zonas='                <select id="zona" multiple size="10" >
';

$sql = mysqli_query("SELECT * FROM `cat_zonas` WHERE  practica_id='$practica_id' ORDER BY nivel");
if (mysql_num_rows($sql)>0){
    while ($row = mysql_fetch_assoc($sql)){
        $zonas .= '<option value="'.$row['id_pra'].'">'.htmlentities($row["categoria"]).'</option>';
        $i++;
    }

 }

$zonas .='</select>';
echo $zonas;
?>


            </td>
            <th style="font-size:200%;padding:10px;">3.</th><td>
                <div id="steptwo" style="display:none;">
                <label for="servicioslist">Agregar un tratamiento al plan: </label>
                <input id="servicioslist" name="servicioslist" />
                </div>
            </td>
            </tr>
        </table>
        
 
<div  style="margin-top: 2em;">
  Plan de tratamiento:
  <div style="min-height: 200px; width:550px;">
  <table id="log" class="table table-striped" style="width: 550px;"></table>
  </div>
  <input type="hidden" id="plan_general" name="plan_general" /><input type="hidden" id="plan_especifico" name="plan_especifico" />
</div>
<input type="submit" id='guardarplan' class='btn btn-primary' value="Guardar plan de tratamiento" />
        </form>
</div>
<?php } ?>