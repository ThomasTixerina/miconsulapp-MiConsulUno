<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 4/5/15
 * Time: 11:23 PM
 */

header('Content-Type: text/html; charset=iso-8859-1');
?>
<table id="suspended_sales_table">
    <tr>
        <th>Fecha</th>
        <th>Paciente</th>
        <th>Atendi�</th>
        <th>Ubicaci�n</th>
        <th>Comentarios</th>
        <th>Sumar Anticipo</th>
    </tr>
    <?php
    //foreach ($suspended_sales as $suspended_sale)
    $query = mysqli_query("select * from ospos_sales_suspended where practica_id='$practica_id' and pos_cierre is null");
    while($suspended_sale = mysql_fetch_array($query))
    {
        ?>
        <tr>
            <?php /*<td><?php echo $suspended_sale['sale_id'];?></td> */?>
            <td><?php echo date('m/d/Y',strtotime($suspended_sale['sale_time']));?></td>
            <td>
                <?php
                if (isset($suspended_sale['customer_id'])){
                    $customer =get_customer_info($suspended_sale['customer_id']);
                    echo $customer->nombre. ' '. $customer->apellidop;
                }else{
                    ?><i>N/D</i><?php
                }
                ?>
            </td>
            <td>
                <?php
                if (isset($suspended_sale['dr_id'])){
                    $doctor = get_employee_info($suspended_sale['dr_id']);
                    echo $doctor->first_name. ' '. $doctor->last_name;
                }else{
                    ?><i>N/D</i><?php
                }
                ?>
            </td>
            <td>
                <?php
                if (isset($suspended_sale['sucursal_id'])){
                    $sucursal =get_info_sucursal($suspended_sale['sucursal_id']);
                    echo $sucursal->nombre;
                }else{
                    ?><i>N/D</i><?php
                }
                ?>
            </td>
            <td><?php echo $suspended_sale['comment'];?></td>
            <td>
                <?php
                echo form_open('caja.php?a=unsuspend');
                echo form_hidden('suspended_sale_id', $suspended_sale['sale_id']);
                ?>
                <input type="submit" name="submit" value="Sumar Anticipo" id="submit" class="btn btn-primary float_right"></td>
            </form>
        </tr>
    <?php
    }

    ?>

</table>