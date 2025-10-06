<?php $this->load->view("partial/header"); ?>
         <div class="miconsulnav">
          <ul><?php /*<li<?php echo ((isset ($_GET["t"]) && $_GET["t"]=="caja"))?' class="currnav"':''; ?>><a href="index.php/sales"><?php echo $this->lang->line('sales_register'); ?></a></li>
          */?><li style="visibility:hidden;height:26px;">&nbsp;</li></ul>
        </div>
                
        
<?php
if(isset($error))
{
	echo "<div class='error_message'>".$error."</div>";
}

if (isset($warning))
{
//	echo "<div class='warning_mesage'>".$warning."</div>";
}

if (isset($success))
{
	echo "<div class='success_message'>".$success."</div>";
}
?>
<div id="register_wrapper">
<?php //echo form_open("sales/change_mode",array('id'=>'mode_form')); ?>
	<span><?php //echo $this->lang->line('sales_mode') ?></span>
<?php //echo form_dropdown('mode',$modes,$mode,'onchange="$(\'#mode_form\').submit();"'); ?>
<div id="show_suspended_sales_button">
	<?php echo anchor("sales/suspended/width:555",
	"<div class='btn btn-primary'>".$this->lang->line('sales_suspended_sales')."</div>",
	array('class'=>'thickbox none','title'=>$this->lang->line('sales_suspended_sales')));
	?>
</div>
</form>
<?php echo form_open("sales/add",array('id'=>'add_item_form')); ?>
<label id="item_label" for="item">

<?php
if($mode=='sale')
{
	echo $this->lang->line('sales_find_or_scan_item');
}
else
{
	echo $this->lang->line('sales_find_or_scan_item_or_receipt');
}
?>
</label>
<?php echo form_input(array('name'=>'item','id'=>'item','size'=>'40','style'=>($this->session->userdata('sucursal')!=-1?'display:':'display:none;')));?>
<div id="new_item_button_register" ><?php
//                                               echo $this->session->userdata('sucursal');
                                           ?></div>

