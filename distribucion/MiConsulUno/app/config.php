<?php
require_once(dirname(__FILE__).'/mysql_polyfill.php');

	//require_once(dirname(__FILE__).'/../../codebase/connector/db_sqlite3.php');
	
	// SQLite
	//$dbtype = "SQLite3";
	//$res = new SQLite3(dirname(__FILE__)."/database.sqlite");

	// Mysql
	 $dbtype = "MySQL";

$db_host = getenv("MYSQL_HOST") ?: "localhost";
$db_user = getenv("MYSQL_USER") ?: "miconsul_uno";
$db_psw = getenv("MYSQL_PASSWORD") ?: "";
$db_database = getenv("MYSQL_DB") ?: "miconsul_uno";

$res=mysql_connect($db_host, $db_user, $db_psw);
mysql_select_db($db_database);

?>