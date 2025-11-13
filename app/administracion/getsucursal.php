<?php
if(isset($_POST['id']))
{
    $id = substr(htmlspecialchars_decode($_POST['id']),11);
    include("../db.php");
    $sql = mysqli_query("SELECT practica_id FROM users WHERE username='".$_SESSION["username"]."' AND password='".$_SESSION["password"]."'") or die();
    $row = mysql_fetch_assoc($sql);
    $practica_id = $row["practica_id"];
    if (empty($practica_id)) die();

    
    $sql = mysqli_query("SELECT * FROM ospos_sucursales WHERE id='$id' AND practica_id='$practica_id'");
    if ($sql && mysql_num_rows($sql)>0){
        $row = mysql_fetch_assoc($sql);
        ?>
<table style="width:550px;margin-left:auto;margin-right:auto;border:1px solid #999999;">
    <tr>
        <th class="adminheading" style="background:url(images/contact-sidebar.jpg);border:1px solid #999999;padding:7px;" colspan="3">
    <?php echo utf8_encode($row["nombre"]); ?>
    </th>
    
    </tr>
    <tr><th style="padding:5px;" class="adminth">Direcci&oacute;n:</th>
    <td colspan="2" style="padding:5px;"><?php echo utf8_encode($row["direccion"]); ?></td>
    </tr>
    <tr><th style="padding:5px;" class="adminth">Tel&eacute;fono:</th>
    <td colspan="2" style="padding:5px;"><?php echo utf8_encode($row["telefono"]); ?></td>
    </tr>
    <tr><th style="padding:5px;" class="adminth">IVA:</th>
    <td colspan="2" style="padding:5px;"><?php echo utf8_encode($row["iva"]); ?></td>
    </tr>
</table>
<br />

<script type="text/javascript">$("a[data-toggle=popover]").clickover({html:true}).click(function(e){e.preventDefault()});</script>

<?php
    }
}
?>