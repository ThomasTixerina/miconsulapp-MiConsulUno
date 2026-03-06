<?php defined('_JEXEC') or die; ?>
<?php
include("assets/php/database.php");
include("assets/php/functions.php");
$show = 'emailForm'; //which form step to show by default
if ($_SESSION['lockout'] == true && (time() > $_SESSION['lastTime'] + 900)) {
	$_SESSION['lockout'] = false;
	$_SESSION['badCount'] = 0;
}
if (isset($_POST['subStep']) && !isset($_GET['t']) && $_SESSION['lockout'] != true) {
	switch ($_POST['subStep']) {
		case 1:
			//we just submitted an email or username for verification
			$result = checkUNEmail($_POST['uname'], $_POST['email']);
			if ($result['status'] == false) {
				$error = true;
				$show = 'userNotFound';
			} else {
				$error = false;
				//$show = 'securityForm';
				$securityUser = $result['userID'];
				$show = 'successPage';
				$passwordMessage = sendPasswordEmail($result['userID']);
				$_SESSION['badCount'] = 0;
			}
			break;
		case 2:
			//we just submitted the security question for verification
			if ($_POST['userID'] != "" && $_POST['answer'] != "") {
				$result = checkSecAnswer($_POST['userID'], $_POST['answer']);
				if ($result == true) {
					//answer was right
					$error = false;
					$show = 'successPage';
					$passwordMessage = sendPasswordEmail($_POST['userID']);
					$_SESSION['badCount'] = 0;
				} else {
					//answer was wrong
					$error = true;
					$show = 'securityForm';
					$securityUser = $_POST['userID'];
					$_SESSION['badCount']++;
				}
			} else {
				$error = true;
				$show = 'securityForm';
			}
			break;
		case 3:
			//we are submitting a new password (only for encrypted)
			if ($_POST['userID'] == '' || $_POST['key'] == '')
				header("location: login.php");
			if (strcmp($_POST['pw0'], $_POST['pw1']) != 0 || trim($_POST['pw0']) == '') {
				$error = true;
				$show = 'recoverForm';
			} else {
				$error = false;
				$show = 'recoverSuccess';
				updateUserPassword($_POST['userID'], $_POST['pw0'], $_POST['key']);
			}
			break;
	}
} elseif (isset($_GET['t']) && $_GET['t'] == 'restaurar' && $_GET['email'] != "") {
	$show = 'invalidKey';
	$result = checkEmailKey($_GET['email'], urldecode(base64_decode($_GET['u'])));
	if ($result == false) {
		$error = true;
		$show = 'invalidKey';
	} elseif ($result['status'] == true) {
		$error = false;
		$show = 'recoverForm';
		$securityUser = $result['userID'];
	}
}
if ($_SESSION['badCount'] >= 3) {
	$show = 'speedLimit';
	$_SESSION['lockout'] = true;
	$_SESSION['lastTime'] = '' ? time() : $_SESSION['lastTime'];
}
?>


<style>
	label {
		font-weight: bold;
	}

	.fieldGroup {
		padding-top: 10px;
		width: 100%;
		clear: both;
	}

	.fieldGroup label {
		float: left;
		text-align: right;
		width: 140px;
		padding: 0 10px 0 0;
		display: block;
	}

	.fieldGroup .field {
		float: left;
		display: block;
	}

	.clear {
		clear: both;
		height: 1px;
		display: block;
	}

	.error {
		color: red;
		font-weight: bold;
	}

	.message {
		border: 1px solid black;
		background-color: #FFFFCC;
		padding: 10px;
	}
