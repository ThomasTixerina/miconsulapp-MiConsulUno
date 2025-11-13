<?php
require_once("report.php");
class Specific_employee extends Report
{
	function __construct()
	{
		parent::__construct();
	}
	
	public function getDataColumns()
	{
		return array('summary' => array($this->lang->line('reports_sale_id'), $this->lang->line('reports_date'), "Cobrado por", $this->lang->line('reports_sold_to'), $this->lang->line('reports_total'), "Pago de<br>materiales","Comisi&oacute;n", $this->lang->line('reports_payment_type'), $this->lang->line('reports_comments')),
					'details' => array($this->lang->line('reports_name'), "Especialidad", $this->lang->line('reports_quantity_purchased'), $this->lang->line('reports_total'), $this->lang->line('reports_discount'))
		);		
	}
	
	public function getData(array $inputs)
	{

    $resultado= $this->db->query("
    SELECT
    SUM(`ospos_sales_items`.`comision_servicio`) AS comision
    , SUM(`ospos_sales_items`.`comision_materiales`) AS restamaterial
    , `ospos_sales`.`sale_id`
    , `ospos_sales`.`sale_time` AS sale_date
    , SUM(`ospos_sales_items`.`quantity_purchased`) AS items_purchased
    , CONCAT(`users`.`nombre`,' ', `users`.`apellidop`)  AS employee_name
    , CONCAT(`ospos_people`.`first_name`,' ', `ospos_people`.`last_name`)  AS customer_name
    , SUM(`ospos_sales_items`.`item_cost_price`) AS total
    , `ospos_sales`.`payment_type` 
    , `ospos_sales`.`comment`
FROM
    `ospos_sales`
    INNER JOIN `ospos_sales_items` 
        ON (`ospos_sales`.`sale_id` = `ospos_sales_items`.`sale_id`)
    INNER JOIN `ospos_people` 
        ON (`ospos_people`.`person_id` = `ospos_sales`.`dr_id`)
    INNER JOIN `ospos_expedientes` 
        ON (`ospos_expedientes`.`id` = `ospos_sales`.`customer_id`)
    INNER JOIN `users` 
        ON (`users`.`id` = `ospos_sales`.`employee_id`)
    WHERE sale_time BETWEEN  '{$inputs['start_date']}' AND '{$inputs['end_date']} 23:59:59'  
     and ospos_sales.dr_id='".$inputs['employee_id']."' 
    and ospos_sales.practica_id='{$this->Employee->get_logged_in_employee_info()->practica_id}'
    GROUP BY  `ospos_sales`.`sale_id`
    order by sale_time;");
//    return $resultado->result_array();    



        
		$data = array();
		$data['summary'] = $resultado->result_array();
		$data['details'] = array();
		
        //sniper
//        echo $this->db->last_query();
  
//    echo "malo 1";

//        $sql=mysqli_query("SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'");
//        echo "SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'";
//        $row=mysql_fetch_assoc($sql);
//        $practica_id = $query["practica_id"];
 //          $query = $this->db->query("SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'");
         $practica_id = $this->Employee->get_logged_in_employee_info()->practica_id;
      
//    echo "<br>select *  FROM especialidades WHERE practica_id='$practica_id'";
        
        
//        $sql=mysqli_query("select *  FROM especialidades WHERE practica_id='$practica_id'");
        $sql=mysqli_query("select *  FROM especialidades ");
        while($row=mysql_fetch_assoc($sql)){
            $especialidades[$row["id"]]=$row["especialidad"];
        }

//    echo "malo 3";

		foreach($data['summary'] as $key=>$value)
		{
//			$this->db->select('name, especialidad, quantity_purchased, subtotal,total, discount_percent');
//			$this->db->from('sales_items_temp');
//			$this->db->join('items', 'sales_items_temp.item_id = items.item_id');
//			$this->db->where('sale_id = '.$value['sale_id']);

            $resultado= $this->db->query("SELECT
                `ospos_items`.`name`
                , `ospos_items`.`especialidad`
                , `ospos_sales_items`.`quantity_purchased`
                , `ospos_sales_items`.`item_unit_price` as subtotal
                , `ospos_sales_items`.`item_cost_price`  as total
                , `ospos_sales_items`.`discount_percent`
                FROM
                `ospos_sales_items`
                INNER JOIN `ospos_items` 
                ON (`ospos_sales_items`.`item_id` = `ospos_items`.`item_id`)
                WHERE (`ospos_sales_items`.`sale_id` ={$value['sale_id']});");



			$data['details'][$key] = $resultado->result_array();
                foreach($data['details'][$key] as $ke=>$value){
                   $data["details"][$key][$ke]["especialidad"]=$especialidades[$data["details"][$key][$ke]["especialidad"]];
                }
		}
//    echo "malo 4";
		
		return $data;
	}
	
	public function getSummaryData(array $inputs)
	{

        $resultado= $this->db->query("
SELECT
     SUM(`ospos_sales_items`.`comision_servicio`)  as cservicio
    , SUM(`ospos_sales_items`.`comision_materiales`) as  cmaterial
    ,     SUM(`ospos_sales_items`.`item_cost_price`)       as total

FROM
    `ospos_sales_items`
    INNER JOIN `ospos_sales` 
        ON (`ospos_sales_items`.`sale_id` = `ospos_sales`.`sale_id`)
    WHERE sale_time BETWEEN  '{$inputs['start_date']}' AND '{$inputs['end_date']} 23:59:59'  and
    `ospos_sales`.practica_id='{$this->Employee->get_logged_in_employee_info()->practica_id}'
     and ospos_sales.dr_id='".$inputs['employee_id']."' 
    GROUP BY `ospos_sales`.`dr_id`;");
            
            return $resultado->row_array();

	}
}
?>