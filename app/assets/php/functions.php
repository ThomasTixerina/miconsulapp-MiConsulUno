<?php
define('PW_SALT', '(+3%_');

function checkUNEmail($uname, $email)
{
	global $mySQL;
	$error = array('status' => false, 'userID' => 0);
	if (isset($email) && trim($email) != '') {
		//email was entered
		if ($SQL = $mySQL->prepare("SELECT `ID` FROM `users` WHERE `email` = ? LIMIT 1")) {
			$trimmedEmail = trim($email);
			$SQL->bind_param('s', $trimmedEmail);
			$SQL->execute();
			$SQL->store_result();
			$numRows = $SQL->num_rows();
			$userID = 0;
			$SQL->bind_result($userID);
			$SQL->fetch();
			$SQL->close();
			if ($numRows >= 1)
				return array('status' => true, 'userID' => $userID);
		} else {
			return $error;
		}
	} elseif (isset($uname) && trim($uname) != '') {
		//username was entered
		if ($SQL = $mySQL->prepare("SELECT `ID` FROM `users` WHERE username = ? LIMIT 1")) {
			$trimmedUname = trim($uname);
			$SQL->bind_param('s', $trimmedUname);
			$SQL->execute();
			$SQL->store_result();
			$numRows = $SQL->num_rows();
			$userID = 0;
			$SQL->bind_result($userID);
			$SQL->fetch();
			$SQL->close();
			if ($numRows >= 1)
				return array('status' => true, 'userID' => $userID);
		} else {
			return $error;
		}
	} else {
		//nothing was entered;
		return $error;
	}
}
function getSecurityQuestion($userID)
{
	global $mySQL;
	$questions = array();
	$questions[0] = "What is your mother's maiden name?";
	$questions[1] = "What city were you born in?";
	$questions[2] = "What is your favorite color?";
	$questions[3] = "What year did you graduate from High School?";
	$questions[4] = "What was the name of your first boyfriend/girlfriend?";
	$questions[5] = "What is your favorite model of car?";
	if ($SQL = $mySQL->prepare("SELECT `secQ` FROM `users_enc` WHERE `ID` = ? LIMIT 1")) {
		$SQL->bind_param('i', $userID);
		$SQL->execute();
		$SQL->store_result();
		$secQ = 0;
		$SQL->bind_result($secQ);
		$SQL->fetch();
		$SQL->close();
		return $questions[$secQ];
	} else {
		return false;
	}
}

function checkSecAnswer($userID, $answer)
{
	global $mySQL;
	if ($SQL = $mySQL->prepare("SELECT `Username` FROM `users_enc` WHERE `ID` = ? AND LOWER(`secA`) = ? LIMIT 1")) {
		$answer = strtolower($answer);
		$SQL->bind_param('is', $userID, $answer);
		$SQL->execute();
		$SQL->store_result();
		$numRows = $SQL->num_rows();
		$SQL->close();
		if ($numRows >= 1) {
			return true;
		}
	} else {
		return false;
	}
}

