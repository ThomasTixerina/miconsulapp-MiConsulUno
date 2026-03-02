<?php
require_once("report.php");
class Sniper_general extends Report
{
	function __construct()
	{
		parent::__construct();
	}

    
	public function getDataColumns()
	{
		return array('Recibo', "Fecha","Servicios","Cobro","Paciente","Doctor","Pago(s)","Total","Comentarios");
	}                       


	
	public function getData(array $inputs)
	{		
        
    $resultado= $this->db->query("SELECT 
    `ospos_sales`.`sale_id`  AS id
    , DATE_FORMAT(`ospos_sales`.`sale_time`, '%d-%m-%Y') AS fecha
    , SUM(`ospos_sales_items`.`quantity_purchased`) AS cantidad
    , CONCAT(`users`.`nombre`,' ', `users`.`apellidop`,' ', `users`.`apellidom`) AS cobro
    , CONCAT( `ospos_expedientes`.`nombre`,' ', `ospos_expedientes`.`apellidop`,' ', `ospos_expedientes`.`apellidom`) AS paciente
    , CONCAT( `ospos_people`.`first_name` ,' ', `ospos_people`.`last_name` ,' ' ,`ospos_people`.`last_name2`)   AS doctor
    , `ospos_sales`.`payment_type` AS pagos
    , SUM(`ospos_sales_items`.`item_cost_price`) AS total
    , `ospos_sales`.`comment`
FROM
    `ospos_sales`
    INNER JOIN `ospos_people` 
        ON (`ospos_people`.`person_id` = `ospos_sales`.`dr_id`) AND (`ospos_people`.`practica_id` = `ospos_sales`.`practica_id`)
    INNER JOIN `users` 
        ON (`users`.`id` = `ospos_sales`.`employee_id`) AND (`users`.`practica_id` = `ospos_sales`.`practica_id`)
    INNER JOIN `ospos_expedientes` 
        ON (`ospos_expedientes`.`id` = `ospos_sales`.`customer_id`) AND (`ospos_expedientes`.`practica_id` = `ospos_sales`.`practica_id`)
    INNER JOIN `ospos_sales_items` 
        ON (`ospos_sales_items`.`sale_id` = `ospos_sales`.`sale_id`) AND (`ospos_sales_items`.`practica_id` = `ospos_sales`.`practica_id`)

    WHERE 
    `ospos_sales`.sucursal_id= '{$inputs['sucursal_id']}' and
    sale_time BETWEEN  '{$inputs['start_date']}' AND '{$inputs['end_date']} 23:59:59'  and
    `ospos_sales`.practica_id='{$this->Employee->get_logged_in_employee_info()->practica_id}'
    GROUP BY `ospos_sales`.`sale_id`;");
    
    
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
        WHERE 
        `ospos_sales`.sucursal_id= '{$inputs['sucursal_id']}' and
        sale_time BETWEEN  '{$inputs['start_date']}' AND '{$inputs['end_date']} 23:59:59'  and
        `ospos_sales`.practica_id='{$this->Employee->get_logged_in_employee_info()->practica_id}'
        GROUP BY `ospos_sales`.practica_id
        ");
            
            return $resultado->row_array();

    
    }

}
?>