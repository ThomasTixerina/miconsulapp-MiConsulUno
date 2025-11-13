<div class="block2">
<?php
defined('_JEXEC') or die;

include("db.php");

$practica_id = '16';
$_SESSION["practica_id"]='16';
if (isset($practica_id)){
?>

<script type="text/javascript">




function finishAjax(id, response){
    $('#loader').hide();
    $('#'+id).html(unescape(response));
    $('#'+id).fadeIn();
}
</script>

<div style="<?php echo ($_GET["t"]=="servicios")?"width:100%;":"padding:20px;width:924px;"?>clear:both">

    <script type="text/javascript">
        <?php if ($_GET["id"]<>""){ echo 'getdr("getdr'.$_GET["id"].'");'; } ?>
$(document).ready(function() {
    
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
						text: '<i>' + echo.val + '</i> ha sido registrado en <b>Universidad de Monterrey</b>.',
						type: 'success',closeWith: ['hover']
					});
					document.getElementById("formcreardrpersonal").reset();
                    $("#divcreardrpersonal").hide(500);
                    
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
    $sql = mysqli_query("SELECT * FROM cat_tipo_usuarios WHERE practica_id='$practica_id' AND cat='4'");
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
    <div id="divcreardrpersonal">
        <form id="formcreardrpersonal" method="POST" action="index.php?a=registro">
        <fieldset><legend>Registro de personal para clínicas dentales UDEM</legend>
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
                                $sucursales[$row["id"]]["nombre"] = utf8_encode($row["nombre"]);
                                $sucursales[$row["id"]]["personal_ids"] = utf8_encode($row["personal_ids"]);
                            }
                        }
                        function listsucursales(){
                            global $sucursales;
                            $cnt = (count($sucursales)<5)?count($sucursales):"4";
                            echo '<select class="f_left" name="sucursal_id[]" multiple size="'.$cnt.'">';
                            foreach($sucursales as $k=>$v){
                                echo '<option selected value="'.$k.'"';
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
        <input type="submit" class="btn btn-primary" value="Registrar" id="Agregar" />
        </form>
    </div>

    </div>
<script type="text/javascript">$("a[data-toggle=popover]").clickover({html:true}).click(function(e){e.preventDefault()});</script>

</div>
<?php

} ?>
</div>