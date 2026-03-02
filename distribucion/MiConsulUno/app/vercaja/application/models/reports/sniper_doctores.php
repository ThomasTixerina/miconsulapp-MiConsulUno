<?php
require_once("report.php");
class Sniper_doctores extends Report
{
	function __construct()
	{
		parent::__construct();
	}

	public function getDataColumns()
	{
//		return array('Doctor', "Servicios","Com. servicio","Com. Material");
        return array('summary' => array('Doctor', "Servicios","Com. servicio","Com. Material"),
            'details' => array(
                "POS",
                "Servicio",
                "Cantidad",
                "Precio",
                "Descuento",
                "C. Serivicio",
                "C. Materiales")
        );
	}                       
	
	public function getData(array $inputs)
	{		
        
    $resultado= $this->db->query("SELECT
     CONCAT( `ospos_people`.`first_name` ,' ', `ospos_people`.`last_name` ,' ' ,`ospos_people`.`last_name2`)   AS doctor
    , SUM(`ospos_sales_items`.`quantity_purchased`)  AS cantidad
    , SUM(`ospos_sales_items`.`comision_servicio`)  AS servicios
    , SUM(`ospos_sales_items`.`comision_materiales`) AS materiales
FROM
    `ospos_sales_items`
    INNER JOIN `ospos_sales` 
        ON (`ospos_sales_items`.`practica_id` = `ospos_sales`.`practica_id`) AND (`ospos_sales_items`.`sale_id` = `ospos_sales`.`sale_id`)
    INNER JOIN `ospos_items` 
        ON (`ospos_sales_items`.`item_id` = `ospos_items`.`item_id`)
    INNER JOIN `ospos_people` 
        ON (`ospos_people`.`person_id` = `ospos_sales`.`dr_id`) AND (`ospos_people`.`practica_id` = `ospos_sales`.`practica_id`)
    WHERE 
    sale_time BETWEEN  '{$inputs['start_date']}' AND '{$inputs['end_date']} 23:59:59'  
    and  `ospos_sales`.`dr_id`='{$inputs['employee_id']}'
    and `ospos_sales`.practica_id='{$this->Employee->get_logged_in_employee_info()->practica_id}'  
    GROUP BY `ospos_sales`.`dr_id`;
    ");
    
    
//    return $resultado->result_array();

        $data = array();
        $data['summary'] = $resultado->result_array();
        $data['details'] = array();

        foreach($data['summary'] as $key=>$value)
        {
            $resultado= $this->db->query("SELECT
    `ospos_sales_items`.`sale_id`
    , `ospos_items`.`name`
    , `ospos_sales_items`.`quantity_purchased`
    , `ospos_sales_items`.`item_cost_price`
    , `ospos_sales_items`.`item_unit_price`
    , `ospos_sales_items`.`discount_percent`
    , `ospos_sales_items`.`comision_servicio`
    , `ospos_sales_items`.`comision_materiales`
FROM
    `ospos_sales`
    INNER JOIN `ospos_sales_items`
        ON (`ospos_sales`.`sale_id` = `ospos_sales_items`.`sale_id`)
    INNER JOIN `ospos_items`
        ON (`ospos_items`.`item_id` = `ospos_sales_items`.`item_id`)
        WHERE
            `ospos_sales`.sale_time BETWEEN  '{$inputs['start_date']}' AND '{$inputs['end_date']} 23:59:59'
            and  `ospos_sales`.`dr_id`='{$inputs['employee_id']}'
            and `ospos_sales`.practica_id='{$this->Employee->get_logged_in_employee_info()->practica_id}'
            order BY `ospos_sales_items`.`sale_id`;
            ");
            $data['details'][$key] = $resultado->result_array();
        }

        return $data;



	}
	
	public function getSummaryData(array $inputs)
	{

        $resultado= $this->db->query("SELECT
     SUM(`ospos_sales_items`.`quantity_purchased`)  AS d_cantidad
    , SUM(`ospos_sales_items`.`comision_servicio`)  AS d_servicios
    , SUM(`ospos_sales_items`.`comision_materiales`) AS d_materiales
FROM
    `ospos_sales_items`
    INNER JOIN `ospos_sales` 
        ON (`ospos_sales_items`.`practica_id` = `ospos_sales`.`practica_id`) AND (`ospos_sales_items`.`sale_id` = `ospos_sales`.`sale_id`)
    INNER JOIN `ospos_items` 
        ON (`ospos_sales_items`.`item_id` = `ospos_items`.`item_id`)
    INNER JOIN `ospos_people` 
        ON (`ospos_people`.`person_id` = `ospos_sales`.`dr_id`) AND (`ospos_people`.`practica_id` = `ospos_sales`.`practica_id`)
    WHERE 
    sale_time BETWEEN  '{$inputs['start_date']}' AND '{$inputs['end_date']} 23:59:59'  
    and  `ospos_sales`.`dr_id`='{$inputs['employee_id']}'
    and  `ospos_sales`.practica_id='{$this->Employee->get_logged_in_employee_info()->practica_id}'  
    GROUP BY `ospos_sales`.`practica_id`
        ");
            
            return $resultado->row_array();

    
    }

}
?>