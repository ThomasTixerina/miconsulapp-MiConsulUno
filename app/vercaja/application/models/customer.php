<?php
class Customer extends Person
{	
	/*
	Determines if a given person_id is a customer
	*/
	function exists($person_id)
	{
		$this->db->from('customers');	
		$this->db->join('people', 'people.person_id = customers.person_id');
		$this->db->where('customers.person_id',$person_id);
		$query = $this->db->get();
		
		return ($query->num_rows()==1);
	}
	
	/*
	Returns all the customers
	*/
	function get_all($limit=10000, $offset=0)
	{
       $practica_id=$this->Employee->get_logged_in_employee_info()->practica_id;
		$this->db->from('customers');
		$this->db->join('people','customers.person_id=people.person_id');			
		$this->db->where('deleted',0);
                $this->db->where('people.practica_id',$practica_id);
		$this->db->order_by("last_name", "asc");
		$this->db->limit($limit);
		$this->db->offset($offset);
		return $this->db->get();		
	}
	
	function count_all()
	{
		$this->db->from('customers');
		$this->db->where('deleted',0);
		return $this->db->count_all_results();
	}
	
	/*
	Gets information about a particular customer
	*/
	function get_info($customer_id)
	{
		$this->db->from('expedientes');	
		$this->db->join('people', 'people.person_id = expedientes.id');
		$this->db->where('expedientes.id',$customer_id);
		$query = $this->db->get();
		
		if($query->num_rows()==1)
		{
			return $query->row();
		}
		else
		{
			//Get empty base parent object, as $customer_id is NOT an customer
			$person_obj=parent::get_info(-1);
			
			//Get all the fields from customer table
			$fields = $this->db->list_fields('expedientes');
			
			//append those fields to base parent object, we we have a complete empty object
			foreach ($fields as $field)
			{
				$person_obj->$field='';
			}
			
			return $person_obj;
		}
	}
	
	/*
	Gets information about multiple customers
	*/
	function get_multiple_info($customer_ids)
	{
		$this->db->from('customers');
		$this->db->join('people', 'people.person_id = customers.person_id');		
		$this->db->where_in('customers.person_id',$customer_ids);
		$this->db->order_by("last_name", "asc");
		return $this->db->get();		
	}
	
	/*
	Inserts or updates a customer
	*/
	function save(&$person_data, &$customer_data,$customer_id=false)
	{
		$success=false;
		//Run these queries as a transaction, we want to make sure we do all or nothing
		$this->db->trans_start();
		
		if(parent::save($person_data,$customer_id))
		{
			if (!$customer_id or !$this->exists($customer_id))
			{
				$customer_data['person_id'] = $person_data['person_id'];
				$success = $this->db->insert('customers',$customer_data);

                $resultado= $this->db->query("SELECT * FROM colonias WHERE id='".$this->input->post('id_colonia')."'");
                $db=$resultado->row_array();

                $expedientes_data = array(
                    'id'=>$person_data['person_id'],
                    'practica_id'=>$person_data['practica_id'],
            		'nombre'=>$person_data['first_name'],
            		'apellidop'=>$person_data['last_name'],
            		'apellidom'=>$person_data['last_name2'],
            		'telefono'=>$person_data['phone_number'],
            		'celular'=>$person_data['celular'],
            		'direccion'=>$person_data['address_1'],
            		'genero'=>$person_data['genero'],
            		'email'=>$person_data['email'],
            		'id_colonia'=>$person_data['id_colonia'],
            		'colonia'=>$db['colonia'],
            		'municipio'=>$db['municipio'],
            		'estado'=>$db['estado'],
            		'cp'=>$db['cp'],
            		'nacimiento'=>$person_data['nacimiento'],
                    'fecha'=>date("Y-m-d H:i:s")
        		);
                $success2 = $this->db->insert('expedientes',$expedientes_data);			
			}
			else
			{
				$this->db->where('person_id', $customer_id);
				$success = $this->db->update('customers',$customer_data);
			}
			
		}
		
		$this->db->trans_complete();		
		return $success;
	}
	
	/*
	Deletes one customer
	*/
	function delete($customer_id)
	{
		$this->db->where('person_id', $customer_id);
		return $this->db->update('customers', array('deleted' => 1));
	}
	
	/*
	Deletes a list of customers
	*/
	function delete_list($customer_ids)
	{
		$this->db->where_in('person_id',$customer_ids);
		return $this->db->update('customers', array('deleted' => 1));
 	}
 	
