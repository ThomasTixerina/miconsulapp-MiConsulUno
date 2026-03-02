// JavaScript Document

	
	function editarDoctor(id_doctor){
		limpiarRenglonesTabla();
		var idss = [];
			//1.- Obtener un arreglo con el id de comisiones del doctor, ejemplo 1,2,3
			$.post("referido/php_referidos.php", { accion: "getIdsComisionesDelDoctor", id: id_doctor},
				function(ids) {
					for(i=0; i<ids.length; i++){
						idss.push(ids[i]);
						if(i>0){
							agregarNuevaComision(); //A�ade un rengl�n vac�o a la tabla, despues se llena con los datos
						}
					llenarRenglonTabla(idss,i);
					}
					num_comisiones_doctor = idss.length;
					for(m=0; m<idss.length; m++){ //Arreglo acciones
						arrayTasks[m] = "edit";
					}
				},"json"
			);		
	}
	//Es una funcion recursiva para realizar el llenado de los renglones con los datos, (Si no es recursiva no se espera al callback.)
	function llenarRenglonTabla(idss, i){
		if (i >= idss.length){
			return 1;
		}
		else{
		  $.post("referido/php_referidos.php", { accion: "getDatosComision", id: idss[i]},
			  function(data) {
				  if(data.length > 0){ //Data contiene un arreglo con todos los campos.
					  $("#edit_doctores").slideDown(300);
					  $("#doctor").val(data[2]);
					  $("#puesto").val(data[10]);
					  $("#id_comision_"+i).val(data[0]);
					  $("#comision_"+i).val(data[3]);
                      $("#comision_tipo_porcentaje_"+i).attr('checked', (data[11] == "1" ? true : false)); //This line
                      $("#comision_tipo_peso_"+i).attr('checked', (data[11] == "2" ? true : false)); //This line

					  $("#area_servicio_"+i).val(data[4]);
					  cargarAreasOServicios(i,data[4],idss[i]);
					  $("#materiales_"+i).attr('checked', (data[6] == "1" ? true : false)); //This line
					  if(data[6] == "1"){
						  $("#selec_porcentaje_lista_"+i).val(data[7]);
						  $("#div_select_materiales_"+i).slideDown(300);
						  cargarDivMateriales(i, data[7], idss[i]);
					  }
				  }
				  llenarRenglonTabla(idss, i+1); //Funcion recursiva, llamandose a si misma, al momento de terminar de cargar los datos de 1 rengl�n.
			  },"json"
		  );
		}
	}			
	function filterBy(){
		var tVal = document.getElementById("title_flt").childNodes[0].value.toLowerCase();
		//var aVal = document.getElementById("author_flt").childNodes[0].value.toLowerCase();
		for(var i=0; i< mygrid.getRowsNum();i++){
			var tStr = mygrid.cells2(i,1).getValue().toString().toLowerCase();
			//var aStr = mygrid.cells2(i,2).getValue().toString().toLowerCase();
			if((tVal=="" || tStr.indexOf(tVal)==0))
				mygrid.setRowHidden(mygrid.getRowId(i),false)
			else
				mygrid.setRowHidden(mygrid.getRowId(i),true)
		}
	}
		
	//Cargar las areaas o los servicios
	function cargarAreasOServicios(i,area, doctor){
        
		$.post("referido/php_referidos.php", { accion: "cargarAreasOServicios", area: area, doctor:doctor,i:i },
			function(data) {
				$("#servicios_"+i).html(data);
			}
		);
	}
	
	//Mostrar el select de materiales
	function showSelectMateriales(i){
		if($("#materiales_"+i).is(':checked')){
			$("#div_select_materiales_"+i).slideDown(200);
			$("#div_content_materiales_"+i).slideDown(200);
		}
		else{
			$("#div_select_materiales_"+i).slideUp(200);
			$("#div_content_materiales_"+i).slideUp(200);
			$("#div_content_materiales_"+i).html('');
		}
	}
	
	//Cuando se de click en un checkbox del area o servicio, actualizar los meteriales.
	function actualizarListaMateriales(i, doctor){
		var tipo = $("#selec_porcentaje_lista_"+i).val();
		cargarDivMateriales(i,tipo,doctor);
	}
	//Cargar el div de Materiales
	function cargarDivMateriales(i,tipo,doctor){
		var tipo_area_o_servicio = $("#area_servicio_"+i).val();
		if(doctor != ''){//Significa que ed un "edit"
			$.post("referido/php_referidos.php", { accion:"cargarMateriales", tipo:tipo, id_comision:i,doctor:doctor, condition:''},
				function(data) {
					$("#div_content_materiales_"+i).slideDown(200);
						$("#div_content_materiales_"+i).html(data);
						//$("#consola").html(data);
				}
			);
		}
		else{//es un "add"
			if(tipo_area_o_servicio != "0"){//cargar los materiales, y obtener la condicion dependiendo si es tipo 1=Area, 2=Servicios
				
				var area_servicios = []; //Contiene un arreglo con el area o servicio que han sido seleccionados.
				$("input[name='"+i+"_servicio[]']:checked").each(function (){
					area_servicios.push(parseInt($(this).val()));
				});
				
				if(area_servicios.length > 0){//Asegurandonos que se ha seleccionado alguna area o servicio
					var condition = "and (";
					switch(tipo_area_o_servicio){
						case "1":
							for(j=0; j<area_servicios.length; j++){
								condition += "especialidad LIKE '"+area_servicios[j]+"' "+( j < (area_servicios.length-1) ? " or ": "");
							}
							condition += ")"; 
						break;
						case "2": 
							for(j=0; j<area_servicios.length; j++){
								condition += "id = "+area_servicios[j]+( j < (area_servicios.length-1) ? " or ": "");
							}
							condition += ")"; 
						break;
					}
					//and `especialidad` LIKE '1'
					$.post("referido/php_referidos.php", { accion:"cargarMateriales", tipo:tipo, id_comision:i,doctor:doctor, condition:condition},
						function(data) {
							$("#div_content_materiales_"+i).slideDown(200);
							$("#div_content_materiales_"+i).html(data);
							//$("#consola").html(data);
						}
					);
				}
				else{
					$("#div_content_materiales_"+i).slideUp(200);
				}
			}
		}
	}
	var task = ""; 
	var num_comisiones_doctor = 1;
	var num = 1;
	var arrayTasks = [];
	//A�adiento una comision a un doctor
	function addDoctor2(){
		limpiarRenglonesTabla();
		arrayTasks[0] = "add" //Definiendo que se va a realiar un insert
	}
	function addDoctor(){
		$('#frm_edit_dotores').each (function(){
		  this.reset();
		});
		$("#grid_doctores_table").slideUp(300, function () {
			$("#edit_doctores").slideDown(300);
		});
		limpiarRenglonesTabla();
		arrayTasks[0] = "add" //Definiendo que se va a realiar un insert
	}
	function guardarComsion(){
		for (i=0; i<arrayTasks.length; i++){//Recorrer el n�mero de renglones(comisiones) que se han agregado a este doctor. por default es 1
			var doctor = $("#doctor").val();
			var puesto = $("#puesto").val();
			var comision = $("#comision_"+i).val();
			var area_servicio = $("#area_servicio_"+i).val();
            var comision_tipo = $("input[name='comision_tipo_"+i+"']:checked").val();
			
			var cadena_area_servicio = "";
			var area_servicios = []; //Contiene un arreglo con el area o servicio que han sido seleccionados.
			$("input[name='"+i+"_servicio[]']:checked").each(function (){
				area_servicios.push(parseInt($(this).val()));
			});
			for(k=0; k<area_servicios.length; k++){
				cadena_area_servicio += area_servicios[k]+(k < (area_servicios.length - 1) ? "," : "");
			}
			  
			if(doctor != '' && comision != '' && area_servicio != '' && area_servicios.length >0 ){			  
			  var materiales = ($("#materiales_"+i).is(':checked') ? "1" : "0");
			  var porcentaje_lista = $("#selec_porcentaje_lista_"+i).val();
			  var pordentaje = $("#porcentaje_"+i).val();
			  
			  var cadena_materiales = "";
			  var array_materiales = []; //Contiene un arreglo con los materiales que han sido seleccionados.
			  $("input[name='"+i+"_materiales[]']:checked").each(function (){
				  array_materiales.push(parseInt($(this).val()));
			  });
			  for(k=0; k<array_materiales.length; k++){
				  cadena_materiales += array_materiales[k]+(k < (array_materiales.length - 1) ? "," : "");
			  }
		//	  alert(arrayTasks[i]);
			  switch (arrayTasks[i]){
				  case 'add': 		
						  var array_new_row = Array(doctor, comision,comision_tipo, puesto,area_servicio, cadena_area_servicio, materiales, porcentaje_lista, pordentaje, cadena_materiales);
						  $.post("referido/php_referidos.php", { accion: "addNewRow", arreglo: array_new_row},
							  function(data) {
								  if(data){
                                      location.href='index.php?a=administracion&t=referido&detalle=';
								  }
								  else{
									  alert("no fue posible guardar el registro intentelo nuevamente");
								  }
							  }
						  );
					  break;
				  case 'edit':
						  var id_comision = $("#id_comision_"+i).val(); //El id de la comision de la tabla.
						  var array_upd_row = Array(id_comision,doctor, comision,comision_tipo, puesto, area_servicio, cadena_area_servicio, materiales, porcentaje_lista, pordentaje, cadena_materiales);
						  $.post("referido/php_referidos.php", { accion: "updateRow", arreglo: array_upd_row},
							  function(data) {
								  if(data){

                                      location.href='index.php?a=administracion&t=referido&detalle=';
								  }
								  else{
									  alert("no fue posible actualizar el registro intentelo nuevamente");
								  }
							  }
						  );
						  
					  break;
			  }
			}
			else{
				alert("Los datos marcados con * son obligatorios");
			}
		}//End recorrer renglones de las comisiones.
		recargarGrig();
	}
	//Actualizar el grig. una vez que se hallan guardado todas las comisiones
	function recargarGrig(){
	}
	function cancelar(){
		limpiarRenglonesTabla();
        location.href='index.php?a=administracion&t=referido&detalle=';
    }
	function limpiarRenglonesTabla(){
		//volver a su valor original las variables globales
		num_comisiones_doctor = 1;
		num = 1;
		arrayTasks = [];
		//Eliminar todos los renglones de la tabla comisiones
		var tamanio = $("#table_comisiones tr").length;
		if(tamanio>1){
			for(i=1; i<tamanio; i++){
				$("#table_comisiones tr:eq("+i+")").remove();
			}
		}
		//y resetear los valores que contiene el rengl�n 0.
		$("#comision_0").val('');
		$("#area_servicio_0").val('');
		$("#servicios_0").html('');
		$("#materiales_0").attr('checked',false);
		$("#selec_porcentaje_lista_0").val();
		$("#div_content_materiales_0").html('');
	}
	function clonarElementosRenglon0(id){
		$("#id_comision_0")
			.clone()
			.attr("id", "id_comision_"+id)
			.attr("name","id_comision_"+id)
			.val('')
			.appendTo("#row_"+id+"_1"); //Id de donde se pondr�.
			
		$("#comision_0")
			.clone()
			.attr("id", "comision_"+id)
			.attr("name","comision_"+id)
			.val('')
			.appendTo("#row_"+id+"_1"); //Id de donde se pondr�.
            $("#row_"+id+"_1").append("<br>");
        $("#comision_tipo_porcentaje_0")
            .clone()
            .attr("id", "comision_tipo_porcentaje_"+id)
            .attr("name","comision_tipo_"+id)
            .val('1')
            .appendTo("#row_"+id+"_1"); //Id de donde se pondr�.
        $("#row_"+id+"_1").append("Porcentaje<br>");
        $("#comision_tipo_peso_0")
            .clone()
            .attr("id", "comision_tipo_peso_"+id)
            .attr("name","comision_tipo_"+id)
            .val('2')
            .appendTo("#row_"+id+"_1"); //Id de donde se pondr�.
        $("#row_"+id+"_1").append("Peso");
		$("#area_servicio_0")
			.clone()
			.attr("id", "area_servicio_"+id)
			.attr("name","area_servicio_"+id)
			.val('')
			.attr("onchange","cargarAreasOServicios("+id+",this.value,'')")
			.appendTo("#row_"+id+"_2"); //Id de donde se pondr�.
			
		$("#servicios_0")
			.clone()
			.attr("id", "servicios_"+id)
			.html('')
			.appendTo("#row_"+id+"_3"); //Id de donde se pondr�.
			
		$("#materiales_0")
			.clone()
			.attr("id", "materiales_"+id)
			.attr("name","materiales_"+id)
			.attr('checked',false)
			.attr("onchange","showSelectMateriales("+id+")")
			.appendTo("#row_"+id+"_4"); //Id de donde se pondr�.
			$("#row_"+id+"_4").append("Materiales");
		
		$("#div_select_materiales_0")
			.clone()
			.attr("id", "div_select_materiales_"+id)
			.html('')
			.css("display","none")
			.appendTo("#row_"+id+"_4"); //Id de donde se pondr�.
		
		$("#selec_porcentaje_lista_0")
			.clone()
			.attr("id", "selec_porcentaje_lista_"+id)
			.attr("name","selec_porcentaje_lista_"+id)
			.val('')
			.attr("onchange","cargarDivMateriales("+id+", this.value, '')")
			.appendTo("#div_select_materiales_"+id); //Id de donde se pondr�.
		
		$("#div_content_materiales_0")
			.clone()
			.attr("id", "div_content_materiales_"+id)
			.html('')
			.appendTo("#row_"+id+"_4"); //Id de donde se pondr�.
		
	}
	//Agregar nuevo rengl�n a la tabla y clonar los elementos.
	function agregarNuevaComision(){
		num_comisiones_doctor++;
		var row = num_comisiones_doctor - 1;
		arrayTasks[row] = "add";
		$("#table_comisiones tr:last").after('<tr><td>Comisi�n '+num_comisiones_doctor+':</td><td><div id="row_'+row+'_1"></div></td><td><div id="row_'+row+'_2"></div></td><td><div id="row_'+row+'_3"></div></td><td><div id="row_'+row+'_4"></div></td><td><a href="#" onclick="eliminarEstaComision('+row+');"><img src="modulos/doctores/imgs/less.png" width="16" height="16" /></a></td></tr>');
		clonarElementosRenglon0(row);
		num++;
	}
	function eliminarEstaComision(id){ //Rengl�n de la tabla Html
		//1.- Obtener el Id de
		var id_comision = $("#id_comision_"+id).val();
		if(id_comision != ''){ //Tambien eliminar el renglon en la tabla.
			if(confirm("�Est� seguro de eliminar est� comisi�n?")){
			  $.post("referido/php_referidos.php", { accion: "deleteRow", id: i},
				  function(data) {
					  if(data){
						  $("#table_comisiones tr:eq("+id+")").remove();
						  arrayTasks[id] = "";
						  num --;
						  num_comisiones_doctor--;
						  alert("El registro ha sido eliminado.");
					  }
					  else{
						  alert("no fue posible eliminar el registro intentelo nuevamente");
					  }
				  }
			  );
			}
		}
		else{
			$("#table_comisiones tr:eq("+id+")").remove();
			arrayTasks[id] = "";
			num --;
			num_comisiones_doctor--;
		}
	}
	function eliminarComision(i){//Rengl�n de la tabla BD
		if(confirm("�Est� seguro de eliminar esta comisi�n 3?")){
			$.post("referido/php_referidos.php", { accion: "deleteRow", id: i},
				function(data) {
					if(data){
                        location.href='index.php?a=administracion&t=referido&detalle=';
					}
					else{
						alert("no fue posible eliminar el registro intentelo nuevamente");
					}
				}
			);
		}
	}

	function getTestValores(){
		for( var i=0; i<num_comisiones_doctor; i++){
			var comision = $("#comision_"+i).val();
		}
	}