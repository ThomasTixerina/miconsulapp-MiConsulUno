<table><tr><td>
            <div style="overflow:auto;width:350px;">
                <table id="especialidades" class="table table-striped table-hover table-condensed table-bordered"><tr><td></td></tr>
                </table>
            </div></td><td><div id="loader" style="padding:20px;background:url('images/preloader.gif') no-repeat 100px;"><strong>Cargando...</strong></div>
            <div id="datosespecialidad" style="overflow:auto;width:550px;"></div>
            <div style="width:100%;text-align:center;"><input type="button" onclick="loadeditespecialidad();return false;" id="getcmaterialesedit" class="btn btn-primary" style="display:none;" value="Editar" /></div>
        </td>
    </tr></table>
<script type="text/javascript">
    function moverinicio(id,movimiento){



        $.post("administracion/movercplan.php", {
            id: id,
            dato: movimiento
        }, function(response){
            loadespecialidades();
        });

    }
    function getcmateriales(idespecialidad){
        $('#datosespecialidad').hide();

        $('#loader').show();
        $.post("administracion/getcplan.php", {
            id: idespecialidad
        }, function(response){
            //$('#datosdrpersonal').html(unescape(response));
            //$('#datosdrpersonal').fadeIn();
            finishAjax('datosespecialidad', escape(response));
        });
        $.post("administracion/geteditcplan.php", {
            id: idespecialidad
        }, function(response){
            //$('#datosdrpersonal').html(unescape(response));
            //$('#datosdrpersonal').fadeIn();
            finishAjax('diveditespecialidad', escape(response));
            $("#diveditespecialidad").hide();
            $("#getcmaterialesedit").show();
        });
    }
    function loadeditespecialidad(){
        var n = noty({
            text: '',
            type: 'confirmation',layout: 'center',modal:true,
            dismissQueue: true,
            template: '<div class="noty_message"><div class="noty_text notyeditespecialidad" style="width:340px;height:240px;"></div><div class="noty_close"></div></div>',
            callback: {
                onShow: function() {$("#diveditespecialidad").appendTo(".notyeditespecialidad").show();
                    var validatoreditespecialidad = $("#formeditespecialidad").validate({
                        rules: {
                            nombre: {required:true}
                        },
                        messages: {
                            nombre: {required: "Ingrese el nombre de la categoria. "}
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
                            submiteditespecialidad();
                        },
                        success: function(label) {
                            label.html(" ").addClass("checked");
                        }
                    });

                    function submiteditespecialidad() {
                        $("input").each(function(){
                            if ($(this).css("color")=="rgb(204, 204, 204)")
                                $(this).val("");
                        });
                        var dataString = $("form#formeditespecialidad").serialize();
                        //alert(dataString);return false;
                        $.ajax({
                            type: "POST",
                            url: "administracion/changecplan.php",
                            data: dataString,
                            success: function(echoval) {
                                echo = JSON.parse(echoval);
                                if (echo.type != "error") {
                                    var n = noty({
                                        text: 'Los datos de <i>' + echo.val + '</i> han sido actualizados.',
                                        type: 'success',closeWith: ['hover']
                                    });
                                    document.getElementById("formeditespecialidad").reset();
                                    $("#getcmaterialesedit").hide();
                                    $("#datosespecialidad").fadeOut();
                                    loadespecialidades();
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
                    if ($("#formeditespecialidad").valid()){
                        $("#formeditespecialidad").submit();
                        $("#diveditespecialidad").appendTo("#diveditespecialidadplaceholder").hide();
                        $noty.close();
                    }
                }

                },
                {addClass: 'btn btn-danger', text: 'Cancelar', onClick: function($noty) {
                    $noty.close();
                    $("#diveditespecialidad").appendTo("#diveditespecialidadplaceholder").hide();
                }
                }
            ]
        });
        return false;
    }
    <?php if ($_GET["id"]<>""){ echo 'getcmateriales("getcmateriales'.$_GET["id"].'");'; } ?>
    function loadespecialidades(){
        $('#especialidades').hide();
        $('#loader').show();
        $.post("administracion/getcplanes.php", {
            id: '<?php echo "."; ?>'
        }, function(response){
            setTimeout("finishAjax('especialidades', '"+escape(response)+"')", 400);
        });
        return false;
    }
    $(document).ready(function() {

        $('#loader').hide();

        loadespecialidades();
        var validator = $("#formcrearespecialidad").validate({
            rules: {
                nombre: {required: true,notdefault: "Nombre"}
            },

            messages: {
                nombre: {required: "Ingrese el nombre de categoria. ",notdefault: "Ingrese el nombre de la categoria. "}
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
            var dataString = $("form#formcrearespecialidad").serialize();
            //alert(dataString);return false;
            $.ajax({
                type: "POST",
                url: "administracion/crearcplan.php",
                data: dataString,
                success: function(echoval) {
                    echo = JSON.parse(echoval);
                    if (echo.type != "error") {
                        var n = noty({
                            text: 'La categoria <i>' + echo.val + '</i> ha sido registrada en <b><?php echo utf8_encode($_SESSION["consultorio"]); ?></b>.',
                            type: 'success',closeWith: ['hover']
                        });
                        document.getElementById("formcrearespecialidad").reset();
                        $("#divcrearespecialidad").hide(500);
                        loadespecialidades();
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
<div id="divcrearespecialidadplaceholder">
    <div id="divcrearespecialidad" style="display:none;">
        <form id="formcrearespecialidad" method="POST">
            <fieldset><legend>Agregar zona</legend>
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
                </table>
            </fieldset>
            <input type="submit" class="btn btn-primary" value="Agregar" id="Agregar" />
        </form>
    </div>

</div>
<div id="diveditespecialidadplaceholder">
    <div id="diveditespecialidad" style="display:none;">
        <form id="formeditespecialidad" method="post">
            <table style="margin-left:20px;border:1px solid #999999;">
                <tr>
                    <th class="adminheading" style="background:url(images/contact-sidebar.jpg);border:1px solid #999999;padding:7px;" colspan="3">
                    </th>
                </tr>
                <tr><th style="padding:5px;" class="adminth">Nombre:</th>
                    <td colspan="2" style="padding:5px;"><input type="text" name="nombre"  /></td>
                </tr>
            </table>
        </form>
    </div>
    <div id="saveeditespecialidad" class="btn btn-primary btn-mini" style="display:none;">Guardar</div>
</div>

<script type="text/javascript">$("a[data-toggle=popover]").clickover({html:true}).click(function(e){e.preventDefault()});</script>