<?php
defined('_JEXEC') or die;

include("db.php");
$sql = mysql_query("SELECT practica_id,cargo,id FROM users WHERE username='".$_SESSION["username"]."' AND password='".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];
$cargo_id = $row["cargo"];
$user_id = $row["id"];



include("miconsulnav.php");
$sql2 = mysql_query("SELECT * FROM cat_tipo_usuarios WHERE practica_id='$practica_id'");// or die();
//echo mysql_error();
if ($sql2){
    $cargos = array();
    while ($row2 = mysql_fetch_assoc($sql2)){
        $cargos[$row2["cat"]] = $row2["tipo_usuario"];
        //array_push($cargos,htmlentities($row["tipo_usuario"]));
    }
}

$sql = mysql_query("SELECT * FROM ospos_sucursales WHERE practica_id='$practica_id'");
if ($sql){
    $sucursales = array();
    while ($row = mysql_fetch_assoc($sql)){
        $sucursales[$row["id"]]["nombre"] = htmlentities($row["nombre"]);
        $sucursales[$row["id"]]["personal_ids"] = htmlentities($row["personal_ids"]);
    }
}
function listsucursales($id){
    global $sucursales;
    $cnt = (count($sucursales)<5)?count($sucursales):"4";
    //echo '<select name="sucursal_id[]" multiple size="'.$cnt.'">';
    foreach($sucursales as $k=>$v){
        //echo '<option value="'.$k.'"';
        echo in_array($id,explode(",",$v["personal_ids"]))?$v["nombre"]."<br/>":"";
        //echo '>'.$v["nombre"].'</option>';
    }
    //echo '</select>';
}





$sql = mysql_query("SELECT * FROM users WHERE id='$user_id' AND practica_id='$practica_id'");
if ($sql && mysql_num_rows($sql)>0){
$row = mysql_fetch_assoc($sql);
?>

<script type="text/javascript">

function finishAjax(id, response){
    $('#loader').hide();
    $('#'+id).html(unescape(response));
    $('#'+id).fadeIn();
}
</script>
<div class="block2">
<div style="<?php echo ($_GET["t"]=="servicios")?"width:100%;":"padding:20px;width:924px;"?>clear:both">

    <script type="text/javascript">
$(document).ready(function() {
    
	var validator = $("#formcreardrpersonal").validate({
		rules: {
			password: {required: true,notdefault: "Minimo 5 caracteres",minlength: 5},
			password2: {equalTo: "#password"},
			email: {required: true,minlength: 2},
			email2: {equalTo: "#email"}
		},

		messages: {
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
			url: "usuarios/update.php",
			data: dataString,
			success: function(echoval) {
                echo = JSON.parse(echoval);
				if (echo.type != "error") {
					var n = noty({
						text: '<i>' + echo.val + '</i> Se actualizo la cuenta</b>.',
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
	</script>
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
                        <?php echo htmlentities($row["apellidop"]).' '.htmlentities($row["apellidom"]).', '.htmlentities($row["nombre"]); ?>    				</td>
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
                        <?php echo $cargos[htmlentities($row["cargo"])]; ?>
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
                        <?php echo listsucursales($user_id); ?>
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
    					<input type="password" maxlength="32" name="password" id="password"  size="37" >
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
    					<input type="password" name="password2" id="password2"  size="37" />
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
    					<input type="text" maxlength="64" name="email" id="email"  value="<?php echo htmlentities($row["email"]);?>" size="74" />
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
    					<input type="text" name="email2" id="email2"  value="<?php echo htmlentities($row["email"]);?>" size="74" />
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
    					<input id="nacimiento" name="nacimiento" type="text" maxlength="10" value="<?php echo $row["nacimiento"];?>" />
                        <script type="text/javascript">$("#nacimiento").datepicker({<?php echo $row["nacimiento"]!=''?'setDate:"'.$row["nacimiento"].'",':'';?>yearRange: "c-40:+0", numberOfMonths: 3, stepMonths:3, defaultDate: new Date(1960,0,1),changeYear: true, "dateFormat":"yy-mm-dd"});</script>
    				</td>
                    <td></td>
    				<td class="status">
    				</td>
    			</tr>
    		</table>
        </fieldset>
        <input type="submit" class="btn btn-primary" value="Actualizar" id="Agregar" />
        </form>
    </div>

    </div>
<script type="text/javascript">$("a[data-toggle=popover]").clickover({html:true}).click(function(e){e.preventDefault()});</script>

</div>

</div>
<?php
}
?>
