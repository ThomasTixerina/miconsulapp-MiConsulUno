<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 4/3/15
 * Time: 10:17 PM
 */
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
        "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
        <base href="" />
        <title>MiConsul</title>
        <link rel="stylesheet" rev="stylesheet" href="css/ospos.css" />
        <link rel="stylesheet" href="css/miconsulnav.css" type="text/css" media="all">
        <link rel="stylesheet" href="css/table.css" type="text/css" media="all">
        <link rel="stylesheet" rev="stylesheet" href="css/ospos_print.css"  media="print"/>
        <script src="js/jquery-1.2.6.min.js" type="text/javascript" language="javascript" charset="UTF-8"></script>
        <script src="js/jquery.color.js" type="text/javascript" language="javascript" charset="UTF-8"></script>
        <script src="js/jquery.metadata.js" type="text/javascript" language="javascript" charset="UTF-8"></script>
        <script src="js/jquery.form.js" type="text/javascript" language="javascript" charset="UTF-8"></script>
        <script src="js/jquery.tablesorter.min.js" type="text/javascript" language="javascript" charset="UTF-8"></script>
        <script src="js/jquery.ajax_queue.js" type="text/javascript" language="javascript" charset="UTF-8"></script>
        <script src="js/jquery.bgiframe.min.js" type="text/javascript" language="javascript" charset="UTF-8"></script>
        <script src="js/jquery.autocomplete.js" type="text/javascript" language="javascript" charset="UTF-8"></script>
        <script src="js/jquery.validate.min.js" type="text/javascript" language="javascript" charset="UTF-8"></script>
        <script src="js/jquery.jkey-1.1.js" type="text/javascript" language="javascript" charset="UTF-8"></script>
        <script src="js/thickbox.js" type="text/javascript" language="javascript" charset="UTF-8"></script>
        <script src="js/common.js" type="text/javascript" language="javascript" charset="UTF-8"></script>
        <script src="js/manage_tables.js" type="text/javascript" language="javascript" charset="UTF-8"></script>
        <script src="js/datepicker.js" type="text/javascript" language="javascript" charset="UTF-8"></script>
        <link rel="stylesheet" media="screen" type="text/css" href="css/datepicker.css" />
        <link href='css/autocomplete.css'  rel='stylesheet' type='text/css'>
        <style type="text/css">
            .barra {
                border-bottom-style: solid;
                border-bottom-color: #000;
                border-bottom-width: 1px;
            }
            .caja {
                border: 1px solid #000;
            }
            .cajafantasma {
                border: 0px solid #FFF;
            }
            .separador {
                height: 26px;
            }
            .separador2 {
                height: 26px;
            }
            .separador3 {
                height: 3px;
            }
        </style>

        <style type="text/css">
            html {
                overflow: auto;
            }
        </style>

    </head>