</form>
<table id="register">
<thead>
<tr>
<?php /*<th style="width:30%;"><?php echo $this->lang->line('sales_item_number'); ?></th> */ ?>
<th style="width:41%;"><?php echo $this->lang->line('sales_item_name'); ?></th>
<th style="width:11%;"><?php echo $this->lang->line('sales_price'); ?></th>
<th style="width:11%;"><?php echo $this->lang->line('sales_quantity'); ?></th>
<th style="width:11%;"><?php echo $this->lang->line('sales_discount'); ?></th>
<th style="width:15%;"><?php echo $this->lang->line('sales_total'); ?></th>
<?php /*<th style="width:11%;"><?php echo $this->lang->line('sales_edit'); ?></th>*/?>
<th style="width:11%;"><?php echo $this->lang->line('common_delete'); ?></th>
</tr>
</thead>
<tbody id="cart_contents">
<?php
if(count($cart)==0)
{
?>
<tr><td colspan='8'>
<div class='warning_message' style='padding:7px;'><?php echo $this->lang->line('sales_no_items_in_cart'); ?></div>
</tr></tr>
<?php
}
else
{


	foreach(array_reverse($cart, true) as $line=>$item)
	{
		$cur_item_info = $this->Item->get_info($item['item_id']);
		echo form_open("sales/edit_item/$line");
	?>
		<tr>
		
		<?php /*<td><?php echo $item['item_number']; ?></td> */ ?>
		<td style="align:center;"><?php echo $item['name']; ?><br /> <!--[<?php echo $cur_item_info->quantity; ?> in stock] --></td>



		<?php if ($items_module_allowed)
		{
		?>
			<td><?php echo form_input(array('name'=>'price','value'=>$item['price'],'size'=>'6'));?></td>
		<?php
		}
		else
		{
		?>
			<td><?php echo $item['price']; ?></td>
                        <?php echo form_hidden('materiales',$item['materiales']);?>
			<?php echo form_hidden('price',$item['price']); ?>
		<?php
		}
		?>

		<td>
		<?php
        	if($item['is_serialized']==1)
        	{
        		echo $item['quantity'];
        		echo form_hidden('quantity',$item['quantity']);
        	}
        	else
        	{
        		echo form_input(array('name'=>'quantity','value'=>$item['quantity'],'size'=>'2'))."<br>";
                        echo form_submit("edit_item", "Modif. cant.","class='btn btn-primary btn-mini'");
        	}
		?>
		</td>

		<td><?php echo form_input(array('name'=>'discount','value'=>$item['discount'],'size'=>'3'))."<br>";
//                echo $item['descuento_efectivo'].'<br>';
                echo form_submit("edit_item", "Modif. cant.","class='btn btn-primary btn-mini'");?></td>
		<td><?php echo to_currency($item['price']*$item['quantity']-$item['price']*$item['quantity']*$item['discount']/100); ?></td>
		<?php /*<td><?php echo form_submit("edit_item", $this->lang->line('sales_edit_item'),"class='btn btn-primary btn-mini'");?></td>*/?>
        <td><?php echo anchor("sales/delete_item/$line",'['.$this->lang->line('common_delete').']');?></td>
		</tr>

<?php
// no anotar estos datos
 if(sin_uso==1){    
 ?>
		<tr>
		<td style="color:#2F4F4F";><?php echo $this->lang->line('sales_description_abbrv').':';?></td>
		<td colspan=2 style="text-align:left;">

		<?php
        	if($item['allow_alt_description']==1)
        	{
        		echo form_input(array('name'=>'description','value'=>$item['description'],'size'=>'20'));
        	}
        	else
        	{
				if ($item['description']!='')
				{
					echo $item['description'];
        			echo form_hidden('description',$item['description']);
        		}
        		else
        		{
        			echo 'N/A';
        			echo form_hidden('description','');
        		}
        	}
		?>
		</td>
		<td>&nbsp;</td>
		<td style="color:#2F4F4F";>
		<?php
        	if($item['is_serialized']==1)
        	{
				echo $this->lang->line('sales_serial').':';
			}
		?>
		</td>
		<td colspan=3 style="text-align:left;">
		<?php
        	if($item['is_serialized']==1)
        	{
        		echo form_input(array('name'=>'serialnumber','value'=>$item['serialnumber'],'size'=>'20'));
			}
			else
			{
				echo form_hidden('serialnumber', '');
			}
		?>
		</td>


		</tr>
<?php
    }     
 ?>
		<tr style="height:3px">
		<td colspan=8 style="background-color:white"> </td>
		</tr>		</form>
	<?php
	}
}
?>
</tbody>
</table>
</div>


