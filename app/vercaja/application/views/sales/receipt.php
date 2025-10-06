<?php $this->load->view("partial/header"); ?>
<?php
if (isset($error_message))
{
	echo '<h1 style="text-align: center;">'.$error_message.'</h1>';
	exit;
}
?>
<style>
    @media print {
  body *, #receipt_wrapper .hide {
    visibility:hidden;
  }
  #receipt_wrapper, #receipt_wrapper * {
    visibility:visible;
  }
  #receipt_wrapper {
    position:absolute;
    left:0;
    top:0;
  }
}
</style>
<script type="text/javascript">

$(document).ready(function() {	
        
        $("#imprimir").click(function(){
            window.print();
            $("#imprimir").show();
        });
});
</script>

<div class="btn btn-info" id="imprimir">Imprimir recibo</div>
<a href="?a=caja" class="btn btn-info" id="volver_caja">Volver a la caja</a>
<div id="receipt_wrapper">
	<div id="receipt_header">
        <div id="company_name"><?php echo $company; //$this->config->item('company'); ?></div>
		<div id="company_address"><?php echo $rfc;  ?></div>
		<div id="company_address"><?php echo nl2br($direccion);//nl2br($this->config->item('address')); ?></div>
		<div id="sale_receipt"><?php echo ($is_suspended=="true")?"Recibo de Anticipo":$receipt_title; ?></div>
		<div id="sale_time"><?php echo $transaction_time ?></div>
	</div>
	<div id="receipt_general_info">
            <div id="sucursal"><b>Ubicaci&oacute;n:</b> <?php echo $sucursal; ?> - - <b>Tel&eacute;fono:</b> <?php echo $sucursal_tel; ?></div>
            <div id="sucursal"><b>Direcci&oacute;n:</b> <?php echo $sucursal_dir; ?></div>
		<?php if(isset($customer))
		{
		?>
			<div id="customer"><b><?php echo $this->lang->line('customers_customer').":</b> ".$customer; ?></div>
		<?php
		}
		?>
		<?php /*<div id="sale_id"><?php echo $this->lang->line('sales_id').": ".$sale_id; ?></div> */ ?>
		<div id="employee"><b><?php /*echo $this->lang->line('employees_employee').*/ echo "Recepci&oacute;n:</b> ".$employee; ?></div>
        <div id="doctor"><b><?php echo "Atendi&oacute;:</b> ". $doctor; ?></div>
	</div>

	<table id="receipt_items">
	<tr>
	<?php /*<th style="width:25%;"><?php echo $this->lang->line('sales_item_number'); ?></th>*/?>
	<th style="width:40%;"><?php echo "Concepto";//echo $this->lang->line('items_item'); ?></th>
	<th style="width:20%;"><?php echo $this->lang->line('common_price'); ?></th>
	<th style="width:10%;text-align:center;"><?php echo $this->lang->line('sales_quantity'); ?></th>
	<th style="width:10%;text-align:center;">Desc.</th>
	<th style="width:20%;text-align:right;"><?php echo $this->lang->line('sales_total'); ?></th>
	</tr>
	<?php
	foreach(array_reverse($cart, true) as $line=>$item)
	{
	?>
		<tr>
		<?php /*<td><?php echo $item['item_number']; ?></td>*/?>
		<td><span class='long_name'><?php echo $item['name']; ?></span><span class='short_name'><?php echo character_limiter($item['name'],500); ?></span></td>
		<td><?php echo to_currency($item['price']); ?></td>
		<td style='text-align:center;'><?php echo $item['quantity']; ?></td>
		<td style='text-align:center;'><?php echo $item['discount']; ?>%</td>
		<td style='text-align:right;'><?php echo to_currency($item['price']*$item['quantity']-$item['price']*$item['quantity']*$item['discount']/100); ?></td>
		</tr>

	    <tr>
	    <td colspan="2" align="center"><?php echo $item['description']; ?></td>
		<td colspan="2" ><?php echo $item['serialnumber']; ?></td>
		<td colspan="2"><?php echo '&nbsp;'; ?></td>
	    </tr>

	<?php
	}
	?>
	<tr>
	<td colspan="4" style='text-align:right;border-top:2px solid #000000;'><?php echo $this->lang->line('sales_sub_total'); ?></td>
	<td colspan="2" style='text-align:right;border-top:2px solid #000000;'><?php echo to_currency($subtotal); ?></td>
	</tr>

	<?php foreach($taxes as $name=>$value) { ?>
		<tr>
			<td colspan="4" style='text-align:right;'><?php echo $name; ?>:</td>
			<td colspan="2" style='text-align:right;'><?php echo to_currency($value); ?></td>
		</tr>
	<?php }; ?>

	<tr>
	<td colspan="4" style='text-align:right;'><?php echo $this->lang->line('sales_total'); ?></td>
	<td colspan="2" style='text-align:right'><?php echo to_currency($total); ?></td>
	</tr>

    <tr><td colspan="6">&nbsp;</td></tr>

	<?php
		foreach($payments as $payment_id=>$payment)
	{ ?>
		<tr>
		<td colspan="2" style="text-align:right;"><?php echo $this->lang->line('sales_payment'); ?></td>
		<td colspan="2" style="text-align:right;"><?php $splitpayment=explode(':',$payment['payment_type']); echo $splitpayment[0]; ?> </td>
		<td colspan="2" style="text-align:right"><?php echo to_currency( $payment['payment_amount'] * -1 ); ?>  </td>
	    </tr>
	<?php
	}
	?>

    <tr><td colspan="6">&nbsp;</td></tr>

	<tr>
		<td colspan="4" style='text-align:right;'><?php echo ($is_suspended=="true")?"Pendiente de pagar:":$this->lang->line('sales_change_due'); ?></td>
		<td colspan="2" style='text-align:right'><?php echo  ($is_suspended=="true")?substr($amount_change,1):$amount_change; ?></td>
	</tr>

	</table>
<?php /*
	<div id="sale_return_policy">
	<?php echo nl2br($this->config->item('return_policy')); ?>
	</div>
	<div id='barcode'>
	<?php echo "<img src='index.php/barcode?barcode=$sale_id&text=$sale_id&width=250&height=50' />"; ?>
	</div>*/ ?>
</div>

<?php $this->load->view("partial/footer"); ?>

<?php if ($this->Appconfig->get('print_after_sale'))
{
?>
<script type="text/javascript">
$(window).load(function()
{
	window.print();
});
</script>
<?php
}
?>