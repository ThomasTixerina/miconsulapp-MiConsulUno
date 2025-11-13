<?php

include("../db.php");
$sql = mysqli_query("SELECT practica_id,cargo,id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];

    require_once('codebase/connector/combo_connector.php');
    require_once("common/config.php");
 
    $combo = new ComboConnector($res, $dbtype);
 
    $combo->event->attach("beforeFilter", "by_id");
    $combo->event->attach("beforeFilter", "utf");
    function by_id($filter) {
        if (isset($_GET['id']))
            $filter->add("id", $_GET['id'], '=');
    }
    function utf($str){
        echo var_dump($str);
    }
 
    $combo->dynamic_loading(15);
    echo htmlentities($combo->render_sql("SELECT *, concat_ws(' ',nombre,apellidop,apellidom) as label FROM ospos_expedientes WHERE practica_id='$practica_id'","id","nombre(label)"));
 
?>