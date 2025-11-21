<?php 
    $this->load->view("partial/header");
?>

<table cellspacing="0" cellpadding="0" class="report">
  <col width="164" />
  <col width="80" />
  <col width="91" />
  <col width="80"/>
  <tr>
    <td colspan="6" align="center">Reporte de Corte de Caja 2</td>
  </tr>
  <tr>
    <td colspan="6" align="center"><?php echo $title ?></td>
  </tr>
  <tr>
    <td colspan="6" align="center"><?php echo $subtitle ?></td>
  </tr>
  <tr>
    <td colspan="6">&nbsp;</td>
  </tr>
  <tr>
    <td width="164"></td>
    <td width="80"></td>
    <td width="90"></td>
    <td width="160"></td>
    <td width="80"></td>
    <td width="80"></td>
  </tr>
  <tr>
    <td colspan="3" align="center"><strong>Ingresos</strong></td>
    <td colspan="3" align="center"><strong>Egresos</strong></td>
  </tr>
  <tr class="caja">
    <td colspan="3" class="caja">
    <table class="tablesorter " width="95%">
        <tbody>
            <?php
            foreach ($pagos as $row)
        {
            echo "<tr> 
            <td with='60%'>".$row->nombre_opcion."</td>
            <td align='right'>".(isset($datos_pago[$row->id])?to_currency($datos_pago[$row->id]):"&nbsp;")."</td>
            </tr>
            ";
        }
?>            
        </tbody>
    </table>
    </td>
    <td colspan="3" class="caja" style="vertical-align: top;">
    <table class="tablesorter "  width="95%">
        <tbody>
        <tr>
        <td>Nombre</td>
        <td>Servicios</td>
        <td>Materiales</td>
        <td>Total</td>
        </tr>
            <?php
            $t_servicios=0;
            $t_materiales=0;
            foreach ($comisiones as $row)
        {
            echo "<tr> 
            <td with='60%'>".$row->nombre."</td>
            <td align='right'>".to_currency($row->servicio)."</td>
            <td align='right'>".to_currency($row->materiales)."</td>
            <td align='right'>".to_currency($row->servicio+$row->materiales)."</td>
            </tr>
            ";
            $t_servicios+=$row->servicio;
            $t_materiales+=$row->materiales;
        }
        if($t_servicios>0 || $t_materiales>0 ){
            echo "<tr> 
            <td with='60%'>Total</td>
            <td align='right'>".to_currency($t_servicios)."</td>
            <td align='right'>".to_currency($t_materiales)."</td>
            <td align='right'>".to_currency($t_servicios+$t_materiales)."</td>
            </tr>
            ";
            
            
        }
        
        $t_egresos =$t_servicios+   $t_materiales;
?>            
        </tbody>
    </table>
    
    </td>
  </tr>

  <tr>
    <td colspan="6">&nbsp;</td>
  </tr>

  <tr>
    <td colspan="3" align="center">Anticipos(No se reporta en ingresos)</td>
    <td colspan="3">&nbsp;</td>
</tr>
  <tr>
    <td colspan="3" rowspan="8" class="caja" style="vertical-align: top;">
    
    <table class="tablesorter report"  width="95%">
        <tbody>
        <tr>
        <td>Recibo</td>
        <td>Paciente</td>
        </tr>
            <?php
            foreach ($datos_anticipos as $row)
        {
            echo "<tr> 
            <td with='30%'>".$row->sale_id."</td>
            <td with='70%'>".$row->nombre."</td>
            </tr>
            ";
        }
 ?>            
        </tbody>
    </table>
    
    
    
    </td>
    <td align="right" >Total de Ingreso</td>
    <td  align="right" colspan="2"><b><?php echo to_currency($ingreso); ?></b></td>
  </tr>
<tr>
    <td align="right" >Total de Egresos</td>
    <td align="right" colspan="2"><b><?php echo to_currency($t_egresos); ?></b></td>
  </tr>
<tr>
    <td align="right" class="separador">Faltante Identificado</td>
    <td colspan="2" class="barra">&nbsp;</td>
  </tr>

  <tr>
    <td align="right" class="separador">Sobrante Identificado</td>
    <td colspan="2" class="barra">&nbsp;</td>
  </tr>
  <tr>
    <td align="right" class="separador">Faltantes No Identificados</td>
    <td colspan="2" class="barra">&nbsp;</td>
  </tr>
  <tr>
    <td align="right" class="separador">Sobrantes No   Identificados</td>
    <td colspan="2" class="barra">&nbsp;</td>
  </tr>
  <tr  class="cajafantasma">
    <td align="right" class="separador">Total de Deposito</td>
    <td colspan="2" class="barra">&nbsp;</td>
  </tr>

  <tr>
    <td colspan="3" class="cajafantasma">&nbsp;</td>
  </tr>
  <tr>
    <td colspan="3"  class="cajafantasma">&nbsp;</td>
  </tr>
  <tr>
    <td colspan="6" align="center">
<table width="90%" border="0" cellpadding="2"  cellspacing="2">
  <tr class="separador2">
    <td width="31%">Total de ingreso en caja</td>
    <td width="5%">&nbsp;</td>
    <td width="19%" class="caja">&nbsp;</td>
    <td width="40%">&nbsp;</td>
    <td width="5%">&nbsp;</td>
  </tr>
  <tr class="separador2">
    <td colspan="5" class="caja">&nbsp;</td>
  </tr>
  <tr class="separador3">
    <td colspan="5" >&nbsp;</td>
  </tr>
  <tr class="separador2">
    <td>Total de efectivo depositado</td>
    <td>&nbsp;</td>
    <td class="caja">&nbsp;</td>
    <td>&nbsp;</td>   
    <td>&nbsp;</td>
  </tr>
  <tr class="separador2">
    <td colspan="5" class="caja">&nbsp;</td>
  </tr>
</table>
    
    
    </td>
  </tr>
  <tr>
    <td colspan="6">&nbsp;</td>
  </tr>
  <tr>
    <td colspan="6">&nbsp;</td>
  </tr>
  <tr>
    <td colspan="3" align="center">
  <table width="200" height="105" border="0">
  <tr>
    <td align="center">Responsable</td>
  </tr>
  <tr>
    <td height="53" class="barra">&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
</table>
  
    
    </td>
    <td colspan="3" align="center">
    <table width="200" height="105" border="0">
      <tr>
        <td align="center">Supervisor</td>
      </tr>
      <tr>
        <td height="53" class="barra">&nbsp;</td>
      </tr>
      <tr>
        <td>&nbsp;</td>
      </tr>
    </table>

    
    
    </td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
  </tr>
</table>

