<?php
//error_reporting(-1);

class Sale_suspended extends CI_Model
{
	function get_all()
	{
        $this->load->model('Employee');
		$data['user_info']=$this->Employee->get_logged_in_employee_info();
        $practica_id = $data['user_info']->practica_id;
		$this->db->from('sales_suspended');
        $this->db->where('practica_id',$practica_id);
		$this->db->order_by('sale_id');
		return $this->db->get();
	}
	
	public function get_info($sale_id)
	{
        $this->load->model('Employee');
		$data['user_info']=$this->Employee->get_logged_in_employee_info();
        $practica_id = $data['user_info']->practica_id;
		$this->db->from('sales_suspended');
		$this->db->where('sale_id',$sale_id);
        $this->db->where('practica_id',$practica_id);
		return $this->db->get();
	}

	function exists($sale_id)
	{
		$this->db->from('sales_suspended');
		$this->db->where('sale_id',$sale_id);
		$query = $this->db->get();

		return ($query->num_rows()<>0);
	}
	
	function update($sale_data, $sale_id)
	{
		$this->db->where('sale_id', $sale_id);
		$success = $this->db->update('sales_suspended',$sale_data);
		
		return $success;
	}
	
	function save ($items,$customer_id,$employee_id,$dr_id,$sucursal_id,$practica_id,$comment,$payments,$sale_id=false)
	{
		if(count($items)==0)
			return -1;

		//Alain Multiple payments
		//Build payment types string
		$payment_types='';
		foreach($payments as $payment_id=>$payment)
		{
			$payment_types=$payment_types.$payment['payment_type'].': '.to_currency($payment['payment_amount']).'<br />';
		}

                $this->load->model('Employee');
		$data['user_info']=$this->Employee->get_logged_in_employee_info();
                $practica_id = $data['user_info']->practica_id;
        
		$sales_data = array(
			'sale_time' => date('Y-m-d H:i:s'),
			'customer_id'=> $this->Customer->exists($customer_id) ? $customer_id : null,
			'employee_id'=>$employee_id,
                        'dr_id'=>$dr_id,
                        'sucursal_id'=>$sucursal_id,
			'payment_type'=>$payment_types,
                        'practica_id'=>$practica_id,
			'comment'=>$comment
		);

		//Run these queries as a transaction, we want to make sure we do all or nothing
		$this->db->trans_start();
                if ($sale_id<>-1){
                    $this->Sale_suspended->delete($sale_id);
                    $sales_data = array(
			'sale_time' => date('Y-m-d H:i:s'),
			'customer_id'=> $this->Customer->exists($customer_id) ? $customer_id : null,
			'employee_id'=>$employee_id,
                        'dr_id'=>$dr_id,
                        'sucursal_id'=>$sucursal_id,
			'payment_type'=>$payment_types,
                        'practica_id'=>$practica_id,
			'comment'=>$comment,
                        'sale_id'=>$sale_id
                    );
                }
		$this->db->insert('sales_suspended',$sales_data);
		$sale_id = $this->db->insert_id();

		foreach($payments as $payment_id=>$payment)
		{
			$sales_payments_data = array
			(
				'sale_id'=>$sale_id,
                'practica_id'=>$practica_id,
                'sucursal_id'=>$sucursal_id,
				'payment_type'=>$payment['payment_type'],
				'payment_amount'=>$payment['payment_amount'],
				'pago'=>$payment['payment_amount'] - ($this->Sale_suspended->exists($sale_id)?$this->Sale_suspended->pago_anterior($sale_id,$payment['payment_type']):0),
				'fecha'=>date('Y-m-d',time())
			);
			$this->db->insert('sales_suspended_payments',$sales_payments_data);
		}

		foreach($items as $line=>$item)
		{
			$cur_item_info = $this->Item->get_info($item['item_id']);

			$sales_items_data = array
			(
				'sale_id'=>$sale_id,
				'item_id'=>$item['item_id'],
                'practica_id'=>$practica_id,
				'line'=>$item['line'],
				'description'=>$item['description'],
				'serialnumber'=>$item['serialnumber'],
				'quantity_purchased'=>$item['quantity'],
				'discount_percent'=>$item['discount'],
				'item_cost_price' => $cur_item_info->cost_price,
				'item_unit_price'=>$item['price']
			);

			$this->db->insert('sales_suspended_items',$sales_items_data);

			$customer = $this->Customer->get_info($customer_id);
 			if ($customer_id == -1 or $customer->taxable)
 			{
				foreach($this->Item_taxes->get_info($item['item_id']) as $row)
				{
					$this->db->insert('sales_suspended_items_taxes', array(
						'sale_id' 	=>$sale_id,
						'item_id' 	=>$item['item_id'],
						'line'      =>$item['line'],
						'name'		=>$row['name'],
						'percent' 	=>$row['percent']
					));
				}
			}
		}
		$this->db->trans_complete();
		
		if ($this->db->trans_status() === FALSE)
		{
			return -1;
		}
		
		return $sale_id;
	}
	function pago_anterior($sale_id,$tipo)
    {
        $valor=0;

         $query = $this->db->query("select max(id) as valor from ospos_sales_suspended_payments where sale_id='$sale_id' and payment_type='$tipo'");

        if ($query->num_rows() > 0)
        {
            $row = $query->row_array();
            $id= $row['valor'];
        }

         $query = $this->db->query("select payment_amount from ospos_sales_suspended_payments where id='$id' and sale_id='$sale_id'");

        if ($query->num_rows() > 0)
        {
            $row = $query->row_array();
            $valor= $row['payment_amount'];
        }


            return $valor;

    }


