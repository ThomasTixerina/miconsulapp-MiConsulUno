<?php
define('sin_uso',0);
date_default_timezone_set("America/Monterrey");
include_once('form_helper.php');
error_reporting(0);
include_once('sales.php');

extract($data);
if($a=='complete' || $a=='suspend'){
    include_once('ticket.php');
}elseif($a=='anticipo' || $a=='suspended'){
    include_once('suspended.php');

}else{
    include_once('captura.php');

}
?>
