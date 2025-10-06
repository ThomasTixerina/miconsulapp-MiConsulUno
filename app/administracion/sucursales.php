<table><tr><td>
        <div style="overflow:auto;width:350px;">
            <table id="sucursales" class="table table-striped table-hover table-condensed table-bordered"><tr><td></td></tr>
            </table>
        </div></td><td><div id="loader" style="padding:20px;background:url('images/preloader.gif') no-repeat 100px;"><strong>Cargando...</strong></div>
            <div id="datossucursal" style="overflow:auto;width:550px;"></div>
            <div style="width:100%;text-align:center;"><input type="button" onclick="loadeditsucursal();return false;" id="getsucursaledit" class="btn btn-primary" style="display:none;" value="Editar" /></div>
            </td>
    </tr></table>
    <script type="text/javascript">
        function getsucursal(idsucursal){
            $('#datossucursal').hide();

            $('#loader').show();
            $.post("administracion/getsucursal.php", {
                    id: idsucursal
            }, function(response){
                //$('#datosdrpersonal').html(unescape(response));
                //$('#datosdrpersonal').fadeIn();
                finishAjax('datossucursal', escape(response));
            });
            $.post("administracion/geteditsucursal.php", {
                    id: idsucursal
            }, function(response){
                //$('#datosdrpersonal').html(unescape(response));
                //$('#datosdrpersonal').fadeIn();
                finishAjax('diveditsucursal', escape(response));
                $("#diveditsucursal").hide();
                $("#getsucursaledit").show();
            });
        }
        function loadeditsucursal(){
            var n = noty({
        		text: '',
        		type: 'confirmation',layout: 'center',modal:true,
                dismissQueue: true,
                template: '<div class="noty_message"><div class="noty_text notyeditsucursal" style="width:340px;height:240px;"></div><div class="noty_close"></div></div>',
                 callback: {
                    onShow: function() {$("#diveditsucursal").appendTo(".notyeditsucursal").show();
                            var validatoreditsucursal = $("#formeditsucursal").validate({
                                rules: {
                                        nombre: {required:true},
                                        direccion: {required:true},
                                        telefono: {required: true}
                                },
                                messages: {
                                        nombre: {required: "Ingrese el nombre de la sucursal. "},
                                        direccion: {required: "Ingrese la direcci&oacute;n. "},
                                        telefono: {required: "Ingrese el tel&eacute;fono. "}
                                },
                                errorPlacement: function(error, element) {
                                    if (error.html()!=""){
                                        var n = noty({
                                            text: error,dismissQueue:true,
                                            type: 'error',closeWith: ['hover']
                                        });
                                    }
                                },
                                submitHandler: function() {
                                        submiteditsucursal();
                                },
                                success: function(label) {
                                        label.html(" ").addClass("checked");
                                }
                            });
                
                            function submiteditsucursal() {
                                $("input").each(function(){
                                    if ($(this).css("color")=="rgb(204, 204, 204)")
                                        $(this).val("");
                                });
                                var dataString = $("form#formeditsucursal").serialize();
                                //alert(dataString);return false;
                                $.ajax({
                                    type: "POST",
                                    url: "administracion/changesucursal.php",
                                    data: dataString,
                                    success: function(echoval) {
                                        echo = JSON.parse(echoval);
                                        if (echo.type != "error") {
                                            var n = noty({
                                                text: 'Los datos de <i>' + echo.val + '</i> han sido actualizados.',
                                                type: 'success',closeWith: ['hover']
                                            });
                                            document.getElementById("formeditsucursal").reset();
                                            $("#getsucursaledit").hide();
                                            $("#datossucursal").fadeOut();
                                            loadsucursales();
                                        } else {
                                            var n = noty({
                                                text: 'Hubo un error con la actualizaci&oacute;n. Error: '+echo.val,
                                                type: 'error',closeWith: ['hover']
                                            });
                                        }
                                    }
                                });
                                return false;
                            }
                        },
                    afterShow: function() { },
                    onClose: function() {},
                    afterClose: function() {}
                  },
                buttons: [
                    {addClass: 'btn btn-primary', text: 'Guardar', onClick: function($noty) {
                        if ($("#formeditsucursal").valid()){                
                          $("#formeditsucursal").submit();
            		      $("#diveditsucursal").appendTo("#diveditsucursalplaceholder").hide();
            		      $noty.close();
                        }
        		      }

        		    },
        		    {addClass: 'btn btn-danger', text: 'Cancelar', onClick: function($noty) {
                            $noty.close();
                            $("#diveditsucursal").appendTo("#diveditsucursalplaceholder").hide();
        	    	  }
        		    }
        		    ]
        	});  
            return false;
        }
        <?php if ($_GET["id"]<>""){ echo 'getsucursal("getsucursal'.$_GET["id"].'");'; } ?>
function loadsucursales(){
            $('#sucursales').hide();
            $('#loader').show();
            $.post("administracion/getsucursales.php", {
                    id: '<?php echo "."; ?>'
            }, function(response){
                    setTimeout("finishAjax('sucursales', '"+escape(response)+"')", 400);
            });
            return false;
    }
