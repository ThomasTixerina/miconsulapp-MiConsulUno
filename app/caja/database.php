<?php
session_start();
ob_start();
$hasDB = false;

$server = getenv("MYSQL_HOST") ?: 'mysql';
$user = getenv("MYSQL_USER") ?: 'root';
$pass = getenv("MYSQL_PASSWORD");
$db = getenv("MYSQL_DB") ?: 'miconsul';

$mySQL = new mysqli($server,$user,$pass,$db);
if ($mySQL->connect_error)
{
    die('Connect Error (' . $mySQL->connect_errno . ') '. $mySQL->connect_error);
}
?>