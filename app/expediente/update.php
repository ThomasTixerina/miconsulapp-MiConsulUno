<?php
header('Content-Type: text/html; charset=utf-8');
include ("../db.php");
$sql = mysqli_query("SELECT practica_id, id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];
$person_id = $row["id"];
if (empty($practica_id)) die();

$id = $_POST["id"];
$value = (utf8_decode($_POST["value"]));
$expediente_id = $_GET["expediente_id"];

$person_data_keys = array(
	"nombre",
	"apellidop",
	"apellidom",
	"genero",
	"telefono",
	"celular",
	"nacimiento",
	"direccion",
    "email"
);

$person_data = array(
	'first_name'=>$id=="nombre"?$value:"",
	'last_name'=>$id=="apellidop"?$value:"",
	'last_name2'=>$id=="apellidom"?$value:"",
	'genero'=>$id=="genero"?$value:"",
	'phone_number'=>$id=="telefono"?$value:"",
	'celular'=>$id=="celular"?$value:"",
	'nacimiento'=>$id=="nacimiento"?$value:"",
	'address_1'=>$id=="direccion"?$value:"",
	'email'=>$id=="email"?$value:""
);
if (in_array($id,$person_data_keys)){
    switch($id){
        case "nombre": $id2="first_name";break;
        case "apellidop": $id2="last_name";break;
        case "apellidom": $id2="last_name2";break;
        case "telefono": $id2="phone_number";break;
        case "direccion": $id2="address_1";break;
        case "celular": $id2="celular";break;
        case "nacimiento": $id2="nacimiento";break;
        case "email": $id2="email";break;
    }
}


mysqli_query("SET AUTOCOMMIT=0");
mysqli_query("START TRANSACTION");


$sql = mysqli_query("SELECT $id FROM ospos_expedientes WHERE  practica_id='$practica_id' and id='$expediente_id'") or die("No existe expediente");
$row = mysql_fetch_assoc($sql);
$anterior = $row["$id"];


if (in_array($id,$person_data_keys)){
    $ospospeople = mysqli_query("UPDATE ospos_people SET $id2 = '$value' WHERE practica_id='$practica_id' and person_id='$expediente_id'") or die(mysql_error());
}



$osposexpedientes = mysqli_query("
INSERT INTO trazabilidad
            (practica_id, `person_id`, `expediente_id`, `cambio`, `fecha`)
VALUES ( '$practica_id', '$person_id', '$expediente_id', '".htmlDiff($anterior,$value)."', NOW());") or die(mysql_error());

$osposexpedientes = mysqli_query("UPDATE ospos_expedientes SET $id = '$value' WHERE practica_id='$practica_id' and id='$expediente_id'") or die(mysql_error());

$goaheadpeople="no";

if(in_array($id,$person_data_keys) && $ospospeople){
    $goaheadpeople = "yes";
}

if ($osposexpedientes && ($goaheadpeople = "yes" || !in_array($id,$person_data_keys))){
//echo "commit";
    mysqli_query("COMMIT");
} else {      
//echo "rollback";
  
    mysqli_query("ROLLBACK");
}
    
print str_replace("\n", "<br>\n",htmlentities($value));


function diff($old, $new){
    $matrix = array();
    $maxlen = 0;
    foreach($old as $oindex => $ovalue){
        $nkeys = array_keys($new, $ovalue);
        foreach($nkeys as $nindex){
            $matrix[$oindex][$nindex] = isset($matrix[$oindex - 1][$nindex - 1]) ?
                $matrix[$oindex - 1][$nindex - 1] + 1 : 1;
            if($matrix[$oindex][$nindex] > $maxlen){
                $maxlen = $matrix[$oindex][$nindex];
                $omax = $oindex + 1 - $maxlen;
                $nmax = $nindex + 1 - $maxlen;
            }
        }
    }
    if($maxlen == 0) return array(array('d'=>$old, 'i'=>$new));
    return array_merge(
        diff(array_slice($old, 0, $omax), array_slice($new, 0, $nmax)),
        array_slice($new, $nmax, $maxlen),
        diff(array_slice($old, $omax + $maxlen), array_slice($new, $nmax + $maxlen)));
}

function htmlDiff($old, $new){
    $ret = '';
    $diff = diff(preg_split("/[\s]+/", $old), preg_split("/[\s]+/", $new));
    foreach($diff as $k){
        if(is_array($k))
            $ret .= (!empty($k['d'])?"<div class=\"del\">".implode(' ',$k['d'])."</div> ":'').
                (!empty($k['i'])?"<div class=\"insert\">".implode(' ',$k['i'])."</div> ":'');
        else $ret .= $k . ' ';
    }
    return $ret;
}
?>