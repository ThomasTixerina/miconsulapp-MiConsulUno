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

if(!isset($_REQUEST['busqueda'])){
include("partes/header.php");
?>
<form name="filtro" id="filtro" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
    <input type="hidden" name="busqueda" id="busqueda" value="1">
<div id="content_area_wrapper">
<div id="content_area">
<div id="page_title" style="margin-bottom:8px;">Reporte del corte</div>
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
<button name="generate_report" type="submit" id="generate_report" class="submit_button" >Enviar</button>
</div>
</div>
<?php
}else{

    $sucursal_id=$_POST['sucursales'];

    $sql = mysqli_query("SELECT nombre FROM ospos_sucursales WHERE id='$sucursal_id'");
    $row=mysql_fetch_array($sql);
    $sucursal_info=$row[0];

   $dia=isset($_GET['dia'])?$_GET['dia']:date('Y-m-d');



    $sql = mysqli_query("SELECT
    `ospos_sales_suspended`.`sale_id`
    , CONCAT( `ospos_expedientes`.`nombre`,' ', `ospos_expedientes`.`apellidop`, ' ',`ospos_expedientes`.`apellidom`) AS nombre
    , `ospos_sales_suspended`.`practica_id`
    , `ospos_sales_suspended`.`sale_time`
    , `ospos_sales_suspended_payments`.`sucursal_id`
    , ospos_sales_suspended_payments.pago
FROM
    `ospos_sales_suspended`
    INNER JOIN `ospos_expedientes`
        ON (`ospos_sales_suspended`.`customer_id` = `ospos_expedientes`.`id`)
    INNER JOIN `ospos_sales_suspended_payments`
        ON (`ospos_sales_suspended_payments`.`sale_id` = `ospos_sales_suspended`.`sale_id`)
WHERE DATE(`ospos_sales_suspended_payments`.fecha) = '$dia'
    AND  `ospos_sales_suspended`.practica_id='$practica_id'
    and `ospos_sales_suspended_payments`.`sucursal_id`='$sucursal_id'
    ;");
    $datos_anticipos=array();
    while ($row=mysql_fetch_array($sql))
    {
        $datos_anticipos[]=$row;
    }


    $sql = mysqli_query("
    SELECT
        opciones.id,
        opciones.nombre_opcion,
        opciones.tipo,
        SUM(payments.payment_amount) AS pago
    FROM lista_opciones opciones
    LEFT JOIN ospos_sales_payments payments
        ON opciones.nombre_opcion = payments.payment_type
    LEFT JOIN ospos_sales sales
        ON payments.sale_id = sales.sale_id
    WHERE
        opciones.activo = 1
        AND opciones.grupo = 'forma_pago'
        AND DATE(sales.sale_time) = '$dia'
        AND sales.practica_id = '$practica_id'
        ANd sales.sucursal_id = '$sucursal_id'
        AND sales.status = 1
    GROUP BY opciones.id, opciones.nombre_opcion, opciones.tipo
    ORDER BY opciones.id
    ");
    $datos_pago =array();
    $deposito=0;
    $ingreso=0;

    while ($row=mysql_fetch_array($sql)){
        $datos_pago[$row['id']]=$datos_pago[$row['id']] +$row['pago'];
        if($row['tipo']==1) $deposito=+ $row['pago'];
        $ingreso+=$row['pago'];
    }



    $sql = mysqli_query("
    SELECT
        opciones.id,
        opciones.nombre_opcion,
        opciones.tipo,
        SUM(suspended_payments.pago) AS pago
    FROM lista_opciones opciones
    LEFT JOIN ospos_sales_suspended_payments suspended_payments
        ON opciones.nombre_opcion = suspended_payments.payment_type
    WHERE 
        opciones.activo = 1
        AND opciones.grupo = 'forma_pago'
        AND DATE(suspended_payments.fecha) = '$dia'
        AND suspended_payments.practica_id = '$practica_id'
        AND suspended_payments.sucursal_id = '$sucursal_id'
    GROUP BY opciones.id, opciones.nombre_opcion, opciones.tipo
    ORDER BY opciones.id
    ");

while ($row=mysql_fetch_array($sql)){
    $datos_pago[$row['id']]=$datos_pago[$row['id']] +$row['pago'];
    if($row['tipo']==1) $deposito=+ $row['pago'];
    $ingreso+=$row['pago'];
}


// todas las formas de cobrar
    $sql = mysqli_query("SELECT
`lista_opciones`.`id`
,`lista_opciones`.`nombre_opcion`
FROM `lista_opciones`
WHERE (`lista_opciones`.`activo` =1
    AND `lista_opciones`.`grupo` ='forma_pago')
ORDER BY `lista_opciones`.`id`;");


    $pagos=array();
    while ($row=mysql_fetch_row($sql))
    {
        $pagos[]=$row;
    }


// comisiones
    $sql = mysqli_query("SELECT
    `ospos_sales`.`sucursal_id`
    , CONCAT( `users`.`nombre`,' '    , `users`.`apellidop`,' '    , `users`.`apellidom`) AS nombre
    , SUM(`ospos_sales_items`.`comision_servicio`) AS servicio
    , SUM(`ospos_sales_items`.`comision_materiales`) AS materiales
    , 0 as rservicio
    , 0 as rmaterial
    ,  `ospos_sales`.`dr_id`
FROM
    `ospos_sales_items`
    INNER JOIN `ospos_sales`
        ON (`ospos_sales_items`.`sale_id` = `ospos_sales`.`sale_id`)
    INNER JOIN `users`
        ON (`users`.`id` = `ospos_sales`.`dr_id`)
WHERE
     ospos_sales.status=1
     and DATE(`ospos_sales`.sale_time) = '$dia'
     and `ospos_sales`.`sucursal_id`='$sucursal_id'
     AND  `ospos_sales`.practica_id='$practica_id'
     AND ( `ospos_sales_items`.`comision_servicio`>0
    OR `ospos_sales_items`.`comision_materiales`>0)
GROUP BY `ospos_sales`.`sucursal_id`, `ospos_sales`.`dr_id`, `users`.`nombre`, `users`.`apellidop`, `users`.`apellidom`;");

    $comisiones=array();
    while ($row=mysql_fetch_assoc($sql))
    {
        $comisiones[]=$row;
    }

    $sql = mysqli_query("SELECT
     `referidos`.`doctor`
    , CONCAT( `users`.`nombre`,' '    , `users`.`apellidop`,' '    , `users`.`apellidom`) AS nombre
    , SUM(`ospos_sales_items`.`referido_servicio`) as rs
    , SUM(`ospos_sales_items`.`referido_materiales`) as rm
    , 0 as encontrado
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
                and DATE(`ospos_sales`.sale_time) ='$dia'
                and `ospos_sales`.`sucursal_id`='$sucursal_id'
                and ospos_sales.status=1
                GROUP BY `referidos`.`doctor`, `users`.`nombre`, `users`.`apellidop`, `users`.`apellidom`;

                ");

    $referidos=array();
    while ($row=mysql_fetch_assoc($sql))
    {
        $referidos[]=$row;
    }

    for($i=0;$i<count($comisiones);$i++){
        for($j=0;$j<count($referidos);$j++){
            if($comisiones[$i]['dr_id']==$referidos[$j]['doctor']){
                $comisiones[$i]['rservicio']=$referidos[$j]['rs'];
                $comisiones[$i]['rmaterial']=$referidos[$j]['rm'];
                unset($referidos[$j]);
            }
        }
    }

    for($j=0;$j<count($referidos);$j++){

        $reglon=array(
            'sucursal_id' => $sucursal_id,
            'nombre' => $referidos[$j]['nombre'],
            'servicio' => 0,
            'materiales' => 0 ,
            'rservicio' => $referidos[$j]['rs'] ,
            'rmaterial' => $referidos[$j]['rm'] ,
            'dr_id' => $referidos[$j]['doctor']
        );
        $comisiones[]=$reglon;
    }


    tabulador_corte($sucursal_info,date('m/d/Y'),$tabular_data,$datos_pago,$pagos,$ingreso,$comisiones,$referidos,$datos_anticipos);
}
?>
