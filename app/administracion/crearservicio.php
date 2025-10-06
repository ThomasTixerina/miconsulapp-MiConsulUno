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
    
    mysql_query("SET AUTOCOMMIT=0");
    mysql_query("START TRANSACTION");
    $crearservicio = mysql_query("INSERT INTO ospos_items ($fields) VALUES ($values)") or die();
    if ($crearservicio){
        mysql_query("COMMIT");
    } else {        
        mysql_query("ROLLBACK");
    }
//    echo "INSERT INTO ospos_items ($fields) VALUES ($values)";
    echo utf8_encode($name);
}
?>