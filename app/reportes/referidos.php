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

$sql = mysqli_query("SELECT practica_id,cargo,id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];
$cargo = $row["cargo"];
$id = $row["id"];


if(!isset($_REQUEST['referidos'])){
include("partes/header.php");
?>
<form name="filtro" id="filtro" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
<div id="content_area_wrapper">
<div id="content_area">
<div id="page_title" style="margin-bottom:8px;">Reporte de comisiones por referido</div>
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


	<label for="specific_input_name_label" class="required">Doctor:</label>

	<div id='report_specific_input_data'>
        <input type="text" name="referidos" value="" id="referidos" size="30"  />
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




        $("#referidos").autocomplete(
            'database.php?detalle=referidos',
            {   max:100,
                minChars:3,
                inputSeparator:'|',
                delay:10,                formatItem: function(row) {
                return row[1];
            }
            }
        );
        $("#referidos").result(function(event, data, formatted)
        {
            if (undefined == data) return;
            if (data!='') {
                $('#filtro input[name=id_doctore]').val(data[1]);
            }
        });

        $("#referidos").result(function(event, data, formatted){});
        $("#referidos").search();

    });
</script>
<?php
}else{

    $headers=array('summary' => array('Sucursal','Referido', "Servicios","R. servicio","R. Material"),
        'details' => array(
            "POS",
            "Servicio",
            "Cantidad",
            "Precio",
            "Descuento",
            "R. Serivicio",
            "R. Materiales"));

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
    $referidos=$_POST['referidos'];


    $sql = mysqli_query("SELECT
`ospos_sales`.`sucursal_id`
  ,`ospos_sucursales`.`nombre`  as sucursal
    , `referidos`.`nombre`
    , SUM(`ospos_sales_items`.`quantity_purchased`)  AS cantidad
    , SUM(`ospos_sales_items`.`referido_servicio`)  AS servicios
    , SUM(`ospos_sales_items`.`referido_materiales`) AS materiales
    ,referidos.id
    , concat(`users`.`nombre`,'', `users`.`apellidop`, ' ' , `users`.`apellidom`) as nombredoctor
    , referidos.tipo
FROM
    `ospos_sales_items`
    INNER JOIN `ospos_sales`
        ON (`ospos_sales_items`.`practica_id` = `ospos_sales`.`practica_id`) AND (`ospos_sales_items`.`sale_id` = `ospos_sales`.`sale_id`)
    INNER JOIN `ospos_items`
        ON (`ospos_sales_items`.`item_id` = `ospos_items`.`item_id`)
    INNER JOIN `referidos`
        ON (`referidos`.`id` = `ospos_sales`.`referido_id`) AND (`referidos`.`practica_id` = `ospos_sales`.`practica_id`)
    INNER JOIN `ospos_sucursales`
        ON (`ospos_sales`.`sucursal_id` = `ospos_sucursales`.`id`)
    LEFT JOIN `users`
          ON (`referidos`.`practica_id` = `users`.`practica_id`) AND (`users`.`id` = `referidos`.`doctor`)
    WHERE
    `ospos_sales`.practica_id='$practica_id'
   ". ($referidos==0?'':"and `ospos_sales`.`referido_id`='$referidos'")."
    and sale_time BETWEEN  '{$finicio}' AND '{$ffinal} 23:59:59'
    and ospos_sales.status=1
    GROUP BY  `ospos_sales`.`sucursal_id`,referidos.id ;
");

    $datos=array();
    while ($row=mysql_fetch_array($sql))
    {
        $datos[]=$row;
    }

    $data = array();
    $data['summary'] =$datos;
    $data['details'] = array();

    foreach($data['summary'] as $key=>$value)
    {
      //  print_r($value);
        $sql = mysqli_query("SELECT
    `ospos_sales_items`.`sale_id`
    , `ospos_items`.`name`
    , `ospos_sales_items`.`quantity_purchased`
    , `ospos_sales_items`.`item_cost_price`
    , `ospos_sales_items`.`item_unit_price`
    , `ospos_sales_items`.`discount_percent`
    , `ospos_sales_items`.`referido_servicio`
    , `ospos_sales_items`.`referido_materiales`
FROM
    `ospos_sales`
    INNER JOIN `ospos_sales_items`
        ON (`ospos_sales`.`sale_id` = `ospos_sales_items`.`sale_id`)
    INNER JOIN `ospos_items`
        ON (`ospos_items`.`item_id` = `ospos_sales_items`.`item_id`)
        WHERE
    `ospos_sales`.practica_id='$practica_id'  and  `ospos_sales`.`referido_id`='".$value['id']."'
    and  `ospos_sales`.`sucursal_id`='".$value['sucursal_id']."'
    and sale_time BETWEEN  '{$finicio}' AND '{$ffinal} 23:59:59'
    and ospos_sales.status=1
    order BY `ospos_sales`.`referido_id`,`ospos_sales_items`.`sale_id`;");

        $datosd=array();
        while ($row=mysql_fetch_array($sql))
        {
            $datosd[]=$row;
        }

        $data['details'][$key] = $datosd;
    }




    foreach($data['summary'] as $key=>$row)
    {
        $summary_data[] = array(
            $row['sucursal'],
            $row['tipo']==1?$row['nombredoctor']:$row['nombre'],
            $row['cantidad'],
            $row['servicios'],
            $row['materiales']);

        foreach($data['details'][$key] as $drow)
        {
            $details_data[$key][] = array(
                $drow['sale_id'],
                $drow['name'],
                $drow['quantity_purchased'],
                $drow['item_unit_price'],
                $drow['discount_percent'].'%',
                $drow['referido_servicio'],
                $drow['referido_materiales']
            );
        }
    }



    tabulador_d('Reporte comisi�n por referido','<a href="'.$_SERVER['PHP_SELF'].'" >Regresar</a>',$headers,$summary_data,$details_data,$excel);
}
?>
