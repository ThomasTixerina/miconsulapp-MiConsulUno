<?php
header('Cache-Control: no-cache, must-revalidate');
header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
header('Content-type: application/json');
include("../db.php");
?>
<?php
$sql = mysqli_query("SELECT practica_id,cargo,id FROM users WHERE username='".$_SESSION["username"]."' AND password='".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];
$cargo_id = $row["cargo"];
$user_id = $row["id"];
$limit=45;
$q=htmlspecialchars_decode($_REQUEST['q']);
$listsucursal=htmlspecialchars_decode($_REQUEST['listsucursal']);

$n=$_REQUEST['n'];
$pacientes=$_REQUEST['pacientes'];
$doctores=$_REQUEST['doctores'];
$sucursales=$_REQUEST['sucursales'];

if (empty($practica_id)) die();


 if($n==1){
    $filtro=($pacientes!='todos'?"and id='$pacientes'":""); 
    $pacientesarray = array();
    $sql = mysqli_query("SELECT * FROM ospos_expedientes WHERE practica_ID='$practica_id' $filtro ORDER BY apellidop");
            if ($sql){
                $rows = mysql_num_rows($sql);
                while ($row = mysql_fetch_assoc($sql)){
                    array_push($pacientesarray,'{key:'.$row["id"].', label:"'.htmlentities($row["apellidop"]).' '.htmlentities($row["apellidom"]).', '.htmlentities($row["nombre"]).'"}');
                }
            }
            echo implode(",",$pacientesarray);
 } else {
 
    if($doctores!='todos'){
       $filtro="' and id='$doctores'"; 
        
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
 
        $filtro=" and id in ($id_empleados)";        
    } 

       $drsarray = array();
        $sql = mysqli_query("SELECT * FROM users WHERE practica_ID='$practica_id'  $filtro ORDER BY apellidop");
        if ($sql){
            $arr = array();
            while ($row = mysql_fetch_assoc($sql)){
                $arr[] = array('key'=> $row["id"],
                   'color' => $row["color"],
                   'label' => htmlentities($row["apellidop"]).' '.htmlentities($row["apellidom"]).' '.htmlentities($row["nombre"]));
            
            }
        } 
    if($doctores!='todos'){
       $filtro="' and id='$doctores'"; 
        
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
 
        $filtro=" and id in ($id_empleados)";        
    } 

       $drsarray = array();
        $sql = mysqli_query("SELECT * FROM users WHERE practica_ID='$practica_id'  $filtro ORDER BY apellidop");
             if ($sql){
                $rows = mysql_num_rows($sql);
                while ($row = mysql_fetch_assoc($sql)){
                    array_push($drsarray,'{key:'.$row["id"].',color:"'.$row["color"].'", label:"'.htmlentities($row["apellidop"]).' '.htmlentities($row["apellidom"]).', '.htmlentities($row["nombre"]).'"}');
                }
            }
            echo implode(",",$drsarray);
 }   
    
?>