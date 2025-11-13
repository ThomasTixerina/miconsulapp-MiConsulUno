<?php
	defined('_JEXEC') or die;
	include("miconsulnav.php");
	include("db.php");
	if (isset($_SESSION["username"])){
?>
        <link rel="stylesheet" type="text/css" href="modulos/autocompletar/css/jquery.ui.css"/>
		<link rel="stylesheet" type="text/css" href="modulos/autocompletar/css/default.css"/>
        
        <script type="text/javascript" src="modulos/autocompletar/lib/jquery.ui.1.8.16.js"></script>
        <script src="modulos/caja/js_caja.js"></script>
        
		<script type="text/javascript">
            $(document).ready(function() {
				
            });
        </script>

        <div class="miconsulnav">
          <ul>
        <!--    <li<?php echo ((isset ($_GET["t"]) && $_GET["t"]=="servicios"))?' class="currnav"':''; ?>><a href="index.php?a=administracion&t=servicios">Servicios</a></li>
        
            <li<?php echo ((isset ($_GET["t"]) && $_GET["t"]=="materiales"))?' class="currnav"':''; ?>><a href="index.php?a=administracion&t=materiales">Materiales</a></li>
        
            <li<?php echo ((isset ($_GET["t"]) && $_GET["t"]=="especialidades"))?' class="currnav"':''; ?>><a href="index.php?a=administracion&t=especialidades">Especialidades</a></li>
        
            <li<?php echo ((isset ($_GET["t"]) && $_GET["t"]=="personal"))?' class="currnav"':''; ?>><a href="index.php?a=administracion&t=personal">Doctores/Personal</a></li>-->
            <li<?php echo ((isset ($_GET["t"]) && $_GET["t"]=="caja"))?' class="currnav"':''; ?>><a href="index.php?a=caja&t=caja">Caja</a></li>
          </ul>
        </div>
        
        <div style="float:left;padding:20px;width:924px;">

		<?php 
            if ((isset ($_GET["t"]) && $_GET["t"]=="caja")){ //@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@   CAJA
        ?>
        <div id="caja" style=""><table width="100%" border="0">
  <tr>
    <td><table width="100%" border="0">
      <tr>
        <td width="65%"><table width="100%" border="0">
          <tr>
            <td><img src="modulos/caja/cd.jpg" width="90" height="85" /></td>
            <td>CAJA DE COBRO</td>
          </tr>
        </table></td>
        <td width="35%"><table width="100%" border="0">
          <tr>
            <td width="41%" align="right">Paciente:</td>
            <td width="59%" align="left"><input name="id_paciente" id="id_paciente" type="hidden" value="" /><input type="text" name="paciente" id="paciente" accesskey="Ctrl" tabindex="1" class="default-value" value="Escriba el nombre"/></td>
          </tr>
          <tr>
            <td align="right">Tipo de paciente:</td>
            <td align="left"><input type="text" name="tipo_paciente" id="tipo_paciente" accesskey="Ctrl" tabindex="1" /></td>
          </tr>
          <tr>
            <td align="right">Empresa:</td>
            <td align="left"><input type="text" name="empresa" id="empresa" accesskey="Ctrl" tabindex="1" /></td>
          </tr>
          <tr>
            <td align="right"><input type="checkbox" name="chk_referido" id="chk_referido" />
              <label for="chk_referido">Referido por</label></td>
            <td align="left"><input type="text" name="referido_por" id="referido_por" accesskey="Ctrl" tabindex="1" /></td>
          </tr>
        </table></td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td><table width="100%" border="0">
    <thead>
      <tr>
        <th width="12%">No de Trabajo</th>
        <th width="12%">Folio Paciente</th>
        <th width="12%">Fecha Registro</th>
        <th width="12%">Fecha Trabajo</th>
        <th width="25%">Nombre Empleado</th>
        <th width="16%">Puesto</th>
      </tr>
    </thead>
      <tr>
        <td><label for="num_trabajo"></label>
          <input name="num_trabajo" type="text" id="num_trabajo" size="10" /></td>
        <td><input name="folio_paciente" type="text" id="folio_paciente" size="10" /></td>
        <td><input name="fecha_registro" type="text" id="fecha_registro" size="10" /></td>
        <td><input name="fecha_trabajo" type="text" id="fecha_trabajo" size="10"  value="<?= date("Y-m-d H:i:s")?>"/></td>
        <td>
        	<select name="nombre_doctor" id="nombre_doctor" placeholder="Seleccione el doctor" title="Seleccione el doctor" onChange="llenarDatosDoctor(this.value);">
                  <option value="0">Seleccione el doctor</option>
                  <?php
                    $query = "SELECT id, nombre FROM users Where practica_id = 1 and cargo = 4";
                    $result = mysqli_query( $query );
                    while($row = mysql_fetch_assoc($result)){
                        echo '<option value="'.$row['id'].'">'.$row['nombre'].'</option>';
                    }
                  ?>
            </select>
        </td>
        <td><input name="puesto" type="text" id="puesto" size="20" /></td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td><table width="100%" border="0">
    	<thead>
          <tr>
            <th>Nombre Paciente</th>
            <th>Apellido Paterno</th>
            <th>Apellido Materno</th>
            <th>Teléfono Casa</th>
            <th>Teléfono Celular</th>
          </tr>
        </thead>
      <tr>
        <td><input name="nombre_paciente" type="text" id="nombre_paciente" size="20" /></td>
        <td><input name="a_paterno" type="text" id="a_paterno" size="20" /></td>
        <td><input name="a_materno" type="text" id="a_materno" size="20" /></td>
        <td><input name="tel_casa" type="text" id="tel_casa" size="15" /></td>
        <td><input name="tel_celular" type="text" id="tel_celular" size="15" /></td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td><table width="100%" border="0">
    	<thead>
          <tr>
            <th>Observaciones</th>
            <th>Forma de pago</th>
            <th>No de autorización</th>
          </tr>
      	</thead>
      <tr>
        <td><label for="observaciones"></label>
          <textarea name="observaciones" id="observaciones" cols="50" rows="2"></textarea></td>
        <td><input name="forma_pago" type="text" id="forma_pago" size="20" /></td>
        <td><input name="num_autorizacion" type="text" id="num_autorizacion" size="20" /></td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td><table width="100%" border="0">
    	<thead>
          <tr>
            <th width="8%">No de trabajo</th>
            <th width="11%">Clave servicio</th>
            <th width="25%">Descripción</th>
            <th width="5%">Cant.</th>
            <th width="5%">Desc.</th>
            <th width="8%">Precio</th>
            <th width="10%">Total</th>
            <th width="10%">Comisión</th>
            <th width="10%">Total Cliente</th>
            <th width="8%">Pag.</th>
          </tr>
      	</thead>
      <tr>
        <td><input name="num_trabajo_0" type="text" id="num_trabajo_0" size="8" /></td>
        <td><input name="clave_serv_0" type="text" id="clave_serv_0" size="10" /></td>
        <td><input name="descripcion_0" type="text" id="descripcion_0" size="20" /></td>
        <td><input name="cant_0" type="text" id="cant_0" size="8" /></td>
        <td><input name="desc_0" type="text" id="desc_0" size="8" /></td>
        <td><input name="precio_0" type="text" id="precio_0" size="10" /></td>
        <td><input name="total_0" type="text" id="total_0" size="12" /></td>
        <td><input name="comision_0" type="text" id="comision_0" size="10" /></td>
        <td><input name="total_cliente_0" type="text" id="total_cliente_0" size="12" /></td>
        <td><input name="pagado_0" type="text" id="pagado_0" size="5" /></td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td><input type="submit" name="valor" id="valor" value="Get valores" onclick="getValores();"/></td>
  </tr>
</table></div>
        <?php 				
			}
        ?>
<?php
	}

else { //isset session username
    ?>
    <script type="text/javascript">
        var n = noty({
      		text: 'Necesita tener acceso. Favor de ingresar primero.',
      		type: 'error'
      	});
    </script>

<div id="divlogin" style="padding: 100px 50px 50px 50px;">
    <form id="login" action="login.php" method="POST" name="login">
        <table>
            <tr><td>Nombre de usuario:</td><td><input name="username" type="text" /></td></tr>            
            <tr><td>Contrase&ntilde;a:</td><td><input name="password" type="password" /></td></tr>
            <tr><td colspan="2"><input type="image" src="images/Acceso.jpg" width="66" height="26"  /></td></tr>
            <tr><td colspan="2"><br /><a href="">Restaurar contrase&ntilde;a</a></td></tr>
        </table>
	</form>
</div>

<?php
}
?>