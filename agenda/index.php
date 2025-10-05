<?php
include("../db.php");
$sql = mysql_query("SELECT practica_id,cargo,id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];
$cargo = $row["cargo"];
$id = $row["id"];

$sql = mysql_query("SELECT * FROM ospos_sucursales WHERE practica_id=$practica_id AND personal_ids LIKE '%$id%'") or die();
$sucursales = array();
while ($row = mysql_fetch_assoc($sql)){
//    $sucursales_ = array_merge($sucursales,explode(",",$row["personal_ids"]));
    $sucursales[$row["id"]] = $row["nombre"];
}
//$sucursales = implode(",",$sucursales);

if (empty($practica_id)) die();

// print_r($sucursales);




$Colors  =  ARRAY( 
 
//  Colors  as  they  are  defined  in  HTML  3.2 
            "black"=>array( "red"=>0x00,  "green"=>0x00,  "blue"=>0x00), 
            "maroon"=>array( "red"=>0x80,  "green"=>0x00,  "blue"=>0x00), 
            "green"=>array( "red"=>0x00,  "green"=>0x80,  "blue"=>0x00), 
            "olive"=>array( "red"=>0x80,  "green"=>0x80,  "blue"=>0x00), 
            "navy"=>array( "red"=>0x00,  "green"=>0x00,  "blue"=>0x80), 
            "purple"=>array( "red"=>0x80,  "green"=>0x00,  "blue"=>0x80), 
            "teal"=>array( "red"=>0x00,  "green"=>0x80,  "blue"=>0x80), 
            "gray"=>array( "red"=>0x80,  "green"=>0x80,  "blue"=>0x80), 
            "silver"=>array( "red"=>0xC0,  "green"=>0xC0,  "blue"=>0xC0), 
            "red"=>array( "red"=>0xFF,  "green"=>0x00,  "blue"=>0x00), 
            "lime"=>array( "red"=>0x00,  "green"=>0xFF,  "blue"=>0x00), 
            "yellow"=>array( "red"=>0xFF,  "green"=>0xFF,  "blue"=>0x00), 
            "blue"=>array( "red"=>0x00,  "green"=>0x00,  "blue"=>0xFF), 
            "fuchsia"=>array( "red"=>0xFF,  "green"=>0x00,  "blue"=>0xFF), 
            "aqua"=>array( "red"=>0x00,  "green"=>0xFF,  "blue"=>0xFF), 
            "white"=>array( "red"=>0xFF,  "green"=>0xFF,  "blue"=>0xFF)); 
 
        //  GetColor  returns  an  associative  array  with  the  red,  green  and  blue 
        //  values  of  the  desired  color 
        FUNCTION  GetColor($Colorname) 
        { 
                GLOBAL  $Colors; 
                RETURN  $Colors[$Colorname]; 
        }










?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<head>
	<meta http-equiv="Content-type" content="text/html; charset=utf-8">
	<title></title>
	
<style type="text/css" media="screen">
    html, body{
        margin:0px;
        padding:0px;
        height:100%;
        overflow:hidden;
    }    
    .one_line{
        white-space:nowrap;
        overflow:hidden;
        padding-top:5px; padding-left:5px;
        text-align:left !important;
    }
        .filters_wrapper_wrapper{
            position:absolute;
            top: 50px !important;
            line-height: 12px;
            font-size: 12px;
        }
        .filters_wrapper {
                line-height: 12px;
                font-size: 12px;
        }
        .filters_wrapper2 {
                line-height: 12px;
                font-size: 12px;
        }
        .filters_wrapper span,.filters_wrapper2 span {
                font-weight: bold;
                padding-right: 5px;
        }
        .filters_wrapper label,.filters_wrapper2 label {
                padding-right: 3px;
        }

</style>
	
    <script src='../js/jquery.1.9.1.min.js' type="text/javascript" charset="utf-8"></script>
    <script src='../js/jquery-migrate1.1.1.js' type="text/javascript" charset="utf-8"></script>
<!--    <link rel="stylesheet" href="http://code.jquery.com/ui/1.10.3/themes/smoothness/jquery-ui.css" />-->
    <link rel="stylesheet" href="../themes/smoothness/jquery-ui.css" />
<!--    <script type="text/javascript" src="../js/js/jquery-ui-1.10.3.custom.min.js"></script>-->
    <script type="text/javascript" src="../js/date.js"></script>

    <link href='../css/autocomplete.css'  rel='stylesheet' type='text/css'>
    
    <script src='../js/jquery.autocomplete.js' type="text/javascript" charset="utf-8"></script>
    <link href='../css/datepicker.css'  rel='stylesheet' type='text/css'>
    <script type="text/javascript" src="../js/jquery.datepicker.js"></script>
    
    
    <script src='../js/chosen.jquery.min.js' type="text/javascript" charset="utf-8"></script>
    <link href='../css/chosen.min.css'  rel='stylesheet' type='text/css'>
<!--    <link href='../css/forms.css'  rel='stylesheet' type='text/css'>-->
    <link href='../css/buttons.css'  rel='stylesheet' type='text/css'>

    
    <script type="text/javascript" src="../js/bootstrap.min.js"></script>
    <script type="text/javascript" src="../js/bootstrapx-clickover.js"></script>
    <link rel="stylesheet" href="../css/bootstrap.min.css" />
    

	<script src='codebase/dhtmlxcommon.js' type="text/javascript" charset="utf-8"></script>
	<script src='codebase/dhtmlxcombo.js' type="text/javascript" charset="utf-8"></script>
	<script src='codebase/ext/dhtmlxcombo_extra.js' type="text/javascript" charset="utf-8"></script>
	<script src='codebase/dhtmlxscheduler.js' type="text/javascript" charset="utf-8"></script>
	<script src='codebase/ext/dhtmlxscheduler_editors.js' type="text/javascript" charset="utf-8"></script>
	<script src='codebase/ext/dhtmlxscheduler_grid_view.js' type="text/javascript" charset="utf-8"></script>
	<script src='codebase/ext/dhtmlxscheduler_limit.js' type="text/javascript" charset="utf-8"></script>
    <?php //must be before timeline.js ?>
	<script src='codebase/ext/dhtmlxscheduler_timeline.js' type="text/javascript" charset="utf-8"></script>
	<script src='codebase/ext/dhtmlxscheduler_treetimeline.js' type="text/javascript" charset="utf-8"></script>
	<script src='codebase/ext/dhtmlxscheduler_dhx_terrace.js' type="text/javascript" charset="utf-8"></script>
	<script src='codebase/ext/dhtmlxscheduler_minical.js' type="text/javascript" charset="utf-8"></script>
	<script src='codebase/ext/dhtmlxscheduler_readonly.js' type="text/javascript" charset="utf-8"></script>
	<script src='codebase/ext/dhtmlxscheduler_collision.js' type="text/javascript" charset="utf-8"></script>
    
	<script src="codebase/ext/dhtmlxscheduler_tooltip.js"></script>
	<script src="sources/locale/locale_es.js" type="text/javascript" charset="utf-8"></script>
	
	<link rel='stylesheet' type='text/css' href='codebase/dhtmlxscheduler_dhx_terrace.css'>
	<link rel='stylesheet' type='text/css' href='codebase/dhtmlxcombo.css'>

<script type='text/javascript'>
  Date.firstDayOfWeek = 0;
Date.format = 'dd/mm/yyyy';

var data = '';
//validation and submit handling
$(document).ready(function()
{
    $("#sucursales").chosen({width: "95%"}); 


    $("#paciente").autocomplete(
    "listado_pacientes.php",
        {   max:100,
            minChars:3,
            delay:10,
            extraParams:{
                    listsucursal:function() 
                        { 
                           
                           var selected = '';
                            $('select option:checked').each(function(){
                            selected += $(this).val() + ','; 
                            });
                            fin = selected.length - 1; // calculo cantidad de caracteres menos 1 para eliminar la coma final
                            selected = selected.substr( 0, fin ); // elimino la coma final
                            return selected; 
                        }
            }
        }
    );
    $("#paciente").result(function(event, data, formatted)
    {
        if (undefined == data) return;
        if (data!='') {
              $('#filtro input[name=id_paciente]').val(data[1]);
        }
    });    

    $("#doctores").autocomplete(
    "listado_doctores.php",
        {   max:100,
            minChars:3,
            delay:10,
            extraParams:{
                    listsucursal:function() 
                        { 
                           
                           var selected = '';
                            $('select option:checked').each(function(){
                            selected += $(this).val() + ','; 
                            });
                            fin = selected.length - 1; // calculo cantidad de caracteres menos 1 para eliminar la coma final
                            selected = selected.substr( 0, fin ); // elimino la coma final
                            return selected; 
                        }
            }
        }
    );
    $("#doctores").result(function(event, data, formatted)
    {
        if (data!='') {
              $('#filtro input[name=id_doctores]').val(data[1]);
        }
    });    
    
    $("#paciente").result(function(event, data, formatted){});
    $("#paciente").search();

    $('#finicio').datePicker({clickInput:true,startDate: '01/01/1996'})
    $('#ffinal').datePicker({clickInput:true,endDate:'01/01/2222'})


      modSchedHeight();

});
</script>



<script type="text/javascript" charset="utf-8">
        function modSchedHeight(){
            var headHeight = 30;
            var sch = document.getElementById("frameagenda");
            sch.style.height = (parseInt(document.body.offsetHeight)-headHeight)+"px";
        }

    
function agenda(){
       var selected = '';
        $('select option:checked').each(function(){
            selected += $(this).val() + ','; 
            });
            fin = selected.length - 1; // calculo cantidad de caracteres menos 1 para eliminar la coma final
            selected = selected.substr( 0, fin ); // elimino la coma final
//            return selected; 
    
         
         listpacientes= $('#filtro input[name=id_paciente]').val();
         doctores=$('#filtro input[name=id_doctores]').val();
         finicio=$('#filtro input[name=finicio]').val();
         ffinal=$('#filtro input[name=ffinal]').val();


    $("#slidingDiv").slideToggle();
        



 $('#frameagenda').attr('src', "index2detalle.php?n=1&pacientes="+listpacientes+"&doctores="+doctores+"&sucursales="+selected+"&finicio="+finicio+"&ffinal="+ffinal<?php echo (isset($_GET['hacercita'])?'+"&hacercita='.$_GET['hacercita'].'&descripcion='.$_GET['descripcion'].'"':'') ?>);    
    
}    

    
function listado(){
       var selected = '';
        $('select option:checked').each(function(){
            selected += $(this).val() + ','; 
            });
            fin = selected.length - 1; // calculo cantidad de caracteres menos 1 para eliminar la coma final
            selected = selected.substr( 0, fin ); // elimino la coma final
//            return selected; 
    
         
         listpacientes= $('#filtro input[name=id_paciente]').val();
         doctores=$('#filtro input[name=id_doctores]').val();
         finicio=$('#filtro input[name=finicio]').val();
         ffinal=$('#filtro input[name=ffinal]').val();
    $("#slidingDiv").slideToggle();


 $('#frameagenda').attr('src', "index2listado.php?n=1&pacientes="+listpacientes+"&doctores="+doctores+"&sucursales="+selected+"&finicio="+finicio+"&ffinal="+ffinal<?php echo (isset($_GET['hacercita'])?'+"&hacercita='.$_GET['hacercita'].'&descripcion='.$_GET['descripcion'].'"':'') ?>);    
    
}    



    
$(document).ready(function(){
$("#slidingDiv").show("slow");     
$('#show_hide').click(function(){
    $("#slidingDiv").slideToggle();
    });

<?php     
if(isset($_GET['hacercita'])){
echo "agenda();";   
}    
?>
});

</script>

</head>
<body >
<div style="background: url('../images/bg.gif') repeat-x scroll center 0 rgba(0, 0, 0, 0);height:20px;text-align: center;">
<div ><a href="#" id="show_hide">Mostrar/Ocultar Filtro</a></div>
</div>
<div align="center" id="slidingDiv" style="display:none">
<form name="filtro" id="filtro" action="" >
<table align="MIDDLE">
   <tr>
      <td width="60px">
         Sucursales
      </td>
      <td colspan="3" width="350px">
      <select id='sucursales' name='sucursales' data-placeholder="Selecciona tu sucursale" style="width:350px;" multiple class="chosen-select" >
      <?php
        $ciclo=0;
        foreach($sucursales as $k=>$v){
            echo "<option value='$k' ".($ciclo!=-1?'selected=selected':'').">".iconv(mb_detect_encoding($v, mb_detect_order(), true), "UTF-8", $v)."</option>\n";
            $ciclo++;
        }
       ?>
       </select>
      </td>
   </tr>
   <tr>
      <td>Fecha</td>
      <td width="60px">a <input id="finicio" name="finicio" type="text" maxlength="10" value="<?php echo  date("d/m/Y",time()-(86400*10)); ?>" /></td>
      <td width="60px"> <input id="ffinal" name="ffinal" type="text" maxlength="10" value="<?php echo  date("d/m/Y",time()+(86400*123)); ?>" /></td>
      <td > </td>
   </tr>
   <tr>
      <td>Paciente</td>
      <td colspan="2"><input type="text" name="paciente" id="paciente" class="input-xxlarge " value="todos" size="74"  />
      <input type="hidden" name="id_paciente" id="id_paciente" value="<?php echo (isset($_GET['hacercita'])?$_GET['hacercita']:'todos'); ?>" />
      </td>
   </tr>                                                                           
   <tr>
      <td>Doctores</td>
      <td colspan="2"><input type="text" name="doctores" id="doctores" class="input-xxlarge " value="<?php echo (isset($_GET['hacercita'])?$_SESSION["nombre"]:'todos'); ?>" size="74"  />
      <input type="hidden" name="id_doctores" id="id_doctores" value="<?php echo (isset($_GET['hacercita'])?$_SESSION["userid"]:'todos'); ?>" /></td>
   </tr>
<tr>
<td>&nbsp;</td>

<td >
<a href="javascript:listado();">
<span class="btn btn-success" >Listado</span>
</a>
</td>
<td>
<a href="javascript:agenda();">
<span class="btn btn-primary" >Mostrar Agenda</span>
</a>
</tr>
</table>


</form>
 </div>
<iframe id="frameagenda" name="frameagenda" height="600" width="100%"></iframe>
</body>
