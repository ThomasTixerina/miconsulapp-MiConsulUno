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

             /*<li<?php echo ((isset($_GET["t"]) && $_GET["t"]=="corte"))?' class="currnav"':''; ?>><a href="index.php/reports/corte_diario">Corte diario</a></li>
            */?>
        </ul>
    </div>
<div id="welcome_message"><?php //echo $this->lang->line('reports_welcome_message'); ?></div>
<ul id="report_list">
<?php if (isset($_GET["t"]) && $_GET["t"]=="corte"){ ?>
	<li>&nbsp;
		<ul>
			<li><a href="<?php echo site_url('reports/alfonso_corte');?>">Corte diario</a></li>
		</ul>
	</li>
    <?php }?>
	
<?php if (isset($_GET["t"]) && $_GET["t"]=="resumen"){ ?>
	<li>&nbsp;
		<ul>
            <li><a href="<?php echo site_url('reports/sniper_general');?>">General</a></li>
            <li><a href="<?php echo site_url('reports/sniper_servicios');?>">Servicios Generales</a></li>
            <li><a href="<?php echo site_url('reports/sniper_doctores');?>">Servicios Doctores</a></li>
            <li><a href="<?php echo site_url('reports/sniper_pacientes');?>">Servicios Pacientes</a></li>
<!--			
            <li><a href="<?php echo site_url('reports/summary_sales');?>"><?php echo $this->lang->line('reports_sales'); ?></a></li>
			<li><a href="<?php echo site_url('reports/summary_customers');?>"><?php echo $this->lang->line('reports_customers'); ?></a></li>
			<li><a href="<?php echo site_url('reports/summary_items');?>"><?php echo $this->lang->line('reports_items'); ?></a></li>
			<li><a href="<?php echo site_url('reports/summary_employees');?>">Doctores/personal</a></li>
			<li><a href="<?php echo site_url('reports/summary_discounts');?>"><?php echo $this->lang->line('reports_discounts'); ?></a></li>
			<li><a href="<?php echo site_url('reports/summary_payments');?>"><?php echo $this->lang->line('reports_payments'); ?></a></li>
			<li><a href="<?php echo site_url('reports/summary_sucursal');?>">Ubicaci&oacute;n</a></li>
-->
		</ul>
	</li>
    <?php }?>
	
<?php



if (isset($_GET["t"]) && $_GET["t"]=="detallados" && $cargo==1){

?>
	<li>&nbsp;
		<ul>
            <li><a href="<?php echo site_url('reports/sniper_detallado');?>">Detalle</a></li>
        
<?php /*        
			<li><a href="<?php echo site_url('reports/detailed_sales');?>"><?php echo $this->lang->line('reports_sales'); ?></a></li>
			<li><a href="<?php echo site_url('reports/detailed_suspended');?>">Anticipos pendientes de pagar</a></li>
			<li><a href="<?php echo site_url('reports/detailed_receivings');?>"><?php echo $this->lang->line('reports_receivings'); ?></a></li>
			<li><a href="<?php echo site_url('reports/specific_customer');?>"><?php echo $this->lang->line('reports_customer'); ?></a></li>
			<li><a href="<?php echo site_url('reports/specific_employee');?>">Doctor/personal</a></li>
                        <li><a href="<?php echo site_url('reports/specific_sucursal');?>">Ubicaci&oacute;n</a></li>
*/?>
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
