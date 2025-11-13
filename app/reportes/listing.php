<?php
include("../db.php");
include("../codigos.php");
error_reporting(-1);

$sql = mysqli_query("SELECT practica_id,cargo,id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];
$cargo = $row["cargo"];
$id = $row["id"];

$sql = mysqli_query("SELECT permisos FROM practica WHERE id='".$practica_id."';");
$row = mysql_fetch_assoc($sql);
$permisos=$row["permisos"];

include("partes/header.php");

if(!permisos('basico',$permisos))    {
?>
    <div class="miconsulnav">
        <ul>
            <li<?php echo ((isset($_GET["t"]) && $_GET["t"]=="graficos"))?' class="currnav"':''; ?>><a href="listing.php?t=corte">Corte</a></li>
            <li<?php echo ((isset($_GET["t"]) && $_GET["t"]=="resumen"))?' class="currnav"':''; ?>><a href="listing.php?t=resumen">Resumen</a></li>
            <?php
            if($cargo==1){ ?>
            <li<?php echo ((isset($_GET["t"]) && $_GET["t"]=="detallados"))?' class="currnav"':''; ?>><a href="listing.php?t=detallados">Detalle</a></li>
            <?php
            }
            ?>
        </ul>
    </div>
<?php
} else {
    echo '<div class="miconsulnav"><ul>';
    $permisosl=$_SESSION["permisos"];
    if(permisos('ProR100',$permisosl)){echo '<li'.(((isset($_GET["t"]) && $_GET["t"]=="graficos"))?' class="currnav"':'').'><a href="listing.php?t=corte">Corte</a></li>';}
    if(permisos('ProR110;ProR120;ProR130;ProR190;ProR140;ProR150',$permisosl)){echo '<li'.(((isset($_GET["t"]) && $_GET["t"]=="resumen"))?' class="currnav"':'').'><a href="listing.php?t=resumen">Resumen</a></li>';}
    if(permisos('ProR160;ProRR160;ProR170;ProR180;ProR190',$permisosl)){echo '<li'.(((isset($_GET["t"]) && $_GET["t"]=="detallados"))?' class="currnav"':'').'><a href="listing.php?t=detallados">Detalle</a></li>';}
}
?>
</ul>
</div>
<div id="welcome_message">
<ul id="report_list">
<?php
    if(!permisos('basico',$permisos))    {
    if (isset($_GET["t"]) && $_GET["t"]=="corte"){
    ?>
			<li><a href="../reportes/corte.php">Corte diario</a></li>
    <?php
    }
    if (isset($_GET["t"]) && $_GET["t"]=="resumen"){ ?>
            <li><a href="../reportes/general.php">General</a></li>
            <li><a href="../reportes/general_s.php">General por Sucursal</a></li>
            <li><a href="../reportes/general_d.php">Por descuento</a></li>
            <li><a href="../reportes/servicios.php">Servicios Generales</a></li>
            <li><a href="../reportes/doctores.php">Servicios Doctores</a></li>
            <li><a href="../reportes/referidos.php">Servicios Referidos</a></li>
            <li><a href="../reportes/pacientes.php">Servicios Pacientes</a></li>
    <?php }
    if (isset($_GET["t"]) && $_GET["t"]=="detallados" && $cargo==1){
    ?>
            <li><a href="../reportes/detalle.php">Detalle</a></li>
            <li><a href="../reportes/cancelados.php">Cancelados</a></li>
            <li><a href="../a_reportes/index.php">Pivot 1</a></li>
            <li><a href="../b_reportes/index.php">Pivot 2</a></li>
    <?php }
    } else{

 if (isset($_GET["t"]) && $_GET["t"]=="corte" && permisos('ProR100',$permisosl)){
	echo '
			<li><a href="../reportes/corte.php">Corte diario</a></li>
	';
    }
    if (isset($_GET["t"]) && $_GET["t"]=="resumen" && permisos('ProR110;ProR120;ProR130;ProR190;ProR140;ProR150',$permisosl)){
            if(permisos('ProR110',$permisosl)){echo '<li><a href="../reportes/general.php">General</a></li>';}
            if(permisos('ProR120',$permisosl)){echo '<li><a href="../reportes/general_s.php">General por Sucursal</a></li>';}
            if(permisos('ProR130',$permisosl)){echo '<li><a href="../reportes/servicios.php">Servicios Generales</a></li>';}
            if(permisos('ProR190',$permisosl)){echo '<li><a href="../reportes/general_d.php">Por descuento</a></li>';}
            if(permisos('ProR140',$permisosl)){echo '<li><a href="../reportes/doctores.php">Servicios Doctores</a></li>';}
            if(permisos('ProRR140',$permisosl)){echo '<li><a href="../reportes/referidos.php">Servicios Referidos</a></li>';}
            if(permisos('ProR150',$permisosl)){echo '<li><a href="../reportes/pacientes.php">Servicios Pacientes</a></li>';}
    }
if (isset($_GET["t"]) && $_GET["t"]=="detallados" && permisos('ProR160;ProRR160;ProR170;ProR180;ProR190',$permisosl) ){
    if(permisos('ProR160',$permisosl)){echo '<li><a href="../reportes/detalle.php">Detalle</a></li>';}
    if(permisos('ProR170',$permisosl)){echo '<li><a href="../reportes/cancelados.php">Cancelados</a></li>';}
    if(permisos('ProR180',$permisosl)){echo '<li><a href="../a_reportes/index.php">Pivot 1</a></li>';}
    if(permisos('ProR190',$permisosl)){echo '<li><a href="../b_reportes/index.php">Pivot 2</a></li>';}
    }
    }
?>
</ul>
