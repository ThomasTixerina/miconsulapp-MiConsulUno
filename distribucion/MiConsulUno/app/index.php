<?php
define("_JEXEC", true);
header('Content-Type: text/html; charset=UTF-8');
error_reporting(E_ERROR | E_PARSE);
session_start();
date_default_timezone_set("America/Monterrey");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>MiConsul</title>
    <meta charset="iso-8859-1" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" href="images/favicon.ico" type="image/x-icon" />
    <link rel="shortcut icon" href="images/favicon.ico" type="image/x-icon" />
    <link rel="stylesheet" type="text/css" media="screen" href="css/style.css" />
    
    <link rel="stylesheet" href="css/miconsulnav.css" type="text/css" media="all" />
  
  
    <?php 
    //<script type="text/javascript" src="js/jquery-1.7.min.js"></script>
//    <script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
    ?>
    <script type="text/javascript" src="js/jquery.1.9.1.min.js"></script>
    <script type="text/javascript" src="js/jquery-migrate1.1.1.js"></script>
    <script type="text/javascript" src="js/script.js"></script>
    <script type="text/javascript" src="js/superfish.js"></script>
    <script type="text/javascript" src="js/jquery.responsivemenu.js"></script>
    <script type="text/javascript" src="js/jquery.hoverintent.js"></script>

    <?php
    if (!$_SERVER["QUERY_STRING"]){?>
	<script type="text/javascript" src="js/jquery.flexslider.js"></script>
	<?php //<script type="text/javascript" src="js/jquery.elastislide.js"></script>?>
	<script type="text/javascript" src="js/jquery.easing.1.3.js"></script>
    <script type="text/javascript">$(window).load(function() {$('.flexslider').flexslider({animation: "fade"})});</script>
    <?php }?>
	<?php //<script type="text/javascript" src="js/tabs.js"></script>?>
	<script type="text/javascript" src="js/jquery.ui.totop.js"></script>

	<?php //<link rel="stylesheet" href="themes/base/jquery.ui.all.css" />?>
    <link rel="stylesheet" href="themes/smoothness/jquery-ui.css" />
    <link rel='stylesheet' href='js/jquery-ui.css' type='text/css' media='all' />
    <link rel='stylesheet' href='css/jquery.wysiwyg.css' type='text/css' media='all' />
    <?php //<script type="text/javascript" src="js/jquery.tools.js"></script> ?>
<!--    <link rel="stylesheet" href="http://code.jquery.com/ui/1.10.3/themes/smoothness/jquery-ui.css" />-->
    <script type="text/javascript" src="js/jquery-ui.min.js"></script>
    <script type="text/javascript" src="js/jquery.ui.datepicker-es.js"></script>
    <script type="text/javascript" src="js/jquery.validate.js"></script>
    <script type="text/javascript" src="js/jquery.wysiwyg.js"></script>
    <script type="text/javascript" src="js/jquery.jeditable.mini.js"></script>


    <!-- Remark: in production setting you would prefer to host jQuery and jQuery UI on Google -->
    <script src="js/jquery.jeditable.wysiwyg.js"></script>
    <script src="js/jquery.jeditable.masked.js"></script>
    <script src="js/jquery.maskedinput.js"></script>
   <!-- <script src="js/jquery.jeditable.datepicker.js"></script>-->



    <script type="text/javascript" src="js/noty/jquery.noty.js"></script>
    <script type="text/javascript" src="js/noty/layouts/top.js"></script>
    <script type="text/javascript" src="js/noty/layouts/center.js"></script>
    <script type="text/javascript" src="js/noty/themes/default.js"></script>


    <script src="js/jquery.validationEngine.js" type="text/javascript" charset="utf-8"></script>
    <script src="js/languages/jquery.validationEngine-en.js" type="text/javascript" charset="utf-8"></script>
    <link rel="stylesheet" href="css/validationEngine.jquery.css" type="text/css"/>

<style type="text/css" media="all">@import "css/thickbox.css";</style>  
<script src="js/thickbox.js" type="text/javascript" language="javascript" charset="UTF-8"></script>    
<!--<script src="css/thickbox.css" type="text/javascript" language="javascript" charset="UTF-8"></script>    -->

    <script src="js/jquery.autocomplete.js" type="text/javascript" language="javascript" ></script>
    <link rel="stylesheet" type="text/css" media="screen" href="css/autocomplete.css" />
    

    
    <script type="text/javascript" src="js/bootstrap.min.js"></script>
    <script type="text/javascript" src="js/bootstrapx-clickover.js"></script>
	<link rel="stylesheet" href="css/bootstrap.min.css" />
