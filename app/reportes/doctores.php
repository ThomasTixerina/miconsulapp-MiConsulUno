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

if(!isset($_REQUEST['doctore'])){
include("partes/header.php");
?>
<form name="filtro" id="filtro" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
<div id="content_area_wrapper">
<div id="content_area">
<div id="page_title" style="margin-bottom:8px;">Entrada de Reporte</div>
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


	<label for="specific_input_name_label" class="required">Doctor: (0 para ver todos los doctores)</label>

	<div id='report_specific_input_data'>
        <input type="text" name="doctore" value="" id="doctore" size="30"  />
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




        $("#doctore").autocomplete(
            'database.php?detalle=doctores',
            {   max:100,
                minChars:3,
                inputSeparator:'|',
                delay:10,                formatItem: function(row) {
                return row[1];
            }
            }
        );
        $("#doctore").result(function(event, data, formatted)
        {
            if (undefined == data) return;
            if (data!='') {
                $('#filtro input[name=id_doctore]').val(data[1]);
            }
        });

        $("#doctore").result(function(event, data, formatted){});
        $("#doctore").search();

    });
</script>
<?php
}else{

    $headers=array('summary' => array('Sucursal','Doctor', "Servicios","Com. servicio","Com. Material","REF. servicio","REF. Material"),
        'details' => array(
            "POS",
            "Servicio",
            "Cantidad",
            "Precio",
            "Descuento",
            "C. Serivicio",
            "C. Materiales",
            "R. Serivicio",
            "R. Materiales"

        ));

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
    $doctore=$_POST['doctore'];

    mysql_query("INSERT INTO logging(log_text, error_type) VALUES('GETTING cantidad, servicios y materiales', 'info')");


    $sql = mysql_query("SELECT
`ospos_sales`.`sucursal_id`
  ,`ospos_sucursales`.`nombre`  as sucursal
    , CONCAT( `ospos_people`.`first_name` ,' ', `ospos_people`.`last_name` ,' ' ,`ospos_people`.`last_name2`)   AS doctor
    , SUM(`ospos_sales_items`.`quantity_purchased`)  AS cantidad
    , SUM(`ospos_sales_items`.`comision_servicio`)  AS servicios
    , SUM(`ospos_sales_items`.`comision_materiales`) AS materiales
    , 0 AS rservicios
    , 0 AS rmateriales
    ,`ospos_sales`.`dr_id`
FROM
    `ospos_sales_items`
    INNER JOIN `ospos_sales`
        ON (`ospos_sales_items`.`practica_id` = `ospos_sales`.`practica_id`) AND (`ospos_sales_items`.`sale_id` = `ospos_sales`.`sale_id`)
    INNER JOIN `ospos_items`
        ON (`ospos_sales_items`.`item_id` = `ospos_items`.`item_id`)
    INNER JOIN `ospos_people`
        ON (`ospos_people`.`person_id` = `ospos_sales`.`dr_id`) AND (`ospos_people`.`practica_id` = `ospos_sales`.`practica_id`)
    INNER JOIN `ospos_sucursales`
        ON (`ospos_sales`.`sucursal_id` = `ospos_sucursales`.`id`)
    WHERE
    `ospos_sales`.practica_id='$practica_id'
    ".($doctore==0?'':" and `ospos_sales`.`dr_id`='$doctore'")."
    and sale_time BETWEEN  '{$finicio}' AND '{$ffinal} 23:59:59'
    and ospos_sales.status=1
    GROUP BY  `ospos_sales`.`sucursal_id`, `ospos_sales`.`dr_id`;
");


    $datos=array();
    while ($row=mysql_fetch_array($sql))
    {
        mysql_query("INSERT INTO logging(log_text, error_type) VALUES('GETTING rs and rm', 'info')");

        $sql2 = mysql_query("
            SELECT
            `referidos`.`doctor`
            , CONCAT( `users`.`nombre`,' '    , `users`.`apellidop`,' '    , `users`.`apellidom`) AS nombre
            , SUM(`ospos_sales_items`.`referido_servicio`) as rs
            , SUM(`ospos_sales_items`.`referido_materiales`) as rm
            FROM
            `ospos_sales`
            INNER JOIN `referidos`
            ON (`ospos_sales`.`referido_id` = `referidos`.`id`)
            INNER JOIN `ospos_sales_items`
            ON (`ospos_sales`.`sale_id` = `ospos_sales_items`.`sale_id`)
            INNER JOIN `users`
            ON (`referidos`.`doctor` = `users`.`id`)
            WHERE referidos.`tipo`=1
            and `ospos_sales`.practica_id='$practica_id'
            and sale_time BETWEEN  '{$finicio}' AND '{$ffinal} 23:59:59'
            and `ospos_sales`.`sucursal_id`='{$row['sucursal_id']}'
            and `referidos`.`doctor`='{$row['dr_id']}'
            and ospos_sales.status=1
            GROUP BY `referidos`.`doctor`, `users`.`nombre`, `users`.`apellidop`, `users`.`apellidom`;

                ");

        while ($row2=mysql_fetch_assoc($sql2))
        {
            $row['rservicios']=$row2['rs'];
            $row['rmateriales']=$row2['rm'];
        }



        $datos[]=$row;
    }

    $data = array();
    $data['summary'] =$datos;
    $data['details'] = array();

    foreach($data['summary'] as $key=>$value)
    {
        $sql = mysql_query("SELECT
    `ospos_sales_items`.`sale_id`
    , `ospos_items`.`name`
    , `ospos_sales_items`.`quantity_purchased`
    , `ospos_sales_items`.`item_cost_price`
    , `ospos_sales_items`.`item_unit_price`
    , `ospos_sales_items`.`discount_percent`
    , `ospos_sales_items`.`comision_servicio`
    , `ospos_sales_items`.`comision_materiales`
    , 0 as referido_servicio
    , 0 as referido_materiales

FROM
    `ospos_sales`
    INNER JOIN `ospos_sales_items`
        ON (`ospos_sales`.`sale_id` = `ospos_sales_items`.`sale_id`)
    INNER JOIN `ospos_items`
        ON (`ospos_items`.`item_id` = `ospos_sales_items`.`item_id`)
        WHERE
    `ospos_sales`.practica_id='$practica_id' and `ospos_sales`.`dr_id`='".$value['dr_id']."'
    and  `ospos_sales`.`sucursal_id`='".$value['sucursal_id']."'
    and sale_time BETWEEN  '{$finicio}' AND '{$ffinal} 23:59:59'
    and ospos_sales.status=1
    order BY `ospos_sales_items`.`sale_id`;");

        $datosd=array();
        while ($row=mysql_fetch_array($sql))
        {
            $datosd[]=$row;
        }


        $sql2 = mysql_query("
        Select
            `ospos_sales_items`.`sale_id`
            , `ospos_items`.`name`
            , `ospos_sales_items`.`quantity_purchased`
            , `ospos_sales_items`.`item_cost_price`
            , `ospos_sales_items`.`item_unit_price`
            , `ospos_sales_items`.`discount_percent`
            , 0 as comision_servicio
            , 0 as comision_materiales
            , `ospos_sales_items`.`referido_servicio`
            , `ospos_sales_items`.`referido_materiales`
            FROM
            `ospos_sales`
            INNER JOIN `referidos`
            ON (`ospos_sales`.`referido_id` = `referidos`.`id`)
            INNER JOIN `ospos_sales_items`
            ON (`ospos_sales`.`sale_id` = `ospos_sales_items`.`sale_id`)
            INNER JOIN `users`
            ON (`referidos`.`doctor` = `users`.`id`)
            INNER JOIN `ospos_items`
                ON (`ospos_items`.`item_id` = `ospos_sales_items`.`item_id`)
            WHERE referidos.`tipo`=1
            and `ospos_sales`.practica_id='$practica_id'
            and sale_time BETWEEN  '{$finicio}' AND '{$ffinal} 23:59:59'
            and `ospos_sales`.`sucursal_id`='{$value['sucursal_id']}'
            and `referidos`.`doctor`='{$value['dr_id']}'
            and ospos_sales.status=1
            order BY `ospos_sales_items`.`sale_id`;

                ");



        while ($row2=mysql_fetch_assoc($sql2))
        {
            $datosd[]=$row2;
        }



        $data['details'][$key] = $datosd;
    }




    foreach($data['summary'] as $key=>$row)
    {
        $summary_data[] = array(
            $row['sucursal'],
            $row['doctor'],
            $row['cantidad'],
            $row['servicios'],
            $row['materiales'],
            $row['rservicios'],
            $row['rmateriales']);

        foreach($data['details'][$key] as $drow)
        {
            $details_data[$key][] = array(
                $drow['sale_id'],
                $drow['name'],
                $drow['quantity_purchased'],
                $drow['item_unit_price'],
                $drow['discount_percent'].'%',
                $drow['comision_servicio'],
                $drow['comision_materiales'],
                $drow['referido_servicio'],
                $drow['referido_materiales']
            );
        }
    }



    tabulador_d('Reporte del doctores','<a href="'.$_SERVER['PHP_SELF'].'" >Regresar</a>',$headers,$summary_data,$details_data,$excel);
}
?>
