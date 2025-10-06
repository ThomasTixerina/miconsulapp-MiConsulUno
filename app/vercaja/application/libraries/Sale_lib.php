<?php
class Sale_lib
{
	var $CI;

  	function __construct()
	{
		$this->CI =& get_instance();
	}

	function get_cart()
	{
		if(!$this->CI->session->userdata('cart'))
			$this->set_cart(array());

		return $this->CI->session->userdata('cart');
	}

	function set_cart($cart_data)
	{
		$this->CI->session->set_userdata('cart',$cart_data);
	}

	//Alain Multiple Payments
	function get_payments()
	{
		if( !$this->CI->session->userdata( 'payments' ) )
			$this->set_payments( array( ) );

		return $this->CI->session->userdata('payments');
	}

	//Alain Multiple Payments
	function set_payments($payments_data)
	{
		$this->CI->session->set_userdata('payments',$payments_data);
	}
	
	function get_comment() 
	{
		return $this->CI->session->userdata('comment');
	}
	
	function get_suspended_sale_id() 
	{
		return $this->CI->session->userdata('suspended_sale_id');
	}	
	function get_practica_id() 
	{
		return $this->CI->session->userdata('practica_id');
	}	
	function set_practica_id($practica_id) 
	{
		return $this->CI->session->set_userdata('practica_id',$practica_id);
	}
	function get_sucursal_id() 
	{
		return $this->CI->session->userdata('sucursal_id');
	}	
	function set_sucursal_id($sucursal_id) 
	{
		return $this->CI->session->set_userdata('sucursal_id',$sucursal_id);
	}

	function set_comment($comment) 
	{
		$this->CI->session->set_userdata('comment', $comment);
	}

	function set_suspended_sale_id($sale_id) 
	{
		$this->CI->session->set_userdata('suspended_sale_id', $sale_id);
	}

	function clear_comment() 	
	{
		$this->CI->session->unset_userdata('comment');
	}
	
	function get_email_receipt() 
	{
		return $this->CI->session->userdata('email_receipt');
	}

	function set_email_receipt($email_receipt) 
	{
		$this->CI->session->set_userdata('email_receipt', $email_receipt);
	}

	function clear_email_receipt() 	
	{
		$this->CI->session->unset_userdata('email_receipt');
	}

    function actualizar_efectivo($payment_amount)
    {
        $payment_id="Efectivo";
        $payments=$this->get_payments();
        $payment = array($payment_id=>
        array(
            'payment_type'=>$payment_id,
            'payment_amount'=>$payment_amount
            )
        );

        //payment_method already exists, add to payment_amount
        if(isset($payments[$payment_id]))
        {
            $payments[$payment_id]['payment_amount']=$payment_amount;
        }

        $this->set_payments($payments);
        return true;

    }

	function add_payment($payment_id,$payment_amount)
	{
		$payments=$this->get_payments();
		$payment = array($payment_id=>
		array(
			'payment_type'=>$payment_id,
			'payment_amount'=>$payment_amount
			)
		);

		//payment_method already exists, add to payment_amount
		if(isset($payments[$payment_id]))
		{
			$payments[$payment_id]['payment_amount']+=$payment_amount;
		}
		else
		{
			//add to existing array
			$payments+=$payment;
		}

		$this->set_payments($payments);
		return true;

	}

	//Alain Multiple Payments
	function edit_payment($payment_id,$payment_amount)
	{
		$payments = $this->get_payments();
		if(isset($payments[$payment_id]))
		{
			$payments[$payment_id]['payment_type'] = $payment_id;
			$payments[$payment_id]['payment_amount'] = $payment_amount;
			$this->set_payments($payment_id);
		}

		return false;
	}

	//Alain Multiple Payments
	function delete_payment( $payment_id )
	{
		$payments = $this->get_payments();
		unset( $payments[urldecode( $payment_id )] );
		$this->set_payments( $payments );
	}

	//Alain Multiple Payments
	function empty_payments()
	{
		$this->CI->session->unset_userdata('payments');
	}

	//Alain Multiple Payments
	function get_payments_total()
	{
		$subtotal = 0;
		foreach($this->get_payments() as $payments)
		{
		    $subtotal+=$payments['payment_amount'];
		}
		return to_currency_no_money($subtotal);
	}

	//Alain Multiple Payments
	function get_amount_due()
	{
		$amount_due=0;
		$payment_total = $this->get_payments_total();
		$sales_total=$this->get_total();
		$amount_due=to_currency_no_money($sales_total - $payment_total);
		return $amount_due;
	}

