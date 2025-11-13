<?php
include("../db.php");
?>
<?php
$sql = mysqli_query("SELECT practica_id,cargo,id FROM users WHERE username='".$_SESSION["username"]."' AND password='".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];
$cargo_id = $row["cargo"];
$user_id = $row["id"];

 

if (empty($practica_id)) die("00rro");

if(isset($_POST['actualizar'])){

    
    $direccion=$_POST['direccion'];
    $id_colonia=$_POST['id_colonia'];
    $sql = mysqli_query("SELECT `id`, `cp`, `colonia`, `municipio`, `estado` FROM colonias where id='$id_colonia'") or die(mysql_error());
    $row = mysql_fetch_assoc($sql);
    $city= $row['municipio'];
    $state= $row['estado'];    
    $colonia= $row['colonia'];    
    $cp= $row['cp'];    

    $id=$_POST['expediente'];

    $sql = mysqli_query("SELECT * FROM ospos_expedientes WHERE id='$id' AND practica_id='$practica_id'") or die(echo_json("error","Falta de colonia"));
    $row = mysql_fetch_assoc($sql);
    $adireccion= $row['direccion'];
    $acity= $row['municipio'];
    $astate= $row['estado'];    
    $acolonia= $row['colonia'];    
    $acp= $row['cp'];    

    $ubicacion1=$direccion.",".$colonia.",".$city.",".$state.",CP.".$cp;
    $ubicacion2=$adireccion.",".$acolonia.",".$acity.",".$astate.",CP.".$acp;
    
    mysqli_query("SET AUTOCOMMIT=0");
    mysqli_query("START TRANSACTION");

    
    
    
    
 
$osposexpedientes = mysqli_query("
INSERT INTO trazabilidad
            (practica_id, `person_id`, `expediente_id`, `cambio`, `fecha`)
VALUES ( '$practica_id', '$user_id', '$id', '".htmlDiff($ubicacion2,$ubicacion1)."', NOW());") or die(mysql_error());

   
    
    
    $id=$_POST['expediente'];
    
    $osposexpedientes = mysqli_query("update  ospos_expedientes set direccion='$direccion', colonia='$colonia',id_colonia='$id_colonia',municipio='$city',estado='$state',cp='$cp' where practica_id='$practica_id' and id='$id'")
        or die(echo_json("error","No fue posible la colonia nueva."));
//    echo "update  ospos_expedientes set colonia='$colonia',id_colonia='$id_colonia',municipio='$city',estado='$state',cp='$cp' where practica_id='$practica_id' and id='$id'";
    if ($osposexpedientes){
        mysqli_query("COMMIT");
        echo '<div>Se actualizo correctamente la direcci&oacute;n</div>
        <script type="text/javascript">
           window.top.location.reload();
        </script>
        
        
        ';
    } else {        
        mysqli_query("ROLLBACK");
        echo '<div>Error al actualizar actualizo correctamente la direcci&oacute;n</div>';
    }    
    
    
} else{
$id = $_GET["id"];
    
        $sql = mysqli_query("SELECT * FROM ospos_expedientes WHERE id='$id' AND practica_id='$practica_id'");
        $row = mysql_fetch_assoc($sql);
        $nombrepaciente = htmlentities($row["apellidop"]).' '.htmlentities($row["apellidom"]).', '.htmlentities($row["nombre"]);
        $expcreado = date("j \d\e M, Y (g:ia)",strtotime(htmlentities($row["fecha"])));
?>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Modificaci�n de colonia</title>
    <script type="text/javascript" src="../js/jquery.1.9.1.min.js"></script>
    <script type="text/javascript" src="../js/jquery-migrate1.1.1.js"></script>
<link rel="stylesheet" type="text/css" media="screen" href="../css/buttons.css" />
        <script src="../js/jquery.validationEngine.js" type="text/javascript" charset="utf-8"></script>
    <script src="../js/languages/jquery.validationEngine-en.js" type="text/javascript" charset="utf-8"></script>
    <link rel="stylesheet" href="../css/validationEngine.jquery.css" type="text/css"/>

       <script type="text/javascript" src="../js/jquery.ui.totop.js"></script>

    <?php //<link rel="stylesheet" href="themes/base/jquery.ui.all.css" />?>
<!--    <link rel="stylesheet" href="../themes/smoothness/jquery-ui.css" />-->
    <link rel="stylesheet" href="../css/general.css" />
 

    <script src="../js/jquery.autocomplete.js" type="text/javascript" language="javascript" ></script>
    <link rel="stylesheet" type="text/css" media="screen" href="../css/autocomplete.css" />
    

    
    <script type="text/javascript" src="../js/bootstrap.min.js"></script>
    <script type="text/javascript" src="../js/bootstrapx-clickover.js"></script>
    <link rel="stylesheet" href="../css/bootstrap.min.css" />

    
  <style>
  .ui-autocomplete-loading {
    background: white url('images/ui-anim_basic_16x16.gif') right center no-repeat;
  }
  </style>
  <script>

$(document).ready(function() {
    $("#colonia").autocomplete(
        "colonias.php",
        {
  minLength: 2}
    );
    
$("#colonia").result(function(event, data, formatted)
{
//    $("#item").val("");
if (data!='') {
      var n=data[1].split("_");
      $('#formexpediente input[name=id_colonia]').val(n[0]);
      $('#formexpediente input[name=cp]').val(n[1]);
}
});    

 $("#formexpediente").validationEngine('attach');
    
});


  </script>
</head>
<body>
 
<div class="block2">
    <form id="formexpediente" name="formexpediente" action="?" method="post">
    <input type="hidden" name="expediente" id="expediente" value="<?php echo $id;?>">
    <input type="hidden" name="actualizar" id="actualizar" value="<?php echo $id;?>">
        <fieldset id="fsdatospersonales"><legend>Datos Personales del Paciente</legend>
            <table class="expediente" width="100%"  class="table-hover table-striped">
            <tbody>
                <tr><th style="text-align: right;padding:3px;padding-right:8px;width:35%">Nombre:</th>
                    <td class="edit" id="nombre"><?php echo htmlentities($row["nombre"]); ?></td></tr>
                <tr><th style="text-align: right;padding:3px;padding-right:8px;">Apellido paterno:</th>
                    <td class="edit" id="apellidop"><?php echo htmlentities($row["apellidop"]); ?></td></tr>
                <tr><th style="text-align: right;padding:3px;padding-right:8px;">Apellido materno:</th>
                    <td class="edit" id="apellidom"><?php echo htmlentities($row["apellidom"]); ?></td></tr>
                <tr>
                <td style="text-align: right;padding-right:8px;">Calle:</td>
                    <td><input type="text" name="direccion" id="direccion" title="Direcci&oacute;n" class="input-xxlarge default-value" 
                    value="<?php echo htmlentities($row["direccion"]); ?>" size="74" /></td></tr>
              
                <tr><td style="text-align: right;padding-right:8px;" class="">Colonia:</td>
                    <td><input type="text" name="colonia" id="colonia" style="width: 400px;"  value="<?php echo htmlentities($row["colonia"]); ?>" size="100"  />
                    <input type="hidden" name="id_colonia" id="id_colonia" value="<?php echo htmlentities($row["id_colonia"]); ?>">
                    </td></tr>
                <tr><td style="text-align: right;padding-right:8px;">Codigo Postal:</td>
                    <td><input type="text" name="cp" id="cp"   size="74" style="width: 100px;"  readonly="readonly" value="<?php echo htmlentities($row["cp"]); ?>" />
                    </td></tr>
                    </tbody>
                    </table> 
        <input type="submit" id="registrarsubmit" class="btn btn-primary registrar_exp" value="Grabar colonia" />
        </fieldset>

    </form>
    </div>
    
    <?php
}  



function diff($old, $new){
    $matrix = array();
    $maxlen = 0;
    foreach($old as $oindex => $ovalue){
        $nkeys = array_keys($new, $ovalue);
        foreach($nkeys as $nindex){
            $matrix[$oindex][$nindex] = isset($matrix[$oindex - 1][$nindex - 1]) ?
                $matrix[$oindex - 1][$nindex - 1] + 1 : 1;
            if($matrix[$oindex][$nindex] > $maxlen){
                $maxlen = $matrix[$oindex][$nindex];
                $omax = $oindex + 1 - $maxlen;
                $nmax = $nindex + 1 - $maxlen;
            }
        }
    }
    if($maxlen == 0) return array(array('d'=>$old, 'i'=>$new));
    return array_merge(
        diff(array_slice($old, 0, $omax), array_slice($new, 0, $nmax)),
        array_slice($new, $nmax, $maxlen),
        diff(array_slice($old, $omax + $maxlen), array_slice($new, $nmax + $maxlen)));
}

function htmlDiff($old, $new){
    $ret = '';
    $diff = diff(preg_split("/[\s]+/", $old), preg_split("/[\s]+/", $new));
    foreach($diff as $k){
        if(is_array($k))
            $ret .= (!empty($k['d'])?"<div class=\"del\">".implode(' ',$k['d'])."</div> ":'').
                (!empty($k['i'])?"<div class=\"insert\">".implode(' ',$k['i'])."</div> ":'');
        else $ret .= $k . ' ';
    }
    return $ret;
}
    
 ?> 
</body>
</html>