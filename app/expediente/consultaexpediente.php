<?php
defined('_JEXEC') or die;
if ($_GET["id"]<>""){
    ?>
    <script type="text/javascript">
    $(document).ready(function() {
        //$("body").queryLoader2({percentage:true, backgroundColor:"#336699"});
        $('.edit').editable('expediente/update.php?expediente_id=<?php echo $_GET["id"]; ?>', {style:'inherit',indicator:'Actualizando...',tooltip:'Click para actualizar...',onblur:'submit'});

        $('.editf').editable(
            'expediente/update.php?expediente_id=<?php echo $_GET["id"]; ?>',
            {
                type      : "masked",
                mask      : "9999/99/99",
                style:'inherit',
                indicator:'Actualizando...',
                tooltip:'A&nacute;o/mes/dia',
                onblur:'submit'});

        $('#editc').editable( 'echo.php', // POST URL to send edited content
                     { indicator : 'prueba', // options for jeditable 
                       event: 'click'      // check jeditable.js for more options
                     },
                    { url: "expedientes/colonias.php", //url form where autocomplete options will be extracted
                       minChars: 1, // check autocomplete.js for more options
                       selectOnly: 1,
                       inputSeparator:';' // a new option of inputSeparator was introduced. 
                      }
                    );
        
        
        
        $('.edit_area').editable('expediente/update.php?expediente_id=<?php echo $_GET["id"]; ?>', {type:'textarea',indicator:'Actualizando...',tooltip:'Click para actualizar...',submit:'OK',cancel:'X',
    data: function(value, settings) {
      /* Convert <br> to newline. */
      var retval = value.replace(/<br[\s\/]?>/gi, '');
      return retval;
    }});
    });
    </script>
    
<?php
    include("db.php");
    $id = htmlspecialchars_decode($_GET['id']);
    $sql = mysqli_query("SELECT cargo,practica_id FROM users WHERE username='".$_SESSION["username"]."' AND password='".$_SESSION["password"]."'") or die();
    $row = mysql_fetch_assoc($sql);
    $practica_id = $row["practica_id"];
    $cargo_id = $row["cargo"];
    if (empty($practica_id)) die();
    if ($sql){
        $sql = mysqli_query("SELECT * FROM ospos_expedientes WHERE id='$id' AND practica_id='$practica_id'");
        $row = mysql_fetch_assoc($sql);
        $nombrepaciente = htmlentities($row["apellidop"]).' '.htmlentities($row["apellidom"]).', '.htmlentities($row["nombre"]);
        $expcreado = date("j \d\e M, Y (g:ia)",strtotime(htmlentities($row["fecha"])));
    }
    if (mysql_num_rows($sql)<=0) die("Paciente no encontrado.");
?>
    <span style="font-size:1.2em;">
        <table>
        <tr><th style="padding:5px;">Paciente: </th>
        <td style="padding:5px;"><?php echo $nombrepaciente; ?></td>
        <td style="padding:5px;padding-left:10px;">| Exp. creado: &nbsp; <?php echo $expcreado; ?></td>
        <td><a href="expediente/descarga.php?a=paciente&id=<?php echo $id; ?>" title="PDF" target="blank"><div style="margin:auto;" class="btn btn-success">PDF</div></a>&nbsp;&nbsp;
        <a href="?a=agenda&hacercita=<?php echo $id; ?>" title="Agendar cita"><div style="margin:auto;" class="btn btn-primary">Agendar Cita</div></a></td></tr></table>
    </span>
    <div id="menuconsulta" class="miconsulnav">
      <ul>
        <li class="currnav"><a class="ir_datos_p" href="#">Datos del paciente</a></li>
        <?php if ($cargo_id<>"3"){ ?>
        <li><a class="ir_exa_m" href="#">Examinaci&oacute;n m&eacute;dica</a></li>
        <li><a class="ir_exa_d" href="#">Examinaci&oacute;n dental</a></li>
        <li><a class="ir_diag" href="#">Diagn&oacute;stico</a></li>
        <?php }?>
        <li><a class="ir_plan" href="#">Plan de tratamiento</a></li>
        <li><a class="ir_evol" href="#">Evoluci&oacute;n</a></li>
        <li><a class="ir_historial" href="#">Historial de Modificaciones</a></li>
      </ul>
    </div>
    <br />&nbsp;<br />
    
    <div id="datos_p">
        <fieldset id="fsdatospersonales"><legend>Datos Personales del Paciente</legend>
            <table class="expediente table-hover table-striped" style="width: 70%;">
                <tr><th style="text-align: right;padding:3px;padding-right:8px;width:35%">Nombre:</th>
                    <td class="edit" id="nombre"><?php echo htmlentities($row["nombre"]); ?></td></tr>
                <tr><th style="text-align: right;padding:3px;padding-right:8px;">Apellido paterno:</th>
                    <td class="edit" id="apellidop"><?php echo htmlentities($row["apellidop"]); ?></td></tr>
                <tr><th style="text-align: right;padding:3px;padding-right:8px;">Apellido materno:</th>
                    <td class="edit" id="apellidom"><?php echo htmlentities($row["apellidom"]); ?></td></tr>


                <tr><th style="text-align: right;padding:3px;padding-right:8px;">Email:</th>
                    <td class="edit" id="email"><?php echo htmlentities($row["email"]); ?></td></tr>
                <tr><th style="text-align: right;padding:3px;padding-right:8px;">Calle:</th>
                    <td class="edit" id="direccion"><?php echo htmlentities($row["direccion"]); ?></td></tr>
                <tr><th style="text-align: right;padding:3px;padding-right:8px;">Colonia:</th>
                    <td class="editc" id="colonia"><?php echo htmlentities($row["colonia"]); ?><a href="expediente/test.php?a=expediente&t=colonia&id=<?php echo $id ?>&KeepThis=true&TB_iframe=true" title="Cambiar Colonia" class="thickbox">Cambiar colonia</a></td></tr>
                <tr><th style="text-align: right;padding:3px;padding-right:8px;">Municipio:</th>
                    <td  id="municipio"><?php echo htmlentities($row["municipio"]); ?></td></tr>
                <tr><th style="text-align: right;padding:3px;padding-right:8px;">Estado:</th>
                    <td  id="estado"><?php echo htmlentities($row["estado"]); ?></td></tr>
                <tr><th style="text-align: right;padding:3px;padding-right:8px;">Codigo postal:</th>
                    <td  id="cp"><?php echo htmlentities($row["cp"]); ?></td></tr>


                <tr><th style="text-align: right;padding:3px;padding-right:8px;">Tel&eacute;fono:</th>
                    <td class="edit" id="telefono"><?php echo htmlentities($row["telefono"]); ?></td></tr>
                <tr><th style="text-align: right;padding:3px;padding-right:8px;">Celular:</th>
                    <td class="edit" id="celular"><?php echo htmlentities($row["celular"]); ?></td></tr>
                <tr><th style="text-align: right;padding:3px;padding-right:8px;">Tel&eacute;fono alt.<br />(trabajo, oficina, etc.):</th>
                    <td class="edit" id="telefono2"><?php echo htmlentities($row["telefono2"]); ?></td></tr>
                <tr><th style="text-align: right;padding:3px;padding-right:8px;">Ocupaci&oacute;n:</th>
                    <td class="edit" id="ocupacion"><?php echo htmlentities($row["ocupacion"]); ?></td></tr>
                <tr><th style="text-align: right;padding:3px;padding-right:8px;">Fecha de nacimiento:</th>
                    <td class="editf" id="nacimiento"><?php echo htmlentities($row["nacimiento"]); ?></td><tr>
                <tr><th style="text-align: right;padding:3px;padding-right:8px;">G&eacute;nero:</th>
                    <td><?php echo htmlentities($row["genero"]); ?></td></tr>
                <tr><th style="text-align: right;padding:3px;padding-right:8px;">Estado civil:</th>
                    <td class="edit" id="marital"><?php echo htmlentities($row["marital"]); ?></td></tr>
                <tr><th style="text-align: right;padding:3px;padding-right:8px;">Peso (<a href="http://dentadose.com" target="_blank">DentaDose</a>):</th>
                    <td class="edit" id="peso"><?php echo htmlentities($row["peso"]); ?></td></tr>
                <tr><th style="text-align: right;padding:3px;padding-right:8px;">Estatura:</th>
                    <td class="edit" id="estatura"><?php echo htmlentities($row["estatura"]); ?></td></tr>
                <tr><th style="text-align: right;padding:3px;padding-right:8px;">Referido por:</th>
                    <td class="edit" id="ref_nombre"><?php echo htmlentities($row["ref_nombre"]); ?></td></tr>
                <tr><th style="text-align: right;padding:3px;padding-right:8px;">Tele&eacute;fono de referidor:</th>
                    <td class="edit" id="ref_telefono"><?php echo htmlentities($row["ref_telefono"]); ?></td></tr>
                <tr><th style="text-align: right;padding:3px;padding-right:8px;">Nombre de familiar o<br />contacto de emergencia:</th>
                    <td class="edit" id="familiar_nombre"><?php echo htmlentities($row["familiar_nombre"]); ?></td></tr>
                <tr><th style="text-align: right;padding:3px;padding-right:8px;">Tel&eacute;fono de contacto de emergencia:</th>
                    <td class="edit" id="familiar_telefono"><?php echo htmlentities($row["familiar_telefono"]); ?></td></tr>
                <tr><th style="text-align: right;padding:3px;padding-right:8px;">Parentezco del contacto de emergencia:</th>
                    <td class="edit" id="familiar_parentezco"><?php echo htmlentities($row["familiar_parentezco"]); ?></td></tr>
                <tr><th style="text-align: right;padding:3px;padding-right:8px;">Motivo de consulta:</th>
                    <td class="edit_area" id="motivo_consulta"><?php echo htmlentities($row["motivo_consulta"]); ?></td></tr>
                <tr><th style="text-align: right;padding:3px;padding-right:8px;">Padecimiento actual:</th>
                    <td class="edit_area" id="padecimiento_actual"><?php echo htmlentities($row["padecimiento_actual"]); ?></td></tr>
            </table>
        </fieldset>
    </div>
    <div id="exa_m" style="display: none;">
        <fieldset style="width: 650px;"><legend>Examinaci&oacute;n M&eacute;dica</legend>
                <br />
            <fieldset style="margin-left:20px;"><legend class="legendsmaller">Signos Vitales</legend>
                <table class="expediente table-hover table-striped" style=" margin-left:20px;">
                    <tr><td style="text-align: right;padding-right:8px;">Presi&oacute;n arterial:</td>
                        <td class="edit" id="presion"><?php echo htmlentities($row["presion"]); ?></td>
                        <td style="text-align: right;padding-right:8px;">Frecuencia cardiaca:</td>
                        <td class="edit" id="frecuencia_c"><?php echo htmlentities($row["frecuencia_c"]); ?></td>
                    </tr>
                    <tr><td style="text-align: right;padding-right:8px;">Temperatura:</td>
                        <td class="edit" id="temperatura"><?php echo htmlentities($row["temperatura"]); ?></td>
                        <td style="text-align: right;padding-right:8px;">Frecuencia respiratoria:</td>
                        <td class="edit" id="frecuencia_r"><?php echo htmlentities($row["frecuencia_r"]); ?></td>
                    </tr>
                </table>
            </fieldset>
            <fieldset style=" margin-left:20px;"><legend class="legendsmaller">Antecedentes</legend>
                <table class="expediente" style=" margin-left:20px;">
                    <tr><td style="text-align: right;padding-right:8px;">Personales patol&oacute;gicos:</td>
                        <td class="edit_area" id="antec_personales_pato"><?php echo htmlentities($row["antec_personales_pato"]); ?></td></tr>
                    <tr><td style="text-align: right;padding-right:8px;">Personales no patol&oacute;gicos:</td>
                        <td class="edit_area" id="antec_personales_no_pato"><?php echo htmlentities($row["antec_personales_no_pato"]); ?></td></tr>
                    <tr><td style="text-align: right;padding-right:8px;">Familiares:</td>
                        <td class="edit_area" id="antec_familiares"><?php echo htmlentities($row["antec_familiares"]); ?></td></tr>
                    <tr><td style="text-align: right;padding-right:8px;">Gineco-obst&eacute;tricos:</td>
                        <td class="edit_area" id="antec_gine"><?php echo htmlentities($row["antec_gine"]); ?></td></tr>
                </table>
            </fieldset>
            <fieldset style=" margin-left:20px;"><legend class="legendsmaller">Exploraci&oacute;n por aparatos y sistemas</legend>
                <table class="expediente table-hover table-striped" style=" margin-left:20px;">
                    <tr><td>Constituci&oacute;n: </td>
                        <td class="edit_area" id="constitucion"><?php echo htmlentities($row["constitucion"]); ?></td></tr>
                    <tr><td>Piel:           </td>
                        <td class="edit_area" id="piel"><?php echo htmlentities($row["piel"]); ?></td></tr>
                    <tr><td>Cabeza:         </td>
                        <td class="edit_area" id="cabeza"><?php echo htmlentities($row["cabeza"]); ?></td></tr>
                    <tr><td>Ojos:           </td>
                        <td class="edit_area" id="ojos"><?php echo htmlentities($row["ojos"]); ?></td></tr>
                    <tr><td>Auditivo:          </td>
                        <td class="edit_area" id="auditivo"><?php echo htmlentities($row["auditivo"]); ?></td></tr>
                    <tr><td>Respiratorio:   </td>
                        <td class="edit_area" id="respiratorio"><?php echo htmlentities($row["respiratorio"]); ?></td></tr>
                    <tr><td>Cardiovascular: </td>
                        <td class="edit_area" id="cardiovascular"><?php echo htmlentities($row["cardiovascular"]); ?></td></tr>
                    <tr><td>Linf&aacute;tico:      </td>
                        <td class="edit_area" id="linfatico"><?php echo htmlentities($row["linfatico"]); ?></td></tr>
                    <tr><td>Renal:      </td>
                        <td class="edit_area" id="renal"><?php echo htmlentities($row["renal"]); ?></td></tr>
                    <tr><td>Gastrointestinal: </td>
                        <td class="edit_area" id="gastrointestinal"><?php echo htmlentities($row["gastrointestinal"]); ?></td></tr>
                    <tr><td>Genitourinario: </td>
                        <td class="edit_area" id="genitourinario"><?php echo htmlentities($row["genitourinario"]); ?></td></tr>
                    <tr><td>Musculoesquel&eacute;tico: </td>
                        <td class="edit_area" id="musculoesqueletico"><?php echo htmlentities($row["musuloesqueletico"]); ?></td></tr>
                    <tr><td>End&oacute;crino:      </td>
                        <td class="edit_area" id="endocrino"><?php echo htmlentities($row["endocrino"]); ?></td></tr>
                    <tr><td>Nervioso:       </td>
                        <td class="edit_area" id="nervioso"><?php echo htmlentities($row["nervioso"]); ?></td></tr>
                </table>
            </fieldset>
        </fieldset>
    </div>
    <div id="exa_d" style="display: none;">
        <form id="updateodontograma">
        <?php
        require_once("expediente/odontograma.php");
        ?>
        <br />
        <input class="btn btn-primary" type="submit" style="width:250px;margin-left:20%;" id="btnupdateodontograma" value="Actualizar odontograma"/></form>
        <script type="text/javascript">
            function updateodontograma(){
                $("#btnupdateodontograma").attr("disabled","disabled").val("Actualizando...");
                var opacities = "";
                $("img[style]").each(function(index) {
                    if(($(this).attr('class')=="caries" || 
                            $(this).attr('class')=="restauraciones" || 
                            $(this).attr('class')=="coronas" || 
                            $(this).attr('class')=="ausencias" || 
                            $(this).attr('class')=="notas") && $(this).css('opacity')=="1"){
                        if ($(this).attr('class')=="notas"){
                            opacities = opacities+$(this).attr('id')+"|"+$("#n"+this.id.substr(1,2)+"aus").prop("notas")+",";
                            //alert($("#n"+this.id.substr(1,2)+"aus").prop("notas"));
                        }else{
                            opacities = opacities+$(this).attr('id')+",";
                        }
                    }
                });
                $("input#odontogramainput").val(opacities);
                $.post("expediente/update.php?expediente_id=<?php echo $_GET["id"]; ?>",{id:"odontograma",value:$("#odontogramainput").val()}).done(function(){
                    setTimeout(function(){
                        $("#btnupdateodontograma").removeAttr("disabled").addClass("btn-success").removeClass("btn-primary").val("Odontograma actualizado");
                        setTimeout(function(){
                            $("#btnupdateodontograma").addClass("btn-primary").removeClass("btn-success").val("Actualizar odontograma");
                        },1000);
                    },2000);
                });
            }
        $("#updateodontograma").submit(function(){
            updateodontograma();
            return false;
        });
        </script>
    </div>
    <div id="diag" style="display: none;">
        <fieldset style="width: 650px;"><legend>Diagn&oacute;stico</legend>
                <br />
                <table class="expediente table-hover table-striped" style=" margin-left:20px;">
                    <tr>
                        <td style="width:650px;height:200px;"class="edit_area" id="diagnostico"><?php echo str_replace("\n", "<br>\n",htmlentities($row["diagnostico"])); ?></td>
                    </tr>
                </table>
            
        </fieldset>
    </div>
    <div id="plan" style="display: none;">
        <?php
        require_once("expediente/plandetx.php");
        ?>
    </div>
    <div id="evol" style="display: none;">
        <?php
        require_once("expediente/evolucion.php");
        ?>
    </div>
    <div id="historial" style="display: none;">
        <?php
        require_once("expediente/historial.php");
        ?>
    </div>
    <?php
    
} else {
?>
<script type="text/javascript">
var timeout;
var delay = 500;
var isLoading = false;
function reloadSearch(searchTerm) {
    if (!isLoading) {
        //var searchTerm = $("#buscarpaciente").val();
        timeout = setTimeout(function() {
            if (searchTerm!=""){
                isLoading = true;
                $('#listapacientes').hide();
                $('#loader').show();
                $.post("expediente/buscarpaciente.php", {
                        apellido: searchTerm
                }, function(response){
                        setTimeout("finishAjax('listapacientes', '"+escape(response)+"')", 400);
                });
                setTimeout(function() { isLoading = false; }, 1000);
                return false;
            }
        }, delay);

    }
}
$(document).ready(function() {
    $('#loader').hide();
    $(function(){
        $('#buscarpaciente').keyup(function(){
            if (timeout) {
                 clearTimeout(timeout);   
            }
            reloadSearch($("#buscarpaciente").val());
        });
    });
    $("#buscartodos").click(function(){
        reloadSearch('%');
        return false;
    })
});
function finishAjax(id, response){
    $('#loader').hide();
    $('#'+id).html(unescape(response));
    $('#'+id).fadeIn();
}
</script>

<div style="text-align: center;">Busca un paciente:<br /><input type="text" id="buscarpaciente" /><br />
<a href="#" id="buscartodos">Listar todos</a></div>
<br />
<div id="loader" style="padding:20px;background:url('images/preloader.gif') no-repeat 100px;"><strong>Cargando...</strong></div>
<table style="display:none;width:90%;margin:auto;" class="table-bordered table table-hover" id="listapacientes">
<tr><td></td></tr>
</table>

<?php } ?>