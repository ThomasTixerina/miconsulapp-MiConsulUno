<?php
require_once("report.php");
class Detailed_sales extends Report
{
	function __construct()
	{
		parent::__construct();
	}
	
	public function getDataColumns()
	{
		/*return array('summary' => array($this->lang->line('reports_sale_id'), $this->lang->line('reports_date'), $this->lang->line('reports_items_purchased'), $this->lang->line('reports_sold_by'), $this->lang->line('reports_sold_to'), $this->lang->line('reports_subtotal'), $this->lang->line('reports_total'), $this->lang->line('reports_tax'), $this->lang->line('reports_profit'), $this->lang->line('reports_payment_type'), $this->lang->line('reports_comments')),
					'details' => array($this->lang->line('reports_name'), $this->lang->line('reports_category'), $this->lang->line('reports_serial_number'), $this->lang->line('reports_description'), $this->lang->line('reports_quantity_purchased'), $this->lang->line('reports_subtotal'), $this->lang->line('reports_total'), $this->lang->line('reports_tax'), $this->lang->line('reports_profit'),$this->lang->line('reports_discount'))
		);*/
                return array('summary' => array($this->lang->line('reports_sale_id'), $this->lang->line('reports_date'), $this->lang->line('reports_sold_by'), $this->lang->line('reports_sold_to'), "Atendido por", "Ubicaci&oacute;n", $this->lang->line('reports_total'), "Pago de<br>materiales","Comisi&oacute;n", $this->lang->line('reports_payment_type'), $this->lang->line('reports_comments')),
                             //'details' => array($this->lang->line('reports_name'), $this->lang->line('reports_category'), $this->lang->line('reports_serial_number'), $this->lang->line('reports_description'), $this->lang->line('reports_quantity_purchased'), $this->lang->line('reports_subtotal'), $this->lang->line('reports_total'), $this->lang->line('reports_tax'), $this->lang->line('reports_profit'),$this->lang->line('reports_discount'))
                             'details' => array($this->lang->line('reports_name'), "Especialidad", $this->lang->line('reports_quantity_purchased'), $this->lang->line('reports_total'), $this->lang->line('reports_discount'))//,"Comisi&oacute;n")
		);
	}
	