	function get_customer()
	{
		if(!$this->CI->session->userdata('customer'))
			$this->set_customer(-1);

		return $this->CI->session->userdata('customer');
	}
	function get_employee()
	{
		if(!$this->CI->session->userdata('employee'))
			$this->set_employee(-1);

		return $this->CI->session->userdata('employee');
	}
	function get_sucursal()
	{
		if(!$this->CI->session->userdata('sucursal'))
			$this->set_sucursal(-1);

		return $this->CI->session->userdata('sucursal');
	}

	function set_customer($customer_id)
	{
		$this->CI->session->set_userdata('customer',$customer_id);
	}
	function set_employee($employee_id)
	{
		$this->CI->session->set_userdata('employee',$employee_id);
	}
	function set_sucursal($sucursal_id)
	{
		$this->CI->session->set_userdata('sucursal',$sucursal_id);
	}

	function get_mode()
	{
		if(!$this->CI->session->userdata('sale_mode'))
			$this->set_mode('sale');

		return $this->CI->session->userdata('sale_mode');
	}

	function set_mode($mode)
	{
		$this->CI->session->set_userdata('sale_mode',$mode);
	}
    function texto_secundario($cliente,$servicio){

        $this->CI->db->select("sum(ospos_sales_items.`quantity_purchased`) as counta, ospos_items.meses");
        $this->CI->db->from('sales');
        $this->CI->db->join('sales_items', 'sales.sale_id = sales_items.sale_id');
        $this->CI->db->join('items', 'sales_items.item_id = items.item_id');
        $this->CI->db->where('sales.customer_id',$cliente);
        $this->CI->db->where('sales_items.item_id',$servicio);
        $this->CI->db->group_by("sales_items.item_id"); 
        $query = $this->CI->db->get();
//        echo $query = $this->CI->db->last_query();
         $data = $query->result_array();

         // Alfonso Sandoval
         // error en la lectura 
         // no incrementar + 1
//         return ($data[0]['counta']+1);
// formula nueva para el proceso
$cantidad=$data[0]['counta'];
$meses=$data[0]['meses'];
//echo " $cantidad $meses <br>";
if($cantidad==0){
   return "Primer pago"; 
} else{
    $tmp=$cantidad/$meses;
  return (int) ( $cantidad - ( ( (int) ($tmp) ) * $meses ) );
    
}
 




    }
	function add_item($item_id,$quantity=1,$discount=0,$price=null,$description=null,$serialnumber=null,$materiales=null)
	{
        //make sure item exists
		if(!$this->CI->Item->exists($item_id))
		{
			//try to get item id given an item_number
			$item_id = $this->CI->Item->get_item_id($item_id);

			if(!$item_id)
				return false;
		}


		//Alain Serialization and Description

		//Get all items in the cart so far...
		$items = $this->get_cart();


        $maxkey=0;                       //Highest key so far
        $itemalreadyinsale=FALSE;        //We did not find the item yet.
		$insertkey=0;                    //Key to use for new entry.
		$updatekey=0;                    //Key to use to update(quantity)

		foreach ($items as $item)
		{

			if($maxkey <= $item['line'])
			{
				$maxkey = $item['line'];
			}

			if($item['item_id']==$item_id)
			{
				$itemalreadyinsale=TRUE;
				$updatekey=$item['line'];
			}
		}

		$insertkey=$maxkey+1;

		//array/cart records are identified by $insertkey and item_id is just another field.
        
        // verificamos si tiene 
        $meses=$this->CI->Item->get_info($item_id)->meses;
        $costo=$this->CI->Item->get_info($item_id)->costo;
        $iva=$this->CI->Item_taxes->get_info($item_id);
        
        
//        echo "$item_id  == {$iva[0]['percent']} <br>";
        
        
        
        if($meses>0){
           $base= $this->texto_secundario($this->CI->session->userdata('customer'),$item_id); 
            
        }
        
//         echo "aplica_iva  iva  <br>";
		$item = array(($insertkey)=>
		array(
			'item_id'=>$item_id,
			'line'=>$insertkey,
			'name'=>$this->CI->Item->get_info($item_id)->name.($meses>1?"(".$base."/".$meses.")":''),
			'item_number'=>$this->CI->Item->get_info($item_id)->item_number,
            'aplica_iva'=>$aplica_iva!=null ? $aplica_iva: 0,
            'iva'=>$iva!=null ? $iva[0]['percent']: 0,
            'meses'=>$meses!=null ? $meses: $this->CI->Item->get_info($item_id)->meses,
            'costo'=>$costo!=null ? $costo: $this->CI->Item->get_info($item_id)->costo,
            'descuento_efectivo'=>$descuento_efectivo!=null ? $descuento_efectivo: $this->CI->Item->get_info($item_id)->descuento_efectivo,
			'description'=>$description!=null ? $description: $this->CI->Item->get_info($item_id)->description,
			'serialnumber'=>$serialnumber!=null ? $serialnumber: '',
			'allow_alt_description'=>$this->CI->Item->get_info($item_id)->allow_alt_description,
			'is_serialized'=>$this->CI->Item->get_info($item_id)->is_serialized,
			'quantity'=>$quantity,
            'discount'=>$discount,
			'materiales'=>$this->CI->Item->get_info($item_id)->materiales,
			'price'=>($meses>0?$costo:($price!=null ? $price: $this->CI->Item->get_info($item_id)->unit_price))
			)
		);

		//Item already exists and is not serialized, add to quantity
		if($itemalreadyinsale && ($this->CI->Item->get_info($item_id)->is_serialized ==0) )
		{
			$items[$updatekey]['quantity']+=$quantity;
		}
		else
		{
			//add to existing array
			$items+=$item;
		}

		$this->set_cart($items);
		return true;

	}
	
