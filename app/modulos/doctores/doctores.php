<?php
	defined('_JEXEC') or die;
	include("miconsulnav.php");
	include("db.php");
	if (isset($_SESSION["username"])){
?>
        <!--<link rel="stylesheet" href="componentes/dhtmlxGrid/samples/common/css/style.css" type="text/css" media="screen" />-->
        <link rel="STYLESHEET" type="text/css" href="componentes/dhtmlxGrid/codebase/dhtmlxgrid.css">
        <link rel="stylesheet" type="text/css" href="componentes/dhtmlxGrid/codebase/skins/dhtmlxgrid_dhx_skyblue.css">
        <link rel="stylesheet" type="text/css" href="css/table.css">
        <script  src="componentes/dhtmlxGrid/codebase/dhtmlxcommon.js"></script>
        <script  src="componentes/dhtmlxGrid/codebase/dhtmlxgrid.js"></script>		
        <script  src="componentes/dhtmlxGrid/codebase/dhtmlxgridcell.js"></script>
        <script  src="componentes/dhtmlxGrid/codebase/excells/dhtmlxgrid_excell_link.js"></script>
        <script src="modulos/doctores/js_doctores.js"></script>
        
	

        <div class="miconsulnav">
          <ul>
        <!--    <li<?php echo ((isset ($_GET["t"]) && $_GET["t"]=="servicios"))?' class="currnav"':''; ?>><a href="index.php?a=administracion&t=servicios">Servicios</a></li>
        
            <li<?php echo ((isset ($_GET["t"]) && $_GET["t"]=="materiales"))?' class="currnav"':''; ?>><a href="index.php?a=administracion&t=materiales">Materiales</a></li>
        
            <li<?php echo ((isset ($_GET["t"]) && $_GET["t"]=="especialidades"))?' class="currnav"':''; ?>><a href="index.php?a=administracion&t=especialidades">Especialidades</a></li>
        
            <li<?php echo ((isset ($_GET["t"]) && $_GET["t"]=="personal"))?' class="currnav"':''; ?>><a href="index.php?a=administracion&t=personal">Doctores/Personal</a></li>-->
            <li<?php echo ((isset ($_GET["t"]) && $_GET["t"]=="admin"))?' class="currnav"':''; ?>><a href="index.php?a=doctores&t=admin">Comisiones a doctores</a></li>
          </ul>
        </div>
        
        <div style="float:left;padding:20px;width:924px;">

		<?php 
            if ((isset ($_GET["t"]) && $_GET["t"]=="admin")){ //@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@   DOCTORES
        ?>
        <div id="grid_doctores_table" style="display:block;">
       	<div id="grid_doctores" style="width:100%; height:300px; background-color:white;"></div>
          <div style="display:block;">
                <div id="title_flt_box"><input type="text" style="width: 100%; border:1px solid gray;" onClick="(arguments[0]||window.event).cancelBubble=true;" onKeyUp="filterBy()"></div>
                <div id="author_flt_box"><select style="width:100%" onclick="(arguments[0]||window.event).cancelBubble=true;" onChange="filterBy()"></select></div>
             
            <br/>
            <input name="datos" type="button"  class="btn btn-primary" value="Nueva comisi&oacute;n" onclick="addDoctor();"/>
            </div>
        </div>
        <form name="frm_edit_dotores" id="frm_edit_dotores">
        <div id="edit_doctores" style="display:none;">
          <table width="100%" border="0" class="">
          	<tr>
           	 <td width="15%">*Doctor: </td>
           	 <td width="17%">
             	<select name="doctor" id="doctor" title="L�nea" <?= ($_GET['task'] == 'view' ? 'disabled' : '' )?> >
              <option value="0">Seleccione el doctorss</option>
              <?php
				$query = "SELECT id, nombre FROM users where cargo in (1,4) and practica_id=".$_SESSION["practica_id"]."";
				$result = mysqli_query( $query );
				while($row = mysql_fetch_assoc($result)){
					echo '<option value="'.$row['id'].'" '.((isset($_POST['line']) && $_POST['line'] == $row['id'] ) ? 'selected' : '' ).'>'.$row['nombre'].'</option>';
				}
			  ?>
            </select>
             </td>
             <td width="7%">*Puesto:</td>
             <td width="19%"><input name="puesto" type="text" id="puesto" size="30" maxlength="50" /></td>
             <td width="42%">&nbsp;</td>
         	 </tr>
          </table>
          <table width="100%" border="0" id="table_comisiones" class="success">
         	<tr>
              <td width="15%">*Comisi�n 1:</td>
              <td width="11%"><label for="comision_0"></label>
              <input name="id_comision_0" type="hidden" id="id_comision_0"/><br>

              <radio name="comision_tipo_0" type="text" id="comision_tipo_porcentaje0" value="1" />Porcentaje<br>
              <radio name="comision_tipo_0" type="text" id="comision_tipo_peso0" value="2" />Pago fijo
              </td>
              <td width="14%">
                *<select name="area_servicio_0" id="area_servicio_0" onchange="cargarAreasOServicios(0,this.value,'');">
                  <option value="0">Seleccione</option>
                  <option value="1">&Aacute;rea</option>
                  <option value="2">Servicios</option>
              </select></td>
              <td width="28%">
              	<div id="servicios_0" style="border:1px solid #$cccccc; height:250px; width:300px; overflow:auto;">
              		
                 </div>
              </td>
              <td width="28%">
              	<input type="checkbox" name="materiales_0" id="materiales_0" onchange="showSelectMateriales(0)"/>Materiales
              	<div id="div_select_materiales_0" style="display:none;">
                	<select name="selec_porcentaje_lista_0" id="selec_porcentaje_lista_0" onchange="cargarDivMateriales(0, this.value, '');">
                      <option value="0">Seleccione el par�metro</option>
                      <option value="1">Porcentaje</option>
                      <option value="2">Lista</option>
                    </select>
                </div>
                <div id="div_content_materiales_0" style="border:1px solid #$cccccc; height:250px; width:300px; overflow:auto;"></div>
              </td>
              <td width="4%"><a href="#" onclick="agregarNuevaComision();"><img src="modulos/doctores/imgs/add.png" width="32" height="32" alt="A�adir nueva comisi�n"/></a></td>
            </tr>
          </table>
          <br /><br />
          <div><input name="datos" type="button" value="Guardar"  class="btn btn-primary" onclick="guardarComsion();"/> &nbsp;&nbsp;&nbsp;<input name="cancel" type="button" value="Cancelar"  class="btn btn-danger" onclick="cancelar();"/></div>
        </div>
        </form>
        <script src="modulos/doctores/js_doctores.js"></script>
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