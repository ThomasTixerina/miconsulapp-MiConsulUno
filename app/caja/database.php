<?php
session_start();
ob_start();
$hasDB = false;
if ($_SERVER['HTTP_HOST']=="localhost" || $_SERVER['HTTP_HOST']=="192.168.0.100"){
$server = 'localhost';
$user = 'root';
$pass = 'leunamme';
$db = 'miconsul';
}else{
    $server = 'localhost';
$user = 'miconsul_consul';
$pass = 'leunamme';
$db = 'miconsul_miconsul';
}
$mySQL = new mysqli($server,$user,$pass,$db);
if ($mySQL->connect_error)
{
    die('Connect Error (' . $mySQL->connect_errno . ') '. $mySQL->connect_error);
}
?>