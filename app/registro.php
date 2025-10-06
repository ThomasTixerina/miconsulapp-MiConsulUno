<?php defined( '_JEXEC') or die; ?>
<div class="block2">
	<div class="container_12">
    <!--==============================content================================-->
        <section id="content">
            <div class="container_12">
                <div class="wrapper">
                    <article class="grid_12">



	<script type="text/javascript">
		$(document).ready(function() {
			// validate signup form on keyup and submit 

			var validator = $("#registro").validate({
				rules: {
					nombre: {
						required: true,
						notdefault: "Nombre(s)"
					},
					apellidop: {
						required: true,
						notdefault: "Apellido Paterno"
					},
					username: {
						required: true,
						notdefault: "Sin espacios",
						alphanum: true,
						minlength: 2,
						remote: "users.php"
					},
					password: {
						required: true,
						notdefault: "Minimo 5 caracteres",
						minlength: 5
					},
					password2: {
						equalTo: "#password"
					},
					email: {
						required: true,
						notdefault: "ejemplo@host.com",
						email: true,
						remote: "emails.php",
						minlength: 2
					},
					email2: {
						equalTo: "#email"
					},
					nombrecon: {
						required: true,
						notdefault: "Nombre o raz&oacute;n social"
					},
					direccioncon: {
						required: true,
						notdefault: "Direcci&oacute;n"
					},
					telefonocon: {
						required: true,
						notdefault: "Tel&eacute;fono"
					}
				},
				messages: {
					nombre: {
						required: "Ingrese su nombre. ",
						notdefault: "Ingrese su nombre. "
					},
					apellidop: {
						required: "Ingrese su apellido. ",
						notdefault: "Ingrese su apellido. "
					},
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
					password2: {
						equalTo: "Las contrase&ntilde;as deben ser iguales. "
					},
					email: {
						required: "Ingrese su correo electr&oacute;nico. ",
						notdefault: "Ingrese su correo electr&oacute;nico. ",
						email: "Ingrese un correo electr&oacute;nico v&aacute;lido. ",
						minlength: "Ingrese al menos {0} caracteres. ",
						remote: jQuery.format("<i>{0}</i> ya est&aacute; registrado en nuestra base de datos.<br /> Recupere su nombre de usuario/contrase&ntilde;a. ")
					},
					email2: {
						equalTo: "Verifique que los correos electr&oacute;nicos concuerden. "
					},
					nombrecon: {
						required: "Ingrese el nombre o raz&oacute;n social. ",
						notdefault: "Ingrese el nombre o raz&oacute;n social. "
					},
					direccioncon: {
						required: "Ingrese la direcci&oacute;n. ",
						notdefault: "Ingrese la direcci&oacute;n. "
					},
					telefonocon: {
						required: "Ingrese el tel&eacute;fono. ",
						notdefault: "Ingrese el tel&eacute;fono. "
					}
				},
				// the errorPlacement has to take the table layout into account 
				errorPlacement: function(error, element) {
					if (element.is(":radio")) error.appendTo(element.parent().next().next());
					else if (element.is(":checkbox")) error.appendTo(element.next());
					else
					error.appendTo(element.parent().next());
				},
				// specifying a submitHandler prevents the default submit, good for the demo 
				submitHandler: function() {
					submitregistro();
				},
				// set this class to error-labels to indicate valid fields 
				success: function(label) {
					// set   as text for IE 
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
				var dataString = $("form#registro").serialize();
				//alert(dataString);return false;
				$.ajax({
					type: "POST",
					url: "validate.php",
					data: dataString,
					success: function(echoval) {
                        echo = JSON.parse(echoval);
						if (echo.type != "error") {
							var n = noty({
								text: '&iexcl;Bienvenido, <i>' + echo.val + '</i>! Tu registro ha sido completado con &eacute;xito.',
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
										hideRegistroShowLogin(echo.val);
									}
								}
							});
							validator.resetForm();
						} else {
                            

							var n = noty({
								text: 'Hubo un error con su registro. Error: '+echo.val,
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
									speed: 500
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

			function hideRegistroShowLogin(uname) {
				$("#divregistro").hide();
				$("#divlogin").fadeIn(1000);
				$("#divlogin input[name=username]").attr("value", uname);
			}
		});
	</script>
	<div id="divregistro">
		<form id="registro" method="POST" action="index.php?a=registro">
			<fieldset>
				<legend>
					Registro de un nuevo usuario
				</legend>
				<table>
					<tr>
						<td style="width:200px;text-align: right;padding-right:3px;" class="label">
							<label id="lnombre" for="nombre">
								Nombre:
							</label>
						</td>
						<td class="field">
							<input type="text" maxlength="32" name="nombre" id="nombre" class="default-value" title="Nombre(s)" value="Nombre(s)" class="" />
							<input type="text" maxlength="32" name="apellidop" id="apellidop" class="default-value" title="Apellido Paterno" value="Apellido Paterno" />
							<input type="text" maxlength="32" name="apellidom" id="apellidom" class="default-value" title="Apellido Materno" value="Apellido Materno" />
						</td>
						<td class="status">
						</td>
					</tr>
					<?php /*<tr>
						<td style="text-align: right;padding-right:3px;" class="label">
							<label id="lcargo" for="cargo">
								Cargo/especialidad:
							</label>
						</td>
						<td class="field">
							<input type="text" maxlength="32" name="cargo" id="cargo" class="default-value" title="Cargo/especialidad" value="" />
						</td>
						<td class="status">
						</td>
					</tr>
                    */ ?>
					<tr>
						<td style="text-align: right;padding-right:3px;" class="label">
							<label id="lusername" for="username">
								Nombre de usuario:
							</label>
						</td>
						<td class="field">
							<input type="text" maxlength="32" name="username" id="username" class="default-value" title="Nombre de usuario:" value="Sin espacios" size="37" />
                            <a href="#" data-toggle="popover" title="" data-content="El <i>nombre de usuario</i> 
                            es el nombre con el que accesar&aacute; al sistema.<br />"
                            data-title="Nombre de usuario<a href='#' class='f_right' data-toggle='button' data-dismiss='clickover'><i class='icon-remove'></i></a>">
                            <i class="icon-question-sign"></i></a>
						</td>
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
							<input type="password" maxlength="32" name="password" id="password" class="default-value" title="Contrase&ntilde;a:" value="Minimo 5 caracteres" size="37" />
                            <a href="#" data-toggle="popover" title="" data-content="La <i>contrase&ntilde;a</i> 
                            es la que se usar&aacute; para accesar el sistema.<br />
                            De preferencia debe ser diferente a la contrase&ntilde;a utilizada para otros servicios, como de correo electr&oacute;nico.<br />
                            Se solicita repetir la contrase&ntilde;a para asegurarse que fue escrita correctamente."
                            data-title="Contrase&ntilde;a<a href='#' class='f_right' data-toggle='button' data-dismiss='clickover'><i class='icon-remove'></i></a>">
                            <i class="icon-question-sign"></i></a>
                        </td>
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
							<input type="text" maxlength="64" name="email" id="email" class="default-value" title="Correo electr&oacute;nico" value="ejemplo@host.com" size="74" />
                                                        <a href="#" data-placement="top" data-toggle="popover" title="" data-content="Esta direcci&oacute;n ser&aacute; utilizada para enviar sus documentos,
                                                           reportes, control de registros y avisos."
                                                        data-title="Correo electr&oacute;nico<a href='#' class='f_right' data-toggle='button' data-dismiss='clickover'><i class='icon-remove'></i></a>">
                                                        <i class="icon-question-sign"></i></a>
                                                </td>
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
						<td class="status">
						</td>
					</tr>
					<tr>
						<td style="text-align: right;padding-right:3px;">
							Fecha de nacimiento:
						</td>
						<td>
							<input class="calendar" id="nacimiento" class="datepicker" name="nacimiento" type="text" maxlength="10" />
                            <script type="text/javascript">$("#nacimiento").datepicker({yearRange: "c-40:+0", numberOfMonths: 3, stepMonths:3, defaultDate: new Date(1960,0,1),changeYear: true}).datepicker("option", "dateFormat","yy-mm-dd");</script>

						</td>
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
			<br />
			<fieldset>
				<legend>
					Datos del consultorio o cl&iacute;nica
				</legend>
				<table>
					<tr>
						<td style="width:200px;text-align: right;padding-right:3px;" class="label">
							<label id="lnombrecon" for="nombrecon">
								Nombre comercial o raz&oacute;n social:
							</label>
						</td>
						<td class="field">
							<input type="text" maxlength="128" name="nombrecon" id="nombrecon" class="default-value" title="Nombre comercial o raz&oacute;n social" size="74" value="Consultorios ABC, S.A. de C.V." />
                                                        <a href="#" data-placement="top" data-toggle="popover" title="" data-content="Si su consultorio o cl&iacute;nica
                                                           es parte de varias otras (ej. una sucursal o ubicaci&oacute;n diferente), ingrese aqui el <b>nombre o raz&oacute;n social
                                                           que engloba a todas las ubicaciones</b>. Posteriormente se podr&aacute;n asignar ubicaciones individuales dentro del sistema."
                                                        data-title="Nombre primario<a href='#' class='f_right' data-toggle='button' data-dismiss='clickover'><i class='icon-remove'></i></a>">
                                                        <i class="icon-question-sign"></i></a>
						</td>
						<td class="status">
						</td>
					</tr>
					<tr>
						<td style="width:200px;text-align: right;padding-right:3px;" class="label">
							<label id="lubicacioncon" for="ubicacioncon">
								Ubicaci&oacute;n principal:
							</label>
						</td>
						<td class="field">
							<input type="text" maxlength="128" name="ubicacioncon" id="ubicacioncon" class="default-value" title="Ubicaci&oacute;n principal" size="74" value="Calzada del Valle" />
                                                        <a href="#" data-placement="top" data-toggle="popover" title="" data-content="Esta es la ubicaci&oacute;n principal. Esta es s&oacute;lo una si no cuenta con otras cl&iacute;nicas
                                                           o consultorios. Si cuenta con otros, esta es la forma de diferenciarlos uno de otro."
                                                        data-title="Ubicaciones<a href='#' class='f_right' data-toggle='button' data-dismiss='clickover'><i class='icon-remove'></i></a>">
                                                        <i class="icon-question-sign"></i></a>
						</td>
						<td class="status">
						</td>
					</tr>
					<tr>
						<td style="text-align: right;padding-right:3px;" class="label">
							<label id="ldireccioncon" for="direccioncon">
								Direcci&oacute;n principal:
							</label>
						</td>
						<td class="field">
							<input type="text" maxlength="255" name="direccioncon" id="direccioncon" class="default-value" title="Direcci&oacute;n" value="Calzada del Valle #1000" size="74" />
                                                        <a href="#" data-placement="top" data-toggle="popover" title="" data-content="Ingrese la direcci&oacute;n postal principal si tiene una red de
                                                           sucursales o ubicaciones diferentes de cl&iacute;nicas."
                                                        data-title="Direcci&oacute;n<a href='#' class='f_right' data-toggle='button' data-dismiss='clickover'><i class='icon-remove'></i></a>">
                                                        <i class="icon-question-sign"></i></a>
						</td>
						<td class="status">
						</td>
					</tr>
					<tr>
						<td style="text-align: right;padding-right:3px;" class="label">
							<label id="ltelefonocon" for="telefonocon">
								Tel&eacute;fono:
							</label>
						</td>
						<td class="field">
							<input type="text" maxlength="15" name="telefonocon" id="telefonocon" class="default-value" title="Tel&eacute;fono" value="Tel&eacute;fono" size="74" />
						</td>
						<td class="status">
						</td>
					</tr>
					<tr>
						<td style="text-align: right;padding-right:3px;" class="label">
							<label id="ldb" for="db">
								Utilizar base de datos muestra:
							</label>
						</td>
						<td class="field">
							<input type="checkbox" maxlength="15" name="db" id="db" title="Base de datos muestra" value="1" size="74" />
                            <a href="#" data-placement="top" data-toggle="popover" title="" data-content="La <i>base de datos muestra</i> 
                            es una plantilla precargada con algunos <i>servicios</i> y <i>materiales</i> utilizados comunmente.<br />
                            Estos definitivamente var&iacute;an de cl&iacute;nica a cl&iacute;nica, pero sirven como ejemplo que puede adaptarse
                            a sus necesidades.<br /><br />
                            <b>Esta base de datos actualmente se encuentra en fase de prueba.</b><br /><br />
                            Si no desea utilizar la <i>base de datos muestra</i>, usted podr&aacute; cargar sus propios servicios y materiales, con sus respectivos
                            precios y categor&iacute;as asignadas.</i> "
                            data-title="Base de datos muestra<a href='#' class='f_right' data-toggle='button' data-dismiss='clickover'><i class='icon-remove'></i></a>">
                            <i class="icon-question-sign"></i></a>
						</td>
						<td class="status">
						</td>
					</tr>
					<tr>
						<td style="text-align: right;padding-right:3px;" class="label">
							<label id="lprivacidad" for="privacidad">
								He le&iacute;do el <a href="?a=privacidad">Aviso de privacidad</a>
                                                                y acepto los t&eacute;rminos:
							</label>
						</td>
						<td class="field">
							<input type="checkbox" maxlength="15" name="privacidad" id="privacidad" title="He le&iacute;do el Aviso de privacidad" value="1" size="74" />
						</td>
						<td class="status">
						</td>
                                        </tr>
				</table>
			</fieldset>
			<input class="btn btn-large btn-primary" disabled style="width:100%" type="submit" value="Registrar" id="registrar" />
		</form>
	</div>
	<div id="divlogin" style="display: none;">
		<form id="login" action="login.php" method="POST" name="login">
			<table>
				<tr>
					<td>
						Nombre de usuario:
					</td>
					<td>
						<input name="username" type="text" />
					</td>
				</tr>
				<tr>
					<td>
						Contrase&ntilde;a:
					</td>
					<td>
						<input name="password" type="password" />
					</td>
				</tr>
				<tr>
					<td colspan="2">
						<input type="submit" class="btn btn-primary btn-large" value="Acceso" />
					</td>
				</tr>
				<tr>
					<td colspan="2">
						<br />
						<a href="?a=restaurar">Restaurar contrase&ntilde;a</a>
					</td>
				</tr>
			</table>
		</form>
	</div>
    
    
                        </article>
                </div>
            </div>
        </section>
    </div>
</div>

<script type="text/javascript">
    $("#privacidad").click(function(){
        if($("#privacidad").prop("checked")){
            $("#registrar").prop("disabled",false);
        }else{
            $("#registrar").prop("disabled",true);
        }
    });
    $("a[data-toggle=popover]").clickover({html:true}).click(function(e){e.preventDefault()});</script>