<?php
class Sale extends CI_Model
{
	public function get_info($sale_id)
	{
		$this->db->from('sales');
		$this->db->where('sale_id',$sale_id);
		return $this->db->get();
	}

	function exists($sale_id)
	{
		$this->db->from('sales');
		$this->db->where('sale_id',$sale_id);
		$query = $this->db->get();

		return ($query->num_rows()==1);
	}
	
	function update($sale_data, $sale_id)
	{
		$this->db->where('sale_id', $sale_id);
		$success = $this->db->update('sales',$sale_data);
		
		return $success;
	}
	
	function save($items,$customer_id,$employee_id,$dr_id,$sucursal_id,$practica_id,$comment,$payments,$comisiones,$listado_servicio,$sale_id=false)
	{
		if(count($items)==0)
			return -1;

		//Alain Multiple payments
		//Build payment types string
		$payment_types='';
                $total_pagado=0;
		foreach($payments as $payment_id=>$payment)
		{
			$payment_types=$payment_types.$payment['payment_type'].': '.to_currency($payment['payment_amount']).'<br />';
                        $total_pagado=$total_pagado+$payment['payment_amount'];
		}
		$sales_data = array(
			'sale_time' => date('Y-m-d H:i:s'),
			'customer_id'=> $this->Customer->exists($customer_id) ? $customer_id : null,
			'employee_id'=>$employee_id,
                        'dr_id'=>$dr_id,
                        'sucursal_id'=>$sucursal_id,
			'payment_type'=>$payment_types,
			'comment'=>(is_null($comment))?"":$comment,
                        'practica_id'=>$practica_id
		);

		//Run these queries as a transaction, we want to make sure we do all or nothing
		$this->db->trans_start();
//        echo "insert('sales'<br>";
		$this->db->insert('sales',$sales_data);
		$sale_id = $this->db->insert_id();
//        echo $this->db->last_query()."<br><br>";
//        echo "<br>sale_id $sale_id<br>";
		foreach($payments as $payment_id=>$payment)
		{
			if ( substr( $payment['payment_type'], 0, strlen( $this->lang->line('sales_giftcard') ) ) == $this->lang->line('sales_giftcard') )
			{
				/* We have a gift card and we have to deduct the used value from the total value of the card. */
				$splitpayment = explode( ':', $payment['payment_type'] );
				$cur_giftcard_value = $this->Giftcard->get_giftcard_value( $splitpayment[1] );
				$this->Giftcard->update_giftcard_value( $splitpayment[1], $cur_giftcard_value - $payment['payment_amount'] );
			}

			$sales_payments_data = array
			(
				'sale_id'=>$sale_id,
				'payment_type'=>$payment['payment_type'],
				'payment_amount'=>$payment['payment_amount'],
				'practica_id'=>$practica_id,
                'sucursal_id'=>$sucursal_id
			);
			$this->db->insert('sales_payments',$sales_payments_data);
		}

		foreach($comisiones as $comision_id=>$comision)
		{
			$sales_comisiones_data = array
			(
				'sale_id'=>$sale_id,
				'tipo_comision'=>$comision['tipo_comision'],
				'comision'=>$comision['comision'],
				'restamaterial'=>$comision['restamaterial'],
				'practica_id'=>$practica_id,
                                'sucursal_id'=>$sucursal_id
			);
			$this->db->insert('sales_comisiones',$sales_comisiones_data);
		}

        foreach($listado_servicio as $line=>$item)
        {
            $cur_item_info = $this->Item->get_info($item['item_id']);

            $sales_items_data = array
            (
                'sale_id'=>$sale_id,
                'item_id'=>$item['item_id'],
                'line'=>$item['line'],
                'description'=>$item['description'],
                'serialnumber'=>$item['serialnumber'],
                'quantity_purchased'=>$item['quantity'],
                'discount_percent'=>(is_numeric($item['discount'])?$item['discount']:0),
                'item_cost_price' => $item['quantity']*$item['price']*($item['discount']==0?1:(1-($item['discount']/100))),
                'item_unit_price'=>$item['price'],
                'iva'=>$item['quantity']*$item['price']*($item['discount']==0?1:(1-($item['discount']/100)))*($item['iva']==0?0:(($item['iva'] /100))),
                'practica_id'=>$practica_id,
                'sucursal_id'=>$sucursal_id ,
                'comision_servicio'=>$item['comision_servicio'] ,
                'comision_materiales'=>$item['comision_materiales'] 
            );

//            echo "<p><b>SAVE Item:".var_dump($item)."</b></p>";
            
            
            $this->db->insert('sales_items',$sales_items_data);

            //Update stock quantity
            $item_data = array('quantity'=>$cur_item_info->quantity - $item['quantity']);
            $this->Item->save($item_data,$item['item_id']);
            
            //Ramel Inventory Tracking
            //Inventory Count Details
            $qty_buy = -$item['quantity'];
            $sale_remarks ='POS '.$sale_id;
            $inv_data = array
            (
                'trans_date'=>date('Y-m-d H:i:s'),
                'trans_items'=>$item['item_id'],
                'trans_user'=>$employee_id,
                'trans_comment'=>$sale_remarks,
                'trans_inventory'=>$qty_buy
            );
            $this->Inventory->insert($inv_data);
            //------------------------------------Ramel

            $customer = $this->Customer->get_info($customer_id);
             if ($customer_id == -1 or $customer->taxable)
             {
                foreach($this->Item_taxes->get_info($item['item_id']) as $row)
                {
                    $this->db->insert('sales_items_taxes', array(
                        'sale_id'     =>$sale_id,
                        'item_id'     =>$item['item_id'],
                        'line'      =>$item['line'],
                        'name'        =>$row['name'],
                        'percent'     =>$row['percent']
                    ));
                }
            }
        }

        
        // info
		$this->db->trans_complete();
        
		
		if ($this->db->trans_status() === FALSE)
		{
			return -1;
		}
		
		return $sale_id;
	}
	
