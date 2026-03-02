<?php
error_reporting(E_ALL);
define('_JEXEC', true);
session_start();
$_SESSION['username'] = 'admin';
$_SESSION['password'] = '62442ade64d9ea95f5bb3b2d044b3a43'; /* MD5 of admin123 wait, no, just anything the DB expects, maybe MD5('admin123') */
$_SESSION['nombre'] = 'Juan';
$_SESSION['apellidop'] = 'Perez';
$_SESSION['cargo'] = '1';
$_SESSION['genero'] = 'masculino';
$_SESSION['consultorio'] = 'Mi Consultorio';

$_GET['a'] = 'loggedin';
ob_start();
include('index.php');
$html = ob_get_clean();
file_put_contents('debug_output.html', $html);
echo "OK";
?>