<div id="overall_sale">
	<?php
	if(isset($customer))
	{
		echo '<div style="width:100px">'.$this->lang->line("sales_customer").': </div><b>'.$customer. '</b>&nbsp;';
		echo anchor("sales/remove_customer",'['.$this->lang->line('common_remove').' '.$this->lang->line('customers_customer').']<br />');
	}
	else
	{
		echo form_open("sales/select_customer",array('id'=>'select_customer_form')); ?>
		<label id="customer_label" for="customer"><span style="width: 150px;"><?php echo $this->lang->line('sales_select_customer'); ?></span></label>
		<?php echo form_input(array('name'=>'customer','id'=>'customer','size'=>'30','value'=>"Escribe el nombre del paciente"));?>
		</form>
		<div style="margin-top:5px;text-align:center;">
        
		<h3 style="margin: 5px 0 5px 0"><?php echo $this->lang->line('common_or'); ?></h3>
		<?php echo anchor("customers/view/-1/width/450",
		"<div class='btn btn-info' style='margin:0 auto;'><span>".$this->lang->line('sales_new_customer')."</span></div>",
		array('class'=>'thickbox none','title'=>$this->lang->line('sales_new_customer')));
		?>
		</div>
        
        
		<div class="clearfix">&nbsp;</div>
		<?php
	}
	?>
    
    <?php
	if(isset($employee))
	{
		echo '<div style="width:100px">Dr. que atendi&oacute;: </div><b>'.$employee. '</b>&nbsp;';
		echo anchor("sales/remove_employee",'[Quitar doctor]<br />');
                if(isset($sucursal))
                {
                        echo '<div style="width:100px">Sucursal: </div><b>'.$sucursal. '</b>&nbsp;';
                        echo anchor("sales/remove_sucursal",'[Quitar sucursal]<br />');
                }else{
                    echo form_open("sales/select_sucursal",array('id'=>'select_sucursal_form')); ?>
                    <label id="sucursal_label" for="sucursal"><span style="width: 100px;">Ubicaci&oacute;n </span></label>
                    <?php echo form_input(array('name'=>'sucursal','id'=>'sucursal','size'=>'30','value'=>'Escribe el nombre de la ubicación'));?>
                    </form><?php
                }
	}
	else
	{
		echo form_open("sales/select_employee",array('id'=>'select_employee_form')); ?>
		<label id="employee_label" for="employee"><span style="width: 100px;">Dr. que atendi&oacute; </span></label>
		<?php echo form_input(array('name'=>'employee','id'=>'employee','size'=>'30','value'=>'Escribe el nombre del doctor'));?>
		</form>
        
        
		<div class="clearfix">&nbsp;</div>
		<?php
	}
	?>
	<div id='sale_details'>
		<div class="float_left" style="width:55%;"><?php echo $this->lang->line('sales_sub_total'); ?>:</div>
		<div class="float_left" style="width:45%;font-weight:bold;"><?php echo to_currency($subtotal); ?></div>

		<?php foreach($taxes as $name=>$value) { ?>
		<div class="float_left" style='width:55%;'><?php echo $name; ?>:</div>
		<div class="float_left" style="width:45%;font-weight:bold;"><?php echo to_currency($value); ?></div>
		<?php }; ?>

		<div class="float_left" style='width:55%;'><?php echo $this->lang->line('sales_total'); ?>:</div>
		<div class="float_left" style="width:45%;font-weight:bold;"><?php echo to_currency($total); ?></div>
	</div>




	<?php
	// Only show this part if there are Items already in the sale.
	if(count($cart) > 0)
	{
	?>

    	<div id="Cancel_sale">
		<?php echo form_open("sales/cancel_sale",array('id'=>'cancel_sale_form')); ?>
		<div class='btn btn-danger' id='cancel_sale_button' style='margin-top:5px;'>
			<span><?php echo $this->lang->line('sales_cancel_sale'); ?></span>
		</div>
    	</form>
    	</div>
		<div class="clearfix" style="margin-bottom:1px;">&nbsp;</div>
		<?php
		// Only show this part if there is at least one payment entered.
		if(count($payments) > 0)
		{
		?>
			<div id="finish_sale">
				<?php echo form_open("sales/complete",array('id'=>'finish_sale_form')); ?>
				<label id="comment_label" for="comment"><?php echo $this->lang->line('common_comments'); ?>:</label>
				<?php echo form_textarea(array('name'=>'comment', 'id' => 'comment', 'value'=>$comment,'rows'=>'4','cols'=>'23'));?>
				<br /><br />
				
				<?php
				
				if(!empty($customer_email))
				{
					echo $this->lang->line('sales_email_receipt'). ': '. form_checkbox(array(
					    'name'        => 'email_receipt',
					    'id'          => 'email_receipt',
					    'value'       => '1',
					    'checked'     => (boolean)$email_receipt,
					    )).'<br />('.$customer_email.')<br />';
				}
				 
				if ($payments_cover_total)
				{
					echo "<div class='btn btn-primary";
                                        echo (isset($customer)&&isset($employee)&&isset($sucursal))?"":" disabled";
                                        echo "' id='finish_sale_button' style='float:left;margin-top:5px;'><span>".$this->lang->line('sales_complete_sale')."</span></div>";
				}
				echo "<div class='btn btn-info' id='suspend_sale_button' style='float:right;margin-top:5px;'><span>".$this->lang->line('sales_suspend_sale')."</span></div>";
				echo form_hidden("suspended_sale_id",$this->session->userdata("suspended_sale_id"));
                                ?>
			</div>
			</form>
		<?php
		}
		?>



    <table width="100%"><tr>
    <td style="width:55%; "><div class="float_left"><?php echo 'Total de pago:' ?></div></td>
    <td style="width:45%; text-align:right;"><div class="float_left" style="text-align:right;font-weight:bold;"><?php echo to_currency($payments_total); ?></div></td>
	</tr>
	<tr>
	<td style="width:55%; "><div class="float_left" ><?php echo 'Pendiente de pago:' ?></div></td>
	<td style="width:45%; text-align:right; "><div class="float_left" style="text-align:right;font-weight:bold;"><?php echo to_currency($amount_due); ?></div></td>
	</tr></table>

	<div id="Payment_Types" >

		<div style="height:100px;">

			<?php echo form_open("sales/add_payment",array('id'=>'add_payment_form')); ?>
			<table width="100%">
			<tr>
			<td>
				<?php echo $this->lang->line('sales_payment').':   ';?>
			</td>
			<td>
				<?php echo form_dropdown( 'payment_type', $payment_options, array(), 'id="payment_types"' ); ?>
			</td>
			</tr>
			<tr>
			<td>
				<span id="amount_tendered_label"><?php echo $this->lang->line( 'sales_amount_tendered' ).': '; ?></span>
			</td>
			<td>
				<?php echo form_input( array( 'name'=>'amount_tendered', 'id'=>'amount_tendered', 'value'=>to_currency_no_money($amount_due), 'size'=>'10' ) );	?>
			</td>
			</tr>
        	</table>
			<div class='btn btn-info' id='add_payment_button' style='float:left;margin-top:5px;'>
				<span><?php echo $this->lang->line('sales_add_payment'); ?></span>
			</div>
		</div>
		</form>

		<?php
		// Only show this part if there is at least one payment entered.
		if(count($payments) > 0)
		{
		?>
	    	<table id="register">
	    	<thead>
			<tr>
			<th style="width:11%;"><?php echo $this->lang->line('common_delete'); ?></th>
			<th style="width:60%;"><?php echo $this->lang->line('sales_payment').':   ';?></th>
			<th style="width:18%;"><?php echo $this->lang->line('sales_quantity').':   ';?></th>


			</tr>
			</thead>
			<tbody id="payment_contents">
			<?php
				foreach($payments as $payment_id=>$payment)
				{
				echo form_open("sales/edit_payment/$payment_id",array('id'=>'edit_payment_form'.$payment_id));
				?>
	            <tr>
	            <td><?php echo anchor( "sales/delete_payment/$payment_id", '['.$this->lang->line('common_delete').']' ); ?></td>

							<td><?php echo $payment['payment_type']; ?></td>
							<td style="text-align:right;"><?php echo to_currency( $payment['payment_amount'] ); ?></td>


				</tr>
				</form>
				<?php
				}
				?>
			</tbody>
			</table>
		    <br />
		<?php
		}
		?>



	</div>

	<?php
	}
	?>
