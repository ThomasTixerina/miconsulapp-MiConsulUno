<?php
require_once("report.php");
class Sniper_servicios extends Report
{
	function __construct()
	{
		parent::__construct();
	}

	public function getDataColumns()
	{
		return array('Especialidad', "Servicio","Cantidad","Sucursal");
	}                       
	
	public function getData(array $inputs)
	{		
        
    $resultado= $this->db->query("SELECT
    `especialidades`.`especialidad`
    , `ospos_items`.`name`
    , sum(`ospos_sales_items`.`quantity_purchased` )    as cantidad
    , `ospos_sucursales`.`nombre`
FROM
    `ospos_sales_items`
    INNER JOIN `ospos_sales` 
        ON (`ospos_sales_items`.`practica_id` = `ospos_sales`.`practica_id`) AND (`ospos_sales_items`.`sale_id` = `ospos_sales`.`sale_id`)
    INNER JOIN `ospos_items` 
        ON (`ospos_sales_items`.`item_id` = `ospos_items`.`item_id`)
    INNER JOIN `especialidades` 
        ON (`ospos_items`.`especialidad` = `especialidades`.`id`)
    INNER JOIN `ospos_sucursales` 
        ON (`ospos_sucursales`.`id` = `ospos_sales_items`.`sucursal_id`) 
    WHERE 
    `ospos_sales`.sucursal_id= '{$inputs['sucursal_id']}' and
    sale_time BETWEEN  '{$inputs['start_date']}' AND '{$inputs['end_date']} 23:59:59'  and
    `ospos_sales`.practica_id='{$this->Employee->get_logged_in_employee_info()->practica_id}'
    GROUP BY `especialidades`.`especialidad`, `ospos_items`.`name`;");
    
    
    return $resultado->result_array();
	}
	
	public function getSummaryData(array $inputs)
	{

        $resultado= $this->db->query("SELECT
     sum(`ospos_sales_items`.`quantity_purchased` )   as total
FROM
    `ospos_sales_items`
    INNER JOIN `ospos_sales` 
        ON (`ospos_sales_items`.`practica_id` = `ospos_sales`.`practica_id`) AND (`ospos_sales_items`.`sale_id` = `ospos_sales`.`sale_id`)
    INNER JOIN `ospos_items` 
        ON (`ospos_sales_items`.`item_id` = `ospos_items`.`item_id`)
    INNER JOIN `especialidades` 
        ON (`ospos_items`.`especialidad` = `especialidades`.`id`)
    INNER JOIN `ospos_sucursales` 
        ON (`ospos_sucursales`.`id` = `ospos_sales_items`.`sucursal_id`) AND (`ospos_sucursales`.`practica_id` = `ospos_sales_items`.`practica_id`)
    WHERE 
    `ospos_sales`.sucursal_id= '{$inputs['sucursal_id']}' and
    sale_time BETWEEN  '{$inputs['start_date']}' AND '{$inputs['end_date']} 23:59:59'  and
    `ospos_sales`.practica_id='{$this->Employee->get_logged_in_employee_info()->practica_id}'
    GROUP BY `ospos_sales`.practica_id;
        ");
            
            return $resultado->row_array();

    
    }

}
?>