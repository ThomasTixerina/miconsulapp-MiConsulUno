<?php 
/*
Codigo generado por alfonso sandoval 
Para el proyecto 2013-12

*/
date_default_timezone_set('America/Monterrey');
?>
<?php
function multilike($vcTgFGGPUJeIhEJjjFg,$mMVUfVWnEtwKAMWWwqmc){ 
    $xRbFjPKZsOFYohdmpTuw = '';
    foreach (array_filter(explode(' ', $mMVUfVWnEtwKAMWWwqmc), 'strlen') as $pDqiszoVINoueSlxXFDZ) { 
            $FoiiWMUjRaiQOsyvsYcG[] = "$vcTgFGGPUJeIhEJjjFg LIKE '%" . mysql_real_escape_string( $pDqiszoVINoueSlxXFDZ) . "%'"; 
        } 
    $xRbFjPKZsOFYohdmpTuw .= !empty($FoiiWMUjRaiQOsyvsYcG) ? '('.implode(' AND ', $FoiiWMUjRaiQOsyvsYcG).')' : '';
    return $xRbFjPKZsOFYohdmpTuw; 
    }



function result($rst = array()){
$result_object = array();

    while($row = mysql_fetch_object($rst))
{
    $object = array();

    foreach ($row as $key => $value)
    {
        $object->$key = $value;
    }

    $result_object[] = $object;
}

// return the array
return $result_object;
}

function sinpermisos($texto){
    die($texto.'<br>No se tiene permisos para esta funcion');
}



function permisos($area='', $permisos=''){
    $areas=explode(';',$area);
    foreach($areas as $valor){
        if(stristr(decrypt($permisos,'alfonso'), $valor) == true) {
            return true;
        }
    }
    return false;
}



function encrypt($string, $key) {
    $result = '';
    for($i=0; $i<strlen($string); $i++) {
        $char = substr($string, $i, 1);
        $keychar = substr($key, ($i % strlen($key))-1, 1);
        $char = chr(ord($char)+ord($keychar));
        $result.=$char;
    }
    return base64_encode($result);
}

function decrypt($string, $key) {
    $result = '';
    $string = base64_decode($string);
    for($i=0; $i<strlen($string); $i++) {
        $char = substr($string, $i, 1);
        $keychar = substr($key, ($i % strlen($key))-1, 1);
        $char = chr(ord($char)-ord($keychar));
        $result.=$char;
    }
    return $result;
}


