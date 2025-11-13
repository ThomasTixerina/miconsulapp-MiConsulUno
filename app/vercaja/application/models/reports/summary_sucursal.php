<?php
require_once("report.php");
class Summary_sucursal extends Report
{
	function __construct()
	{
		parent::__construct();
	}
	
	public function getDataColumns()
	{
		return array("Ubicaci&oacute;n", $this->lang->line('reports_total'));
	}
	
	public function getData(array $inputs)
	{
            /*$sql = mysqli_query("SELECT * FROM ospos_sales_items_temp");
            $row = mysql_fetch_assoc($sql);
            echo var_dump($row);
            while($row = mysql_fetch_assoc($sql)){
                echo $row["sucursal_name"].$row["sale_id"]."<br>";
            }
            for ($i=0;$i<25;$i++){
            echo mysql_field_name($sql,$i)."<br>";
            }*/
		$this->db->select('sucursal_name,sucursal_id, sum(subtotal) as subtotal, sum(total) as total, sum(tax) as tax, sum(profit) as profit', false);
		$this->db->from('sales_items_temp');
		$this->db->join('sucursales', 'sucursales.id = sales_items_temp.sucursal_id');
		$this->db->where('sale_date BETWEEN "'. $inputs['start_date']. '" and "'. $inputs['end_date'].'"');
		$this->db->where("FIND_IN_SET('".$this->session->userdata('person_id')."', personal_ids)");
		if ($inputs['sale_type'] == 'sales')
		{
			$this->db->where('quantity_purchased > 0');
		}
		elseif ($inputs['sale_type'] == 'returns')
		{
			$this->db->where('quantity_purchased < 0');
		}
		$this->db->group_by('sucursal_name');
		$this->db->order_by('sucursal_name');

		return $this->db->get()->result_array();		
	}
	
	public function getSummaryData(array $inputs)
	{
		//$this->db->select('sum(subtotal) as subtotal, sum(total) as total, sum(tax) as tax, sum(profit) as profit');
		$this->db->select('sum(total) as total');
		$this->db->from('sales_items_temp');
		$this->db->join('sucursales', 'sucursales.id = sales_items_temp.sucursal_id');
		$this->db->where('sale_date BETWEEN "'. $inputs['start_date']. '" and "'. $inputs['end_date'].'"');
		$this->db->where("FIND_IN_SET('".$this->session->userdata('person_id')."', personal_ids)");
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