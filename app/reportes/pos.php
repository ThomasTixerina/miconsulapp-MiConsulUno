<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 12/9/14
 * Time: 9:58 PM
 */
//error_reporting(-1);
include("../db.php");
include("../codigos.php");

$pos = $_REQUEST['pos'];
$acciones = (isset($_GET['accion']) ? $_GET['accion'] : '');


$sql = mysqli_query("SELECT practica_id,cargo,id FROM users WHERE username = '" . $_SESSION["username"] . "' AND  password = '" . $_SESSION["password"] . "'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];
$cargo = $row["cargo"];
$id_usuario = $row["id"];

if ($practica_id == '') {
    die('Favor de ingresar nuevamente al sistema');
}

switch ($acciones) {
    case '':
    {

        $sql = mysqli_query("SELECT `sale_time`, `customer_id`, `employee_id`, `dr_id`, `sucursal_id`, `comment`,
`sale_id`, `practica_id`, `payment_type`, `status`,
`cancela_usuario`, `cancela_comentario`, `cancela_fecha`
FROM `ospos_sales` where sale_id='$pos'");
        $row = mysql_fetch_array($sql);
        $fecha = $row[0];
        $cliente = $row[1];
        $empleado = $row[2];
        $dr = $row[3];
        $sucursal = $row[4];
        $comentarios = $row[5];
        $status = $row[9];
        $c_usuario = $row[10];
        $c_comentario = $row[11];
        $c_fecha = $row[12];

        if ($status == 2) {
            $sql = mysqli_query("SELECT  CONCAT( `nombre`,' ', `apellidop`, ' ',`apellidom`)   AS nombrecompleto FROM `users` where id='$c_usuario'");
            $row = mysql_fetch_array($sql);
            $tc_usuario = $row[0];
        } else {
            $tc_usuario = '';

        }


        $sql = mysqli_query("SELECT CONCAT( `nombre`,' ', `apellidop`,' ', `apellidom`) AS nombrecompleto FROM `ospos_expedientes` where id='$cliente'");
        $row = mysql_fetch_array($sql);
        $tcliente = $row[0];
        $sql = mysqli_query("SELECT  CONCAT( `nombre`,' ', `apellidop`, ' ',`apellidom`)   AS nombrecompleto FROM `users` where id='$empleado'");
        $row = mysql_fetch_array($sql);
        $templeado = $row[0];
        $sql = mysqli_query("SELECT  CONCAT( `nombre`, ' ',`apellidop`,' ', `apellidom`)   AS nombrecompleto FROM `users` where id='$dr'");
        $row = mysql_fetch_array($sql);
        $tdr = $row[0];
        $sql = mysqli_query("SELECT nombre FROM ospos_sucursales WHERE id='$sucursal'");
        $row = mysql_fetch_array($sql);
        $tsucursal = $row[0];

            include("partes/header.php");
            ?>
            <div id="content_area_wrapper">
                <div id="content_area">
                    <div id="edit_sale_wrapper">
                        <h1>Editar Venta POS <?php echo $pos; ?></h1>
                        <table width="100%" style="width:100%">
                            <tr>
                                <td width="50%" style="width:50%;vertical-align: top">
                                        <h3>Informaci�n del POS</h3>

                                        <div class="field_row clearfix">
                                            <label for="date">Fecha:</label>

                                            <div class='form_field'>
                                                <div id="editable_input_f_<?php echo $pos; ?>"
                                                     class="editable_inputfe"><?php echo $fecha; ?></div>
                                            </div>
                                        </div>

                                        <div class="field_row clearfix">
                                            <label for="customer">Paciente:</label>

                                            <div class='form_field'>
                                                <div id="editable_input_p_<?php echo $pos; ?>"
                                                     class="editable_inputp"><?php echo $tcliente; ?></div>
                                            </div>
                                        </div>

                                        <div class="field_row clearfix">
                                            <label for="employee">Empleado:</label>

                                            <div class='form_field'>
                                                <div id="editable_input_e_<?php echo $pos; ?>"
                                                     class="editable_inpute"><?php echo $templeado; ?></div>
                                            </div>
                                        </div>

                                        <div class="field_row clearfix">
                                            <label for="employee">Doctor que atendi&oacute;:</label>

                                            <div class='form_field'>
                                                <div id="editable_input_d_<?php echo $pos; ?>"
                                                     class="editable_inputd"><?php echo $tdr; ?></div>
                                            </div>
                                        </div>

                                        <div class="field_row clearfix">
                                            <label for="sucursal">Sucursal:</label>

                                            <div class='form_field'>
                                                <div id="editable_input_s_<?php echo $pos; ?>"
                                                     class="editable_inputs"><?php echo $tsucursal; ?></div>
                                            </div>
                                        </div>

                                        <div class="field_row clearfix">
                                            <label for="comment">Comentario:</label>

                                            <div class='form_field'>
                                                <div id="editable_input_m_<?php echo $pos; ?>"
                                                     class="editable_inputm"><?php echo $comentarios; ?></div>
                                            </div>
                                        </div>
                                        <a href="detalle.php"  class="btn btn-primary float_left">Regresar</a>
                                    </form>
                                    <br>

                                </td>
                                <td width="50%" style="width:50%;vertical-align: top">
                                    <?php
                                    if ($status == 1) {
                                        ?>
                                        <form action="pos.php?accion=cancelar" method="post" id="forma2" name="forma2">
                                            <input type="hidden" id="pos" name="pos" value="<?php echo $pos; ?>">
                                            <h3>Cancelar el POS</h3>

                                            <div class="field_row clearfix">
                                                <label for="date">Motivo de la cancelaci�n:</label>

                                                <div class='form_field'><textarea id="motivo" name="motivo"
                                                                                  class="validate[required]"></textarea>
                                                </div>
                                            </div>

                                            <a href="javascript:Validar2();"
                                               class="btn btn-primary float_left">Cancelar</a>
                                        </form>
                                    <?php
                                    } else {
                                        ?>
                                        <h3>POS cancelada</h3>
                                        <div class="field_row clearfix">
                                            <label for="date">Fecha de cancelaci�n:</label>

                                            <div class='form_field'><?php echo $c_fecha ?></div>
                                        </div>
                                        <div class="field_row clearfix">
                                            <label for="date">Motivo de la cancelaci�n:</label>

                                            <div class='form_field'><?php echo $c_comentario ?></div>
                                        </div>
                                        <div class="field_row clearfix">
                                            <label for="date">Usuario que lo cancelo:</label>

                                            <div class='form_field'><?php echo $tc_usuario ?></div>
                                        </div>

                                    <?php
                                    }
                                    ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <script type="text/javascript" language="javascript">
                $(document).ready(function () {

                    $.editable.addInputType('autocomplete', {
                        element: $.editable.types.text.element,
                        plugin: function (settings, original) {
                            $('input', this).autocomplete(settings.autocomplete.url, {minChars: 3, inputSeparator: '|', formatItem: function (row) {
                                return row[1];
                            }});
                        }
                    });

                    $(".editable_inputfe").editable("pos.php?accion=actualizar&pos=<?php echo $pos;?>", {
                            type: "datepicker",
                            tooltip: "Click para editar ...",
                            datepicker: {
                                dateFormat: 'yy-mm-dd',
                                numberOfMonths: 2
                            },
                            onblur: "submit"
                        }
                    );
                   $(".editable_inputp").editable("pos.php?accion=actualizar&pos=<?php echo $pos;?>", {
                            type: "autocomplete",
                            tooltip: "Click para editar ...",
                            onblur: "submit",
                            autocomplete: {url: 'pos.php?accion=pa_sel&pos=<?php echo $pos;?>' }
                        }
                    );

                    $(".editable_inpute").editable("pos.php?accion=actualizar&pos=<?php echo $pos;?>", {
                            type: "autocomplete",
                            tooltip: "Click para editar ...",
                            onblur: "submit",
                            autocomplete: {url: 'pos.php?accion=em_sel&pos=<?php echo $pos;?>' }
                        }
                    );
                    $(".editable_inputd").editable("pos.php?accion=actualizar&pos=<?php echo $pos;?>", {
                            type: "autocomplete",
                            tooltip: "Click para editar ...",
                            onblur: "submit",
                            autocomplete: {url: 'pos.php?accion=do_sel&pos=<?php echo $pos;?>' }
                        }
                    );
                    $(".editable_inputs").editable("pos.php?accion=actualizar&pos=<?php echo $pos;?>", {
                            type: "select",
                            tooltip: "Click para editar ...",
                            onblur: "submit",
                            loadurl: 'pos.php?accion=su_sel&pos=<?php echo $pos;?>'
                        }
                    );
                    $(".editable_inputm").editable("pos.php?accion=actualizar&pos=<?php echo $pos;?>", {
                            type: "textarea",
                            tooltip: "Click para editar ...",
                            onblur: "submit"
                        }
                    );


                });

                function Validar1() {
                    validador = $("#forma").validationEngine({returnIsValid: true});
                    if (validador == true) {
                        document.forms['forma'].submit();
                    }
                }

                function Validar2() {
                    validador = $("#forma2").validationEngine({returnIsValid: true});
                    alert(validador);
                    if (validador == true) {
                        document.forms['forma2'].submit();
                    }
                }


            </script>
        <?php

        break;
    }
    case 'su_sel':
    {
        $sql = mysqli_query("SELECT `sale_time`, `customer_id`, `employee_id`, `dr_id`, `sucursal_id`, `comment`, `sale_id`, `practica_id`, `payment_type`, `status`, `cancela_usuario`, `cancela_comentario`, `cancela_fecha`
FROM `ospos_sales` where sale_id='$pos'");
        $row = mysql_fetch_array($sql);
        $fecha = $row[0];
        $cliente = $row[1];
        $empleado = $row[2];
        $dr = $row[3];
        $sucursal = $row[4];
        $comentarios = $row[5];
        $status = $row[8];

        $sql = mysqli_query("SELECT id,nombre FROM ospos_sucursales WHERE practica_id='$practica_id'");
        while ($row = mysql_fetch_array($sql)) {
            $suggestions[$row[0]] = $row[1];
        }

        $suggestions['selected'] = $sucursal;
        print json_encode($suggestions);

        break;
    }
    case 'pa_sel':
    {
        $limit = 30;
        $search = htmlspecialchars_decode($_REQUEST['q']);
        $likes = multilike("concat_ws(nombre,' ',apellidop,' ',apellidom)", $search);
        $resultado = mysqli_query("SELECT * FROM    `ospos_people`     INNER JOIN `ospos_expedientes`
        ON (`ospos_people`.`person_id` = `ospos_expedientes`.`id`)
        WHERE $likes  and `ospos_expedientes`.`practica_id` ='$practica_id'
        ORDER BY `ospos_expedientes`.`apellidop` ASC");
        while ($row = mysql_fetch_array($resultado)) {
            $suggestions[] = $row['id'] . '|' . $row['nombre'] . ' ' . $row['apellidop'] . ' ' . $row['apellidom'];
        }
        if (count($suggestions > $limit)) {
            $suggestions = array_slice($suggestions, 0, $limit);
        }
        echo implode("\n", $suggestions);
        break;
    }
    case 'em_sel':
    {
        $limit = 30;
        $search = htmlspecialchars_decode($_REQUEST['q']);
        $likes = multilike("concat_ws(nombre,' ',apellidop,' ',apellidom)", $search);
        $resultado = mysqli_query("SELECT * FROM    `users`
        WHERE $likes  and `users`.`practica_id` ='$practica_id'
        ORDER BY `nombre` ASC");
        while ($row = mysql_fetch_array($resultado)) {
            $suggestions[] = $row['id'] . '|' . $row['nombre'] . ' ' . $row['apellidop'] . ' ' . $row['apellidom'];
        }
        if (count($suggestions > $limit)) {
            $suggestions = array_slice($suggestions, 0, $limit);
        }
        echo implode("\n", $suggestions);
        break;
    }
    case 'do_sel':
    {
        $limit = 30;
        $search = htmlspecialchars_decode($_REQUEST['q']);
        $likes = multilike("concat_ws(nombre,' ',apellidop,' ',apellidom)", $search);
        $resultado = mysqli_query("SELECT * FROM    `users`
        WHERE $likes  and `users`.`practica_id` ='$practica_id'
        ORDER BY `nombre` ASC");
        while ($row = mysql_fetch_array($resultado)) {
            $suggestions[] = $row['id'] . '|' . $row['nombre'] . ' ' . $row['apellidop'] . ' ' . $row['apellidom'];
        }
        if (count($suggestions > $limit)) {
            $suggestions = array_slice($suggestions, 0, $limit);
        }
        echo implode("\n", $suggestions);
        break;
    }
    case 'actualizar':
    {
        $value = $_POST['value'];
        $q = htmlspecialchars_decode($_POST['id']);
        $ca = $q;
        //editable_input_e_
        //12345678901234567
        $q = substr($q, 17, strlen($q) - 17);
        switch (substr($ca, 0, 16)) {
            case 'editable_input_p':
            {
                if (is_numeric($value)) {
                    $query = "update ospos_sales set customer_id='$value' where sale_id='$q';";
                    $rst = mysqli_query($query);
                    $sql = mysqli_query("SELECT CONCAT( `nombre`,' ', `apellidop`,' ', `apellidom`) AS nombrecompleto FROM `ospos_expedientes` where id='$value'");
                    $row = mysql_fetch_array($sql);
                    $value = $row[0];
                }

                break;
            }
            case 'editable_input_e':
            {
                if (is_numeric($value)) {
                    $query = "update ospos_sales set employee_id='$value' where sale_id='$q';";
                    $rst = mysqli_query($query);
                    $sql = mysqli_query("SELECT  CONCAT( `nombre`,' ', `apellidop`, ' ',`apellidom`)   AS nombrecompleto FROM `users` where id='$value'");
                    $row = mysql_fetch_array($sql);
                    $value = $row[0];
                }
                break;
            }
            case 'editable_input_d':
            {
                if (is_numeric($value)) {
                    $query = "update ospos_sales set dr_id='$value' where sale_id='$q';";
                    $rst = mysqli_query($query);
                    $sql = mysqli_query("SELECT  CONCAT( `nombre`, ' ',`apellidop`,' ', `apellidom`)   AS nombrecompleto FROM `users` where id='$value'");
                    $row = mysql_fetch_array($sql);
                    $value = $row[0];
                }
                break;
            }
            case 'editable_input_s':
            {
                if (is_numeric($value)) {
                    $query = "update ospos_sales set sucursal_id='$value' where sale_id='$q';";
                    $rst = mysqli_query($query);

                    $sql = mysqli_query("SELECT nombre FROM ospos_sucursales WHERE id='$value'");
                    $row = mysql_fetch_array($sql);
                    $value = $row[0];
                }
                break;
            }
            case 'editable_input_c':
            {
                $query = "update ospos_sales set comment='$value' where sale_id='$q';";
                $rst = mysqli_query($query);

                break;
            }
            case 'editable_input_f':
            {
                if(check_date($value)){
                    $query = "update ospos_sales set sale_time='$value 12:34:56' where sale_id='$q';";
                    $rst = mysqli_query($query);
                } else {
                    $sql = mysqli_query("SELECT sale_time FROM ospos_sales where sale_id='$q'");
                    $row = mysql_fetch_array($sql);
                    $value = $row[0];
                }

                break;
            }
        }


        echo $value;


        break;
    }
    case 'cancelar':{
        $pos=$_POST['pos'];
        $comentarios=$_POST['motivo'];
        $query = "update ospos_sales set
        cancela_fecha=now(),
        cancela_comentario='$comentarios',
        cancela_usuario='$id_usuario',
        status=2
        where sale_id='$pos';";
        $rst = mysqli_query($query);
        if(!mysql_error()){
            echo "<br><br>
            <div style='text-align: center'>
            Ya se cambio el estatus<br>
            Al POS $pos<br><br>
            <a href='general.php'>Regresar</a>
            </div>
            ";

        } else{
            echo "<br><br>
            <div style='text-align: center'>
            Error al tratar de cambiar el estatus<br>
            Al POS $pos<br><br>
            <a href='general.php'>Regresar</a>
            </div>
            ";

        }

        break;
    }
}
?>
