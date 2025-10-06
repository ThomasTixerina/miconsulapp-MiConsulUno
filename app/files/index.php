<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Password Recovery</title>
<link href="assets/css/styles.css" rel="stylesheet" type="text/css" />
</head>
<body>
<div id="header"></div>
<div id="page">
	<h2>Password Reset Home</h2>
    <p>There are three users set up in the database if you imported the supplied data:</p>
    <table>
    	<thead>
            <tr>
                <th>Username</th><th>Email</th><th>Security Answer</th>
            </tr>
        </thead>
        <tbody>
        	<tr>
            	<td>jDoe</td><td>jDoe@gmail.com</td><td>Smith</td>
            </tr>
            <tr>
            	<td>envato</td><td>webmaster@envato.com</td><td>Sydney</td>
            </tr>
            <tr>
            	<td>sToaster</td><td>toast@yahoo.com</td><td>2001</td>
            </tr>
        </tbody>
    </table>
    <p>User data is the same in both the encrypted and unencrypted databases (unless you change the passwords in the encrypted example).</p>
	<a href="password/login.php" title="Password Recovery">Unencrypted Example</a><br /><br/ >
    <a href="encrypted/login.php" title="Password Recovery (Encrypted)">Encrypted Example</a><br /><br/ >
</div>
</body>
</html>
<?php
	ob_flush();
?>