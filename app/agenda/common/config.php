<?php

	//require_once(dirname(__FILE__).'/../../codebase/connector/db_sqlite3.php');
	
	// SQLite
	//$dbtype = "SQLite3";
	//$res = new SQLite3(dirname(__FILE__)."/database.sqlite");

	// Mysql
	 $dbtype = "MySQL";
         
if ($_SERVER['HTTP_HOST']=="localhost" || $_SERVER['HTTP_HOST']=="192.168.0.100" || $_SERVER['HTTP_HOST']=="emmanuel"){
	 $res=mysql_connect("localhost", "root", "sniperroms");
	 mysql_select_db("miconsul");
}else{
	 $res=mysql_connect("localhost", "root", "sniperroms");
	 mysql_select_db("miconsul");
    
}

?>