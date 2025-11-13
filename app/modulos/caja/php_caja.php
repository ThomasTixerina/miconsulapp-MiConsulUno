<?php
	include("../../db.php");
	$accion = isset($_POST['accion']) ? $_POST['accion'] : $_GET['accion'];
	
	switch ($accion){
		case 'mostrarPacientes': echo mostrarPacientes(); break; 
	}
	
	function mostrarPacientes(){
		$paciente = mysql_real_escape_string(strtolower($_GET["term"]));		
		$resultados = "[";
		$quey = "SELECT * FROM ospos_expedientes where practica_id = 1 and( nombre LIKE '%".$paciente."%' or  apellidop LIKE '%".$paciente."%' or  apellidom LIKE '%".$paciente."%')";
		$i = 0;
		$result = mysqli_query( $quey );
		
		while ( $row = mysql_fetch_assoc( $result )){
			//`id`, `practica_id`, `estatus`, `prioridad`, `fecha`, `nombre`, `apellidop`, `apellidom`, `direccion`, `telefono`, `celular`, `telefono2`, `ocupacion`, `nacimiento`, `genero`, `marital`, `peso`, `estatura`, `ref_nombre`, `ref_telefono`, `familiar_nombre`, `familiar_telefono`, `familiar_parentezco`, `motivo_consulta`, `padecimiento_actual`, `antec_personales`, `antec_familiares`, `presion`, `frecuencia_c`, `frecuencia_r`, `temperatura`, `constitucion`, `piel`, `cabeza`, `ojos`, `auditivo`, `respiratorio`, `cardiovascular`, `linfatico`, `renal`, `gastrointestinal`, `genitourinario`, `musculoesqueletico`, `endocrino`, `nervioso`, `odontograma`
			$coma = ($i++ > 0) ? "," : "";
			$nombre = utf8_encode($row['nombre'].' '.$row['apellidop'].' '.$row['apellidom']);
			$resultados .= $coma.' { "label" : "'.$nombre.'", "value" : { 
										"id" : "'.$row['id'].'", 
										"nombre" : "'.utf8_encode($row['nombre']).'", 
										"nombre_completo" : "'.$nombre.'", 
										"a_paterno" : "'.utf8_encode($row['apellidop']).'", 
										"a_materno" : "'.utf8_encode($row['apellidom']).'",
										"telefono" : "'.$row['telefono'].'",
										"celular" : "'.$row['celular'].'"}
									}';
		}
		$resultados .= "]";
		return $resultados;
	}
?>