	function delete($sale_id)
	{
		//Run these queries as a transaction, we want to make sure we do all or nothing
	/*
			$this->db->trans_start();
		
		$this->db->delete('sales_payments', array('sale_id' => $sale_id)); 
		$this->db->delete('sales_items_taxes', array('sale_id' => $sale_id)); 
		$this->db->delete('sales_items', array('sale_id' => $sale_id)); 
		$this->db->delete('sales_comisiones', array('sale_id' => $sale_id)); 
		$this->db->delete('sales', array('sale_id' => $sale_id)); 
		
		$this->db->trans_complete();
				
		return $this->db->trans_status();
	*/
        return true;
	}

	function get_sale_items($sale_id)
	{
		$this->db->from('sales_items');
		$this->db->where('sale_id',$sale_id);
		return $this->db->get();
	}

	function get_sale_payments($sale_id)
	{
		$this->db->from('sales_payments');
		$this->db->where('sale_id',$sale_id);
		return $this->db->get();
	}

	function get_customer($sale_id)
	{
		$this->db->from('sales');
		$this->db->where('sale_id',$sale_id);
		return $this->Customer->get_info($this->db->get()->row()->customer_id);
	}
	function get_employee($sale_id)
	{
		$this->db->from('sales');
		$this->db->where('sale_id',$sale_id);
		return $this->Employee->get_info($this->db->get()->row()->dr_id);
	}
	function get_sucursal($sale_id)
	{
		$this->db->from('sales');
		$this->db->where('sale_id',$sale_id);
		return $this->Employee->get_info_sucursal($this->db->get()->row()->id);
	}

