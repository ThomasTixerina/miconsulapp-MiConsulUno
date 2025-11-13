<?php
header('Content-Type: text/html; charset=iso-8859-1');
	include("../../db.php");
    //$_SESSION["practica_id"] = 1;
	$accion = isset($_POST['accion']) ? $_POST['accion'] : $_GET['accion'];
	
	switch ($accion){
		case 'cargarAreasOServicios': echo cargarAreasOServicios($_POST['area'], $_POST['doctor'], $_POST['i']); break; 
		case 'cargarMateriales': echo cargarMateriales($_POST['tipo'], $_POST['id_comision'], $_POST['doctor'], $_POST['condition']); break; 
		case 'cargarGrid': echo cargarGrid(); break;
		case 'getDatosComision': echo getDatosComision($_POST['id']); break;
		case 'getIdsComisionesDelDoctor': echo getIdsComisionesDelDoctor($_POST['id']); break;
		case 'addNewRow': echo addNewRow($_POST['arreglo']); break; 
		case 'updateRow': echo updateRow($_POST['arreglo']); break; 
		case 'deleteRow': echo deleteRow($_POST['id']); break; 
	}
	function cargarAreasOServicios($area, $doctor, $i){
		switch ($area){
			//�rea
			case 1: 
				$especialidades = array();
				if($doctor != ''){//Edit
					$especialidades = explode(",", DBGetField($table = "ospos_doctores", $field = "array_area_serv", $condition = " id=".mysql_real_escape_string($doctor)));
				}
				//$query = "SELECT * FROM especialidades WHERE practica_id=".$_SESSION["practica_id"]." order by especialidad ASC";
				$query = "SELECT * FROM especialidades WHERE practica_id=".$_SESSION["practica_id"]."  order by especialidad ASC";
				$result = mysqli_query( $query );
				$cadena = "<ul><li><b>&Aacute;reas</b></li>";
				while($row = mysql_fetch_assoc($result)){
					$cadena .= '<li style="margin-left:20px;"><input type="checkbox" name="'.$i.'_servicio[]" id="'.$i.'_servicio[]" '.(in_array($row['id'], $especialidades) ? "checked" : '').' onchange="actualizarListaMateriales('.$i.', \''.$doctor.'\');" value="'.$row['id'].'"/>'.($row['especialidad']).'</li>';
				}
				$cadena .= "</ul>";
				//file_put_contents("debug.txt", $cadena);
				return $cadena;
			break;
			//Servicios
			case 2: 
				$servicios = array();
				if($doctor != ''){//Edit
					$servicios = explode(",", DBGetField($table = "ospos_doctores", $field = "array_area_serv", $condition = " id=".mysql_real_escape_string($doctor)));
				}
				$especialidades = getAllFieldInArray($table="especialidades", "id", $condition = "practica_id =".$_SESSION["practica_id"]." order by especialidad ASC");
				$cadena = "";
                $especialidad = "";
				foreach($especialidades as $especialidad){
					$query = "SELECT * FROM ospos_items WHERE deleted=0 and practica_id = ".$_SESSION["practica_id"]." and especialidad = ".$especialidad." order by name ASC";
					$result = mysqli_query( $query );
                    //echo $value;
					$j=0;
					while($row = mysql_fetch_assoc($result)){
						if($j==0)
							$cadena .= "<ul><li><b>".(DBGetField($table = "especialidades", $field = "especialidad", $condition = " id=".mysql_real_escape_string($especialidad)))."</b></li>";
						$cadena .= '<li style="margin-left:20px;"><input type="checkbox" name="'.$i.'_servicio[]" id="'.$i.'_servicio[]" '.(in_array($row['item_id'], $servicios) ? "checked" : '').' onchange="actualizarListaMateriales('.$i.', \''.$doctor.'\');" value="'.$row['item_id'].'"/>'.($row['name']).'</li>';
						$j++;
					}
					$cadena .= "</ul>";
				    }
				//file_put_contents("debug.txt", $cadena);
				return $cadena;
			break;
            // referido
			case 3:
				$servicios = array();
				if($doctor != ''){//Edit
					$servicios = explode(",", DBGetField($table = "ospos_doctores", $field = "array_area_serv", $condition = " area_servicio=3  and  id=".mysql_real_escape_string($doctor)));
				}
				$especialidades = getAllFieldInArray($table="especialidades", "id", $condition = "practica_id =".$_SESSION["practica_id"]." order by especialidad ASC");
				$cadena = "";
                $especialidad = "";
				foreach($especialidades as $especialidad){
					$query = "SELECT * FROM ospos_items WHERE deleted=0 and practica_id = ".$_SESSION["practica_id"]." and especialidad = ".$especialidad." order by name ASC";
					$result = mysqli_query( $query );
                    //echo $value;
					$j=0;
					while($row = mysql_fetch_assoc($result)){
						if($j==0)
							$cadena .= "<ul><li><b>".(DBGetField($table = "especialidades", $field = "especialidad", $condition = " id=".mysql_real_escape_string($especialidad)))."</b></li>";
						$cadena .= '<li style="margin-left:20px;"><input type="checkbox" name="'.$i.'_servicio[]" id="'.$i.'_servicio[]" '.(in_array($row['item_id'], $servicios) ? "checked" : '').' onchange="actualizarListaMateriales('.$i.', \''.$doctor.'\');" value="'.$row['item_id'].'"/>'.($row['name']).'</li>';
						$j++;
					}
					$cadena .= "</ul>";
				    }
				//file_put_contents("debug.txt", $cadena);
				return $cadena;
			break;
		}
	}
	
	function cargarMateriales($tipo, $id_comision, $doctor, $condt){
		$cadena = '';
		$porcentaje="";
		if($tipo == 1){//Porcentaje
			$porcentaje = "";
			if($doctor != ''){//Edit
				$porcentaje = DBGetField($table = "ospos_doctores", $field = "porcentaje", $condition = " id=".mysql_real_escape_string($doctor));
			}
			$cadena = '<div class="input-append"><input class="input-mini" name="porcentaje_'.$id_comision.'" id="porcentaje_'.$id_comision.'" type="text" maxlength="3" value="'.$porcentaje.'" /><span class="add-on">%</span>';
		}
		else if ($tipo == 2){//Lista
            /*
			$array_ids_materiales = getArregloMateriales($condt);
			$materiales = array();
			$porcentaje = "";
			if($doctor != ''){//Edit
				$materiales = explode(",", DBGetField($table = "doctores", $field = "lista", $condition = " id=".mysql_real_escape_string($doctor)));
				$porcentaje = DBGetField($table = "doctores", $field = "porcentaje", $condition = " id=".mysql_real_escape_string($doctor));
			}
			$categorias = getAllFieldInArray($table="cat_materiales", "id", $condition = "practica_id = ".$_SESSION["practica_id"]." order by categoria ASC");
			$cadena = '<input name="porcentaje_'.$id_comision.'" id="porcentaje_'.$id_comision.'" type="text" size="4" maxlength="3" value="'.$porcentaje.'" />%';
			//echo var_dump($categorias);
            foreach($categorias as $categoria){
				$query = "SELECT * FROM materiales WHERE practica_id = ".$_SESSION["practica_id"]." and categoria = ".$categoria." order by material ASC";
				$result = mysqli_query( $query );
				$num_materiales = 0;
				while($row = mysql_fetch_assoc($result)){
				    echo "$categoria ";
					if( in_array($row['id'], $array_ids_materiales) ){ //Si dentro de la especialidad o servicio existe el material actual entonces imprimirlo
						if ($num_materiales == 0)//Si es la primera fila, imprimir el nombre de la categor�a
							$cadena .= "<ul><li><b>".utf8_encode(DBGetField($table = "cat_materiales", $field = "categoria", $condition = " id=".mysql_real_escape_string($categoria)))."</b></li>";
						$cadena .= '<li style="margin-left:20px;"><input type="checkbox" value="'.$row['id'].'" name="'.$id_comision.'_materiales[]" id="'.$id_comision.'_materiales[]" '.(in_array($row['id'], $materiales) ? "checked" : '').'/>'.utf8_encode($row['material']).'</li>';
						$num_materiales ++;
					}
				}
				$cadena .= "</ul>";
			}
            */
		}
		//file_put_contents("debug.txt", $doctor);
		//file_put_contents("debug.txt", $cadena."\n\n", FILE_APPEND);
		return $cadena;
	}
	
	//Carga los datos en un arreglo para el grid
	function cargarGrid(){
		$sql_query = "INSERT INTO logging(log_text, error_type) VALUES('Cargando grid para practica id " . $_SESSION["practica_id"] . "', 'info')";
		mysqli_query($sql_query);
		// mysqli_query("INSERT INTO logging(log_text, error_type) VALUES('${$_SESSION[""]}', 'info')");
		//$query = "SELECT * FROM ospos_doctores WHERE practica_id=".$_SESSION["practica_id"]." and eliminado=0";
		$query = "SELECT u.nombre, u.apellidop, u.apellidom, p.nombre as sucursal, d.area_servicio, d.materiales, d.tipo, d.porcentaje, d.id_doctor, d.comision, d.comision_tipo, d.id FROM ospos_doctores d LEFT JOIN users u ON u.id = d.id_doctor LEFT JOIN practica p ON p.id = d.practica_id WHERE d.practica_id=" .$_SESSION["practica_id"] . " and u.eliminado=0 order by u.apellidop,u.apellidom, u.nombre";
		$result = mysqli_query($query);
		
		if ($result === false){
			$safe_log_text = mysql_real_escape_string(mysql_error());
            mysqli_query("INSERT INTO logging(log_text, error_type) VALUES('$safe_log_text', 'error')");
		}else{
			$sql_query = "INSERT INTO logging(log_text, error_type) VALUES('Se encontró datos para cargar el grid', 'info')";
			mysqli_query($sql_query);
		}
		// Esta es la pestaña de Comisiones para hacer la tabla principal
		$arreglo = array(""); $i=0;
		while ($row = mysql_fetch_assoc($result)){
			$nombre = $row['nombre'];
			$apellidop = $row['apellidop'];
			$apellidom = $row['apellidom'];
			$sucursal = $row['sucursal'];

            switch($row['area_servicio']){
                case '1':
                  $txt_tipo='�rea';
                break;
                case '2':
                  $txt_tipo='Servicio';
                break;
            }

            $tipo =$txt_tipo;
			$materiales = $row['materiales'] == 1 ? ($row['tipo']==1?"Porcentaje (".$row['porcentaje']."%)":"Lista") : "No";
			$arreglo[$i] = array($apellidop." ".$apellidom.", ".$nombre, $sucursal, $row['comision'].($row['comision_tipo']==1?'%':'$'), $tipo, $materiales, "Editar^javascript:editarDoctor(".$row['id_doctor'].");^_self", "Eliminar^javascript:eliminarComision(".$row['id'].");^_self");
			$i++;
		}
		return formatAsJSMatrix($arreglo);
	}
	
	//Obtiene todos los ids de las comisiones el base al id_doctor proporcionado
	function getIdsComisionesDelDoctor($id){
		$query = "SELECT * FROM ospos_doctores WHERE id=".$id;
		$row = getAllFieldInArray("ospos_doctores", "id", "practica_id=".$_SESSION["practica_id"]." and eliminado=0 and id_doctor=".$id);
		return formatAsJSArray($row);
	}
	
	//getDatosComision(1);
	function getDatosComision($id){
		//
		$fields = array("id", "practica_id", "id_doctor", "comision", "area_servicio", "array_area_serv", "materiales", "tipo", "porcentaje", "lista","puesto","comision_tipo");
		
		$query = "SELECT * FROM ospos_doctores WHERE id=".$id;
		$result = mysqli_query($query);
		$fila = array();
		while($row = mysql_fetch_assoc($result)){
			$i=0;
			foreach ($fields as $field){
				$fila[$i] = $row[$field];
				$i++;
			}
		}		
		return formatAsJSArray($fila);
	}
	
	//print_r (getArregloMateriales($condition ="and `especialidad` LIKE '1'"));
	
	//Agregar nuevo registro en la tabla doctores (comisiones)
	function addNewRow($arreglo){
		$fields = array("id_doctor", "comision","comision_tipo", "puesto", "area_servicio", "array_area_serv", "materiales", "tipo", "porcentaje", "lista");
		/*
			INSERT INTO `miconsul_01`.`doctores` (`id`, `practica_id`, `id_doctor`, `comision`, `area_servicio`, `array_area_serv`, `materiales`, `tipo`, `porcentaje`, `lista`) VALUES (NULL, '1', '32', '10', '1', '2,5,3,3,2', '1', '2', '15', '21,23,11');
		*/
		$txt_fields = ""; $txt_values = "";
		for($i=0; $i<count($fields); $i++){
			if ($i == 8 && $arreglo[$i] == '') { $arreglo[$i]=0; }
			$txt_fields .= $fields[$i].( $i < (count($fields)-1) ? ", " : "");
			$txt_values .= "'".$arreglo[$i]."'".( $i < (count($arreglo)-1) ? ", " : "");
		}

		//Modificar este rengl�n para las practica_id
		$query = "INSERT INTO ospos_doctores (id, practica_id, ".$txt_fields.") VALUES (NULL, '".$_SESSION["practica_id"]."', ".$txt_values.")";
		if(mysqli_query($query)){
			mysqli_query("INSERT INTO logging(log_text, error_type) VALUES('Inserted data into ospos_doctores', 'info')");
			return true;
		}
		else{
			$safe_log_text = mysql_real_escape_string(mysql_error());
            mysqli_query("INSERT INTO logging(log_text, error_type) VALUES('$safe_log_text', 'error')");
			return false;
		}
	}
	function updateRow($arreglo){
		$fields = array("", "id_doctor", "comision", "comision_tipo", "puesto", "area_servicio", "array_area_serv", "materiales", "tipo", "porcentaje", "lista");
		$txt_fields = "";
		for($i=1; $i<count($fields); $i++){
			if ($i == 8 && $arreglo[$i] == '') { $arreglo[$i]=0; }
			$txt_fields .= $fields[$i]."= '".$arreglo[$i]."'".  ( $i < (count($fields)-1) ? ", " : "");
			
		}
		//Modificar este rengl�n para las practica_id
		$query = "UPDATE ospos_doctores SET ".$txt_fields." where id=".$arreglo[0];
		if(mysqli_query($query))
			return true;
		else
			return false;	
	}
	function deleteRow($id){
		$query = "UPDATE ospos_doctores SET eliminado=1 WHERE id=".$id." AND practica_id=".$_SESSION["practica_id"] ;
		if(mysqli_query($query))
			return true;
		else
			return false;
	}
	function getArregloMateriales($condition){
		$array_ids_materiales = array(); $i=0;
		$txt_ids_materiales = getAllFieldInArray($table="servicios", "materiales", "practica_id = ".$_SESSION["practica_id"]." ".$condition);
		foreach($txt_ids_materiales as $id){
			$temporal = explode(",", $id);
			foreach($temporal as $tmp){
				if( !(in_array($tmp, $array_ids_materiales)) && $tmp != "" ){
					$array_ids_materiales[$i] = $tmp;
					$i++;
				}
			}
		}
		return ($array_ids_materiales);
	}
	function formatAsJSArray($array){
		if ($array == "" || !isset($array))
			return "''";
		$formated_array = "["; // [ inicio de arreglo
		for ($i = 0; $i < count($array) - 1 ; ++$i){
			$formated_array .= "\"" . addslashes($array[$i]) . "\", ";
		}
		$formated_array .= "\"" . addslashes($array[count($array) - 1]) . "\"]"; // ] Fin de arreglo
		return $formated_array;
	}
	function formatAsJSMatrix($matrix){
		if ($matrix == "" || !isset($matrix))
			return "''";
		if (count($matrix) == 0)
			return "[]";
		$formated_matrix = "[";
		for ($i = 0; $i < count($matrix) - 1 ; ++$i)
			$formated_matrix .= formatAsJSArray($matrix[$i]) . ",\n ";
		$formated_matrix .=  formatAsJSArray($matrix[count($matrix) - 1]) . "]";
		return $formated_matrix;
	}
	
?>