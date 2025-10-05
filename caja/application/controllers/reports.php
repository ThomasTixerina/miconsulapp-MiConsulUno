<?php
//error_reporting(-1);
ini_set('memory_limit', '556M');

    require_once ("secure_area.php");
    require_once (APPPATH."libraries/ofc-library/open-flash-chart.php");
    class Reports extends Secure_area 
    {	
        function __construct()
        {
            parent::__construct('reports');
            $this->load->helper('report');		
        }

        //Initial report listing screen
        function index()
        {
            $this->load->view("reports/listing",array());	
        }

        function _get_common_report_data()
        {
            $data = array();
            $data['report_date_range_simple'] = get_simple_date_ranges();
            $data['months'] = get_months();
            $data['days'] = get_days();
            $data['years'] = get_years();
            $data['selected_month']=date('n');
            $data['selected_day']=date('d');
            $data['selected_year']=date('Y');	

            return $data;
        }

        //Input for reports that require only a date range and an export to excel. (see routes.php to see that all summary reports route here)
        function date_input_excel_export()
        {
            $data = $this->_get_common_report_data();
            $this->load->view("reports/date_input_excel_export",$data);	
        }

        function corte_diario($start_date, $end_date, $sale_type, $export_excel=0)
        {
            $this->load->model('reports/Corte_diario');
            $model = $this->Corte_diario;

            $headers = $model->getDataColumns();
            $report_data = $model->getData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type));

            $summary_data = array();
            $details_data = array();
            $subreport_data["details"] = array();

            $samesucursal = $report_data['summary'][0]["nombre"];
            $samedr = $report_data['summary'][0]["dr_name"];
            foreach($report_data['summary'] as $key=>$row)
            {
                /*if (!($samesucursal==$row["nombre"] && $samedr==$row["dr_name"])){
                $subsummary = array("","<p></p>","","","","","Total para<br>".$samedr,to_currency($drtotal),to_currency($drmaterialtotal),to_currency($drcomisionestotal),"","");
                $summary_data[] = $subsummary;
                $subreport_data["details"][] = array(null);
                //$details_data = array_merge(array_splice($details_data,$key),array("a"),array_slice($details_data,$key));
                $samedr=$row["dr_name"];
                $drtotal=0;
                $drmaterialtotal=0;
                $drcomisionestotal=0;
                if ($samesucursal<>$row["nombre"]){
                $subsummary = array("","","","","","","Total para<br>".$samesucursal,to_currency($sucursaltotal),to_currency($materialtotal),to_currency($comisionestotal),"","");
                $summary_data[] = $subsummary;
                $subreport_data["details"][] = array(null);
                $samesucursal=$row["nombre"];
                $sucursaltotal=0;
                $materialtotal=0;
                $comisionestotal=0;
                }

                }*/
                $subreport_data["details"][] = $report_data["details"][$key];
                $summary_data[] = array(anchor('sales/edit/'.$row['sale_id'], 'POS '.$row['sale_id'], array('target' => '_blank')), $row['sale_date'], $row['items_purchased'], $row['employee_name'], $row['customer_name'], $row['dr_name'], $row['nombre'], to_currency($row['total']), to_currency($row['restamaterial']), to_currency($row['comision']), $row['payment_type'], $row['comment']);
                $sucursaltotal+=$row['total'];
                $materialtotal+=$row['restamaterial'];
                $comisionestotal+=$row['comision'];
                $drtotal+=$row['total'];
                $drmaterialtotal+=$row['restamaterial'];
                $drcomisionestotal+=$row['comision'];


            }
            foreach($subreport_data['details'] as $key=>$drow){
                foreach ($drow as $drow){
                    //$details_data[$key][] = array($drow['name'], $drow['category'], $drow['serialnumber'], $drow['description'], $drow['quantity_purchased'], to_currency($drow['subtotal']), to_currency($drow['total']), to_currency($drow['tax']),to_currency($drow['profit']), $drow['discount_percent'].'%');
                    $details_data[$key][] = array($drow['name'], $drow['especialidad'], $drow['quantity_purchased'], to_currency($drow['total']), $drow['discount_percent'].'%');//, to_currency($drow['comision_n']));

                }
            }
            //$details_data = array_reverse(array_reverse($details_data));
            $subsummary = array("","<p></p>","","","","","Total para<br>".$samedr,to_currency($drtotal),to_currency($drmaterialtotal),to_currency($drcomisionestotal),"","");
            $summary_data[] = $subsummary;
            $subsummary = array("","","","","","","Total para<br>".$row["nombre"],to_currency($sucursaltotal),to_currency($materialtotal),to_currency($comisionestotal),"","");
            $summary_data[] = $subsummary;

            $data = array(
                "title" =>"Reporte de corte diario",
                "subtitle" => date('d/M/Y', strtotime($start_date)) .'-'.date('d/M/Y', strtotime($end_date)),
                "headers" => $model->getDataColumns(),
                "summary_data" => $summary_data,
                "details_data" => $details_data,
                "overall_summary_data" => $model->getSummaryData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type)),
                "export_excel" => $export_excel,
                "sendemail" => 1
            );

