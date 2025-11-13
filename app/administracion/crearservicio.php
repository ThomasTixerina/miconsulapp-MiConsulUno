<?php
if(isset($_POST['name'])){
    include("../db.php");
    $sql = mysqli_query("SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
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
    
    $set_autocommit = mysqli_query("SET AUTOCOMMIT=0");
    if ($set_autocommit === false){
        $safe_log_text = mysql_real_escape_string(mysql_error());
        mysqli_query("INSERT INTO logging(log_text, error_type) VALUES('$safe_log_text', 'error')");
    }else{
        mysqli_query("INSERT INTO logging(log_text, error_type) VALUES('Successfully changed autocommit', 'success')");
    }
    
    $start_transaction = mysqli_query("START TRANSACTION");
    if ($set_autocommit === false){
        mysqli_query("COMMIT");
        $safe_log_text = mysql_real_escape_string(mysql_error());
        mysqli_query("INSERT INTO logging(log_text, error_type) VALUES('$safe_log_text', 'error')");
    }else{
        mysqli_query("INSERT INTO logging(log_text, error_type) VALUES('Successfully started transaction', 'success')");
    }

    $crearservicio = mysqli_query("INSERT INTO ospos_items ($fields) VALUES ($values)") or die();
    if ($crearservicio === false){
        mysqli_query("ROLLBACK");
        $safe_log_text = mysql_real_escape_string(mysql_error());
        mysqli_query("INSERT INTO logging(log_text, error_type) VALUES('$safe_log_text', 'error')");
    } else {    
        mysqli_query("COMMIT");
        mysqli_query("INSERT INTO logging(log_text, error_type) VALUES('Inserted new servicio', 'success')"); 
    }
//    echo "INSERT INTO ospos_items ($fields) VALUES ($values)";
    echo utf8_encode($name);
}
?>