<?php
require_once("report.php");
class Summary_employees extends Report
{
	function __construct()
	{
		parent::__construct();
	}
	
	public function getDataColumns()
	{
		return array($this->lang->line('reports_employee'), $this->lang->line('reports_total'), "Total de procedimientos");
	}
	
	public function getData(array $inputs)
	{
            $resultado= $this->db->query("
    SELECT
    CONCAT(`ospos_people`.`last_name`, ' ',`ospos_people`.`first_name`) AS employee
    , SUM(`ospos_sales_items`.`quantity_purchased`) as quantity_purchased
    , SUM(`ospos_sales_items`.`item_cost_price`) as total
FROM
    `ospos_sales`
    INNER JOIN `ospos_sales_items` 
        ON (`ospos_sales`.`sale_id` = `ospos_sales_items`.`sale_id`)
    INNER JOIN `ospos_items` 
        ON (`ospos_items`.`item_id` = `ospos_sales_items`.`item_id`)
    INNER JOIN `ospos_people` 
        ON (`ospos_people`.`person_id` = `ospos_sales`.`dr_id`)
    WHERE sale_time BETWEEN  '{$inputs['start_date']}' AND '{$inputs['end_date']} 23:59:59'  and
    `ospos_sales`.practica_id='{$this->Employee->get_logged_in_employee_info()->practica_id}'
    GROUP BY employee;");
    return $resultado->result_array();	}
	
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