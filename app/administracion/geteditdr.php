<?php
if(isset($_POST['id']))
{
    $id = substr(htmlspecialchars_decode($_POST['id']),5);
    include("../db.php");
    include("../codigos.php");
    $sql = mysqli_query("SELECT practica_id FROM users WHERE username='".$_SESSION["username"]."' AND password='".$_SESSION["password"]."'") or die();
    $row = mysql_fetch_assoc($sql);
    $practica_id = $row["practica_id"];
    if (empty($practica_id)) die();
    
    $sql = mysqli_query("SELECT * FROM cat_tipo_usuarios WHERE practica_id='$practica_id'");
    if ($sql){
        $cargos = array();
        while ($row = mysql_fetch_assoc($sql)){
            $cargos[$row["cat"]]["tipo_usuario"] = utf8_encode($row["tipo_usuario"]);
            $cargos[$row["cat"]]["accesos"] = utf8_encode($row["accesos"]);
        }
    }
    $sql = mysqli_query("SELECT * FROM ospos_sucursales WHERE practica_id='$practica_id'");
    if ($sql){
        $sucursales = array();
        while ($row = mysql_fetch_assoc($sql)){
            $sucursales[$row["id"]]["nombre"] = utf8_encode($row["nombre"]);
            $sucursales[$row["id"]]["personal_ids"] = utf8_encode($row["personal_ids"]);
        }
    }
    function listcargos($sel){
        global $cargos;
        if ($cargos[$sel]["accesos"]==15){
            echo '<span style="color:#999999;">'.$cargos[$sel]["tipo_usuario"].'</span';
        }else{
        echo '<select name="cargo">';
        foreach($cargos as $k=>$v){
            echo '<option value="'.$k.'"';
            echo $sel==$k?" selected":"";
            echo '>'.$v["tipo_usuario"].'</option>';
        }
        echo '</select>';
        }
    }
    function listsucursales($id){
        global $sucursales;
        $cnt = (count($sucursales)<5)?count($sucursales):"4";
        echo '<select name="sucursal_id[]" multiple size="'.$cnt.'">';
        foreach($sucursales as $k=>$v){
            echo '<option value="'.$k.'"';
            echo in_array($id,explode(",",$v["personal_ids"]))?" selected":"";
            echo '>'.$v["nombre"].'</option>';
        }
        echo '</select>';
    }
    
    
    $sql = mysqli_query("SELECT * FROM users WHERE id='$id' AND practica_id='$practica_id'");
    if ($sql && mysql_num_rows($sql)>0){
        $row = mysql_fetch_assoc($sql);
        ?>
<form id="formeditdr" action="indexp.php" method="post">
<table style="margin-left:20px;border:1px solid #999999;">
    <tr>
        <th class="adminheading" style="background:url(images/contact-sidebar.jpg);border:1px solid #999999;padding:7px;" colspan="3">
    <?php echo utf8_encode($row["apellidop"]).' '.utf8_encode($row["apellidom"]).', '.utf8_encode($row["nombre"]); ?>
    <input type="hidden" name="name" value="<?php echo utf8_encode($row["apellidop"]).' '.utf8_encode($row["apellidom"]).', '.utf8_encode($row["nombre"]); ?>" />
    </th>
    
    </tr>
    <tr><th style="padding:5px;" class="adminth">Nombre de usuario:</th>
    <td colspan="2" style="padding:5px;"><?php echo utf8_encode($row["username"]); ?></td>
    </tr>
    <!--
    <tr><th style="padding:5px;" class="adminth">Cambio de contrase&ntilde;a (opcional)<br />Contrase&ntilde;a actual:</th>
    <td colspan="2" style="padding:5px;"><input type="password" maxlength="32" name="passwordold" /></td>
    </tr>
    <tr><th style="padding:5px;" class="adminth">Nueva contrase&ntilde;a:</th>
    <td colspan="2" style="padding:5px;"><input type="password" maxlength="32" id="editpassword" name="password" /></td>
    </tr>
    <tr><th style="padding:5px;" class="adminth">Repita nueva contrase&ntilde;a:</th>
    <td colspan="2" style="padding:5px;"><input type="password" maxlength="32" name="password2" /></td>
    </tr> -->
    <tr><th style="padding:5px;" class="adminth">Correo electr&oacute;nico:</th>
    <td colspan="2" style="padding:5px;"><input type="text" name="email" value="<?php echo utf8_encode($row["email"]); ?>" /></td>
    </tr>
    
    <tr><th style="padding:5px;width:125px;" class="adminth">Cargo:</th>
        <td colspan="2" style="padding:5px;width:200px;"><?php listcargos(utf8_encode($row["cargo"])); ?>
            <a href="#" class="f_right" data-toggle="popover" title="" data-placement="left" data-content="El <i>cargo</i> 
            define los niveles de acceso que tiene el usuario.<br /><br />
            <b>Ejemplo:</b><br />
            El <i>doctor</i> tiene acceso a los expedientes y la agenda, pero no a la caja.<br />
            El <i>recepcionista</i> tiene acceso a la caja y agenda, as&iacute; como dar de alta expedientes pero no llenarlos.<br />
            El <i>encargado</i> tiene acceso a todo excepto a la administraci&oacute;n del sistema.<br />
            El <i>administrador de sistema</i> tiene acceso a todo.<br />"
            data-title="Cargo<a href='#' class='f_right' data-toggle='button' data-dismiss='clickover'><i class='icon-remove'></i></a>">
            <div><i class="icon-question-sign"></i></div></a></td>
    </tr>
    <tr><th style="padding:5px;width:125px;" class="adminth">Ubicaci&oacute;n:</th>
        <td colspan="2" style="padding:5px;width:200px;"><?php listsucursales(utf8_encode($row["id"])); ?>
        <a href="#" class="f_right" data-toggle="popover" title="" data-placement="left" data-content="Presione
           la tecla <i>Ctrl</i> o <i>Shift</i> para seleccionar m&uacute;ltiples ubicaciones."
            data-title="M&uacute;ltiples ubicaciones<a href='#' class='f_right' data-toggle='button' data-dismiss='clickover'><i class='icon-remove'></i></a>">
            <div><i class="icon-question-sign"></i></div></a></td>
    </tr>
    <tr><th style="padding:5px;" class="adminth">Direcci&oacute;n:</th>
    <td colspan="2" style="padding:5px;"><input type="text" name="direccion" value="<?php echo utf8_encode($row["direccion"]); ?>" />
        <input type="hidden" name="id" value="<?php echo utf8_encode($row["id"]); ?>" /></td>
    </tr>
    <tr><th style="padding:5px;" class="adminth">Tel&eacute;fono:</th>
    <td style="padding:5px;"><input type="text" name="telefono" value="<?php echo utf8_encode($row["telefono"]); ?>"/></td>
    <td rowspan="3" style="width:100px;"><?php /* <div id="uploaded_image"><img style="width:100px;" src="images/default-avatar-<?php
    echo $row["genero"]=="femenino"?"f.png":"m.jpg";
    ?>" /></div><br />
    <b>Fotograf&iacute;a:</b>
    <input type="button" onclick="upload_photo();" value="Subir foto" /><input type="hidden" id="foto" value="" name="foto" />
    */?></td>
    </tr>
    <tr><th style="padding:5px;" class="adminth">Celular:</th>
    <td style="padding:5px;"><input type="text" maxlength="32" name="celular" value="<?php echo utf8_encode($row["celular"]); ?>" /></td>
    </tr>
    <tr><th style="padding:5px;" class="adminth">Tel&eacute;fono alterno:</th>
    <td style="padding:5px;"><input type="text" maxlength="32" name="telefonoalt" value="<?php echo utf8_encode($row["telefonoalt"]); ?>" /></td>
    </tr>
    <td colspan="2"  class="adminth">Permisos</td>
    </tr>
    <?php
    $permisos=($row["permisos"]==''?'NADA_AQUI':$row["permisos"]) ;

    if ($handle = opendir("../"))
    {
        while (false !== ($file = readdir($handle)))
        {
            if ($file != "." && $file != ".." && $file != "Thumb.db" && is_dir( "../".$file))
            {
                if ( file_exists('../'.$file.'/admin.php') ){
                    include('../'.$file.'/admin.php');
                }
            }

        }
    }
    closedir($handle);

    echo $tx_permisos;
    ?>



</table>
</form>
<script type="text/javascript">$("a[data-toggle=popover]").clickover({html:true}).click(function(e){e.preventDefault()});</script>
<?php
    }
}
?>