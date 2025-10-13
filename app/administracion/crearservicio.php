<?php
if(isset($_POST['name'])){
    include("../db.php");
    $sql = mysql_query("SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
    $row = mysql_fetch_assoc($sql);
    $practica_id = $row["practica_id"];
    if (empty($practica_id)) die();
    
    $name=$_POST['name'];
    $fields = "";
    $values = "";
    foreach($_POST as $k=>$v){
        if (is_array($v)) $v = implode(",",$v);
        $mk=mysql_real_escape_string(utf8_decode($v));
        $fields = $fields.$k.", ";
        $values = $values."'".$mk."', ";
    }
    $fields = $fields."practica_id";
    $values = $values."'".$practica_id."'";
    mysql_query("INSERT INTO logging(log_text, error_type) VALUES('Starting transaction', 'error')"); 
    mysql_query("SET AUTOCOMMIT=0");
    mysql_query("START TRANSACTION");
    $crearservicio = mysql_query("INSERT INTO ospos_items ($fields) VALUES ($values)") or die();
    if ($crearservicio === false){
        $safe_log_text = mysql_real_escape_string(mysql_error());
        mysql_query("INSERT INTO logging(log_text, error_type) VALUES('$safe_log_text', 'error')");
        mysql_query("ROLLBACK");
    } else {    
        mysql_query("INSERT INTO logging(log_text, error_type) VALUES('Inserted new servicio', 'error')"); 
        mysql_query("COMMIT");
    }
//    echo "INSERT INTO ospos_items ($fields) VALUES ($values)";
    echo utf8_encode($name);
}
?>