<?php
class Item_taxes extends CI_Model
{
	/*
	Gets tax info for a particular item
	*/
	function get_info($item_id)
	{
//        echo "es item con inpuestos ??<br>";
        
//        $this->db->select('iva');
//		$this->db->from('items');
//        $this->db->where('item_id',$item_id);
//		$this->db->where('iva',1);
		//return an array of taxes for an item
		//return $this->db->get()->result_array();

        $query = $this->db->query("select iva from ospos_items where item_id='$item_id' and iva=1");

        if ($query->num_rows() > 0)
        {
//          echo "si tiene iva<br>";  
            $sucursal_id=$this->sale_lib->get_sucursal();
            $query = $this->db->query("select iva as percent from ospos_sucursales where id='$sucursal_id'");
            return  $query->result_array();
        }
        return array(); 
                
	}
	
	/*
	Inserts or updates an item's taxes
	*/
	function save(&$items_taxes_data, $item_id)
	{
		//Run these queries as a transaction, we want to make sure we do all or nothing
		$this->db->trans_start();

		$this->delete($item_id);
		
		foreach ($items_taxes_data as $row)
		{
			$row['item_id'] = $item_id;
			$this->db->insert('items_taxes',$row);		
		}
		
		$this->db->trans_complete();
		return true;
	}
	
	function save_multiple(&$items_taxes_data, $item_ids)
	{
		foreach($item_ids as $item_id)
		{
			$this->save($items_taxes_data, $item_id);
		}
	}

	/*
	Deletes taxes given an item
	*/
	function delete($item_id)
	{
		return $this->db->delete('items_taxes', array('item_id' => $item_id)); 
	}
}
?>