	public function getData(array $inputs)
	{
        
//         $query = $this->db->query("SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'");
         $practica_id = $this->Employee->get_logged_in_employee_info()->practica_id;
         

    $resultado= $this->db->query("
SELECT
`ospos_sales`.`sale_id`
, `ospos_sucursales`.`nombre`
, `ospos_sales`.`sale_time` as sale_date,
CONCAT(`users`.`nombre`,' ', `users`.`apellidop`) AS employee_name , 
CONCAT(`ospos_people`.`first_name`,' ', `ospos_people`.`last_name`) AS dr_name , 
CONCAT(`ospos_expedientes`.`nombre`,' ', `ospos_expedientes`.`apellidop`) AS customer_name 
, SUM(`ospos_sales_items`.`quantity_purchased`)
, SUM(`ospos_sales_items`.`item_cost_price`) as total
, SUM(`ospos_sales_items`.`comision_servicio`) as comision
, SUM(`ospos_sales_items`.`comision_materiales`) as restamaterial
, ospos_sales.payment_type
, ospos_sales.comment
FROM
    `ospos_sales_items`
    INNER JOIN `ospos_sales` 
        ON (`ospos_sales_items`.`sale_id` = `ospos_sales`.`sale_id`)
    INNER JOIN `ospos_people` 
        ON (`ospos_sales`.`dr_id` = `ospos_people`.`person_id`)
    INNER JOIN `users` 
        ON (`users`.`id` = `ospos_sales`.`employee_id`)
    INNER JOIN `ospos_expedientes` 
        ON (`ospos_expedientes`.`id` = `ospos_sales`.`customer_id`)
    INNER JOIN `ospos_sucursales` 
        ON (`ospos_sucursales`.`id` = `ospos_sales`.`sucursal_id`)
WHERE sale_time BETWEEN  '{$inputs['start_date']}' AND '{$inputs['end_date']} 23:59:59'  
    and ospos_sales.practica_id='{$practica_id}'
    GROUP BY  `ospos_sales`.`sale_id`
    order by sale_time;");



        
        $data = array();
        $data['summary'] = $resultado->result_array();
        $data['details'] = array();
        
        $sql=mysqli_query("select *  FROM especialidades ");
        while($row=mysql_fetch_assoc($sql)){
            $especialidades[$row["id"]]=$row["especialidad"];
        }


        foreach($data['summary'] as $key=>$value)
        {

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
        
        return $data;
	}
	
	public function getSummaryData(array $inputs)
	{

         $practica_id = $this->Employee->get_logged_in_employee_info()->practica_id;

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
        `ospos_sales`.practica_id='{$practica_id}'
        ");
            return $resultado->row_array();
	}
        
        
        
        
        
        
        
	
	public function getDataColumns_suspended()
	{
		/*return array('summary' => array($this->lang->line('reports_sale_id'), $this->lang->line('reports_date'), $this->lang->line('reports_items_purchased'), $this->lang->line('reports_sold_by'), $this->lang->line('reports_sold_to'), $this->lang->line('reports_subtotal'), $this->lang->line('reports_total'), $this->lang->line('reports_tax'), $this->lang->line('reports_profit'), $this->lang->line('reports_payment_type'), $this->lang->line('reports_comments')),
					'details' => array($this->lang->line('reports_name'), $this->lang->line('reports_category'), $this->lang->line('reports_serial_number'), $this->lang->line('reports_description'), $this->lang->line('reports_quantity_purchased'), $this->lang->line('reports_subtotal'), $this->lang->line('reports_total'), $this->lang->line('reports_tax'), $this->lang->line('reports_profit'),$this->lang->line('reports_discount'))
		);*/
                return array('summary' => array($this->lang->line('reports_sale_id'), $this->lang->line('reports_date'), $this->lang->line('reports_sold_by'), $this->lang->line('reports_sold_to'), "Atendido por", "Ubicaci&oacute;n", $this->lang->line('reports_total'), "Pago de<br>materiales","Comisi&oacute;n", $this->lang->line('reports_payment_type'), $this->lang->line('reports_comments')),
                             //'details' => array($this->lang->line('reports_name'), $this->lang->line('reports_category'), $this->lang->line('reports_serial_number'), $this->lang->line('reports_description'), $this->lang->line('reports_quantity_purchased'), $this->lang->line('reports_subtotal'), $this->lang->line('reports_total'), $this->lang->line('reports_tax'), $this->lang->line('reports_profit'),$this->lang->line('reports_discount'))
                             'details' => array($this->lang->line('reports_name'), "Especialidad", $this->lang->line('reports_quantity_purchased'), $this->lang->line('reports_total'), $this->lang->line('reports_discount'))//,"Comisi&oacute;n")
		);
	}
	
	public function getData_suspended(array $inputs)
	{
            /*$sql = mysqli_query("SELECT ospos_sales_items_temp.sale_id, sum(distinct total) as total, sum(distinct quantity_purchased) as quantity_purchased, sum(distinct comision) as comision, sum(restamaterial) as restamaterial FROM ospos_sales_items_temp LEFT OUTER JOIN ospos_sales_comisiones ON ospos_sales_items_temp.sale_id=ospos_sales_comisiones.sale_id group by ospos_sales_items_temp.sale_id");

            while($row = mysql_fetch_assoc($sql)){
            
                echo "sale_id - ".$row["sale_id"]."<br>";
                echo "total - ".$row["total"]."<br>";
                echo "qp - ".$row["quantity_purchased"]."<br>";
                echo "comision - ".$row["comision"]."<br>";
                echo "restamaterial - ".$row["restamaterial"]."<br>";
                
                echo "<hr>";
            }*/
            
		$this->db->select('dr.person_id as dr_id, nombre,CONCAT(dr.first_name," ",dr.last_name) as dr_name,sales_suspended.sale_id, sale_time as sale_date, quantity_purchased, CONCAT(employee.first_name," ",employee.last_name) as employee_name, CONCAT(customer.first_name," ",customer.last_name) as customer_name, item_unit_price, payment_type, comment', false);
		$this->db->from('sales_suspended');
		$this->db->join('people as employee', 'sales_suspended.employee_id = employee.person_id');
		$this->db->join('people as dr', 'sales_suspended.dr_id = dr.person_id');
		$this->db->join('people as customer', 'sales_suspended.customer_id = customer.person_id', 'left');
		$this->db->join('sucursales', 'sales_suspended.sucursal_id = sucursales.id','LEFT OUTER');
		$this->db->join('sales_suspended_items', 'sales_suspended.sale_id = sales_suspended_items.sale_id','LEFT OUTER');
		//$this->db->join('doctores', 'sales_items_temp.dr_id = doctores.id_doctor','LEFT OUTER');
		//$this->db->where('sale_time BETWEEN "'. $inputs['start_date']. ' 00:00:00" and "'. $inputs['end_date'].'"');
		if ($inputs['sale_type'] == 'sales')
		{
			$this->db->where('quantity_purchased > 0');
		}
		elseif ($inputs['sale_type'] == 'returns')
		{
			$this->db->where('quantity_purchased < 0');
		}
		$this->db->group_by('sale_id');
		$this->db->order_by('sale_time');

		$data = array();
		$data['summary'] = $this->db->get()->result_array();
                /*foreach ($data['summary'] as $key=>$dato){
                    $this->db->select('sum(comision) as comision,sum(restamaterial) as restamaterial');
                    $this->db->from('sales_comisiones');
                    $this->db->where('sale_id = '.$dato["sale_id"]);
                    $datos = $this->db->get()->result_array();
                    $this->db->select('materiales as pagamateriales');
                    $this->db->from('doctores');
                    $this->db->where('id_doctor = '.$dato["dr_id"]);
                    $datos2 = $this->db->get()->row_array();
                    $data["summary"][$key]["comision"] = $datos[0]["comision"];
                    $data["summary"][$key]["pagamateriales"] = $datos2["pagamateriales"];
                    $data["summary"][$key]["restamaterial"] = $datos[0]["restamaterial"];
                }*/
		$data['details'] = array();
		
		foreach($data['summary'] as $key=>$value)
		{
			$this->db->select('(item_unit_price * quantity_purchased) as total, name, especialidad, quantity_purchased, serialnumber, sales_suspended_items.description, discount_percent');
			$this->db->from('sales_suspended_items');
			$this->db->join('items', 'sales_suspended_items.item_id = items.item_id');
			$this->db->where('sale_id = '.$value['sale_id']);
			$data['details'][$key] = $this->db->get()->result_array();
		}
                //echo var_dump($data["details"]);
		
		return $data;
	}
	
	public function getSummaryData_suspended(array $inputs)
	{
		$this->db->select('sum(item_unit_price * quantity_purchased) as total');
		$this->db->from('sales_suspended_items');
		//$this->db->join('sales_suspended', 'sales_suspended_items.sale_id = sales_suspended.sale_id','LEFT OUTER');
		//$this->db->where('sale_time BETWEEN "'. $inputs['start_date']. '" and "'. $inputs['end_date'].'"');
		if ($inputs['sale_type'] == 'sales')
		{
			$this->db->where('quantity_purchased > 0');
		}
		elseif ($inputs['sale_type'] == 'returns')
		{
			$this->db->where('quantity_purchased < 0');
		}
		
		return $this->db->get()->row_array();
	}
}
?>