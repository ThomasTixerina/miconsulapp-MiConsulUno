<?php
include("db.php");
$sql = mysqli_query("SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];
if (empty($practica_id)) die();

//$sql = mysqli_query("SELECT * FROM especialidades WHERE practica_id=1");//'$practica_id'");
$sql = mysqli_query("SELECT * FROM especialidades WHERE practica_id='$practica_id'");//");
if ($sql){
    $especialidades = array();
    while ($row = mysql_fetch_assoc($sql)){
        $especialidades[$row["id"]] = utf8_encode($row["especialidad"]);
    }
}

?>
<script type="text/javascript">
//loadagregarmaterial(false);

function modificarservicio(servicio_id,especialidad,duracion,precio,meses,iva,descuento,costo){
    var n = noty({
		text: '',
		type: 'confirmation',layout: 'center',modal:true,
        dismissQueue: true,
        template: '<div class="noty_message"><div class="noty_text notymodser" style="width:360px;height:365px;"></div><div class="noty_close"></div></div>',
         callback: {
            onShow: function() {$("#divmodificarservicio").appendTo(".notymodser").show();
                $("#formmodificarservicio input[name=servicio_id]").attr("value",servicio_id);
                $("#formmodificarservicio input[name=duracion]").attr("value",duracion);
                $("#formmodificarservicio input[name=unit_price]").attr("value",precio);
                $("#formmodificarservicio input[name=iva]").attr('checked', (iva==0?false:true));
//                $("#formmodificarservicio input[name=iva]").attr('checked', false);
                $("#formmodificarservicio option[value="+especialidad+"]").attr("selected","selected");
                $("#formmodificarservicio option[value="+meses+"]").attr("selected","selected");
                $('#formmodificarservicio span[name=costo]').text("$" + costo);
                $('#formmodificarservicio input[name=costo]').text( costo);
                $('#formmodificarservicio input[name=descuento_efectivo]').val(descuento);

                },
            afterShow: function() { },
            onClose: function() {},
            afterClose: function() {}
          },
        buttons: [
            {addClass: 'btn btn-primary', text: 'Guardar', onClick: function($noty) {
                if ($("#formmodificarservicio").valid()){                
                  $("#formmodificarservicio").submit();
    		      $("#divmodificarservicio").appendTo("#divmodserplaceholder").hide();
    		      $noty.close();
                  $.post("administracion/getservicioinfo.php", {
                            id: servicio_id
                    }, function(response){
                            setTimeout("finishAjax('infoservicio', '"+escape(response)+"')", 100);
                    });
                }
		      }
		    },
		    {addClass: 'btn', text: 'Cancelar', onClick: function($noty) {
                    $noty.close();
                    $("#divmodificarservicio").appendTo("#divmodserplaceholder").hide();
	    	  }
		    }
		    ]
	});  
    return false;
}
function borrarservicio(servicio_id,servicio) {
    var seguroborrar = confirm("¿Seguro?");
    if (!seguroborrar) return false;
	$.ajax({
		type: "POST",
		url: "administracion/borrarservicio.php",
		data: "servicio_id="+servicio_id+"&servicio="+servicio,
		success: function(echoval) {
			if (echoval != "") {
				var n = noty({
					text: 'El servicio <i>' + echoval + '</i> ha sido eliminado.',
					type: 'success',closeWith: ['hover']
				});
                loadservicios();
                /*$('#servicios').hide();
                //$('#loader').show();
                $.post("getservicios.php", {
                        id: '<?php echo "."; ?>'
                }, function(response){
                        setTimeout("finishAjax('servicios', '"+escape(response)+"')", 400);
                });*/
                $("#infoservicio").html("");                         
			} else {
				var n = noty({
					text: 'Hubo un error al intentar eliminar el servicio. Por favor intente de nuevo.',
					type: 'error',closeWith: ['hover']
				});
			}
		}
	});
	return false;
}

function loadagregarmaterial(show,index){
    $.post("administracion/servicio-a-materiales.php", {
            servicio: index //$('#servicios').val()
    }, function(response){
        $('#toagregarmateriales').find('option').remove().end().append(unescape(response));
            //setTimeout("finishAjax('toagregarmateriales', '"+escape(response)+"')", 100);
    });
    $.post("administracion/getmateriales.php", {
            id: '<?php echo "."; ?>'
    }, function(response){
            setTimeout("finishAjax('selagregarmateriales', '"+escape(response)+"')", 100);
    });
    if (show){
        var n = noty({
			text: '',
			type: 'confirmation',layout: 'center',modal:true,
            dismissQueue: true,
            template: '<div class="noty_message"><div class="noty_text notyagrmat" style="width:700px;height:350px;"></div><div class="noty_close"></div></div>',
             callback: {
                onShow: function() {$("#divagregarmaterial").appendTo(".notyagrmat").show();},
                afterShow: function() { },
                onClose: function() {},
                afterClose: function() {}
              },
            buttons: [
                {addClass: 'btn btn-primary', text: 'Guardar', onClick: function($noty) {
                      $("#formagregarmaterial").submit();
        		      $("#divagregarmaterial").appendTo("#divagrmatplaceholder").hide();
        		      $noty.close();
    		      }
    		    },
    		    {addClass: 'btn', text: 'Cancelar', onClick: function($noty) {
                        $noty.close();
                        $("#divagregarmaterial").appendTo("#divagrmatplaceholder").hide();
   		    	  }
    		    }
    		    ]
		});
    }    
    return false;
}
function sortlist(idlist){
    var cl = document.getElementById(idlist);
    var clTexts = new Array();
    for(i = 0; i < cl.length; i++){
        clTexts[i] =
            escape(cl.options[i].text.toUpperCase()) + "," +
            escape(cl.options[i].text) + "," +
            escape(cl.options[i].value);
    }
    clTexts.sort();
    for(i = 0; i < cl.length; i++){
        var parts = clTexts[i].split(',');
        cl.options[i].text = unescape(parts[1]);
        cl.options[i].value = unescape(parts[2]);
    }
}
	$(document).ready(function() {
        $('#selagregarmateriales').click(function(){
            $('#selagregarmateriales option:selected').each( function() {
                $('#toagregarmateriales').append("<option value='"+$(this).val()+"'>"+$(this).text()+"</option>");
                //$(this).remove();
            });
            sortlist('toagregarmateriales');
        });
        $('#toagregarmateriales').click(function(){
            $('#toagregarmateriales option:selected').each( function() {
                //$('#selagregarmateriales').append("<option value='"+$(this).val()+"'>"+$(this).text()+"</option>");
                $(this).remove();
            });
            sortlist('toagregarmateriales');
        });
        
        var validatormodificarservicio = $("#formmodificarservicio").validate({
			rules: {
					duracion: { required: true, number: true },
					unit_price: { required: true, number: true}
				},
				messages: {
					duracion: { required: " Introduzca en promedio el tiempo que toma realizar el servicio (en minutos).", number: " S&oacute;lo n&uacute;meros" },
					unit_price: { required: " Introduzca el precio base al cual se ofrece el servicio.", number: " S&oacute;lo n&uacute;meros", maxlength: "Introduzca no m�s de {0} caracteres." }
				},
				errorPlacement: function(error, element) {
					if (element.is(":radio")) error.appendTo(element.parent().next().next());
					else if (element.is(":checkbox")) error.appendTo(element.next());
					else
					//error.appendTo(element.parent().next());
                    if (error.html()!=""){
                        var n = noty({
								text: error,dismissQueue:true,
								type: 'error',closeWith: ['hover']
							});
                    }
				},
				submitHandler: function() {
					submitmodificarservicio();
				},
				success: function(label) {
					label.html(" ").addClass("checked");
				}
		});

		function submitmodificarservicio() {
			var dataString = $("form#formmodificarservicio").serialize();
			//alert(dataString);return false;
			$.ajax({
				type: "POST",
				url: "administracion/crearmodificarservicio.php",
				data: dataString,
				success: function(echoval) {
					if (echoval != "") {
						var n = noty({
							text: 'El servicio <i>' + echoval + '</i> ha sido actualizado.',
							type: 'success',closeWith: ['hover']
						});
						document.getElementById("formmodificarservicio").reset();
                        $("#divmodificarservicio").hide(500);
                        $.post("administracion/servicio-a-materiales.php", {
                                servicio: $('#servicios').val()
                        }, function(response){
                                //setTimeout("finishAjax('materiales', '"+escape(response)+"')", 100);
                        });                           
					} else {
						var n = noty({
							text: 'Hubo un error al actualizar el servicio. Por favor intente de nuevo.',
							type: 'error',closeWith: ['hover']
						});
					}
				}
			});
			return false;
		}
        
		var validatoragregarmaterial = $("#formagregarmaterial").validate({
			submitHandler: function() {
				submitagregarmaterial();
			}
		});

		function submitagregarmaterial() {
            $("#toagregarmateriales option").attr("selected","selected");
			var dataString = $("form#formagregarmaterial").serialize();
            $("#toagregarmateriales option").removeAttr("selected");
			//alert(dataString);return false;
			$.ajax({
				type: "POST",
				url: "administracion/crearagregarmaterial.php",
				data: dataString,
				success: function(echoval) {
					if (echoval != "") {
						var n = noty({
							text: 'Se ha actualizado la lista de consumo del servicio <i>'+echoval+'</i>.',
							type: 'success',closeWith: ['hover']
						});
						document.getElementById("formagregarmaterial").reset();
                        $("#divagregarmaterial").hide(500);
                        $.post("administracion/servicio-a-materiales.php", {
                                servicio: $(".ui-selected").attr("value")
                        }, function(response){
                                //setTimeout("finishAjax('materiales', '"+escape(response)+"')", 100);
                        });                           
					} else {
						var n = noty({
							text: 'Hubo un error al intentar agregar el material. Por favor intente de nuevo.',
							type: 'error',closeWith: ['hover']
						});
					}
				}
			});
			return false;
		}
	});

$(document).ready(function() {
    $("#formmodificarservicio input[name=unit_price], #formmodificarservicio select[name=meses]").change(function(){
        var cantidad = parseFloat($('#formmodificarservicio input[name=unit_price]').val());
        var meses = parseFloat($('#formmodificarservicio select[name=meses]').val());
        if(meses==0){
            $('#formmodificarservicio span[name=costo]').text("$");
            $('#formmodificarservicio input[name=costo]').val(0);
            return ;
        }
        var Total = cantidad/meses;
        $('#formmodificarservicio span[name=costo]').text("$" + Total);
        $('#formmodificarservicio input[name=costo]').val(Total);
    });
});    

    
</script>
    <div id="divagrmatplaceholder" style="display:none;">
    <div id="divagregarmaterial" style="display:none;">
        <form id="formagregarmaterial" method="POST" action="index.php">
            <table style="margin-left:auto;margin-right:auto;">
                <tr><th colspan="2" style="padding:10px;">Modificar materiales de: <span class="nombreservicio" style="font-size:1.2em;"></span></th></tr>
                <tr><td style="text-align:center;padding:5px;"><b>Lista de materiales disponibles</b><br />
                        <span style="color:#aaaaaa;"><i>Dar click en el material para agregarlo.</i></span></td>
                    <td style="text-align:center;padding:5px;"><b>Materiales utilizados</b><br />
                        <span style="color:#aaaaaa;"><i>Click m&uacute;ltiples veces para agregar m&aacute;s cantidad.</i></span></td></tr>
    			<tr>
    				<td style="text-align:center;padding:5px;">
                    <select id="selagregarmateriales" multiple="multiple" size="10" style="width:300px;"></select>
    				</td>
    				<td style="text-align:center;padding:5px;">
                    <select name="materiales[]" id="toagregarmateriales" multiple="multiple" size="10" style="width:300px;"></select>
                    <input type="hidden" name="servicio_id" id="servicio_id" value="" />
    				</td>
    			</tr>
    		</table>
        </form>
    </div>
    </div>
    <div id="divmodserplaceholder" style="display:none;">
    <div id="divmodificarservicio" style="display:none;">
        <form id="formmodificarservicio" method="POST" action="index.php">
            <table style="margin-left:auto;margin-right:auto;">
                <tr><th colspan="2" style="font-size:1.2em;padding:10px;">Modificar <span class="nombreservicio"></span></th></tr>
                <tr><th style="padding-right:20px;">Especialidad:</th><td><?php listespecialidades(); ?></td></tr>
                <tr><th>Duraci&oacute;n:</th><td class="field input-append">
    					<input type="text" class="input-mini" name="duracion" maxlength="4" size="3" /><span class="add-on">mins.</span></td></tr>
                <tr><th>Precio:</th><td class="field input-prepend">
    					<span class="add-on">$</span><input type="text" class="input-mini" name="unit_price"  id="unit_price" size="4" />
                    <input type="hidden" name="servicio_id" value="" /></td></tr>

                                    <tr>
                    <th  class="label">
                        <label id="lprecio" for="precio">
                            Citas:
                        </label>
                    </th>
                    <td class="field input-prepend">
                        <select name="meses" id="meses" class="input-mini">
                        <?php
                           for($x=1;$x<37;$x++){
                              echo "<option value=\"$x\">$x</option>"; 
                               
                           }                             
                         ?>
                        </select>
                    </td>
                </tr>

                <tr>
                    <th style="text-align: right;padding-right:3px;" class="label">
                        <label id="lduracion" for="duracion">Costo por cita:</label>
                    </th>
                    <td class="field input-append">
                          <span name="costo" id="costo" class="add-on">$</span>
                          <input type="hidden" name="costo" id="costo">
                    </td>
                </tr>
                <tr><th colspan="2">&nbsp;</th></tr>

                <tr>
                    <th style="text-align: right;padding-right:3px;" class="label">
                        <label id="lprecio" for="precio">
                            Aplicar IVA al costo:</label>
                    </th>
                    <td class="field input-prepend">
                        <input type="checkbox" class="inline" name="iva" id="iva" value="1" />
                                    <label class="inline-block" for="iva">Agregar IVA</label> 
                    </td>
                    <td class="status">
                    </td>
                </tr>                
                <tr>
                    <th style="text-align: right;padding-right:3px;" class="label">
                        <label id="lprecio" for="precio">
                            Aplicar descuento de pago en efectivo de:
                        </label>
                    </th>
                    <td class="field input-prepend">
                    
                     <input type="text" class="input-mini inline-block" maxlength="6" name="descuento_efectivo" id="descuento_efectivo" size="4"  value="0"/><span class="add-on">%</span>
                    
                    </td>
                    <td class="status">
                    </td>
                </tr>
                <tr><th colspan="2">&nbsp;</th></tr>

                    
              


                <tr style="display:none">
    				<th>Opciones de pago 1 :</th>
    				<td>
                        <div>
                                <span>
                                    <input type="checkbox" name="opciones_pago[]" id="opciones_pago_2" value="2" />
                                    <label class="inline-block" for="opciones_pago_2">2 pagos</label>
                                </span>
                                <span>
                                    <input type="checkbox" name="opciones_pago[]" id="opciones_pago_6" value="6" />
                                    <label class="inline-block" for="opciones_pago_6">6 pagos</label>
                                </span>
                        </div>
                        <div>
                                <span>
                                    <input type="checkbox" name="opciones_pago[]" id="opciones_pago_3" value="3" />
                                    <label class="inline-block" for="opciones_pago_3">3 pagos</label>
                                </span>
                                <span>
                                    <input type="checkbox" name="opciones_pago[]" id="opciones_pago_12" value="12" />
                                    <label class="inline-block" for="opciones_pago_12">12 pagos</label>
                                </span>
                        </div>
                        <div>
                                <span>
                                    <input type="checkbox" name="opciones_pago[]" id="opciones_pago_4" value="4" />
                                    <label class="inline-block" for="opciones_pago_4">4 pagos</label>
                                </span>
                                <span>
                                    <input type="checkbox" name="opciones_pago[]" id="opciones_pago_18" value="18" />
                                    <label class="inline-block" for="opciones_pago_18">18 pagos</label>
                                </span>
                        </div>
                        <div>
                                <span>
                                    <input type="checkbox" name="opciones_pago[]" id="opciones_pago_5" value="5" />
                                    <label class="inline-block" for="opciones_pago_5">5 pagos</label>
                                </span>
                                <span>
                                    <input type="checkbox" name="opciones_pago[]" id="opciones_pago_24" value="24" />
                                    <label class="inline-block" for="opciones_pago_24">24 pagos</label>
                                </span>
                        </div>
    				</td>
    			</tr>
    		</table>
        </form>
    </div>
    </div>