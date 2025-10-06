<?php
require_once("report.php");
class Summary_customers extends Report
{
	function __construct()
	{
		parent::__construct();
	}
	
	public function getDataColumns()
	{
		return array($this->lang->line('reports_customer'), "Ubicaci&oacute;n", $this->lang->line('reports_total'));
	}
	
	public function getData(array $inputs)
	{
//		$this->db->select('CONCAT(last_name, ", ",first_name) as customer, sucursal_name, sum(total) as total', false);
//		$this->db->from('sales_items_temp');
//		$this->db->join('customers', 'customers.person_id = sales_items_temp.customer_id');
//		$this->db->join('people', 'customers.person_id = people.person_id');
//		$this->db->join('sucursales', 'sales_items_temp.sucursal_id = sucursales.id','LEFT OUTER');
//		$this->db->where('sale_date BETWEEN "'. $inputs['start_date']. '" and "'. $inputs['end_date'].'"');
//		$this->db->where("FIND_IN_SET('".$this->session->userdata('person_id')."', personal_ids)");
//		if ($inputs['sale_type'] == 'sales')
//		{
//			$this->db->where('quantity_purchased > 0');
//		}
//		elseif ($inputs['sale_type'] == 'returns')
//		{
//			$this->db->where('quantity_purchased < 0');
//		}
//		$this->db->group_by('customer_id');
//		$this->db->order_by('last_name,sucursal_name');

//		return $this->db->get()->result_array();	

   	
        $resultado= $this->db->query("
        SELECT
    CONCAT( `ospos_people`.`first_name`,' ',`ospos_people`.`last_name`)  as customer
    , `ospos_sucursales`.`nombre`  as sucursal_name
    , sum(`ospos_sales_items`.`item_cost_price` )   as total
FROM
    `ospos_sales`
    INNER JOIN `ospos_sales_items` 
        ON (`ospos_sales`.`sale_id` = `ospos_sales_items`.`sale_id`)
    INNER JOIN `ospos_sucursales` 
        ON (`ospos_sales`.`sucursal_id` = `ospos_sucursales`.`id`)
    INNER JOIN `ospos_people` 
        ON (`ospos_people`.`person_id` = `ospos_sales`.`customer_id`) AND (`ospos_people`.`practica_id` = `ospos_sales`.`practica_id`)
    WHERE sale_time BETWEEN  '{$inputs['start_date']}' AND '{$inputs['end_date']} 23:59:59'  and
    `ospos_sales`.practica_id='{$this->Employee->get_logged_in_employee_info()->practica_id}'
    GROUP BY customer, sucursal_name
    ORDER BY customer;");
    return $resultado->result_array();
    
    }
	
	public function getSummaryData(array $inputs)
	{

        $resultado= $this->db->query("
        SELECT
 sum(`ospos_sales_items`.`item_cost_price` )   as total
FROM
    `ospos_sales`
    INNER JOIN `ospos_sales_items` 
        ON (`ospos_sales`.`sale_id` = `ospos_sales_items`.`sale_id`)
    INNER JOIN `ospos_sucursales` 
        ON (`ospos_sales`.`sucursal_id` = `ospos_sucursales`.`id`)
    INNER JOIN `ospos_people` 
        ON (`ospos_people`.`person_id` = `ospos_sales`.`customer_id`) AND (`ospos_people`.`practica_id` = `ospos_sales`.`practica_id`)
    WHERE sale_time BETWEEN  '{$inputs['start_date']}' AND '{$inputs['end_date']} 23:59:59'  and
    `ospos_sales`.practica_id='{$this->Employee->get_logged_in_employee_info()->practica_id}'
    GROUP BY `ospos_sales`.`customer_id`;");
            
            return $resultado->row_array();

    
    }
}
?>