</div>
<div class="clearfix" style="margin-bottom:30px;">&nbsp;</div>


<?php $this->load->view("partial/footer"); ?>

<script type="text/javascript" language="javascript">
$(document).ready(function()
{
    $("#item").autocomplete('<?php echo site_url("sales/item_search"); ?>',
    {
    	minChars:2,
    	max:100,
    	selectFirst: false,
       	delay:10,
    	formatItem: function(row) {
			return row[1];
		}
    });

    $("#item").result(function(event, data, formatted)
    {
		$("#add_item_form").submit();
    });

	$('#item').focus();

	$('#item').blur(function()
    {
    	$(this).attr('value',"<?php echo $this->lang->line('sales_start_typing_item_name'); ?>");
    });

	$('#item,#customer,#employee,#sucursal').click(function()
    {
    	$(this).attr('value','');
    });

    $("#customer").autocomplete('<?php echo site_url("sales/customer_search"); ?>',
    {
    	minChars:3,
    	delay:10,
    	max:100,
    	formatItem: function(row) {
			return row[1];
		}
    });

    $("#customer").result(function(event, data, formatted)
    {
		$("#select_customer_form").submit();
    });

    $('#customer').blur(function()
    {
    	$(this).attr('value',"Escribe el nombre del paciente<?php //echo $this->lang->line('sales_start_typing_customer_name'); ?>");
    });
    
    $("#employee").autocomplete('<?php echo site_url("sales/employee_search"); ?>',
    {
    	minChars:2,
    	delay:10,
    	max:100,
    	formatItem: function(row) {
			return row[1];
		}
    });
    $("#employee").result(function(event, data, formatted)
    {
		$("#select_employee_form").submit();
    });

    $('#employee').blur(function()
    {
    	$(this).attr('value',"Escribe el nombre del doctor");
    });
    
    $("#sucursal").autocomplete('<?php echo site_url("sales/sucursal_search"); ?>',
    {
    	minChars:0,
    	delay:10,
    	max:100,
    	formatItem: function(row) {
			return row[1];
		}
    });
    $("#sucursal").result(function(event, data, formatted)
    {
		$("#select_sucursal_form").submit();
        
    });

    $('#sucursal').blur(function()
    {
    	$(this).attr('value',"Escribe el nombre de la sucursal");
    });
	
	$('#comment').change(function() 
	{
		$.post('<?php echo site_url("sales/set_comment");?>', {comment: $('#comment').val()});
	});
	
	$('#email_receipt').change(function() 
	{
		$.post('<?php echo site_url("sales/set_email_receipt");?>', {email_receipt: $('#email_receipt').is(':checked') ? '1' : '0'});
	});
	
	
    $("#finish_sale_button").click(function()
    {
        <?php if (isset($customer)&&isset($employee)&&isset($sucursal)){ ?>
    	if (confirm('<?php echo $this->lang->line("sales_confirm_finish_sale"); ?>'))
    	{
    		$('#finish_sale_form').submit();
                
    	}
        <?php } else { ?>
            alert('Paciente, Doctor y Sucursal deben ser asignadas.');
        <?php
        if (!isset($sucursal)){
            echo "$('#sucursal').focus();";
        }
        if (!isset($employee)){
            echo "$('#employee').focus();";
        }
        if (!isset($customer)){
            echo "$('#customer').focus();";
        }
        }?>
    });

	$("#suspend_sale_button").click(function()
	{
		if (confirm('<?php echo $this->lang->line("sales_confirm_suspend_sale"); ?>'))
    	{
			$('#finish_sale_form').attr('action', '<?php echo site_url("sales/suspend"); ?>');
    		$('#finish_sale_form').submit();
    	}
	});

    $("#cancel_sale_button").click(function()
    {
    	if (confirm('<?php echo $this->lang->line("sales_confirm_cancel_sale"); ?>'))
    	{
    		$('#cancel_sale_form').submit();
    	}
    });

	$("#add_payment_button").click(function()
	{
	   $('#add_payment_form').submit();
    });

	$("#payment_types").change(checkPaymentTypeGiftcard).ready(checkPaymentTypeGiftcard)
});

function post_item_form_submit(response)
{
	if(response.success)
	{
		$("#item").attr("value",response.item_id);
		$("#add_item_form").submit();
	}
}

function post_person_form_submit(response)
{
    if(response.success)
    {
        $("#customer").attr("value",response.person_id);
        $("#select_customer_form").submit();
    }
}
// para liga con conincidencia 
// alfonso 
function coincidencia_form_submit(response)
{
	if(response.success)
	{
		$("#customer").attr("value",response.person_id);
		$("#select_customer_form").submit();
	}
}



function checkPaymentTypeGiftcard()
{
	if ($("#payment_types").val() == "<?php echo $this->lang->line('sales_giftcard'); ?>")
	{
		$("#amount_tendered_label").html("<?php echo $this->lang->line('sales_giftcard_number'); ?>");
		$("#amount_tendered").val('');
		$("#amount_tendered").focus();
	}
	else
	{
		$("#amount_tendered_label").html("<?php echo $this->lang->line('sales_amount_tendered'); ?>");		
	}
}

</script>
