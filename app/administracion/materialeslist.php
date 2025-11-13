<?php
    include ("db.php");
    $sql = mysqli_query("SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
    $row = mysql_fetch_assoc($sql);
    $practica_id = $row["practica_id"];
    if (empty($practica_id)) die();

    $sqlcat = mysqli_query("SELECT * FROM cat_materiales WHERE practica_id='$practica_id'");
    if ($sqlcat){
        $categorias = array();
        while ($rowcat = mysql_fetch_assoc($sqlcat)){
            $categorias[$rowcat["id"]] = utf8_encode($rowcat["categoria"]);
        }
    }
    
    function listcategorias(){
        global $categorias;
        echo '<select name="categoria">';
        foreach($categorias as $k=>$v){
            echo '<option value="'.$k.'">'.$v.'</option>';
        }
        echo '</select>';
    }
    function listmatdesc($tipo){ ?>
Piezas(s)
<input type="hidden" name="<?php echo $tipo; ?>" id="<?php echo $tipo; ?>" value="pieza(s)">
<!--        <select class="input-small" name="<?php echo $tipo; ?>">
            <option value="pieza(s)">pieza(s)</option>
            <option value="mL">mL</option>
            <option value="gramo(s)">gramo(s)</option>
            <option value="kilo(s)">kilo(s)</option>
            <option value="cartucho(s)">cartucho(s)</option>
            <option value="pieza(s)">pieza(s)</option>
        </select>-->
        <?php
    }
?>
<script type="text/javascript">

function loadcrearmaterial(){
    var n = noty({
		text: '',
		type: 'confirmation',layout: 'center',modal:true,
        dismissQueue: true,
        template: '<div class="noty_message"><div class="noty_text notycrearmaterial" style="width:550px;height:280px;"></div><div class="noty_close"></div></div>',
         callback: {
            onShow: function() {$("#divcrearmaterial").appendTo(".notycrearmaterial").show();},
            afterShow: function() { },
            onClose: function() {},
            afterClose: function() {}
          },
        buttons: [
            {addClass: 'btn btn-primary', text: 'Agregar', onClick: function($noty) {
    		      if ($("#formcrearmaterial").valid()){
    		          $("#formcrearmaterial").submit();
                      $("#divcrearmaterial").appendTo("#divcrearmaterialplaceholder").hide();
        		      $noty.close();
                    }
		      }
		    },
		    {addClass: 'btn', text: 'Cancelar', onClick: function($noty) {
                    document.getElementById("formcrearmaterial").reset();
                    $noty.close();
                    $("#divcrearmaterial").appendTo("#divcrearmaterialplaceholder").hide();
	    	  }
		    }
		    ]
	});  
    return false;
}
function loadmodificarmaterial(material_id,material,unidad_compra,unidad_trabajo,precio,categoria,unidad_compra_desc){
    var n = noty({
		text: '',
		type: 'confirmation',layout: 'center',modal:true,
        dismissQueue: true,
        template: '<div class="noty_message"><div class="noty_text notymodificarmaterial" style="width:550px;height:280px;"></div><div class="noty_close"></div></div>',
         callback: {
            onShow: function() {$("#divmodificarmaterial").appendTo(".notymodificarmaterial").show();
                $("#formmodificarmaterial input[name=material_id]").attr("value",material_id);
                $("#formmodificarmaterial input[name=material]").attr("value",material);
                $("#formmodificarmaterial input[name=unidad_compra]").attr("value",unidad_compra);
                $("#formmodificarmaterial input[name=unidad_trabajo]").attr("value",unidad_trabajo);
                $("#formmodificarmaterial input[name=precio]").attr("value",precio);
                $("#formmodificarmaterial option[value='"+categoria+"']").attr("selected","selected");
                $("#formmodificarmaterial option[value='"+unidad_compra_desc+"']").attr("selected","selected");
            },
            afterShow: function() { },
            onClose: function() {},
            afterClose: function() {}
          },
        buttons: [
            {addClass: 'btn btn-primary', text: 'Modificar', onClick: function($noty) {
                    if ($("#formmodificarmaterial").valid()){
                        $("#formmodificarmaterial").submit();
                        $("#divmodificarmaterial").appendTo("#divmodificarmaterialplaceholder").hide();
                        $.post("administracion/infomateriales.php", {
                            material: material_id
                        }, function(response){
                                setTimeout("finishAjax('infomateriales', '"+escape(response)+"')", 100);
                        });
                        $noty.close();
                    }
		      }
		    },
		    {addClass: 'btn', text: 'Cancelar', onClick: function($noty) {
                    document.getElementById("formmodificarmaterial").reset();
                    $noty.close();
                    $("#divmodificarmaterial").appendTo("#divmodificarmaterialplaceholder").hide();
	    	  }
		    }
		    ]
	});  
    return false;
}
function borrarmaterial(material_id,material) {
	$.ajax({
		type: "POST",
		url: "administracion/borrarmaterial.php",
		data: "material_id="+material_id+"&material="+material,
		success: function(echoval) {
			if (echoval != "") {
				var n = noty({
					text: 'El material <i>' + echoval + '</i> ha sido eliminado.',
					type: 'success',closeWith: ['hover']
				});
                
                $('#materiales').hide();
                //$('#loader').show();
                $.post("administracion/getmateriales.php", {
                        id: '<?php echo "."; ?>'
                }, function(response){
                        setTimeout("finishAjax('materiales', '"+escape(response)+"')", 400);
                });                
                $("#infomateriales").html("  - Selecciona un material para ver su informaci&oacute;n.");                         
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

$(document).ready(function() {
    //$('#loader').hide();
    function loadmateriales(){
            $('#materiales').hide();
            //$('#loader').show();
            $.post("administracion/getmateriales.php", {
                    id: '<?php echo "."; ?>'
            }, function(response){
                    setTimeout("finishAjax('materiales', '"+escape(response)+"')", 400);
            });
            return false;
    }
    loadmateriales();
	var validator = $("#formcrearmaterial").validate({
		rules: {
			material: {required: true},
			categoria: {required: true}/*,
			unidad_trabajo: {required: true,number: true},
			unidad_trabajo_desc: {required: true},
			unidad_compra: {required: true,number: true},
			unidad_compra_desc: {required: true} */
		},
		messages: {
			material: {required: " Introduzca el nombre del material."},
			categoria: {required: " Seleccione la categor&iacute;a del material."}/*,
			unidad_trabajo: {required: " Introduzca la unidad de trabajo. Es la cantidad de servicios que rinde cada unidad de compra (i.e. 15 resinas por jeringa de 4.5 gramos))",
				number: " S&oacute;lo n&uacute;meros"},
			unidad_trabajo_desc: {required: " Seleccione la unidad de medici&oacute;n del material."},
			unidad_compra: {required: " Introduzca la unidad de compra. Es la cantidad del material que vende el dep&oacute;sito en una caja, jeringa, bolsa, etc.",
				number: " S&oacute;lo n&uacute;meros"},
			unidad_compra_desc: {required: " Seleccione la unidad de medici&oacute;n del material."}*/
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
		var dataString = $("form#formcrearmaterial").serialize();
		//alert(dataString);return false;
		$.ajax({
			type: "POST",
			url: "administracion/crearmaterial.php",
			data: dataString,
			success: function(echoval) {
				if (echoval != "") {
					var n = noty({
						text: '<i>' + echoval + '</i> ha sido agregado a la lista de materiales de <b><?php echo utf8_encode($_SESSION["consultorio"]); ?></b>.',
						type: 'success',closeWith: ['hover']
					});
					document.getElementById("formcrearmaterial").reset();
                    $("#divcrearmaterial").hide(500);
                    loadmateriales();                           
				} else {
					var n = noty({
						text: 'Hubo un error con el registro. Por favor intente de nuevo.',
						type: 'error',closeWith: ['hover']
					});
				}
			}
		});
		return false;

	}
    
    var validatormodificarmaterial = $("#formmodificarmaterial").validate({
		rules: {
			material: {required: true},
			categoria: {required: true}/*,
			unidad_trabajo: {required: true,number: true},
			unidad_trabajo_desc: {required: true},
			unidad_compra: {required: true,number: true},
			unidad_compra_desc: {required: true} */
		},
		messages: {
			material: {required: " Introduzca el nombre del material."},
			categoria: {required: " Seleccione la categor&iacute;a del material."}/*,
			unidad_trabajo: {required: " Introduzca la unidad de trabajo. Es la cantidad de servicios que rinde cada unidad de compra (i.e. 15 resinas por jeringa de 4.5 gramos))",
				number: " S&oacute;lo n&uacute;meros"},
			unidad_trabajo_desc: {required: " Seleccione la unidad de medici&oacute;n del material."},
			unidad_compra: {required: " Introduzca la unidad de compra. Es la cantidad del material que vende el dep&oacute;sito en una caja, jeringa, bolsa, etc.",
				number: " S&oacute;lo n&uacute;meros"},
			unidad_compra_desc: {required: " Seleccione la unidad de medici&oacute;n del material."}*/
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
			submitmodificarmaterial();
		},
		success: function(label) {
			label.html(" ").addClass("checked");
		}
	});

	function submitmodificarmaterial() {
        $("input").each(function(){
            if ($(this).css("color")=="rgb(204, 204, 204)")
                $(this).val("");
        });
		var dataString = $("form#formmodificarmaterial").serialize();
		//alert(dataString);return false;
		$.ajax({
			type: "POST",
			url: "administracion/crearmodificarmaterial.php",
			data: dataString,
			success: function(echoval) {
				if (echoval != "") {
					var n = noty({
						text: '<i>' + echoval + '</i> ha sido actualizado en la lista de materiales de <b><?php echo utf8_encode($_SESSION["consultorio"]); ?></b>.',
						type: 'success',closeWith: ['hover']
					});
					document.getElementById("formmodificarmaterial").reset();
                    $("#divmodificarmaterial").hide(500);
                    loadmateriales();                           
				} else {
					var n = noty({
						text: 'Hubo un error con la actualizaci&oacute;n. Por favor intente de nuevo.',
						type: 'error',closeWith: ['hover']
					});
				}
			}
		});
		return false;

	}
});
	</script>
 <div id="divcrearmaterialplaceholder">
    <div id="divcrearmaterial" style="display:none;">
        <form id="formcrearmaterial" method="POST" action="index.php">
            <table>
                <tr><th style="font-size:1.2em;padding:10px;" colspan="3">Agregar material</th></tr>
    			<tr>
    				<td style="width:200px;text-align: right;padding-right:3px;" class="label">
    					<label id="lmaterial" for="material">
    						Nombre del material:
    					</label>
    				</td>
    				<td class="field">
    					<input type="text" maxlength="64" name="material" id="material" size="50" />
    				</td>
    				<td class="status">
    				</td>
    			</tr>
				<tr>
					<td style="text-align: right;padding-right:3px;" class="label">
						<label id="lcategoria" for="categoria">
							Categor&iacute;a:
						</label>
					</td>
					<td class="field">
						<?php listcategorias(); ?>
					</td>
					<td class="status">
					</td>
				</tr>
    			<tr>
    				<td style="text-align: right;padding-right:3px;" class="label">
    					<label id="lunidad_compra" for="unidad_compra">
    						Unidad de compra:
    					</label>
    				</td>
    				<td class="field">
    					<input type="text" class="input-mini" maxlength="4" name="unidad_compra" id="unidad_compra" size="3" />
    					<?php listmatdesc("unidad_compra_desc"); ?>
    				</td>
    				<td class="status">
    				</td><td>
                        <a href="#" data-toggle="popover" title="" data-placement="left" data-content="La <i>unidad de compra</i> 
                        es la cantidad de material m&iacute;nima que se obtiene del proveedor.<br /><br />
                        <b>Ejemplo:</b> 1 caja con <i>50 cartuchos</i> de anest&eacute;sico.<br />
                        La <i>unidad de compra</i> es 50 porque eso es lo que vende el proveedor, es decir, no se pueden comprar medias cajas.
                        <br>" data-title="Unidad de compra<a href='#' class='f_right' data-toggle='button' data-dismiss='clickover'><i class='icon-remove'></i></a>"><div><i class="icon-question-sign"></i></div></a>
                    </td>
    			</tr>
    			<tr>
    				<td style="text-align: right;padding-right:3px;" class="label">
    					<label id="lunidad_trabajo" for="unidad_trabajo">
    						Rendimiento por unidad de compra:
    					</label>
    				</td>
    				<td class="field input-append">
    					<input type="text" class="input-mini" maxlength="4" name="unidad_trabajo" id="unidad_trabajo" size="3" />
    					<?php //listmatdesc("unidad_trabajo_desc"); ?>
                        <span class="add-on">servicio(s)</span>
    				</td>
    				<td class="status">
    				</td><td>
                        <a href="#" data-toggle="popover" title="" data-placement="left" data-content="El <i>rendimiento por unidad de compra</i> 
                        es la cantidad de servicios que se pueden hacer con una unidad de compra.<br /><br />
                        <b>Ejemplo:</b> 1 caja con 50 cartuchos de anest&eacute;sico <i>rinde 25 servicios</i> en promedio (2 cartuchos por paciente).
                        <br>" data-title="Rendimiento por unidad de compra<a href='#' class='f_right' data-toggle='button' data-dismiss='clickover'><i class='icon-remove'></i></a>"><div><i class="icon-question-sign"></i></div></a>
                    </td>
    			</tr>
    			<tr>
    				<td style="text-align: right;padding-right:3px;" class="label">
    					<label id="lprecio" for="precio">
    						Precio de compra:
    					</label>
    				</td>
    				<td class="field input-prepend">
    					<span class="add-on">$</span><input type="text" class="input-mini" maxlength="32" name="precio" id="precio" size="5" />
    				</td>
    				<td class="status">
    				</td><td>
                        <a href="#" data-toggle="popover" title="" data-placement="left"
                        data-content="El <i>precio</i> es de la <i>unidad de compra</i>.<br /><br />
                        <b>Ejemplo:</b> 1 caja con 50 cartuchos de anest&eacute;sico <i>cuesta $100.00</i>."
                        data-title="Precio<a href='#' class='f_right' data-toggle='button' data-dismiss='clickover'><i class='icon-remove'></i></a>"><div><i class="icon-question-sign"></i></div></a>
                    </td>
    			</tr>
    		</table>
        </form>
    </div>
 </div>
 
 <div id="divmodificarmaterialplaceholder">
    <div id="divmodificarmaterial" style="display:none;">
        <form id="formmodificarmaterial" method="POST" action="index.php">
            <table>
                <tr><th style="font-size:1.2em;padding:10px;" colspan="4">Modificar material</th></tr>
    			<tr>
    				<td style="width:200px;text-align: right;padding-right:3px;" class="label">
    					<label id="lmodmaterial" for="modmaterial">
    						Nombre del material:
    					</label>
    				</td>
    				<td class="field">
    					<input type="text" maxlength="64" name="material" id="modmaterial" size="50" />
    				</td>
    				<td class="status">
    				</td><td></td>
    			</tr>
				<tr>
					<td style="text-align: right;padding-right:3px;" class="label">
						<label id="lmodcategoria" for="modcategoria">
							Categor&iacute;a:
						</label>
					</td>
					<td class="field">
						<?php listcategorias(); ?>
					</td>
					<td class="status">
					</td><td></td>
				</tr>
    			<tr>
    				<td style="text-align: right;padding-right:3px;" class="label">
    					<label id="lmodunidad_compra" for="modunidad_compra">
    						Unidad de compra:
    					</label>
    				</td>
    				<td class="field">
    					<input type="text" class="input-mini" maxlength="4" name="unidad_compra" id="modunidad_compra" size="3" />
    					<?php listmatdesc("unidad_compra_desc"); ?>
    				</td>
    				<td class="status">
    				</td><td>
                        <a href="#" data-toggle="popover" title="" data-placement="left" data-content="La <i>unidad de compra</i> 
                        es la cantidad de material m&iacute;nima que se obtiene del proveedor.<br /><br />
                        <b>Ejemplo:</b> 1 caja con <i>50 cartuchos</i> de anest&eacute;sico.<br />
                        La <i>unidad de compra</i> es 50 porque eso es lo que vende el proveedor, es decir, no se pueden comprar medias cajas.
                        <br>" data-title="Unidad de compra<a href='#' class='f_right' data-toggle='button' data-dismiss='clickover'><i class='icon-remove'></i></a>"><div><i class="icon-question-sign"></i></div></a>
                    </td>
    			</tr>
    			<tr>
    				<td style="text-align: right;padding-right:3px;" class="label">
    					<label id="lmodunidad_trabajo" for="modunidad_trabajo">
    						Rendimiento por unidad de compra:
    					</label>
    				</td>
    				<td class="field input-append">
    					<input type="text" class="input-mini" maxlength="4" name="unidad_trabajo" id="unidad_trabajo" size="3" />
                        <span class="add-on">servicio(s)</span>
    				</td>
    				<td class="status">
    				</td><td>
                        <a href="#" data-toggle="popover" title="" data-placement="left" data-content="El <i>rendimiento por unidad de compra</i> 
                        es la cantidad de servicios que se pueden hacer con una unidad de compra.<br /><br />
                        <b>Ejemplo:</b> 1 caja con 50 cartuchos de anest&eacute;sico <i>rinde 25 servicios</i> en promedio (2 cartuchos por paciente).
                        <br>" data-title="Rendimiento por unidad de compra<a href='#' class='f_right' data-toggle='button' data-dismiss='clickover'><i class='icon-remove'></i></a>"><div><i class="icon-question-sign"></i></div></a>
                    </td>
    			</tr>
    			<tr>
    				<td style="text-align: right;padding-right:3px;" class="label">
    					<label id="lmodprecio" for="modprecio">
    						Precio de compra:
    					</label>
    				</td>
    				<td class="field input-prepend">
    					<span class="add-on">$</span><input type="text" class="input-mini" maxlength="32" name="precio" id="modprecio" size="5" />
                        <input type="hidden" name="material_id" value="" />
    				</td>
    				<td class="status">
    				</td><td>
                        <a href="#" data-toggle="popover" title="" data-placement="left"
                        data-content="El <i>precio</i> es de la <i>unidad de compra</i>.<br /><br />
                        <b>Ejemplo:</b> 1 caja con 50 cartuchos de anest&eacute;sico <i>cuesta $100.00</i>."
                        data-title="Precio<a href='#' class='f_right' data-toggle='button' data-dismiss='clickover'><i class='icon-remove'></i></a>"><div><i class="icon-question-sign"></i></div></a>
                    </td>
    			</tr>
    		</table>
        </form>
    </div>
 </div>
<script type="text/javascript">$("a[data-toggle=popover]").clickover({html:true}).click(function(e){e.preventDefault()});</script>