function tabulador($title='',$subtitle='',$headers=array(),$data=array(),$summary_data=array(),$export_excel=0){
if($export_excel == 1){
    ob_start();
    include("partes/header_excel.php");
}else{
    include("partes/header.php");
}
?>
    <div id="page_title" style="margin-bottom:8px;"><?php echo $title ?></div>
    <div id="page_subtitle" style="margin-bottom:8px;"><?php echo $subtitle ?></div>
    <div id="table_holder">
        <table class="tablesorter report" id="sortable_table">
            <thead>
            <tr>
                <?php foreach ($headers as $header) { ?>
                    <th><?php echo $header; ?></th>
                <?php } ?>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($data as $row) {
                ?>

                <tr>
                    <?php foreach ($row as $cell) { ?>
                        <td <?php echo ((strpos($cell,'$') || is_numeric($cell)) !== false?'align="right"':''); ?>><?php echo regresarletras($cell,$export_excel); ?></td>
                    <?php } ?>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
    <div id="report_summary">
        <?php foreach ($summary_data as $row) {
            ?>
        <div class="summary_row">
                <?php foreach ($row as $cell) { ?>
                Total: <?php echo regresarletras($cell,$export_excel); ?>
                <?php } ?>
            </div>

        <?php } ?>

    </div>
<?php
if($export_excel == 1){
    include ("partes/footer_excel.php");
    $content =  ob_get_contents();;
    ob_end_clean();
    $filename = "paciente_Export.xls";
    header('Content-type: application/ms-excel');
    header('Content-Disposition: attachment; filename='.$filename);
    echo $content;
    die();
}else{
    include("partes/footer.php");
    ?>

    <script type="text/javascript" language="javascript">
        function init_table_sorting()
        {
            if($('.tablesorter tbody tr').length >1)
            {
                $("#sortable_table").tablesorter();
            }
        }
        $(document).ready(function()
        {
            init_table_sorting();
        });
    </script>
<?php
} // end if not is excel export
}


function tabuladordetalle($title='',$subtitle='',$headers=array(),$data=array(),$summary_data=array(),$export_excel=0){
if($export_excel == 1){
    ob_start();
    include("partes/header_excel.php");
}else{
    include("partes/header.php");
}
?>
    <div id="page_title" style="margin-bottom:8px;"><?php echo $title ?></div>
    <div id="page_subtitle" style="margin-bottom:8px;"><?php echo $subtitle ?></div>
    <div id="table_holder">
        <table class="tablesorter report" id="sortable_table">
            <thead>
            <tr>
                <?php foreach ($headers as $header) { ?>
                    <th><?php echo $header; ?></th>
                <?php } ?>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($data as $row) {
                $columna=1;
                ?>

                <tr>
                    <?php foreach ($row as $cell) {
                    if($columna==2 && $export_excel == 0){?>
                        <td align="right"><a href="pos.php?pos=<?php echo $cell; ?>"><?php echo $cell; ?></a></td>
                    <?php
                    }else{
                    ?>
                        <td <?php echo ((strpos($cell,'$') || is_numeric($cell)) !== false?'align="right"':''); ?>><?php echo regresarletras($cell,$export_excel); ?></td>
                    <?php
                    }
                    $columna++;
                    } ?>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
    <div id="report_summary">
        <?php foreach ($summary_data as $row) {
            ?>
        <div class="summary_row">
                <?php foreach ($row as $cell) { ?>
                Total: <?php echo regresarletras($cell,$export_excel); ?>
                <?php } ?>
            </div>

        <?php } ?>

    </div>
<?php
if($export_excel == 1){
    include ("partes/footer_excel.php");
    $content =  ob_get_contents();;
    ob_end_clean();
    $filename = "paciente_Export.xls";
    header('Content-type: application/ms-excel');
    header('Content-Disposition: attachment; filename='.$filename);
    echo $content;
    die();
}else{
    include("partes/footer.php");
    ?>

    <script type="text/javascript" language="javascript">
        function init_table_sorting()
        {
            if($('.tablesorter tbody tr').length >1)
            {
                $("#sortable_table").tablesorter();
            }
        }
        $(document).ready(function()
        {
            init_table_sorting();
        });
    </script>
<?php
} // end if not is excel export
}
function tabulador_corte($title='',$subtitle='',$deposito=array(),$datos_pago=array(),$pagos=array(),$ingreso=array(),$comisiones=array(),$referidos=array(),$datos_anticipos=array()){
    include("partes/header.php");


?>

    <table cellspacing="0" cellpadding="0" class="report">
    <col width="164" />
    <col width="80" />
    <col width="91" />
    <col width="80"/>
    <tr>
        <td colspan="6" align="center">Reporte de Corte de Caja 1</td>
    </tr>
    <tr>
        <td colspan="6" align="center"><?php echo $title ?></td>
    </tr>
    <tr>
        <td colspan="6" align="center"><?php echo $subtitle ?></td>
    </tr>
    <tr>
        <td colspan="6">&nbsp;</td>
    </tr>
    <tr>
        <td width="164"></td>
        <td width="80"></td>
        <td width="90"></td>
        <td width="160"></td>
        <td width="80"></td>
        <td width="80"></td>
    </tr>
    <tr>
        <td colspan="2" align="center"><strong>Ingresos</strong></td>
        <td colspan="4" align="center"><strong>Egresos</strong></td>
    </tr>
    <tr class="caja">
        <td colspan="2" class="caja">
            <table class="tablesorter " width="95%">
                <tbody>
                <?php
                foreach ($pagos as $row)
                {
                    echo "<tr>
            <td with='60%'>".$row[1]."</td>
            <td align='right'>".(isset($datos_pago[$row[0]])?to_currency($datos_pago[$row[0]]):"&nbsp;")."</td>
            </tr>
            ";
                }
                ?>
                </tbody>
            </table>
        </td>
        <td colspan="4" class="caja" style="vertical-align: top;">
            <table class="tablesorter "  width="95%">
                <tbody>
                <tr>
                    <td>Nombre</td>
                    <td>Servicios</td>
                    <td>Materiales</td>
                    <td>R. Serv</td>
                    <td>R. Mas</td>
                    <td>Total</td>
                </tr>
                <?php
                $t_servicios=0;
                $t_materiales=0;
                $r_servicios=0;
                $r_materiales=0;
                foreach ($comisiones as $row)
                {
                    echo "<tr>
            <td with='60%'>".$row['nombre']."</td>
            <td align='right'>".to_currency($row['servicio'])."</td>
            <td align='right'>".to_currency($row['materiales'])."</td>
            <td align='right'>".to_currency($row['rservicio'])."</td>
            <td align='right'>".to_currency($row['rmaterial'])."</td>
            <td align='right'>".to_currency($row['servicio']+$row['materiales'] + $row['rservicio'] + $row['rmaterial'])."</td>
            </tr>
            ";
                    $t_servicios+=$row['servicio'];
                    $t_materiales+=$row['materiales'];
                    $r_servicios+=$row['rservicio'];
                    $r_materiales+=$row['rmaterial'];
                }
                if($t_servicios>0 || $t_materiales>0 ){
                    echo "<tr>
            <td with='60%'>Total</td>
            <td align='right'>".to_currency($t_servicios)."</td>
            <td align='right'>".to_currency($t_materiales)."</td>
            <td align='right'>".to_currency($r_servicios)."</td>
            <td align='right'>".to_currency($r_materiales)."</td>
            <td align='right'>".to_currency($t_servicios+$t_materiales+$r_servicios+$r_materiales)."</td>
            </tr>
            ";
                }

                $t_egresos =$t_servicios + $t_materiales+ $r_servicios + $r_materiales;
                ?>
                </tbody>
            </table>

        </td>
    </tr>

    <tr>
        <td colspan="6">&nbsp;</td>
    </tr>

    <tr>
        <td colspan="3" align="center">Anticipos(Se reporta en ingresos)</td>
        <td colspan="3">&nbsp;</td>
    </tr>
    <tr>
        <td colspan="3" rowspan="8" class="caja" style="vertical-align: top;">

            <table class="tablesorter report"  width="95%">
                <tbody>
                <tr>
                    <td>Recibo</td>
                    <td>Paciente</td>
                    <td>Pago</td>
                </tr>
                <?php
                foreach ($datos_anticipos as $row)
                {
                    echo "<tr>
            <td with='20%'>".$row['sale_id']."</td>
            <td with='60%'>".$row['nombre']."</td>
            <td with='60%'>".$row['pago']."</td>
            </tr>
            ";
                }
                ?>
                </tbody>
            </table>



        </td>
        <td align="right" >Total de Ingreso</td>
        <td  align="right" colspan="2"><b><?php echo to_currency($ingreso); ?></b></td>
    </tr>
    <tr>
        <td align="right" >Total de Egresos</td>
        <td align="right" colspan="2"><b><?php echo to_currency($t_egresos); ?></b></td>
    </tr>
    <tr>
        <td align="right" class="separador">Faltante Identificado</td>
        <td colspan="2" class="barra">&nbsp;</td>
    </tr>

    <tr>
        <td align="right" class="separador">Sobrante Identificado</td>
        <td colspan="2" class="barra">&nbsp;</td>
    </tr>
    <tr>
        <td align="right" class="separador">Faltantes No Identificados</td>
        <td colspan="2" class="barra">&nbsp;</td>
    </tr>
    <tr>
        <td align="right" class="separador">Sobrantes No   Identificados</td>
        <td colspan="2" class="barra">&nbsp;</td>
    </tr>
    <tr  class="cajafantasma">
        <td align="right" class="separador">Total de Deposito</td>
        <td colspan="2" class="barra">&nbsp;</td>
    </tr>

    <tr>
        <td colspan="3" class="cajafantasma">&nbsp;</td>
    </tr>
    <tr>
        <td colspan="3"  class="cajafantasma">&nbsp;</td>
    </tr>
    <tr>
        <td colspan="6" align="center">
            <table width="90%" border="0" cellpadding="2"  cellspacing="2">
                <tr class="separador2">
                    <td width="31%">Total de ingreso en caja</td>
                    <td width="5%">&nbsp;</td>
                    <td width="19%" class="caja">&nbsp;</td>
                    <td width="40%">&nbsp;</td>
                    <td width="5%">&nbsp;</td>
                </tr>
                <tr class="separador2">
                    <td colspan="5" class="caja">&nbsp;</td>
                </tr>
                <tr class="separador3">
                    <td colspan="5" >&nbsp;</td>
                </tr>
                <tr class="separador2">
                    <td>Total de efectivo depositado</td>
                    <td>&nbsp;</td>
                    <td class="caja">&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
                <tr class="separador2">
                    <td colspan="5" class="caja">&nbsp;</td>
                </tr>
            </table>


        </td>
    </tr>
    <tr>
        <td colspan="6">&nbsp;</td>
    </tr>
    <tr>
        <td colspan="6">&nbsp;</td>
    </tr>
    <tr>
        <td colspan="3" align="center">
            <table width="200" height="105" border="0">
                <tr>
                    <td align="center">Responsable</td>
                </tr>
                <tr>
                    <td height="53" class="barra">&nbsp;</td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                </tr>
            </table>


        </td>
        <td colspan="3" align="center">
            <table width="200" height="105" border="0">
                <tr>
                    <td align="center">Supervisor</td>
                </tr>
                <tr>
                    <td height="53" class="barra">&nbsp;</td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                </tr>
            </table>



        </td>
    </tr>
    <tr>
        <td>&nbsp;</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    </table>

<?php
    }


function tabulador_d($title='',$subtitle='',$headers=array(),$summary_data=array(),$details_data=array(),$export_excel=0){
if($export_excel == 1){
    ob_start();
    include("partes/header_excel.php");
}else{
    include("partes/header.php");
}
?>
    <div id="page_title" style="margin-bottom:8px;"><?php echo $title ?></div>
    <div id="page_subtitle" style="margin-bottom:8px;"><?php echo $subtitle ?></div>
    <?php if(isset($_GET["sendemail"]) && $_GET["sendemail"] == 1){ ?><div id="page_subtitle" style="margin-bottom:8px;"><div id="sendreport" class="btn btn-primary">Enviar reporte por e-mail al administrador de sistema</div></div><?php } ?>
    <div id="table_holder">
        <table class="tablesorter report table table-hover" id="sortable_table">
            <thead>
            <tr>
                <th>+</th>
                <?php foreach ($headers['summary'] as $header) { ?>
                    <th><?php echo $header; ?></th>
                <?php } ?>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($summary_data as $key=>$row) { ?>
                <tr<?php if (!$row[0]){ ?> class="<?php echo $row[1]=="<p></p>"?"warning":"info"; ?>" style="font:<?php echo $row[1]=="<p></p>"?"italic normal 115% serif":"normal bold 130% serif"; ?>;"<?php }?>>
                    <td<?php if (!$row[0]){ ?> style="padding:20px;"<?php }?>><?php if ($row[0]){ ?><a href="#" class="expand">+</a><?php }?></td>
                    <?php foreach ($row as $cell) { ?>
                        <td><?php echo $cell; ?></td>
                    <?php } ?>
                </tr>
                <tr>
                    <td colspan="100">
                        <table class="innertable" style="margin:15px;">
                            <thead>
                            <tr>
                                <?php foreach ($headers['details'] as $header) { ?>
                                    <th><?php echo $header; ?></th>
                                <?php } ?>
                            </tr>
                            </thead>

                            <tbody>
                            <?php foreach ($details_data[$key] as $row2) { ?>

                                <tr>
                                    <?php foreach ($row2 as $cell) { ?>
                                        <td><?php echo $cell; ?></td>
                                    <?php } ?>
                                </tr>
                            <?php } ?>
                            </tbody>
                        </table>

                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
    <script type="text/javascript" language="javascript">
        $(document).ready(function()
        {
            $(".tablesorter a.expand").click(function(event)
            {
                $(event.target).parent().parent().next().find('.innertable').toggle();

                if ($(event.target).text() == '+')
                {
                    $(event.target).text('-');
                }
                else
                {
                    $(event.target).text('+');
                }
                return false;
            });

        });
    </script>
<?php
if($export_excel == 1){
    include ("partes/footer_excel.php");
    $content =  ob_get_contents();;
    ob_end_clean();
    $filename = "paciente_Export.xls";
    header('Content-type: application/ms-excel');
    header('Content-Disposition: attachment; filename='.$filename);
    echo $content;
    die();
}else{
    include("partes/footer.php");
    ?>

    <script type="text/javascript" language="javascript">
        function init_table_sorting()
        {
            if($('.tablesorter tbody tr').length >1)
            {
                $("#sortable_table").tablesorter();
            }
        }
        $(document).ready(function()
        {
            init_table_sorting();
        });
    </script>
<?php
} // end if not is excel export
}



function regresarletras($frase,$export_excel){
    if($export_excel==1) {
        $frase = str_replace( "<br>",chr(13), $frase);
        $frase = str_replace( "<br />",chr(13), $frase);
        $frase = str_replace( "<"," menos de ", $frase);
    }
    return $frase;

}

function get_simple_date_ranges()
{
    $today =  date('Y-m-d');
    $yesterday = date('Y-m-d', mktime(0,0,0,date("m"),date("d")-1,date("Y")));
    $six_days_ago = date('Y-m-d', mktime(0,0,0,date("m"),date("d")-6,date("Y")));
    $start_of_this_month = date('Y-m-d', mktime(0,0,0,date("m"),1,date("Y")));
    $end_of_this_month = date('Y-m-d',strtotime('-1 second',strtotime('+1 month',strtotime(date('m').'/01/'.date('Y').' 00:00:00'))));
    $start_of_last_month = date('Y-m-d', mktime(0,0,0,date("m")-1,1,date("Y")));
    $end_of_last_month = date('Y-m-d',strtotime('-1 second',strtotime('+1 month',strtotime((date('m') - 1).'/01/'.date('Y').' 00:00:00'))));
    $start_of_this_year =  date('Y-m-d', mktime(0,0,0,1,1,date("Y")));
    $end_of_this_year =  date('Y-m-d', mktime(0,0,0,12,31,date("Y")));
    $start_of_last_year =  date('Y-m-d', mktime(0,0,0,1,1,date("Y")-1));
    $end_of_last_year =  date('Y-m-d', mktime(0,0,0,12,31,date("Y")-1));
    $start_of_time =  date('Y-m-d', 0);

    return array(
        $today. '/' . $today 								=> "Hoy",
        $yesterday. '/' . $yesterday						=> "Ayer",
        $six_days_ago. '/' . $today 						=> "�ltimos 7 dias",
        $start_of_this_month . '/' . $end_of_this_month		=> "Este Mes",
        $start_of_last_month . '/' . $end_of_last_month		=> "Mes Pasado",
        $start_of_this_year . '/' . $end_of_this_year	 	=> "Este A�o",
        $start_of_last_year . '/' . $end_of_last_year		=> "A�o Pasado",
        $start_of_time . '/' . 	$today						=> "Todos los tiempo",
    );
}

function get_months()
{
    $months = array();
    for($k=1;$k<=12;$k++)
    {
        $cur_month = mktime(0, 0, 0, $k, 1, 2000);
        $months[date("m", $cur_month)] = date("M",$cur_month);
    }

    return $months;
}

function get_days()
{
    $days = array();

    for($k=1;$k<=31;$k++)
    {
        $cur_day = mktime(0, 0, 0, 1, $k, 2000);
        $days[date('d',$cur_day)] = date('j',$cur_day);
    }

    return $days;
}

function get_years()
{
    $years = array();
    for($k=0;$k<10;$k++)
    {
        $years[date("Y")-$k] = date("Y")-$k;
    }

    return $years;
}
/**
 * Drop-down Menu
 *
 * @access	public
 * @param	string
 * @param	array
 * @param	string
 * @param	string
 * @return	string
 */
if ( ! function_exists('form_dropdown'))
{
    function form_dropdown($name = '', $options = array(), $selected = array(), $extra = '')
    {
        if ( ! is_array($selected))
        {
            $selected = array($selected);
        }

        // If no selected state was submitted we will attempt to set it automatically
        if (count($selected) === 0)
        {
            // If the form name appears in the $_POST array we have a winner!
            if (isset($_POST[$name]))
            {
                $selected = array($_POST[$name]);
            }
        }

        if ($extra != '') $extra = ' '.$extra;

        $multiple = (count($selected) > 1 && strpos($extra, 'multiple') === FALSE) ? ' multiple="multiple"' : '';

        $form = '<select name="'.$name.'"'.$extra.$multiple.">\n";

        foreach ($options as $key => $val)
        {
            $key = (string) $key;

            if (is_array($val) && ! empty($val))
            {
                $form .= '<optgroup label="'.$key.'">'."\n";

                foreach ($val as $optgroup_key => $optgroup_val)
                {
                    $sel = (in_array($optgroup_key, $selected)) ? ' selected="selected"' : '';

                    $form .= '<option value="'.$optgroup_key.'"'.$sel.'>'.(string) $optgroup_val."</option>\n";
                }

                $form .= '</optgroup>'."\n";
            }
            else
            {
                $sel = (in_array($key, $selected)) ? ' selected="selected"' : '';

                $form .= '<option value="'.$key.'"'.$sel.'>'.(string) $val."</option>\n";
            }
        }

        $form .= '</select>';

        return $form;
    }
}
if ( ! function_exists('check_date'))
{
function check_date($str){
    trim($str);
    $trozos = explode ("-", $str);
    $a�o=$trozos[0];
    $mes=$trozos[1];
    $dia=$trozos[2];
    if(checkdate ($mes,$dia,$a�o)){
        return true;
    }
    else{
        return false;
    }
}
}

?>