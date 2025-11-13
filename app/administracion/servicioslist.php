<?php
include("db.php");
$sql = mysqli_query("SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];
if (empty($practica_id)) die();

//echo "dd $practica_id dd ";
//error en condicion
//$sql = mysqli_query("SELECT * FROM especialidades WHERE practica_id=1");//'$practica_id'");
$sql = mysqli_query("SELECT * FROM especialidades WHERE practica_id=$practica_id");//'$practica_id'");
if ($sql){
    $especialidades = array();
    while ($row = mysql_fetch_assoc($sql)){
        $especialidades[$row["id"]] = utf8_encode($row["especialidad"]);
    }
}
function listespecialidades(){
    global $especialidades;
    echo '<select name="especialidad">';
    foreach($especialidades as $k=>$v){
        echo '<option value="'.$k.'">'.$v.'</option>';
    }
    echo '</select>';
}
?>
<script type="text/javascript">

function loadcrearservicio(){
    var n = noty({
		text: '',
		type: 'confirmation',layout: 'center',modal:true,
        dismissQueue: true,
        template: '<div class="noty_message"><div class="noty_text notycrearservicio" style="width:400px;height:320px;"></div><div class="noty_close"></div></div>',
         callback: {
            onShow: function() {$("#divcrearservicio").appendTo(".notycrearservicio").show();
                $("#formcrearservicio input[name=servicio_id]").attr("value",servicio_id);
             $('#formcrearservicio span[name=costo]').text("$" );
                $('#formcrearservicio input[name=costo]').text(0);
            },
            afterShow: function() { },
            onClose: function() {},
            afterClose: function() {}
          },
        buttons: [
            {addClass: 'btn btn-primary', text: 'Agregar', onClick: function($noty) {
    		      if ($("#formcrearservicio").valid()){
    		          $("#formcrearservicio").submit();
                      $("#divcrearservicio").appendTo("#divcrearservicioplaceholder").hide();
        		      $noty.close();
                    }
		      }
		    },
		    {addClass: 'btn', text: 'Cancelar', onClick: function($noty) {
                    document.getElementById("formcrearservicio").reset();
                    $noty.close();
                    $("#divcrearservicio").appendTo("#divcrearservicioplaceholder").hide();
	    	  }
		    }
		    ]
	});  
    return false;
}
function loadservicios(){
        //$('#servicios').hide();
        $('#loader').appendTo("#servicios").show();
        $.post("administracion/getservicios.php", {
                id: '<?php echo "."; ?>'
        }, function(response){
                //setTimeout("finishAjax('servicios', '"+escape(response)+"')", 400);
                $("#servicios").accordion().accordion("destroy").html(response).accordion({heightStyle:"fill",event:"click"});
                $("ol.servicios2 li:nth-child(even)").css("background-color","#f9f9f9");
                $("ol.servicios2").selectable({
                  stop: function() {
                    var result = $( "#select-result" ).empty();
                    $( ".ui-selected", this ).each(function() {
                      var index = $( this ).attr("value");
                      loadservicio(index);
                      //loadagregarmaterial(false,index);
                        //$('#divagregarmaterial').hide(500);
                        $("#servicio_id").val(index);
                        if(!index)
                            $("#agregarmaterial").hide();
                        else
                            $("#agregarmaterial").show();
                        $(".nombreservicio").text($(this).html());
                    });
                  }
                });
        });
        
                
        return false;
}
		$(document).ready(function() {
            //$('#loader').hide();

            loadservicios();
			var validatorcrearservicio = $("#formcrearservicio").validate({
				rules: {
					name: { required: true },
					especialidad: { required: true },
					duracion: { required: true, number: true },
					unit_price: { required: true, number: true }
				},
				messages: {
					name: { required: " Introduzca el nombre del servicio." },
					especialidad: { required: " Seleccione la especialidad a la que pertenece el servicio." },
					duracion: { required: " Introduzca en promedio el tiempo que toma realizar el servicio (en minutos).", number: " S&oacute;lo n&uacute;meros" },
					unit_price: { required: " Introduzca el precio base al cual se ofrece el servicio.", number: " S&oacute;lo n&uacute;meros" }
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
					submitregistro();
				},
				success: function(label) {
					label.html(" ").addClass("checked");
				}
			});

			function submitregistro() {
                $("input").each(function(){
                    if ($(this).css("color")=="rgb(204, 204, 204)")
                        $(this).val("");
                });
				var dataString = $("form#formcrearservicio").serialize();
				//alert(dataString);return false;
				$.ajax({
					type: "POST",
					url: "administracion/crearservicio.php",
					data: dataString,
					success: function(echoval) {
						if (echoval != "") {
							var n = noty({
								text: '<i>' + echoval + '</i> ha sido agregado a la lista de servicios de <b><?php echo utf8_encode($_SESSION["consultorio"]); ?></b>.',
								type: 'success',closeWith: ['hover']
							});
							document.getElementById("formcrearservicio").reset();
                            $("#divcrearservicio").hide(500);
                            loadservicios();                           
						} else {
							var n = noty({
								text: 'Hubo un error con el registro. Por favor intente de nuevo.'+echoval,
								type: 'error',closeWith: ['click']
							});
						}
					}
				});
				return false;
    
			}
		});
        
$(document).ready(function() {
    $("#formcrearservicio input[name=unit_price], #formcrearservicio select[name=meses]").change(function(){
        var cantidad = parseFloat($('#formcrearservicio input[name=unit_price]').val());
        var meses = parseFloat($('#formcrearservicio select[name=meses]').val());
        if(meses==0){
            $('#formcrearservicio span[name=costo]').text("$");
            $('#formcrearservicio input[name=costo]').val("0");
            return ;
        }
        var Total = cantidad/meses;
        $('#formcrearservicio span[name=costo]').text("$" + Total);
        $('#formcrearservicio input[name=costo]').val( Total);
    });
});    
        
	</script>  <style>
  .servicios2 .ui-selecting { background: #FFEE66; }
  .servicios2 .ui-selected { background: #FECA40 !important; }
  .servicios2 { list-style-type: none; margin: 0; padding: 0; }
  .servicios2 li { overflow:hidden;display:block;margin: 3px; padding: 3px;border-bottom:#cccccc solid 1px;cursor:pointer; }
  </style>
    <div id="divcrearservicioplaceholder">
    <div id="divcrearservicio" style="display:none;">
        <form id="formcrearservicio" method="POST" class="form-horizontal" action="index.php">
            <table>
                <tr><th style="font-size:1.2em;padding:10px;" colspan="3">Agregar servicio</th></tr>
    			<tr>
    				<th style="width:170px;text-align: right;padding-right:3px;" class="label">
    					<label id="lname" for="name">
    						Nombre del servicio:
    					</label>
    				</th>
    				<td class="field">
    					<input type="text" maxlength="64" name="name" id="name" size="35" />
    				</td>
    				<td class="status" style="width:30px;">
    				</td>
    			</tr>
				<tr>
					<th style="text-align: right;padding-right:3px;" class="label">
						<label id="lespecialidad" for="especialidad">
							Especialidad:
						</label>
					</th>
					<td class="field">
						<?php listespecialidades(); ?>
					</td>
					<td class="status">
					</td>
				</tr>
    			<tr>
    				<th style="text-align: right;padding-right:3px;" class="label">
    					<label id="lduracion" for="duracion">
    						Duraci&oacute;n:
    					</label>
    				</th>
    				<td class="field input-append" style="text-align: left">
    					<input type="text" class="input-mini inline-block" maxlength="8" name="duracion" id="duracion" size="4" /><span class="add-on">mins.</span>
    				</td>
    				<td class="status">
    				</td>
    			</tr>
                <tr><th colspan="3">&nbsp;</th></tr>
                <tr>
                    <th style="text-align: right;padding-right:3px;" class="label">
                        <label id="lprecio" for="precio">
                            Precio Total:
                        </label>
                    </th>
                    <td class="field input-prepend">
                        <span class="add-on">$</span><input type="text" class="input-mini inline-block" maxlength="8" name="unit_price" id="unit_price" size="4" />
                    </td>
                    <td class="status">
                    </td>
                </tr>
    			<tr>
    				<th style="text-align: right;padding-right:3px;" class="label">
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
    				<td class="status">
    				</td>
    			</tr>

                <tr>
                    <th style="text-align: right;padding-right:3px;" class="label">
                        <label id="lduracion" for="duracion">Costo por cita:</label>
                    </th>
                    <td class="field input-append">
                          <span id="costo" name="costo" class="add-on">$</span>
                          <input type="hidden" name="costo" id="costo">
                    </td>
                    <td class="status">
                    </td>
                </tr>
                <tr><th colspan="3">&nbsp;</th></tr>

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
                    <a href="#" data-toggle="popover" title="" data-placement="left" data-content="Descuento aplica solo en pago en su totalidad en efectivo" data-title="Descuento<a href='#' class='f_right' data-toggle='button' data-dismiss='clickover'><i class='icon-remove'></i></a>"><i class="icon-question-sign"></i></a>
                    
                    </td>
                </tr>
                <tr><th colspan="3">&nbsp;</th></tr>
              


    			<tr style="display:none">
    				<th style="text-align: right;padding-right:3px;" class="label">
    						Opciones de pago :
    				</th>
    				<td class="field">
                        <div>
                                <span>
                                    <input type="checkbox" class="inline" name="opciones_pago[]" id="opciones_pago_2" value="2" />
                                    <label class="inline-block" for="opciones_pago_2">2 pagos</label>
                                </span>
                                <span>
                                    <input type="checkbox" class="inline" name="opciones_pago[]" id="opciones_pago_6" value="6" />
                                    <label class="inline-block" for="opciones_pago_6">6 pagos</label>
                                </span>
                        </div>
                        <div>
                                <span>
                                    <input type="checkbox" class="inline" name="opciones_pago[]" id="opciones_pago_3" value="3" />
                                    <label class="inline-block" for="opciones_pago_3">3 pagos</label>
                                </span>
                                <span>
                                    <input type="checkbox" class="inline" name="opciones_pago[]" id="opciones_pago_12" value="12" />
                                    <label class="inline-block" for="opciones_pago_12">12 pagos</label>
                                </span>
                        </div>
                        <div>
                                <span>
                                    <input type="checkbox" class="inline" name="opciones_pago[]" id="opciones_pago_4" value="4" />
                                    <label class="inline-block" for="opciones_pago_4">4 pagos</label>
                                </span>
                                <span>
                                    <input type="checkbox" class="inline" name="opciones_pago[]" id="opciones_pago_18" value="18" />
                                    <label class="inline-block" for="opciones_pago_18">18 pagos</label>
                                </span>
                        </div>
                        <div>
                                <span>
                                    <input type="checkbox" class="inline" name="opciones_pago[]" id="opciones_pago_5" value="5" />
                                    <label class="inline-block" for="opciones_pago_5">5 pagos</label>
                                </span>
                                <span class=" inline">
                                    <input type="checkbox" class="inline" name="opciones_pago[]" id="opciones_pago_24" value="24" />
                                    <label class="inline-block" for="opciones_pago_24">24 pagos</label>
                                </span>
                        </div>
    				</td>
    				<td class="status">
    				</td>
    			</tr>
    		</table>
        </form>
    </div>
    </div>
    <script type="text/javascript">$("a[data-toggle=popover]").clickover({html:true}).click(function(e){e.preventDefault()});</script>