<body style="background-color:white;">
<?php
if (isset($error_message))
{
    echo '<h1 style="text-align: center;">'.$error_message.'</h1>';
    exit;
}
?>
    <style>
        @media print {
            body *, #receipt_wrapper .hide {
                visibility:hidden;
            }
            #receipt_wrapper, #receipt_wrapper * {
                visibility:visible;
            }
            #receipt_wrapper {
                position:absolute;
                left:0;
                top:0;
            }
        }
    </style>
    <script type="text/javascript">

        $(document).ready(function() {

            $("#imprimir").click(function(){
                window.print();
                $("#imprimir").show();
            });
        });
    </script>

    <div class="btn btn-info" id="imprimir">Imprimir recibo</div>
    <a href="?a=caja" class="btn btn-info" id="volver_caja">Volver a la caja</a>
    <div id="receipt_wrapper">
        <div id="receipt_header">
            <div id="company_name"><?php echo $company; //$this->config->item('company'); ?></div>
            <div id="company_address"><?php echo $rfc;  ?></div>
            <div id="company_address"><?php echo nl2br($direccion);//nl2br($this->config->item('address')); ?></div>
            <div id="sale_receipt"><?php echo ($is_suspended=="true")?"Recibo de Anticipo":$receipt_title; ?></div>
            <div id="sale_time"><?php echo $transaction_time ?></div>
            <div id="sale_time"><b><?php echo $sale_id ?></b></div>
        </div>
        <div id="receipt_general_info">
            <div id="sucursal"><b>Ubicaci&oacute;n:</b> <?php echo $sucursal; ?> - - <b>Tel&eacute;fono:</b> <?php echo $sucursal_tel; ?></div>
            <div id="sucursal"><b>Direcci&oacute;n:</b> <?php echo $sucursal_dir; ?></div>
            <?php if(isset($customer))
            {
                ?>
                <div id="customer"><b>Paciente:</b> <?php echo $customer; ?></div>
            <?php
            }
            ?>
            <?php /*<div id="sale_id"><?php echo $this->lang->line('sales_id').": ".$sale_id; ?></div> */ ?>
            <div id="employee"><b>Recepci&oacute;n:</b> <?php echo $employee; ?></div>
            <div id="doctor"><b>Atendi&oacute;:</b> <?php echo $doctor; ?></div>
        </div>

        <table id="receipt_items">
            <tr>
                <?php /*<th style="width:25%;"><?php echo $this->lang->line('sales_item_number'); ?></th>*/?>
                <th style="width:40%;"><?php echo "Concepto";//echo $this->lang->line('items_item'); ?></th>
                <th style="width:20%;">Precio</th>
                <th style="width:10%;text-align:center;">Cant.</th>
                <th style="width:10%;text-align:center;">Desc.</th>
                <th style="width:20%;text-align:right;">Total</th>
            </tr>
            <?php
            foreach(array_reverse($cart, true) as $line=>$item)
            {
                ?>
                <tr>
                    <?php /*<td><?php echo $item['item_number']; ?></td>*/?>
                    <td><span class='long_name'><?php echo $item['name']; ?></span><span class='short_name'><?php echo character_limiter($item['name'],500); ?></span></td>
                    <td><?php echo to_currency($item['price']); ?></td>
                    <td style='text-align:center;'><?php echo $item['quantity']; ?></td>
                    <td style='text-align:center;'><?php echo $item['discount']; ?>%</td>
                    <td style='text-align:right;'><?php echo to_currency($item['price']*$item['quantity']-$item['price']*$item['quantity']*$item['discount']/100); ?></td>
                </tr>

                <tr>
                    <td colspan="2" align="center"><?php //echo $item['description']; ?></td>
                    <td colspan="2" ><?php //echo $item['serialnumber']; ?></td>
                    <td colspan="2"><?php echo '&nbsp;'; ?></td>
                </tr>

            <?php
            }
            ?>
            <tr>
                <td colspan="4" style='text-align:right;border-top:2px solid #000000;'>Subtotal</td>
                <td colspan="2" style='text-align:right;border-top:2px solid #000000;'><?php echo to_currency($subtotal); ?></td>
            </tr>

            <?php foreach($taxes as $name=>$value) { ?>
                <tr>
                    <td colspan="4" style='text-align:right;'><?php echo $name; ?>:</td>
                    <td colspan="2" style='text-align:right;'><?php echo to_currency($value); ?></td>
                </tr>
            <?php }; ?>

            <tr>
                <td colspan="4" style='text-align:right;'>Total</td>
                <td colspan="2" style='text-align:right'><?php echo to_currency($total); ?></td>
            </tr>

            <tr><td colspan="6">&nbsp;</td></tr>

            <?php
            foreach($payments as $payment_id=>$payment)
            { ?>
                <tr>
                    <td colspan="2" style="text-align:right;">Forma de Pago 	</td>
                    <td colspan="2" style="text-align:right;"><?php $splitpayment=explode(':',$payment['payment_type']); echo $splitpayment[0]; ?> </td>
                    <td colspan="2" style="text-align:right"><?php echo to_currency( $payment['payment_amount'] * -1 ); ?>  </td>
                </tr>
            <?php
            }
            ?>
            <?php
            foreach($payments_anticipos as $payment_id=>$payment)
            {
                ?>
                <tr>
                    <td colspan="2" style="text-align:right;"><?php echo $payment['fecha']; ?></td>
                    <td colspan="2" style="text-align:right;"><?php echo $payment['payment_type']; ?></td>
                    <td  colspan="2" style="text-align:right"><?php echo to_currency( $payment['payment_amount'] * -1  ); ?></td>
                </tr>
            <?php
            }
            ?>
            <tr><td colspan="6">&nbsp;</td></tr>

            <tr>
                <td colspan="4" style='text-align:right;'><?php echo ($is_suspended=="true")?"Pendiente de pagar:":'Cambio'; ?></td>
                <td colspan="2" style='text-align:right'><?php echo  ($is_suspended=="true")?substr($amount_change,1):$amount_change; ?></td>
            </tr>

        </table>
        <?php /*
	<div id="sale_return_policy">
	<?php echo nl2br($this->config->item('return_policy')); ?>
	</div>
	<div id='barcode'>
	<?php echo "<img src='index.php/barcode?barcode=$sale_id&text=$sale_id&width=250&height=50' />"; ?>
	</div>*/ ?>
    </div>
