<?php


$this->load->view("partial/header");

$resultado= $this->db->query("SELECT cargo FROM users WHERE id='".$this->session->userdata('person_id')."'");
$row=$resultado->row_array();
$cargo=$row["cargo"];



?>
    <div class="miconsulnav">
        <ul>
            <li<?php echo ((isset($_GET["t"]) && $_GET["t"]=="graficos"))?' class="currnav"':''; ?>><a href="index.php/reports?t=corte"><?php echo $this->lang->line('reports_corte'); ?></a></li>
            <li<?php echo ((isset($_GET["t"]) && $_GET["t"]=="resumen"))?' class="currnav"':''; ?>><a href="index.php/reports?t=resumen"><?php echo $this->lang->line('reports_summary_reports'); ?></a></li>
            <?php
            if($cargo==1){ ?>
            <li<?php echo ((isset($_GET["t"]) && $_GET["t"]=="detallados"))?' class="currnav"':''; ?>><a href="index.php/reports?t=detallados"><?php echo $this->lang->line('reports_detailed_reports'); ?></a></li>
            <?php
            }
            ?>
        </ul>
    </div>
<div id="welcome_message"><?php //echo $this->lang->line('reports_welcome_message'); ?></div>
<ul id="report_list">
<?php if (isset($_GET["t"]) && $_GET["t"]=="corte"){ ?>
	<li>&nbsp;
		<ul>
			<li><a href="../reportes/corte.php">Corte diario</a></li>
		</ul>
	</li>
    <?php }?>
<?php if (isset($_GET["t"]) && $_GET["t"]=="resumen"){ ?>
	<li>&nbsp;
		<ul>
            <li><a href="../reportes/general.php">General</a></li>
            <li><a href="../reportes/general_s.php">General por Sucursal</a></li>
            <li><a href="../reportes/general_d.php">Por descuento</a></li>
            <li><a href="../reportes/servicios.php">Servicios Generales</a></li>
            <li><a href="../reportes/doctores.php">Servicios Doctores</a></li>
            <li><a href="../reportes/pacientes.php">Servicios Pacientes</a></li>
		</ul>
	</li>
    <?php }?>
<?php
if (isset($_GET["t"]) && $_GET["t"]=="detallados" && $cargo==1){
?>
	<li>&nbsp;
		<ul>
            <li><a href="../reportes/detalle.php">Detalle</a></li>
            <li><a href="../reportes/cancelados.php">Cancelados</a></li>
            <li><a href="../a_reportes/index.php">Pivot 1</a></li>
            <li><a href="../b_reportes/index.php">Pivot 2</a></li>

		</ul>
	
	</li>
    <?php }?>
	<?php /*
	<li><h3><?php echo $this->lang->line('reports_inventory_reports'); ?></h3>
		<ul>
			<li><a href="<?php echo site_url('reports/inventory_low');?>"><?php echo $this->lang->line('reports_low_inventory'); ?></a></li>
			<li><a href="<?php echo site_url('reports/inventory_summary');?>"><?php echo $this->lang->line('reports_inventory_summary'); ?></a></li>
		</ul>
	</li>*/?>


</ul>
<?php
if(isset($error))
{
	echo "<div class='error_message'>".$error."</div>";
}
?>
<?php $this->load->view("partial/footer"); ?>

<script type="text/javascript" language="javascript">
$(document).ready(function()
{
});
</script>
