<?php
    include ('../codebase/connector/scheduler_connector.php');
    //include ('../common/config.php');
    
     $dbtype = "MySQL";
include("../../db.php");
$res = $con;
$sql = mysqli_query("SELECT practica_id,id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];

$id = $row["id"];
$sql = mysqli_query("SELECT * FROM ospos_sucursales WHERE practica_id=$practica_id AND personal_ids LIKE '%$id%'") or die();
$sucursales = array();
while ($row = mysql_fetch_assoc($sql)){
    $sucursales = array_merge($sucursales,explode(",",$row["personal_ids"]));
}
$sucursales = implode(",",$sucursales);

$drsarray = array();
$sql = mysqli_query("SELECT * FROM users WHERE practica_ID='$practica_id' AND id IN ($sucursales) ORDER BY apellidop");
            if ($sql){
                $rows = mysql_num_rows($sql);
                while ($row = mysql_fetch_assoc($sql)){
                    array_push($drsarray,$row["id"]);
                }
            }

$personal_ids = implode(",",$drsarray);


if (empty($practica_id)) {
    mysqli_query("INSERT INTO logging(log_text, error_type) VALUES('No practica ID from eventr_tree_db.php','error')");
    die();
}

function addPracticaID($action){
    global $practica_id;
    $action->set_value("practica_id",$practica_id);
        $pid = $action->get_value("section2_id");
        $sql = mysqli_query("SELECT * FROM ospos_expedientes WHERE practica_ID='$practica_id' AND id=$pid");
        $row = mysql_fetch_assoc($sql);
    $action->set_value("telefono",$row["telefono"]);
    $action->set_value("celular",$row["celular"]);
}


    $list = new OptionsConnector($res, $dbtype);
    //$list->render_table("users","id","id(value),apellidop(label)");
    $list->render_sql("SELECT id as value,practica_id,nombre as label FROM users WHERE practica_id='$practica_id' ORDER BY apellidop","id","value,label");
 

    $scheduler = new schedulerConnector($res, $dbtype);
    $scheduler->enable_log("log.txt",false);
    $scheduler->set_options("section_id", $list);
    $scheduler->event->attach("beforeProcessing","addPracticaID");
    //$scheduler->render_sql("select event_id,start_date,end_date,event_name,details,section_id,section2_id,events_tt.practica_id,color,telefono,celular from events_tt
        //    LEFT OUTER JOIN ospos_expedientes ON events_tt.section2_id = ospos_expedientes.id WHERE events_tt.practica_id='$practica_id' AND section_id IN ($personal_ids)","event_id","start_date,end_date,event_name,details,section_id,section2_id,practica_id,color,telefono,celular");
    $scheduler->render_sql("
    select event_id,start_date,end_date,event_name,details,section_id,section2_id,events_tt.practica_id,color,telefono,celular 
    from events_tt
    WHERE events_tt.practica_id='$practica_id' AND 
    section_id IN ($personal_ids)","event_id",
    "start_date,end_date,event_name,details,section_id,section2_id,practica_id,color,telefono,celular");
?> 