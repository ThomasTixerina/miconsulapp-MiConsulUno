<?php
require_once("report.php");
class Sniper_detallado extends Report
{
	function __construct()
	{
		parent::__construct();
	}

	public function getDataColumns()
	{
		return array('Fecha', "Num venta","Sucursal","id_cobro","cobro","id_doctor","doctor","id_paciente","paciente"
        ,"id_especialidad","especialidad","id_servicio","descripcion_venta","descripcion","cantidad"
        , "precio","descuento","IVA","total","C. servicion","C. Material","Forma de pago","Comentarios" );
	}                       
	
	public function getData(array $inputs)
	{		
        
    $resultado= $this->db->query("SELECT
    DATE_FORMAT(`ospos_sales`.`sale_time`, '%d-%m-%Y') AS fecha
    , `ospos_sales`.`sale_id` as id_venta
    , `ospos_sucursales`.`nombre`  as sucursal
    , `ospos_sales`.`employee_id` as id_cobro
    , CONCAT(`users`.`nombre`,' ', `users`.`apellidop`,' ', `users`.`apellidom`) AS cobro
    , `ospos_sales`.`employee_id` as id_doctor
    , CONCAT( `ospos_people`.`first_name` ,' ', `ospos_people`.`last_name` ,' ' ,`ospos_people`.`last_name2`)   AS doctor
    , `ospos_sales`.`customer_id` as id_paciente
    , CONCAT( `ospos_expedientes`.`nombre`,' ', `ospos_expedientes`.`apellidop`,' ', `ospos_expedientes`.`apellidom`) AS paciente
    , `ospos_items`.`especialidad`  as id_especialidad
    , `especialidades`.`especialidad`
    , `ospos_sales_items`.`item_id`  as id_servicio
    , `ospos_sales_items`.`description`  as descripcion_venta
    , `ospos_items`.`name`  as descripcion
    , `ospos_sales_items`.`quantity_purchased`  as cantidad
    , `ospos_sales_items`.`item_unit_price`   as precio
    , `ospos_sales_items`.`discount_percent`  as descuento
    , `ospos_sales_items`.`iva`  as iva
    , `ospos_sales_items`.`item_cost_price`   as total
    , `ospos_sales_items`.`comision_servicio`  
    , `ospos_sales_items`.`comision_materiales`
    , `ospos_sales`.`payment_type`   as pago
    , `ospos_sales`.`comment`   as comentarios
FROM
    `ospos_sales_items`
    INNER JOIN `ospos_sales` 
        ON (`ospos_sales_items`.`sale_id` = `ospos_sales`.`sale_id`)
    INNER JOIN `ospos_items` 
        ON (`ospos_items`.`item_id` = `ospos_sales_items`.`item_id`)
    INNER JOIN `users` 
        ON (`users`.`id` = `ospos_sales`.`employee_id`)
    INNER JOIN `ospos_expedientes` 
        ON (`ospos_expedientes`.`id` = `ospos_sales`.`customer_id`)
    INNER JOIN `ospos_people` 
        ON (`ospos_people`.`person_id` = `ospos_sales`.`dr_id`)
    INNER JOIN `ospos_sucursales` 
        ON (`ospos_sales`.`sucursal_id` = `ospos_sucursales`.`id`)
    INNER JOIN `especialidades` 
        ON (`ospos_items`.`especialidad` = `especialidades`.`id`)
    WHERE 
    sale_time BETWEEN  '{$inputs['start_date']}' AND '{$inputs['end_date']} 23:59:59'  and
    `ospos_sales`.practica_id='{$this->Employee->get_logged_in_employee_info()->practica_id}'
 ");
    
//            return $resultado->row_array();
    
    return $resultado->result_array();
	}
	
	public function getSummaryData(array $inputs)
	{

            return array();

    
    }

}
?>