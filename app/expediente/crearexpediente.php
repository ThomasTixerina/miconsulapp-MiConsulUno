<?php
header('Content-Type: text/html; charset=utf-8');
include ("../db.php");
    $sql = mysqli_query("SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'")
        or die(echo_json("error","Usuario/contrase&ntilde; inv&aacute;lidos. Favor de desconectarse e ingresar de nuevo."));
    $row = mysql_fetch_assoc($sql);
    $practica_id = $row["practica_id"];
    if (empty($practica_id)) die(echo_json("error","No existe pr&aacute;ctica asociada a este usuario."));


// verificamos la informacion recibida
$nombre= htmlentities($_POST['nombre']);
$apellidop=htmlentities($_POST['apellidop']);
$apellidom=htmlentities($_POST['apellidom']);
$email=htmlentities($_POST['email']);

if( $nombre=='' || $apellidop==''  || $apellidom==''  || $email=='' ||
    $nombre=='Nombre(s)' || $apellidop=='Apellido Paterno'  || $apellidom=='Apellido Materno'  || $email=='Email' ){
//    echo "Error campos no llenados correctamente";
   die(echo_json("error","No se lleno correctamente el nombre y el correo electronico."));
}

$sql = mysqli_query("SELECT * FROM ospos_expedientes WHERE practica_id='$practica_id' 
                    and (nombre='$nombre' and apellidop='$apellidop' and apellidom='$apellidom' and email='$email') ");
$numero = mysql_num_rows($sql);

if ($numero>0){
    die(echo_json("error","Ya existe ese nombre completo con el mismo correo."));
}else {
    $sql = mysqli_query("SELECT * FROM ospos_expedientes WHERE practica_id='$practica_id' and email='$email'");
    $numero = mysql_num_rows($sql);
     if ($numero>0){
         die(echo_json("error","Ya existe ese correo electronico registrado."));
    }   
}



    $fields = "";
    $values = "";
    foreach($_POST as $k=>$v){
        if($k!='colonia' && $k!='id_colonia' && $k!='cp' && $k!='verificado' && $k!='verificacion1' && $k!='esfamiliar') {
        $$k=mysql_real_escape_string(utf8_decode($v));
        $fields = $fields.$k.", ";
        $values = $values."'".$$k."', ";
        }
    }
    $fields = $fields."practica_id";
    $values = $values."'".$practica_id."'";
    $fields = $fields.",fecha";
    $values = $values.",'".date("Y-m-d H:i:s")."'";

    $id_colonia=$_POST['id_colonia'];
    
    $city= '';
    $state= '';    
    $colonia= '';  
    $zip= '';  
    
// colonias
    $sql = mysqli_query("SELECT `id`, `cp`, `colonia`, `municipio`, `estado`,pais FROM colonias where id='$id_colonia'")
        or die(echo_json("error","Falta de colonia"));
    if(mysql_num_rows($sql)>0){    
    $row = mysql_fetch_assoc($sql);
    $city= $row['municipio'];
    $state= $row['estado'];    
    $country= $row['pais'];    
    $colonia= $row['colonia'];    
    $cp= $row['cp'];    
    }
    /// una ves corregido el nombre deacuedo a las id_colonia
    $fields = $fields.",colonia";
    $values = $values.",'".$colonia."'";
    $fields = $fields.",id_colonia";
    $values = $values.",'".$id_colonia."'";
    $fields = $fields.",municipio";
    $values = $values.",'".$city."'";
    $fields = $fields.",estado";
    $values = $values.",'".$state."'";
    $fields = $fields.",country";
    $values = $values.",'".$country."'";
    $fields = $fields.",cp";
    $values = $values.",'".$cp."'";
    
    
    $person_data = array(
        'practica_id'=>$practica_id,
		'first_name'=>"'".$nombre."'",
		'last_name'=>"'".$apellidop."'",
		'last_name2'=>"'".$apellidom."'",
		'genero'=>"'".$genero."'",
		'phone_number'=>"'".$telefono."'",
		'celular'=>"'".$celular."'",
		'nacimiento'=>"'".$nacimiento."'",
        'address_1'=>"'".$direccion."'",     
        'address_2'=>"'".$colonia."'",     
        'city'=>"'".$city."'",     
        'state'=>"'".$state."'",     
		'zip'=>"'".$zip."'"     
    );
    
    
    mysqli_query("SET AUTOCOMMIT=0");
    mysqli_query("START TRANSACTION");

    $ospospeople = mysqli_query("INSERT INTO ospos_people (".implode(',',array_keys($person_data)).") VALUES (".implode(',',array_values($person_data)).")")
        or die(echo_json("error","1 No fue posible registrar el expediente de <i>$nombre $apellidop</i> en la base de datos."));
	$customer_data=array(
        'practica_id'=>"'".$practica_id."'",
        'person_id'=>mysql_insert_id(),
		'account_number'=>"NULL",
		'taxable'=>"'1'"
	);
    $osposcustomers = mysqli_query("INSERT INTO ospos_customers (".implode(',',array_keys($customer_data)).") VALUES (".implode(',',array_values($customer_data)).")")
        or die(echo_json("error","2No fue posible registrar el expediente de <i>$nombre $apellidop</i> en la base de datos."));
    $fields .=",id";
    $values .=",".$customer_data['person_id'];
    $osposexpedientes = mysqli_query("INSERT INTO ospos_expedientes ($fields) VALUES ($values)")
        or die(echo_json("error","No fue posible registrar el expediente de <i>$nombre $apellidop</i> en la base de datos<br>,".mysql_error()   ." Favor de ingresar examinaci�n dental."));
    
    if ($ospospeople && $osposcustomers && $osposexpedientes){
        mysqli_query("COMMIT");
    } else {        
        mysqli_query("ROLLBACK");
    }
    echo (json_encode(array_merge(json_decode(echo_json("ok",$nombre." ".$apellidop.(isset($apellidom)?" ".$apellidom:"")),true),array("id"=>$customer_data["person_id"]))));
?>