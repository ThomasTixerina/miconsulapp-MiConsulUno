<?php
//error_reporting(-1);
include("../db.php");
include("../codigos.php");

$sql = mysqli_query("SELECT practica_id,cargo,id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];
$cargo = $row["cargo"];
$id = $row["id"];
$id_empleado_online = $row["id"];
$limit=20;
if (empty($practica_id)) die();

if(!isset($_GET['action'])){
?>
<form action="paciente.php?action=save" method="post" accept-charset="utf-8" id="customer_form"><div id="required_fields_message">Los campos en rojo son requeridos</div>
<ul id="error_message_box"></ul>
<fieldset id="customer_basic_info">
<legend>Información de Pacientes</legend>
<div class="field_row clearfix">	
<label for="first_name" class="required">Nombre:</label><input type="hidden" name="verificado" id="verificado" class="validate[required]">
<input type="hidden" name="mismocorreo" id="mismocorreo" class="validate[required]" value="0">
	<input type="text" name="first_name" value="" id="first_name" class="validate[required]"  />	</div>
</div>
<div class="field_row clearfix">	
<label for="last_name" class="required">Apellido paterno:</label>	<div class='form_field'>
	<input type="text" name="last_name" value="" id="last_name" class="validate[required]"  />	</div>
</div>
<div class="field_row clearfix">	
<label for="last_name2" class="required">Apellido materno:</label>	<div class='form_field'>
	<input type="text" name="last_name2" value="" id="last_name2" class="validate[required]"  />	</div>
</div>


<div class="field_row clearfix">    
<label for="email" class="required">E-Mail:</label>    <div class='form_field'>
    <input type="text" name="email" value="" id="email"  />    </div>
</div>
<div id="bloquecorreo" style="display: none">
    <div class="field_row clearfix">
    <div class="required">Este correo ya esta en la base de datos<br>Desea volverlo a utilizar:</div>
        <label for="email" class="required">&nbsp;</label>
        <div class='form_field'>
            <input type="radio" name="verificacion1" value="0" checked>No volver a utilizar<br>
            <input type="radio" name="verificacion1" value="1"> Utilizar el correo
        </div>
    </div>
    <div class="field_row clearfix">
    <label for="nada" class="required">Es familiar del paciente:</label>        <div class='form_field'>
            <input type="radio" name="esfamiliar" value="0" checked> No es Familiar<br>
            <input type="radio" name="esfamiliar" value="1"> Si es familiar
        </div>
    </div>
</div>


<div class="field_row clearfix">
<label for="nacimiento" class="required">fecha de nacimiento:</label>    <div class='form_field'>
    <input type="text" name="nacimiento" value="" id="nacimiento"  />    </div>
</div>
<div class="field_row clearfix" id="resultado"></div>
<div class="field_row clearfix" id="coincidencia"></div>
<div class="field_row clearfix">	
<label for="genero">G&eacute;nero:</label>	<div class='form_field'>
	masculino <input type="radio" name="genero" value="masculino"  />	| femenino <input type="radio" name="genero" value="femenino"  />	</div>
</div>


<div class="field_row clearfix">	
<label for="phone_number" class="required">Teléfono:</label>	<div class='form_field'>
	<input type="text" name="phone_number" value="" id="phone_number" class="validate[required]"  />	</div>
</div>

<div class="field_row clearfix">	
<label for="celular">Celular:</label>	<div class='form_field'>
	<input type="text" name="celular" value="" id="celular"  />	</div>
</div>

<div class="field_row clearfix">	
<label for="address_1" class="required">Dirección:</label>	<div class='form_field'>
	<input type="text" name="address_1" value="" id="address_1"  />	</div>
</div>

<div class="field_row clearfix">	
<label for="address_2" class="required">Colonia:</label>	<div class='form_field'>
    <input type="text" name="address_2" value="" id="address_2" class="validate[required]"  />	
       <input type="hidden" name="id_colonia" id="id_colonia">
	</div>
</div>

<div class="field_row clearfix">	
<label for="zip">C.P.:</label>	<div class='form_field'>
	<input type="text" name="zip" value="" id="zip" readonly="readonly"  />	</div>
</div>


<div class="field_row clearfix">	
<label for="comments">Comentarios:</label>	<div class='form_field'>
	<textarea name="comments" cols="17" rows="5" id="comments" ></textarea>	</div>
</div>
<input type="submit" name="submit" value="Enviar" id="submit" class="btn btn-primary float_right"  /></fieldset>
</form><script type='text/javascript'>

//validation and submit handling
$(document).ready(function()
{

$("#nacimiento").DatePicker({
    format:'Y-m-d',
date:"2015-04-19",
    current:"2015-04-19",
    starts: 1,
    position: 'r',
onBeforeShow: function(){
    if($('#nacimiento').val()==""){
    $('#nacimiento').DatePickerSetDate("2015-04-19", true);
}else {
    $('#nacimiento').DatePickerSetDate($('#nacimiento').val(), true);
}
},
onChange: function(formated, dates){
    $('#nacimiento').val(formated);

    }
    });


$("#address_2").autocomplete(
            "../expediente/colonias.php",
            {
      minLength: 2, max:100}
        );
        
    $("#address_2").result(function(event, data, formatted)
    {
    //    $("#item").val("");
    if (data!='') {
          var n=data[1].split("_");
          $('#customer_form input[name=id_colonia]').val(n[0]);
          $('#customer_form input[name=zip]').val(n[1]);
    }
    });    


    
        $("#customer_form input[name=first_name], #customer_form input[name=last_name], #customer_form input[name=last_name2], #customer_form input[name=email], #customer_form input[name=phone_number]").change(function(){
        var nombre = $('#customer_form input[name=first_name]').val();
        var apellidop = $('#customer_form input[name=last_name]').val();
        var apellidom = $('#customer_form input[name=last_name2]').val();
        var email = $('#customer_form input[name=email]').val();
        var phone = $('#customer_form input[name=phone_number]').val();
        
        var parametros = {
            "nombre" : nombre,
            "apellidop" : apellidop,
            "apellidom" : apellidom,
            "email" : email,
            "phone" : phone
        };

         $.ajax({
                    data:  parametros,
                    url:   '../expediente/verificar.php',
                    type:  'post',
                    beforeSend: function () {
                            $("#resultado").html("Procesando, espere por favor...");
                    },
                    success:  function (response) {
                            if(response!='Correcto' && response!='correo' ){
                                $("#resultado").html(response);
                                  $('#customer_form input[name=verificado]').val(null);
                                $('#customer_form input[name=mismocorreo]').val(null);
                                 $('#bloquecorreo').hide();
                            } else if(response=='correo'){
                                $('#customer_form input[name=mismocorreo]').val(1);
                                $('#customer_form input[name=verificado]').val(1);
                                $('#bloquecorreo').show(1000);
                            }else{
                                  $("#resultado").html("Paciente valido");
                                  $('#customer_form input[name=verificado]').val(1);
                                $('#customer_form input[name=mismocorreo]').val(null);
                                $('#bloquecorreo').hide();
                                }
                    }
            });
         $.ajax({
                    data:  parametros,
                    url:   '../expediente/coincidencias.php',
                    type:  'post',
                    beforeSend: function () {
                            $("#coincidencia").html("Procesando, espere por favor...");
                    },
                    success:  function (response) {
                             $("#coincidencia").html(response);
                    }
            });
    });

    
    
    
    
    
	$('#customer_form').validate({
		submitHandler:function(form)
		{
            if($("#mismocorreo").val()==1){

               if($('input[name=verificacion1]:checked', '#customer_form').val() !=1 || $('input[name=esfamiliar]:checked', '#customer_form').val() !=1 ){
                    alert('No se puede utilizar ese correo');
                    return;
                }
            }

			$(form).ajaxSubmit({
			success:function(response)
			{
				tb_remove();
				post_person_form_submit(response);
			},
			dataType:'json'
		});

		},
		errorLabelContainer: "#error_message_box",
 		wrapper: "li",
		rules: 
		{
			first_name: "required",
            last_name: "required",
			last_name2: "required",
            email: "required",
            phone_number: "required",
            address_1: "required",
            address_2: "required",
            verificado: "required"
   		},
		messages: 
		{
     		first_name: "Nombre es un campo requerido",
             last_name: "Apellidos es un campo requerido",
             last_name2: "Apellido materno Campo requerido",
             email: "Correo requerido",
             phone_number: "Telefono de contacto requerido",
             address_1: "Calle y numero requerido",
             address_2: "Colonia requerida",
     		verificado: "El usuario no esta verificado"
		}
	});
});
</script>
<?php 
}
if($_GET['action']=='save'){

    header('Content-Type: application/json');

    $city= '';
    $state= '';
    $colonia= '';
    $zip= '';

    // colonias
    $sql = mysqli_query("SELECT `id`, `cp`, `colonia`, `municipio`, `estado`,`pais` FROM colonias where id='".$_POST['id_colonia']."'");
    if(mysql_num_rows($sql)>0){
        $row = mysql_fetch_assoc($sql);
        $city= $row['municipio'];
        $state= $row['estado'];
        $pais= $row['pais'];
        $colonia= $row['colonia'];
        $cp= $row['cp'];
    }



    $customers = array(
        'practica_id'=>$practica_id,
        'first_name'=>strtoupper($_POST['first_name']),
        'last_name'=>strtoupper($_POST['last_name']),
        'last_name2'=>strtoupper($_POST['last_name2']),
        'genero'=>$_POST['genero'],
        'email'=>$_POST['email'],
        'phone_number'=>$_POST['phone_number'],
        'celular'=>$_POST['celular'],
        'nacimiento'=>$_POST['nacimiento'],
        'address_1'=>$_POST['address_1'],
        'address_2'=>$colonia,
        'city'=>$city,
        'state'=>$state,
        'zip'=>$cp,
        'country'=>$pais,
        'comments'=>$_POST['comments']
    );
	
	$resultado=mysqli_query("INSERT INTO ospos_people (".implode(', ', array_keys($customers)).") VALUES ('".implode("', '", array_values($customers))."')");

    if(!mysql_error()){
        $resultado=mysqli_query("select max(person_id) from ospos_people where practica_id='$practica_id' and first_name='".strtoupper($_POST['first_name'])."' and  last_name='".strtoupper($_POST['last_name'])."' and phone_number='".$_POST['phone_number']."';");
        $row = mysql_fetch_array($resultado);
        $persona_id=$row[0];

    }else{
        echo "errores";
        $persona_id=-1;
    }


    $expedientes_data = array(
        'id'=>$persona_id,
        'practica_id'=>$practica_id,
        'nombre'=>strtoupper($_POST['first_name']),
        'apellidop'=>strtoupper($_POST['last_name']),
        'apellidom'=>strtoupper($_POST['last_name2']),
        'telefono'=>$_POST['phone_number'],
        'celular'=>$_POST['celular'],
        'direccion'=>$_POST['address_1'],
        'genero'=>$_POST['genero'],
        'email'=>$_POST['email'],
        'id_colonia'=>$_POST['id_colonia'],
        'colonia'=>$colonia,
        'municipio'=>$city,
        'estado'=>$state,
        'cp'=>$cp,
        'nacimiento'=>$_POST['nacimiento'],
        'fecha'=>date("Y-m-d H:i:s")
    );
    
	$resultado=mysqli_query("INSERT INTO ospos_expedientes (".implode(', ', array_keys($expedientes_data)).") VALUES ('".implode("', '", array_values($expedientes_data))."')");


    if(($_POST['first_name']!='')&&($_POST['last_name']!='') && $persona_id!='')
    {
        //New customer
        if($persona_id!=-1)
        {
            echo json_encode(array('success'=>true,'message'=>' Se agrego correctamente el paciente '.
                $_POST['first_name'].' '.$_POST['last_name'],'person_id'=>$persona_id));
        }
    }
    else//failure
    {
        echo json_encode(array('success'=>false,'message'=>' Error al recibir la información'.
            $_POST['first_name'].' '.$_POST['last_name'],'person_id'=>-1));
    }
}
?>