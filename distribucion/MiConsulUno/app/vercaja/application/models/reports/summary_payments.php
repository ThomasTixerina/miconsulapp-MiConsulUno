<?php
require_once("report.php");
class Summary_payments extends Report
{
	function __construct()
	{
		parent::__construct();
	}
	
	public function getDataColumns()
	{
		return array($this->lang->line('reports_payment_type'), "Ubicaci&oacute;n", $this->lang->line('reports_total'));
	}
	
	public function getData(array $inputs)
	{
           $resultado= $this->db->query("
SELECT
    `ospos_sales_payments`.`payment_type`
    , `ospos_sucursales`.`nombre`  as sucursal_name
    , SUM(`ospos_sales_items`.`item_cost_price`)    as payment_amount
FROM
    `ospos_sales`
    INNER JOIN `ospos_sales_items` 
        ON (`ospos_sales`.`sale_id` = `ospos_sales_items`.`sale_id`)
    INNER JOIN `ospos_sucursales` 
        ON (`ospos_sucursales`.`id` = `ospos_sales`.`sucursal_id`)
    INNER JOIN `ospos_sales_payments` 
        ON (`ospos_sales_payments`.`sale_id` = `ospos_sales`.`sale_id`)
    WHERE sale_time BETWEEN  '{$inputs['start_date']}' AND '{$inputs['end_date']} 23:59:59'  and
    `ospos_sales`.practica_id='{$this->Employee->get_logged_in_employee_info()->practica_id}'
    GROUP BY    `ospos_sucursales`.`nombre`,`ospos_sales`.`payment_type`;");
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