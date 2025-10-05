<?php
$permiso_num++;
$tx_permisos.='
    <tr class="centrados">
    <td>Administracción</td>
    <td align="left">
    '.(permisos('ProDP',$permisos)?'Datos principales<br>':'').'
    '.(permisos('ProSE',$permisos)?'Servicios<br>':'').'
    '.(permisos('ProMA',$permisos)?'Materiales<br>':'').'
    '.(permisos('ProCM',$permisos)?'Categoria Materiales<br>':'').'
    '.(permisos('ProZO',$permisos)?'Zonas<br>':'').'
    '.(permisos('ProES',$permisos)?'Especialidades<br>':'').'
    '.(permisos('ProPE',$permisos)?'Personal<br>':'').'
    '.(permisos('ProCO',$permisos)?'Comiciones<br>':'').'
    '.(permisos('ProSU',$permisos)?'Sucursales<br>':'').'
    </td>
    </tr>
    <tr class="centrados">
    <td>Reportes</td>
    <td align="left">
    '.(permisos('ProR100',$permisos)?'Corte diario<br>':'').'
    '.(permisos('ProR110',$permisos)?'General<br>':'').'
    '.(permisos('ProR120',$permisos)?'General por sucursal<br>':'').'
    '.(permisos('ProR130',$permisos)?'Servicios General<br>':'').'
    '.(permisos('ProR190',$permisos)?'Por descuento<br>':'').'
    '.(permisos('ProR140',$permisos)?'Servicios Doctores<br>':'').'
    '.(permisos('ProR150',$permisos)?'Servicios Pacientes<br>':'').'
    '.(permisos('ProR160',$permisos)?'Detalle<br>':'').'
    '.(permisos('ProR160',$permisos)?'Permisos de edicción y cancelación de POS.<br>':'').'
    '.(permisos('ProR170',$permisos)?'Cancelados<br>':'').'
    '.(permisos('ProR180',$permisos)?'Pivot A<br>':'').'
    '.(permisos('ProR180',$permisos)?'Pivot B<br>':'').'
    </td>
    </tr>
';

?>
