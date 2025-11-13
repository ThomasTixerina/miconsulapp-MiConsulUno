<?php
    header("Content-Type: text/html; charset=iso-8859-1");    
include("../db.php");

$sql = mysqli_query("SELECT practica_id,cargo,id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];
$cargo = $row["cargo"];


if (empty($practica_id)) die("Error en la practica id");


// variables 
$listsucursal=htmlspecialchars_decode($_REQUEST['listsucursal']);
$pacientes=$_REQUEST['pacientes'];
$doctores=$_REQUEST['doctores'];
$sucursales=$_REQUEST['sucursales'];
$finicio=$_REQUEST['finicio'];
$ffinal=$_REQUEST['ffinal'];


    $arr = explode("/", $finicio);
    list( $day, $month,$year) = $arr;
    $finicio=$year.'-'.$month.'-'.$day;
    $arr = explode("/", $ffinal);
    list($day2,$month2,  $year2) = $arr;
    $ffinal=$year2.'-'.$month2.'-'.$day2;


            $cargos[1]="Administradores";
            $cargos[2]="Encargados";
            $cargos[3]="Recepcionistas";
            $cargos[4]="Doctores";

$colores['fuchsia']='#FFFFFF';
$colores['aqua']='#000000';
$colores['yellow']='#000000';
$colores['white']='#000000';
$colores['purple']='#FFFFFF';
$colores['teal']='#FFFFFF';
$colores['olive']='#FFFFFF';
$colores['silver']='#000000';
$colores['blue']='#FFFFFF';
$colores['lime']='#000000';
$colores['red']='#FFFFFF';
$colores['gray']='#FFFFFF';
$colores['navy']='white';
$colores['green']='white';
$colores['maroon']='white';
$colores['black']='white';
$colores['#cccc00']='#000000';

            
            $drsarray = array();

                if($pacientes!='todos'){
                   $filtro=" and events_tt.section2_id='$pacientes'"; 
                    
                }
                if($doctores!='todos'){
                   $filtro.=" and events_tt.section_id='$doctores'"; 
                    
                } 
                
                {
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
             
                    $filtro.=" and `users`.`id` in ($id_empleados)";        
                } 

                   $drsarray = array();

  $texto='<table width="100%">
    <tr bgcolor="#D0D0D0">
    <td>Hora</td>
    <td>Paciente</td>
    <td>email</td>
    <td>Telefono</td>
    <td>Celular</td>
    <td>Dentista</td>
    <td>Evento</td>
    </tr>
  ';


                    $sql = mysqli_query("SELECT
    `events_tt`.`color`
    , DATE_FORMAT(`events_tt`.`start_date`, '%d-%m-%Y <br> %H:%i:%s') AS dd
    , CONCAT(`ospos_expedientes`.`apellidop` ,' ',`ospos_expedientes`.`apellidom`,' ', `ospos_expedientes`.`nombre`) AS paciente
    , `ospos_expedientes`.`email`
    , `ospos_expedientes`.`telefono`
    , `ospos_expedientes`.`celular`
    , CONCAT(`users`.`apellidop`,' ', `users`.`apellidom` ,' ', `users`.`nombre`) AS doctor
    , `events_tt`.`event_name`
FROM
    `users`
    INNER JOIN `events_tt` 
        ON (`users`.`id` = `events_tt`.`section_id`)
    INNER JOIN `ospos_expedientes` 
        ON (`ospos_expedientes`.`id` = `events_tt`.`section2_id`)
where  events_tt.practica_id='$practica_id' 
and (start_date>'$finicio' AND start_date<'$ffinal 23:59:59' AND end_date>'$finicio' AND end_date<'$ffinal 23:59:59')  
$filtro ORDER BY start_date");


                         if ($sql){
                             
                            $cantidad=mysql_numrows($sql);
                            if($cantidad==0){
                                $texto.='<tr><td colspan="7">Sin registros</td></tr>';                                    
                            } else{
                                while ($row =  mysql_fetch_row($sql)){
                                   $texto.='
                                   <tr '.($row[0]==''?'':'style="color: '.$colores[$row[0]].'; background: '.$row[0].';"').'>
                                   <td>'.$row[1].'</td>
                                   <td>'.$row[2].'</td>
                                   <td>'.$row[3].'</td>
                                   <td>'.$row[4].'</td>
                                   <td>'.$row[5].'</td>
                                   <td>'.$row[6].'</td>
                                   <td>'.$row[7].'</td>
                                   </tr>
                                   ';
                                }
                            }
                        }

                               $texto.='</table>';

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<head>
    <meta http-equiv="Content-type" content="text/html; charset=utf-8">
    <title></title>
    
    
    
</head>
<body >
<?php
    echo $texto;
?>
</body>