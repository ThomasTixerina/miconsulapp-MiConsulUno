<?php
include("db.php");
$sql = mysqli_query("SELECT practica_id,cargo FROM users WHERE username='".$_SESSION["username"]."' AND password='".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];
if (isset($practica_id)){

?>
<div class="miconsulnav">
  <ul>
    <?php if ($row["cargo"]=="1"){ ?><li<?php if ($_GET["a"]=="administracion") echo ' class="currnav"'; ?>> <a href="index.php?a=administracion">Administraci&oacute;n</a></li><?php }?>
    <?php //if ($row["cargo"]=="1"||$row["cargo"]=="2"||$row["cargo"]=="4"){ ?><li<?php if ($_GET["a"]=="expediente") echo ' class="currnav"'; ?>>     <a href="index.php?a=expediente">Pacientes</a></li><?php //}?>
    <?php if ($row["cargo"]=="1"||$row["cargo"]=="2"||$row["cargo"]=="3"){ ?><li<?php if ($_GET["a"]=="caja") echo ' class="currnav"'; ?>>           <a href="index.php?a=caja">Caja</a></li><?php }?>
    <?php if ($row["cargo"]=="1"||$row["cargo"]=="2"||$row["cargo"]=="3"){ ?><li<?php if ($_GET["a"]=="reportes") echo ' class="currnav"'; ?>>           <a href="index.php?a=reportes">Reportes</a></li><?php }?>
    <li<?php if ($_GET["a"]=="agenda") echo ' class="currnav"'; ?>>         <a href="index.php?a=agenda">Agenda</a></li>
    <li<?php if ($_GET["a"]=="micuenta") echo ' class="currnav"'; ?>>         <a href="index.php?a=micuenta">Mi cuenta</a></li>
  </ul>
  <div id="reloj" class="f_right" style="width: 50px;"></div>
</div>
<script type="text/javascript">
var serverDate;
function getServerDate(){
serverDate=new Date("<?php echo date("Y-m-d H:i:s");?>");
}

function tick(){
serverDate.setSeconds(serverDate.getSeconds()+1); 
var min = serverDate.getMinutes();
if (min<10) min="0"+min;
var sec = serverDate.getSeconds();
if (sec<10) sec="0"+sec;
$("#reloj").text(serverDate.getHours() + ":" + min + ":" + sec);
}

window.onload=function(){
getServerDate();
setInterval("tick()", 1000);
}</script>
 <?php
}else {
    require("wronglogin.php");
exit;
}
?>