	function out_of_stock($item_id)
	{
		//make sure item exists
		if(!$this->CI->Item->exists($item_id))
		{
			//try to get item id given an item_number
			$item_id = $this->CI->Item->get_item_id($item_id);

			if(!$item_id)
				return false;
		}
		
		$item = $this->CI->Item->get_info($item_id);
		$quanity_added = $this->get_quantity_already_added($item_id);
		
		if ($item->quantity - $quanity_added < 0)
		{
			return true;
		}
		
		return false;
	}
	
	function get_quantity_already_added($item_id)
	{
		$items = $this->get_cart();
		$quanity_already_added = 0;
		foreach ($items as $item)
		{
			if($item['item_id']==$item_id)
			{
				//$quanity_already_added+=$item['quantity'];
                $quanity_already_added=0;
			}
		}
		
		return $quanity_already_added;
	}
	
	function get_item_id($line_to_get)
	{
		$items = $this->get_cart();

		foreach ($items as $line=>$item)
		{
			if($line==$line_to_get)
			{
				return $item['item_id'];
			}
		}
		
		return -1;
	}

    function edit_item($line,$description,$serialnumber,$quantity,$discount,$price,$materiales)
    {
        $items = $this->get_cart();
        if(isset($items[$line]))
        {
            $items[$line]['description'] = $description;
            $items[$line]['serialnumber'] = $serialnumber;
            $items[$line]['quantity'] = $quantity;
            $items[$line]['discount'] = $discount;
            $items[$line]['price'] = $price;
            $items[$line]['materiales'] = $materiales;
            $this->set_cart($items);
        }

        return false;
    }
	function aplicardescuento()
	{
		$items = $this->get_cart();
        foreach ($items as $k => $v) {
            $descuento = ($items[$k]['discount']>$items[$k]['descuento_efectivo']?$items[$k]['discount']:$items[$k]['descuento_efectivo']);
            $items[$k]['discount'] = (is_numeric($descuento)?$descuento:0);
        }
     
            $this->set_cart($items);

		return false;
	}

	function is_valid_receipt($receipt_sale_id)
	{
		//POS #
		$pieces = explode(' ',$receipt_sale_id);

		if(count($pieces)==2)
		{
			return $this->CI->Sale->exists($pieces[1]);
		}

		return false;
	}
	
	function is_valid_item_kit($item_kit_id)
	{
		//KIT #
		$pieces = explode(' ',$item_kit_id);

		if(count($pieces)==2)
		{
			return $this->CI->Item_kit->exists($pieces[1]);
		}

		return false;
	}

	function return_entire_sale($receipt_sale_id)
	{
		//POS #
		$pieces = explode(' ',$receipt_sale_id);
		$sale_id = $pieces[1];

		$this->empty_cart();
		$this->remove_customer();
		$this->remove_employee();
		$this->remove_sucursal();

		foreach($this->CI->Sale->get_sale_items($sale_id)->result() as $row)
		{
			$this->add_item($row->item_id,-$row->quantity_purchased,$row->discount_percent,$row->item_unit_price,$row->description,$row->serialnumber,$row->materiales);
		}
		$this->set_customer($this->CI->Sale->get_customer($sale_id)->person_id);
		$this->set_employee($this->CI->Sale->get_employee($sale_id)->person_id);
		$this->set_sucursal($this->CI->Sale->get_sucursal($sale_id)->person_id);
	}
	
	function add_item_kit($external_item_kit_id)
	{
		//KIT #
		$pieces = explode(' ',$external_item_kit_id);
		$item_kit_id = $pieces[1];
		
		foreach ($this->CI->Item_kit_items->get_info($item_kit_id) as $item_kit_item)
		{
			$this->add_item($item_kit_item['item_id'], $item_kit_item['quantity']);
		}
	}

