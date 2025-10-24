<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 12/9/14
 * Time: 9:58 PM
 */
//error_reporting(-1);

include("../codigos.php");
include("../db.php");

# Not reusing connection from db.php because legacy mysql_* cannot hanlde store procedures correctly
$db_host = getenv("MYSQL_HOST");
$db_user = getenv("MYSQL_USER");
$db_psw = getenv("MYSQL_PASSWORD");
$db_database = getenv("MYSQL_DB");


$sql = mysql_query("SELECT practica_id,cargo,id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
// $practica_id = $row["practica_id"];
$practica_id = $_SESSION["practica_id"];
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
<form name="filtro" id="filtro" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
    <input type="hidden" name="busqueda" id="busqueda" value="1">
<div id="content_area_wrapper">
<div id="content_area">
<div id="page_title" style="margin-bottom:8px;">Reporte de servicios</div>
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

    <label for="report_date_range_label" class="required">Succursales</label>
    <div id='report_specific_input_data'>

    <select id='sucursales' name='sucursales' data-placeholder="Selecciona tu sucursale" style="width:150px;"  class="chosen-select" >
        <?php
        $ciclo=0;
        foreach($sucursales as $k=>$v){
            echo "<option value='$k' ".($ciclo!=-1?'':'').">".iconv(mb_detect_encoding($v, mb_detect_order(), true), "iso-8859-1", $v)."</option>\n";
            $ciclo++;
        }
        ?>
    </select>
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
        $("#sucursales").chosen({width: "95%"});
        $("#especialidad").chosen({width: "95%"});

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

    $headers=array('Especialidad', "Servicio","Cantidad","Sucursal");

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

    
    $sucursales=$_POST['sucursales'];
    $especialidades=$_POST['especialidad'];

    $excel=$_POST['export_excel'];
    $paciente=$_POST['paciente'];

    // $query = "SELECT
    //             `especialidades`.`especialidad`,
    //             `ospos_items`.`name`,
    //             SUM(`ospos_sales_items`.`quantity_purchased`) AS cantidad,
    //             `ospos_sucursales`.`nombre`
    //         FROM
    //             `ospos_sales_items`
    //         INNER JOIN
    //             `ospos_sales` ON (`ospos_sales_items`.`practica_id` = `ospos_sales`.`practica_id`)
    //                         AND (`ospos_sales_items`.`sale_id` = `ospos_sales`.`sale_id`)
    //         INNER JOIN
    //             `ospos_items` ON (`ospos_sales_items`.`item_id` = `ospos_items`.`item_id`)
    //         INNER JOIN
    //             `especialidades` ON (`ospos_items`.`especialidad` = `especialidades`.`id`)
    //         INNER JOIN
    //             `ospos_sucursales` ON (`ospos_sucursales`.`id` = `ospos_sales_items`.`sucursal_id`)
    //         WHERE
    //         `ospos_sales_items`.`sucursal_id` = $sucursales
    //         AND `ospos_sales`.`sale_time` BETWEEN '$finicio' AND CONCAT('$ffinal', ' 23:59:59')
    //         AND `ospos_sales_items`.`practica_id` = $practica_id
    //         AND `ospos_sales`.`status` = 1
    //         GROUP BY
    //             `especialidades`.`especialidad`,
    //             `ospos_items`.`name`,
    //             `ospos_sucursales`.`nombre`;
    //         END"
    // $sql = mysql_query($query);
    $sql = mysql_query("CALL sp_reportes_servicios_generales($sucursales, '$finicio', '$ffinal', $practica_id)");

    if ($sql === false){
        $safe_log_text = mysql_real_escape_string(mysql_error());
        mysql_query("INSERT INTO logging(log_text, error_type) VALUES('$safe_log_text', 'error')");
        die("Error al recuperar datos de ospos_sales_items");
    }else {
        mysql_query("INSERT INTO logging(log_text, error_type) VALUES('Successfully called SP servicios_g','success')");
    }

    $datos = array();
    while ($row=mysql_fetch_row($sql)){
        $datos[] = $row;
    }
    

    // $total_query = "SELECT
    //                     sum(`ospos_sales_items`.`quantity_purchased` )   as total
    //                 FROM `ospos_sales_items`
    //                 INNER JOIN `ospos_sales`
    //                     ON (`ospos_sales_items`.`practica_id` = `ospos_sales`.`practica_id`) AND (`ospos_sales_items`.`sale_id` = `ospos_sales`.`sale_id`)
    //                 INNER JOIN `ospos_items`
    //                     ON (`ospos_sales_items`.`item_id` = `ospos_items`.`item_id`)
    //                 INNER JOIN `especialidades`
    //                     ON (`ospos_items`.`especialidad` = `especialidades`.`id`)
    //                 INNER JOIN `ospos_sucursales`
    //                     ON (`ospos_sucursales`.`id` = `ospos_sales_items`.`sucursal_id`) AND (`ospos_sucursales`.`practica_id` = `ospos_sales_items`.`practica_id`)
    //                 WHERE
    //                 `ospos_sales`.sucursal_id= $sucursales
    //                 and sale_time BETWEEN '$finicio' AND concat('$ffinal', ' 23:59:59')
    //                 and `ospos_sales`.practica_id= $practica_id
    //                 GROUP BY `ospos_sales`.practica_id;"

    // $total_sql = mysql_query($total_query);
    
    mysql_free_result($sql);
    mysql_close();

    $con=mysql_connect($db_host, $db_user, $db_psw);
    mysql_select_db($db_database);

    $total_sql = mysql_query("CALL sp_reportes_servicios_generales_total($sucursales, '$finicio', '$ffinal', $practica_id)");

    if ($total_sql === false){
        $safe_log_text = mysql_real_escape_string(mysql_error());
        mysql_query("INSERT INTO logging(log_text, error_type) VALUES('error calling to sp reportes servicios generales', 'error')");
        die("A critical database error occurred: " . $db_error);
    }else {
        mysql_query("INSERT INTO logging(log_text, error_type) VALUES('Successfully called SP sp_reportes_servicios_generales','success')");
    }

    $summary_data = array();
    while ($summary_row = mysql_fetch_row($total_sql)){
        $summary_data[] = $summary_row;
    }

    mysql_free_result($sql);
    mysql_close();

    tabulador('Reporte del servicios','<a href="'.$_SERVER['PHP_SELF'].'" >Regresar</a>',$headers,$datos,$summary_data,$excel);
}
?>
