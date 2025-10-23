<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 4/3/15
 * Time: 10:18 PM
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

    <script src='js/jquery.autocomplete.js' type="text/javascript" charset="utf-8"></script>
    <script type="application/javascript">
        function actualizar(numero){
            $('#infodoctor' + numero).html("&nbsp;");
            $('#infodoctor' + numero).show();
            $('#infodoctor' + numero).addClass('load');
            $.post("/detalle.php?id=0", {registro: numero}, function(data){

                if(data.length >0) {
                    $('#infodoctor' + numero).fadeIn();
                    $('#infodoctor' + numero).html(data);
                    $('#infodoctor' + numero).removeClass('load');
                }
            });
        }



    </script>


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
<div id="content_area_wrapper">
<div id="content_area">
<div class="miconsulnav">
    <ul><li style="visibility:hidden;height:26px;">&nbsp;</li></ul>
</div>



<?php
if(isset($error))
{
    echo "<div class='error_message'>".$error."</div>";
}

if (isset($success))
{
    echo "<div class='success_message'>".$success."</div>";
}
?>
<div id="register_wrapper">
    <div id="show_suspended_sales_button">
        <?php echo anchor("caja.php?a=anticipo&width:755",
            "<div class='btn btn-primary'>".('Ventas con Anticipo')."</div>",
            array('class'=>'thickbox none','title'=>('Ventas con Anticipo')));
        ?>
    </div>
    </form>
    <?php echo form_open("caja.php?a=add",array('id'=>'add_item_form')); ?>
    <label id="item_label" for="item">

        <?php
        if($mode=='sale')
        {
            echo ('Encontrar servicio');
        }
        else
        {
            echo ('Encontrar servicio');
        }
        ?>
    </label>
    <?php echo form_input(array('name'=>'item','id'=>'item','size'=>'40','style'=>($_SESSION['sucursal']!=-1?'display:':'display:none;')));?>
    <div id="new_item_button_register" ></div>
    </form>
    <table id="register">
        <thead>
        <tr>
            <th style="width:41%;">Nombre del Servicio</th>
            <th style="width:11%;">Precio</th>
            <th style="width:11%;">Cant.</th>
            <th style="width:11%;">Desc %</th>
            <th style="width:15%;">Total</th>
            <th style="width:11%;">Borrar</th>
        </tr>
        </thead>
        <tbody id="cart_contents">
        <?php
        if(count($cart)==0)
        {
            ?>
            <tr><td colspan='8'>
                    <div class='warning_message' style='padding:7px;'>No hay servicios en el carrito</div>
            </tr></tr>
        <?php
        }
        else
        {


            foreach(array_reverse($cart, true) as $line=>$item)
            {
                $cur_item_info = get_info_item($item['item_id']);
                echo form_open("caja.php?a=edit_item&item=$line");
                ?>
                <tr>

                    <td style="align:center;"><?php echo $item['name']; ?></td>
                    <?php if ($items_module_allowed)
                    {
                        ?>
                        <td><?php echo form_input(array('name'=>'price','value'=>$item['price'],'size'=>'6', 'readonly' => 'readonly'));?></td>
                    <?php
                    }
                    else
                    {
                        ?>
                        <td><?php echo $item['price']; ?>
                            <?php echo form_hidden('materiales',$item['materiales']);?>
                            <?php echo form_hidden('price',$item['price']); ?>
                        </td>
                    <?php
                    }
                    ?>
                    <td>
                        <?php
                        if($item['is_serialized']==1)
                        {
                            echo $item['quantity'];
                            echo form_hidden('quantity',$item['quantity']);
                        }
                        else
                        {
                            echo form_input(array('name'=>'quantity','value'=>$item['quantity'],'size'=>'2'))."<br>";
                            echo form_submit("edit_item", "Modif. cant.","class='btn btn-primary btn-mini'");
                        }
                        ?>
                    </td>

                    <td><?php echo form_input(array('name'=>'discount','value'=>$item['discount'],'size'=>'3'))."<br>";
                        echo form_submit("edit_item", "Modif. cant.","class='btn btn-primary btn-mini'");?></td>
                    <td><?php echo to_currency($item['price']*$item['quantity']-$item['price']*$item['quantity']*$item['discount']/100); ?></td>
                    <td><?php echo anchor("caja.php?a=delete_item&item=$line",'[Borrar]');?></td>
                </tr>

                <?php
                if(sin_uso==1){
                    ?>
                    <tr>
                        <td style="color:#2F4F4F";><?php echo ('sales_description_abbrv').':';?></td>
                        <td colspan=2 style="text-align:left;">

                            <?php
                            if($item['allow_alt_description']==1)
                            {
                                echo form_input(array('name'=>'description','value'=>$item['description'],'size'=>'20'));
                            }
                            else
                            {
                                if ($item['description']!='')
                                {
                                    echo $item['description'];
                                    echo form_hidden('description',$item['description']);
                                }
                                else
                                {
                                    echo 'N/A';
                                    echo form_hidden('description','');
                                }
                            }
                            ?>
                        </td>
                        <td>&nbsp;</td>
                        <td style="color:#2F4F4F";>
                        <?php
                        if($item['is_serialized']==1)
                        {
                            echo ('sales_serial').':';
                        }
                        ?>
                        </td>
                        <td colspan=3 style="text-align:left;">
                            <?php
                            if($item['is_serialized']==1)
                            {
                                echo form_input(array('name'=>'serialnumber','value'=>$item['serialnumber'],'size'=>'20'));
                            }
                            else
                            {
                                echo form_hidden('serialnumber', '');
                            }
                            ?>
                        </td>


                    </tr>
                <?php
                }
                ?>
                <tr style="height:3px">
                    <td colspan=8 style="background-color:white"> </td>
                </tr>
                </form>
            <?php
            }
        }
        ?>
        </tbody>
    </table>
