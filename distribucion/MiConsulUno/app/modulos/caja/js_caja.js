// JavaScript Document
	$(function() {
		// configuramos el control para realizar la busqueda de los pacientes
		$("#paciente").autocomplete({
			source: "modulos/caja/php_caja.php?accion=mostrarPacientes", 	/* este es el formulario que realiza la busqueda */
			minLength: 2,						/* le decimos que espere hasta que haya 2 caracteres escritos */
			select: pacienteSeleccionado,	    /* esta es la rutina que extrae la informacion del registro seleccionado */
			focus: pacienteMarcado
		});
	});

	// tras seleccionar un paciente, colocarlo en el campo paciente
	function pacienteMarcado(event, ui){
		var paciente = ui.item.value;
		$("#paciente").val(paciente.nombre);
		event.preventDefault();
	}
	
	// tras seleccionar un paciente, llenar el formato con los demás datos
	function pacienteSeleccionado(event, ui){
		var paciente = ui.item.value;
		
		// actualizamos los datos en el formulario
		$("#id_paciente").val(paciente.id);
		$("#paciente").val(paciente.nombre_completo);
		
		// a_paterno a_materno
		$("#nombre_paciente").val(paciente.nombre);
		$("#a_paterno").val(paciente.a_paterno);
		$("#a_materno").val(paciente.a_materno);
		$("#tel_casa").val(paciente.telefono);
		$("#tel_celular").val(paciente.celular);
		
		
		$("#paciente").val(paciente.nombre_completo);
		event.preventDefault();
	}
	
	//Obtiene los valores del form
	function getValores(){
		var id_paciente = $("#id_paciente").val();
		alert( id_paciente );
	}
	
	function llenarDatosDoctor(id){
		alert("Llenando datos del doctor: "+id);
	}