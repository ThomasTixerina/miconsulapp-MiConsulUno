<?php
require_once("report.php");
class Detailed_suspended extends Report
{
	function __construct()
	{
		parent::__construct();
	}
        
        public function getDataColumns()
	{
		/*return array('summary' => array($this->lang->line('reports_sale_id'), $this->lang->line('reports_date'), $this->lang->line('reports_items_purchased'), $this->lang->line('reports_sold_by'), $this->lang->line('reports_sold_to'), $this->lang->line('reports_subtotal'), $this->lang->line('reports_total'), $this->lang->line('reports_tax'), $this->lang->line('reports_profit'), $this->lang->line('reports_payment_type'), $this->lang->line('reports_comments')),
					'details' => array($this->lang->line('reports_name'), $this->lang->line('reports_category'), $this->lang->line('reports_serial_number'), $this->lang->line('reports_description'), $this->lang->line('reports_quantity_purchased'), $this->lang->line('reports_subtotal'), $this->lang->line('reports_total'), $this->lang->line('reports_tax'), $this->lang->line('reports_profit'),$this->lang->line('reports_discount'))
		);*/
                return array('summary' => array($this->lang->line('reports_date'), $this->lang->line('reports_sold_by'), $this->lang->line('reports_sold_to'), "Atendido por", "Ubicaci&oacute;n", $this->lang->line('reports_payment_type'), $this->lang->line('reports_comments')),
                             //'details' => array($this->lang->line('reports_name'), $this->lang->line('reports_category'), $this->lang->line('reports_serial_number'), $this->lang->line('reports_description'), $this->lang->line('reports_quantity_purchased'), $this->lang->line('reports_subtotal'), $this->lang->line('reports_total'), $this->lang->line('reports_tax'), $this->lang->line('reports_profit'),$this->lang->line('reports_discount'))
                             'details' => array($this->lang->line('reports_name'), "Especialidad", $this->lang->line('reports_quantity_purchased'), $this->lang->line('reports_total'), $this->lang->line('reports_discount'))//,"Comisi&oacute;n")
		);
	}
	
                
                
                
	public function getData(array $inputs)
	{
            $this->load->model('Employee');
		$data['user_info']=$this->Employee->get_logged_in_employee_info();
                $practica_id = $data['user_info']->practica_id;
            /*$sql = mysqli_query("SELECT ospos_sales_items_temp.sale_id, sum(distinct total) as total, sum(distinct quantity_purchased) as quantity_purchased, sum(distinct comision) as comision, sum(restamaterial) as restamaterial FROM ospos_sales_items_temp LEFT OUTER JOIN ospos_sales_comisiones ON ospos_sales_items_temp.sale_id=ospos_sales_comisiones.sale_id group by ospos_sales_items_temp.sale_id");

            while($row = mysql_fetch_assoc($sql)){
            
                echo "sale_id - ".$row["sale_id"]."<br>";
                echo "total - ".$row["total"]."<br>";
                echo "qp - ".$row["quantity_purchased"]."<br>";
                echo "comision - ".$row["comision"]."<br>";
                echo "restamaterial - ".$row["restamaterial"]."<br>";
                
                echo "<hr>";
            }*/
            
		$this->db->select('dr.person_id as dr_id, nombre,CONCAT(dr.first_name," ",dr.last_name) as dr_name,sales_suspended.sale_id, sale_time, quantity_purchased, CONCAT(employee.first_name," ",employee.last_name) as employee_name, CONCAT(customer.first_name," ",customer.last_name) as customer_name, item_unit_price, payment_type, comment', false);
		$this->db->from('sales_suspended');
		$this->db->join('people as employee', 'sales_suspended.employee_id = employee.person_id');
		$this->db->join('people as dr', 'sales_suspended.dr_id = dr.person_id');
		$this->db->join('people as customer', 'sales_suspended.customer_id = customer.person_id', 'left');
		$this->db->join('sucursales', 'sales_suspended.sucursal_id = sucursales.id','LEFT OUTER');
		$this->db->join('sales_suspended_items', 'sales_suspended.sale_id = sales_suspended_items.sale_id','LEFT OUTER');
		//$this->db->join('doctores', 'sales_items_temp.dr_id = doctores.id_doctor','LEFT OUTER');
		$this->db->where('date(sale_time) BETWEEN "'. $inputs['start_date']. '" and "'. $inputs['end_date'].'"');
                $this->db->where('sales_suspended.practica_id',$practica_id);
		$this->db->where("FIND_IN_SET('".$this->session->userdata('person_id')."', personal_ids)");
		if ($inputs['sale_type'] == 'sales')
		{
			$this->db->where('quantity_purchased > 0');
		}
		elseif ($inputs['sale_type'] == 'returns')
		{
			$this->db->where('quantity_purchased < 0');
		}
		$this->db->group_by('sale_id');
		$this->db->order_by('sale_time');

		$data = array();
		$data['summary'] = $this->db->get()->result_array();
                /*foreach ($data['summary'] as $key=>$dato){
                    $this->db->select('sum(comision) as comision,sum(restamaterial) as restamaterial');
                    $this->db->from('sales_comisiones');
                    $this->db->where('sale_id = '.$dato["sale_id"]);
                    $datos = $this->db->get()->result_array();
                    $this->db->select('materiales as pagamateriales');
                    $this->db->from('doctores');
                    $this->db->where('id_doctor = '.$dato["dr_id"]);
                    $datos2 = $this->db->get()->row_array();
                    $data["summary"][$key]["comision"] = $datos[0]["comision"];
                    $data["summary"][$key]["pagamateriales"] = $datos2["pagamateriales"];
                    $data["summary"][$key]["restamaterial"] = $datos[0]["restamaterial"];
                }*/
		$data['details'] = array();
		
		foreach($data['summary'] as $key=>$value)
		{
			$this->db->select('(ospos_sales_suspended_items.item_unit_price * quantity_purchased) as total, name, especialidad, quantity_purchased, serialnumber, sales_suspended_items.description, discount_percent');
			$this->db->from('sales_suspended_items');
			$this->db->join('items', 'sales_suspended_items.item_id = items.item_id');
			$this->db->where('sale_id = '.$value['sale_id']);
			$data['details'][$key] = $this->db->get()->result_array();
		}
                //echo var_dump($data["details"]);
		
		return $data;
	}
	
	public function getSummaryData(array $inputs)
	{
                $this->load->model('Employee');
		$data['user_info']=$this->Employee->get_logged_in_employee_info();
                $practica_id = $data['user_info']->practica_id;
		$this->db->select('sum(payment_amount) as total,sale_time');
		$this->db->from('sales_suspended_payments');
		$this->db->join('sales_suspended', 'sales_suspended_payments.sale_id = sales_suspended.sale_id','LEFT OUTER');
		$this->db->join('sucursales', 'sucursal_id = sucursales.id','LEFT OUTER');
		$this->db->where('date(sale_time) BETWEEN "'. $inputs['start_date']. '" and "'. $inputs['end_date'].'"');
                $this->db->where('sales_suspended_payments.practica_id',$practica_id);
		$this->db->where("FIND_IN_SET('".$this->session->userdata('person_id')."', personal_ids)");
		if ($inputs['sale_type'] == 'sales')
		{
			$this->db->where('quantity_purchased > 0');
		}
		elseif ($inputs['sale_type'] == 'returns')
		{
			$this->db->where('quantity_purchased < 0');
		}
                $array = $this->db->get()->row_array();
		return array("total"=>$array["total"]);
	}
}
?>