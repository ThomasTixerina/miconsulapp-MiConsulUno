<?php

$dbtype = "MySQL";
$db_host = getenv("MYSQL_HOST");
$db_user = getenv("MYSQL_USER");
$db_psw = getenv("MYSQL_PASSWORD");
$db_database = getenv("MYSQL_DB");
         
mysqli_connect($db_host, $db_user, $db_psw, $db_database);

?>