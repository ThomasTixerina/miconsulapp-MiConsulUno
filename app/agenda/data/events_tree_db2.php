<?php
try {
    include("../../db.php");
    mysqli_query("INSERT INTO logging(log_text, error_type) VALUES('Entered events_tree_db2.php','info')");
    include ('../codebase/connector/scheduler_connector.php');
        //include ('../common/config.php');
    $dbtype = "MySQL";
} catch(Exception $e) {
    mysqli_query("INSERT INTO logging(log_text, error_type) VALUES('Error when importing libraries from events_tree_db2.php: ','info')");
}





function addPracticaID($action){
    global $practica_id;
    $action->set_value("practica_id",$practica_id);
        $pid = $action->get_value("section2_id");
//        $pid = $action->get_value("section2_id");
        $sql = mysqli_query("SELECT * FROM ospos_expedientes WHERE practica_ID='$practica_id' AND id=$pid");
        $row = mysql_fetch_assoc($sql);
//    $action->set_value("telefono",$row["telefono"]);
    $action->set_value("telefono",$action->get_value("section2_id"));
    $action->set_value("celular",$row["celular"]);
}



$res = $con;
mysqli_query("INSERT INTO logging(log_text, error_type) VALUES('Here from events_tree_db2.php','info')");
$sql = mysqli_query("SELECT practica_id,id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
// $practica_id = $row["practica_id"];
$practica_id = $_SESSION["practica_id"];

if (empty($practica_id)) {
    mysqli_query("INSERT INTO logging(log_text, error_type) VALUES('No practica ID from eventr_tree_db2.php','error')");
    // die();
}else{
    mysqli_query("INSERT INTO logging(log_text, error_type) VALUES('Practica found correctly for event_tree_db2.php','info')");
}



$pacientes=$_REQUEST['pacientes'];
$doctores=$_REQUEST['doctores'];
$sucursales=$_REQUEST['sucursales'];

$finicio=(isset($_REQUEST['finicio'])?$_REQUEST['finicio']:$_REQUEST['start_date']);
$ffinal=(isset($_REQUEST['ffinal'])?$_REQUEST['ffinal']:$_REQUEST['end_date']);
$filtro="";



if(isset($_REQUEST['finicio'])){
    $arr = explode("/", $finicio);
    list( $day, $month,$year) = $arr;
    $finicio=$year.'-'.$month.'-'.$day;
    $arr = explode("/", $ffinal);
    list($day2,$month2,  $year2) = $arr;
    $ffinal=$year2.'-'.$month2.'-'.$day2;
    $filtro="and (start_date>'$finicio' AND start_date<'$ffinal 23:59:59' AND end_date>'$finicio' AND end_date<'$ffinal 23:59:59')";
}

	$list = new OptionsConnector($res, $dbtype);
//	$list->render_table("users","id","id(value),apellidop(label)");
//	$list->render_sql("SELECT id as value,practica_id,nombre as label FROM users WHERE practica_id='$practica_id' ORDER BY apellidop","id","value,label");
 

	$scheduler = new schedulerConnector($res, $dbtype);
	$scheduler->enable_log("log.txt",false);
	$scheduler->set_options("section_id", $list);
	$scheduler->event->attach("beforeProcessing","addPracticaID");

    $filtro.=($pacientes!='todos'?"and section2_id='$pacientes'":""); 

    if($doctores!='todos'){
       $filtro.=" and section_id='$doctores'"; 
        
    } else {
       $sql = mysqli_query("SELECT * FROM ospos_sucursales WHERE practica_id='$practica_id' and id in ($sucursales)");
        if ($sql){
            $personal = '';
            while ($row = mysql_fetch_assoc($sql)){
                $personal.= htmlentities($row["personal_ids"]).',';
            }
        }
        
        // eliminamod todos los doctores duplicados, jajjjaja
        // codigo malo 
        $empleados=explode(',',$personal);
        $empleados = array_unique($empleados);
        
        $id_empleados='';
        foreach($empleados as $k=>$v){
            if($v!=''){
            $id_empleados.=($id_empleados==''?'':',').$v;
            }
        }

        $resultado = mysqli_query("SELECT id, eliminado FROM users WHERE (cargo=2 or  cargo=4) and id IN ($id_empleados)");
        $id_empleados='';
        if ($resultado){
            while ($row = mysql_fetch_assoc($resultado)){
                if( $row['eliminado']==''){
                    $id_empleados.=($id_empleados==''?'':',').$row['id'];
                }
            }
        }



        //$filtro.=" and section_id in ($id_empleados)";        
    } 

    $query="
    select event_id,start_date,end_date,event_name,section_id,section2_id,color
    from events_tt
    WHERE events_tt.practica_id='$practica_id' ";
	
	//echo $query; exit;

	$scheduler->render_sql($query,"event_id", "start_date,end_date,event_name,section_id,section2_id,color");
?>