<?php
    if ($_GET["a"]=="expediente"){
        ?><link rel="stylesheet" href="css/odontograma.css" type="text/css" media="all" />
        <?php //<link rel="stylesheet" href="css/queryLoader.css" type="text/css" />
        //<script type='text/javascript' src='js/jquery.queryloader2.js'></script>
        //<?php  
    }
    if ($_GET["a"]=="administracion"){?>
        <link rel="stylesheet" href="css/odontograma_n.css" type="text/css" media="all" />
        <script src="js/jquery.jeditable.ajaxupload.js" type="text/javascript" ></script>
        <script src="js/jquery.ajaxfileupload.js" type="text/javascript" ></script>
    <?php
    }
     ?>
<!--[if lt IE 8]>
    <div style=' clear: both; height: 59px; padding:0 0 0 15px; position: relative;'> <a href="http://windows.microsoft.com/en-US/internet-explorer/products/ie/home?ocid=ie6_countdown_bannercode"><img src="http://storage.ie6countdown.com/assets/100/images/banners/warning_bar_0012_spanish_LATAM.jpg" border="0" height="42" width="820" alt="You are using an outdated browser. For a faster, safer browsing experience, upgrade for free today." /></a></div>
<![endif]-->
<!--[if lt IE 9]>
    <script type="text/javascript" src="js/html5.js"></script>
    <link rel="stylesheet" type="text/css" media="screen" href="css/ie.css">
<![endif]-->

<script type="text/javascript"> $(function() {
        $(window).bind("beforeunload", function(e) {
            if (modificar) {
            e.returnValue="Test"; return "Test";
            }
        } );
    });
</script>



</head>
<body>
<!--==============================Block1=================================-->
<?php include("main/header.php");

switch ($_GET["a"]){//($_SERVER["QUERY_STRING"]){
    case "":            include("main/inicio.php");break;
    case "contacto":    include("main/contacto.php");break;
    case "precio":      include("main/precio.php");break;
    case "registro":    include("registro.php");break;
    case "restaurar":   include("recuperar.php");break;
    case "privacidad":  include("privacidad.php");break;
    case "infantil":  include("expediente/odontograma_n.php");break;
    case "caracteristicas":    include("main/caracteristicas.php");break;
    case "administracion":      include("administracion/administracion.php");break;
    case "administracion1":      include("administracion/administracion_1.php");break;
    case "micuenta":      include("usuarios/usuario.php");break;
    case "udem":      include("administracion/udem.php");break;
    case "loggedin":    include("loggedin.php");include("expediente/expediente.php");break;
    case "loggedout":   include("loggedout.php");include("main/inicio.php");break;
    case "expediente":  include("expediente/expediente.php");break;
    case "agenda":      ?><div style="clear: both;" class="block2"><?php include("miconsulnav.php");
                        ?><iframe src="agenda/index.php<?php if ($_GET["hacercita"]) echo "?hacercita=".$_GET["hacercita"]; ?>" seamless="true" width="100%" height="700px"></iframe>
                        </div><?php break;
    case "cajabak":      ?><div style="clear: both;" class="block2"><?php include("miconsulnav.php");
                        ?><iframe src="caja/index.php/sales" seamless="true" width="100%" height="700px"></iframe>
                        </div><?php break;
    case "caja":      ?><div style="clear: both;" class="block2"><?php include("miconsulnav.php");
                        ?><iframe src="ncaja/caja.php" seamless="true" width="100%" height="700px"></iframe>
                        </div><?php break;
    case "reportes":      ?><div style="clear: both;" class="block2"><?php include("miconsulnav.php");
                        ?><iframe src="reportes/listing.php" seamless="true" width="100%" height="700px"></iframe>
                        </div><?php break;
    case "wronglogin":  include("wronglogin.php");break;
    default:            include("main/inicio.php");break;
}

include ("main/footer.php"); ?>
<script>
// Antigravity fallback to remove blocking overlays:
$(window).load(function(){
    setTimeout(function(){
        // Remove known overlay ids/classes
        $('#TB_overlay, .ui-widget-overlay, #qLoverlay, .noty_modal').remove();
        // Remove any other fixed overlay covering the document
        $('div').each(function(){
            if($(this).css('position') == 'fixed' || $(this).css('position') == 'absolute'){
                if($(this).width() >= $(window).width() - 50 && $(this).height() >= $(window).height() - 50){
                    if ($(this).attr('id') !== 'noty_top_layout_container') { // don't remove notifications themselves
                        console.log("Removing blocking overlay: ", this);
                        $(this).remove();
                    }
                }
            }
        });
    }, 1000);
});
</script>
</body>
</html>