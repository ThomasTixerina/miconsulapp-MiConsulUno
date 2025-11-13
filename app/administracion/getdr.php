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

    $sql2 = mysqli_query("SELECT * FROM cat_tipo_usuarios WHERE practica_id='$practica_id'");// or die();
    //echo mysql_error();
    if ($sql2){
        $cargos = array();
        while ($row2 = mysql_fetch_assoc($sql2)){
            $cargos[$row2["cat"]] = $row2["tipo_usuario"];
            //array_push($cargos,utf8_encode($row["tipo_usuario"]));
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
    function listsucursales($id){
        global $sucursales;
        $cnt = (count($sucursales)<5)?count($sucursales):"4";
        //echo '<select name="sucursal_id[]" multiple size="'.$cnt.'">';
        foreach($sucursales as $k=>$v){
            //echo '<option value="'.$k.'"';
            echo in_array($id,explode(",",$v["personal_ids"]))?$v["nombre"]."<br/>":"";
            //echo '>'.$v["nombre"].'</option>';
        }
        //echo '</select>';
    }
    
    
    
    
    
    $sql = mysqli_query("SELECT * FROM users WHERE id='$id' AND practica_id='$practica_id'");
    if ($sql && mysql_num_rows($sql)>0){
        $row = mysql_fetch_assoc($sql);
        ?>
<table style="width:550px;margin-left:auto;margin-right:auto;border:1px solid #999999;">
    <tr>
        <th class="adminheading" style="background:url(images/contact-sidebar.jpg);border:1px solid #999999;padding:7px;" colspan="3">
    <?php echo utf8_encode($row["apellidop"]).' '.utf8_encode($row["apellidom"]).', '.utf8_encode($row["nombre"]); ?>
    </th>
    
    </tr>
    <tr><th style="padding:5px;width:125px;" class="adminth">Cargo:</th>
    <td colspan="2" style="padding:5px;width:200px;"><?php echo $cargos[utf8_encode($row["cargo"])]; ?></td>
    </tr>
    <tr><th style="padding:5px;width:125px;" class="adminth">Sucursal:</th>
    <td colspan="2" style="padding:5px;width:200px;"><?php echo listsucursales($id); ?></td>
    </tr>
    <tr><th style="padding:5px;" class="adminth">Nombre de usuario:</th>
    <td colspan="2" style="padding:5px;"><?php echo utf8_encode($row["username"]); ?></td>
    </tr>
    <tr><th style="padding:5px;" class="adminth">Correo electr&oacute;nico:</th>
    <td colspan="2" style="padding:5px;"><?php echo utf8_encode($row["email"]); ?></td>
    </tr>
    <tr><th style="padding:5px;" class="adminth">Direcci&oacute;n:</th>
    <td colspan="2" style="padding:5px;"><?php echo utf8_encode($row["direccion"]); ?></td>
    </tr>
    <tr><th style="padding:5px;" class="adminth">Tel&eacute;fono:</th>
    <td style="padding:5px;"><?php echo utf8_encode($row["telefono"]); ?></td>
    <td rowspan="3" style="width:100px;"><?php /* <img style="width:100px;" src="images/default-avatar-<?php
    echo $row["genero"]=="femenino"?"f.png":"m.jpg";
    ?>" /> */?></td>
    </tr>
    <tr><th style="padding:5px;" class="adminth">Celular:</th>
    <td style="padding:5px;"><?php echo utf8_encode($row["celular"]); ?></td>
    </tr>
    <tr><th style="padding:5px;" class="adminth">Tel&eacute;fono alterno:</th>
    <td style="padding:5px;"><?php echo utf8_encode($row["telefonoalt"]); ?></td>
    </tr>
    <tr>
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
            if ( file_exists('../'.$file.'/admin_ver.php') ){
                include('../'.$file.'/admin_ver.php');
            }
        }

    }
}
closedir($handle);

echo $tx_permisos;
?>





</table>
<br />

<script type="text/javascript">$("a[data-toggle=popover]").clickover({html:true}).click(function(e){e.preventDefault()});</script>

<?php
    }
}
?>