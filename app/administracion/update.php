<?php
header('Content-Type: text/html; charset=utf-8');
include ("../db.php");
$sql = mysqli_query("SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];
if (empty($practica_id)) die();

$id = $_POST["id"];

$person_data_keys = array(
    "nombre",
    "direccion",
    "telefono",
    "logo",
    "plan",
    "ticket",
    "rfc"
);

if(isset($_FILES['value'])){
    
    $upload_dir='../img/';
    $filename = ''; // file name
    $nombrereal='';

    $path = realpath($upload_dir);  // Root directory
   // $path = realpath($basepath.$path);  // Requested  path

    if (isset($_FILES['value']))  // file was send from browser
    {
        if ($_FILES['value']['error'] == UPLOAD_ERR_OK)  // no error
        {
            $filename =  $_FILES['value']['name']; // file name
            move_uploaded_file($_FILES['value']['tmp_name'], $path.'\\'.$filename);
        }elseif ($_FILES['value']['error'] == UPLOAD_ERR_INI_SIZE){
            $filename = ''; // file name
            $nombrereal='';
        }
    }
    $id='logo';
    $id2='logo';
    $value=$filename;
//	echo "$path.'/'.$filename<br>";
} else {
$value = mysql_real_escape_string(utf8_decode($_POST["value"]));

$person_data = array(
	'nombre'=>$id=="nombre"?$value:"",
	'direccion'=>$id=="direccion"?$value:"",
    'telefono'=>$id=="telefono"?$value:"",
    'plan'=>$id=="plan"?$value:"",
    'ticket'=>$id=="ticket"?$value:"",
	'rfc'=>$id=="rfc"?$value:""
);

    if (in_array($id,$person_data_keys)){
    switch($id){
        case "nombre": $id2="nombre";break;
        case "rfc": $id2="rfc";break;
        case "telefono": $id2="telefono";break;
        case "direccion": $id2="direccion";break;
        case "plan":
            $id2="plan";
            $value=($_POST["value"]);
            break;
        case "ticket": $id2="ticket";break;
    }
    }
}


mysqli_query("SET AUTOCOMMIT=0");
mysqli_query("START TRANSACTION");

if (in_array($id,$person_data_keys)){
    $ospospeople = mysqli_query("UPDATE practica SET $id2 = '$value' WHERE id='$practica_id'") or die(mysql_error());
}

if ($ospospeople){
    mysqli_query("COMMIT");
} else {        
    mysqli_query("ROLLBACK");
}
    
print(utf8_encode($value));
?>