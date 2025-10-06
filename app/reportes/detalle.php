<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 12/9/14
 * Time: 9:58 PM
 */
error_reporting(-1);
include("../db.php");
include("../codigos.php");

$sql = mysql_query("SELECT practica_id,cargo,id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];
$cargo = $row["cargo"];
$id = $row["id"];


$sql = mysql_query("SELECT * FROM ospos_sucursales WHERE practica_id=$practica_id AND personal_ids LIKE '%$id%'") or die();
$sucursales = array();
while ($row = mysql_fetch_assoc($sql)){
//    $sucursales_ = array_merge($sucursales,explode(",",$row["personal_ids"]));
    $sucursales[$row["id"]] = $row["nombre"];
}


$sql = mysql_query("SELECT * FROM especialidades WHERE practica_id='$practica_id' ORDER BY especialidad") or die();
$especialidades = array();
while ($row = mysql_fetch_assoc($sql)){
//    $sucursales_ = array_merge($sucursales,explode(",",$row["personal_ids"]));
    $especialidades[$row["id"]] = $row["especialidad"];
}

if(!isset($_REQUEST['busqueda'])){
include("partes/header.php");



?>
<form name="filtro" id="filtro" action="detalle.php" method="post">
    <input type="hidden" name="busqueda" id="busqueda" value="1">
<div id="content_area_wrapper">
<div id="content_area">
<div id="page_title" style="margin-bottom:8px;">Reporte de Detalle</div>
<label for="report_date_range_label" class="required">Rango de Fecha</label>
    <?php
    $report_date_range_simple=get_simple_date_ranges();
    $months=get_months();
    $days=get_days();
    $years=get_years();
    $selected_month=date('n');
    $selected_day=date('d');
    $selected_year=date('Y');
    ?>
    <div id='report_date_range_simple'>
        <input type="radio" name="report_type" id="simple_radio" value='simple' checked='checked'/>
        <?php echo form_dropdown('report_date_range_simple',$report_date_range_simple, '', 'id="report_date_range_simple"'); ?>
    </div>
    <div id='report_date_range_complex'>
        <input type="radio" name="report_type" id="complex_radio" value='complex' />
        <?php echo form_dropdown('start_month',$months, $selected_month, 'id="start_month"'); ?>
        <?php echo form_dropdown('start_day',$days, $selected_day, 'id="start_day"'); ?>
        <?php echo form_dropdown('start_year',$years, $selected_year, 'id="start_year"'); ?>
        -
        <?php echo form_dropdown('end_month',$months, $selected_month, 'id="end_month"'); ?>
        <?php echo form_dropdown('end_day',$days, $selected_day, 'id="end_day"'); ?>
        <?php echo form_dropdown('end_year',$years, $selected_year, 'id="end_year"'); ?>
    </div>

	<div style="display:;">
    Export to Excel: <input type="radio" name="export_excel" id="export_excel_yes" value='1' /> Yes
		<input type="radio" name="export_excel" id="export_excel_no" value='0' checked='checked' /> No
	</div>

<button name="generate_report" type="submit" id="generate_report" class="submit_button" >Enviar</button>
</div>
</div>
<script type="text/javascript" language="javascript">
    $(document).ready(function(){


        $("#start_month, #start_day, #start_year, #end_month, #end_day, #end_year").click(function()
        {
            $("#complex_radio").attr('checked', 'checked');
        });

        $("#report_date_range_simple").click(function()
        {
            $("#simple_radio").attr('checked', 'checked');
        });





    });
</script>
<?php
}else{

    $headers=array('Fecha', "Num venta","Sucursal","id_cobro","cobro","id_doctor","doctor","id_paciente","paciente"
    ,"id_especialidad","especialidad","id_servicio","descripcion_venta","descripcion","cantidad"
    , "precio","descuento","IVA","total","C. servicion","C. Material","Forma de pago","Comentarios","Estatus","Cancelo");

    $finicio=$_POST['finicio'];
    $ffinal=$_POST['ffinal'];

    if($_POST['report_type']=='simple'){
        $fecha=htmlentities($_POST['report_date_range_simple']);
       $division=explode('/',$fecha);
        $finicio=$division[0];
        $ffinal=$division[1];
    } else{
        $m1=htmlentities($_POST['start_month']);
        $d1=htmlentities($_POST['start_day']);
        $y1=htmlentities($_POST['start_year']);
        $finicio=$y1.'-'.$m1.'-'.$d1;
        $m2=htmlentities($_POST['end_month']);
        $d2=htmlentities($_POST['end_day']);
        $y2=htmlentities($_POST['end_year']);
        $ffinal=$y2.'-'.$m2.'-'.$d2;
    }


    $excel=$_POST['export_excel'];


    $sql = mysql_query("SELECT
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
    ,  CONCAT(`cancelars`.`nombre`,' ', `cancelars`.`apellidop`,' ', `cancelars`.`apellidom`) AS cancelo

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
    WHERE
    sale_time BETWEEN  '$finicio}' AND '{$ffinal} 23:59:59'
    and   `ospos_sales`.practica_id='$practica_id'
    and ospos_sales.status=1
    order by fecha asc
;");

    $datos=array();
    while ($row=mysql_fetch_row($sql))
    {
        $datos[]=$row;
    }

    tabuladordetalle('Reporte de detalles','<a href="'.$_SERVER['PHP_SELF'].'" >Regresar</a>',$headers,$datos,array(),$excel);
}
?>
