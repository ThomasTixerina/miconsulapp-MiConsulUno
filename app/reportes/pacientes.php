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


$sql = mysqli_query("SELECT * FROM ospos_sucursales WHERE practica_id=$practica_id AND personal_ids LIKE '%$id%'") or die();
$sucursales = array();
while ($row = mysql_fetch_assoc($sql)){
//    $sucursales_ = array_merge($sucursales,explode(",",$row["personal_ids"]));
    $sucursales[$row["id"]] = $row["nombre"];
}


$sql = mysqli_query("SELECT * FROM especialidades WHERE practica_id='$practica_id' ORDER BY especialidad") or die();
$especialidades = array();
while ($row = mysql_fetch_assoc($sql)){
//    $sucursales_ = array_merge($sucursales,explode(",",$row["personal_ids"]));
    $especialidades[$row["id"]] = $row["especialidad"];
}

if(!isset($_REQUEST['paciente'])){
include("partes/header.php");
?>
<form name="filtro" id="filtro" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
<div id="content_area_wrapper">
<div id="content_area">
<div id="page_title" style="margin-bottom:8px;">Reporte de Pacientes</div>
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

    <label for="report_date_range_label" class="required">Especialidades</label>
    <div id='report_specific_input_data'>

    <select id='especialidad' name='especialidad[]' data-placeholder="Selecciona tu especialidad" style="width:350px;" multiple class="chosen-select" >
        <?php
        $ciclo=0;
        foreach($especialidades as $k=>$v){
            echo "<option value='$k' ".($ciclo!=-1?'selected=selected':'').">".iconv(mb_detect_encoding($v, mb_detect_order(), true), "iso-8859-1", $v)."</option>\n";
            $ciclo++;
        }
        ?>
    </select>
    </div>

	<label for="specific_input_name_label" class="required">Paciente</label>

	<div id='report_specific_input_data'>
        <input type="text" name="paciente" value="" id="paciente" size="30"  />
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




        $("#paciente").autocomplete(
            'database.php?detalle=pacientes',
            {   max:100,
                minChars:3,
                inputSeparator:'|',
                delay:10,                formatItem: function(row) {
                return row[1];
            }
            }
        );
        $("#paciente").result(function(event, data, formatted)
        {
            if (undefined == data) return;
            if (data!='') {
                $('#filtro input[name=id_paciente]').val(data[1]);
            }
        });

        $("#paciente").result(function(event, data, formatted){});
        $("#paciente").search();

    });
</script>
<?php
}else{

    $headers=array('Paciente',"POS", "Servicio","Cantidad","Fecha","Atendio","Cobro");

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

    /*
    $sucursales_tx='(';
    foreach( $sucursales as $sucursal => $valor ){
        $sucursales_tx.=($sucursales_tx!='('?' or ':'')." ospos_sales.sucursal_id='$valor'";
    }
    $sucursales_tx.=')';
*/
    $especialidades_tx='(';
    foreach( $especialidades as $especialidad => $valor ){
        $especialidades_tx.=($especialidades_tx!='('?' or ':'')." ospos_items.especialidad='$valor'";
    }
    $especialidades_tx.=')';


    $sql = mysqli_query("SELECT
     CONCAT( `ospos_expedientes`.`nombre`,' ', `ospos_expedientes`.`apellidop`,' ', `ospos_expedientes`.`apellidom`) AS paciente
    , `ospos_sales`.`sale_id`   AS pos
    , `ospos_items`.`name`   AS servicio
    , `ospos_sales_items`.`quantity_purchased` as cantidad
    , DATE_FORMAT(`ospos_sales`.`sale_time`, '%d-%m-%Y') AS fecha
    , CONCAT( `ospos_people`.`first_name` ,' ', `ospos_people`.`last_name` ,' ' ,`ospos_people`.`last_name2`)   AS doctor
    , CONCAT(`users`.`nombre`,' ', `users`.`apellidop`,' ', `users`.`apellidom`) AS cobro
FROM
    `ospos_sales_items`
    INNER JOIN `ospos_sales`
        ON (`ospos_sales_items`.`practica_id` = `ospos_sales`.`practica_id`) AND (`ospos_sales_items`.`sale_id` = `ospos_sales`.`sale_id`)
    INNER JOIN `ospos_items`
        ON (`ospos_sales_items`.`item_id` = `ospos_items`.`item_id`)
    INNER JOIN `ospos_people`
        ON (`ospos_people`.`practica_id` = `ospos_sales`.`practica_id`) AND (`ospos_people`.`person_id` = `ospos_sales`.`dr_id`)
    INNER JOIN `users`
        ON (`users`.`id` = `ospos_sales`.`employee_id`) AND (`users`.`practica_id` = `ospos_sales`.`practica_id`)
    INNER JOIN `ospos_expedientes`
        ON (`ospos_expedientes`.`id` = `ospos_sales`.`customer_id`) AND (`ospos_expedientes`.`practica_id` = `ospos_sales`.`practica_id`)
 WHERE
    `ospos_sales`.practica_id='$practica_id'
    and `ospos_sales`.`customer_id`='$paciente'
    and $especialidades_tx
    and sale_time BETWEEN  '{$finicio}' AND '{$ffinal} 23:59:59'
    and ospos_sales.status=1
order by `ospos_sales`.`sale_id`  asc
;");

    $datos=array();
    while ($row=mysql_fetch_row($sql))
    {
        $datos[]=$row;
    }

    tabulador('Reporte del pacientes','<a href="'.$_SERVER['PHP_SELF'].'" >Regresar</a>',$headers,$datos,array(),$excel);
}
?>
