<?php

include("../db.php");
include("../codigos.php");

$sql = mysqli_query("SELECT practica_id,cargo,id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];
$cargo = $row["cargo"];
$id = $row["id"];


if (empty($practica_id)) die();


$detalle=$_REQUEST['detalle'];
//header('Content-type: application/json; charset=utf-8');

switch($detalle){
    case 'elpaciente':
    case 'elpacientes':
    {

        $search=htmlspecialchars_decode($_REQUEST['q']);


        $resultado= mysqli_query("SELECT * from `ospos_expedientes`
         WHERE `practica_id` ='$practica_id' and id='$search'  ");

       $row= mysql_fetch_array($resultado);
        echo $row['nombre'].' '. $row['apellidop'].' '.$row['apellidom'];
        break;
    }
    case 'pacientes':{

        $search=htmlspecialchars_decode(isset($_POST['q'])?$_POST['q']:$_GET['q']);

        $likes=multilike("concat_ws(nombre,' ',apellidop,' ',apellidom)",$search);

        $resultado= mysqli_query("SELECT * FROM    `ospos_people`
      INNER JOIN `ospos_expedientes`
        ON (`ospos_people`.`person_id` = `ospos_expedientes`.`id`)
        WHERE $likes  and `ospos_expedientes`.`practica_id` ='$practica_id'
        ORDER BY `ospos_expedientes`.`apellidop` ASC");

        while($row= mysql_fetch_array($resultado)){
            $suggestions[]=  $row['id'].'|'.$row['nombre'].' '. $row['apellidop'].' '.$row['apellidom'];
        }

        if(count($suggestions > $limit))
        {
            $suggestions = array_slice($suggestions, 0,$limit);
        }

        echo implode("\n",$suggestions);
        break;
    }
    case 'doctores':{

        $search=htmlspecialchars_decode($_POST['q']);

        $likes=multilike("concat_ws(nombre,' ',apellidop,' ',apellidom)",$search);

        $resultado= mysqli_query("SELECT * FROM `users`
        WHERE $likes  and `practica_id` ='$practica_id' ORDER BY `apellidop` ASC");

        while($row= mysql_fetch_array($resultado)){
            $suggestions[]=  $row['id'].'|'.$row['nombre'].' '. $row['apellidop'].' '.$row['apellidom'];
        }

        if(count($suggestions > $limit))
        {
            $suggestions = array_slice($suggestions, 0,$limit);
        }

        echo implode("\n",$suggestions);
        break;
    }
    case 'referidos':{
        $search=htmlspecialchars_decode($_REQUEST['q']);
        $likes=multilike("nombre",$search);
        $resultado= mysqli_query("SELECT `id`, `practica_id`, `nombre`, `ubicacion`, `activo` from referidos
        WHERE $likes  and `practica_id` ='$practica_id' and activo=1 ORDER BY `nombre` ASC");
        $suggestions[]=  '0|Todos';
        while($row= mysql_fetch_array($resultado)){
            $suggestions[]=  $row['id'].'|'.$row['nombre'].'('.$row['ubicacion'].')';
        }
        $likes=multilike("concat(`users`.`nombre`,' ', `users`.`apellidop`, ' ' , `users`.`apellidom`)",$search);
        $resultado= mysqli_query("SELECT `referidos`.`id` , concat(`users`.`nombre`,' ', `users`.`apellidop`, ' ' , `users`.`apellidom`) as doctornombre
              FROM     `referidos`
              inner JOIN `users`
              ON (`referidos`.`practica_id` = `users`.`practica_id`)
              AND (`users`.`id` = `referidos`.`doctor`)
             WHERE $likes  and referidos.`practica_id` ='$practica_id'  and referidos.activo=1");

        while($row= mysql_fetch_array($resultado)){
            $suggestions[]=  $row['id'].'|'.$row['doctornombre'];
        }


        if(count($suggestions > $limit))
        {
            $suggestions = array_slice($suggestions, 0,$limit);
        }

        echo implode("\n",$suggestions);
        break;
    }
    case 'losdoctores':{

        $sucursales=htmlspecialchars_decode($_REQUEST['sucursales']);
        $doctores=htmlspecialchars_decode($_REQUEST['doctores']);
        $search=htmlspecialchars_decode($_POST['q']);
        $search=htmlspecialchars_decode($_POST['q']);

        $likes=multilike("concat_ws(nombre,' ',apellidop,' ',apellidom)",$search);

$drsarray = array();

if($doctores!='todos'){
    $filtro=" and id='$doctores'";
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

    $resultado = mysqli_query("SELECT id, eliminado FROM users WHERE ( cargo=2 or cargo=4) and id IN ($id_empleados)");
    $id_empleados='';
    if ($resultado){
        while ($row = mysql_fetch_assoc($resultado)){
            if( $row['eliminado']==''){
                $id_empleados.=($id_empleados==''?'':',').$row['id'];
            }
        }
    }

    $filtro=" and id in ($id_empleados)";
}

        $suggestions = array();
//                   echo "//SELECT * FROM users WHERE practica_id='$practica_id'  and eliminado=''  $filtro ORDER BY apellidop";
$sql = mysqli_query("SELECT * FROM users WHERE practica_id='$practica_id'  and eliminado='' and $likes $filtro ORDER BY apellidop");
if ($sql){
    $rows = mysql_num_rows($sql);
    while ($row = mysql_fetch_assoc($sql)){
        $suggestions[]=  $row['id'].'|'.$row['nombre'].' '. $row['apellidop'].' '.$row['apellidom'];
    }
}

    echo implode("\n",$suggestions);
    break;
    }
    case 'eldoctor':{

        $search=htmlspecialchars_decode($_REQUEST['q']);
        $resultado= mysqli_query("SELECT * FROM `users`  WHERE `practica_id` ='$practica_id' and id='$search' ");

        $row= mysql_fetch_array($resultado);
        echo $row['nombre'].' '. $row['apellidop'].' '.$row['apellidom'];
        break;
    }
}