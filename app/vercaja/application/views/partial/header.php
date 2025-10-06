<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
        "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<base href="<?php echo base_url();?>" />
	<title><?php echo $this->config->item('company'); ?></title>
	<link rel="stylesheet" rev="stylesheet" href="<?php echo base_url();?>css/ospos.css" />
	<link rel="stylesheet" rev="stylesheet" href="<?php echo base_url();?>css/ospos.css" />
	<link rel="stylesheet" href="../css/miconsulnav.css" type="text/css" media="all">
	<link rel="stylesheet" href="../css/table.css" type="text/css" media="all">
	<link rel="stylesheet" rev="stylesheet" href="<?php echo base_url();?>css/ospos_print.css"  media="print"/>
	<script>BASE_URL = '<?php echo site_url(); ?>';</script>
	<script src="<?php echo base_url();?>js/jquery-1.2.6.min.js" type="text/javascript" language="javascript" charset="UTF-8"></script>
	<script src="<?php echo base_url();?>js/jquery.color.js" type="text/javascript" language="javascript" charset="UTF-8"></script>
	<script src="<?php echo base_url();?>js/jquery.metadata.js" type="text/javascript" language="javascript" charset="UTF-8"></script>
	<script src="<?php echo base_url();?>js/jquery.form.js" type="text/javascript" language="javascript" charset="UTF-8"></script>
	<script src="<?php echo base_url();?>js/jquery.tablesorter.min.js" type="text/javascript" language="javascript" charset="UTF-8"></script>
	<script src="<?php echo base_url();?>js/jquery.ajax_queue.js" type="text/javascript" language="javascript" charset="UTF-8"></script>
	<script src="<?php echo base_url();?>js/jquery.bgiframe.min.js" type="text/javascript" language="javascript" charset="UTF-8"></script>
	<script src="<?php echo base_url();?>js/jquery.autocomplete.js" type="text/javascript" language="javascript" charset="UTF-8"></script>
	<script src="<?php echo base_url();?>js/jquery.validate.min.js" type="text/javascript" language="javascript" charset="UTF-8"></script>
	<script src="<?php echo base_url();?>js/jquery.jkey-1.1.js" type="text/javascript" language="javascript" charset="UTF-8"></script>
	<script src="<?php echo base_url();?>js/thickbox.js" type="text/javascript" language="javascript" charset="UTF-8"></script>
	<script src="<?php echo base_url();?>js/common.js" type="text/javascript" language="javascript" charset="UTF-8"></script>
	<script src="<?php echo base_url();?>js/manage_tables.js" type="text/javascript" language="javascript" charset="UTF-8"></script>
	<script src="<?php echo base_url();?>js/swfobject.js" type="text/javascript" language="javascript" charset="UTF-8"></script>
<!--	<script src="--><?php //echo base_url();?><!--js/date.js" type="text/javascript" language="javascript" charset="UTF-8"></script>      -->
	<script src="<?php echo base_url();?>js/datepicker.js" type="text/javascript" language="javascript" charset="UTF-8"></script>
    <link rel="stylesheet" media="screen" type="text/css" href="<?php echo base_url();?>css/datepicker.css" />
    <link href='<?php echo base_url();?>css/autocomplete.css'  rel='stylesheet' type='text/css'>
    
    <script src='<?php echo base_url();?>js/jquery.autocomplete.js' type="text/javascript" charset="utf-8"></script>
   <script type="application/javascript">
       function actualizar(numero){
           $('#infodoctor' + numero).html("&nbsp;<br>&nbsp;");
           $('#infodoctor' + numero).show();
           $('#infodoctor' + numero).addClass('load');
           $.post("<?php echo base_url();?>/detalle.php?id=0", {registro: numero}, function(data){

               if(data.length >0) {
                   $('#infodoctor' + numero).fadeIn();
                   $('#infodoctor' + numero).html(data);
                   $('#infodoctor' + numero).removeClass('load');
               }
           });
       }



   </script>


<style type="text/css">
.barra {
    border-bottom-style: solid;
    border-bottom-color: #000;
    border-bottom-width: 1px;
}
.caja {
    border: 1px solid #000;
}
.cajafantasma {
    border: 0px solid #FFF;
}
.separador {
    height: 26px;
}
.separador2 {
    height: 26px;
}
.separador3 {
    height: 3px;
}
</style>    
	
<style type="text/css">
html {
    overflow: auto;
}
</style>

</head>
<body style="background-color:white;">
<?php /* ?>
<div id="menubar">
	<div id="menubar_container">
		<div id="menubar_company_info">
		<span id="company_title"><?php echo $this->config->item('company'); ?></span><br />
	</div>

		<div id="menubar_navigation">
			<?php
			foreach($allowed_modules->result() as $module)
			{
			?>
			<div class="menu_item">
				<a href="<?php echo site_url("$module->module_id");?>">
				<img src="<?php echo base_url().'images/menubar/'.$module->module_id.'.png';?>" border="0" alt="Menubar Image" /></a><br />
				<a href="<?php echo site_url("$module->module_id");?>"><?php echo $this->lang->line("module_".$module->module_id) ?></a>
			</div>
			<?php
			}
			?>
		</div>

		<div id="menubar_footer">
        <?php
                $this->load->model('Employee');
		$data['user_info']=$this->Employee->get_logged_in_employee_info();
        $practica_id = $data['user_info']->practica_id;
        echo $practica_id;
        ?>
		<?php echo $this->lang->line('common_welcome')." $user_info->first_name $user_info->last_name! | $user_info->practica_id"; ?>
		<?php echo anchor("home/logout",$this->lang->line("common_logout")); ?>
		</div>

		<div id="menubar_date">
		<?php echo date('F d, Y h:i a') ?>
		</div>

	</div>
</div>
<?php */ ?>
<div id="content_area_wrapper">
<div id="content_area">
