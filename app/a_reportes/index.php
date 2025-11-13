<?php
include ("../db.php");
ini_set('error_reporting', E_ALL & ~E_NOTICE);


?>
<?php
$ajax=isset($_REQUEST['ajax']);
$detalle=$_REQUEST['detalle'];
$action='reporte';
if($ajax!=true){
?>
<!DOCTYPE HTML>
<html lang="en">
<head>
    <meta charset="iso-8859-1">
    <title>Intersysmpt</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Alfonso Sandoval">
    <meta name="author" content="IntersysMPT de mexico">
    <!-- styles -->
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="css/jquery-ui-1.8.16.custom.css" rel="stylesheet">
    <link href="css/jquery.jqplot.css" rel="stylesheet">
    <link href="css/prettify.css" rel="stylesheet">
    <link href="css/elfinder.min.css" rel="stylesheet">
    <link href="css/elfinder.theme.css" rel="stylesheet">
    <link href="css/fullcalendar.css" rel="stylesheet">
    <link href="js/plupupload/jquery.plupload.queue/css/jquery.plupload.queue.css" rel="stylesheet">
    <link href="css/styles.css" rel="stylesheet">
    <!--<link href="css/bootstrap-responsive.css" rel="stylesheet">-->
    <link href="css/icons-sprite.css" rel="stylesheet">
    <link href="css/stellion.css" rel="stylesheet">
    <link href="css/validationEngine.jquery.css" rel="stylesheet" >

    <link id="themes" href="css/theme-orange.css" rel="stylesheet">
    <!--[if IE 7]>
    <link rel="stylesheet" type="text/css" href="css/ie/ie7.css" />
    <![endif]-->
    <!--[if IE 8]>
    <link rel="stylesheet" type="text/css" href="css/ie/ie8.css" />
    <![endif]-->
    <!--[if IE 9]>
    <link rel="stylesheet" type="text/css" href="css/ie/ie9.css" />
    <![endif]-->
    <!--fav and touch icons -->



    <link rel="shortcut icon" href="ico/favicon.ico">
    <link rel="apple-touch-icon-precomposed" sizes="144x144" href="ico/apple-touch-icon-144-precomposed.png">
    <link rel="apple-touch-icon-precomposed" sizes="114x114" href="ico/apple-touch-icon-114-precomposed.png">
    <link rel="apple-touch-icon-precomposed" sizes="72x72" href="ico/apple-touch-icon-72-precomposed.png">
    <link rel="apple-touch-icon-precomposed" href="ico/apple-touch-icon-57-precomposed.png">
</head>
<body >

<div id="main-content">
    <div class="container-fluid">
        <?php
        }
        switch($detalle){
            case '':
            case 'home':{



            $sucursal=(isset($_POST['sucursal'])?$_POST['sucursal']:'todos');
            $cobro=(isset($_POST['cobro'])?$_POST['cobro']:'todos');
            $doctor=(isset($_POST['doctor'])?$_POST['doctor']:'todos');

            $f_inicio=(isset($_POST['f_inicio'])?$_POST['f_inicio']:date("Y-m-d",time()));
            $f_final=(isset($_POST['f_final'])?$_POST['f_final']:date("Y-m-d",time()));




            $codigo_js[]='
        $(function(){
        $("#f_inicio").datepicker({dateFormat: "yy-mm-dd"});
        $("#f_final").datepicker({dateFormat: "yy-mm-dd"});

        });


$(document).ready(function(){
$("#show_hide").click(function(){
    $("#slidingDiv").slideToggle();
    });
    });




';


                $query=" SELECT `id` , `ospos_sucursales`.`nombre`  from ospos_sucursales where practica_id='41' order by nombre;";
                $rst=mysqli_query($query,$con);
                $sucursales='<select name="sucursal" id="sucursal" class="input-xlarge;" style="float:left">
<option value="todos"  '.($sucrusal=='todos'?'selected="selected"':'').'>Todos</option>';
                while($row=mysql_fetch_array($rst)){
                    $sucursales.='<option value="'.$row[0].'" '.($sucursal==$row[0]?'selected="selected"':'').'>'.$row[1].'</option>';
                }
                $sucursales.=" </select>";


                $query=" SELECT `users`.`id` , CONCAT(`users`.`nombre`,' ', `users`.`apellidop`,' ', `users`.`apellidom`) as cobro from users where practica_id='41'  order by cobro;";
                $rst=mysqli_query($query,$con);
                $cobros='<select name="cobro" id="cobro" class="input-xlarge;" style="float:left">
<option value="todos"  '.($cobro=='todos'?'selected="selected"':'').'>Todos</option>';
                while($row=mysql_fetch_array($rst)){
                    $cobros.='<option value="'.$row[0].'" '.($cobro==$row[0]?'selected="selected"':'').'>'.$row[1].'</option>';
                }
                $cobros.=" </select>";


                $query=" SELECT `ospos_people`.`person_id` ,CONCAT( `ospos_people`.`first_name` ,' ', `ospos_people`.`last_name` ,' ' ,`ospos_people`.`last_name2`)  as doctor
from ospos_people where practica_id='41'  order by doctor;";
                $rst=mysqli_query($query,$con);
                $doctors='<select name="doctor" id="doctor" class="input-xlarge;" style="float:left" >
<option value="todos"  '.($doctor=='todos'?'selected="selected"':'').'>Todos</option>';
                while($row=mysql_fetch_array($rst)){
                    $doctors.='<option value="'.$row[0].'" '.($doctor==$row[0]?'selected="selected"':'').'>'.$row[1].'</option>';
                }
                $doctors.=" </select>";


                $texto='
<div align="center"><a href="#" id="show_hide">Mostrar/Ocultar Filtro</a></div>

      <div align="center" id="slidingDiv" style="display:'.(!isset($_POST['filtrar'])?'':'none' ).'">

            <form name="forma" id="forma" method="post" class="form-horizontal well" action="'.basename($_SERVER["PHP_SELF"]).'?modulo_actual='.$modulo_actual.'&action='.$action.'&detalle=home" >
            <input type="hidden" name="filtrar" id="filtrar" value="1">
            '.c_group('Sucursales',$sucursales).'
            '.c_group('Persona que cobro',$cobros).'
            '.c_group('Doctores',$doctors).'
            '.c_group('Fecha','
            <table class="span8">
                <tbody>
                    <tr>
                        <td ><input type="text" name="f_inicio" id="f_inicio" value="'.$f_inicio.'"></td>
                        <td >A</td>
                        <td ><input type="text" name="f_final" id="f_final"  value="'.$f_final.'"></td>
                    </tr>
                </tbody>
            </table>
          ').'


            <input type="submit" value="Filtrar" class="btn">


            </form>

      </div>


';


                if(!isset($_POST['filtrar'])){
                    boxchido($ruta,'Filtrado de reportes',$texto,$menu_sup);

                    break;

                }
            }
            case 'reporte':{



                $archivo_js[]='pivot';
                $archivo_js[]='jquery-ui-1.9.2.custom.min';
                $archivo_css[]='pivot';


                $codigo_js[]='
        var tableToExcel = (function() {
          var uri = "data:application/vnd.ms-excel;base64,"
            , template = \'<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--><meta http-equiv="content-type" content="text/plain; charset=UTF-8"/></head><body><table>{table}</table></body></html>\'
            , base64 = function(s) { return window.btoa(unescape(encodeURIComponent(s))) }
            , format = function(s, c) { return s.replace(/{(\w+)}/g, function(m, p) { return c[p]; }) }
          return function(table, name) {
            if (!table.nodeType) table = document.getElementById(table)
            var ctx = {worksheet: name || \'Worksheet\', table: table.innerHTML}
            window.location.href = uri + base64(format(template, ctx))
          }
        })()

$(function(){
    $.getJSON("index.php?modulo_actual='.$modulo_actual.'&action='.$action.'&detalle=datos&ajax=1",{ sucursal : "'.$sucursal.'",cobro : "'.$cobro.'",doctor: "'.$doctor.'",f_inicio : "'.$f_inicio.'",f_final : "'.$f_final.'" }, function(mps) {
        $("#output").pivotUI(mps, {
            rendererName: "table"
        });
    });
 });

            ';


                $texto.= '<input type="button" onclick="tableToExcel(\'tablaexportar\', \'tabla\')" value="Exportar to Excel" class="btn">
    <div id="output"></div>';
                boxchido($ruta,'Reporte',$texto,$menu_sup);
                break;

            }
            case "datos": {

                $sucrusal=(isset($_GET['sucursal'])?$_GET['sucursal']:'todos');
                $cobro=(isset($_GET['cobro'])?$_GET['cobro']:'todos');
                $doctor=(isset($_GET['doctor'])?$_GET['doctor']:'todos');

                $f_inicio=(isset($_GET['f_inicio'])?$_GET['f_inicio']:date("Y/m/d",time()));
                $f_final=(isset($_GET['f_final'])?$_GET['f_final']:date("Y/m/d",time()));




                $filtro="
                 `ospos_sales`.practica_id='41' and
                 sale_time BETWEEN   '$f_inicio' and '$f_final 23:59:59'";

                if($sucrusal!='todos' && $sucrusal!=''){
                    $filtro.=" and  `ospos_sucursales`.`id`='$sucrusal' ";
                }

                if($cobro!='todos' && $cobro!=''){
                    $filtro.=" and `users`.`id`='$cobro'";
                }

                if($doctor!='todos' && $doctor!=''){
                    $filtro.=" and `ospos_people`.`person_id`='$doctor'";
                }


                $prueba=false;

				
                header('Content-Type: application/json');
                $q=htmlspecialchars_decode($_REQUEST['id']);
                $lista= array();
                $query="SELECT
    DATE_FORMAT(`ospos_sales`.`sale_time`, '%d-%m-%Y') AS fecha
    , `ospos_sales`.`sale_id` as id_venta
    , `ospos_sucursales`.`nombre`  as sucursal
    , `ospos_sales`.`employee_id` as id_cobro
    , CONCAT(`users`.`nombre`,' ', `users`.`apellidop`,' ', `users`.`apellidom`) AS cobro
    , `ospos_sales`.`employee_id` as id_doctor
    , CONCAT( `ospos_people`.`first_name` ,' ', `ospos_people`.`last_name` ,' ' ,`ospos_people`.`last_name2`)   AS doctor
    , `ospos_sales`.`customer_id` as id_paciente
    , CONCAT( `ospos_expedientes`.`nombre`,' ', `ospos_expedientes`.`apellidop`,' ', `ospos_expedientes`.`apellidom`) AS paciente
    , `ospos_items`.`especialidad`  as id_especialidad
    , `especialidades`.`especialidad`
    , `ospos_sales_items`.`item_id`  as id_servicio
    , `ospos_sales_items`.`description`  as descripcion_venta
    , `ospos_items`.`name`  as descripcion
    , `ospos_sales_items`.`quantity_purchased`  as cantidad
    , `ospos_sales_items`.`item_unit_price`   as precio
    , `ospos_sales_items`.`discount_percent`  as descuento
    , `ospos_sales_items`.`iva`  as iva
    , `ospos_sales_items`.`item_cost_price`   as total
    , `ospos_sales_items`.`comision_servicio`
    , `ospos_sales_items`.`comision_materiales`
    , `ospos_sales`.`payment_type`   as pago
    , `ospos_sales`.`comment`   as comentarios
    , `ospos_sales`.status
    , CONCAT(`cancelars`.`nombre`,' ', `cancelars`.`apellidop`,' ', `cancelars`.`apellidom`) AS cancelo	
FROM
    `ospos_sales_items`
    INNER JOIN `ospos_sales`
        ON (`ospos_sales_items`.`sale_id` = `ospos_sales`.`sale_id`)
    INNER JOIN `ospos_items`
        ON (`ospos_items`.`item_id` = `ospos_sales_items`.`item_id`)
    INNER JOIN `users`
        ON (`users`.`id` = `ospos_sales`.`employee_id`)
    INNER JOIN `ospos_expedientes`
        ON (`ospos_expedientes`.`id` = `ospos_sales`.`customer_id`)
    INNER JOIN `ospos_people`
        ON (`ospos_people`.`person_id` = `ospos_sales`.`dr_id`)
    INNER JOIN `ospos_sucursales`
        ON (`ospos_sales`.`sucursal_id` = `ospos_sucursales`.`id`)
    INNER JOIN `especialidades`
        ON (`ospos_items`.`especialidad` = `especialidades`.`id`)
    LEFT JOIN users AS cancelars
	 ON (`cancelars`.`id` = `ospos_sales`.`cancela_usuario`)		
    where $filtro
   ORDER BY `ospos_sales`.`sale_id`

 ;" ;
                $rst=mysqli_query($query,$con);
                $contenido=array();
                while($row = mysql_fetch_array($rst)) {
                    $contenido[]= array('Fecha' => cambiaf_a_mysql($row[0]),
                     'id_venta' => $row[1]
                    ,'Sucursal' => $row[2]
                    ,'Cobro_Nombre' => $row[4]
                    ,'Doctor_nombre' => $row[6]
                    ,'Paciente_id' => $row[7]
                    ,'Paciente_nombre' => $row[8]
                    ,'Especialidad' => $row[10]
                    ,'descripcion_venta' => $row[12]
                    ,'descripcion' => $row[13]
                    ,'cantidad' => $row[14]
                    ,'precio' => $row[15]
                    ,'descuento' => $row[16]
                    ,'iva' => $row[17]
                    ,'total' => $row[18]
                    ,'comision_servicio' => $row[19]
                    ,'comision_material' => $row[20]
                    ,'pago' => $row[21]
                    ,'comentario' => $row[22]                    
					,'Estatus' => ($row[23]==1?'Activas':'Cancelada')
                    ,'Cancelo' => $row[24]
                    );
                    
                }


                $row=mysql_fetch_array($rst);
                echo json_encode($contenido);
                exit();
                break;
            }
        }


        ?>
<?php
$ajax=isset($_REQUEST['ajax']);
if($ajax!=true){
?>



    </div>
</div>


<!-- Placed at the end of the document so the pages load faster -->

<script src="js/jquery.1.9.1.min.js"></script>
<script src="js/jquery-migrate1.1.1.js"></script>
<script src="js/jquery-ui-1.8.22.custom.min.js"></script>
<script type="text/javascript" src="js/jquery.validationEngine.js"></script>
<script type="text/javascript" src="js/jquery.validationEngine-es.js"></script>
<script src="js/jquery.ui.touch-punch.js"></script>
<script src="js/bootstrap.js"></script>
<script src="js/jquery.sparkline.min.js"></script>

<script src="js/custom-script.js"></script>
<?php
if(isset($archivo_js)){
    foreach ($archivo_js as $i => $value) {
        echo "<script src=\"js/$value.js\"></script>\n";
    }
}

if(isset($codigo_js)){
    foreach ($codigo_js as $i => $value) {
        echo "<script type=\"text/javascript\">\n$value\n</script> \n";
    }
}
?>



<script src="js/respond.min.js"></script>
<script src="js/ios-orientationchange-fix.js"></script>
</body>
</html>
<?php
}


function c_group($titulo='',$contenido=''){

    $texto='
<div class="control-group">
    '.($titulo!=''?'<label class="control-label">'.$titulo.'</label>':'').'
    <div class="controls">'.$contenido.'</div>
</div>
';

    return $texto;

}



function boxchido($ruta, $titulo, $contenido, $menu_sup="",$color = marco_default)
{


    echo '
<div id="main-content">
  <div class="container-fluid">
        <div class="row-fluid">
            <div class="span12">
                <div class="widget-block">
                    <div class="widget-head"><h5>'.$titulo.'</h5>'.$menu_sup.'</div>
                    <div class="widget-content">
                       <div class="well widget-box">'.$contenido.'</div>
                    </div>
                </div>
             </div>
        </div>
  </div>
</div>

';
}


function month_name($m)
{
    switch ($m)
    {
        case 1:
            return "Enero";
        case 2:
            return "Febrero";
        case 3:
            return "Marzo";
        case 4:
            return "Abril";
        case 5:
            return "Mayo"; // needs to be different than "May"
        case 6:
            return "Junio";
        case 7:
            return "Julio";
        case 8:
            return "Agosto";
        case 9:
            return "Septiembre";
        case 10:
            return "Octubre";
        case 11:
            return "Novimbre";
        case 12:
            return "Diciembre";
    }
    return "";
}


function month_short_name($m)
{
    switch ($m)
    {
        case 1:
            return "Ene";
        case 2:
            return "Feb";
        case 3:
            return "Mar";
        case 4:
            return "Abr";
        case 5:
            return "May"; // needs to be different than "May"
        case 6:
            return "Jun";
        case 7:
            return "Jul";
        case 8:
            return "Ago";
        case 9:
            return "Sept";
        case 10:
            return "Oct";
        case 11:
            return "Nov";
        case 12:
            return "Dic";
    }
    return "unknown-month($m)";
}

function weekday_short_name($w)
{
    switch ($w)
    {
        case 0:
            return "Sun";
        case 1:
            return "Mon";
        case 2:
            return "Tue";
        case 3:
            return "Wed";
        case 4:
            return "Thu";
        case 5:
            return "Fri";
        case 6:
            return "Sat";
    }
    return "unknown-weekday($w)";
}

function fechadif($date1,$date2,$tipo){
// aaaa-mm-dd
    $s = strtotime($date1)-strtotime($date2);
// la mitad del tiempo en segundos
    $difsegundos = $s;
    $difsegundosm = $difsegundos;
    $difminutom=$difsegundos/60;
    $difhoram = $difminutom/60;
    $difdiam= $difhoram/24;
// todo como predeterminado
    $hora=date("H:i:s",$difsegundos);
    $diferencia = $hora;
    if($tipo == 'segundos'){
        $diferencia = $difsegundosm;
    }
    if($tipo == 'minutos'){
        $diferencia = $difminutom;
    }
    if($tipo == 'horas'){
        $diferencia = $difhoram;
    }
    if($tipo == 'dias'){
        $diferencia = $difdiam;
    }
    $diferencia=intval($diferencia);
    return $diferencia;
}

function n_semanas($fecha_desde,$fecha_hasta)
{
    $dias= (strtotime($fecha_desde)-strtotime($fecha_hasta))/86400;
    $dias = abs($dias);
    $dias = floor($dias);
    if($dias>7){
        $semanas=floor($dias/7);
    } else {
        $semanas=0;
    }


    return  $semanas;
}

////////////////////////////////////////////////////
//Convierte fecha de mysql a normal
////////////////////////////////////////////////////
function cambiaf_solo_mes($fecha,$corto=1){
    if($fecha!=''){
        $fecha= str_replace("-", "/", $fecha);
        $fch=explode("/",$fecha);
        if($corto==1){
            $fecha=month_short_name($fch[1]);

        } else{
            $fecha= month_name($fch[1]);
        }
    }
    return $fecha;
}

////////////////////////////////////////////////////
//Convierte fecha de mysql a normal
////////////////////////////////////////////////////
function cambiaf_sin_anio($fecha,$corto=1){
    if($fecha!=''){
        $fecha= str_replace("-", "/", $fecha);
        $fch=explode("/",$fecha);
        if($corto==1){
            $fecha=$fch[2]."-". month_short_name($fch[1]);

        } else{
            $fecha=$fch[2]."-". month_name($fch[1]);
        }
    }
    return $fecha;
}
////////////////////////////////////////////////////
//Convierte fecha de mysql a normal
////////////////////////////////////////////////////
function cambiaf_a_normal($fecha,$corto=1){
    if($fecha!=''){
        $fecha= str_replace("-", "/", $fecha);
        $fch=explode("/",$fecha);
        if($corto==1){
            $fecha=$fch[2]."-". month_short_name($fch[1])."-".$fch[0];

        } else{
            $fecha=$fch[2]."-". month_name($fch[1])."-".$fch[0];
        }
    }
    return $fecha;
}

////////////////////////////////////////////////////
//Convierte fecha de normal a mysql
////////////////////////////////////////////////////

function cambiaf_a_mysql($fecha){
//    ereg( "([0-9]{1,2})/([0-9]{1,2})/([0-9]{2,4})", $fecha, $mifecha);
//    $lafecha=$mifecha[3]."-".$mifecha[2]."-".$mifecha[1];
    if($fecha!=''){
        $fecha= str_replace("-", "/", $fecha);
        $fch=explode("/",$fecha);
        $fecha=$fch[2]."-".$fch[1]."-".$fch[0];
    }
    return $fecha;

}




function num_semana($fecha){
    $dia   = substr($fecha,8,2);
    $mes = substr($fecha,5,2);
    $anio = substr($fecha,0,4);

    $semana_previa=((int)$mes -1)*4;
    $dias=date('j',  mktime(0,0,0,$mes,$dia,$anio));

    switch ($dias){
        case ($dias <= 7):
            $semana=1;
            break;
        case ($dias <= 14):
            $semana=2;
            break;
        case ($dias <= 21):
            $semana=3;
            break;
        default:
            $semana=4;
            break;
    }

    return ($semana_previa+$semana);

}

function fecha_mayor($dias=5){
    $fecha=date("Y-m-d",time());


    $dia   = substr($fecha,8,2);
    $mes = substr($fecha,5,2);
    $anio = substr($fecha,0,4);

    $dia_nuevo= mktime(0,0,0,$mes,$dia,$anio)+($dias*24*3600);
//$dias=  mktime(0,0,0,$mes,$dia,$anio)+(5*24*360);
    $dias=date('w',  mktime(0,0,0,$mes,$dia,$anio)+($dia_nuevo));

    $dia_nuevo=$dia_nuevo+($dias==0?24*3600:0)+($dias==6?2*24*3600:0);



//echo "dias es ".$dias;

    return date("Y-m-d",$dia_nuevo);

}



function fecha_numero($fecha){
    $fecha=date("Y-m-d",$fecha);
    $dia   = substr($fecha,8,2);
    $mes = substr($fecha,5,2);
    $anio = substr($fecha,0,4);
    $dia_nuevo= mktime(0,0,0,$mes,$dia,$anio);
    return $dia_nuevo;

}


?>