</div>


<div id="overall_sale">
<?php
if(isset($customer))
{
    echo '<div style="width:100px">Paciente: </div><b>'.$customer. '-</b>&nbsp;';
    echo anchor("caja.php?a=remove_customer",'[Quitar paciente]<br />');
}
else
{
    echo form_open("caja.php?a=select_customer",array('id'=>'select_customer_form')); ?>
    <label id="customer_label" for="customer"><span style="width: 150px;">Seleccionar Paciente</span></label>
    <?php echo form_input(array('name'=>'customer','id'=>'customer','size'=>'30','value'=>"Escribe el nombre del paciente"));?>
    </form>
    <div style="margin-top:5px;text-align:center;">

        <h3 style="margin: 5px 0 5px 0">O</h3>
        <?php echo anchor("paciente.php?width=450",
            "<div class='btn btn-info' style='margin:0 auto;'><span>Nuevo paciente</span></div>",
            array('class'=>'thickbox none','title'=>('Nuevo paciente')));
        ?>
    </div>


    <div class="clearfix">&nbsp;</div>
<?php
}
?>

<?php
if(isset($employee))
{
    echo '<div style="width:100px">Dr. que atendi&oacute;: </div><b>'.$employee. '</b>&nbsp;';
    echo anchor("caja.php?a=remove_employee",'[Quitar doctor]<br />');
    if(isset($sucursal))
    {
        echo '<div style="width:100px">Sucursal: </div><b>'.$sucursal. '</b>&nbsp;';
        echo anchor("caja.php?a=remove_sucursal",'[Quitar sucursal]<br />');
    }else{
        echo form_open("caja.php?a=select_sucursal",array('id'=>'select_sucursal_form')); ?>
        <label id="sucursal_label" for="sucursal"><span style="width: 100px;">Ubicaci&oacute;n </span></label>
        <?php echo form_input(array('name'=>'sucursal','id'=>'sucursal','size'=>'30','value'=>'Escribe el nombre de la ubicaci�n'));?>
        </form><?php
    }
}
else
{
    echo form_open("caja.php?a=select_employee",array('id'=>'select_employee_form')); ?>
    <label id="employee_label" for="employee"><span style="width: 100px;">Dr. que atendi&oacute; </span></label>
    <?php echo form_input(array('name'=>'employee','id'=>'employee','size'=>'30','value'=>'Escribe el nombre del doctor'));?>
    </form>


    <div class="clearfix">&nbsp;</div>
<?php
}