	//We create a temp table that allows us to do easy report/sales queries
	public function create_sales_items_temp_table()
	{
        $practica_id=$this->Employee->get_logged_in_employee_info()->practica_id;
		$this->db->query("CREATE TEMPORARY TABLE ".$this->db->dbprefix('sales_items_temp')."
		(SELECT date(sale_time) as sale_date,
                ".$this->db->dbprefix('sales_items').".sale_id,
                comment,
                payment_type,
                customer_id,
                employee_id,
                ".$this->db->dbprefix('sales').".dr_id,
                ".$this->db->dbprefix('doctores').".id,
                ".$this->db->dbprefix('sales').".practica_id,
                ".$this->db->dbprefix('sales').".sucursal_id,
                ".$this->db->dbprefix('sucursales').".nombre as sucursal_name,
                ".$this->db->dbprefix('items').".item_id,
                ".$this->db->dbprefix('items').".materiales,
                supplier_id,
                quantity_purchased,
                item_cost_price,
                item_unit_price,
                SUM(percent) as item_tax_percent,
		discount_percent,
                (item_unit_price*quantity_purchased-item_unit_price*quantity_purchased*discount_percent/100) as subtotal,
                ".$this->db->dbprefix('sales_items').".line as line,
                serialnumber,
                ".$this->db->dbprefix('sales_items').".description as description,
		ROUND((item_unit_price*quantity_purchased-item_unit_price*quantity_purchased*discount_percent/100)*(1+(SUM(percent)/100)),2) as total,
		ROUND((item_unit_price*quantity_purchased-item_unit_price*quantity_purchased*discount_percent/100)*(SUM(percent)/100),2) as tax,
		(item_unit_price*quantity_purchased-item_unit_price*quantity_purchased*discount_percent/100) - (item_cost_price*quantity_purchased) as profit
		FROM ".$this->db->dbprefix('sales_items')."                
		INNER JOIN ".$this->db->dbprefix('sales')." ON  ".$this->db->dbprefix('sales_items').'.sale_id='.$this->db->dbprefix('sales').'.sale_id'."
		INNER JOIN ".$this->db->dbprefix('items')." ON  ".$this->db->dbprefix('sales_items').'.item_id='.$this->db->dbprefix('items').'.item_id'."
		LEFT OUTER JOIN ".$this->db->dbprefix('sucursales')." ON  ".$this->db->dbprefix('sales_items').'.sucursal_id='.$this->db->dbprefix('sucursales').'.id'."
		LEFT OUTER JOIN ".$this->db->dbprefix('doctores')." ON  ".$this->db->dbprefix('sales_items').'.practica_id='.$this->db->dbprefix('doctores').'.practica_id'."
		LEFT OUTER JOIN ".$this->db->dbprefix('suppliers')." ON  ".$this->db->dbprefix('items').'.supplier_id='.$this->db->dbprefix('suppliers').'.person_id'."
		LEFT OUTER JOIN ".$this->db->dbprefix('sales_items_taxes')." ON  "
		.$this->db->dbprefix('sales_items').'.sale_id='.$this->db->dbprefix('sales_items_taxes').'.sale_id'." and "
		.$this->db->dbprefix('sales_items').'.item_id='.$this->db->dbprefix('sales_items_taxes').'.item_id'." and "
		.$this->db->dbprefix('sales_items').'.line='.$this->db->dbprefix('sales_items_taxes').'.line'."
                WHERE ".$this->db->dbprefix('sales').".practica_id='".$practica_id."'
		GROUP BY sale_id, item_id, line)");

		//Update null item_tax_percents to be 0 instead of null
		$this->db->where('item_tax_percent IS NULL');
		$this->db->update('sales_items_temp', array('item_tax_percent' => 0));

		//Update null tax to be 0 instead of null
		$this->db->where('tax IS NULL');
		$this->db->update('sales_items_temp', array('tax' => 0));

		//Update null subtotals to be equal to the total as these don't have tax
		$this->db->query('UPDATE '.$this->db->dbprefix('sales_items_temp'). ' SET total=subtotal WHERE total IS NULL');
	}
	
	public function get_giftcard_value( $giftcardNumber )
	{
		if ( !$this->Giftcard->exists( $this->Giftcard->get_giftcard_id($giftcardNumber)))
			return 0;
		
		$this->db->from('giftcards');
		$this->db->where('giftcard_number',$giftcardNumber);
		return $this->db->get()->row()->value;
	}
}
?>
