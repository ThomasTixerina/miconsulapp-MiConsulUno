<?php

header('Content-Type: text/html; charset=utf-8');
session_start();
include ("db.php");


    mysqli_query("SET AUTOCOMMIT=0");
    mysqli_query("START TRANSACTION");
    
    
$practica_id=36;
       
        function array_categorias(){
            global $practica_id;
            $sql = mysqli_query("SELECT * FROM cat_materiales WHERE practica_id='$practica_id'") or die(mysql_error());
            $sql2 = mysqli_query("SELECT * FROM cat_materiales WHERE practica_id=1") or die(mysql_error());
            if ($sql){
                $categorias = array();
                while ($row = mysql_fetch_assoc($sql)){
                $row2 = mysql_fetch_assoc($sql2);
                    array_push($categorias,array($row2["id"],"categoria" => htmlentities($row["categoria"]), "newid" => $row["id"]));
                }
            }
            return $categorias;
        }
        
        
        function copy_master_table($table,$practica_id){
            $sql = mysqli_query("SELECT * FROM $table WHERE practica_id='1'");
            while ($row = mysql_fetch_assoc($sql)){
                $row["practica_id"] = $practica_id;
                switch ($table){
                    case "materiales": echo "<br><br><br><br>"; $catego = array_categorias();$row["categoria"] = $catego[$row["categoria"]-1]["newid"];break;
                }
                /*if ($row["id"]){$row["id"] = null;}
                if ($row["item_id"]){$row["item_id"] = null;}
                if ($row["supplier_id"]){$row["supplier_id"] = null;}*/
                unset($row["id"]);
                unset($row["item_id"]);
                unset($row["supplier_id"]);
                unset($row["item_number"]);
                $sql2 = "INSERT INTO $table (".mysql_real_escape_string(implode(',',array_keys($row))).") VALUES (".("'".implode('\',\'',array_values($row))."'").")";
                mysqli_query($sql2) or die(mysql_error());
                echo mysql_insert_id();
            }
        }
        copy_master_table("cat_materiales",$practica_id);
        copy_master_table("cat_tipo_usuarios",$practica_id);
        copy_master_table("especialidades",$practica_id);
        copy_master_table("materiales",$practica_id);
        copy_master_table("ospos_items",$practica_id);
        
        
    
    $person_data = array(
        'practica_id'=>$practica_id,
		'first_name'=>"'".$nombre."'",
		'last_name'=>"'".$apellidop."'",
		'last_name2'=>"'".$apellidom."'",
		'genero'=>"'".$genero."'",
		'phone_number'=>"'".$telefono."'",
		'celular'=>"'".$celular."'",
		'nacimiento'=>"'".$nacimiento."'",
		'address_1'=>"'".$direccion."'"
    );
    
    $ospospeople = mysqli_query("INSERT INTO ospos_people (".implode(',',array_keys($person_data)).") VALUES (".implode(',',array_values($person_data)).")") or die();
	$inserted_id = mysql_insert_id();
    $employee_data=array(
        'practica_id'=>"'".$practica_id."'",
        'person_id'=>$inserted_id,
		'username'=>"'".$username."'",
		'password'=>"'".$password."'"
	);
    $osposemployees = mysqli_query("INSERT INTO ospos_employees (".implode(',',array_keys($employee_data)).") VALUES (".implode(',',array_values($employee_data)).")") or die();
    //$inserted_id = mysql_insert_id();
    $ospospermissions = mysqli_query("INSERT INTO ospos_permissions (module_id,person_id) VALUES ('sales','$inserted_id')") or die();
    $ospospermissions2 = mysqli_query("INSERT INTO ospos_permissions (module_id,person_id) VALUES ('customers','$inserted_id')") or die();
    if ($cargo=="1" || $cargo=="2" || $cargo=="3"){
        $ospospermissions3 = mysqli_query("INSERT INTO ospos_permissions (module_id,person_id) VALUES ('reports','$inserted_id')") or die();
    } else {
        $ospospermissions3 = 1;
    }
    
    $osposusers = mysqli_query("INSERT INTO users (practica_id, cargo, nombre, apellidop, apellidom, email, username, password, direccion, telefono, celular, telefonoalt, nacimiento, genero, eliminado) 
        VALUES ( '$practica_id', '$cargo', '$nombre', '$apellidop', '$apellidom', '$email', '$username', '$password', '$direccion', '$telefono', '$celular', '$telefonoalt', '$nacimiento', '$genero', '')")
         or die();
    if ($osposusers && $ospospeople && $osposemployees && $ospospermissions && $ospospermissions2 && $ospospermissions3){
        //mysqli_query("COMMIT");
    } else {        
        mysqli_query("ROLLBACK");
    }
    echo $username;
?>