if(isset($referido_nombre)){
    echo '<div style="width:100px">Referido: </div><b>'.$referido_nombre. '</b>&nbsp;';
    echo anchor("caja.php?a=remove_referido",'[Quitar Referido]<br />');
}else{
    echo '<a href="javascript:sw_referido();">Agregar referido</a>';
    echo form_open("caja.php?a=select_referido",array('id'=>'select_referido_form', 'style'=>'display:none;')); ?>
    <label id="employee_label" for="employee"><span style="width: 100px;">Referido: </span></label>
    <?php echo form_input(array('name'=>'referido','id'=>'referido','size'=>'30','value'=>'Escribe el nombre de la persona de referencia'));?>
    </form>


    <div class="clearfix">&nbsp;</div>
<?php
}
?>
<div id='sale_details'>
    <div class="float_left" style="width:55%;">Sub Total:</div>
    <div class="float_left" style="width:45%;font-weight:bold;"><?php echo to_currency($subtotal); ?></div>

    <?php foreach($taxes as $name=>$value) { ?>
        <div class="float_left" style='width:55%;'><?php echo $name; ?>:</div>
        <div class="float_left" style="width:45%;font-weight:bold;"><?php echo to_currency($value); ?></div>
    <?php }; ?>

    <div class="float_left" style='width:55%;'>Total:</div>
    <div class="float_left" style="width:45%;font-weight:bold;"><?php echo to_currency($total); ?></div>
</div>




