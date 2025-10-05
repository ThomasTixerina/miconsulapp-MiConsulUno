<?php
require_once("report.php");
class Sniper_pacientes extends Report
{
	function __construct()
	{
		parent::__construct();
	}

	public function getDataColumns()
	{
		return array('Paciente', "Servicio","Cantidad","Fecha","Atendio","Cobro");
	}                       
	
	public function getData(array $inputs)
	{		
        
    $resultado= $this->db->query("SELECT
     CONCAT( `ospos_expedientes`.`nombre`,' ', `ospos_expedientes`.`apellidop`,' ', `ospos_expedientes`.`apellidom`) AS paciente
    , `ospos_items`.`name`   AS servicio
    , `ospos_sales_items`.`quantity_purchased` as cantidad
    , DATE_FORMAT(`ospos_sales`.`sale_time`, '%d-%m-%Y') AS fecha
    , CONCAT( `ospos_people`.`first_name` ,' ', `ospos_people`.`last_name` ,' ' ,`ospos_people`.`last_name2`)   AS doctor    
    , CONCAT(`users`.`nombre`,' ', `users`.`apellidop`,' ', `users`.`apellidom`) AS cobro
FROM
    `ospos_sales_items`
    INNER JOIN `ospos_sales` 
        ON (`ospos_sales_items`.`practica_id` = `ospos_sales`.`practica_id`) AND (`ospos_sales_items`.`sale_id` = `ospos_sales`.`sale_id`)
    INNER JOIN `ospos_items` 
        ON (`ospos_sales_items`.`item_id` = `ospos_items`.`item_id`)
    INNER JOIN `ospos_people` 
        ON (`ospos_people`.`practica_id` = `ospos_sales`.`practica_id`) AND (`ospos_people`.`person_id` = `ospos_sales`.`dr_id`)
    INNER JOIN `users` 
        ON (`users`.`id` = `ospos_sales`.`employee_id`) AND (`users`.`practica_id` = `ospos_sales`.`practica_id`)
    INNER JOIN `ospos_expedientes` 
        ON (`ospos_expedientes`.`id` = `ospos_sales`.`customer_id`) AND (`ospos_expedientes`.`practica_id` = `ospos_sales`.`practica_id`)
 WHERE 
    `ospos_sales`.practica_id='{$this->Employee->get_logged_in_employee_info()->practica_id}'
    and `ospos_sales`.`customer_id`='{$inputs['customer_id']}'
order by `ospos_expedientes`.`nombre` asc , `ospos_expedientes`.`apellidop` asc 
;");
    
    
    return $resultado->result_array();
	}
	
	public function getSummaryData(array $inputs)
	{

            return array();

    
    }

}
?>