 	/*
	Get search suggestions to find customers
	*/
	function get_search_suggestions($search,$limit=25)
	{
		$suggestions = array();
		
		$this->db->from('customers');
		$this->db->join('people','customers.person_id=people.person_id');	
		$this->db->where("(first_name LIKE '%".$this->db->escape_like_str($search)."%' or 
		last_name LIKE '%".$this->db->escape_like_str($search)."%' or 
		CONCAT(`first_name`,' ',`last_name`) LIKE '%".$this->db->escape_like_str($search)."%') and deleted=0");
		$this->db->order_by("last_name", "asc");		
		$by_name = $this->db->get();
		foreach($by_name->result() as $row)
		{
			$suggestions[]=$row->first_name.' '.$row->last_name;		
		}
		
		$this->db->from('customers');
		$this->db->join('people','customers.person_id=people.person_id');	
		$this->db->where('deleted',0);		
		$this->db->like("email",$search);
		$this->db->order_by("email", "asc");		
		$by_email = $this->db->get();
		foreach($by_email->result() as $row)
		{
			$suggestions[]=$row->email;		
		}

		$this->db->from('customers');
		$this->db->join('people','customers.person_id=people.person_id');	
		$this->db->where('deleted',0);		
		$this->db->like("phone_number",$search);
		$this->db->order_by("phone_number", "asc");		
		$by_phone = $this->db->get();
		foreach($by_phone->result() as $row)
		{
			$suggestions[]=$row->phone_number;		
		}
		
		$this->db->from('customers');
		$this->db->join('people','customers.person_id=people.person_id');	
		$this->db->where('deleted',0);		
		$this->db->like("account_number",$search);
		$this->db->order_by("account_number", "asc");		
		$by_account_number = $this->db->get();
		foreach($by_account_number->result() as $row)
		{
			$suggestions[]=$row->account_number;		
		}
		
		//only return $limit suggestions
		if(count($suggestions > $limit))
		{
			$suggestions = array_slice($suggestions, 0,$limit);
		}
		return $suggestions;
	
	}
	
	/*
	Get search suggestions to find customers
	*/
	function get_customer_search_suggestions($search,$limit=25)
	{
        $this->load->model('Employee');
		$data['user_info']=$this->Employee->get_logged_in_employee_info();
        $practica_id = $data['user_info']->practica_id;
        
        
		$suggestions = array();
		
//		$this->db->from('expedientes');
//		$this->db->join('people','expedientes.id=people.person_id');
//		$this->db->where("(nombre LIKE '%".$this->db->escape_like_str($search)."%' or 
//		apellidop LIKE '%".$this->db->escape_like_str($search)."%' or 
//		apellidom LIKE '%".$this->db->escape_like_str($search)."%' or 
//		CONCAT(`nombre`,' ',`apellidop`) LIKE '%".$this->db->escape_like_str($search)."%')");
//        $this->db->where("expedientes.practica_id",$practica_id);
//		$this->db->order_by("apellidop", "asc");
//        $by_name = $this->db->get();
		
         $likes=multilike("concat_ws(nombre,' ',apellidop,' ',apellidom)",$search);
        
        $resultado= $this->db->query("SELECT *
FROM
    `ospos_people`
    INNER JOIN `ospos_expedientes` 
        ON (`ospos_people`.`person_id` = `ospos_expedientes`.`id`)
        WHERE 
        $likes  and `ospos_expedientes`.`practica_id` ='{$this->Employee->get_logged_in_employee_info()->practica_id}'
        ORDER BY `ospos_expedientes`.`apellidop` ASC
        ");
            
//        $resultado->row_array();
                    foreach($resultado->result_array() as $row)
            {
                  $suggestions[]=  $row['id'].'|'.$row['nombre'].' '. $row['apellidop'].' '.$row['apellidom'];

            }

        
 //       foreach($resultado->result_array() as $row)
//		{
//			$suggestions[]=$row->id.'|'.$row->nombre.' '.$row->apellidop.' '.$row->apellidom;		
//		}


		//only return $limit suggestions
		if(count($suggestions > $limit))
		{
			$suggestions = array_slice($suggestions, 0,$limit);
		}
        
		return $suggestions;
        
        
        /*
		$suggestions = array();
		
		$this->db->from('customers');
		$this->db->join('people','customers.person_id=people.person_id');	
		$this->db->where("(first_name LIKE '%".$this->db->escape_like_str($search)."%' or 
		last_name LIKE '%".$this->db->escape_like_str($search)."%' or 
		CONCAT(`first_name`,' ',`last_name`) LIKE '%".$this->db->escape_like_str($search)."%') and deleted=0");
		$this->db->order_by("last_name", "asc");		
		$by_name = $this->db->get();
		foreach($by_name->result() as $row)
		{
			$suggestions[]=$row->person_id.'|'.$row->first_name.' '.$row->last_name;		
		}
		
		$this->db->from('customers');
		$this->db->join('people','customers.person_id=people.person_id');	
		$this->db->where('deleted',0);		
		$this->db->like("account_number",$search);
		$this->db->order_by("account_number", "asc");		
		$by_account_number = $this->db->get();
		foreach($by_account_number->result() as $row)
		{
			$suggestions[]=$row->person_id.'|'.$row->account_number;
		}

		//only return $limit suggestions
		if(count($suggestions > $limit))
		{
			$suggestions = array_slice($suggestions, 0,$limit);
		}
		return $suggestions;
        */

	}
	/*
	Preform a search on customers
	*/
	function search($search)
	{
		$this->db->from('customers');
		$this->db->join('people','customers.person_id=people.person_id');		
		$this->db->where("(first_name LIKE '%".$this->db->escape_like_str($search)."%' or 
		last_name LIKE '%".$this->db->escape_like_str($search)."%' or 
		email LIKE '%".$this->db->escape_like_str($search)."%' or 
		phone_number LIKE '%".$this->db->escape_like_str($search)."%' or 
		account_number LIKE '%".$this->db->escape_like_str($search)."%' or 
		CONCAT(`first_name`,' ',`last_name`) LIKE '%".$this->db->escape_like_str($search)."%') and deleted=0");		
		$this->db->order_by("last_name", "asc");
		
		return $this->db->get();	
	}

}
?>