<?php
// Only show this part if there are Items already in the sale.
if(count($cart) > 0)
{
    ?>

    <div id="Cancel_sale">
        <?php echo form_open("caja.php?a=cancel_sale",array('id'=>'cancel_sale_form')); ?>
        <div class='btn btn-danger' id='cancel_sale_button' style='margin-top:5px;'>
            <span>Cancelar Venta</span>
        </div>
        </form>
    </div>
    <div class="clearfix" style="margin-bottom:1px;">&nbsp;</div>
    <?php
    // Only show this part if there is at least one payment entered.
    if(count($payments) > 0)
    {
        ?>
        <div id="finish_sale">
            <?php echo form_open("caja.php?a=complete",array('id'=>'finish_sale_form')); ?>
            <label id="comment_label" for="comment">Comentarios:</label>
            <?php echo form_textarea(array('name'=>'comment', 'id' => 'comment', 'value'=>$comment,'rows'=>'4','cols'=>'23'));?>
            <br /><br />

            <?php

            if(!empty($customer_email))
            {
                echo ('Enviar por email'). ': '. form_checkbox(array(
                        'name'        => 'email_receipt',
                        'id'          => 'email_receipt',
                        'value'       => '1',
                        'checked'     => (boolean)$email_receipt,
                    )).'<br />('.$customer_email.')<br />';
            }


            if ($payments_cover_total)
            {
                if(isset($customer)&& isset($employee) && isset($sucursal_id)){
                    if($customer_id <=0 || $dr_id<=0 || $sucursal_id <=0){
                        echo "Revise paciente, empleado y/o sucursal ";
                    } else {
                        echo "<div class='btn btn-primary' id='finish_sale_button' style='float:left;margin-top:5px;'><span>Completar venta</span></div>";
                    }

                } else{
                    echo "Revise paciente, empleado y/o sucursal";
                }


            }


            if(isset($customer) && isset($employee) && isset($sucursal)){
                if($customer_id <=0 || $dr_id<=0 || $sucursal_id <=0){
                    // nada
                } else {
                    echo "<div class='btn btn-info' id='suspend_sale_button' style='float:right;margin-top:5px;'><span>Anticipo</span></div>";
                }

            }

            echo form_hidden("suspended_sale_id",$_SESSION["suspended_sale_id"]);
            ?>
        </div>
        </form>
    <?php
    }
    ?>



    <table width="100%"><tr>
            <td style="width:55%; "><div class="float_left">Total de pago:</div></td>
            <td style="width:45%; text-align:right;"><div class="float_left" style="text-align:right;font-weight:bold;"><?php echo to_currency($payments_total); ?></div></td>
        </tr>
        <tr>
            <td style="width:55%; "><div class="float_left" >Pendiente de pago:</div></td>
            <td style="width:45%; text-align:right; "><div class="float_left" style="text-align:right;font-weight:bold;"><?php echo to_currency($amount_due); ?></div></td>
        </tr></table>

    <div id="Payment_Types" >

        <div style="height:100px;">

            <?php echo form_open("caja.php?a=add_payment",array('id'=>'add_payment_form')); ?>
            <table width="100%">
                <tr>
                    <td>
                        <?php echo ('Forma de Pago').':   ';?>
                    </td>
                    <td>
                            <?php echo form_dropdown( 'payment_type', $payment_options, array(), 'id="payment_types"' );?>
                    </td>
                </tr>
                <tr>
                    <td>
                        <span id="amount_tendered_label"><?php echo ( 'Cantidad Recibida' ).': '; ?></span>
                    </td>
                    <td>
                        <?php echo form_input( array( 'name'=>'amount_tendered', 'id'=>'amount_tendered', 'value'=>to_currency_no_money($amount_due), 'size'=>'10' ) );	?>
                    </td>
                </tr>
            </table>
            <div class='btn btn-info' id='add_payment_button' style='float:left;margin-top:5px;'>
                <span>Agregar Pago </span>
            </div>
        </div>
        </form>

        <?php
        // Only show this part if there is at least one payment entered.
        if(count($payments) > 0)
        {
            ?>
            <table id="register">
                <thead>
                <tr>
                    <th style="width:11%;">Borrar</th>
                    <th style="width:60%;">Forma de pago</th>
                    <th style="width:18%;">Cantidad</th>


                </tr>
                </thead>
                <tbody id="payment_contents">
                <?php
                foreach($payments as $payment_id=>$payment)
                {
                    echo form_open("caja.php?a=edit_payment&item=$payment_id",array('id'=>'edit_payment_form'.$payment_id));
                    ?>
                    <tr>
                        <td><?php echo anchor( "caja.php?a=delete_payment&item=$payment_id", '[Eliminar]' ); ?></td>

                        <td><?php echo $payment['payment_type']; ?></td>
                        <td style="text-align:right;"><?php echo to_currency( $payment['payment_amount'] ); ?></td>


                    </tr>
                    </form>
                <?php
                }
                ?>
                </tbody>
            </table>
            <br />
        <?php
        }
        if(count($payments_anticipos) > 0)
        {
            ?>
            <table id="register">
                <thead>
                <tr>
                    <th style="width:11%;">Fecha</th>
                    <th style="width:60%;">Forma de pago</th>
                    <th style="width:18%;">Cantidad</th>


                </tr>
                </thead>
                <tbody id="payment_contents">
                <?php
                foreach($payments_anticipos as $payment_id=>$payment)
                {
                    ?>
                    <tr>
                        <td><?php echo $payment['fecha']; ?></td>
                        <td><?php echo $payment['payment_type']; ?></td>
                        <td style="text-align:right;"><?php echo to_currency( $payment['payment_amount'] ); ?></td>
                    </tr>
                <?php
                }
                ?>
                </tbody>
            </table>
            <br />
        <?php
        }
        ?>



    </div>

<?php
}
?>
</div>
<div class="clearfix" style="margin-bottom:30px;">&nbsp;</div>