	function copy_entire_sale($sale_id)
	{
		$this->empty_cart();
		$this->remove_customer();
		$this->remove_employee();
		$this->remove_sucursal();

		foreach($this->CI->Sale->get_sale_items($sale_id)->result() as $row)
		{
			$this->add_item($row->item_id,$row->quantity_purchased,$row->discount_percent,$row->item_unit_price,$row->description,$row->serialnumber,$row->materiales);
		}
		foreach($this->CI->Sale->get_sale_payments($sale_id)->result() as $row)
		{
			$this->add_payment($row->payment_type,$row->payment_amount);
		}
		$this->set_customer($this->CI->Sale->get_customer($sale_id)->person_id);
		$this->set_employee($this->CI->Sale->get_employee($sale_id)->person_id);
		$this->set_sucursal($this->CI->Sale->get_sucursal($sale_id)->id);

	}
	
	function copy_entire_suspended_sale($sale_id)
	{
		$this->empty_cart();
		$this->remove_customer();
		$this->remove_employee();
		$this->remove_sucursal();

		foreach($this->CI->Sale_suspended->get_sale_items($sale_id)->result() as $row)
		{
			$this->add_item($row->item_id,$row->quantity_purchased,$row->discount_percent,$row->item_unit_price,$row->description,$row->serialnumber,$row->materiales);
		}
		foreach($this->CI->Sale_suspended->get_sale_payments($sale_id)->result() as $row)
		{
			$this->add_payment($row->payment_type,$row->payment_amount);
		}
		$this->set_customer($this->CI->Sale_suspended->get_customer($sale_id)->person_id);
		$this->set_employee($this->CI->Sale_suspended->get_employee($sale_id)->person_id);
		$this->set_sucursal($this->CI->Sale_suspended->get_sucursal($sale_id)->id);
		$this->set_comment($this->CI->Sale_suspended->get_comment($sale_id));
                $this->set_suspended_sale_id($sale_id);
	}

	function delete_item($line)
	{
		$items=$this->get_cart();
		unset($items[$line]);
		$this->set_cart($items);
	}

	function empty_cart()
	{
		$this->CI->session->unset_userdata('cart');
	}

	function remove_customer()
	{
		$this->CI->session->unset_userdata('customer');
	}
	function remove_employee()
	{
		$this->CI->session->unset_userdata('employee');
	}
	function remove_sucursal()
	{
		$this->CI->session->unset_userdata('sucursal');
	}
	function remove_suspended_sale_id()
	{
		$this->CI->session->unset_userdata('suspended_sale_id');
	}

	function clear_mode()
	{
		$this->CI->session->unset_userdata('sale_mode');
	}

	function clear_all()
	{
		$this->clear_mode();
		$this->empty_cart();
		$this->clear_comment();
		$this->clear_email_receipt();
		$this->empty_payments();
		$this->remove_customer();
		$this->remove_employee();
		$this->remove_sucursal();
                $this->remove_suspended_sale_id();
	}

	function get_taxes()
	{
//		$customer_id = $this->get_customer();
//		$customer = $this->CI->Customer->get_info($customer_id);

		//Do not charge sales tax if we have a customer that is not taxable
//		if (!$customer->taxable and $customer_id!=-1)
//		{
//		   return array();
//		}

		$taxes = array();
		foreach($this->get_cart() as $line=>$item)
		{
			$tax_info = $this->CI->Item_taxes->get_info($item['item_id']);

			foreach($tax_info as $tax)
			{
				$name = $tax['percent'].'% ' . $tax['name'];
				$tax_amount=($item['price']*$item['quantity']-$item['price']*$item['quantity']*$item['discount']/100)*(($tax['percent'])/100);


				if (!isset($taxes[$name]))
				{
					$taxes[$name] = 0;
				}
				$taxes[$name] += $tax_amount;
			}
		}

		return $taxes;
	}

	function get_subtotal()
	{
		$subtotal = 0;
		foreach($this->get_cart() as $item)
		{
		    $subtotal+=($item['price']*$item['quantity']-$item['price']*$item['quantity']*$item['discount']/100);
		}
		return to_currency_no_money($subtotal);
	}

	function get_total()
	{
		$total = 0;
		foreach($this->get_cart() as $item)
		{
            $total+=($item['price']*$item['quantity']-$item['price']*$item['quantity']*$item['discount']/100);
		}

		foreach($this->get_taxes() as $tax)
		{
			$total+=$tax;
		}

		return to_currency_no_money($total);
	}
}
?>