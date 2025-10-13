<?php
session_start();

// $db_host = getenv("MYSQL_HOST");
// $db_user = getenv("MYSQL_USER");
// $db_psw = getenv("MYSQL_PASSWORD");
// $db_database = getenv("MYSQL_DB");

// $con=mysql_connect($db_host, $db_user, $db_psw);
// mysql_select_db($db_database);
if ($_SERVER['HTTP_HOST']=="localhost" || $_SERVER['HTTP_HOST']=="192.168.0.100" || $_SERVER['HTTP_HOST']=="emmanuel"){
    $con=mysql_connect("mysql-dev:7001", "miconsul_uno", "Alfonso01");
    mysql_select_db("miconsul_uno");
    mysql_query("INSERT INTO logging(log_text, error_type) VALUES('Hi from setup', 'error')");
}else{
    $con=mysql_connect("mysql-dev:7001", "miconsul_uno", "Alfonso01");
    mysql_select_db("miconsul_uno");
    mysql_query("INSERT INTO logging(log_text, error_type) VALUES('Hi from setup', 'error')");
}


//$echo["type"]="ok";

if (!function_exists('echo_json')){
    function echo_json($type,$msg){
        global $echo;
        $echo["type"]=$type;
        $echo["val"]=strval($msg);
        return json_encode($echo);
    }
}
if (!function_exists('to_currency')){
function to_currency($number){
	$currency_symbol = '$';
	if($number >= 0){
		return $currency_symbol.number_format($number, 2, '.', ',');
        }else{
            return '-'.$currency_symbol.number_format(abs($number), 2, '.', ',');
        }
}
}



if (!function_exists('user_login')){
    function user_login ($username, $password) {
        //take the username and prevent SQL injections
        $username = mysql_real_escape_string($username);
        $password = md5($password);
        //begin the query
        $sql = mysql_query("SELECT * FROM users WHERE username = '".$username."' AND password = '".$password."' LIMIT 1") or die(mysql_error());
        
        //check to see how many rows were returned
        $rows = mysql_num_rows($sql);
        $row = mysql_fetch_assoc($sql);

        $sql = mysql_query("SELECT * FROM practica WHERE id='".$row["practica_id"]."'");
        $rowscon = mysql_num_rows($sql);
        $rowcon = mysql_fetch_assoc($sql);
        if ($rows<=0 || $rowscon<=0){
            return false;
        }else{
            //have them logged in
//            session_start();
            $_SESSION["username"] = $username;
            $_SESSION["password"] = $password;
            $_SESSION["userid"] = $row["id"];
            $_SESSION["nombre"] = $row["nombre"];
            $_SESSION["apellidop"] = $row["apellidop"];
            $_SESSION["practica_id"] = $row["practica_id"];
            $_SESSION["genero"] = $row["genero"];
            $_SESSION["consultorio"] = $rowcon["nombre"];
            return true;
        }
    }
}

//Obtener un campo
if (!function_exists('DBGetField')){
    function DBGetField($table, $field, $condition = 1){
    	$query = "SELECT ".$field." FROM ".$table." WHERE ".$condition ;
    	$row = mysql_fetch_array(mysql_query($query));
    	return $row[$field];
    }
}
//Obtiene todos los datos de un campo, dependiendo de la condicion y lo regresa en un arreglo
if (!function_exists('getAllFieldInArray')) {
    function getAllFieldInArray($table, $field, $condition = 1){
    	$arrayFields = array();
    	$i=0;
    	$query = "SELECT ".$field." from ".$table." WHERE ".$condition;
    	$result = mysql_query($query);
    	while($row = mysql_fetch_assoc($result)){
    		$arrayFields[$i] = $row[$field];
    		$i++;
    	}
    	return $arrayFields;
    }
}
?>