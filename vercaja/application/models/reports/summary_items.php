<?php
require_once("report.php");
class Summary_items extends Report
{
	function __construct()
	{
		parent::__construct();
	}
	
	public function getDataColumns()
	{
		return array($this->lang->line('reports_item'),$this->lang->line('reports_quantity_purchased'), "Sucursal", $this->lang->line('reports_total'));//, $this->lang->line('reports_subtotal'), $this->lang->line('reports_tax'),$this->lang->line('reports_profit'));
	}
	
	public function getData(array $inputs)
	{
//		$this->db->select('nombre,name, sum(quantity_purchased) as quantity_purchased, 
//        sum(subtotal) as subtotal, sum(total) as total, sum(tax) as tax, sum(profit) as profit');
//		$this->db->from('sales_items_temp');
//		$this->db->join('items', 'sales_items_temp.item_id = items.item_id');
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
//		$this->db->group_by('items.item_id');
//		$this->db->order_by('name');

//		return $this->db->get()->result_array();		

            $resultado= $this->db->query("SELECT
    `ospos_items`.`name`
    , SUM(`ospos_sales_items`.`quantity_purchased`)
    , `ospos_sucursales`.`nombre`
    , SUM(`ospos_sales_items`.`item_cost_price`)   as total
FROM
    `ospos_sales`
    INNER JOIN `ospos_sales_items` 
        ON (`ospos_sales`.`sale_id` = `ospos_sales_items`.`sale_id`)
    INNER JOIN `ospos_sucursales` 
        ON (`ospos_sales`.`sucursal_id` = `ospos_sucursales`.`id`)
    INNER JOIN `ospos_items` 
        ON (`ospos_items`.`item_id` = `ospos_sales_items`.`item_id`)
    WHERE sale_time BETWEEN  '{$inputs['start_date']}' AND '{$inputs['end_date']} 23:59:59'  and
    `ospos_sales`.practica_id='{$this->Employee->get_logged_in_employee_info()->practica_id}'
    GROUP BY `ospos_items`.`name`, `ospos_sucursales`.`nombre`;");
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