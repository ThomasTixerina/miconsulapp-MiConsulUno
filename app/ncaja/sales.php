<?php

include("../db.php");
include("../codigos.php");
header('Content-Type: text/html; charset=iso-8859-1');


$sql = mysql_query("SELECT practica_id,cargo,id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];
$cargo = $row["cargo"];
$id = $row["id"];
$id_empleado_online = $row["id"];
$limit=20;
if (empty($practica_id)) die();

$a=isset($_GET['a'])?$_GET['a']:'';
//Alain Multiple Payments
function get_amount_due()
{
    $amount_due=0;
    $payment_total = get_payments_total() + get_payments_anticipos_total();
    $sales_total=get_total();
    $amount_due=to_currency_no_money($sales_total - $payment_total);
    return $amount_due;
}

function get_cart()
{
    if(!$_SESSION['cart'])
        set_cart(array());
    return $_SESSION['cart'];
}
function set_cart($cart_data)
{
    $_SESSION['cart']=$cart_data;
}
function get_payments()
{
    if( !$_SESSION['payments'] )
        set_payments( array( ) );
    return $_SESSION['payments'];
}

function set_payments($valor){
   $_SESSION['payments']=$valor;}

function get_payments_anticipos()
{
    if( !$_SESSION['payments_anticipos'] )
        set_payments_anticipos( array( ) );
    return $_SESSION['payments_anticipos'];
}
function set_payments_anticipos($valor){
   $_SESSION['payments_anticipos']=$valor;}

function remove_payments_anticipos(){
   unset($_SESSION['payments_anticipos']);
}


function add_payment_anticipos($payment_id,$fecha,$payment_amount)
{
    $payments=get_payments_anticipos();
    $payment = array((count($payments)+1)=>
        array(
            'fecha'=>$fecha,
            'payment_type'=>$payment_id,
            'payment_amount'=>$payment_amount
        )
    );

        $payments+=$payment;
    set_payments_anticipos($payments);
    return true;

}

function get_payments_anticipos_total()
{
    $subtotal = 0;
    foreach(get_payments_anticipos() as $payments)
    {
        $subtotal+=$payments['payment_amount'];
    }
    return to_currency_no_money($subtotal);
}





function set_comment($valor){
   $_SESSION['comment']=$valor;}
//Alain Multiple Payments
function get_payments_total()
{
    $subtotal = 0;
    foreach(get_payments() as $payments)
    {
        $subtotal+=$payments['payment_amount'];
    }
    return to_currency_no_money($subtotal);
}

function get_total(){

    $total = 0;
    foreach(get_cart() as $item)
    {
        $total+=($item['price']*$item['quantity']-$item['price']*$item['quantity']*$item['discount']/100);
    }

    foreach(get_taxes() as $tax)
    {
        $total+=$tax;
    }
    return $total;

}
function aplicardescuento()
{
    $items = get_cart();
    foreach ($items as $k => $v) {
        $descuento = ($items[$k]['discount']>$items[$k]['descuento_efectivo']?$items[$k]['discount']:$items[$k]['descuento_efectivo']);
        $items[$k]['discount'] = (is_numeric($descuento)?$descuento:0);
    }

    set_cart($items);

    return false;
}
function actualizar_efectivo($payment_amount)
{
    $payment_id="Efectivo";
    $payments=get_payments();
    $payment = array($payment_id=>
        array(
            'payment_type'=>$payment_id,
            'payment_amount'=>$payment_amount
        )
    );
    //payment_method already exists, add to payment_amount
    if(isset($payments[$payment_id]))
    {
        $payments[$payment_id]['payment_amount']=$payment_amount;
    }

    set_payments($payments);
    return true;
}
function get_mode(){
    if(!$_SESSION['sale_mode'])
        set_mode('sale');
    return $_SESSION['sale_mode'];
}
function set_mode($valor){
    $_SESSION['sale_mode']=$valor;}
function get_subtotal(){
    $subtotal = 0;
    foreach(get_cart() as $item)
    {
        $subtotal+=($item['price']*$item['quantity']-$item['price']*$item['quantity']*$item['discount']/100);
    }
    return to_currency_no_money($subtotal);
}
function get_info($item_id)
{
    $query = mysql_query("select iva from ospos_items where item_id='$item_id' and iva=1");

    if ( mysql_num_rows($query) > 0)
    {
//          echo "si tiene iva<br>";
        $sucursal_id=$_SESSION['sucursal_id'];
        $query = mysql_query("select iva as percent from ospos_sucursales where id='$sucursal_id'");
        return mysql_fetch_array($query);
    }
    return array();

}
function get_customer()
{
    if(!$_SESSION['customer'])
			set_customer(-1);

		return $_SESSION['customer'];
	}
function get_employee()
{
    if(!$_SESSION['employee'])
			set_employee(-1);

		return $_SESSION['employee'];
	}
function get_sucursal()
{
    if(!$_SESSION['sucursal'])
			set_sucursal(-1);

		return $_SESSION['sucursal'];
}
function get_referido()
{
    if(!$_SESSION['referido'])
			set_referido(-1);

		return $_SESSION['referido'];
}
function get_referido_nombre()
{
	$id= $_SESSION['referido'];

    if($id==-1 || $id=='') return '';

    $query = mysql_query("select tipo,nombre,doctor from referidos where id='$id'");

    if ( mysql_num_rows($query) > 0)
    {
        $resultado=mysql_fetch_array($query);
        if($resultado[0]==1){ // externo
            $query = mysql_query("select CONCAT(`users`.`nombre`,'', `users`.`apellidop`, ' ' , `users`.`apellidom`) from users where id='{$resultado[2]}'");
            $resultado=mysql_fetch_array($query);
            return $resultado[0];

        } else{ // externo

        return $resultado[1];
        }
    }
    return '';




}

function set_customer($customer_id)
{
    $_SESSION['customer']=$customer_id;
}
function set_employee($employee_id)
{
    $_SESSION['employee']=$employee_id;
}
function set_sucursal($sucursal_id)
{
    $_SESSION['sucursal']=$sucursal_id;
}
function set_referido($referido_id)
{
    $_SESSION['referido']=$referido_id;
}

function get_taxes()
{
    $taxes = array();
    foreach(get_cart() as $line=>$item)
    {
        $tax = get_item_taxes_info($item['item_id']);
        if($tax['percent']>0)
        {
            $name = $tax['percent'].'%';
            $tax_amount=($item['price']*$item['quantity']-$item['price']*$item['quantity']*$item['discount']/100)*(($tax['percent'])/100);

            if (!isset($taxes[$name]))
            {
                $taxes[$name] = 0;
            }
            $taxes[$name] += $tax_amount;
        }
    }

    return $taxes;
}
function customer_exit($customer_id){
    global $practica_id;
    $resultado= mysql_query("SELECT * FROM `ospos_expedientes`
        WHERE ospos_expedientes.id=$customer_id and `practica_id` ='$practica_id'");
    if(mysql_num_rows($resultado)==1)
    {
      //  return  mysql_fetch_assoc($resultado);
        return  true;
    }
    return false;
}
function get_customer_info($customer_id){
    global $practica_id;
    $resultado= mysql_query("SELECT * FROM `ospos_expedientes`
        WHERE ospos_expedientes.id=$customer_id and `practica_id` ='$practica_id'");
    if(mysql_num_rows($resultado)==1)
    {
      //  return  mysql_fetch_assoc($resultado);
        return  mysql_fetch_object($resultado);
    }
    return array();
}
function get_item_taxes_info($item){
    $sucursal_id=get_sucursal();
   //    echo ("select iva from ospos_items where item_id='$item' and iva=1");
    $query =mysql_query("select iva from ospos_items where item_id='$item' and iva=1");
    $tax_info=array();
    if (mysql_num_rows($query) > 0)
    {
     //   echo "select iva as percent from ospos_sucursales where id='$sucursal_id'<br>";
        $query = mysql_query("select iva as percent from ospos_sucursales where id='$sucursal_id'");
        $tax_info=mysql_fetch_assoc($query);
    }
    return $tax_info;
}
function get_employee_info($employee_id)
{
    global $practica_id;
    $resultado= mysql_query("SELECT * FROM `users`
        WHERE id=$employee_id and `practica_id` ='$practica_id'");
    if(mysql_num_rows($resultado)==1)
    {
        return  mysql_fetch_object($resultado);
    }
    return array();
}


function get_info_sucursal($sucursal_id)
{
    global $practica_id;
    $resultado= mysql_query("SELECT * FROM `ospos_sucursales`
        WHERE id=$sucursal_id and `practica_id` ='$practica_id'");
    if(mysql_num_rows($resultado)==1)
    {
        return mysql_fetch_object($resultado);
    }
    return array();
}
function get_info_item($item_id)
{
    global $practica_id;
    $resultado= mysql_query("SELECT * FROM `ospos_items`
        WHERE item_id=$item_id and `practica_id` ='$practica_id'");
    if(mysql_num_rows($resultado)==1)
    {
        return mysql_fetch_object($resultado);
    }
    return array();
}

function _payments_cover_total()
{
    $total_payments = 0;

    foreach(get_payments() as $payment)
    {
        $total_payments += $payment['payment_amount'];
    }
    /* Changed the conditional to account for floating point rounding */
    if ( (get_mode() == 'sale' ) && ( ( to_currency_no_money(get_total() ) - to_currency_no_money($total_payments + get_payments_anticipos_total()) ) > 1e-6 ) )
    {
        return false;
    }

    return true;
}
function texto_secundario($cliente,$servicio){

    $resultado=mysql_query("
  select sum(ospos_sales_items.`quantity_purchased`) as counta, ospos_items.meses
 from ospos_sales
  inner join ospos_sales_items on ospos_sales.sale_id = ospos_sales_items.sale_id
  inner join ospos_items on ospos_sales_items.item_id = ospos_items.item_id
 where ospos_sales.customer_id=$cliente and ospos_sales_items.item_id=$servicio
 group by ospos_sales_items.item_id");


    $data = mysql_fetch_array($resultado);
    $cantidad=$data['counta'];
    $meses=$data['meses'];
    if($cantidad==0){
        return "Primer pago";
    } else{
        $tmp=$cantidad/$meses;
        return (int) ( $cantidad - ( ( (int) ($tmp) ) * $meses ) );
    }
}


    function add_item($item_id,$quantity=1,$discount=0,$price=null,$description=null,$serialnumber=null,$materiales=null)
{
    global $practica_id;
    //make sure item exists
    $resultado=mysql_query("select * from ospos_items where item_id='$item_id'  and `practica_id` ='$practica_id'");

    if(mysql_num_rows($resultado)==0)
    {
            return false;
    }


    //Alain Serialization and Description

    //Get all items in the cart so falsear...
    $items = get_cart();
    $iva=null;
    $descuento_efectivo=0;
    $maxkey=0;                       //Highest key so far
    $itemalreadyinsale=FALSE;        //We did not find the item yet.
    $insertkey=0;                    //Key to use for new entry.
    $updatekey=0;                    //Key to use to update(quantity)

    foreach ($items as $item)
    {

        if($maxkey <= $item['line'])
        {
            $maxkey = $item['line'];
        }
        if($item['item_id']==$item_id)
        {
            $itemalreadyinsale=TRUE;
            $updatekey=$item['line'];
        }
    }

    $insertkey=$maxkey+1;

    //array/cart records are identified by $insertkey and item_id is just another field.

    // verificamos si tiene
    $meses=get_info_item($item_id)->meses;
    $costo=get_info_item($item_id)->costo;
    $aplica_iva=get_info_item($item_id)->iva;
    $iva=get_item_taxes_info($item_id);

        $base=1;
    if($meses>1){
        $base= texto_secundario(get_customer(),$item_id);
    }

    $item = array(($insertkey)=>
        array(
            'item_id'=>$item_id,
            'line'=>$insertkey,
            'name'=>get_info_item($item_id)->name.($meses>1?"(".$base."/".$meses.")":''),
            'item_number'=>get_info_item($item_id)->item_number,
            'aplica_iva'=>$aplica_iva!=null ? $aplica_iva: 0,
            'iva'=>$iva!=null ? $iva[0]['percent']: 0,
            'meses'=>$meses!=null ? $meses: get_info_item($item_id)->meses,
            'costo'=>$costo!=null ? $costo: get_info_item($item_id)->costo,
            'descuento_efectivo'=>$descuento_efectivo!=null ? $descuento_efectivo: get_info_item($item_id)->descuento_efectivo,
            'description'=>$description!=null ? $description: get_info_item($item_id)->description,
            'serialnumber'=>$serialnumber!=null ? $serialnumber: '',
            'allow_alt_description'=>get_info_item($item_id)->allow_alt_description,
            'is_serialized'=>get_info_item($item_id)->is_serialized,
            'quantity'=>$quantity,
            'discount'=>$discount,
            'materiales'=>get_info_item($item_id)->materiales,
            'price'=>($meses>0?$costo:($price!=null ? $price: get_info_item($item_id)->unit_price))
        )
    );
    //Item already exists and is not serialized, add to quantity
    if($itemalreadyinsale && (get_info_item($item_id)->is_serialized ==0) )
    {
        $items[$updatekey]['quantity']+=$quantity;
    }
    else
    {
        //add to existing array
        $items+=$item;
    }

    set_cart($items);
    return true;

}
function delete_item($line)
{
    $items=get_cart();
    unset($items[$line]);
    set_cart($items);
}
function edit_item($line,$description,$serialnumber,$quantity,$discount,$price,$materiales)
{
    $items = get_cart();
    if(isset($items[$line]))
    {
        $items[$line]['description'] = $description;
        $items[$line]['serialnumber'] = $serialnumber;
        $items[$line]['quantity'] = $quantity;
        $items[$line]['discount'] = $discount;
        $items[$line]['price'] = $price;
        $items[$line]['materiales'] = $materiales;
        set_cart($items);
    }

    return false;
}
function get_suspended_sale_id()
{
    return  $_SESSION['suspended_sale_id'];
}
function set_suspended_sale_id($valor)
{
    $_SESSION['suspended_sale_id']=$valor;
}
function empty_cart()
{
    unset($_SESSION['cart']);
}

function remove_customer()
{
    unset($_SESSION['customer']);
}
function remove_employee()
{
    unset($_SESSION['employee']);
}
function remove_sucursal()
{
    unset($_SESSION['sucursal']);
}
function remove_referido()
{
    unset($_SESSION['referido']);
}
function remove_suspended_sale_id()
{
    unset($_SESSION['suspended_sale_id']);
}

function clear_mode()
{
    unset($_SESSION['sale_mode']);
}
function empty_payments()
{
    unset($_SESSION['payments']);
}
function clear_email_receipt()
{
    unset($_SESSION['email_receipt']);
}
function clear_comment()
{
    unset($_SESSION['comment']);
}

function clear_all()
{
    clear_mode();
    empty_cart();
    clear_comment();
    clear_email_receipt();
    empty_payments();
    remove_customer();
    remove_employee();
    remove_sucursal();
    remove_suspended_sale_id();
    remove_referido();
    remove_payments_anticipos();



}

function save($items,$customer_id,$employee_id,$dr_id,$sucursal_id,$referido_id,$practica_id,$comment,$payments,$comisiones,$listado_servicio,$sale_id=false,$suspended_sale_id='')
{


    $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS);

    // Build readable stack string
    $stack = "";
    foreach ($trace as $frame) {
        $file = isset($frame['file']) ? $frame['file'] : '[internal]';
        $line = isset($frame['line']) ? $frame['line'] : '?';
        $func = isset($frame['function']) ? $frame['function'] : '[unknown]';
        $stack .= "at {$func}() in {$file}:{$line}\n";
    }

    // Optional tag
    if ($tag === null) {
        $tag = 'stacktrace';
    }

    mysql_query("INSERT INTO logging(log_text, error_type) VALUES('$stack', 'info')");


    if(count($items)==0)
        return -1;

    //Alain Multiple payments
    //Build payment types string
    $payment_types='';
    $total_pagado=0;
    foreach($payments as $payment_id=>$payment)
    {
        $payment_types=$payment_types.$payment['payment_type'].': '.to_currency($payment['payment_amount']).'<br />';
        $total_pagado=$total_pagado+$payment['payment_amount'];
    }
    $sales_data = array(
        'sale_time' => date('Y-m-d H:i:s'),
        'customer_id'=> customer_exit($customer_id) ? $customer_id : null,
        'employee_id'=>$employee_id,
        'dr_id'=>$dr_id,
        'sucursal_id'=>$sucursal_id,
        'referido_id'=>$referido_id,
        'payment_type'=>$payment_types,
        'comment'=>(is_null($comment))?"":$comment,
        'practica_id'=>$practica_id,
        'id_anticipo'=>($suspended_sale_id == '' ? 0 : $suspended_sale_id ),
        'seguridad'=>$customer_id.'_'.$dr_id.'_'.$sucursal_id.'_'.$employee_id
    );

    //Run these queries as a transaction, we want to make sure we do all or nothing
//        echo "insert('sales'<br>"
    $resultado=mysql_query("INSERT INTO ospos_sales (".implode(', ', array_keys($sales_data)).") VALUES ('".implode("', '", array_values($sales_data))."')");
	$sale_id = mysql_insert_id();
//        echo db->last_query()."<br><br>";
    foreach($payments as $payment_id=>$payment)
    {

        $sales_payments_data = array
        (
            'sale_id'=>$sale_id,
            'payment_type'=>$payment['payment_type'],
            'payment_amount'=>$payment['payment_amount'],
            'practica_id'=>$practica_id,
            'sucursal_id'=>$sucursal_id
        );
       // db->insert('sales_payments',$sales_payments_data);

        $resultado=mysql_query("INSERT INTO ospos_sales_payments (".implode(', ', array_keys($sales_payments_data)).") VALUES ('".implode("', '", array_values($sales_payments_data))."')");


    }

    foreach($comisiones as $comision_id=>$comision)
    {
        $sales_comisiones_data = array
        (
            'sale_id'=>$sale_id,
            'tipo_comision'=>$comision['tipo_comision'],
            'comision'=>$comision['comision'],
            'restamaterial'=>$comision['restamaterial'],
            'practica_id'=>$practica_id,
            'sucursal_id'=>$sucursal_id
        );
   //     db->insert('sales_comisiones',$sales_comisiones_data);
        $resultado=mysql_query("INSERT INTO ospos_sales_comisiones (".implode(', ', array_keys($sales_comisiones_data)).") VALUES ('".implode("', '", array_values($sales_comisiones_data))."')");
        if ($resultado === false){
            $safe_log_text = mysql_real_escape_string(mysql_error());
            mysql_query("INSERT INTO logging(log_text, error_type) VALUES('Error while inserting into ospos_sales_comisiones from sales: " . $safe_log_text . "', 'error')");
        } else {
            mysql_query("INSERT INTO logging(log_text, error_type) VALUES('Inserted sucessfully into ospos_sales_comisiones from sales', 'success')");
        }

    }

    foreach($listado_servicio as $line=>$item)
    {
        $cur_item_info = get_info_item($item['item_id']);

        $sales_items_data = array
        (
            'sale_id'=>$sale_id,
            'item_id'=>$item['item_id'],
            'line'=>$item['line'],
            'description'=>$item['description'],
            'dr_id'=>$dr_id,
            'serialnumber'=>$item['serialnumber'],
            'quantity_purchased'=>$item['quantity'],
            'discount_percent'=>(is_numeric($item['discount'])?$item['discount']:0),
            'item_cost_price' => $item['quantity']*$item['price']*($item['discount']==0?1:(1-($item['discount']/100))),
            'item_unit_price'=>$item['price'],
            'iva'=>$item['quantity']*$item['price']*($item['discount']==0?1:(1-($item['discount']/100)))*($item['iva']==0?0:(($item['iva'] /100))),
            'practica_id'=>$practica_id,
            'sucursal_id'=>$sucursal_id ,
            'comision_servicio'=>$item['comision_servicio'] ,
            'comision_materiales'=>$item['comision_materiales'],
            'referido_servicio'=>$item['referido_servicio'] ,
            'referido_materiales'=>$item['referido_materiales']
        );
//            echo "<p><b>SAVE Item:".var_dump($item)."</b></p>";

   //     db->insert('sales_items',$sales_items_data);
        $resultado=mysql_query("INSERT INTO ospos_sales_items (".implode(', ', array_keys($sales_items_data)).") VALUES ('".implode("', '", array_values($sales_items_data))."')");
        if ($resultado === false){
            $safe_log_text = mysql_real_escape_string(mysql_error());
            mysql_query("INSERT INTO logging(log_text, error_type) VALUES('Error while inserting into ospos_sales_items from sales: " . $safe_log_text . "', 'error')");
        } else {
            mysql_query("INSERT INTO logging(log_text, error_type) VALUES('Inserted sucessfully into ospos_sales_items from sales', 'success')");
        }
        //Update stock quantity
     //   $item_data = array('quantity'=>$cur_item_info->quantity - $item['quantity']);
     //   Item->save($item_data,$item['item_id']);

        //Ramel Inventory Tracking
        //Inventory Count Details
        $qty_buy = -$item['quantity'];
        $sale_remarks ='POS '.$sale_id;
        $inv_data = array
        (
            'trans_date'=>date('Y-m-d H:i:s'),
            'trans_items'=>$item['item_id'],
            'trans_user'=>$employee_id,
            'trans_comment'=>$sale_remarks,
            'trans_inventory'=>$qty_buy
        );
    //    Inventory->insert($inv_data);
        //------------------------------------Ramel

        $customer = get_customer_info($customer_id);
        if ($customer_id == -1 )
        {
            foreach( get_info_item($item['item_id']) as $row)
            {
                $sales_items_taxes=array(
                    'sale_id'     =>$sale_id,
                    'item_id'     =>$item['item_id'],
                    'line'      =>$item['line'],
                    'name'        =>$row['name'],
                    'percent'     =>$row['percent']
                );
             //   db->insert('sales_items_taxes', );
           $resultado=mysql_query("INSERT INTO ospos_sales_items_taxes (".implode(', ', array_keys($sales_items_taxes)).") VALUES ('".implode("', '", array_values($sales_items_taxes))."')");

            }
        }
    }



    return $sale_id;
}
function pago_anterior($sale_id,$tipo)
{
    $valor=0;

    $query = mysql_query("select max(id) as valor from ospos_sales_suspended_payments where sale_id='$sale_id' and payment_type='$tipo'");

    if (mysql_num_rows($query) > 0)
    {
        $row = mysql_fetch_array($query);
        $id= $row['valor'];
    }

    $query = mysql_query("select payment_amount from   where id='$id' and sale_id='$sale_id'");

    if (mysql_num_rows($query) > 0)
    {
        $row = mysql_fetch_array($query);
        $valor= $row['payment_amount'];
    }


    return $valor;

}

function sale_suspended_save($items,$customer_id,$employee_id,$dr_id,$sucursal_id,$practica_id,$comment,$payments,$sale_id=false)
{

   // echo "sale_suspended_save<br>";



    global $id_empleado_online;
    if(count($items)==0)
        return -1;

    //Alain Multiple payments
    //Build payment types string
    $payment_types='';
    foreach($payments as $payment_id=>$payment)
    {
        $payment_types=$payment_types.$payment['payment_type'].': '.to_currency($payment['payment_amount']).'<br />';
    }

    $data['user_info']=$id_empleado_online;

    $sales_data = array(
        'sale_time' => date('Y-m-d H:i:s'),
        'customer_id'=> customer_exit($customer_id) ? $customer_id : null,
        'employee_id'=>$employee_id,
        'dr_id'=>$dr_id,
        'sucursal_id'=>$sucursal_id,
        'payment_type'=>$payment_types,
        'practica_id'=>$practica_id,
        'comment'=>$comment,
        'seguridad'=>$customer_id.'_'.$dr_id.'_'.$sucursal_id.'_'.$employee_id
    );

    if ($sale_id<>-1){
        sales_suspended_delete($sale_id,'');
        $sales_data = array(
            'sale_time' => date('Y-m-d H:i:s'),
            'customer_id'=> customer_exit($customer_id) ? $customer_id : null,
            'employee_id'=>$employee_id,
            'dr_id'=>$dr_id,
            'sucursal_id'=>$sucursal_id,
            'payment_type'=>$payment_types,
            'practica_id'=>$practica_id,
            'comment'=>$comment,
            'sale_id'=>$sale_id
        );
        //  db->insert('sales_suspended',$sales_data);
        //$sale_id = db->insert_id();

    }
    $resultado=mysql_query("INSERT INTO ospos_sales_suspended (".implode(', ', array_keys($sales_data)).") VALUES ('".implode("', '", array_values($sales_data))."')");

   //echo "INSERT INTO ospos_sales_suspended (".implode(', ', array_keys($sales_data)).") VALUES ('".implode("', '", array_values($sales_data))."')";
    $valor_ant=get_payments_anticipos_total();
    $sale_id = mysql_insert_id();
    foreach($payments as $payment_id=>$payment)
    {

/*
        $filtro="";
        $valor_ant=0;
        $query = mysql_query("select max(id) as valor, payment_type from ospos_sales_suspended_payments
        where sale_id='$sale_id'  and payment_type='".$payment['payment_type']."'");

        while($row = mysql_fetch_object($query))
        {
            $filtro.= ($filtro!=''?' or ':''). " id='".$row->valor."'";
        }
        if($filtro!=""){
            $query = mysql_query("select * from ospos_sales_suspended_payments where sale_id='$sale_id' and ( $filtro ) ");
            $row = mysql_fetch_object($query);
            $valor_ant=$row->payment_amount;
        }
*/

        $sales_payments_data = array
        (
            'sale_id'=>$sale_id,
            'practica_id'=>$practica_id,
            'sucursal_id'=>$sucursal_id,
            'payment_type'=>$payment['payment_type'],
            'payment_amount'=>$payment['payment_amount']  +$valor_ant ,
            'pago'=>$payment['payment_amount'] ,
            'fecha'=>date('Y-m-d',time())
        );
     //   db->insert('sales_suspended_payments',$sales_payments_data);
        // + pago_anterior($sale_id,$payment['payment_type'])

        $valor_ant=$valor_ant+$payment['payment_type'] ;


        $resultado=mysql_query("INSERT INTO ospos_sales_suspended_payments (".implode(', ', array_keys($sales_payments_data)).") VALUES ('".implode("', '", array_values($sales_payments_data))."')");

    }

    foreach($items as $line=>$item)
    {
        $cur_item_info = get_info_item($item['item_id']);

        $sales_items_data = array
        (
            'sale_id'=>$sale_id,
            'item_id'=>$item['item_id'],
            'practica_id'=>$practica_id,
            'line'=>$item['line'],
            'description'=>$item['description'],
            'serialnumber'=>$item['serialnumber'],
            'quantity_purchased'=>$item['quantity'],
            'discount_percent'=>$item['discount'],
            'item_cost_price' => $cur_item_info->cost_price,
            'item_unit_price'=>$item['price']
        );

    //    db->insert('sales_suspended_items',$sales_items_data);
        $resultado=mysql_query("INSERT INTO ospos_sales_suspended_items (".implode(', ', array_keys($sales_items_data)).") VALUES ('".implode("', '", array_values($sales_items_data))."')");

        $customer = get_customer_info($customer_id);
        if ($customer_id == -1 )
        {
            foreach(get_info_item($item['item_id']) as $row)
            {

                $sales_items_taxes=array(
                    'sale_id' 	=>$sale_id,
                    'item_id' 	=>$item['item_id'],
                    'line'      =>$item['line'],
                    'name'		=>$row['name'],
                    'percent' 	=>$row['percent']
                );
                //db->insert('sales_suspended_items_taxes', );

                $resultado=mysql_query("INSERT INTO ospos_sales_suspended_items_taxes (".implode(', ', array_keys($sales_items_taxes)).") VALUES ('".implode("', '", array_values($sales_items_taxes))."')");

            }
        }
    }

    return $sale_id;
}

function sales_suspended_delete($sale_id,$venta='')
{

    ////$resultados=mysql_query("delete from sales_suspended_payments', array('sale_id' => $sale_id));

    if($venta==''){
        $resultados=mysql_query("delete from ospos_sales_suspended_items_taxes where sale_id=$sale_id");
        $resultados=mysql_query("delete from ospos_sales_suspended_items where sale_id=$sale_id");
        $resultados=mysql_query("delete from ospos_sales_suspended where sale_id=$sale_id");
        return mysql_error();
    } else {
        $resultados=mysql_query("update ospos_sales_suspended set pos_cierre='$venta' where sale_id=$sale_id");
        return mysql_error();

    }
}

function get_sale_payments($sale_id)
{
/*
    $id=array();
    $filtro="";
    $query = mysql_query("select max(id) as valor, payment_type from ospos_sales_suspended_payments where sale_id='$sale_id' group by payment_type ");

    while($row = mysql_fetch_object($query))
    {
        $filtro.= ($filtro!=''?' or ':''). " id='".$row->valor."'";
    }
  */
    //$query=array();
    $query = mysql_query("select * from ospos_sales_suspended_payments where sale_id='$sale_id'  ");
    return $query;
}


function add_payment($payment_id,$payment_amount)
{
    $payments=get_payments();
    $payment = array($payment_id=>
        array(
            'payment_type'=>$payment_id,
            'payment_amount'=>$payment_amount
        )
    );

    //payment_method already exists, add to payment_amount
    if(isset($payments[$payment_id]))
    {
        $payments[$payment_id]['payment_amount']+=$payment_amount;
    }
    else
    {
        //add to existing array
        $payments+=$payment;
    }

    set_payments($payments);
    return true;

}



function copy_entire_suspended_sale($sale_id)
{
    empty_cart();
    remove_customer();
    remove_employee();
    remove_sucursal();
    remove_payments_anticipos();
    $ventas=suspended_get_sale_items($sale_id);
   // foreach( mysql_fetch_object($ventas) as $row)
    while($row= mysql_fetch_object($ventas)){
     //   print_r($row);
        add_item($row->item_id,$row->quantity_purchased,$row->discount_percent,$row->item_unit_price,$row->description,$row->serialnumber,null);
    }
    $pagos=get_sale_payments($sale_id);
while($row= mysql_fetch_object($pagos)){
        add_payment_anticipos($row->payment_type,$row->fecha,$row->pago);
    }


    $persona=sales_suspended_info($sale_id);

 //   echo "-------$sale_id-----------------".$persona->customer_id."-------";

    set_customer(sales_suspended_info($sale_id)->customer_id);
    set_employee(sales_suspended_info($sale_id)->employee_id);
    set_sucursal(sales_suspended_info($sale_id)->sucursal_id);
    set_comment(sales_suspended_info($sale_id)->comment);
    set_suspended_sale_id($sale_id);
}

function suspended_get_sale_items($sale_id)
{
    global $practica_id;
    $resultado= mysql_query("SELECT * FROM `ospos_sales_suspended_items`
        WHERE sale_id=$sale_id and `practica_id` ='$practica_id'");
    if(mysql_num_rows($resultado)>0)
    {
        return $resultado;
    }
    return array();

}
function sales_suspended_info($sale_id)
{
    $query = mysql_query("select * from ospos_sales_suspended where sale_id='$sale_id'");
    return mysql_fetch_object($query);
}
switch($a){
    case 'unsuspend':{
        $data['user_info']=$id_empleado_online;
        $sale_id = htmlspecialchars_decode($_REQUEST['suspended_sale_id']);
        $venta=sales_suspended_info($sale_id);

        if ($venta->practica_id==$practica_id){
            clear_all();
            copy_entire_suspended_sale($sale_id);
        }
        _reload();
        break;
    }
    case 'item_search':
        {
        $search=htmlspecialchars_decode($_REQUEST['q']);

        $likes=multilike("name",$search);

        $resultado= mysql_query("SELECT * FROM ospos_items
        WHERE $likes  and `practica_id` ='$practica_id' and deleted=0");

        while($row= mysql_fetch_array($resultado)){
            $suggestions[]=  $row['item_id'].'|'.$row['name'];
        }

        if(count($suggestions > $limit))
        {
            $suggestions = array_slice($suggestions, 0,$limit);
        }
            echo implode("\n",$suggestions);
          break;
        }
    case 'customer_search':
        {
        $search=htmlspecialchars_decode($_REQUEST['q']);

        $likes=multilike("concat_ws(nombre,' ',apellidop,' ',apellidom)",$search);

        $resultado= mysql_query("SELECT * FROM `ospos_expedientes`
        WHERE $likes  and `practica_id` ='$practica_id'");

        while($row= mysql_fetch_array($resultado)){
            $suggestions[]=  $row['id'].'|'.$row['nombre'].' '.$row['apellidop'].' '.$row['apellidom'];
        }

        if(count($suggestions > $limit))
        {
            $suggestions = array_slice($suggestions, 0,$limit);
        }
            echo implode("\n",$suggestions);
          break;
        }
    case 'select_customer':{
        $valor=htmlspecialchars_decode($_REQUEST['customer']);
        set_customer($valor);
        _reload();
        break;
    }
    case 'set_comment':{
        $valor=htmlspecialchars_decode($_REQUEST['comment']);
        set_comment($valor);
        break;
    }
    case 'remove_customer':{
        set_customer(-1);
        _reload();
        break;
    }

    case 'employee_search': {
                $search=htmlspecialchars_decode($_REQUEST['q']);
                $likes=multilike("concat_ws(nombre,' ', apellidop,' ',apellidom)",$search);

                $resultado= mysql_query("SELECT *
from     `users`
    INNER JOIN `ospos_people`
        ON (`users`.`id` = `ospos_people`.`person_id`)
WHERE (  `users`.`eliminado`='' ) and $likes  and ospos_people.`practica_id` ='$practica_id'");
                while($row= mysql_fetch_array($resultado)){
                    $suggestions[]=  $row['person_id'].'|'.$row['nombre'].' '.$row['apellidop'].' '.$row['apellidom'];
                }

                if(count($suggestions > $limit))
                {
                    $suggestions = array_slice($suggestions, 0,$limit);
                }
                echo implode("\n",$suggestions);
                break;
    }

    case 'select_employee':
            {
                $valor=htmlspecialchars_decode($_REQUEST['employee']);
                set_employee($valor);
                _reload();
                break;
            }
    case 'remove_employee':
            {
                set_employee(-1);
                _reload();
                break;
            }
    case 'referido_search': {
                $search=htmlspecialchars_decode($_REQUEST['q']);
                $suggestions=array();
                $likes=multilike("nombre",$search);
                $resultado= mysql_query("SELECT * FROM `referidos` WHERE $likes  and `practica_id` ='$practica_id'  and activo=1");
                while($row= mysql_fetch_array($resultado)){
                    $suggestions[]=  $row['id'].'|'.$row['nombre'];
                }
        $likes=multilike("concat(`users`.`nombre`,'', `users`.`apellidop`, ' ' , `users`.`apellidom`)",$search);

                $resultado= mysql_query("SELECT `referidos`.`id`,'' , concat(`users`.`nombre`,'', `users`.`apellidop`, ' ' , `users`.`apellidom`) as doctornombre
              FROM     `referidos`
              inner JOIN `users`
              ON (`referidos`.`practica_id` = `users`.`practica_id`) AND (`users`.`id` = `referidos`.`doctor`)
             WHERE $likes  and referidos.`practica_id` ='$practica_id'  and referidos.activo=1");

                while($row= mysql_fetch_array($resultado)){
                    $suggestions[]=  $row['id'].'|'.$row['doctornombre'];
                }

                if(count($suggestions > $limit))
                {
                    $suggestions = array_slice($suggestions, 0,$limit);
                }
                echo implode("\n",$suggestions);
                break;
    }

    case 'select_referido':
            {
                $valor=htmlspecialchars_decode($_REQUEST['referido']);
                set_referido($valor);
                _reload();
                break;
            }
    case 'remove_referido':
            {
                set_referido(-1);
                _reload();
                break;
            }


    case 'sucursal_search':
            {
        $suggestions = array();
        $search=htmlspecialchars_decode($_REQUEST['q']);

        $likes=$search==''?' 1=1 ':multilike("nombre",$search);

        $resultado= mysql_query("SELECT * FROM `ospos_sucursales`
        WHERE $likes and  FIND_IN_SET('".$id_empleado_online."', personal_ids)
        and practica_id ='$practica_id'
        ");


        while($row= mysql_fetch_array($resultado)){
            $suggestions[]=  $row['id'].'|'.$row['nombre'];
        }

        if(count($suggestions > $limit))
        {
            $suggestions = array_slice($suggestions, 0,$limit);
        }
        echo implode("\n",$suggestions);
        break;

    }

    case 'select_sucursal':
    {
        $valor=htmlspecialchars_decode($_REQUEST['sucursal']);
        set_sucursal($valor);
        _reload();
        break;
    }
    case 'remove_sucursal':
    {
        set_sucursal(-1);
        _reload();
        break;
    }
    case 'select_employee':
    {
        $valor=htmlspecialchars_decode($_REQUEST['employee']);
        set_employee($valor);
        _reload();
        break;
    }
    case 'remove_employee':
    {
        set_employee(-1);
        _reload();
        break;
    }
        case 'add':
        {
            $data=array();
            $mode = get_mode();
            $item_id_or_number_or_item_kit_or_receipt = $_POST["item"];
            $quantity = $mode=="sale" ? 1:-1;
            if(!add_item($item_id_or_number_or_item_kit_or_receipt,$quantity)){

                $data['error']='Error en el producto';
            }
            _reload($data);
        break;
        }


            case 'delete_item':
            {
                $item_number=htmlspecialchars_decode($_REQUEST['item']);
                delete_item($item_number);
                _reload();
                break;
            }
    case 'edit_item':
                {

                    $line=htmlspecialchars_decode($_REQUEST['item']);
                    
                    $data= array();


                    $description = htmlspecialchars_decode($_REQUEST["description"]);
                    $serialnumber = htmlspecialchars_decode($_REQUEST["serialnumber"]);
                    $price = htmlspecialchars_decode($_REQUEST["price"]);
                    $quantity = htmlspecialchars_decode($_REQUEST["quantity"]);
                    $discount = htmlspecialchars_decode($_REQUEST["discount"]);
                    $materiales = htmlspecialchars_decode($_REQUEST["materiales"]);


                    if ( is_numeric($price) && $quantity>0)
                    {
                        edit_item($line,$description,$serialnumber,$quantity,$discount,$price,$materiales);
                    }
                    elseif($quantity<=0)
                    {
                        delete_item($line);
                    } else{


                    }


                    _reload($data);
                    break;
                }
                    case 'add_payment':
                    {
                        $payment_id = htmlspecialchars_decode($_REQUEST["payment_type"]);
                        $payment_amount = htmlspecialchars_decode($_REQUEST["amount_tendered"]);


                        if($payment_amount<0){
                            _reload($data);
                            $error="No se pueden utilizar pagos negativos";
                            return;

                        }

                        $payments=get_payments();
                        $payment = array($payment_id=>
                            array(
                                'payment_type'=>$payment_id,
                                'payment_amount'=>$payment_amount
                            )
                        );

                        //payment_method already exists, add to payment_amount
                        if(isset($payments[$payment_id]))
                        {
                            $payments[$payment_id]['payment_amount']+=$payment_amount;
                        }
                        else
                        {
                            //add to existing array
                            $payments+=$payment;
                        }

                        set_payments($payments);
                        _reload($data);
break;
                    }
    case 'delete_payment':
{
    $payment_id  = htmlspecialchars_decode($_REQUEST["item"]);
    $payments = get_payments();
    unset( $payments[urldecode( $payment_id )] );
    set_payments( $payments );
    _reload();
    break;
}
case 'complete': {

        $resultado= mysql_query("SELECT * FROM practica WHERE id='$practica_id'");
        $row=mysql_fetch_array($resultado);
        $data['company']=$row["nombre"];
        $data['direccion']=$row["direccion"];
        $data['telefono']=$row["telefono"];
        $data['rfc']=$row["rfc"];

        $suspended_sale_id = get_suspended_sale_id();

        $data['cart']=get_cart();
        $data['subtotal']=get_subtotal();
        $data['taxes']=get_taxes();
        $data['total']=get_total();
        $data['receipt_title']='Venta Recibida';
        $data['transaction_time']= date('m/d/Y h:i:s a');
        $customer_id=get_customer();


        $dr_id=get_employee();
        $sucursal_id=get_sucursal();
        $customer_id=get_customer();
        $referido_id=get_referido();
        $employee_id=$id_empleado_online;


        if( ($dr_id=='' or $dr_id==-1) ||
            ($sucursal_id=='' or $sucursal_id==-1) ||
            ($customer_id=='' or $customer_id==-1)){
            $a='error';
            $error="Alguna de la informaci�n fue eliminada:<b> sucursal,cliente, doctor</b>";
            return;
        }

/*
        $dr_id=get_employee();
        $sucursal_id=get_sucursal();
        $employee_id=$id_empleado_online;
*/


//        $practica_id=$practica_id;
        $comment = htmlspecialchars_decode($_REQUEST['comment']);
//            echo "$comment<br>";
//            $comment = get_comment();
        $emp_info=get_employee_info($employee_id);
        $dr_info=get_employee_info($dr_id);
        $sucursal_info=get_info_sucursal($sucursal_id);

        $referido=get_referido();

        $data['payments']=get_payments();
        $data['payments_anticipos']=get_payments_anticipos();
        $data['comisiones']=array();
        $data['amount_change']=to_currency(get_amount_due() * -1);
        $data['employee']=$emp_info->nombre.' '.$emp_info->apellidop;

        // sniperroms
        // corregir todos los malos querys. hahahahaha
        // nivel maximo
        // modelo nuevo
        $listado_servicio= array();

        foreach ($data['cart'] as $servicio_id=>$servicio){
            //                    echo "<p><b>Especialidad".var_dump(Item->get_info($servicio["item_id"])->especialidad)."</b></p>";
            //                    echo "<p><b>Item:".var_dump($servicio)."</b></p>";

            $itemespecialidad = get_info_item($servicio["item_id"])->especialidad;
            $pagamateriales = 0;
            $area_servicio=0;
            $comision=0;
            $materiales=0;
            $tipo=0;
            $porcentaje=0;
            $restamaterial=0;
            $comision_materiales=0;
            $precio=0;
            $comision_servicio=0;
            $comision_tipo=1;

            mysql_query("INSERT INTO logging(log_text, error_type) VALUES('HERE in ncaja/sales.php', 'error')");

            /// verificamos que si tiene comision por servicio
            // area_servicio=2
            // eliminado =0 por null sp
            //
            // proceso de comisiones de los doctores
            {
                $sql = mysql_query("SELECT  comision,materiales,tipo,porcentaje,comision_tipo FROM ospos_doctores
                WHERE (eliminado=0 OR eliminado IS NULL) and area_servicio IN (1,2) AND practica_id='$practica_id' AND id_doctor='$dr_id'
                AND FIND_IN_SET('".$servicio['item_id']."',array_area_serv)");
                $registro=mysql_num_rows($sql);


                if($registro>0){

                    mysql_query("INSERT INTO logging(log_text, error_type) VALUES('Read from ospos_doctores comision = ".$registro["comision"]."', 'success')");

                    // codigo bajo
                    $row = mysql_fetch_assoc($sql);
                    $comision=$row["comision"] ;
                    $materiales=$row["materiales"];
                    $tipo=$row["tipo"];
                    $porcentaje=$row["porcentaje"];
                    $comision_tipo=$row["comision_tipo"];
                    $area_servicio=2;

                    if($comision_tipo==1){
                        $sql = mysql_query("SELECT  comision,materiales,tipo,porcentaje,comision_tipo FROM ospos_doctores
                        WHERE (eliminado=0 OR eliminado IS NULL) and area_servicio IN (1,2) AND practica_id='$practica_id' AND id_doctor='$dr_id'
                        and comision_tipo=2
                        AND FIND_IN_SET('".$servicio['item_id']."',array_area_serv)");
                        $registro=mysql_num_rows($sql);
                        if($registro>0){
                            $row = mysql_fetch_assoc($sql);
                            $comision=$row["comision"] ;
                            $materiales=$row["materiales"];
                            $tipo=$row["tipo"];
                            $porcentaje=$row["porcentaje"];
                            $comision_tipo=$row["comision_tipo"];
                            $area_servicio=2;
                        }
                    }




                } else {
                    /// verificamos que si tiene comision por servicio
                    // area_servicio=1
                    // eliminado =0 por null sp
                    //
                    $sql = mysql_query("SELECT  comision,materiales,tipo,porcentaje,comision_tipo FROM ospos_doctores
                            WHERE (eliminado=0 OR eliminado IS NULL) and area_servicio IN (1,2) AND practica_id='$practica_id' AND id_doctor='$dr_id'
                            AND FIND_IN_SET('".$itemespecialidad."',array_area_serv)");
                    $registro=mysql_num_rows($sql);
                    if($registro>0){
                        // codigo bajo
                        $row = mysql_fetch_assoc($sql);
                        $comision=$row["comision"] ;
                        $materiales=$row["materiales"];
                        $tipo=$row["tipo"];
                        $porcentaje=$row["porcentaje"];
                        $comision_tipo=$row["comision_tipo"];
                        $area_servicio=1;

                        if($comision_tipo==1){
                            $sql = mysql_query("SELECT  comision,materiales,tipo,porcentaje,comision_tipo FROM ospos_doctores
                            WHERE (eliminado=0 OR eliminado IS NULL) and area_servicio IN (1,2) AND practica_id='$practica_id' AND id_doctor='$dr_id'
                            and comision_tipo=2
                            AND FIND_IN_SET('".$itemespecialidad."',array_area_serv)");
                            $registro=mysql_num_rows($sql);
                            if($registro>0){
                                // codigo bajo
                                $row = mysql_fetch_assoc($sql);
                                $comision=$row["comision"] ;
                                $materiales=$row["materiales"];
                                $tipo=$row["tipo"];
                                $porcentaje=$row["porcentaje"];
                                $comision_tipo=$row["comision_tipo"];
                                $area_servicio=1;
                            }
                        }


                    }
                }


                if($comision!=0){

                    $sql = mysql_query("SELECT * FROM ospos_items WHERE item_id='".$servicio['item_id']."'");
                    $row = mysql_fetch_assoc($sql);
                    $materiales_usados=0;
    //                    echo "SELECT * FROM materiales WHERE FIND_IN_SET(id,".$row['materiales'].") <br>";
                    $sql2 = mysql_query("SELECT * FROM materiales WHERE FIND_IN_SET(id,'".$row['materiales']."')");
                    while($row2 = mysql_fetch_assoc($sql2)){
                        $materiales_usados=$materiales_usados+$row2["precio"]*$row2["unidad_compra"]/$row2["unidad_trabajo"];
                    }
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

                    if($comision_tipo==1){
                        $descuento=$row["descuento_efectivo"]>0?(1-($servicio["descuento_efectivo"]/100)):1;
                        $comision_servicio=(($precio*$descuento)-$materiales_usados)*($comision/100)*$servicio["quantity"];
                    } else {
                        $comision_servicio=$comision * $servicio["quantity"];
                    }

                } // comision
            } // termina la comision

            // proceso de comisiones de los referidos
            {

                $pagamateriales = 0;
                $comision=0;
                $materiales=0;
                $tipo=0;
                $porcentaje=0;
                $area_servicio=0;
                $restamaterial=0;
                $referido_materiales=0;
                $precio=0;
                $referido_servicio=0;
                $comision_tipo=1;


                $sql = mysql_query("SELECT  comision,materiales,tipo,porcentaje,comision_tipo FROM ospos_referido_comisiones
            WHERE eliminado=0 and area_servicio=2 AND practica_id='$practica_id' AND id_referido='$referido_id' AND FIND_IN_SET('".$servicio['item_id']."',array_area_serv)");
            $registro=mysql_num_rows($sql);
            if($registro>0){
                // codigo bajo
                $row = mysql_fetch_assoc($sql);
                $comision=$row["comision"] ;
                $materiales=$row["materiales"];
                $tipo=$row["tipo"];
                $porcentaje=$row["porcentaje"];
                $comision_tipo=$row["comision_tipo"];
                $area_servicio=2;

            } else {
                /// verificamos que si tiene comision por servicio
                // area_servicio=1
                // eliminado =0 por null sp
                //
                $sql = mysql_query("SELECT  comision,materiales,tipo,porcentaje,comision_tipo FROM ospos_referido_comisiones
                        WHERE eliminado=0 and area_servicio=1 AND practica_id='$practica_id' AND id_referido='$referido_id'
                        AND FIND_IN_SET('".$itemespecialidad."',array_area_serv)");
                $registro=mysql_num_rows($sql);
                if($registro>0){
                    // codigo bajo
                    $row = mysql_fetch_assoc($sql);
                    $comision=$row["comision"] ;
                    $materiales=$row["materiales"];
                    $tipo=$row["tipo"];
                    $porcentaje=$row["porcentaje"];
                    $comision_tipo=$row["comision_tipo"];
                    $area_servicio=1;
                }
            }


            if($comision!=0){

                $sql = mysql_query("SELECT * FROM ospos_items WHERE item_id='".$servicio['item_id']."'");
                $row = mysql_fetch_assoc($sql);
                $materiales_usados=0;
                $sql2 = mysql_query("SELECT * FROM materiales WHERE FIND_IN_SET(id,'".$row['materiales']."')");
                while($row2 = mysql_fetch_assoc($sql2)){
                    $materiales_usados=$materiales_usados+$row2["precio"]*$row2["unidad_compra"]/$row2["unidad_trabajo"];
                }
                if($materiales){
                    $referido_materiales= $materiales_usados*($tipo==2?1:($porcentaje/100))*$servicio["quantity"];
                }
                // verificamos hackeo en el precio
                if($servicio["price"]!=$row['costo']){
                    $precio= $row['costo'];
                } else{
                    $precio= $servicio["price"];
                }
                // verificamos descuento
//                    $descuento=$servicio["discount"]>0?(1-($servicio["discount"]/100)):1;

                if($comision_tipo==1){
                    $descuento=$row["descuento_efectivo"]>0?(1-($servicio["descuento_efectivo"]/100)):1;

                    $referido_servicio=(($precio*$descuento)-$materiales_usados)*($comision/100)*$servicio["quantity"];
                } else {
                    $referido_servicio=$comision *$servicio["quantity"];
                }

            } // referido
            } // termina la referido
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
                'comision_materiales'=>$comision_materiales,
                'referido_servicio'=>$referido_servicio,
                'referido_materiales'=>$referido_materiales
            );
        }   // fin de los servicios pagados


        if($customer_id!=-1)
        {
            $info=get_customer_info($customer_id);
            $data['customer']=$info->nombre.' '.$info->apellidop;
            $data['customer_email']=$info->email;
        }
        if($employee_id!=-1)
        {
            $info=get_employee_info($employee_id);
            $data['employee']=$info->nombre.' '.$info->apellidop;
            $data['employee_email']=$info->email;
        }
        if($dr_id!=-1)
        {
            $info=get_employee_info($dr_id);
            $data['doctor']=$info->nombre.' '.$info->apellidop;
            $data['doctor_email']=$info->email;
        }
        if($sucursal_id!=-1)
        {
            $sucursal_info=get_info_sucursal($sucursal_id);
            $data['sucursal']=$sucursal_info->nombre;
            $data['sucursal_tel']=$sucursal_info->telefono;
            $data['sucursal_dir']=$sucursal_info->direccion;
            $data['sucursal_id']=$sucursal_id;
        }

        //SAVE sale to database

        if($dr_id==-1){$dr_id=null;}
        if($sucursal_id==-1){$sucursal_id=null;}
         $venta_pos=save($data['cart'], $customer_id,$employee_id,$dr_id,$sucursal_id,$referido_id,$practica_id,$comment,$data['payments'],$data['comisiones'],$listado_servicio,false,$suspended_sale_id);

        $data['sale_id']='POS '.$venta_pos;
        if ($data['sale_id'] == 'POS -1')
        {
            $data['error_message'] = 'Error al registrar';
        }
        else
        {

           /*
            if (get_email_receipt() && !empty($cust_info->email))
            {
                load->library('email');
                $config['mailtype'] = 'html';
                email->initialize($config);
                email->from(config->item('email'), config->item('company'));
                email->to($cust_info->email);

                email->subject(lang->line('sales_receipt'));
                email->message(load->view("sales/receipt_email",$data, true));
                email->send();
            }
           */

            if ($suspended_sale_id<>""){
                sales_suspended_delete($suspended_sale_id,$venta_pos);
            }


        }




       // load->view("sales/receipt",$data);
        clear_all();
        break;
    }
    case 'suspend':{




        $customer_id=get_customer();
        $dr_id=get_employee();
        $sucursal_id=get_sucursal();
        $employee_id=$id_empleado_online;

        if( ($dr_id=='' or $dr_id==-1) ||
            ($sucursal_id=='' or $sucursal_id==-1) ||
            ($customer_id=='' or $customer_id==-1)){
            $a='error';
            $error="Alguna de la informaci�n fue eliminada:<b> sucursal,cliente, doctor</b>";
            return;
        }

        $resultado= mysql_query("SELECT * FROM practica WHERE id='$practica_id'");
        $row=mysql_fetch_array($resultado);


        $data['company']=$row["nombre"];
        $data['direccion']=$row["direccion"];
        $data['telefono']=$row["telefono"];
        $data['rfc']=$row["rfc"];

        $data['cart']=get_cart();
        $suspended_sale_id = get_suspended_sale_id();
        $data['subtotal']=get_subtotal();
        $data['taxes']=get_taxes();
        $data['total']=get_total();
        $data['receipt_title']='Anticipo';
        $data['transaction_time']= date('m/d/Y h:i:s a');
        $comment = htmlspecialchars_decode($_REQUEST['comment']);
        $emp_info=get_employee_info($employee_id);
        $payment_type = $_POST['payment_type'];
        $data['payment_type']=$_POST['payment_type'];
        //Alain Multiple payments
        $data['payments']=get_payments();
        $data['amount_change']=to_currency(get_amount_due() * -1);
        $data['employee']=$emp_info->nombre.' '.$emp_info->apellidop;
        $data['payments_anticipos']=get_payments_anticipos();

        if($customer_id!=-1)
        {
            $cust_info=get_customer_info($customer_id);
            $data['customer']=$cust_info->nombre.' '.$cust_info->apellidop;
        }
        if($dr_id!=-1)
        {
            $dr_info=get_employee_info($dr_id);
            $data['doctor']=$dr_info->nombre.' '.$dr_info->apellidop;
        }
        if($sucursal_id!=-1)
        {
            $sucursal_info=get_info_sucursal($sucursal_id);
            $data['sucursal']=$sucursal_info->nombre;
            $data['sucursal_tel']=$sucursal_info->telefono;
            $data['sucursal_dir']=$sucursal_info->direccion;

        }

        $total_payments = 0;

        foreach($data['payments'] as $payment)
        {
            $total_payments += $payment['payment_amount'];
        }


//echo "abono<br>";


        //SAVE sale to database
        if($dr_id==-1){$dr_id=null;}
        if($suspended_sale_id==""){$suspended_sale_id=-1;}
        $data['sale_id']='POS '.sale_suspended_save($data['cart'], $customer_id,$employee_id,$dr_id,$sucursal_id,$practica_id,$comment,$data['payments'],$suspended_sale_id);
        if ($data['sale_id'] == 'POS -1')
        {
            $data['error_message'] = 'Error en grabar el anticipo';
        }
        clear_all();
        //_reload(array('success' => lang->line('sales_successfully_suspended_sale')));
        /// truzzzzzz

        $data['is_suspended']="true";
  //      load->view("sales/receipt",$data);

        break;
    }
    case 'cancel_sale':{
        clear_all();
        _reload($data);
    }
    default:{
    _reload($data);
    break;

    }

}


function _reload()
{
    global $data;

   // $data=array();
    $data['payments']=$_SESSION['payments'];
   $payment_total = 0;
    if(is_array($data['payments'] )){
    foreach( $data['payments'] as $payments)
    {
        $payment_total+=$payments['payment_amount'];
    }
    }
    $amount_due=0;


    $sales_total=get_total();



    $amount_due=to_currency_no_money($sales_total - ($payment_total + get_payments_anticipos_total()));

    $data['amount_due']=$amount_due;
    if(count($data['payments']) ==1)
    {
        foreach($data['payments'] as $payment_id=>$payment)
        {
            if($payment['payment_type']=='Efectivo' && $data['amount_due']==0 ){
                aplicardescuento();
                actualizar_efectivo(get_total() - get_payments_anticipos_total() );
            }
        }
    }


    // var_dump(session->userdata( 'payments' ));
    $data['customer_id']=get_customer();
    $data['dr_id']=get_employee();
    $data['sucursal_id']=get_sucursal();
    $data['cart']=get_cart();
    $data['modes']=array('sales_sale','sales_return');
    $data['mode']=get_mode();
    $data['subtotal']=get_subtotal();
    $data['taxes']=get_taxes();
    $data['total']=get_total();
    $data['items_module_allowed'] =1;
    $data['comment'] = $_SESSION['comment'];
    $data['email_receipt'] = $_SESSION['email_receipt'];
    $data['payments_total']=get_payments_total() + get_payments_anticipos_total();
    $data['payments']=get_payments();
    $data['payments_anticipos']=get_payments_anticipos();

    $resultado= mysql_query("SELECT nombre_opcion FROM lista_opciones WHERE grupo='forma_pago' and activo='1' order by id");
    while($row= mysql_fetch_array($resultado)){
        $data['payment_options'][$row['nombre_opcion']]=$row['nombre_opcion'];
    }

    $customer_id=get_customer();
    $employee_id=get_employee();
    $dr_id=get_employee();
    $sucursal_id=get_sucursal();
    if($customer_id!=-1)
    {
        $info=get_customer_info($customer_id);
        $data['customer']=$info->nombre.' '.$info->apellidop;
        $data['customer_email']=$info->email;
    }
    if($employee_id!=-1)
    {
        $info=get_employee_info($employee_id);
        $data['employee']=$info->nombre.' '.$info->apellidop;
        $data['employee_email']=$info->email;
    }
    if($dr_id!=-1)
    {
        $info=get_employee_info($dr_id);
        $data['doctor']=$info->nombre.' '.$info->apellidop;
        $data['doctor_email']=$info->email;
    }
    if($sucursal_id!=-1)
    {
        $info=get_info_sucursal($sucursal_id);
        $data['sucursal']=$info->nombre;
    }

    $referido=get_referido();
    if($referido!=-1){
    $data['referido_nombre']=get_referido_nombre();
    }


    $data['payments_cover_total'] = _payments_cover_total();


}


?>