//            echo var_dump($report_data['summary']);
//            echo '
//            ';
//            echo var_dump($report_data['details']);
            /*foreach ($subreport_data["details"] as $key=>$value){
            echo $key." ".count($details_data);
            echo var_dump($value[0]["sale_id"])." ".$value[0]["name"];
            echo "<br>
            <br>";
            }
            echo var_dump($subreport_data["details"]);*/


            $this->load->view("reports/tabular_details",$data);
        }

        // sniperroms
        
        function sniper_general($start_date, $end_date,$sucursal_id ,$sale_type, $export_excel=0)
        {

            $this->load->model('reports/Sniper_general');
            $model = $this->Sniper_general;
            $tabular_data = array();
            $report_data = $model->getData(array(
            'start_date'=>$start_date, 
            'end_date'=>$end_date, 
            'sucursal_id'=>$sucursal_id, 
            'sale_type' => $sale_type));

            foreach($report_data as $row)
            {
                    $tabular_data[] = array(
                $row['id'], 
                $row['fecha'], 
                $row['cantidad'], 
                $row['cobro'], 
                $row['paciente'], 
                $row['doctor'], 
                $row['pagos'], 
                to_currency($row['total']));

            }

            $sucursal_info=$this->Employee->get_info_sucursal($sucursal_id);
 
            
            $data = array(
                "title" => "Reporte General de la sucursal: ".$sucursal_info->nombre,
                "subtitle" => date('m/d/Y', strtotime($start_date)) .'-'.date('m/d/Y', strtotime($end_date)),
                "headers" => $model->getDataColumns(),
                "data" => $tabular_data,
                "summary_data" => $model->getSummaryData(array('start_date'=>$start_date, 'end_date'=>$end_date,'sucursal_id' =>$sucursal_id, 'sale_type' => $sale_type)),
                "export_excel" => $export_excel
            );

            $this->load->view("reports/tabular",$data);
        }

        
        function sniper_servicios($start_date, $end_date,$sucursal_id,$sale_type, $export_excel=0)
        {

            $this->load->model('reports/Sniper_servicios');
            $model = $this->Sniper_servicios;
            $tabular_data = array();
            $report_data = $model->getData(array(
            'start_date'=>$start_date, 
            'end_date'=>$end_date, 
            'sucursal_id'=>$sucursal_id,
            'sale_type' => $sale_type));

            foreach($report_data as $row)
            {
                    $tabular_data[] = array(
                $row['especialidad'], 
                $row['name'], 
                $row['cantidad'], 
                $row['nombre']);

            }

            $sucursal_info=$this->Employee->get_info_sucursal($sucursal_id);
 
            
            $data = array(
                "title" => "Reporte General de servicios".$sucursal_info->nombre,
                "subtitle" => date('m/d/Y', strtotime($start_date)) .'-'.date('m/d/Y', strtotime($end_date)),
                "headers" => $model->getDataColumns(),
                "data" => $tabular_data,
                "summary_data" => $model->getSummaryData(array('start_date'=>$start_date, 'end_date'=>$end_date,'sucursal_id' =>$sucursal_id, 'sale_type' => $sale_type)),
                "export_excel" => $export_excel
            );

            $this->load->view("reports/tabular",$data);
        }

        
        function sniper_doctores($start_date, $end_date,$employee_id,$sale_type, $export_excel=0)
        {

            $this->load->model('reports/Sniper_doctores');
            $model = $this->Sniper_doctores;
            $tabular_data = array();
            $report_data = $model->getData(array(
            'start_date'=>$start_date, 
            'end_date'=>$end_date, 
            'employee_id'=>$employee_id, 
            'sale_type' => $sale_type));
/*
            foreach($report_data as $row)
            {
                    $tabular_data[] = array(
                $row['doctor'],
                $row['cantidad'],
                $row['servicios'],
                $row['materiales']);

            }
*/
            foreach($report_data['summary'] as $key=>$row)
            {
                $summary_data[] = array(
                $row['doctor'],
                $row['cantidad'],
                $row['servicios'],
                $row['materiales']);



                foreach($report_data['details'][$key] as $drow)
                {
                    $details_data[$key][] = array(
                        $drow['sale_id'],
                        $drow['name'],
                        $drow['quantity_purchased'],
                        $drow['item_unit_price'],
                        $drow['discount_percent'].'%',
                        $drow['comision_servicio'],
                        $drow['comision_materiales']
                    );
                }
            }


            $data = array(
                "title" => "Reporte General de servicios",
                "subtitle" => date('m/d/Y', strtotime($start_date)) .'-'.date('m/d/Y', strtotime($end_date)),
                "headers" => $model->getDataColumns(),
                "summary_data" => $summary_data,
                "details_data" => $details_data,
                "export_excel" => $export_excel
            );

            $this->load->view("reports/tabular_detalle",$data);
        }
        
        function sniper_pacientes($start_date, $end_date,$customer_id,$sale_type, $export_excel=0)
        {

            $this->load->model('reports/Sniper_pacientes');
            $model = $this->Sniper_pacientes;
            $tabular_data = array();
            $report_data = $model->getData(array(
            'start_date'=>$start_date, 
            'end_date'=>$end_date, 
            'customer_id'=>$customer_id,
            'sale_type' => $sale_type));

            foreach($report_data as $row)
            {
                    $tabular_data[] = array(
                $row['paciente'], 
                $row['servicio'], 
                $row['cantidad'], 
                $row['fecha'], 
                $row['doctor'], 
                $row['cobro'] 
                );

            }

            $expediente=$this->Customer->get_info($customer_id);
            
            $data = array(
                "title" => "Reporte de pagos ".$expediente->nombre.' '.$expediente->apellidop,
                "subtitle" => date('m/d/Y', strtotime($start_date)) .'-'.date('m/d/Y', strtotime($end_date)),
                "headers" => $model->getDataColumns(),
                "data" => $tabular_data,
                "summary_data" => $model->getSummaryData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type)),
                "export_excel" => $export_excel
            );

            $this->load->view("reports/tabular",$data);
        }

        function sniper_detallado($start_date, $end_date,$sale_type, $export_excel=0)
        {

            $this->load->model('reports/Sniper_detallado');
            $model = $this->Sniper_detallado;
            $tabular_data = array();
            $report_data = $model->getData(array(
            'start_date'=>$start_date, 
            'end_date'=>$end_date, 
            'sale_type' => $sale_type));

            foreach($report_data as $row)
            {
                    $tabular_data[] = array(
                $row['fecha'],
($export_excel==0?anchor('sales/edit/'.$row['id_venta'], 'POS '.$row['id_venta'], array('target' => '_blank')):$row['id_venta']),
$row['sucursal'],
$row['id_cobro'],
$row['cobro'],
$row['id_doctor'],
$row['doctor'],
$row['id_paciente'],
$row['paciente'],
$row['id_especialidad'],
$row['especialidad'],
$row['id_servicio'],
$row['descripcion_venta'],
$row['descripcion'],
$row['cantidad'],
$row['precio'],
$row['descuento'],
$row['iva'],
$row['total'],
$row['comision_servicio'],
$row['comision_materiales'],
$row['pago'],
$row['comentarios']
                );

            }

 
            
            $data = array(
                "title" => "Reporte detallado",
                "subtitle" => date('m/d/Y', strtotime($start_date)) .'-'.date('m/d/Y', strtotime($end_date)),
                "headers" => $model->getDataColumns(),
                "data" => $tabular_data,
                "summary_data" => $model->getSummaryData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type)),
                "export_excel" => $export_excel
            );

            $this->load->view("reports/tabular",$data);
        }

        
        // sniperroms
        // alfonso sandoval
        
        function alfonso_corte($start_date, $end_date,$sucursal_id,$sale_type, $export_excel=0)
        {
            // modelos no es optimo para la programacion
            // solo si se usa bajo nivel o alto nivel a principiante o menos.
    $resultado= $this->db->query("SELECT
    `ospos_sales_suspended`.`sale_id` 
    , CONCAT( `ospos_expedientes`.`nombre`,' ', `ospos_expedientes`.`apellidop`, ' ',`ospos_expedientes`.`apellidom`) AS nombre
    , `ospos_sales_suspended`.`practica_id`
    , `ospos_sales_suspended`.`sale_time`
    , `ospos_sales_suspended`.`sucursal_id`
FROM
    `ospos_sales_suspended`
    INNER JOIN `ospos_expedientes` 
        ON (`ospos_sales_suspended`.`customer_id` = `ospos_expedientes`.`id`)
WHERE DATE(`ospos_sales_suspended`.sale_time) = CURDATE() 
    AND  `ospos_sales_suspended`.practica_id='{$this->Employee->get_logged_in_employee_info()->practica_id}' 
    and `ospos_sales_suspended`.`sucursal_id`='$sucursal_id'    
        
        ;
    ");
    
$datos_anticipos =$resultado->result();


    $resultado= $this->db->query("SELECT
    `lista_opciones`.`id`
    ,`lista_opciones`.`nombre_opcion`
    , `lista_opciones`.`tipo`
    , SUM(`ospos_sales_payments`.`payment_amount`) as   pago
FROM
    `lista_opciones`
    LEFT JOIN `ospos_sales_payments` 
        ON (`lista_opciones`.`nombre_opcion` = `ospos_sales_payments`.`payment_type`)
    LEFT JOIN `ospos_sales` 
        ON (`ospos_sales_payments`.`sale_id` = `ospos_sales`.`sale_id`)
WHERE (`lista_opciones`.`activo` =1
    AND `lista_opciones`.`grupo` ='forma_pago')
    AND DATE(`ospos_sales`.sale_time) = CURDATE() 
    AND  `ospos_sales`.practica_id='{$this->Employee->get_logged_in_employee_info()->practica_id}' 
  and `ospos_sales`.`sucursal_id`='$sucursal_id'
    GROUP BY `lista_opciones`.`nombre_opcion`
ORDER BY `lista_opciones`.`id`;
    ");
    
$datos_pago =array();
$deposito=0;
$ingreso=0;
foreach ($resultado->result() as $row)
{
   $datos_pago[$row->id]=$row->pago;
   if($row->tipo==1) $deposito=+ $row->pago;
   $ingreso+=$row->pago;
   
}
// anticipos

    $resultado= $this->db->query("SELECT
    `lista_opciones`.`id`
    ,`lista_opciones`.`nombre_opcion`
    , `lista_opciones`.`tipo`
    , SUM(`ospos_sales_suspended_payments`.`pago`) as   pago
FROM
    `lista_opciones`
    LEFT JOIN `ospos_sales_suspended_payments`
        ON (`lista_opciones`.`nombre_opcion` = `ospos_sales_suspended_payments`.`payment_type`)
WHERE (`lista_opciones`.`activo` =1
    AND `lista_opciones`.`grupo` ='forma_pago')
    AND DATE(`ospos_sales_suspended_payments`.fecha) = CURDATE()
    AND  `ospos_sales_suspended_payments`.practica_id='{$this->Employee->get_logged_in_employee_info()->practica_id}'
  and `ospos_sales_suspended_payments`.`sucursal_id`='$sucursal_id'
    GROUP BY `lista_opciones`.`nombre_opcion`
ORDER BY `lista_opciones`.`id`;
    ");

foreach ($resultado->result() as $row)
{
   $datos_pago[$row->id]=$datos_pago[$row->id] + $row->pago;
   if($row->tipo==1) $deposito=+ $row->pago;
   $ingreso+=$row->pago;

}



// todas las formas de cobrar
$resultado= $this->db->query("SELECT
`lista_opciones`.`id`
,`lista_opciones`.`nombre_opcion`
FROM `lista_opciones`
WHERE (`lista_opciones`.`activo` =1
    AND `lista_opciones`.`grupo` ='forma_pago')
ORDER BY `lista_opciones`.`id`;");
    
$pagos=$resultado->result();
// comisiones            
$resultado= $this->db->query("SELECT
    `ospos_sales`.`sucursal_id`
    , CONCAT( `users`.`nombre`,' '    , `users`.`apellidop`,' '    , `users`.`apellidom`) AS nombre
    , SUM(`ospos_sales_items`.`comision_servicio`) AS servicio
    , SUM(`ospos_sales_items`.`comision_materiales`) AS materiales
FROM
    `ospos_sales_items`
    INNER JOIN `ospos_sales` 
        ON (`ospos_sales_items`.`sale_id` = `ospos_sales`.`sale_id`)
    INNER JOIN `users` 
        ON (`users`.`id` = `ospos_sales`.`dr_id`)
WHERE 
     DATE(`ospos_sales`.sale_time) = CURDATE()
     and `ospos_sales`.`sucursal_id`='$sucursal_id'
     AND  `ospos_sales`.practica_id='{$this->Employee->get_logged_in_employee_info()->practica_id}'  
     AND ( `ospos_sales_items`.`comision_servicio`>0
    OR `ospos_sales_items`.`comision_materiales`>0)
GROUP BY  `ospos_sales`.`dr_id`;");
    
$comisiones=$resultado->result();


            $sucursal_info=$this->Employee->get_info_sucursal($sucursal_id);

            
            $data = array(
                "title" => $sucursal_info->nombre,
                "subtitle" => date('m/d/Y'),
                "deposito" => $tabular_data,
                "datos_pago" => $datos_pago,
                "pagos" => $pagos,
                "ingreso" => $ingreso,
                "comisiones" => $comisiones,
                "datos_anticipos" => $datos_anticipos
            );

            $this->load->view("reports/alfonso_corte",$data);



        }
        
        
        // alfonso sandoval        
        
        
        
        //Summary sales report
        function summary_sales($start_date, $end_date, $sale_type, $export_excel=0)
        {

            $this->load->model('reports/Summary_sales');
            $model = $this->Summary_sales;
            $tabular_data = array();
            $report_data = $model->getData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type));

            foreach($report_data as $row)
            {
                $tabular_data[] = array($row['sale_date'], $row['sucursal_name'], to_currency($row['total']));
            }

            $data = array(
                "title" => $this->lang->line('reports_sales_summary_report'),
                "subtitle" => date('m/d/Y', strtotime($start_date)) .'-'.date('m/d/Y', strtotime($end_date)),
                "headers" => $model->getDataColumns(),
                "data" => $tabular_data,
                "summary_data" => $model->getSummaryData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type)),
                "export_excel" => $export_excel
            );

            $this->load->view("reports/tabular",$data);
        }

        //Summary categories report
        function summary_categories($start_date, $end_date, $sale_type, $export_excel=0)
        {
            $this->load->model('reports/Summary_categories');
            $model = $this->Summary_categories;
            $tabular_data = array();
            $report_data = $model->getData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type));

            foreach($report_data as $row)
            {
                $tabular_data[] = array($row['category'], to_currency($row['subtotal']), to_currency($row['total']), to_currency($row['tax']),to_currency($row['profit']));
            }

            $data = array(
                "title" => $this->lang->line('reports_categories_summary_report'),
                "subtitle" => date('m/d/Y', strtotime($start_date)) .'-'.date('m/d/Y', strtotime($end_date)),
                "headers" => $model->getDataColumns(),
                "data" => $tabular_data,
                "summary_data" => $model->getSummaryData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type)),
                "export_excel" => $export_excel
            );

            $this->load->view("reports/tabular",$data);
        }

        //Summary customers report
        function summary_customers($start_date, $end_date, $sale_type, $export_excel=0)
        {
            $this->load->model('reports/Summary_customers');
            $model = $this->Summary_customers;
            $tabular_data = array();
            $report_data = $model->getData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type));

            foreach($report_data as $row)
            {
                $tabular_data[] = array($row['customer'], $row['sucursal_name'], to_currency($row['total']));
            }

            $data = array(
                "title" => $this->lang->line('reports_customers_summary_report'),
                "subtitle" => date('m/d/Y', strtotime($start_date)) .'-'.date('m/d/Y', strtotime($end_date)),
                "headers" => $model->getDataColumns(),
                "data" => $tabular_data,
                "summary_data" => $model->getSummaryData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type)),
                "export_excel" => $export_excel
            );

            $this->load->view("reports/tabular",$data);
        }

        //Summary suppliers report
        function summary_suppliers($start_date, $end_date, $sale_type, $export_excel=0)
        {
            $this->load->model('reports/Summary_suppliers');
            $model = $this->Summary_suppliers;
            $tabular_data = array();
            $report_data = $model->getData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type));

            foreach($report_data as $row)
            {
                $tabular_data[] = array($row['supplier'], to_currency($row['subtotal']), to_currency($row['total']), to_currency($row['tax']),to_currency($row['profit']));
            }

            $data = array(
                "title" => $this->lang->line('reports_suppliers_summary_report'),
                "subtitle" => date('m/d/Y', strtotime($start_date)) .'-'.date('m/d/Y', strtotime($end_date)),
                "headers" => $model->getDataColumns(),
                "data" => $tabular_data,
                "summary_data" => $model->getSummaryData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type)),
                "export_excel" => $export_excel
            );

            $this->load->view("reports/tabular",$data);
        }

        //Summary items report
        function summary_items($start_date, $end_date, $sale_type, $export_excel=0)
        {
            $this->load->model('reports/Summary_items');
            $model = $this->Summary_items;
            $tabular_data = array();
            $report_data = $model->getData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type));

            foreach($report_data as $row)
            {
                $tabular_data[] = array(character_limiter($row['name'], 32), $row['quantity_purchased'], $row['nombre'], to_currency($row['total']));//, to_currency($row['subtotal']), to_currency($row['tax']),to_currency($row['profit']));
            }

            $data = array(
                "title" => $this->lang->line('reports_items_summary_report'),
                "subtitle" => date('m/d/Y', strtotime($start_date)) .'-'.date('m/d/Y', strtotime($end_date)),
                "headers" => $model->getDataColumns(),
                "data" => $tabular_data,
                "summary_data" => $model->getSummaryData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type)),
                "export_excel" => $export_excel
            );

            $this->load->view("reports/tabular",$data);
        }

        //Summary employees report
        function summary_employees($start_date, $end_date, $sale_type, $export_excel=0)
        {
            $this->load->model('reports/Summary_employees');
            $model = $this->Summary_employees;
            $tabular_data = array();
            $report_data = $model->getData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type));

            foreach($report_data as $row)
            {
                $tabular_data[] = array($row['employee'], to_currency($row['total']),$row["quantity_purchased"]);
            }

            $data = array(
                "title" => $this->lang->line('reports_employees_summary_report'),
                "subtitle" => date('m/d/Y', strtotime($start_date)) .'-'.date('m/d/Y', strtotime($end_date)),
                "headers" => $model->getDataColumns(),
                "data" => $tabular_data,
                "summary_data" => $model->getSummaryData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type)),
                "export_excel" => $export_excel
            );

            $this->load->view("reports/tabular",$data);
        }

        //Summary sucursales report
        function summary_sucursal($start_date, $end_date, $sale_type, $export_excel=0)
        {
            $this->load->model('reports/Summary_sucursal');
            $model = $this->Summary_sucursal;
            $tabular_data = array();
            $report_data = $model->getData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type));
            //echo var_dump($report_data);
            foreach($report_data as $row)
            {
                $tabular_data[] = array($row['sucursal_name'], to_currency($row['total']));
            }

            $data = array(
                "title" => "Resumen de reporte de ubicaciones",
                "subtitle" => date('m/d/Y', strtotime($start_date)) .'-'.date('m/d/Y', strtotime($end_date)),
                "headers" => $model->getDataColumns(),
                "data" => $tabular_data,
                "summary_data" => $model->getSummaryData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type)),
                "export_excel" => $export_excel
            );

            $this->load->view("reports/tabular",$data);
        }

        //Summary taxes report
        function summary_taxes($start_date, $end_date, $sale_type, $export_excel=0)
        {
            $this->load->model('reports/Summary_taxes');
            $model = $this->Summary_taxes;
            $tabular_data = array();
            $report_data = $model->getData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type));

            foreach($report_data as $row)
            {
                $tabular_data[] = array($row['percent'], to_currency($row['subtotal']), to_currency($row['total']), to_currency($row['tax']));
            }

            $data = array(
                "title" => $this->lang->line('reports_taxes_summary_report'),
                "subtitle" => date('m/d/Y', strtotime($start_date)) .'-'.date('m/d/Y', strtotime($end_date)),
                "headers" => $model->getDataColumns(),
                "data" => $tabular_data,
                "summary_data" => $model->getSummaryData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type)),
                "export_excel" => $export_excel
            );

            $this->load->view("reports/tabular",$data);
        }

        //Summary discounts report
        function summary_discounts($start_date, $end_date, $sale_type, $export_excel=0)
        {
            $this->load->model('reports/Summary_discounts');
            $model = $this->Summary_discounts;
            $tabular_data = array();
            $report_data = $model->getData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type));

            foreach($report_data as $row)
            {
                $tabular_data[] = array($row['discount_percent'],$row['count']);
            }

            $data = array(
                "title" => $this->lang->line('reports_discounts_summary_report'),
                "subtitle" => date('m/d/Y', strtotime($start_date)) .'-'.date('m/d/Y', strtotime($end_date)),
                "headers" => $model->getDataColumns(),
                "data" => $tabular_data,
                "summary_data" => $model->getSummaryData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type)),
                "export_excel" => $export_excel
            );

            $this->load->view("reports/tabular",$data);
        }

        function summary_payments($start_date, $end_date, $sale_type, $export_excel=0)
        {
            $this->load->model('reports/Summary_payments');
            $model = $this->Summary_payments;
            $tabular_data = array();
            $report_data = $model->getData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type));

            foreach($report_data as $row)
            {
                $tabular_data[] = array($row['payment_type'],$row["sucursal_name"],to_currency($row['payment_amount']));
            }

            $data = array(
                "title" => $this->lang->line('reports_payments_summary_report'),
                "subtitle" => date('m/d/Y', strtotime($start_date)) .'-'.date('m/d/Y', strtotime($end_date)),
                "headers" => $model->getDataColumns(),
                "data" => $tabular_data,
                "summary_data" => $model->getSummaryData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type)),
                "export_excel" => $export_excel
            );

            $this->load->view("reports/tabular",$data);
        }

        //Input for reports that require only a date range. (see routes.php to see that all graphical summary reports route here)
        function date_input()
        {
            $data = $this->_get_common_report_data();
            $this->load->view("reports/date_input",$data);	
        }

        //Graphical summary sales report
        function graphical_summary_sales($start_date, $end_date, $sale_type)
        {
            $this->load->model('reports/Summary_sales');
            $model = $this->Summary_sales;

            $data = array(
                "title" => $this->lang->line('reports_sales_summary_report'),
                "data_file" => site_url("reports/graphical_summary_sales_graph/$start_date/$end_date/$sale_type"),
                "subtitle" => date('m/d/Y', strtotime($start_date)) .'-'.date('m/d/Y', strtotime($end_date)),
                "summary_data" => $model->getSummaryData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type))
            );

            $this->load->view("reports/graphical",$data);
        }

        //The actual graph data
        function graphical_summary_sales_graph($start_date, $end_date, $sale_type)
        {
            $this->load->model('reports/Summary_sales');
            $model = $this->Summary_sales;
            $report_data = $model->getData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type));

            $graph_data = array();
            foreach($report_data as $row)
            {
                $graph_data[date('m/d/Y', strtotime($row['sale_date']))]= $row['total'];
            }

            $data = array(
                "title" => $this->lang->line('reports_sales_summary_report'),
                "yaxis_label"=>$this->lang->line('reports_revenue'),
                "xaxis_label"=>$this->lang->line('reports_date'),
                "data" => $graph_data
            );

            $this->load->view("reports/graphs/line",$data);

        }

        //Graphical summary items report
        function graphical_summary_items($start_date, $end_date, $sale_type)
        {
            $this->load->model('reports/Summary_items');
            $model = $this->Summary_items;

            $data = array(
                "title" => $this->lang->line('reports_items_summary_report'),
                "data_file" => site_url("reports/graphical_summary_items_graph/$start_date/$end_date/$sale_type"),
                "subtitle" => date('m/d/Y', strtotime($start_date)) .'-'.date('m/d/Y', strtotime($end_date)),
                "summary_data" => $model->getSummaryData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type))
            );

            $this->load->view("reports/graphical",$data);
        }

        //The actual graph data
        function graphical_summary_items_graph($start_date, $end_date, $sale_type)
        {
            $this->load->model('reports/Summary_items');
            $model = $this->Summary_items;
            $report_data = $model->getData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type));

            $graph_data = array();
            foreach($report_data as $row)
            {
                $graph_data[$row['name']] = $row['total'];
            }

            $data = array(
                "title" => $this->lang->line('reports_items_summary_report'),
                "xaxis_label"=>$this->lang->line('reports_revenue'),
                "yaxis_label"=>$this->lang->line('reports_items'),
                "data" => $graph_data
            );

            $this->load->view("reports/graphs/hbar",$data);
        }

        //Graphical summary customers report
        function graphical_summary_categories($start_date, $end_date, $sale_type)
        {
            $this->load->model('reports/Summary_categories');
            $model = $this->Summary_categories;

            $data = array(
                "title" => $this->lang->line('reports_categories_summary_report'),
                "data_file" => site_url("reports/graphical_summary_categories_graph/$start_date/$end_date/$sale_type"),
                "subtitle" => date('m/d/Y', strtotime($start_date)) .'-'.date('m/d/Y', strtotime($end_date)),
                "summary_data" => $model->getSummaryData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type))
            );

            $this->load->view("reports/graphical",$data);
        }

        //The actual graph data
        function graphical_summary_categories_graph($start_date, $end_date, $sale_type)
        {
            $this->load->model('reports/Summary_categories');
            $model = $this->Summary_categories;
            $report_data = $model->getData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type));

            $graph_data = array();
            foreach($report_data as $row)
            {
                $graph_data[$row['category']] = $row['total'];
            }

            $data = array(
                "title" => $this->lang->line('reports_categories_summary_report'),
                "data" => $graph_data
            );

            $this->load->view("reports/graphs/pie",$data);
        }

        function graphical_summary_suppliers($start_date, $end_date, $sale_type)
        {
            $this->load->model('reports/Summary_suppliers');
            $model = $this->Summary_suppliers;

            $data = array(
                "title" => $this->lang->line('reports_suppliers_summary_report'),
                "data_file" => site_url("reports/graphical_summary_suppliers_graph/$start_date/$end_date/$sale_type"),
                "subtitle" => date('m/d/Y', strtotime($start_date)) .'-'.date('m/d/Y', strtotime($end_date)),
                "summary_data" => $model->getSummaryData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type))
            );

            $this->load->view("reports/graphical",$data);
        }

        //The actual graph data
        function graphical_summary_suppliers_graph($start_date, $end_date, $sale_type)
        {
            $this->load->model('reports/Summary_suppliers');
            $model = $this->Summary_suppliers;
            $report_data = $model->getData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type));

            $graph_data = array();
            foreach($report_data as $row)
            {
                $graph_data[$row['supplier']] = $row['total'];
            }

            $data = array(
                "title" => $this->lang->line('reports_suppliers_summary_report'),
                "data" => $graph_data
            );

            $this->load->view("reports/graphs/pie",$data);
        }

        function graphical_summary_employees($start_date, $end_date, $sale_type)
        {
            $this->load->model('reports/Summary_employees');
            $model = $this->Summary_employees;

            $data = array(
                "title" => $this->lang->line('reports_employees_summary_report'),
                "data_file" => site_url("reports/graphical_summary_employees_graph/$start_date/$end_date/$sale_type"),
                "subtitle" => date('m/d/Y', strtotime($start_date)) .'-'.date('m/d/Y', strtotime($end_date)),
                "summary_data" => $model->getSummaryData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type))
            );

            $this->load->view("reports/graphical",$data);
        }

        //The actual graph data
        function graphical_summary_employees_graph($start_date, $end_date, $sale_type)
        {
            $this->load->model('reports/Summary_employees');
            $model = $this->Summary_employees;
            $report_data = $model->getData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type));

            $graph_data = array();
            foreach($report_data as $row)
            {
                $graph_data[$row['employee']] = $row['total'];
            }

            $data = array(
                "title" => $this->lang->line('reports_employees_summary_report'),
                "data" => $graph_data
            );

            $this->load->view("reports/graphs/pie",$data);
        }

        function graphical_summary_taxes($start_date, $end_date, $sale_type)
        {
            $this->load->model('reports/Summary_taxes');
            $model = $this->Summary_taxes;

            $data = array(
                "title" => $this->lang->line('reports_taxes_summary_report'),
                "data_file" => site_url("reports/graphical_summary_taxes_graph/$start_date/$end_date/$sale_type"),
                "subtitle" => date('m/d/Y', strtotime($start_date)) .'-'.date('m/d/Y', strtotime($end_date)),
                "summary_data" => $model->getSummaryData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type))
            );

            $this->load->view("reports/graphical",$data);
        }

        //The actual graph data
        function graphical_summary_taxes_graph($start_date, $end_date, $sale_type)
        {
            $this->load->model('reports/Summary_taxes');
            $model = $this->Summary_taxes;
            $report_data = $model->getData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type));

            $graph_data = array();
            foreach($report_data as $row)
            {
                $graph_data[$row['percent']] = $row['total'];
            }

            $data = array(
                "title" => $this->lang->line('reports_taxes_summary_report'),
                "data" => $graph_data
            );

            $this->load->view("reports/graphs/pie",$data);
        }

        //Graphical summary customers report
        function graphical_summary_customers($start_date, $end_date, $sale_type)
        {
            $this->load->model('reports/Summary_customers');
            $model = $this->Summary_customers;

            $data = array(
                "title" => $this->lang->line('reports_customers_summary_report'),
                "data_file" => site_url("reports/graphical_summary_customers_graph/$start_date/$end_date/$sale_type"),
                "subtitle" => date('m/d/Y', strtotime($start_date)) .'-'.date('m/d/Y', strtotime($end_date)),
                "summary_data" => $model->getSummaryData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type))
            );

            $this->load->view("reports/graphical",$data);
        }

        //The actual graph data
        function graphical_summary_customers_graph($start_date, $end_date, $sale_type)
        {
            $this->load->model('reports/Summary_customers');
            $model = $this->Summary_customers;
            $report_data = $model->getData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type));

            $graph_data = array();
            foreach($report_data as $row)
            {
                $graph_data[$row['customer']] = $row['total'];
            }

            $data = array(
                "title" => $this->lang->line('reports_customers_summary_report'),
                "xaxis_label"=>$this->lang->line('reports_revenue'),
                "yaxis_label"=>$this->lang->line('reports_customers'),
                "data" => $graph_data
            );

            $this->load->view("reports/graphs/hbar",$data);
        }

        //Graphical summary discounts report
        function graphical_summary_discounts($start_date, $end_date, $sale_type)
        {
            $this->load->model('reports/Summary_discounts');
            $model = $this->Summary_discounts;

            $data = array(
                "title" => $this->lang->line('reports_discounts_summary_report'),
                "data_file" => site_url("reports/graphical_summary_discounts_graph/$start_date/$end_date/$sale_type"),
                "subtitle" => date('m/d/Y', strtotime($start_date)) .'-'.date('m/d/Y', strtotime($end_date)),
                "summary_data" => $model->getSummaryData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type))
            );

            $this->load->view("reports/graphical",$data);
        }

        //The actual graph data
        function graphical_summary_discounts_graph($start_date, $end_date, $sale_type)
        {
            $this->load->model('reports/Summary_discounts');
            $model = $this->Summary_discounts;
            $report_data = $model->getData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type));

            $graph_data = array();
            foreach($report_data as $row)
            {
                $graph_data[$row['discount_percent']] = $row['count'];
            }

            $data = array(
                "title" => $this->lang->line('reports_discounts_summary_report'),
                "yaxis_label"=>$this->lang->line('reports_count'),
                "xaxis_label"=>$this->lang->line('reports_discount_percent'),
                "data" => $graph_data
            );

            $this->load->view("reports/graphs/bar",$data);
        }

        function graphical_summary_payments($start_date, $end_date, $sale_type)
        {
            $this->load->model('reports/Summary_payments');
            $model = $this->Summary_payments;

            $data = array(
                "title" => $this->lang->line('reports_payments_summary_report'),
                "data_file" => site_url("reports/graphical_summary_payments_graph/$start_date/$end_date/$sale_type"),
                "subtitle" => date('m/d/Y', strtotime($start_date)) .'-'.date('m/d/Y', strtotime($end_date)),
                "summary_data" => $model->getSummaryData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type))
            );

            $this->load->view("reports/graphical",$data);
        }

        //The actual graph data
        function graphical_summary_payments_graph($start_date, $end_date, $sale_type)
        {
            $this->load->model('reports/Summary_payments');
            $model = $this->Summary_payments;
            $report_data = $model->getData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type));

            $graph_data = array();
            foreach($report_data as $row)
            {
                $graph_data[$row['payment_type']] = $row['payment_amount'];
            }

            $data = array(
                "title" => $this->lang->line('reports_payments_summary_report'),
                "yaxis_label"=>$this->lang->line('reports_revenue'),
                "xaxis_label"=>$this->lang->line('reports_payment_type'),
                "data" => $graph_data
            );

            $this->load->view("reports/graphs/pie",$data);
        }
        function specific_customer_input()
        {
            $data = $this->_get_common_report_data();
            $data['specific_input_name'] = $this->lang->line('reports_customer');

            $customers = array();
            foreach($this->Customer->get_all()->result() as $customer)
            {
                $customers[$customer->person_id] = $customer->last_name.' '.$customer->first_name;
            }
            $data['specific_input_data'] = $customers;
            $this->load->view("reports/specific_input_pacientes",$data);
        }

        function specific_customer($start_date, $end_date, $customer_id, $sale_type, $export_excel=0)
        {
            $this->load->model('reports/Specific_customer');
            $model = $this->Specific_customer;

            $headers = $model->getDataColumns();
            $report_data = $model->getData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'customer_id' =>$customer_id, 'sale_type' => $sale_type));

            $summary_data = array();
            $details_data = array();

            foreach($report_data['summary'] as $key=>$row)
            {
                $summary_data[] = array(anchor('sales/edit/'.$row['sale_id'], 'POS '.$row['sale_id'], array('target' => '_blank')), $row['sale_date'], $row['items_purchased'], $row['employee_name'], $row['dr_name'], to_currency($row['total']), $row['payment_type'], $row['comment']);

                foreach($report_data['details'][$key] as $drow)
                {
                    $details_data[$key][] = array($drow['name'], $drow['especialidad'], $drow['quantity_purchased'], to_currency($drow['total']), $drow['discount_percent'].'%');
                }
            }

            $customer_info = $this->Customer->get_info($customer_id);
            $data = array(
                "title" => "Reporte para paciente ". $customer_info->first_name .' '. $customer_info->last_name,
                "subtitle" => date('m/d/Y', strtotime($start_date)) .'-'.date('m/d/Y', strtotime($end_date)),
                "headers" => $model->getDataColumns(),
                "summary_data" => $summary_data,
                "details_data" => $details_data,
                "overall_summary_data" => $model->getSummaryData(array('start_date'=>$start_date, 'end_date'=>$end_date,'customer_id' =>$customer_id, 'sale_type' => $sale_type)),
                "export_excel" => $export_excel
            );

            $this->load->view("reports/tabular_details",$data);
        }

        function specific_employee_input()
        {
            $data = $this->_get_common_report_data();
            $data['specific_input_name'] = $this->lang->line('reports_employee');

            $employees = array();
            foreach($this->Employee->get_all()->result() as $employee)
            {
                $employees[$employee->person_id] = $employee->first_name .' '.$employee->last_name;
            }
            $data['specific_input_data'] = $employees;
            $this->load->view("reports/specific_input_doctores",$data);
        }

        function specific_employee($start_date, $end_date, $employee_id, $sale_type, $export_excel=0)
        {
            $this->load->model('reports/Specific_employee');
            $model = $this->Specific_employee;

            $headers = $model->getDataColumns();
            $report_data = $model->getData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'employee_id' =>$employee_id, 'sale_type' => $sale_type));

            $summary_data = array();
            $details_data = array();

            foreach($report_data['summary'] as $key=>$row)
            {
                $summary_data[] = array(anchor('sales/edit/'.$row['sale_id'], 'POS '.$row['sale_id'], array('target' => '_blank')), $row['sale_date'], $row['employee_name'], $row['customer_name'], to_currency($row['total']), to_currency($row['restamaterial']), to_currency($row['comision']), $row['payment_type'], $row['comment']);

                foreach($report_data['details'][$key] as $drow)
                {
                    $details_data[$key][] = array($drow['name'], $drow['especialidad'], $drow['quantity_purchased'], to_currency($drow['total']), $drow['discount_percent'].'%');
                }
            }
            //        echo "basura nueva";
            $employee_info = $this->Employee->get_info($employee_id);
            $data = array(
                "title" => "Reporte para ".$employee_info->first_name .' '. $employee_info->last_name,
                "subtitle" => date('m/d/Y', strtotime($start_date)) .'-'.date('m/d/Y', strtotime($end_date)),
                "headers" => $model->getDataColumns(),
                "summary_data" => $summary_data,
                "details_data" => $details_data,
                "overall_summary_data" => $model->getSummaryData(array('start_date'=>$start_date, 'end_date'=>$end_date,'employee_id' =>$employee_id, 'sale_type' => $sale_type)),
                "export_excel" => $export_excel
            );

            $this->load->view("reports/tabular_details",$data);
        }

        function specific_sucursal_alfonso_input()
        {
            $data = $this->_get_common_report_data();
            $data['specific_input_name'] = "Ubicaci&oacute;n";//$this->lang->line('reports_employee');

            $employees = array();
            foreach($this->Employee->get_all_sucursales()->result() as $employee)
            {
                $employees[$employee->id] = $employee->nombre;
            }
            $data['specific_input_data'] = $employees;
            $this->load->view("reports/specific_input_alfonso",$data);    
        }
        function specific_sucursal_input()
        {
            $data = $this->_get_common_report_data();
            $data['specific_input_name'] = "Ubicaci&oacute;n";//$this->lang->line('reports_employee');

            $employees = array();
            foreach($this->Employee->get_all_sucursales()->result() as $employee)
            {
                $employees[$employee->id] = $employee->nombre;
            }
            $data['specific_input_data'] = $employees;
            $this->load->view("reports/specific_input",$data);	
        }

        function specific_sucursal($start_date, $end_date, $sucursal_id, $sale_type, $export_excel=0)
        {
            $this->load->model('reports/Specific_sucursal');
            $model = $this->Specific_sucursal;

            $headers = $model->getDataColumns();
            $report_data = $model->getData(array('start_date'=>$start_date, 
                    'end_date'=>$end_date, 
                    'sucursal_id' =>$sucursal_id, 
                    'sale_type' => $sale_type));

            $summary_data = array();
            $details_data = array();

            foreach($report_data['summary'] as $key=>$row)
            {
                $summary_data[] = array(anchor('sales/edit/'.$row['sale_id'], 'POS '.$row['sale_id'], array('target' => '_blank')), $row['sale_date'], $row['items_purchased'], $row['employee_name'], $row['customer_name'], $row['dr_name'], to_currency($row['total']), $row['payment_type'], $row['comment']);

                foreach($report_data['details'][$key] as $drow)
                {
                    $details_data[$key][] = array($drow['name'], $drow['especialidad'], $drow['quantity_purchased'], to_currency($drow['total']), $drow['discount_percent'].'%');
                }
            }

            $sucursal_info = $this->Employee->get_info_sucursal($sucursal_id);
            $data = array(
                "title" => $this->lang->line('reports_report').' para '.$sucursal_info->nombre,
                "subtitle" => date('m/d/Y', strtotime($start_date)) .'-'.date('m/d/Y', strtotime($end_date)),
                "headers" => $model->getDataColumns(),
                "summary_data" => $summary_data,
                "details_data" => $details_data,
                "overall_summary_data" => $model->getSummaryData(array('start_date'=>$start_date, 'end_date'=>$end_date,'sucursal_id' =>$sucursal_id, 'sale_type' => $sale_type)),
                "export_excel" => $export_excel
            );

            $this->load->view("reports/tabular_details",$data);
        }

        function detailed_sales($start_date, $end_date, $sale_type, $export_excel=0)
        {


            $this->load->model('reports/Detailed_sales');
            $model = $this->Detailed_sales;

            $headers = $model->getDataColumns();
            $report_data = $model->getData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type));

            $summary_data = array();
            $details_data = array();

            foreach($report_data['summary'] as $key=>$row)
            {
                //                        $pagamateriales = ($row["pagamateriales"]==1)?"(*)":"";
                $anchor = anchor('sales/edit/'.$row['sale_id'], 'POS '.$row['sale_id'], array('target' => '_blank'));
                $summary_data[] = array($anchor, $row['sale_date'], $row['employee_name'], $row['customer_name'], $row['dr_name'], $row['nombre'], to_currency($row['total']), to_currency($row['restamaterial']), to_currency($row['comision']), $row['payment_type'], $row['comment']);

                foreach($report_data['details'][$key] as $drow)
                {
                    $details_data[$key][] = array($drow['name'], $drow['especialidad'], $drow['quantity_purchased'], to_currency($drow['total']), $drow['discount_percent'].'%');
                }
            }

            $data = array(
                "title" =>$this->lang->line('reports_detailed_sales_report'),
                "subtitle" => date('m/d/Y', strtotime($start_date)) .'-'.date('m/d/Y', strtotime($end_date)),
                "headers" => $model->getDataColumns(),
                "summary_data" => $summary_data,
                "details_data" => $details_data,
                "overall_summary_data" => $model->getSummaryData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type)),
                "export_excel" => $export_excel
            );

            $this->load->view("reports/tabular_details",$data);
        }

        function detailed_suspended($start_date, $end_date, $sale_type, $export_excel=0)
        {
            $this->load->model('reports/Detailed_suspended');
            $model = $this->Detailed_suspended;



            $headers = $model->getDataColumns();
            $report_data = $model->getData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type));

            $summary_data = array();
            $details_data = array();

            foreach($report_data['summary'] as $key=>$row)
            {
                $summary_data[] = array($row['sale_time'], $row['employee_name'], $row['customer_name'], $row['dr_name'], $row['nombre'], $row['payment_type'], $row['comment']);

                foreach($report_data['details'][$key] as $drow)
                {
                    $details_data[$key][] = array($drow['name'], $drow['especialidad'], $drow['quantity_purchased'], to_currency($drow['total']), $drow['discount_percent'].'%');
                }
            }

            $data = array(
                "title" =>"Reporte de Anticipos",
                "subtitle" => date('m/d/Y', strtotime($start_date)) .'-'.date('m/d/Y', strtotime($end_date)),
                "headers" => $model->getDataColumns(),
                "summary_data" => $summary_data,
                "details_data" => $details_data,
                "overall_summary_data" => $model->getSummaryData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type)),
                "export_excel" => $export_excel
            );

            $this->load->view("reports/tabular_details",$data);
        }

        function detailed_receivings($start_date, $end_date, $sale_type, $export_excel=0)
        {
            $this->load->model('reports/Detailed_receivings');
            $model = $this->Detailed_receivings;

            $headers = $model->getDataColumns();
            $report_data = $model->getData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type));

            $summary_data = array();
            $details_data = array();

            foreach($report_data['summary'] as $key=>$row)
            {
                $summary_data[] = array(anchor('receivings/receipt/'.$row['receiving_id'], 'RECV '.$row['receiving_id'], array('target' => '_blank')), $row['receiving_date'], $row['items_purchased'], $row['employee_name'], $row['supplier_name'], to_currency($row['total']), $row['payment_type'], $row['comment']);

                foreach($report_data['details'][$key] as $drow)
                {
                    $details_data[$key][] = array($drow['name'], $drow['category'], $drow['quantity_purchased'], to_currency($drow['total']), $drow['discount_percent'].'%');
                }
            }

            $data = array(
                "title" =>$this->lang->line('reports_detailed_receivings_report'),
                "subtitle" => date('m/d/Y', strtotime($start_date)) .'-'.date('m/d/Y', strtotime($end_date)),
                "headers" => $model->getDataColumns(),
                "summary_data" => $summary_data,
                "details_data" => $details_data,
                "overall_summary_data" => $model->getSummaryData(array('start_date'=>$start_date, 'end_date'=>$end_date, 'sale_type' => $sale_type)),
                "export_excel" => $export_excel
            );

            $this->load->view("reports/tabular_details",$data);
        }

        function excel_export()
        {
            $this->load->view("reports/excel_export",array());		
        }

        function inventory_low($export_excel=0)
        {
            $this->load->model('reports/Inventory_low');
            $model = $this->Inventory_low;
            $tabular_data = array();
            $report_data = $model->getData(array());
            foreach($report_data as $row)
            {
                $tabular_data[] = array($row['name'], $row['item_number'], $row['description'], $row['quantity'], $row['reorder_level']);
            }

            $data = array(
                "title" => $this->lang->line('reports_low_inventory_report'),
                "subtitle" => '',
                "headers" => $model->getDataColumns(),
                "data" => $tabular_data,
                "summary_data" => $model->getSummaryData(array()),
                "export_excel" => $export_excel
            );

            $this->load->view("reports/tabular",$data);	
        }

        function inventory_summary($export_excel=0)
        {
            $this->load->model('reports/Inventory_summary');
            $model = $this->Inventory_summary;
            $tabular_data = array();
            $report_data = $model->getData(array());
            foreach($report_data as $row)
            {
                $tabular_data[] = array($row['name'], $row['item_number'], $row['description'], $row['quantity'], $row['reorder_level']);
            }

            $data = array(
                "title" => $this->lang->line('reports_inventory_summary_report'),
                "subtitle" => '',
                "headers" => $model->getDataColumns(),
                "data" => $tabular_data,
                "summary_data" => $model->getSummaryData(array()),
                "export_excel" => $export_excel
            );

            $this->load->view("reports/tabular",$data);	
        }

    }
?>