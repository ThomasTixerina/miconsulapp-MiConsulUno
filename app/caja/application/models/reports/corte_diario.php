<?php
require_once("report.php");
class Corte_diario extends Report
{
	function __construct()
	{
		parent::__construct();
	}
	
	public function getDataColumns()
	{
		return array('summary' => array($this->lang->line('reports_sale_id'), $this->lang->line('reports_date'), $this->lang->line('reports_items_purchased'), $this->lang->line('reports_sold_by'), $this->lang->line('reports_sold_to'), "Atendido por", "Sucursal", $this->lang->line('reports_total'), "Valor de materiales", "Comisi&oacute;n", $this->lang->line('reports_payment_type'), $this->lang->line('reports_comments')),
                             //'details' => array($this->lang->line('reports_name'), $this->lang->line('reports_category'), $this->lang->line('reports_serial_number'), $this->lang->line('reports_description'), $this->lang->line('reports_quantity_purchased'), $this->lang->line('reports_subtotal'), $this->lang->line('reports_total'), $this->lang->line('reports_tax'), $this->lang->line('reports_profit'),$this->lang->line('reports_discount'))
                             'details' => array($this->lang->line('reports_name'), "Especialidad", $this->lang->line('reports_quantity_purchased'), $this->lang->line('reports_total'), $this->lang->line('reports_discount'))//,"Comisi&oacute;n")
		);		
	}
	
	public function getData(array $inputs)
	{
		$this->db->select('
                    
		
                    nombre, CONCAT(dr.first_name," ",dr.last_name) as dr_name, sales_items_temp.sale_id, sale_date, (quantity_purchased) as items_purchased, CONCAT(employee.first_name," ",employee.last_name) as employee_name, CONCAT(customer.first_name," ",customer.last_name) as customer_name, sum(subtotal) as subtotal, sum(total) as total, sum(tax) as tax, sum(profit) as profit, payment_type, comment', false);
		
                $this->db->from('sales_items_temp');
                //$this->db->group_by('sales_items_temp.sale_id');
		$this->db->join('people as employee', 'sales_items_temp.employee_id = employee.person_id');
		$this->db->join('people as dr', 'sales_items_temp.dr_id = dr.person_id');
		$this->db->join('people as customer', 'sales_items_temp.customer_id = customer.person_id', 'left');
		$this->db->join('sucursales', 'sales_items_temp.sucursal_id = sucursales.id','LEFT OUTER');
		$this->db->join('doctores', 'sales_items_temp.dr_id = doctores.id_doctor','LEFT OUTER');
		//$this->db->join('sales_comisiones', 'sales_items_temp.sale_id = sales_comisiones.sale_id','LEFT OUTER');
		$this->db->where('sale_date BETWEEN "'. $inputs['start_date']. '" and "'. $inputs['end_date'].'"');
		if ($inputs['sale_type'] == 'sales')
		{
			$this->db->where('quantity_purchased > 0');
		}
		elseif ($inputs['sale_type'] == 'returns')
		{
			$this->db->where('quantity_purchased < 0');
		}
		$this->db->group_by('sale_id');
		$this->db->order_by('nombre,dr.last_name,dr.first_name,sale_date');

		$data = array();
		$data['summary'] = $this->db->get()->result_array();
		$data['details'] = array();
		//echo "<div><pre>".print_r($data['summary'])."</pre></div>";
                $arrsalecomision = array();
		foreach($data['summary'] as $key=>$value)
		{
			$this->db->select('sale_id,items.materiales,items.especialidad, comision, name, category, quantity_purchased, serialnumber, sales_items_temp.description, subtotal,total, tax, profit, discount_percent');
			$this->db->distinct();
                        $this->db->from('sales_items_temp');
			$this->db->join('items', 'sales_items_temp.item_id = items.item_id');
			$this->db->join('doctores', 'sales_items_temp.dr_id = doctores.id_doctor','RIGHT');
			$this->db->where('sales_items_temp.sale_id = '.$value['sale_id']);
			$data['details'][$key] = $this->db->get()->result_array();
                        //echo var_dump($data["details"][$key]).'<BR>';
                        
                        /*$this->db->select('comision');
                        $this->db->from('sales_comisiones');
                        $this->db->join('sales_items_temp', 'sales_items_temp.sale_id = sales_comisiones.sale_id','INNER');
			$this->db->where('sales_comisiones.sale_id = '.$value['sale_id']);
                        $comisiones = $this->db->get()->result_array();
                        foreach ($comisiones as $comision){
                            $data['details'][$key]['comision']= $comision["comision"];
                        }
                        echo var_dump($comisiones);*/
                        
                        if (!in_array($data['summary'][$key]['sale_id'],$arrsalecomision)){
                        $this->db->select('sum(distinct comision) as comision,sum(distinct restamaterial) as restamaterial');
                        $this->db->distinct();
                        $this->db->from('sales_comisiones');
                        $this->db->join('sales_items_temp', 'sales_items_temp.sale_id = sales_comisiones.sale_id','OUTER LEFT');
			$this->db->where('sales_comisiones.sale_id = '.$value['sale_id']);
                        $comisiones = $this->db->get()->result_array();
                        foreach ($comisiones as $comision){
                            $data['summary'][$key]['comision']= $comision["comision"];
                            $data['summary'][$key]['restamaterial']= $comision["restamaterial"];
                        }
                        array_push($arrsalecomision,$data['summary'][$key]['sale_id']);
                        }
                }
                /*foreach ($data['details'] as $key=>$value){
                    foreach($value as $valu){
                    echo $key." ".$valu["name"]." ".$valu["sale_id"]."s
";
                    }
                    echo "<br>
<br>";
                }
                echo var_dump($data["details"]);*/
		return $data;
	}
	
	public function getSummaryData(array $inputs)
	{
		$this->db->select('sum(subtotal) as subtotal, sum(total) as total, sum(tax) as tax, sum(profit) as profit');
		$this->db->from('sales_items_temp');
		$this->db->where('sale_date BETWEEN "'. $inputs['start_date']. '" and "'. $inputs['end_date'].'"');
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