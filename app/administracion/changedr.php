<?php
if(isset($_POST)){
    include("../db.php");
    include("../codigos.php");
    $sql = mysqli_query("SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
    $row = mysql_fetch_assoc($sql);
    $practica_id = $row["practica_id"];
    if (empty($practica_id)) die();


    $array=$_POST['permiso'];
    $permisos="";
    if(is_array($array)){
        foreach ($array as $clave => $valor) {
            $permisos.=$valor.";";
        }
    }
    $array=$_POST['subpermiso'];
    if(is_array($array)){
        foreach ($array as $clave => $valor) {
            $permisos.=$valor.";";
        }
    }


    $fields = "";
    $values = "";
    foreach($_POST as $k=>$v){
        if (is_array($v)) $v = implode(",",$v);
        $$k=mysql_real_escape_string(utf8_decode($v));
        //if ($k<>"precio"){
            $fields = $fields.$k.", ";
            $values = $values."'".$$k."', ";
        //}
    }
        $fields = $fields."foto";
        //$values = $values."'".mysql_real_escape_string(file_get_contents($_FILES['foto']['tmp_name']))."', ";
        $values = $values."''";
        if($cargo){$cargosql="cargo='$cargo',";}else{$cargosql="";}


    if ($delete=="1") {
        $sql = mysqli_query("SELECT * FROM users WHERE id='$id' AND practica_id='$practica_id'") or die(echo_json("error","No existe alguien con ese ID."));
        $row = mysql_fetch_assoc($sql);
        $eliminado = date('Y-m-d H:i:s').", ".$_SESSION["username"]." ----  email: ".$row["email"].", username: ".$row["username"];
        if ($row["cargo"]<>"1") {
            $sql = mysqli_query("UPDATE users SET username='', email='',eliminado='$eliminado' WHERE id='$id' AND practica_id='$practica_id'") or die(echo_json("error","Error al eliminar de la base de datos."));
            echo echo_json("ok","El registro de <i>".utf8_encode($row["nombre"]." ".$row["apellidop"])."</i> ha sido eliminado de la base de datos.");
        }else{
            echo echo_json("error","No se puede eliminar a un administrador del sistema.");
        }
    }  else {
        mysqli_query("UPDATE users SET email='$email',direccion='$direccion',telefono='$telefono',foto='$foto',".$cargosql."celular='$celular',telefonoalt='$telefonoalt', permisos='".encrypt($permisos,"alfonso")."' WHERE id='$id' AND practica_id='$practica_id'");// or die();

        
        if ($cargo){
            $ospospermissionsdelete = mysqli_query("DELETE FROM ospos_permissions WHERE person_id='$id'");
            $ospospermissions = mysqli_query("INSERT INTO ospos_permissions (module_id,person_id) VALUES ('sales','$id')")
                or die(echo_json("error","Error al registrar los permisos en la base de datos."));
            $ospospermissions2 = mysqli_query("INSERT INTO ospos_permissions (module_id,person_id) VALUES ('customers','$id')")
                or die(echo_json("error","Error al registrar los permisos en la base de datos."));
            if ($cargo=="1" || $cargo=="2"){
                $ospospermissions3 = mysqli_query("INSERT INTO ospos_permissions (module_id,person_id) VALUES ('reports','$id')")
                    or die(echo_json("error","Error al registrar los permisos en la base de datos."));
            }
        }
        $sql = mysqli_query("SELECT personal_ids,id FROM ospos_sucursales WHERE practica_id='$practica_id'") or die(echo_json("error",""));
        while ($row = mysql_fetch_assoc($sql)){
            $personal_ids = trim(str_replace(",,",",",str_replace($id,"",$row["personal_ids"])),",");
            mysqli_query("UPDATE ospos_sucursales SET personal_ids='$personal_ids' WHERE id='".$row["id"]."' AND practica_id='$practica_id'");// or die();
        }
        if ($sucursal_id){
            $sucursales = explode(",",$sucursal_id);
            foreach($sucursales as $value){
                $sql = mysqli_query("SELECT personal_ids FROM ospos_sucursales WHERE id='$value' AND practica_id='$practica_id'") or die(echo_json("error",""));
                $row = mysql_fetch_assoc($sql);
                $personal_ids_orig = explode(",",$row["personal_ids"]);
                $pids = array_push($personal_ids_orig,(string)$id);
                $personal_ids_orig = array_unique($personal_ids_orig);
                $personal_ids = trim(str_replace(",,",",",implode(",",$personal_ids_orig)),",");
                mysqli_query("UPDATE ospos_sucursales SET personal_ids='$personal_ids' WHERE id='$value' AND practica_id='$practica_id'");// or die();
            }
        }
        echo echo_json("ok",utf8_encode($name)." ");
    }
}
?>