	function delete($sale_id)
	{
		//Run these queries as a transaction, we want to make sure we do all or nothing
		$this->db->trans_start();
		
		//$this->db->delete('sales_suspended_payments', array('sale_id' => $sale_id));
		$this->db->delete('sales_suspended_items_taxes', array('sale_id' => $sale_id)); 
		$this->db->delete('sales_suspended_items', array('sale_id' => $sale_id)); 
		$this->db->delete('sales_suspended', array('sale_id' => $sale_id)); 
		
		$this->db->trans_complete();
				
		return $this->db->trans_status();
	}

	function get_sale_items($sale_id)
	{
		$this->db->from('sales_suspended_items');
		$this->db->where('sale_id',$sale_id);
		return $this->db->get();
	}

	function get_sale_payments($sale_id)
	{
        $id=array();
        $filtro="";
        $query = $this->db->query("select max(id) as valor, payment_type from ospos_sales_suspended_payments where sale_id='$sale_id' group by payment_type ");

        foreach ($query->result() as $row)
        {

            $filtro.= ($filtro!=''?' or ':''). " id='".$row->valor."'";
        }


        if($filtro!=""){
        $query = $this->db->query("select * from ospos_sales_suspended_payments where sale_id='$sale_id' and ( $filtro ) ");

        }
		return $query;
	}

	function get_customer($sale_id)
	{
		$this->db->from('sales_suspended');
		$this->db->where('sale_id',$sale_id);
		return $this->Customer->get_info($this->db->get()->row()->customer_id);
	}
	function get_employee($sale_id)
	{
		$this->db->from('sales_suspended');
		$this->db->where('sale_id',$sale_id);
		return $this->Employee->get_info($this->db->get()->row()->dr_id);
	}
	function get_sucursal($sale_id)
	{
		$this->db->from('sales_suspended');
		$this->db->where('sale_id',$sale_id);
                return $this->db->get()->row()->sucursal_id;
	}
	
	function get_comment($sale_id)
	{
		$this->db->from('sales_suspended');
		$this->db->where('sale_id',$sale_id);
		return $this->db->get()->row()->comment;
	}
	
	function get_suspended_sale_id($sale_id)
	{
		$this->db->from('sales_suspended');
		$this->db->where('sale_id',$sale_id);
		return $this->db->get()->row()->sale_id;
	}
}
?>
