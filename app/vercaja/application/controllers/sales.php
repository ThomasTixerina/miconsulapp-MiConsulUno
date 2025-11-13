<?php
    require_once ("secure_area.php");
    class Sales extends Secure_area
    {
        function __construct()
        {
            parent::__construct('sales');
            $this->load->library('sale_lib');
        }

        function index()
        {
            $this->_reload();
        }

        function item_search()
        {
            $suggestions = $this->Item->get_item_search_suggestions($this->input->post('q'),$this->input->post('limit'));
            $suggestions = array_merge($suggestions, $this->Item_kit->get_item_kit_search_suggestions($this->input->post('q'),$this->input->post('limit')));
            echo implode("\n",$suggestions);
        }

        function customer_search()
        {
            $suggestions = $this->Customer->get_customer_search_suggestions($this->input->post('q'),$this->input->post('limit'));
            echo implode("\n",$suggestions);
        }
        function employee_search()
        {
            $suggestions = $this->Employee->get_employee_search_suggestions($this->input->get_post('q'),$this->input->get_post('limit'));
            echo implode("\n",$suggestions);
        }
        function employee_search_all()
        {
            $suggestions = $this->Employee->get_employee_search_suggestions_all($this->input->get_post('q'),$this->input->get_post('limit'));
            echo implode("\n",$suggestions);
        }
        function sucursal_search()
        {
            $suggestions = $this->Employee->get_sucursal_search_suggestions($this->input->post('q'),$this->input->post('limit'));
            echo implode("\n",$suggestions);
        }

        function select_customer()
        {
            $customer_id = $this->input->post("customer");
            $this->sale_lib->set_customer($customer_id);
            $this->_reload();
        }
        function select_employee()
        {
            $employee_id = $this->input->post("employee");
            $this->sale_lib->set_employee($employee_id);
            $this->_reload();
        }
        function select_sucursal()
        {
            $sucursal_id = $this->input->post("sucursal");
            $this->sale_lib->set_sucursal($sucursal_id);
            $this->_reload();
        }

        function change_mode()
        {
            $mode = $this->input->post("mode");
            $this->sale_lib->set_mode($mode);
            $this->_reload();
        }

        function set_comment() 
        {
            $this->sale_lib->set_comment($this->input->post('comment'));
        }

        function set_email_receipt()
        {
            $this->sale_lib->set_email_receipt($this->input->post('email_receipt'));
        }

        //Alain Multiple Payments
        function add_payment()
        {		
            $data=array();
            $this->form_validation->set_rules('amount_tendered', 'lang:sales_amount_tendered', 'numeric');

            if ($this->form_validation->run() == FALSE)
            {
                if ( $this->input->post('payment_type') == $this->lang->line('sales_gift_card') )
                    $data['error']=$this->lang->line('sales_must_enter_numeric_giftcard');
                else
                    $data['error']=$this->lang->line('sales_must_enter_numeric');

                $this->_reload($data);
                return;
            }

            $payment_type=$this->input->post('payment_type');
            if ( $payment_type == $this->lang->line('sales_giftcard') )
            {
                $payments = $this->sale_lib->get_payments();
                $payment_type=$this->input->post('payment_type').':'.$payment_amount=$this->input->post('amount_tendered');
                $current_payments_with_giftcard = isset($payments[$payment_type]) ? $payments[$payment_type]['payment_amount'] : 0;
                $cur_giftcard_value = $this->Giftcard->get_giftcard_value( $this->input->post('amount_tendered') ) - $current_payments_with_giftcard;
                if ( $cur_giftcard_value <= 0 )
                {
                    $data['error']='Giftcard balance is '.to_currency( $this->Giftcard->get_giftcard_value( $this->input->post('amount_tendered') ) ).' !';
                    $this->_reload($data);
                    return;
                }
                elseif ( ( $this->Giftcard->get_giftcard_value( $this->input->post('amount_tendered') ) - $this->sale_lib->get_total() ) > 0 )
                {
                    $data['warning']='Giftcard balance is '.to_currency( $this->Giftcard->get_giftcard_value( $this->input->post('amount_tendered') ) - $this->sale_lib->get_total() ).' !';
                }
                $payment_amount=min( $this->sale_lib->get_total(), $this->Giftcard->get_giftcard_value( $this->input->post('amount_tendered') ) );
            }
            else
            {
                $payment_amount=$this->input->post('amount_tendered');
            }

            if( !$this->sale_lib->add_payment( $payment_type, $payment_amount ) )
            {
                $data['error']='Unable to Add Payment! Please try again!';
            }

            $this->_reload($data);
        }

        //Alain Multiple Payments
        function delete_payment( $payment_id )
        {
            $this->sale_lib->delete_payment( $payment_id );
            $this->_reload();
        }

        function add()
        {
            $data=array();
            $mode = $this->sale_lib->get_mode();
            $item_id_or_number_or_item_kit_or_receipt = $this->input->post("item");
            $quantity = $mode=="sale" ? 1:-1;
            if($this->sale_lib->is_valid_receipt($item_id_or_number_or_item_kit_or_receipt) && $mode=='return')
            {
                $this->sale_lib->return_entire_sale($item_id_or_number_or_item_kit_or_receipt);
            }
            elseif($this->sale_lib->is_valid_item_kit($item_id_or_number_or_item_kit_or_receipt))
            {

                $this->sale_lib->add_item_kit($item_id_or_number_or_item_kit_or_receipt);
            }
            elseif(!$this->sale_lib->add_item($item_id_or_number_or_item_kit_or_receipt,$quantity))
            {

                $data['error']=$this->lang->line('sales_unable_to_add_item');
            }

            if($this->sale_lib->out_of_stock($item_id_or_number_or_item_kit_or_receipt))
            {

                $data['warning'] = $this->lang->line('sales_quantity_less_than_zero');
            }
            $this->_reload($data);
        }

        function edit_item($line)
        {
            $data= array();

            $this->form_validation->set_rules('price', 'lang:items_price', 'required|numeric');
            $this->form_validation->set_rules('quantity', 'lang:items_quantity', 'required|numeric');

            $description = $this->input->post("description");
            $serialnumber = $this->input->post("serialnumber");
            $price = $this->input->post("price");
            $quantity = $this->input->post("quantity");
            $discount = $this->input->post("discount");
            $materiales = $this->input->post("materiales");


            if ($this->form_validation->run() != FALSE)
            {
                $this->sale_lib->edit_item($line,$description,$serialnumber,$quantity,$discount,$price,$materiales);
            }
            else
            {
                $data['error']=$this->lang->line('sales_error_editing_item');
            }

            if($this->sale_lib->out_of_stock($this->sale_lib->get_item_id($line)))
            {
                $data['warning'] = $this->lang->line('sales_quantity_less_than_zero');
            }


            $this->_reload($data);
        }

        function delete_item($item_number)
        {
            $this->sale_lib->delete_item($item_number);
            $this->_reload();
        }

        function remove_customer()
        {
            $this->sale_lib->remove_customer();
            $this->_reload();
        }
        function remove_employee()
        {
            $this->sale_lib->remove_employee();
            $this->_reload();
        }
        function remove_sucursal()
        {
            $this->sale_lib->remove_sucursal();
            $this->_reload();
        }

        function complete()
        {
            $practica_id=$this->Employee->get_logged_in_employee_info()->practica_id;
            $resultado= $this->db->query("SELECT * FROM practica WHERE id='$practica_id'");
            $row=$resultado->row_array();
            
            
            $data['company']=$row["nombre"];
            $data['direccion']=$row["direccion"];
            $data['telefono']=$row["telefono"];
            $data['rfc']=$row["rfc"];

            $suspended_sale_id = $this->sale_lib->get_suspended_sale_id();

            $data['cart']=$this->sale_lib->get_cart();
            $data['subtotal']=$this->sale_lib->get_subtotal();
            $data['taxes']=$this->sale_lib->get_taxes();
            $data['total']=$this->sale_lib->get_total();
            $data['receipt_title']=$this->lang->line('sales_receipt');
            $data['transaction_time']= date('m/d/Y h:i:s a');
            $customer_id=$this->sale_lib->get_customer();
            $dr_id=$this->sale_lib->get_employee();
            $sucursal_id=$this->sale_lib->get_sucursal();
            $employee_id=$this->Employee->get_logged_in_employee_info()->person_id;
            $practica_id=$this->Employee->get_logged_in_employee_info()->practica_id;
            $comment = $this->input->post('comment');
//            echo "$comment<br>";
//            $comment = $this->sale_lib->get_comment();
            $emp_info=$this->Employee->get_info($employee_id);
            $dr_info=$this->Employee->get_info($dr_id);
            $sucursal_info=$this->Employee->get_info_sucursal($sucursal_id);
            $data['payments']=$this->sale_lib->get_payments();
            $data['comisiones']=array();
            $data['amount_change']=to_currency($this->sale_lib->get_amount_due() * -1);
            $data['employee']=$emp_info->first_name.' '.$emp_info->last_name;
            // sniperroms
            // corregir todos los malos querys. hahahahaha
            // nivel maximo
            // modelo nuevo
            $listado_servicio= array();

            foreach ($data['cart'] as $servicio_id=>$servicio){
                //                    echo "<p><b>Especialidad".var_dump($this->Item->get_info($servicio["item_id"])->especialidad)."</b></p>";
                //                    echo "<p><b>Item:".var_dump($servicio)."</b></p>";

                $itemespecialidad = $this->Item->get_info($servicio["item_id"])->especialidad;
                $pagamateriales = $rowcomision["materiales"];
                $area_servicio=0;
                $comision=0;
                $materiales=0;
                $tipo=0;    
                $porcentaje=0;    
                $restamaterial=0;
                $comision_materiales=0;
                $precio=0;
                $comision_servicio=0; 

                mysql_query("INSERT INTO logging(log_text, error_type) VALUES('HERE in vercaja/sales.php', 'error')");

                /// verificamos que si tiene comision por servicio
                // area_servicio=2
                // eliminado =0 por null sp
                //

                $sql = mysql_query("SELECT  comision,materiales,tipo,porcentaje FROM ospos_doctores 
                    WHERE eliminado=0 and area_servicio=2 AND practica_id='$practica_id' AND id_doctor='$dr_id' AND FIND_IN_SET('".$servicio['item_id']."',array_area_serv)");
                $registro=mysql_num_rows($sql);
                if($registro>0){
                    // codigo bajo
                    $row = mysql_fetch_assoc($sql);
                    $comision=$row["comision"] ;
                    $materiales=$row["materiales"];
                    $tipo=$row["tipo"];    
                    $porcentaje=$row["porcentaje"]; 
                    $area_servicio=2;   

                } else {
                    /// verificamos que si tiene comision por servicio
                    // area_servicio=1
                    // eliminado =0 por null sp
                    // 
                    $sql = mysql_query("SELECT  comision,materiales,tipo,porcentaje FROM ospos_doctores 
                        WHERE eliminado=0 and area_servicio=1 AND practica_id='$practica_id' AND id_doctor='$dr_id' 
                        AND FIND_IN_SET('".$itemespecialidad."',array_area_serv)");
                    $registro=mysql_num_rows($sql);
                    if($registro>0){
                        // codigo bajo
                        $row = mysql_fetch_assoc($sql);
                        $comision=$row["comision"] ;
                        $materiales=$row["materiales"];
                        $tipo=$row["tipo"];    
                        $porcentaje=$row["porcentaje"];
                        $area_servicio=1;    
                    } 
                }
//  echo "
//                $area_servicio=0<br>
//                $comision=0<br>
//                $materiales=0<br>
//                $tipo=0<br>    
//                $porcentaje=0<br>    
//                $restamaterial=0<br>
//                $comision_materiales=0<br>
//                $precio=0<br>
//                $comision_servicio=0<br> ";

                if($comision!=0){

                    $sql = mysql_query("SELECT * FROM ospos_items WHERE item_id='".$servicio['item_id']."'");
                    $row = mysql_fetch_assoc($sql);
                    $materiales_usados=0;
//                    echo "SELECT * FROM materiales WHERE FIND_IN_SET(id,".$row['materiales'].") <br>";
                    $sql2 = mysql_query("SELECT * FROM materiales WHERE FIND_IN_SET(id,'".$row['materiales']."')");
                    while($row2 = mysql_fetch_assoc($sql2)){
                        $materiales_usados=$materiales_usados+$row2["precio"]*$row2["unidad_compra"]/$row2["unidad_trabajo"];
                    }
                    //                            if ($rowcomision["area_servicio"]==1){
                    //                            if (in_array($itemespecialidad,explode(",",$rowcomision["array_area_serv"]))<>1){
                    //                            continue;
                    //                            }
                    //                            $check = $itemespecialidad;
                    //                            }else if($rowcomision["area_servicio"]==2){
                    //                            if (in_array($servicio["item_id"],explode(",",$rowcomision["array_area_serv"]))<>1){
                    //                            continue;
                    //                            }
                    //                            $check = $servicio["item_id"];
                    //                            }
                    //echo in_array($check,explode(",",$rowcomision["array_area_serv"]))?"aaa":"bbb";
                    //                        if (in_array($check,explode(",",$rowcomision["array_area_serv"]))){
                    //                             COMISION SOBRE PRECIO DESCONTADO
                    //                             $comision_n = ($servicio["price"]*(1-$servicio["discount"]/100)-$restamaterial)*$rowcomision["comision"]/100*$servicio["quantity"];
                    //                            COMISION SOBRE PRECIO TOTAL
                    //                            $tempvar = ($servicio["price"]<0)?0:$restamaterial;
                    //                            $comision_n = ($servicio["price"]-$tempvar)*$rowcomision["comision"]/100*$servicio["quantity"];
                    //                            }
                    //      
                    if($materiales){
                        $comision_materiales= $materiales_usados*($tipo==2?1:($porcentaje/100))*$servicio["quantity"];
                    }
                    // verificamos hackeo en el precio
                    if($servicio["price"]!=$row['costo']){
                        $precio= $row['costo']; 
                    } else{                      
                        $precio= $servicio["price"];
                    }
                    // verificamos descuento
//                    $descuento=$servicio["discount"]>0?(1-($servicio["discount"]/100)):1;
                    $descuento=$row["descuento_efectivo"]>0?(1-($servicio["descuento_efectivo"]/100)):1;

                    $comision_servicio=(($precio*$descuento)-$materiales_usados)*($comision/100)*$servicio["quantity"];

                    unset($comision);
                    //                            if ($pagamateriales<>1){
                    //                            $restamaterial=0;
                    //                            }
                    //                            $restamaterial_fin = $restamaterial>$restamaterial_fin?$restamaterial:$restamaterial_fin;
                    //                            $comision_n_fin = $comision_n>$comision_n_fin?$comision_n:$comision_n_fin;



                    $comision = array($servicio_id=>
                        array(
                            'tipo_comision'=>$area_servicio,//$rowcomision["area_servicio"],
                            'comision'=>$comision_servicio,
                            'restamaterial'=>$comision_materiales
                        ));
//                    echo $comision[$servicio_id]["comision"]."-".$comision[$servicio_id]["restamaterial"]."<br>".$comision[$servicio_id]["tipo_comision"];

                    if ($comision_n){
                        $data['comisiones']+=$comision;
                    }
                } // comision

//                echo "<p><b>dum Item:".var_dump($servicio)."</b></p>";
                
                $listado_servicio[]=array(
                    "item_id"=>$servicio["item_id"],
                    "line"=>$servicio["line"],
                    "name"=>$servicio["name"],
                    "item_number"=>$servicio["item_number"],
                    "description"=>$servicio["name"],
                    "serialnumber"=>$servicio["serialnumber"],
                    "allow_alt_description"=>$servicio["allow_alt_description"],
                    "is_serialized"=>$servicio["is_serialized"],
                    "quantity"=>$servicio["quantity"],
                    "discount"=>$servicio["discount"],
                    "iva"=>$servicio["iva"],
                    "materiales"=>$servicio["materiales"],
                    "price"=>$servicio["price"],
                    'tipo_comision'=>$area_servicio,//$rowcomision["area_servicio"],
                    'comision_servicio'=>$comision_servicio,
                    'comision_materiales'=>$comision_materiales

                );



            }   // fin de los servicios pagados





            if($customer_id!=-1)
            {
                $cust_info=$this->Customer->get_info($customer_id);
                $data['customer']=$cust_info->first_name.' '.$cust_info->last_name;
            }
            if($dr_id!=-1)
            {
                $dr_info=$this->Employee->get_info($dr_id);
                $data['doctor']=$dr_info->first_name.' '.$dr_info->last_name;
            }
            if($sucursal_id!=-1)
            {
                $sucursal_info=$this->Employee->get_info_sucursal($sucursal_id);
                $data['sucursal']=$sucursal_info->nombre;
                $data['sucursal_tel']=$sucursal_info->telefono;
                $data['sucursal_dir']=$sucursal_info->direccion;
            }

            //SAVE sale to database

            if($dr_id==-1){$dr_id=null;}
            if($sucursal_id==-1){$sucursal_id=null;}
            $data['sale_id']='POS '.$this->Sale->save($data['cart'], $customer_id,$employee_id,$dr_id,$sucursal_id,$practica_id,$comment,$data['payments'],$data['comisiones'],$listado_servicio);
            if ($data['sale_id'] == 'POS -1')
            {
                $data['error_message'] = $this->lang->line('sales_transaction_failed');
            }
            else
            {
                if ($this->sale_lib->get_email_receipt() && !empty($cust_info->email))
                {
                    $this->load->library('email');
                    $config['mailtype'] = 'html';                
                    $this->email->initialize($config);
                    $this->email->from($this->config->item('email'), $this->config->item('company'));
                    $this->email->to($cust_info->email); 

                    $this->email->subject($this->lang->line('sales_receipt'));
                    $this->email->message($this->load->view("sales/receipt_email",$data, true));    
                    $this->email->send();
                }
            }




            if ($suspended_sale_id<>""){
                $this->Sale_suspended->delete($suspended_sale_id);
            }
            $this->load->view("sales/receipt",$data);
            $this->sale_lib->clear_all();
        }



        function receipt($sale_id)
        {
            $sale_info = $this->Sale->get_info($sale_id)->row_array();
            $this->sale_lib->copy_entire_sale($sale_id);

            $practica_id=$this->Employee->get_logged_in_employee_info()->practica_id;
            $resultado= $this->db->query("SELECT * FROM practica WHERE id='$practica_id'");
            $row=$resultado->row_array();



            $data['company']=$row["nombre"];
            $data['direccion']=$row["direccion"];
            $data['telefono']=$row["telefono"];

            $data['cart']=$this->sale_lib->get_cart();
            $data['payments']=$this->sale_lib->get_payments();
            $data['subtotal']=$this->sale_lib->get_subtotal();
            $data['taxes']=$this->sale_lib->get_taxes();
            $data['total']=$this->sale_lib->get_total();
            $data['receipt_title']=$this->lang->line('sales_receipt');
            $data['transaction_time']= date('m/d/Y h:i:s a', strtotime($sale_info['sale_time']));
            $customer_id=$this->sale_lib->get_customer();
            $emp_info=$this->Employee->get_info($sale_info['employee_id']);
            $data['payment_type']=$sale_info['payment_type'];
            $data['amount_change']=to_currency($this->sale_lib->get_amount_due() * -1);
            $data['employee']=$emp_info->first_name.' '.$emp_info->last_name;

            if($customer_id!=-1)
            {
                $cust_info=$this->Customer->get_info($customer_id);
                $data['customer']=$cust_info->first_name.' '.$cust_info->last_name;
            }
            if($dr_id!=-1)
            {
                $dr_info=$this->Employee->get_info($sale_info["dr_id"]);
                $data['doctor']=$dr_info->first_name.' '.$dr_info->last_name;
            }
            if($sucursal_id!=-1)
            {
                $sucursal_info=$this->Employee->get_info_sucursal($sale_info["sucursal_id"]);
                $data['sucursal']=$sucursal_info->nombre;
                $data['sucursal_tel']=$sucursal_info->telefono;
                $data['sucursal_dir']=$sucursal_info->direccion;
            }
            $data['sale_id']='POS '.$sale_id;
            $this->load->view("sales/receipt",$data);
            $this->sale_lib->clear_all();

        }

        function edit($sale_id)
        {
            $data = array();

            //$data['customers'] = array('' => 'No Customer');
            foreach ($this->Customer->get_all()->result() as $customer)
            {
                $data['customers'][$customer->person_id] = $customer->first_name . ' '. $customer->last_name;
            }

            $data['employees'] = array();
            foreach ($this->Employee->get_all()->result() as $employee)
            {
                $data['employees'][$employee->person_id] = $employee->first_name . ' '. $employee->last_name;
            }

            $data['sucursales'] = array();
            foreach ($this->Employee->get_all_sucursales()->result() as $sucursal)
            {
                $data['sucursales'][$sucursal->id] = $sucursal->nombre;
            }

            $data['sale_info'] = $this->Sale->get_info($sale_id)->row_array();

            $data['is_admin'] = false;
            $data['is_admin'] = ($this->session->userdata('cargo')==1)?true:false;


            $this->load->view('sales/edit', $data);
        }

        function delete($sale_id)
        {
            $data = array();

            if ($this->Sale->delete($sale_id))
            {
                $data['success'] = true;
            }
            else
            {
                $data['success'] = false;
            }

            $this->load->view('sales/delete', $data);

        }

        function save($sale_id)
        {
            $sale_data = array(
                'sale_time' => date('Y-m-d', strtotime($this->input->post('date'))),
                'customer_id' => $this->input->post('customer_id') ? $this->input->post('customer_id') : null,
                'employee_id' => $this->input->post('employee_id'),
                'dr_id'=>$this->input->post('dr_id'),
                'sucursal_id'=>$this->input->post('sucursal_id'),
                'comment' => $this->input->post('comment')
            );

            if ($this->Sale->update($sale_data, $sale_id))
            {
                echo json_encode(array('success'=>true,'message'=>$this->lang->line('sales_successfully_updated')));
            }
            else
            {
                echo json_encode(array('success'=>false,'message'=>$this->lang->line('sales_unsuccessfully_updated')));
            }
        }

        function _payments_cover_total()
        {
            $total_payments = 0;

            foreach($this->sale_lib->get_payments() as $payment)
            {
                $total_payments += $payment['payment_amount'];
            }

            /* Changed the conditional to account for floating point rounding */
            if ( ( $this->sale_lib->get_mode() == 'sale' ) && ( ( to_currency_no_money( $this->sale_lib->get_total() ) - $total_payments ) > 1e-6 ) )
            {
                return false;
            }

            return true;
        }

        function _reload($data=array())
        {
            $person_info = $this->Employee->get_logged_in_employee_info();

            /// sniperroms
            // se agrega codigo para indentificar que sea pago unico con efectivo y sea igual al total.

            $data['payments']=$this->sale_lib->get_payments();
            $data['amount_due']=$this->sale_lib->get_amount_due();
            //        echo "valor ".count($data['payments'])."<br>";
            if(count($data['payments']) ==1)
            {
                foreach($data['payments'] as $payment_id=>$payment)
                {
                    if($payment['payment_type']=='Efectivo' && $data['amount_due']==0 ){
                        $this->sale_lib->aplicardescuento();   
                        $this->sale_lib->actualizar_efectivo($this->sale_lib->get_total());                    
                    }
                }
            }


            // var_dump($this->session->userdata( 'payments' ));

            $data['cart']=$this->sale_lib->get_cart();
            $data['modes']=array('sale'=>$this->lang->line('sales_sale'),'return'=>$this->lang->line('sales_return'));
            $data['mode']=$this->sale_lib->get_mode();
            $data['subtotal']=$this->sale_lib->get_subtotal();
            $data['taxes']=$this->sale_lib->get_taxes();
            $data['total']=$this->sale_lib->get_total();
            $data['items_module_allowed'] = $this->Employee->has_permission('items', $person_info->person_id);
            $data['comment'] = $this->sale_lib->get_comment();
            $data['email_receipt'] = $this->sale_lib->get_email_receipt();
            $data['payments_total']=$this->sale_lib->get_payments_total();
            $data['payments']=$this->sale_lib->get_payments();
            
            $resultado= $this->db->query("SELECT nombre_opcion FROM lista_opciones WHERE grupo='forma_pago' and activo='1' order by id");
            foreach ($resultado->result() as $row)
            {
             $data['payment_options'][$row->nombre_opcion]=$row->nombre_opcion;
            }
//            $data['payment_options']=array( 
//            "Alfonso Sandoval",
//                $this->lang->line('sales_cash') => $this->lang->line('sales_cash'),
//                $this->lang->line('sales_check') => $this->lang->line('sales_check'),
                //$this->lang->line('sales_giftcard') => $this->lang->line('sales_giftcard'),
//                $this->lang->line('sales_debit') => $this->lang->line('sales_debit'),
//                $this->lang->line('sales_credit') => $this->lang->line('sales_credit'),
//                $this->lang->line('sales_3months') => $this->lang->line('sales_3months'),
//                $this->lang->line('sales_6months') => $this->lang->line('sales_6months'),
//                $this->lang->line('sales_12months') => $this->lang->line('sales_12months')
//            );



            $customer_id=$this->sale_lib->get_customer();
            $employee_id=$this->sale_lib->get_employee();
            $dr_id=$this->sale_lib->get_employee();
            $sucursal_id=$this->sale_lib->get_sucursal();
            if($customer_id!=-1)
            {
                $info=$this->Customer->get_info($customer_id);
                $data['customer']=$info->first_name.' '.$info->last_name;
                $data['customer_email']=$info->email;
            }
            if($employee_id!=-1)
            {
                $info=$this->Employee->get_info($employee_id);
                $data['employee']=$info->first_name.' '.$info->last_name;
                $data['employee_email']=$info->email;
            }
            if($dr_id!=-1)
            {
                $info=$this->Employee->get_info($employee_id);
                $data['doctor']=$info->first_name.' '.$info->last_name;
                $data['doctor_email']=$info->email;
            }
            if($sucursal_id!=-1)
            {
                $info=$this->Employee->get_info_sucursal($sucursal_id);
                $data['sucursal']=$info->nombre;
            }
            $data['payments_cover_total'] = $this->_payments_cover_total();
            $this->load->view("sales/register",$data);
        }

        function cancel_sale()
        {
            $this->sale_lib->clear_all();
            $this->_reload();

        }

        function suspend()
        {
            $practica_id=$this->Employee->get_logged_in_employee_info()->practica_id;
            $resultado= $this->db->query("SELECT * FROM practica WHERE id='$practica_id'");
            $row=$resultado->row_array();


            $data['company']=$row["nombre"];
            $data['direccion']=$row["direccion"];
            $data['telefono']=$row["telefono"];
            $data['rfc']=$row["rfc"];

            $data['cart']=$this->sale_lib->get_cart();
            $suspended_sale_id = $this->sale_lib->get_suspended_sale_id();
            $data['subtotal']=$this->sale_lib->get_subtotal();
            $data['taxes']=$this->sale_lib->get_taxes();
            $data['total']=$this->sale_lib->get_total();
            $data['receipt_title']=$this->lang->line('sales_receipt');
            $data['transaction_time']= date('m/d/Y h:i:s a');
            $customer_id=$this->sale_lib->get_customer();
            $dr_id=$this->sale_lib->get_employee();
            $sucursal_id=$this->sale_lib->get_sucursal();
            $employee_id=$this->Employee->get_logged_in_employee_info()->person_id;
            $practica_id=$this->Employee->get_logged_in_employee_info()->practica_id;
            $comment = $this->input->post('comment');
            $emp_info=$this->Employee->get_info($employee_id);
            $payment_type = $this->input->post('payment_type');
            $data['payment_type']=$this->input->post('payment_type');
            //Alain Multiple payments
            $data['payments']=$this->sale_lib->get_payments();
            $data['amount_change']=to_currency($this->sale_lib->get_amount_due() * -1);
            $data['employee']=$emp_info->first_name.' '.$emp_info->last_name;

            if($customer_id!=-1)
            {
                $cust_info=$this->Customer->get_info($customer_id);
                $data['customer']=$cust_info->first_name.' '.$cust_info->last_name;
            }
            if($dr_id!=-1)
            {
                $dr_info=$this->Employee->get_info($dr_id);
                $data['doctor']=$dr_info->first_name.' '.$dr_info->last_name;
            }
            if($sucursal_id!=-1)
            {
                $sucursal_info=$this->Employee->get_info_sucursal($sucursal_id);
                $data['sucursal']=$sucursal_info->nombre;
                $data['sucursal_tel']=$sucursal_info->telefono;
                $data['sucursal_dir']=$sucursal_info->direccion;

            }

            $total_payments = 0;

            foreach($data['payments'] as $payment)
            {
                $total_payments += $payment['payment_amount'];
            }

            //SAVE sale to database
            if($dr_id==-1){$dr_id=null;}
            if($suspended_sale_id==""){$suspended_sale_id=-1;}
            $data['sale_id']='POS '.$this->Sale_suspended->save($data['cart'], $customer_id,$employee_id,$dr_id,$sucursal_id,$practica_id,$comment,$data['payments'],$suspended_sale_id);
            if ($data['sale_id'] == 'POS -1')
            {
                $data['error_message'] = $this->lang->line('sales_transaction_failed');
            }
            $this->sale_lib->clear_all();
            //$this->_reload(array('success' => $this->lang->line('sales_successfully_suspended_sale')));
                    /// truzzzzzz

            $data['is_suspended']="true";
            $this->load->view("sales/receipt",$data);
        }

        function suspended()
        {
            $data = array();
            $data['suspended_sales'] = $this->Sale_suspended->get_all()->result_array();
            $this->load->view('sales/suspended', $data);
        }

        function unsuspend()
        {
            $this->load->model('Employee');
            $data['user_info']=$this->Employee->get_logged_in_employee_info();
            $practica_id = $data['user_info']->practica_id;

            $sale_id = $this->input->post('suspended_sale_id');
            if ($this->Sale_suspended->get_info($sale_id)->next_row()->practica_id==$practica_id){
                $this->sale_lib->clear_all();
                $this->sale_lib->copy_entire_suspended_sale($sale_id);
                //$this->Sale_suspended->delete($sale_id);
            }
            $this->_reload();
        }
    }
?>