function sendPasswordEmail($userID)
{
	global $mySQL;
	if ($SQL = $mySQL->prepare("SELECT `username`,`email`,`password` FROM `users` WHERE `ID` = ? LIMIT 1")) {
		$SQL->bind_param('i', $userID);
		$SQL->execute();
		$SQL->store_result();
		$uname = '';
		$email = '';
		$pword = '';
		$SQL->bind_result($uname, $email, $pword);
		$SQL->fetch();
		$SQL->close();
		$expFormat = mktime(date("H"), date("i"), date("s"), date("m"), date("d") + 1, date("Y"));
		$expDate = date("Y-m-d H:i:s", $expFormat);
		$key = md5($uname . '_' . $email . rand(0, 10000) . $expDate . PW_SALT);
		if ($SQL = $mySQL->prepare("INSERT INTO `recoveryemails_enc` (`UserID`,`Key`,`expDate`) VALUES (?,?,?)")) {
			$SQL->bind_param('iss', $userID, $key, $expDate);
			$SQL->execute();
			$SQL->close();
			$passwordLink = "<a href=\"http://www.miconsuluno.com/?a=restaurar&t=restaurar&email=" . $key . "&u=" . urlencode(base64_encode($userID)) . "\">http://www.miconsul.com/?a=restaurar&t=restaurar&email=" . $key . "&u=" . urlencode(base64_encode($userID)) . "</a>";
			$message = "Estimado <i>$uname</i>,<br>\r\n";
			$message .= "Visite la siguiente liga para restaurar su contraseña:<br>\r\n";
			$message .= "-----------------------<br>\r\n";
			$message .= "$passwordLink<br>\r\n";
			$message .= "-----------------------<br>\r\n";
			$message .= "Asegúrese de copiar la liga completa en su navegador.<br>\r\n";
			$message .= "Esta liga expirará dentro de 24 horas por cuestiones de seguridad.<br>\r\n";
			$message .= "Si usted no solicitó restaurar su contraseña, ignore este mensaje y su contraseña no será modificada, siempre y cuando la liga mencionada anteriormente no sea visitada.<br>\r\n<br>\r\n";
			$message .= "Gracias,<br>\r\n";
			$message .= "-- El equipo de MiConsul";
			$headers = "From: MiConsul <miconsul@miconsul.com> \n";
			$headers .= "To-Sender: \n";
			$headers .= "X-Mailer: PHP\n"; // mailer
			$headers .= "Reply-To: MiConsul <miconsul@miconsul.com> \n"; // Reply address
			$headers .= "Return-Path: MiConsul <miconsul@miconsul.com> \n"; //Return Path for errors
			$headers .= "Content-Type: text/html; charset=iso-8859-1"; //Enc-type
			$subject = "MiConsul: Restaurar contraseña";
			@mail($email, $subject, $message, $headers);
			return str_replace("\r\n", "<br/ >", $message);
		}
	}
}

function checkEmailKey($key, $userID)
{
	global $mySQL;
	$curDate = date("Y-m-d H:i:s");
	if ($SQL = $mySQL->prepare("SELECT `UserID` FROM `recoveryemails_enc` WHERE `Key` = ? AND `UserID` = ? AND `expDate` >= ? AND `invalid` = 0")) {
		$SQL->bind_param('sis', $key, $userID, $curDate);
		$SQL->execute();
		$SQL->store_result();
		$numRows = $SQL->num_rows();
		$SQL->bind_result($userID);
		$SQL->fetch();
		$SQL->close();
		if ($numRows > 0 && $userID != '') {
			return array('status' => true, 'userID' => $userID);
		}
	}
	return false;
}

function updateUserPassword($userID, $password, $key)
{
	global $mySQL;
	if (checkEmailKey($key, $userID) === false)
		return false;
	if ($SQL = $mySQL->prepare("UPDATE `users` SET `password` = ? WHERE `ID` = ?")) {
		$password = md5(trim($password));// . PW_SALT);
		$SQL->bind_param('si', $password, $userID);
		$SQL->execute();
		$SQL->close();
		$SQL = $mySQL->prepare("UPDATE `ospos_employees` SET `password` = ? WHERE `person_id` = ?");
		$SQL->bind_param('si', $password, $userID);
		$SQL->execute();
		$SQL->close();
		$SQL = $mySQL->prepare("UPDATE `recoveryemails_enc` SET `invalid` = 1 WHERE `Key` = ?");
		$SQL->bind_param('s', $key);
		$SQL->execute();
	}
}

function getUserName($userID)
{
	global $mySQL;
	$uname = '';
	if ($SQL = $mySQL->prepare("SELECT `username` FROM `users` WHERE `id` = ?")) {
		$SQL->bind_param('i', $userID);
		$SQL->execute();
		$SQL->store_result();
		$SQL->bind_result($uname);
		$SQL->fetch();
		$SQL->close();
	}
	return $uname;
}
