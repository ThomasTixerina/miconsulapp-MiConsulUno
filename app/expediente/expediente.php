<?php
defined('_JEXEC') or die;
include("db.php");
?>
<?php
$sql = mysqli_query("SELECT practica_id,cargo,id FROM users WHERE username='".$_SESSION["username"]."' AND password='".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];
$cargo_id = $row["cargo"];
$user_id = $row["id"];


if (isset($practica_id)){

?>

<div class="block2">

                    
<script type="text/javascript">
$(document).ready(function() {
    
    function togglemenu(irmenu,topmenu){
        $("#"+topmenu + " a").parent().removeClass("currnav");
        $(irmenu).parent().addClass("currnav");
    }
    $('div.miconsulnav a').click(function(){
        togglemenu("."+$(this).attr("class"),$(this).closest("div").attr("id"));
    });
    function toggleexpedientetabs(irmenu){
        var menuitems = Array();
            menuitems[0] = "datos_p";
            menuitems[1] = "exa_m";
            menuitems[2] = "exa_d";
            menuitems[3] = "diag";
            menuitems[4] = "plan";
            menuitems[5] = "evol";
            menuitems[6] = "historial";


        $.each(menuitems,function(){
           $("#"+this).css('display','none').css('opacity','0').css('filter','alpha(opacity=0)');
        });
        $("#"+irmenu).css('display','block').css('opacity','0').animate({ opacity:1, filter:'alpha(opacity=100)' }).fadeIn();
    }
    
    $('#menuconsulta a').click(function(){
        toggleexpedientetabs(($(this).attr("class")).substr(3));
        return false;
    });
    $('input.crearexp').click(function(){
        toggleexpedientetabs(($(this).attr("class")).substr(3).replace(" crearexp btn btn-primary",""));
        return false;
    });
});
</script>
<?php
if ($_GET["t"]=="crear") {
?>
<script type='text/javascript'>
function findValue(li) {
    if( li == null ) return alert("No match!");

    // if coming from an AJAX call, let's use the CityId as the value
    if( !!li.extra ) var sValue = li.extra[0];

    // otherwise, let's just display the value in the text box
    else var sValue = li.selectValue;
//    $('#formexpediente input[name=zip]').val(sValue);
    alert("The value you selected was: " + sValue);
}

function selectItem(li) {
    findValue(li);
}

function formatItem(row) {
    return row[0] ;
//    return row[0] + " (id: " + row[1] + ")";
}

function lookupAjax(){
    var oSuggest = $("#colonia")[0].autocompleter;
     alert(oSuggest) ;
    oSuggest.findValue();

    return false;
}


$(document).ready(function() {
    $("#colonia").autocomplete(
        "expediente/colonias.php",
        {
  minLength: 2}
    );
    
$("#colonia").result(function(event, data, formatted)
{
//    $("#item").val("");
if (data!='') {
      var n=data[1].split("_");
      $('#formexpediente input[name=id_colonia]').val(n[0]);
      $('#formexpediente input[name=cp]').val(n[1]);
}
});    


    
});
</script>
<script type="text/javascript">

    function updateodontograma(){
        $("#btnupdateodontograma").attr("disabled","disabled").val("Actualizando...");
        var opacities = "";
        $("img[style]").each(function(index) {
            if(($(this).attr('class')=="caries" ||
                $(this).attr('class')=="restauraciones" ||
                $(this).attr('class')=="coronas" ||
                $(this).attr('class')=="ausencias" ||
                $(this).attr('class')=="notas") && $(this).css('opacity')=="1"){
                if ($(this).attr('class')=="notas"){
                    opacities = opacities+$(this).attr('id')+"|"+$("#n"+this.id.substr(1,2)+"aus").prop("notas")+",";
                    //alert($("#n"+this.id.substr(1,2)+"aus").prop("notas"));
                }else{
                    opacities = opacities+$(this).attr('id')+",";
                }
            }
        });
        $("input#odontogramainput").val(opacities);
    }


$(document).ready(function() {
    
    
        $("#formexpediente input[name=nombre], #formexpediente input[name=apellidop], #formexpediente input[name=apellidom], #formexpediente input[name=email]").change(function(){
        var nombre = $('#formexpediente input[name=nombre]').val();
        var apellidop = $('#formexpediente input[name=apellidop]').val();
        var apellidom = $('#formexpediente input[name=apellidom]').val();
        var email = $('#formexpediente input[name=email]').val();
        
        var parametros = {
            "nombre" : nombre,
            "apellidop" : apellidop,
            "apellidom" : apellidom,
            "email" : email
        };

         $.ajax({
                    data:  parametros,
                    url:   'expediente/verificar.php',
                    type:  'post',
                    beforeSend: function () {
                            $("#resultado").html("Procesando, espere por favor...");
                    },
                    success:  function (response) {

                        if(response!='Correcto' && response!='correo' ){
                            $("#resultado").html(response);
                            $('#formexpediente input[name=verificado]').val(null);
                            $('#formexpediente input[name=mismocorreo]').val(null);
                            $('#bloquecorreo').hide();
                        } else if(response=='correo'){
                            $('#formexpediente input[name=mismocorreo]').val(1);
                            $('#formexpediente input[name=verificado]').val(1);
                            $('#bloquecorreo').show(1000);
                        }else{
                            $("#resultado").html("Paciente valido");
                            $('#formexpediente input[name=verificado]').val(1);
                            $('#formexpediente input[name=mismocorreo]').val(null);
                            $('#bloquecorreo').hide();
                        }
                    }
            });
    });

    
    
    $("form#formexpediente").submit(function(){
        
      if( $("#formexpediente").validationEngine('validate') ){ 
        submitregistro();
      } else {
        var n = noty({
        text: 'Hubo un error con el registro. <br><br>Favor de verificar los campos ',
        type: 'error',
        dismissQueue: true,
        layout: 'top' ,
        timeout: 5000,
        closeWith: ['click']
      });
      }
        return false;
    });
    
    
    function submitregistro() {

        if($("#mismocorreo").val()==1){

            if($('input[name=verificacion1]:checked', '#customer_form').val() !=1 || $('input[name=esfamiliar]:checked', '#customer_form').val() !=1 ){
                alert('No se puede utilizar ese correo');
                return;
            }
        }
        var opacities = "";
        $("img[style]").each(function(index) {
            if(($(this).attr('class')=="caries" || $(this).attr('class')=="restauraciones" || $(this).attr('class')=="coronas" || $(this).attr('class')=="ausencias") && $(this).css('opacity')=="1"){
                opacities = opacities+$(this).attr('id')+",";
            }
        });
        $("input#odontogramainput").val(opacities);
    	var dataString = $("form#formexpediente").serialize();
    	//var n = $("#getall").text(dataString);
        //var n = noty({text: dataString });return false;
    	$.ajax({
    		type: "POST",
    		url: "expediente/crearexpediente.php",
    		data: dataString,
    		success: function(echoval) {
                var echo = JSON.parse(echoval);
    			if (echo.type != "error") {
    				var n = noty({
    					text: 'El expediente de <i>' + echo.val + '</i> ha sido registrado con &eacute;xito.',
    					type: 'success',
    					dismissQueue: true,
    					layout: 'top',
    					template: '<div class="noty_message"><span class="noty_text"></span><div class="noty_close"></div></div>',
    					animation: {
    						open: {
    							height: 'toggle'
    						},
    						close: {
    							height: 'toggle'
    						},
    						easing: 'swing',
    						speed: 500 // opening & closing animation speed
    					},
    					timeout: 5000,
    
    					closeWith: ['hover'],
    					// ['click', 'button', 'hover']
    					callback: {
    						onShow: function() {
    							hideRegistroShowLogin(echo.val,echo.id);
    						}
    					}
    				});
    			} else {
    				var n = noty({
    					text: 'Hubo un error con el registro. Error: '+echo.val,
    					type: 'error',
    					dismissQueue: true,
    					layout: 'top',
    					template: '<div class="noty_message"><span class="noty_text"></span><div class="noty_close"></div></div>',
    					animation: {
    						open: {
    							height: 'toggle'
    						},
    						close: {
    							height: 'toggle'
    						},
    						easing: 'swing',
    						speed: 500 // opening & closing animation speed
    					},
    					timeout: 5000,
    
    					closeWith: ['hover'],
    					// ['click', 'button', 'hover']
    					callback: {
    						onShow: function() {}
    					}
    				});
    			}
    		}
    	});
    	return false;
    
    }
    
    function hideRegistroShowLogin(uname,id) {
    	$("div#registropaciente").hide();
        $("#irexpediente").attr("href","?a=expediente&t=consultar&id="+id).html(uname);
    	$("div#postregistro").fadeIn(1000);
    }
});
	</script>
<?php
}
?>

<?php                
include("miconsulnav.php");

//if ($cargo_id=="3") die;?>
<div id="menupaciente" class="miconsulnav">
  <ul>
    <li<?php if ($_GET["t"]=="consultar" || $_GET["t"]=="") echo ' class="currnav"'; ?>><a class="ir_consulta" href="index.php?a=expediente&t=consultar">Consulta expediente</a></li>
    <?php if ($practica_id != "16"){ ?>
    <li<?php if ($_GET["t"]=="crear") echo ' class="currnav"'; ?>><a class="ir_crearexp" href="index.php?a=expediente&t=crear">Crear expediente</a></li>
    <?php }else if ($cargo_id == "1" || $cargo_id == "2" || $cargo_id == "3"){ ?>
    <li<?php if ($_GET["t"]=="crear") echo ' class="currnav"'; ?>><a class="ir_crearexp" href="index.php?a=expediente&t=crear">Crear expediente</a></li>
    <?php } else { ?>
    <li><a href="#">Crear expediente en recepci&oacute;n</a></li>
    <?php } ?>
  </ul>
</div>
<br />&nbsp;<br />
<?php

if ($_GET["t"]=="crear") {
    
?>


<div id="registropaciente">
    <form id="formexpediente" name="formexpediente" action="expediente/crearexpediente.php" method="post">
    <input type="hidden" name="verificado" id="verificado" value="" class="validate[required]">
    <div id="datos_p" style="padding:25px;">
        <fieldset id="fsdatospersonales"><legend>Datos Personales del Paciente</legend>
            <table class="expediente">
                <tr><td style="text-align: right;padding-right:8px;color:red;">Nombre:</td>
                    <td><input  type="text" name="nombre" id="nombre" title="Nombre(s)" class="validate[required] default-value" value="Nombre(s)" />
                        <input  type="text" name="apellidop" id="apellidop" title="Apellido Paterno" class="validate[required] default-value" value="Apellido Paterno" />
                        <input  type="text" name="apellidom" id="apellidom" title="Apellido Materno" class="validate[required] default-value" value="Apellido Materno" />
                    </td></tr>
                <tr><td style="text-align: right;padding-right:8px;color:red;">Email:</td>
                    <td><input type="text" name="email" id="email" title="Email" class="input-xlarge default-value validate[required]" value="Email" size="74" /></td></tr>

                <tr>
                <td colspan="2">
                    <div id="bloquecorreo" style="display: none">
                        <div class="field_row clearfix">
                            <div class="required">Este correo ya esta en la base de datos<br>Desea volverlo a utilizar:</div>
                            <div class='form_field' style="float: right;">
                                <input type="radio" name="verificacion1" value="0" checked>No volver a utilizar<br>
                                <input type="radio" name="verificacion1" value="1"> Utilizar el correo
                            </div>
                        </div>
                        <div class="field_row clearfix">
                            <label class="required" for="last_name2">Es familiar del paciente:</label>
                            <div class='form_field'  style="float: right;">
                                <input type="radio" name="esfamiliar" value="0" checked> No es Familiar<br>
                                <input type="radio" name="esfamiliar" value="1"> Si es familiar
                            </div>
                        </div>
                    </div>


                </td>

                </tr>



                <tr><td colspan="2" id="resultado"></td></tr>
                <tr><td style="text-align: right;padding-right:8px;">Calle:</td>
                    <td><input type="text" name="direccion" id="direccion" title="Direcci&oacute;n" class="input-xxlarge default-value" value="Direcci&oacute;n" size="74" /></td></tr>
              
                <tr><td style="text-align: right;padding-right:8px;" class="">Colonia:</td>
                    <td><input type="text" name="colonia" id="colonia" class="input-xxlarge " value="" size="74"  />
                    <input type="hidden" name="id_colonia" id="id_colonia">
                    </td></tr>
                <tr><td style="text-align: right;padding-right:8px;">Codigo Postal:</td>
                    <td><input type="text" name="cp" id="cp"  value="" size="74" readonly="readonly" />
                    </td></tr>
              
              
              
                <tr><td style="text-align: right;padding-right:8px;">Tel&eacute;fono:</td>
                    <td><input type="text" name="telefono" id="telefono" title="Tel&eacute;fono" class="default-value" value="Tel&eacute;fono" size="10" /></td></tr>
                <tr><td style="text-align: right;padding-right:8px;">Celular:</td>
                    <td><input type="text" name="celular" id="celular" title="Celular" class="default-value" value="Celular" size="10" /></td></tr>
                <tr><td style="text-align: right;padding-right:8px;">Tel&eacute;fono alt.<br />(trabajo, oficina, etc.):</td>
                    <td><input  type="text" name="telefono2" id="telefono2" title="Tel&eacute;fono Alternativo" size="10" class="default-value" value="Tel&eacute;fono Altern." /></td></tr>
                <tr><td style="text-align: right;padding-right:8px;">Ocupaci&oacute;n:</td>
                    <td><input type="text" name="ocupacion" id="ocupacion" title="Ocupaci&oacute;n" class="default-value" value="Ocupaci&oacute;n" /></td></tr>
                <tr><td style="text-align: right;padding-right:8px;">Fecha de nacimiento:</td>
                    <td><input id="nacimiento" name="nacimiento" type="text" maxlength="10" class="validate[required]" />
                        <script type="text/javascript">$("#nacimiento").datepicker({yearRange: "c-40:+0", numberOfMonths: 3, stepMonths:3, defaultDate: new Date(1960,0,1),changeYear: true}).datepicker("option", "dateFormat","yy-mm-dd");</script></td></tr>
                <tr><td style="text-align: right;padding-right:8px;">G&eacute;nero:</td>
                    <td>femenino<input  type="radio" id="genero" name="genero" title="G&eacute;nero" value="femenino" /> &nbsp; masculino <input type="radio" id="genero" name="genero" title="G&eacute;nero" value="masculino" /></td></tr>
                <tr><td style="text-align: right;padding-right:8px;">Estado civil:</td>
                    <td><input  type="text" name="marital" id="marital" title="Estado civil" class="default-value" value="Estado civil" /></td></tr>
                <tr><td style="text-align: right;padding-right:8px;">Peso:</td>
                    <td><input type="text" name="peso" id="peso" title="Peso" class="default-value" value="Peso (kg)" /> <a href="http://dentadose.com" target="_blank">DentaDose</a></td></tr>
                <tr><td style="text-align: right;padding-right:8px;">Estatura:</td>
                    <td><input type="text" name="estatura" id="estatura" title="Estatura" class="default-value" value="Estatura (cms)" /></td></tr>
                <tr><td style="text-align: right;padding-right:8px;">Referido por:</td>
                    <td><input type="text" name="ref_nombre" id="ref_nombre" title="Nombre de referencia" class="default-value" value="Nombre y especialidad" size="40" /> &nbsp; Tel&eacute;fono: <input  type="text" name="ref_telefono" id="ref_telefono" title="Tel&eacute;fono de la Referencia" class="default-value" value="de la referencia" size="10" /></td></tr>
                 
                 <tr><td style="text-align: right;padding-right:8px;">Nombre de familiar o<br />contacto de emergencia:</td>
                    <td><div style="display:inline-block;"><input type="text" name="familiar_nombre" id="familiar_nombre" title="Nombre de familiar/contacto" class="default-value" value="Nombre de familiar/contacto" size="40" /> &nbsp; Tel&eacute;fono: <input  type="text" name="familiar_telefono" id="familiar_telefono" title="Tel&eacute;fono de familiar/contacto" class="default-value" value="del contacto" size="10" /><br />
                        <div class="f_right">Parentezco: <input  type="text" name="familiar_parentezco" id="familiar_parentezco" title="Parentezco" class="default-value" value="Parentezco" /></div></div></td></tr>
                <tr><td style="text-align: right;padding-right:8px;">Motivo de consulta:</td>
                    <td><textarea style="width:66%" rows="3" name="motivo_consulta" id="motivo_consulta" style="color: #ccc;" title="Motivo de Consulta" class="default-value">Explicaci&oacute;n con palabras textuales del paciente.</textarea></td></tr>
                <tr><td style="text-align: right;padding-right:8px;">Padecimiento actual:</td>
                    <td><textarea style="width:66%" rows="3" name="padecimiento_actual" id="padecimiento_actual" style="color: #ccc;" title="Padecimiento Actual" class="default-value">Descripci&oacute;n general de la condici&oacute;n del paciente.</textarea></td></tr>
            </table>
            <input type="button" class="ir_exa_m crearexp btn btn-primary" value="Continuar a Examinaci&oacute;n M&eacute;dica" />
        </fieldset>
    </div>
    
    <div id="exa_m" style="display: none; padding:25px;">
        <fieldset style="width: 650px;"><legend>Examinaci&oacute;n M&eacute;dica</legend>
        <fieldset style="margin-left:20px;"><legend class="legendsmaller">Signos Vitales</legend>
            <table class="expediente" style=" margin-left:20px;">
                <tr><td style="text-align: right;padding-right:8px;">Presi&oacute;n arterial:</td>
                    <td><input type="text" name="presion" id="presion" title="Presi&oacute;n Arterial" value="" size="8" /></td>
                    <td style="text-align: right;padding-right:8px;">Frecuencia cardiaca:</td>
                    <td><input type="text" name="frecuencia_c" id="frecuencia_c" title="Frecuencia Cardiaca" value="" size="8" /></td>
                </tr>
                <tr><td style="text-align: right;padding-right:8px;">Temperatura:</td>
                    <td><input type="text" name="temperatura" id="temperatura" title="Temperatura" value="" size="8" /></td>
                    <td style="text-align: right;padding-right:8px;">Frecuencia respiratoria:</td>
                    <td><input type="text" name="frecuencia_r" id="frecuencia_r" title="Frecuencia Respiratoria" value="" size="8" /></td>
                </tr>
            </table>
        </fieldset>
        <fieldset style=" margin-left:20px;"><legend class="legendsmaller">Antecedentes</legend>
            <table class="expediente" style=" margin-left:20px;width:100%;">
                <tr><td style="text-align: right;padding-right:8px;width:20%;">Personales patológicos:</td>
                    <td><textarea style="width:66%" rows="3" name="antec_personales_pato" id="antec_personales_pato" style="color: #ccc;" title="Antecedentes Personales Patol&oacute;gicos" class="default-value">Descripci&oacute;n de antecedentes m&eacute;dicos del paciente.</textarea></td></tr>
                <tr><td style="text-align: right;padding-right:8px;width:20%;">Personales no patológicos:</td>
                    <td><textarea style="width:66%" rows="3" name="antec_personales_no_pato" id="antec_personales_no_pato" style="color: #ccc;" title="Antecedentes Personales Patol&oacute;gicos" class="default-value">Descripci&oacute;n de antecedentes m&eacute;dicos del paciente.</textarea></td></tr>
                <tr><td style="text-align: right;padding-right:8px;">Familiares:</td>
                    <td><textarea style="width:66%" rows="3" name="antec_familiares" id="antec_familiares" style="color: #ccc;" title="Antecedentes Familiares" class="default-value">Descripci&oacute;n de antecedentes familiares del paciente.</textarea></td></tr>
                <tr><td style="text-align: right;padding-right:8px;width:20%;">Gineco-obst&eacute;tricos:</td>
                    <td><textarea style="width:66%" rows="3" name="antec_gine" id="antec_gine" style="color: #ccc;" title="Antecedentes Gineco-obst&eacute;tricos" class="default-value">Descripci&oacute;n de antecedentes m&eacute;dicos del paciente.</textarea></td></tr>
            </table>
        </fieldset>
        <fieldset style=" margin-left:20px;"><legend class="legendsmaller">Exploraci&oacute;n por aparatos y sistemas</legend>
            <table class="expediente" style=" margin-left:20px;">
                <tr><td style="vertical-align: top; width:20%;">Marcar si est&aacute; afectado y dar una explicaci&oacute;n:</td>
                    <td>
                    <table><tr><td>Constituci&oacute;n: <input type="checkbox" onclick="this.form.constitucion.disabled=!this.checked;" /></td>
                            <td><input type="text" name="constitucion" id="contitucion" title="Contituci&oacute;n" disabled="true" /></td></tr>
                        <tr><td>Piel:           <input type="checkbox" onclick="this.form.piel.disabled=!this.checked;" /></td>
                            <td><input type="text" name="piel" id="piel" title="Piel" disabled="true" /></td></tr>
                        <tr><td>Cabeza:         <input type="checkbox" onclick="this.form.cabeza.disabled=!this.checked;" /></td>
                            <td><input type="text" name="cabeza" id="cabeza" title="Cabeza" disabled="true" /></td></tr>
                        <tr><td>Ojos:           <input type="checkbox" onclick="this.form.ojos.disabled=!this.checked;" /></td>
                            <td><input type="text" name="ojos" id="ojos" title="Ojos" disabled="true" /></td></tr>
                        <tr><td>Auditivo:          <input type="checkbox" onclick="this.form.auditivo.disabled=!this.checked;" /></td>
                            <td><input type="text" name="auditivo" id="auditivo" title="Auditivo" disabled="true" /></td></tr>
                        <tr><td>Respiratorio:   <input type="checkbox" onclick="this.form.respiratorio.disabled=!this.checked;" /></td>
                            <td><input type="text" name="respiratorio" id="respiratorio" title="Respiratorio" disabled="true" /></td></tr>
                        <tr><td>Cardiovascular: <input type="checkbox" onclick="this.form.cardiovascular.disabled=!this.checked;" /></td>
                            <td><input type="text" name="cardiovascular" id="cardiovascular" title="Cardiovascular" disabled="true" /></td></tr>
                        <tr><td>Linf&aacute;tico:      <input type="checkbox" onclick="this.form.linfatico.disabled=!this.checked;" /></td>
                            <td><input type="text" name="linfatico" id="linfatico" title="Linf&aacute;tico" disabled="true" /></td></tr>
                        <tr><td>Renal:      <input type="checkbox" onclick="this.form.renal.disabled=!this.checked;" /></td>
                            <td><input type="text" name="renal" id="renal" title="Renal" disabled="true" /></td></tr>
                        <tr><td>Gastrointestinal: <input type="checkbox" onclick="this.form.gastrointestinal.disabled=!this.checked;" /></td>
                            <td><input type="text" name="gastrointestinal" id="gastrointestinal" title="Gastrointestinal" disabled="true" /></td></tr>
                        <tr><td>Genitourinario: <input type="checkbox" onclick="this.form.genitourinario.disabled=!this.checked;" /></td>
                            <td><input type="text" name="genitourinario" id="genitourinario" title="Genitourinario" disabled="true" /></td></tr>
                        <tr><td>Musculoesquel&eacute;tico: <input type="checkbox" onclick="this.form.musculoesqueletico.disabled=!this.checked;" /></td>
                            <td><input type="text" name="musculoesqueletico" id="musculoesqueletico" title="Musculoesquel&eacute;tico" disabled="true" /></td></tr>
                        <tr><td>End&oacute;crino:      <input type="checkbox" onclick="this.form.endocrino.disabled=!this.checked;" /></td>
                            <td><input type="text" name="endocrino" id="endocrino" title="End&oacute;crino" disabled="true" /></td></tr>
                        <tr><td>Nervioso:       <input type="checkbox" onclick="this.form.nervioso.disabled=!this.checked;" /></td>
                            <td><input type="text" name="nervioso" id="nervioso" title="Nervioso" disabled="true" /></td></tr>
                    </table>
                    </td>
                </tr>
            </table>
        </fieldset>
        <input type="button" class="ir_datos_p crearexp btn btn-primary" value="Regresar a Datos Personales" />
        <input type="button" class="ir_exa_d crearexp btn btn-primary" value="Continuar a Examinaci&oacute;n Dental" />
        </fieldset>
    </div>
    
    <div id="exa_d" style="display: none; padding:25px;">
        <fieldset ><legend>Examinaci&oacute;n Dental</legend>
        <fieldset ><legend class="legendsmaller">Odontograma</legend>
        
        <?php 
    require_once('expediente/odontograma.php');
    ?>
        
        
        
        
        </fieldset>
        <input type="button" class="ir_exa_m crearexp btn btn-primary" value="Regresar a Examinaci&oacute;n M&eacute;dica" />
        <input type="button" class="ir_diag crearexp btn btn-primary" value="Continuar a Diagn&oacute;stico" />
        </fieldset>
    </div>
    
    <div id="diag" style="display: none; padding:25px;">
        <fieldset ><legend>Diagn&oacute;stico</legend>
            <table>
                <tr>
                    <td><textarea rows="6" name="diagnostico" id="diagnostico" style="color: #ccc;width:650px;" title="Diagn&oacute;stico" class="default-value">Diagn&oacute;stico</textarea></td></tr>
            </table>
        
       
        <input type="button" class="ir_exa_d crearexp btn btn-primary" value="Regresar a Examinaci&oacute;n Dental" />
        <input type="submit" id="registrarsubmit" class="btn btn-primary registrar_exp" value="Registrar Expediente" />
        </fieldset>
    </div>

    </form>
</div>
<div id="getall" style="display: ;"></div>
<div id="postregistro" style="display:none;margin-right:auto;margin-left:auto;">
Ir al expediente de <a href="#" id="irexpediente"></a>.</div>

<?php
} elseif ( $_GET["t"]=="consultar" || $_GET["t"]==""){
    
    ?>

    <?php

    require_once('expediente/consultaexpediente.php');

}
?>

</div>
<?php

} //if (isset($_SESSION["username"]))
else { //isset session username
    require("wronglogin.php");
}
?>
<script type="text/javascript">
default_values();
</script>