$(document).ready(function() {
    
    $('#loader').hide();
    
    loadsucursales();
	var validator = $("#formcrearsucursal").validate({
		rules: {
			nombre: {required: true,notdefault: "Nombre"},
			direccion: {required: true,notdefault: "Direcci&oacute;n"},
			telefono: {required: true,notdefault: "Tel&eacute;fono"}
		},

		messages: {
			nombre: {required: "Ingrese el nombre de la sucursal. ",notdefault: "Ingrese el nombre de la sucursal. "},
			direccion: {required: "Ingrese la direcci&oacute;n. ",notdefault: "Ingrese la direcci&oacute;n. "},
			telefono: {required: "Ingrese el tel&eacute;fono. ",notdefault: "Ingrese el tel&eacute;fono. "
			}
		},
		errorPlacement: function(error, element) {
			if (element.is(":radio")) error.appendTo(element.parent().next().next());
			else if (element.is(":checkbox")) error.appendTo(element.next());
			else
			error.appendTo(element.parent().next());
		},
		submitHandler: function() {
			submitregistro();
		},
		success: function(label) {
			label.html(" ").addClass("checked");
		}
	});
	$.validator.addMethod("notdefault", function(value, element) {
		return !(element.value == element.defaultValue);
	}, "Favor de llenar este campo. ");
	function submitregistro() {
        $("input").each(function(){
            if ($(this).css("color")=="rgb(204, 204, 204)")
                $(this).val("");
        });
		var dataString = $("form#formcrearsucursal").serialize();
		//alert(dataString);return false;
		$.ajax({
			type: "POST",
			url: "administracion/crearsucursal.php",
			data: dataString,
			success: function(echoval) {
//                        echo = JSON.parse(echoval);
				if (echoval!= "error") {
					var n = noty({
						text: 'La sucursal  ha sido registrada en <b><?php echo utf8_encode($_SESSION["consultorio"]); ?></b>.',
						type: 'success',closeWith: ['hover']
					});
					document.getElementById("formcrearsucursal").reset();
                    $("#divcrearsucursal").hide(500);
                    loadsucursales();                           
				} else {
					var n = noty({
						text: 'Hubo un error con el registro. Error: '+echo.val,
						type: 'error',closeWith: ['hover']
					});
				}
			}
		});
		return false;
	}
});
	</script>

    <br />
    <div id="divcrearsucursalplaceholder">
    <div id="divcrearsucursal" style="display:none;">
        <form id="formcrearsucursal" method="POST">
        <fieldset><legend>Agregar sucursal</legend>
            <table>
    			<tr>
    				<td style="width:200px;text-align: right;padding-right:3px;" class="label">
    					<label id="lnombre" for="nombre">
    						Nombre:
    					</label>
    				</td>
    				<td class="field">
    					<input type="text" name="nombre" id="nombre" class="default-value" title="Nombre" value="Nombre" />
    				</td>
                    <td></td>
    				<td class="status">
    				</td>
    			</tr>
    			<tr>
    				<td style="text-align: right;padding-right:3px;" class="label">
    					<label id="ldireccion" for="direccion">
    						Direcci&oacute;n:
    					</label>
    				</td>
    				<td class="field">
    					<input type="text" name="direccion" id="direccion" class="default-value f_left" title="Direcci&oacute;n" value="Direcci&oacute;n" size="37" />
                    </td>
                    <td></td>
    				<td class="status">
    				</td>
    			</tr>
    			<tr>
    				<td style="text-align: right;padding-right:3px;">
    					Tel&eacute;fono:
    				</td>
    				<td>
    					<input type="text" maxlength="15" name="telefono" id="telefono" class="default-value" title="Tel&eacute;fono" value="Tel&eacute;fono" size="10" />
    				</td>
                    <td></td>
    				<td class="status">
    				</td>
    			</tr>
    			<tr>
    				<td style="text-align: right;padding-right:3px;">
    					Iva:
    				</td>
    				<td>
    					<input type="text" maxlength="15" name="iva" id="iva" class="default-value" title="Iva" value="" size="10" />
    				</td>
                    <td></td>
    				<td class="status">
    				</td>
    			</tr>
    		</table>
        </fieldset>
        <input type="submit" class="btn btn-primary" value="Agregar" id="Agregar" />
        </form>
    </div>

    </div>
    <div id="diveditsucursalplaceholder">
        <div id="diveditsucursal" style="display:none;">
            <form id="formeditsucursal" method="post">
                <table style="margin-left:20px;border:1px solid #999999;">
                    <tr>
                        <th class="adminheading" style="background:url(images/contact-sidebar.jpg);border:1px solid #999999;padding:7px;" colspan="3">
                    </th>
                    </tr>
                    <tr><th style="padding:5px;" class="adminth">Nombre:</th>
                    <td colspan="2" style="padding:5px;"><input type="text" name="nombre"  /></td>
                    </tr>
                    <tr><th style="padding:5px;" class="adminth">Direcci&oacute;n:</th>
                    <td colspan="2" style="padding:5px;"><input type="text" name="direccion"  />
                        <input type="hidden" name="id" /></td>
                    </tr>
                    <tr><th style="padding:5px;" class="adminth">Tel&eacute;fono:</th>
                    <td colspan="2" style="padding:5px;"><input type="text" maxlength="32" name="telefono" /></td>
                    </tr>
                </table>
            </form>
        </div>
        <div id="saveeditsucursal" class="btn btn-primary btn-mini" style="display:none;">Guardar</div>
    </div>

<script type="text/javascript">$("a[data-toggle=popover]").clickover({html:true}).click(function(e){e.preventDefault()});</script>