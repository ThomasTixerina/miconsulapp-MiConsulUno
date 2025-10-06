<?php
$permiso_num++;
$tx_permisos.='
    <tr class="centrados">
    <td>Administracción</td>
    <td align="left">
    <input type="checkbox" name="subpermiso[]" id="subpermiso[]"  value="ProDP" '.(permisos('ProDP',$permisos)?'checked="1"':'').'>Datos principales<br>
    <input type="checkbox" name="subpermiso[]" id="subpermiso[]"  value="ProSE" '.(permisos('ProSE',$permisos)?'checked="1"':'').'>Servicios<br>
    <input type="checkbox" name="subpermiso[]" id="subpermiso[]"  value="ProMA" '.(permisos('ProMA',$permisos)?'checked="1"':'').'>Materiales<br>
    <input type="checkbox" name="subpermiso[]" id="subpermiso[]"  value="ProCM" '.(permisos('ProCM',$permisos)?'checked="1"':'').'>Categoria Materiales<br>
    <input type="checkbox" name="subpermiso[]" id="subpermiso[]"  value="ProZO" '.(permisos('ProZO',$permisos)?'checked="1"':'').'>Zonas<br>
    <input type="checkbox" name="subpermiso[]" id="subpermiso[]"  value="ProES" '.(permisos('ProES',$permisos)?'checked="1"':'').'>Especialidades<br>
    <input type="checkbox" name="subpermiso[]" id="subpermiso[]"  value="ProPE" '.(permisos('ProPE',$permisos)?'checked="1"':'').'>Personal<br>
    <input type="checkbox" name="subpermiso[]" id="subpermiso[]"  value="ProCO" '.(permisos('ProCO',$permisos)?'checked="1"':'').'>Comiciones<br>
    <input type="checkbox" name="subpermiso[]" id="subpermiso[]"  value="ProSU" '.(permisos('ProSU',$permisos)?'checked="1"':'').'>Sucursales<br>
    </td>
    </tr>
    <tr class="centrados">
    <td>Reportes</td>
    <td align="left">
    <input type="checkbox" name="subpermiso[]" id="subpermiso[]"  value="ProR100" '.(permisos('ProR100',$permisos)?'checked="1"':'').'>Corte diario<br>
    <input type="checkbox" name="subpermiso[]" id="subpermiso[]"  value="ProR110" '.(permisos('ProR110',$permisos)?'checked="1"':'').'>General<br>
    <input type="checkbox" name="subpermiso[]" id="subpermiso[]"  value="ProR120" '.(permisos('ProR120',$permisos)?'checked="1"':'').'>General por sucursal<br>
    <input type="checkbox" name="subpermiso[]" id="subpermiso[]"  value="ProR130" '.(permisos('ProR130',$permisos)?'checked="1"':'').'>Servicios General<br>
    <input type="checkbox" name="subpermiso[]" id="subpermiso[]"  value="ProR190" '.(permisos('ProR190',$permisos)?'checked="1"':'').'>Por descuento<br>
    <input type="checkbox" name="subpermiso[]" id="subpermiso[]"  value="ProR140" '.(permisos('ProR140',$permisos)?'checked="1"':'').'>Servicios Doctores<br>
    <input type="checkbox" name="subpermiso[]" id="subpermiso[]"  value="ProR150" '.(permisos('ProR150',$permisos)?'checked="1"':'').'>Servicios Pacientes<br>
    <input type="checkbox" name="subpermiso[]" id="subpermiso[]"  value="ProR160" '.(permisos('ProR160',$permisos)?'checked="1"':'').'>Detalle<br>
    <input type="checkbox" name="subpermiso[]" id="subpermiso[]"  value="ProR160" '.(permisos('ProRR160',$permisos)?'checked="1"':'').'>Permisos de edicción y cancelación de POS.<br>
    <input type="checkbox" name="subpermiso[]" id="subpermiso[]"  value="ProR170" '.(permisos('ProR170',$permisos)?'checked="1"':'').'>Cancelados<br>
    <input type="checkbox" name="subpermiso[]" id="subpermiso[]"  value="ProR180" '.(permisos('ProR180',$permisos)?'checked="1"':'').'>Pivot A<br>
    <input type="checkbox" name="subpermiso[]" id="subpermiso[]"  value="ProR190" '.(permisos('ProR190',$permisos)?'checked="1"':'').'>Pivot B<br>
    </td>
    </tr>
';

?>