</style>
<div class="block2">
	<div class="container_12">
		<!--==============================content================================-->
		<section id="content">
			<div class="container_12">
				<div class="wrapper">
					<article class="grid_8 last-col">

						<?php switch ($show) {
							case 'emailForm': ?>
								<h2 class="ind"><span>Restaurar contrase&ntilde;a</span></h2>
								<p>Puede utilizar esta forma para restaurar su contrase&ntilde;a si la ha olvidado.
									Su contrase&ntilde;a se encuentra en nuestra base de datos segura y encriptada,
									por lo que no es posible recuperar esta misma contrase&ntilde;a. Sin embargo,
									le enviaremos un correo electr&oacute;nico con una liga donde podr&aacute; escoger una nueva
									contrase&ntilde;a de manera segura.</p>
								<p>Ingrese su nombre de usuario o su correo electr&oacute;nico para restaurar su
									contrase&ntilde;a.</p>
								<?php if ($error == true) { ?><span class="error">Debe ingresar un nombre de usuario o correo
										electr&oacute;nico para continuar.</span><?php } ?>
								<form action="<?php echo $_SERVER['PHP_SELF'] . "?" . $_SERVER['QUERY_STRING']; ?>" method="post">
									<div class="fieldGroup"><label for="uname">Nombre de usuario</label>
										<div class="field"><input type="text" name="uname" id="uname" value="" maxlength="20">
										</div>
									</div>
									<div class="fieldGroup"><label>- O -</label></div>
									<div class="fieldGroup"><label for="email">E-mail</label>
										<div class="field"><input type="text" name="email" id="email" value="" maxlength="255">
										</div>
									</div>
									<input type="hidden" name="subStep" value="1" />
									<div class="fieldGroup"><input type="submit" class="btn btn-primary" value="Enviar"
											style="margin-left: 150px;" /></div>
									<div class="clear"></div>
								</form>
								<?php break;
							case 'securityForm': ?>
								<h2 class="ind"><span>Restaurar contrase&ntilde;a</span></h2>
								<p>Please answer the security question below:</p>
								<?php if ($error == true) { ?><span class="error">You must answer the security question
										correctly to receive your lost password.</span><?php } ?>
								<form action="<?php echo $_SERVER['PHP_SELF'] . "?" . $_SERVER['QUERY_STRING']; ?>" method="post">
									<div class="fieldGroup"><label>Question</label>
										<div class="field"><?php echo getSecurityQuestion($securityUser); ?></div>
									</div>
									<div class="fieldGroup"><label for="answer">Answer</label>
										<div class="field"><input type="text" name="answer" id="answer" value=""
												maxlength="255"></div>
									</div>
									<input type="hidden" name="subStep" value="2" />
									<input type="hidden" name="userID" value="<?php echo $securityUser; ?>" />
									<div class="fieldGroup"><input type="submit" class="btn btn-primary" value="Submit"
											style="margin-left: 150px;" /></div>
									<div class="clear"></div>
								</form>

								<?php break;
							case 'userNotFound': ?>
								<h2 class="ind"><span>Restaurar contrase&ntilde;a</span></h2>
								<p>El nombre de usuario o el correo electr&oacute;nico que ingres&oacute; no fueron
									encontrados en nuestra base de datos.<br /><br /><a href="?a=restaurar">Intente de
										nuevo</a>.</p>
								<?php break;
							case 'successPage': ?>
								<h2 class="ind"><span>Restaurar contrase&ntilde;a</span></h2>
								<p>Un correo electr&oacute;nico ha sido enviado con instrucciones para restaurar su
									contrase&ntilde;a.</p>
								<?php break;
							case 'recoverForm': ?>
								<h2 class="ind"><span>Restaurar contrase&ntilde;a</span></h2>
								<p>Bienvenida(o),
									<?php echo getUserName($securityUser == '' ? $_POST['userID'] : $securityUser); ?>.</p>
								<p>En los siguientes campos ingrese su nueva contrase&ntilde;a.</p>
								<?php if ($error == true) { ?><span class="error">Las contrase&ntilde;as deben ser
										iguales.</span><?php } ?>
								<form action="<?php echo $_SERVER['PHP_SELF'] . "?a=restaurar"; ?>" method="post">
									<div class="fieldGroup"><label for="pw0">Nueva contrase&ntilde;a</label>
										<div class="field"><input type="password" class="input" name="pw0" id="pw0" value=""
												maxlength="20"></div>
									</div>
									<div class="fieldGroup"><label for="pw1">Confirmar contrase&ntilde;a</label>
										<div class="field"><input type="password" class="input" name="pw1" id="pw1" value=""
												maxlength="20"></div>
									</div>
									<input type="hidden" name="subStep" value="3" />
									<input type="hidden" name="userID"
										value="<?php echo $securityUser == '' ? $_POST['userID'] : $securityUser; ?>" />
									<input type="hidden" name="key"
										value="<?php echo $_GET['email'] == '' ? $_POST['key'] : $_GET['email']; ?>" />
									<div class="fieldGroup"><input type="submit" class="btn btn-primary" value="Enviar"
											style="margin-left: 150px;" /></div>
									<div class="clear"></div>
								</form>
								<?php break;
							case 'invalidKey': ?>
								<h2 class="ind"><span>Clave inv&aacute;lida</span></h2>
								<p>La clave que ingres&oacute; no es v&aacute;lida.
									Est&aacute; tratando de usar una clave despu&eacute;s de que ya expir&oacute; (3 d&iacute;as
									desde la solicitud),
									no copi&oacute; la clave entera del correo electr&oacute; que le fue enviado o ya
									utiliz&oacute; esta clave y ya ha sido desactivada.

									<?php break;
							case 'recoverSuccess': ?>
								<h2 class="ind"><span>Restaurar contrase&ntilde;a</span></h2>
								<p>Su contrase&ntilde;a ha sido restaurada satisfactoriamente.</p>
								<div id="divlogin">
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


								<?php break;
							case 'speedLimit': ?>
								<h2 class="ind"><span>Advertencia</span></h2>
								<p>Ha contestado incorrectamente la pregunta de seguridad demasiadas veces.
									Ser&aacute; bloqueado por 15 minutos. Posteriormente puede intentarlo de nuevo.</p>
								<?php break;
						}
						ob_flush();
						$mySQL->close();
						?>
					</article>
				</div>
			</div>
		</section>
	</div>
</div>