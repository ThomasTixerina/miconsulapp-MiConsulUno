<div class="block2">
<?php
defined('_JEXEC') or die;

include("db.php");
include("codigos.php");

$sql = mysqli_query("SELECT practica_id,cargo FROM users WHERE username='".$_SESSION["username"]."' AND password='".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];
if ($row["cargo"]<>"1") die;
include("miconsulnav.php");
if (isset($practica_id)){
?>

<script type="text/javascript">

function finishAjax(id, response){
    $('#loader').hide();
    $('#'+id).html(unescape(response));
    $('#'+id).fadeIn();
}
</script>
<?php

$sql = mysqli_query("SELECT permisos FROM practica WHERE id='".$practica_id."';");
$row = mysql_fetch_assoc($sql);
$permisos=$row[0];

if(!permisos('basico',$permisos))    {
    ?>
<div class="miconsulnav">
  <ul>
    <li<?php echo ($_GET["t"]=="principal")?' class="currnav"':''; ?>><a href="index.php?a=administracion&t=principal">Datos principales</a></li>
    <li<?php echo ($_GET["t"]=="servicios")?' class="currnav"':''; ?>><a href="index.php?a=administracion&t=servicios">Servicios</a></li>
    <li<?php echo ($_GET["t"]=="materiales")?' class="currnav"':''; ?>><a href="index.php?a=administracion&t=materiales">Materiales</a></li>
    <li<?php echo ($_GET["t"]=="cmateriales")?' class="currnav"':''; ?>><a href="index.php?a=administracion&t=cmateriales">Categoria Mat.</a></li>
    <li<?php echo ($_GET["t"]=="cplan")?' class="currnav"':''; ?>><a href="index.php?a=administracion&t=cplan">Zonas.</a></li>
    <li<?php echo ($_GET["t"]=="especialidades")?' class="currnav"':''; ?>><a href="index.php?a=administracion&t=especialidades">Especialidades</a></li>
    <li<?php echo ($_GET["t"]=="personal")?' class="currnav"':''; ?>><a href="index.php?a=administracion&t=personal">Doctores/Personal</a></li>
    <li<?php echo ($_GET["t"]=="doctores")?' class="currnav"':''; ?>><a href="index.php?a=administracion&t=doctores">Comisiones</a></li>
    <li<?php echo ($_GET["t"]=="referido")?' class="currnav"':''; ?>><a href="index.php?a=administracion&t=referido">Referido</a></li>
    <li<?php echo ($_GET["t"]=="sucursales")?' class="currnav"':''; ?>><a href="index.php?a=administracion&t=sucursales">Sucursales</a></li>
  </ul>
</div>
<?php
}else{

    $permisos=$_SESSION["permisos"];
echo '
<div class="miconsulnav">
  <ul>
    '.(permisos('ProDP',$permisos)?'<li'.(($_GET["t"]=="principal")?' class="currnav"':'').'><a href="index.php?a=administracion&t=principal">Datos principales</a></li>':'').'
    '.(permisos('ProSE',$permisos)?'<li'.(($_GET["t"]=="servicios")?' class="currnav"':'').'><a href="index.php?a=administracion&t=servicios">Servicios</a></li>':'').'
    '.(permisos('ProMA',$permisos)?'<li'.(($_GET["t"]=="materiales")?' class="currnav"':'').'><a href="index.php?a=administracion&t=materiales">Materiales</a></li>':'').'
    '.(permisos('ProCM',$permisos)?'<li'.(($_GET["t"]=="cmateriales")?' class="currnav"':'').'><a href="index.php?a=administracion&t=cmateriales">Categoria Mat.</a></li>':'').'
    '.(permisos('ProZO',$permisos)?'<li'.(($_GET["t"]=="cplan")?' class="currnav"':'').'><a href="index.php?a=administracion&t=cplan">Zonas.</a></li>':'').'
    '.(permisos('ProES',$permisos)?'<li'.(($_GET["t"]=="especialidades")?' class="currnav"':'').'><a href="index.php?a=administracion&t=especialidades">Especialidades</a></li>':'').'
    '.(permisos('ProPE',$permisos)?'<li'.(($_GET["t"]=="personal")?' class="currnav"':'' ).'><a href="index.php?a=administracion&t=personal">Doctores/Personal</a></li>':'').'
    '.(permisos('ProCO',$permisos)?'<li'.(($_GET["t"]=="doctores")?' class="currnav"':'' ).'><a href="index.php?a=administracion&t=doctores">Comisiones</a></li>':'').'
    '.(permisos('ProSU',$permisos)?'<li'.(($_GET["t"]=="sucursales")?' class="currnav"':'').'><a href="index.php?a=administracion&t=sucursales">Sucursales</a></li>':'').'
  </ul>
</div>';
}
?>
<div style="<?php echo ($_GET["t"]=="servicios" || $_GET["t"]=="referido")?"width:100%;":"padding:20px;width:924px;"?>clear:both">
<?php  if ($_GET["t"]=="principal"){ //@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@   PRINCIPAL
    include("datosprincipales.php");
?>
<?php } else  if ($_GET["t"]=="servicios"){ //@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@   SERVICIOS
?>

<div style="padding:20px;clear:both;">

    <script type="text/javascript">
        function loadservicio(name){
            $("#wrapperinfoservicio").hide();
            
            $.post("administracion/getservicioinfo.php", {
                    id: name
            }, function(response){
                    setTimeout("finishAjax('infoservicio', '"+escape(response)+"')", 100);
            });
            $("#wrapperinfoservicio").fadeIn();
        }
    </script>
    
    <table><tr><th><br />
        <input type="button" class="btn btn-primary" onclick="loadcrearservicio();return false;" value="Agregar un servicio" id="crearservicio" />
        </th>
        <th><br />
            
        </th></tr>
        <tr><td class=""><b>Servicios:</b><br />
        <div style="height: 1850px;width:300px;">
        <div id="servicios">
        </div>
        </div>
        </td>
        <td  style="width:400px;text-align:center;">
            <div id="wrapperinfoservicio">
            <div id="infoservicio" style="height:136px;">
            </div></div>
        </td></tr>
        </table>
        
    <?php
    include("administracion/servicioslist.php");
    include("administracion/agregarmaterial.php");

?></div><?php





}
else if ($_GET["t"]=="materiales"){ //@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@   MATERIALES
    ?>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#materiales').change(function(){
                    $('#infomateriales').hide();
                    $('#loader').show();
                    $.post("administracion/infomateriales.php", {
                            material: $('#materiales').val()
                    }, function(response){
                            setTimeout("finishAjax('infomateriales', '"+escape(response)+"')", 100);
                    });
                    return false;
            });
        });
    </script>
    <table><tr><td class="adminheading"><b>Materiales:</b><br />
        <select size="16" id="materiales" >
        </select>
        </td>
        <td>
            <div id="loader" style="padding:20px;background:url('images/preloader.gif') no-repeat 100px;"><strong>Cargando...</strong></div>
            <div id="infomateriales">  - Selecciona un material para ver su informaci&oacute;n.</div>
        </td>
    </tr>
    <tr><td>
    <br />
    <input type="button" class="btn btn-primary" onclick="loadcrearmaterial();return false;" value="Agregar un material" id="crearmaterial" /></td>
    <td></td></tr></table><br />
    <?php
    include("administracion/materialeslist.php");










    

}
else if ($_GET["t"]=="especialidades"){  //@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@   ESPECIALIDADES
    include("administracion/especialidades.php");

}
else if ($_GET["t"]=="cmateriales"){  //@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@   ESPECIALIDADES
    include("administracion/cmateriales.php");

}else if ($_GET["t"]=="cplan"){  //@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@   ESPECIALIDADES
    include("administracion/cplan.php");
}
else if ($_GET["t"]=="personal"){  //@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@   PERSONAL
    ?>
    <table><tr><td>
        <div style="overflow:auto;">
            <table id="personal" style="width:650px;" class="table table-striped table-hover table-condensed table-bordered"><tr><td></td></tr>
            </table>
        </div></td><td><div id="loader" style="padding:20px;background:url('images/preloader.gif') no-repeat 100px;"><strong>Cargando...</strong></div>
            <div id="datosdrpersonal" style="overflow:auto;width:550px;"></div>
            <div style="width:100%;text-align:center;">
                <input type="button" onclick="loadeditdr();return false;" id="getdredit" class="btn btn-primary" style="display:none;" value="Editar" />
                <input type="button" onclick="deletedr();return false;" id="deletedr" class="btn btn-danger" style="display:none;" value="Eliminar" />
            </div>
            </td>
    </tr></table>
    <script type="text/javascript">
        function getdr(iddr){
            $('#datosdrpersonal').hide();

            $('#loader').show();
            $.post("administracion/getdr.php", {
                    id: iddr
            }, function(response){
                //$('#datosdrpersonal').html(unescape(response));
                //$('#datosdrpersonal').fadeIn();
                finishAjax('datosdrpersonal', escape(response));
            });
            $("html, body").animate({ scrollTop: 0 });
            $.post("administracion/geteditdr.php", {
                    id: iddr
            }, function(response){
                //$('#datosdrpersonal').html(unescape(response));
                //$('#datosdrpersonal').fadeIn();
                finishAjax('diveditdr', escape(response));
                $("#diveditdr").hide();
                $("#getdredit").show();
                $("#deletedr").show();
            });
        }
        function loadeditdr(){
            var n = noty({
        		text: '',
        		type: 'confirmation',layout: 'center',modal:true,
                dismissQueue: true,
                template: '<div class="noty_message"><div class="noty_text notyeditdr" style="width:550px;height:400px;overflow:scroll;"></div><div class="noty_close"></div></div>',
                 callback: {
                    onShow: function() {$("#diveditdr").appendTo(".notyeditdr").show();
                            var validatoreditdr = $("#formeditdr").validate({
                				rules: {
                					password: {minlength: 5},
                					password2: {equalTo: "#editpassword"},
                					email: {required: true,email: true,minlength: 2}
                				},
                				messages: {
                					password: {minlength: jQuery.format("Ingrese al menos {0} caracteres. ")},
                					password2: {equalTo: "Las contrase&ntilde;as deben ser iguales. "},
                					email: {
                						required: "Ingrese su correo electr&oacute;nico. ",
                						notdefault: "Ingrese su correo electr&oacute;nico. ",
                						email: "Ingrese un correo electr&oacute;nico v&aacute;lido. ",
                						minlength: "Ingrese al menos {0} caracteres. ",
                						remote: jQuery.format("<i>{0}</i> ya est&aacute; registrado en nuestra base de datos. ")
                					},
                					email2: {equalTo: "Verifique que los correos electr&oacute;nicos concuerden. "}
                				},
                				errorPlacement: function(error, element) {
                					if (error.html()!=""){
                                        var n = noty({
                								text: error,dismissQueue:true,
                								type: 'error',closeWith: ['hover']
                							});
                                    }
                				},
                				submitHandler: function() {
                					submiteditdr();
                				},
                				success: function(label) {
                					label.html(" ").addClass("checked");
                				}
                			});
                
                			function submiteditdr() {
                                $("input").each(function(){
                                    if ($(this).css("color")=="rgb(204, 204, 204)")
                                        $(this).val("");
                                });
                				var dataString = $("form#formeditdr").serialize();
                				//alert(dataString);return false;
                				$.ajax({
                					type: "POST",
                					url: "administracion/changedr.php",
                					data: dataString,
                					success: function(echoval) {
                					   echo = JSON.parse(echoval);
                						if (echo.type != "error") {
                							var n = noty({
                								text: 'Los datos de <i>' + echo.val + '</i> han sido actualizados.',
                								type: 'success',closeWith: ['hover']
                							});
                							document.getElementById("formeditdr").reset();
                                            $("#getdredit").hide();
                                            $("#deletedr").hide();
                                            $("#datosdrpersonal").fadeOut();
                                            loaddrs();
                						} else {
                							var n = noty({
                								text: 'Hubo un error con la actualizaci&oacute;n. Error: '+echo.val,
                								type: 'error',closeWith: ['hover']
                							});
                						}
                					}
                				});
                				return false;
                			}
                        },
                    afterShow: function() { },
                    onClose: function() {},
                    afterClose: function() {}
                  },
                buttons: [
                    {addClass: 'btn btn-primary', text: 'Guardar', onClick: function($noty) {
                        if ($("#formeditdr").valid()){                
                          $("#formeditdr").submit();
            		      $("#diveditdr").appendTo("#diveditdrplaceholder").hide();
            		      $noty.close();
                        }
        		      }

        		    },
        		    {addClass: 'btn btn-danger', text: 'Cancelar', onClick: function($noty) {
                            $noty.close();
                            $("#diveditdr").appendTo("#diveditdrplaceholder").hide();
        	    	  }
        		    }
        		    ]
        	});  
            return false;
        }
function deletedr(iddr,namedr) {
    var n = noty({
        text: '&iquest;Est&aacute; segur<?php echo $_SESSION["genero"]=="femenino" ? "a" : "o"; ?> que desea eliminar a <i>'+namedr+'</i>?',
        type: 'confirmation', layout: 'center', modal: true, dismissQueue: true,
        //template: '<div class="noty_message"><div class="noty_text notyeditdr" style="width:550px;height:400px;overflow:scroll;"></div><div class="noty_close"></div></div>',
        buttons: [{
            addClass: 'btn btn-primary',
            text: 'Eliminar',
            onClick: function ($noty) {
                var dataString = "delete=1&id="+iddr;
                //alert(dataString);return false;
                $.ajax({
                    type: "POST", url: "administracion/changedr.php", data: dataString,
                    success: function (echoval) {
                        echo = JSON.parse(echoval);
                        if (echo.type != "error") {
                            var n = noty({
                                text: echo.val,
                                type: 'success',
                                closeWith: ['hover']
                            });
                            $("#datosdrpersonal").fadeOut();
                            loaddrs();
                        } else {
                            var n = noty({
                                text: 'Hubo un error con la eliminaci&oacute;n. Error: ' + echo.val,
                                type: 'error',
                                closeWith: ['hover']
                            });
                        }
                    }
                });
                $noty.close();
                return false;
            }
        }, {
            addClass: 'btn btn-danger',
            text: 'Cancelar',
            onClick: function ($noty) {
                $noty.close();
            }
        }]
    });
    return false;
}
        <?php if ($_GET["id"]<>""){ echo 'getdr("getdr'.$_GET["id"].'");'; } ?>
function loaddrs(){
            $('#personal').hide();
            $('#loader').show();
            $.post("administracion/getpersonal.php", {
                    id: '<?php echo "."; ?>'
            }, function(response){
                    setTimeout("finishAjax('personal', '"+escape(response)+"')", 400);
            });
            return false;
    }
$(document).ready(function() {
    
    $('#loader').hide();
    
    loaddrs();
	var validator = $("#formcreardrpersonal").validate({
		rules: {
			nombre: {required: true,notdefault: "Nombre(s)"},
			apellidop: {required: true,notdefault: "Apellido Paterno"},
			username: {required: true,notdefault: "Sin espacios",alphanum: true,minlength: 2,remote: "users.php"},
			password: {required: true,notdefault: "Minimo 5 caracteres",minlength: 5},
			password2: {equalTo: "#password"},
			email: {required: true,notdefault: "ejemplo@host.com",email: true,remote: "emails.php",minlength: 2},
			email2: {equalTo: "#email"}
		},

		messages: {
			nombre: {required: "Ingrese su nombre. ",notdefault: "Ingrese su nombre. "},
			apellidop: {required: "Ingrese su apellido. ",notdefault: "Ingrese su apellido. "},
			username: {
				alphanum: "El nombre de usuario s&oacute;lo puede tener caracteres<br /> alfanum&eacute;ricos, puntos o guiones. ",
				minlength: jQuery.format("Escriba al menos {0} caracteres. "),
				remote: jQuery.format("<i>{0}</i> ya est&aacute; ocupado. Intente otra combinaci&oacute;n o <br /> recupere su nombre de usuario/contrase&ntilde;a. "),
				required: "Elija un nombre de usuario. ",
				notdefault: "Elija un nombre de usuario. "
			},
			password: {
				required: "Proporcione una contrase&ntilde;a. ",
				minlength: jQuery.format("Ingrese al menos {0} caracteres. "),
				notdefault: "Proporcione una contrase&ntilde;a. "
			},
			password2: {equalTo: "Las contrase&ntilde;as deben ser iguales. "},
			email: {
				required: "Ingrese su correo electr&oacute;nico. ",
				notdefault: "Ingrese su correo electr&oacute;nico. ",
				email: "Ingrese un correo electr&oacute;nico v&aacute;lido. ",
				minlength: "Ingrese al menos {0} caracteres. ",
				remote: jQuery.format("<i>{0}</i> ya est&aacute; registrado en nuestra base de datos.<br /> Recupere su nombre de usuario/contrase&ntilde;a. ")
			},
			email2: {equalTo: "Verifique que los correos electr&oacute;nicos concuerden. "}
		},
		errorPlacement: function(error, element) {
			if (element.is(":radio")) error.appendTo(element.parent().next().next());
			else if (element.is(":checkbox")) error.appendTo(element.next());
			else
			error.appendTo(element.parent().next());
		},
		submitHandler: function() {
			submitregistro();
		},
		success: function(label) {
			label.html(" ").addClass("checked");
		}
	});
	$.validator.addMethod("alphanum", function(value, element) {
		return this.optional(element) || /^([a-zA-Z0-9\.\-\_]+)$/i.test(value)
	}, "El nombre de usuario s&oacute;lo puede tener caracteres<br /> alfanum&eacute;ricos, puntos o guiones. ");
	$.validator.addMethod("notdefault", function(value, element) {
		return !(element.value == element.defaultValue);
	}, "Favor de llenar este campo. ");
	function submitregistro() {
        $("input").each(function(){
            if ($(this).css("color")=="rgb(204, 204, 204)")
                $(this).val("");
        });
		var dataString = $("form#formcreardrpersonal").serialize();
		//alert(dataString);return false;
		$.ajax({
			type: "POST",
			url: "validate.php?i=<?php echo $_SESSION["practica_id"]; ?>",
			data: dataString,
			success: function(echoval) {
                echo = JSON.parse(echoval);
				if (echo.type != "error") {
					var n = noty({
						text: '<i>' + echo.val + '</i> ha sido registrado en <b><?php echo utf8_encode($_SESSION["consultorio"]); ?></b>.',
						type: 'success',closeWith: ['hover']
					});
					document.getElementById("formcreardrpersonal").reset();
                    $("#divcreardrpersonal").hide(500);
                    loaddrs();                           
				} else {
					var n = noty({
						text: 'Hubo un error con el registro. Error: '+echo.val,
						type: 'error',closeWith: ['hover']
					});
				}
			}
		});
		return false;
	}
});
    function upload_photo(){
        alert("wah");
        var myUpload = $('#upload_link').upload({
			name: 'image',
			action: 'image_handling.php',
			enctype: 'multipart/form-data',
			params: {upload:'Upload'},
			autoSubmit: true,
			onSubmit: function() {
			},
			onComplete: function(response) {
				if(response!=""){
					$('#uploaded_image').html('<img src="data:image/jpg;base64,'+response+'" id="thumbnail" />');
                    $('#foto').attr("value",response);
				}else{
				}
			}
		});
    }
	</script>
    
    <?php
    $sql = mysqli_query("SELECT * FROM cat_tipo_usuarios WHERE practica_id='$practica_id'");
    if ($sql){
        $cargos = array();
        while ($row = mysql_fetch_assoc($sql)){
            $cargos[$row["cat"]] = utf8_encode($row["tipo_usuario"]);
        }
    }
    function listcargos($sel){
        global $cargos;
        echo '<select name="cargo" class="f_left">';
        foreach($cargos as $k=>$v){
            echo '<option value="'.$k.'"';
            echo $sel==$k?" selected":"";
            echo '>'.$v.'</option>';
        }
        echo '</select>';
    }
    ?>

    <br />
    <div id="divcreardrpersonalplaceholder">
    <div id="divcreardrpersonal" style="display:none;">
        <form id="formcreardrpersonal" method="POST" action="index.php?a=registro">
        <fieldset><legend>Agregar Doctor/Personal</legend>
            <table>
    			<tr>
    				<td style="width:200px;text-align: right;padding-right:3px;" class="label">
    					<label id="lnombre" for="nombre">
    						Nombre:
    					</label>
    				</td>
    				<td class="field">
    					<input type="text" maxlength="32" name="nombre" id="nombre" class="default-value" title="Nombre(s)" value="Nombre(s)" />
    					<input type="text" maxlength="32" name="apellidop" id="apellidop" class="default-value" title="Apellido Paterno" value="Apellido Paterno" />
    					<input type="text" maxlength="32" name="apellidom" id="apellidom" class="default-value" title="Apellido Materno" value="Apellido Materno" />
    				</td>
                    <td></td>
    				<td class="status">
    				</td>
    			</tr>
				<tr>
					<td style="text-align: right;padding-right:3px;" class="label">
						<label id="lcargo" for="cargo">
							Cargo:
						</label>
					</td>
					<td class="field">
                        <?php listcargos("4"); ?>
						<a href="#" class="f_left" data-toggle="popover" title="" data-content="El <i>cargo</i> 
                        define los niveles de acceso que tiene el usuario.<br /><br />
                        <b>Ejemplo:</b><br />
                        El <i>doctor</i> tiene acceso a los expedientes y la agenda, pero no a la caja.<br />
                        El <i>recepcionista</i> tiene acceso a la caja y agenda, as&iacute; como dar de alta expedientes pero no llenarlos.<br />
                        El <i>encargado</i> tiene acceso a todo excepto a la administraci&oacute;n del sistema.<br />
                        El <i>administrador de sistema</i> tiene acceso a todo.<br />"
                        data-title="Cargo<a href='#' class='f_right' data-toggle='button' data-dismiss='clickover'><i class='icon-remove'></i></a>">
                        <div><i class="icon-question-sign"></i></div></a>
					</td>
                    <td></td>
					<td class="status">
					</td>
				</tr>
				<tr>
					<td style="text-align: right;padding-right:3px;" class="label">
						<label id="lubicacion" for="ubicacion">
							Ubicaci&oacute;n:
						</label>
					</td>
					<td class="field">
                        <?php
                        $sql = mysqli_query("SELECT * FROM ospos_sucursales WHERE practica_id='$practica_id'");
                        if ($sql){
                            $sucursales = array();
                            while ($row = mysql_fetch_assoc($sql)){
                                $sucursales[$row["id"]]["nombre"] = $row["nombre"];
                                $sucursales[$row["id"]]["personal_ids"] = utf8_encode($row["personal_ids"]);
                            }
                        }
                        function listsucursales(){
                            global $sucursales;
                            $cnt = (count($sucursales)<5)?count($sucursales):"4";
                            echo '<select class="f_left" name="sucursal_id[]" multiple size="'.$cnt.'">';
                            foreach($sucursales as $k=>$v){
                                echo '<option value="'.$k.'"';
                                //echo in_array($id,explode(",",$v["personal_ids"]))?" selected":"";
                                echo '>'.$v["nombre"].'</option>';
                            }
                            echo '</select>';
                        }
                        
                        listsucursales(); ?>
						<a href="#" data-toggle="popover" title="" data-content="La <i>ubicaci&oacute;n</i> 
                        es el lugar donde el personal trabaja.<br />
                        Presione la tecla <i>Ctrl</i> o <i>Shift</i> para seleccionar m&uacute;ltiples ubicaciones.<br />"
                        data-title="Ubicaci&oacute;n<a href='#' class='f_right' data-toggle='button' data-dismiss='clickover'><i class='icon-remove'></i></a>">
                        <div><i class="icon-question-sign"></i></div></a>
					</td>
                    <td></td>
					<td class="status">
					</td>
				</tr>
    			<tr>
    				<td style="text-align: right;padding-right:3px;" class="label">
    					<label id="lusername" for="username">
    						Nombre de usuario:
    					</label>
    				</td>
    				<td class="field">
    					<input type="text" maxlength="32" name="username" id="username" class="default-value f_left" title="Nombre de usuario:" value="Sin espacios" size="37" />
						<a href="#" class="f_left" data-toggle="popover" title="" data-content="El <i>nombre de usuario</i> 
                        es el nombre con el que accesar&aacute; al sistema.<br />"
                        data-title="Nombre de usuario<a href='#' class='f_right' data-toggle='button' data-dismiss='clickover'><i class='icon-remove'></i></a>">
                        <div><i class="icon-question-sign"></i></div></a>
                    </td>
                    <td></td>
    				<td class="status">
    				</td>
    			</tr>
    			<tr>
    				<td style="text-align: right;padding-right:3px;" class="label">
    					<label id="lpassword" for="password">
    						Contrase&ntilde;a:
    					</label>
    				</td>
    				<td class="field">
    					<input type="password" maxlength="32" name="password" id="password" class="default-value f_left" title="Contrase&ntilde;a:" value="Minimo 5 caracteres" size="37" />
    				    <a href="#" class="f_left" data-toggle="popover" title="" data-content="La <i>contrase&ntilde;a</i> 
                        es la que se usar&aacute; para accesar el sistema.<br />
                        De preferencia debe ser diferente a la contrase&ntilde;a utilizada para otros servicios, como de correo electr&oacute;nico.<br />
                        Se solicita repetir la contrase&ntilde;a para asegurarse que fue escrita correctamente."
                        data-title="Contrase&ntilde;a<a href='#' class='f_right' data-toggle='button' data-dismiss='clickover'><i class='icon-remove'></i></a>">
                        <div><i class="icon-question-sign"></i></div></a>
                    </td>
                    <td></td>
    				<td class="status">
    				</td>
    			</tr>
    			<tr>
    				<td style="text-align: right;padding-right:3px;" class="label">
    					<label id="lpassword2" for="password2">
    						Confirmaci&oacute;n de contrase&ntilde;a:
    					</label>
    				</td>
    				<td class="field">
    					<input type="password" name="password2" id="password2" title="Confirmaci&oacute;n de contrase&ntilde;a:" size="37" />
    				</td>
                    <td></td>
    				<td class="status">
    				</td>
    			</tr>
    			<tr>
    				<td style="text-align: right;padding-right:3px;">
    					Direcci&oacute;n:
    				</td>
    				<td>
    					<input type="text" maxlength="255" name="direccion" id="direccion" class="default-value" title="Direcci&oacute;n" value="Direcci&oacute;n" size="74" />
    				</td>
                    <td></td>
    				<td class="status">
    				</td>
    			</tr>
    			<tr>
    				<td style="text-align: right;padding-right:3px;">
    					Tel&eacute;fono:
    				</td>
    				<td>
    					<input type="text" maxlength="15" name="telefono" id="telefono" class="default-value" title="Tel&eacute;fono" value="Tel&eacute;fono" size="10" />
    				</td>
                    <td></td>
    				<td class="status">
    				</td>
    			</tr>
    			<tr>
    				<td style="text-align: right;padding-right:3px;">
    					Celular:
    				</td>
    				<td>
    					<input type="text" maxlength="15" name="celular" id="celular" class="default-value" title="Celular" value="Celular" size="10" />
    				</td>
                    <td></td>
    				<td class="status">
    				</td>
    			</tr>
    			<tr>
    				<td style="text-align: right;padding-right:3px;">
    					Tel&eacute;fono alt.
    					<br />
    					(trabajo, oficina, etc.):
    				</td>
    				<td>
    					<input type="text" maxlength="15" name="telefonoalt" id="telefonoalt" class="default-value" title="Tel&eacute;fono Alternativo" size="10" value="Tel&eacute;fono Alt." />
    				</td>
                    <td></td>
    				<td class="status">
    				</td>
    			</tr>
    			<tr>
    				<td style="text-align: right;padding-right:3px;" class="label">
    					<label id="lemail" for="email">
    						Correo electr&oacute;nico:
    					</label>
    				</td>
    				<td class="field">
    					<input type="text" maxlength="64" name="email" id="email" class="default-value" title="Correo electr&oacute;nico:" value="ejemplo@host.com" size="74" />
    				</td>
                    <td></td>
    				<td class="status">
    				</td>
    			</tr>
    			<tr>
    				<td style="text-align: right;padding-right:3px;" class="label">
    					<label id="lemail2" for="email2">
    						Confirmar correo electr&oacute;nico:
    					</label>
    				</td>
    				<td class="field">
    					<input type="text" name="email2" id="email2" class="default-value" title="Correo electr&oacute;nico:" value="ejemplo@host.com" size="74" />
    				</td>
                    <td></td>
    				<td class="status">
    				</td>
    			</tr>
    			<tr>
    				<td style="text-align: right;padding-right:3px;">
    					Fecha de nacimiento:
    				</td>
    				<td>
    					<input id="nacimiento" name="nacimiento" type="text" maxlength="10" />
                        <script type="text/javascript">$("#nacimiento").datepicker({yearRange: "c-40:+0", numberOfMonths: 3, stepMonths:3, defaultDate: new Date(1960,0,1),changeYear: true}).datepicker("option", "dateFormat","yy-mm-dd");</script>
    				</td>
                    <td></td>
    				<td class="status">
    				</td>
    			</tr>
    			<tr>
    				<td style="text-align: right;padding-right:3px;">
    					G&eacute;nero:
    				</td>
    				<td>
    					femenino
    					<input type="radio" name="genero" value="femenino" />
    					| masculino
    					<input type="radio" name="genero" value="masculino" />
    				</td>
    				<td class="status">
    				</td>
    			</tr>
    		</table>
        </fieldset>
        <input type="submit" class="btn btn-primary" value="Agregar" id="Agregar" />
        </form>
    </div>

    </div>
    <div id="diveditdrplaceholder">
        <div id="diveditdr" style="display:none;">
            <form id="formeditdr" action="indexp.php" method="post">
                <table style="margin-left:20px;border:1px solid #999999;">
                    <tr>
                        <th class="adminheading" style="background:url(images/contact-sidebar.jpg);border:1px solid #999999;padding:7px;" colspan="3">
                    </th>
                    </tr>
                    <tr><th style="padding:5px;width:125px;" class="adminth">Cargo:</th>
                    <td colspan="2" style="padding:5px;width:200px;"><input type="text" maxlength="32" name="cargo"  /></td>
                    </tr>
                    <tr><th style="padding:5px;" class="adminth">Nombre de usuario:</th>
                    <td colspan="2" style="padding:5px;"></td>
                    </tr>
                    <tr><th style="padding:5px;" class="adminth">Correo electr&oacute;nico:</th>
                    <td colspan="2" style="padding:5px;"><input type="text" name="email"  /></td>
                    </tr>
                    <tr><th style="padding:5px;" class="adminth">Direcci&oacute;n:</th>
                    <td colspan="2" style="padding:5px;"><input type="text" name="direccion"  />
                        <input type="hidden" name="id" /></td>
                    </tr>
                    <tr><th style="padding:5px;" class="adminth">Tel&eacute;fono:</th>
                    <td style="padding:5px;"><input type="text" maxlength="32" name="telefono" /></td>
                    <td rowspan="3" style="width:100px;"><img style="width:100px;" src="images/default-avatar-<?php
                    echo $row["genero"]=="femenino"?"f.png":"m.jpg";
                    ?>" /></td>
                    </tr>
                    <tr><th style="padding:5px;" class="adminth">Celular:</th>
                    <td style="padding:5px;"><input type="text" maxlength="32" name="celular" /></td>
                    </tr>
                    <tr><th style="padding:5px;" class="adminth">Tel&eacute;fono alterno:</th>
                    <td style="padding:5px;"><input type="text" maxlength="32" name="telefonoalt" /></td>
                    </tr>
                </table>
            </form>
        </div>
        <div id="saveeditdr" class="btn btn-primary btn-mini" style="display:none;">Guardar</div>
    </div>

<script type="text/javascript">$("a[data-toggle=popover]").clickover({html:true}).click(function(e){e.preventDefault()});</script>
    <?php
}
else if ($_GET["t"]=="referido"){
?>
<link rel="STYLESHEET" type="text/css" href="componentes/dhtmlxGrid/codebase/dhtmlxgrid.css">
<link rel="stylesheet" type="text/css" href="componentes/dhtmlxGrid/codebase/skins/dhtmlxgrid_dhx_skyblue.css">
<link rel="stylesheet" type="text/css" href="css/table.css">
<?php
 include("referido/referido.php");
}else if ($_GET["t"]=="doctores"){  //@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@   COMISIONES A DOCTORES
?>
	    <link rel="STYLESHEET" type="text/css" href="componentes/dhtmlxGrid/codebase/dhtmlxgrid.css">
        <link rel="stylesheet" type="text/css" href="componentes/dhtmlxGrid/codebase/skins/dhtmlxgrid_dhx_skyblue.css">
        <link rel="stylesheet" type="text/css" href="css/table.css">
        <script  src="componentes/dhtmlxGrid/codebase/dhtmlxcommon.js"></script>
        <script  src="componentes/dhtmlxGrid/codebase/dhtmlxgrid.js"></script>		
        <script  src="componentes/dhtmlxGrid/codebase/dhtmlxgridcell.js"></script>
        <script  src="componentes/dhtmlxGrid/codebase/excells/dhtmlxgrid_excell_link.js"></script>
		<script type="text/javascript">
		$(document).ready(function() {
			$('#loader').show();
		});
	</script>
	<div id="loader" style="padding:20px;background:url('images/preloader.gif') no-repeat 100px;"><strong>Cargando...</strong></div>
    
    <div id="admin_doctores"  style="display:none;">
         <div id="grid_doctores_table" style="display:block;">
          <div id="grid_doctores" style="width:100%; height:300px; background-color:white;"></div>
            <div style="display:block;">
                  <?php //<div id="title_flt_box"><input type="text" style="width: 75%; border:1px solid gray;" onClick="(arguments[0]||window.event).cancelBubble=true;" onKeyUp="filterBy()"></div>
                   //<div id="author_flt_box"><select style="width:100%" onclick="(arguments[0]||window.event).cancelBubble=true;" onChange="filterBy()"></select></div> ?>
               
              <br/></div>
              <input name="datos" type="button"  class="btn btn-primary" value="Nueva comisi&oacute;n para doctores" onclick="addDoctor();"/>
              
         </div>

         <form name="frm_edit_dotores" id="frm_edit_dotores">
            <div id="edit_doctores" style="display:none;">
              <table>
                <tr>
                 <th>Doctor: </th>
                 <th style="text-align: left;">
                    <select name="doctor" id="doctor" <?php echo ($_GET['task'] == 'view' ? 'disabled' : '' )?> >
                  <optgroup label="Seleccione el doctor">
                  <?php
                    $query = "SELECT id, nombre, apellidop, apellidom FROM users where cargo in (1,2,4) and practica_id='$practica_id' and eliminado=0 order by apellidop, apellidom, nombre";
                    $result = mysqli_query( $query );
                    while($row = mysql_fetch_assoc($result)){
                        echo '<option value="'.$row['id'].'" '.((isset($_POST['line']) && $_POST['line'] == $row['id'] ) ? 'selected' : '' ).'>'.($row['apellidop']).' '.($row['apellidom']).', '.($row['nombre']).'</option>';
                    }
                  ?>
                  </optgroup>
                </select>
                 </th>
                 <?php /*<th width="7%">Puesto:</th>
                 <th width="19%"><input name="puesto" type="text" id="puesto" size="30" maxlength="50" /></th>
                 <th width="42%">&nbsp;</th>
                 */ ?>
                 </tr>
              </table>
              <table width="100%" border="0" id="table_comisiones" class="table-striped">
                <tr>
                  <td style="width:100px;">Comisi&oacute;n 1:</td>
                  <td><label for="comision_0"></label>
                  <input class="input-mini" name="id_comision_0" type="hidden" id="id_comision_0"/>
                  <div class="input-append"><input class="input-mini" name="comision_0" type="text" id="comision_0" size="3" maxlength="3" /><br>
                      <input type="radio" name="comision_tipo_0"  id="comision_tipo_porcentaje_0" value="1" ><span class="add-on">Porcentaje</span><br>
                      <input type="radio" name="comision_tipo_0"  id="comision_tipo_peso_0" value="2"><span class="add-on">Pago fijo</span>

                  </div>
                  </td>
                  <td>Tipo de comisi&oacute;n: 
                    <select name="area_servicio_0" id="area_servicio_0" onchange="cargarAreasOServicios(0,this.value,'');">
                      <optgroup label="Seleccione">
                      <option value="1">&Aacute;rea</option>
                      <option value="2">Servicios</option>
                      </optgroup>
                  </select></td>
                  <td>
                    <div id="servicios_0" style="border:1px solid #cccccc; height:250px; width:300px; overflow:auto;">
                        
                     </div>
                  </td>
                  <td>
                    &iquest;Se le paga materiales? <input type="checkbox" name="materiales_0" id="materiales_0" onchange="showSelectMateriales(0)"/>
                    <div id="div_select_materiales_0" style="display:none;">
                        <select name="selec_porcentaje_lista_0" id="selec_porcentaje_lista_0" onchange="cargarDivMateriales(0, this.value, '');">
                          <optgroup label="&iquest;C&oacute;mo se le paga?">
                          <option value="1">Como porcentaje del servicio</option>
                          <option value="2">Por lista de materiales del servicio</option>
                          </optgroup>
                        </select>


                    </div>
                    <div id="div_content_materiales_0" style="border:1px solid #cccccc; height:250px; width:300px; overflow:auto;"></div>
                  </td>
                  <td><a href="#" onclick="agregarNuevaComision();"><img src="modulos/doctores/imgs/add.png" width="32" height="32" alt="A&ntilde;adir nueva comisi&oacute;n"/></a></td>
                </tr>
              </table>
              <br /><br />
              <div><input name="datos" type="button" value="Guardar"  class="btn btn-primary" onclick="guardarComsion();"/> &nbsp;&nbsp;&nbsp;<input name="cancel" type="button" value="Cancelar"  class="btn btn-danger" onclick="cancelar();"/></div>
            </div>
            </form>
        </div> <!--TERMINA EL DIV DE DOCTORES. ADMIN DOCTORES-->
        <script src="modulos/doctores/js_doctores.js"></script>
<?php
}

else if ($_GET["t"]=="sucursales"){  //@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@   SUCURSALES

        include("sucursales.php");








}
?>
</div>
<?php

}





else { //isset session username

    ?>

    <script type="text/javascript">

        var n = noty({

      		text: 'Necesita tener acceso. Favor de ingresar primero.',

      		type: 'error'

      	});

    </script>

<div id="divlogin" style="padding: 100px 50px 50px 50px;">

<form id="login" action="login.php" method="POST" name="login">

<table>

<tr><td>Nombre de usuario:</td><td><input name="username" type="text" /></td></tr>

<tr><td>Contrase&ntilde;a:</td><td><input name="password" type="password" /></td></tr>

<tr><td colspan="2"><input type="image" src="images/Acceso.jpg" width="66" height="26"  /></td></tr>

<tr><td colspan="2"><br /><a href="">Restaurar contrase&ntilde;a</a></td></tr>

</table>

</form>



</div>

<?php

}

?>
</div>