<script type="text/javascript" language="javascript">
    $(document).ready(function()
    {
        $("#item").autocomplete('sales.php?a=item_search',
            {
                minChars:2,
                max:100,
                selectFirst: false,
                delay:10,
                formatItem: function(row) {
                    return row[1];
                }
            });

        $("#item").result(function(event, data, formatted)
        {
            $("#add_item_form").submit();
        });

        $('#item').focus();

        $('#item').blur(function()
        {
            $(this).attr('value',"Empieza a escribir el nombre del servicio");
        });

        $('#item,#customer,#employee,#sucursal,#referido').click(function()
        {
            $(this).attr('value','');
        });
        $("#customer").autocomplete('sales.php?a=customer_search',
            {
                minChars:3,
                delay:10,
                max:100,
                formatItem: function(row) {
                    return row[1];
                }
            });

        $("#customer").result(function(event, data, formatted)
        {
            $("#select_customer_form").submit();
        });

        $('#customer').blur(function()
        {
            $(this).attr('value',"Escribe el nombre del paciente<?php //echo ('sales_start_typing_customer_name'); ?>");
        });





        $("#referido").autocomplete('sales.php?a=referido_search',
            {
                minChars:3,
                delay:10,
                max:100,
                formatItem: function(row) {
                    return row[1];
                }
            });

        $("#referido").result(function(event, data, formatted)
        {
            $("#select_referido_form").submit();
        });
        $('#referido').blur(function()
        {
            $(this).attr('value',"Escribe el nombre del referido<?php //echo ('sales_start_typing_customer_name'); ?>");
        });

        $("#employee").autocomplete('sales.php?a=employee_search',
            {
                minChars:2,
                delay:10,
                max:100,
                formatItem: function(row) {
                    return row[1];
                }
            });
        $("#employee").result(function(event, data, formatted)
        {
            $("#select_employee_form").submit();
        });

        $('#employee').blur(function()
        {
            $(this).attr('value',"Escribe el nombre del doctor");
        });

        $("#sucursal").autocomplete('sales.php?a=sucursal_search',
            {
                minChars:0,
                delay:10,
                max:100,
                formatItem: function(row) {
                    return row[1];
                }
            });
        $("#sucursal").result(function(event, data, formatted)
        {
            $("#select_sucursal_form").submit();

        });

        $('#sucursal').blur(function()
        {
            $(this).attr('value',"Escribe el nombre de la sucursal");
        });

        $('#comment').change(function()
        {
            $.post('sales.php?a=set_comment");?>', {comment: $('#comment').val()});
        });

        $('#email_receipt').change(function()
        {
            $.post('sales.php?a=set_email_receipt");?>', {email_receipt: $('#email_receipt').is(':checked') ? '1' : '0'});
        });


        $("#finish_sale_button").click(function()
        {
            <?php if (isset($customer)&&isset($employee)&&isset($sucursal)){ ?>
            if (confirm('�Est�s seguro(a) de querer asignar como  venta?'))
            {
                $('#finish_sale_form').submit();

            }
            <?php } else { ?>
            alert('Paciente, Doctor y Sucursal deben ser asignadas.');
            <?php
            if (!isset($sucursal)){
                echo "$('#sucursal').focus();";
            }
            if (!isset($employee)){
                echo "$('#employee').focus();";
            }
            if (!isset($customer)){
                echo "$('#customer').focus();";
            }
            }?>
        });

        $("#suspend_sale_button").click(function()
        {
            if (confirm('�Est�s seguro(a) de querer asignar como anticipo esta venta?'))
            {
                $('#finish_sale_form').attr('action', 'caja.php?a=suspend');
                $('#finish_sale_form').submit();
            }
        });

        $("#cancel_sale_button").click(function()
        {
            if (confirm('�Est�s seguro(a) de querer limpiar esta venta? Todos los servicios ser�n limpiados.'))
            {
                $('#cancel_sale_form').submit();
            }
        });

        $("#add_payment_button").click(function()
        {
            $('#add_payment_form').submit();
        });

        $("#payment_types").change(checkPaymentTypeGiftcard).ready(checkPaymentTypeGiftcard)
    });

    function sw_referido(){

        <?php
         if(isset($referido)){
        ?>
        if (confirm('�Se va eliminar el referido?'))
        {
            location.href = "caja.php?a=remove_referido";
        }
        <?php
        } else {
         echo "$('#select_referido_form').show();";
        }
        ?>

    }

    function post_item_form_submit(response)
    {
        if(response.success)
        {
            $("#item").attr("value",response.item_id);
            $("#add_item_form").submit();
        }
    }

    function post_person_form_submit(response)
    {
        if(response.success)
        {
            $("#customer").attr("value",response.person_id);
            $("#select_customer_form").submit();
        }
    }
    // para liga con conincidencia
    // alfonso
    function coincidencia_form_submit(response)
    {
        if(response.success)
        {
            $("#customer").attr("value",response.person_id);
            $("#select_customer_form").submit();
        }
    }



    function checkPaymentTypeGiftcard()
    {
        if ($("#payment_types").val() == "<?php echo ('sales_giftcard'); ?>")
        {
            $("#amount_tendered_label").html("<?php echo ('sales_giftcard_number'); ?>");
            $("#amount_tendered").val('');
            $("#amount_tendered").focus();
        }
        else
        {
            $("#amount_tendered_label").html("<?php echo ('Cantidad Recibida'); ?>");
        }
    }

</script>
