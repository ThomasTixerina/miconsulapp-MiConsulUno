<?php
require_once("report.php");
class Summary_sniper_general extends Report
{
	function __construct()
	{
		parent::__construct();
	}

	public function getDataColumns()
	{
		return array($this->lang->line('reports_date'), "Ubicaci&oacute;n", $this->lang->line('reports_total'));
	}
	
	public function getData(array $inputs)
	{		
        
    $resultado= $this->db->query("SELECT
    DATE_FORMAT(`ospos_sales`.`sale_time`, '%d-%m-%Y') AS sale_date
    , `ospos_sucursales`.`nombre` as     sucursal_name
    ,SUM( `ospos_sales_items`.`item_cost_price`) as total 
    FROM
    `ospos_sales`
    INNER JOIN `ospos_sales_items` 
    ON (`ospos_sales`.`sale_id` = `ospos_sales_items`.`sale_id`)
    INNER JOIN `ospos_sucursales` 
    ON (`ospos_sales`.`sucursal_id` = `ospos_sucursales`.`id`)
    WHERE sale_time BETWEEN  '{$inputs['start_date']}' AND '{$inputs['end_date']} 23:59:59'  and
    `ospos_sales`.practica_id='{$this->Employee->get_logged_in_employee_info()->practica_id}'
    GROUP BY sale_date, `ospos_sucursales`.`nombre`
    ORDER BY sale_time;");
    return $resultado->result_array();
	}
	
	public function getSummaryData(array $inputs)
	{

        $resultado= $this->db->query("SELECT
        SUM( `ospos_sales_items`.`item_cost_price`) as total
        FROM
        `ospos_sales`
        INNER JOIN `ospos_sales_items` 
        ON (`ospos_sales`.`sale_id` = `ospos_sales_items`.`sale_id`)
        INNER JOIN `ospos_sucursales` 
        ON (`ospos_sales`.`sucursal_id` = `ospos_sucursales`.`id`)
        WHERE sale_time BETWEEN  '{$inputs['start_date']}' AND '{$inputs['end_date']} 23:59:59'  and
        `ospos_sales`.practica_id='{$this->Employee->get_logged_in_employee_info()->practica_id}'
        GROUP BY `ospos_sales`.practica_id
        ");
            
            return $resultado->row_array();

    
    }

}
?>