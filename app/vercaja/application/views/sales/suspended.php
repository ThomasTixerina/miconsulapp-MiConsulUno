<table id="suspended_sales_table">
	<tr>
		<?php /*<th><?php echo $this->lang->line('sales_suspended_sale_id'); ?></th>*/ ?>
		<th><?php echo $this->lang->line('sales_date'); ?></th>
		<th><?php echo $this->lang->line('sales_customer'); ?></th>
		<th>Atendi&oacute;</th>
		<th>Ubicaci&oacute;n</th>
		<th><?php echo $this->lang->line('sales_comments'); ?></th>
		<th><?php echo $this->lang->line('sales_unsuspend_and_delete'); ?></th>
	</tr>
	
	<?php
	foreach ($suspended_sales as $suspended_sale)
	{
	?>
		<tr>
			<?php /*<td><?php echo $suspended_sale['sale_id'];?></td> */?>
			<td><?php echo date('m/d/Y',strtotime($suspended_sale['sale_time']));?></td>
			<td>
				<?php
				if (isset($suspended_sale['customer_id'])){
					$customer = $this->Customer->get_info($suspended_sale['customer_id']);
					echo $customer->first_name. ' '. $customer->last_name;
				}else{
                                    ?><i>N/D</i><?php
				}
				?>
			</td>
			<td>
				<?php
				if (isset($suspended_sale['dr_id'])){
					$doctor = $this->Employee->get_info($suspended_sale['dr_id']);
					echo $doctor->first_name. ' '. $doctor->last_name;
				}else{
                                    ?><i>N/D</i><?php
				}
				?>
			</td>
			<td>
				<?php
				if (isset($suspended_sale['sucursal_id'])){
					$sucursal = $this->Employee->get_info_sucursal($suspended_sale['sucursal_id']);
					echo $sucursal->nombre;
				}else{
                                    ?><i>N/D</i><?php
				}
				?>
			</td>
			<td><?php echo $suspended_sale['comment'];?></td>
			<td>
				<?php 
				echo form_open('sales/unsuspend');
				echo form_hidden('suspended_sale_id', $suspended_sale['sale_id']);
				?>
				<input type="submit" name="submit" value="<?php echo $this->lang->line('sales_unsuspend'); ?>" id="submit" class="btn btn-primary float_right"></td>
				</form>
		</tr>
	<?php
	}
	
	?>
	
</table>