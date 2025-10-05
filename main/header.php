
            <?php if ($_GET["a"]=="udem"){
            $_SESSION["username"]= "UDEM"; 
            $_SESSION["nombre"]= "estas en la UDEM"; }?>
<div class="block1">
    <div class="container_12">
    <!--==============================header=================================-->
        <header>
            <?php if (!isset($_SESSION["username"])) { ?>
            <h1><a class="logo" href="?">MiConsul</a></h1>
            <?php } ?>
    		<div class="login-box">
        		<div class="loginTitle"<?php echo ( isset($_SESSION["username"])? " style='background:#666666;'":""); ?>></div>
    			<div class="loginBody">
                    <?php if (isset($_SESSION["username"])) {
                        ?>
                        <div class='loginParts'><b class="practica" style="font-size:1.2em;"><?php echo htmlentities($_SESSION["consultorio"]); ?></b> &nbsp; &nbsp; 
                        Bienvenid<?php echo $_SESSION["genero"]=="femenino" ? "a" : "o"; ?>, <?php echo htmlentities($_SESSION["nombre"])." ".htmlentities($_SESSION["apellidop"]); ?>.
                             | <a href="logout.php">Desconectar</a></div>
                        
                        <?php
                    } else {
                        ?>
                    <form id="logintopnav" action="login.php" method="POST" name="logintopnav" class="form-inline">
                        <div class="loginParts">
            			<input name="username" type="text" class="input-small loginParts" value="Nombre de usuario" onblur="if(this.value=='') this.value='Nombre de usuario'" onfocus="if(this.value =='Nombre de usuario' ) this.value=''" /></div>
                        <div class="loginParts">
            			<input name="password" type="password" class="input-small loginParts" value="Clave" onblur="if(this.value=='') this.value='clave'" onfocus="if(this.value =='Clave' ) this.value=''" /></div>
            			<div class="loginParts"><input class="btn btn-mini" type="submit" value="Ingresar" /></div>
            			<div class="loginParts"><a href="?a=restaurar">Restaurar contrase&ntilde;a</a> | <a href="?a=registro">Registro</a></div>
                    </form>
                    <?php
                    } ?>
    			</div>								
    		</div>
            <?php if (!isset($_SESSION["username"])) { ?>
            <nav>
                <ul class="sf-menu" id="mainmenu">
                    <li<?php if ($_GET["a"]=="") echo ' class="current"'; ?>><a href="?">Inicio</a></li>
                    <li<?php if ($_GET["a"]=="caracteristicas") echo ' class="current"'; ?>><a href="?a=caracteristicas">Caracter&iacute;sticas</a>
                        <ul>
                            <li><a href="#">Administraci&oacute;n</a>
                                <ul>
                                    <li><a href="#">Personal</a>
                                        <ul>
                                            <li><a href="?a=caracteristicas">Comisiones</a></li>
                                        </ul></li>
                                    <li><a href="?a=caracteristicas">Sucursales</a></li>
                                    <li><a href="?a=caracteristicas">Servicios</a></li>
                                    <li><a href="?a=caracteristicas">Materiales</a></li>
                                </ul>
                            </li>
                            <li><a href="?a=caracteristicas">Historia m&eacute;dica</a></li>
                            <li><a href="#">Historia dental</a>
                                <ul>                            
                                    <li><a href="?a=caracteristicas">Odontograma</a></li>
                                    <li><a href="?a=caracteristicas">Periodontograma</a></li>
                                </ul>
                            </li>
                            <li><a href="?a=caracteristicas">Notas de evoluci&oacute;n</a></li>
                            <li><a href="?a=caracteristicas">Planes de tratamiento</a></li>
                            <li><a href="?a=caracteristicas">Agenda</a></li>
                            <li><a href="?a=caracteristicas">Reportes</a></li>
                            <li><a href="?a=caracteristicas">Comunicaci&oacute;n</a></li>
                        </ul>
                    </li>
                    <li<?php if ($_GET["a"]=="precio") echo ' class="current"'; ?>><a href="?a=precio">Precio</a></li>
                    <li<?php if ($_GET["a"]=="faq") echo ' class="current"'; ?>><a href="?a=faq">Preguntas frecuentes</a></li>
                    <li class="bgi_none"<?php if ($_GET["a"]=="faq") echo ' class="current"'; ?>><a href="?a=contacto">Contacto</a></li>
                </ul>
                <script type="text/javascript">	jQuery(document).ready(function(){jQuery('#mainmenu').superfish();});</script>
            </nav>
            <?php } ?>
            <div class="clear"></div>
        </header>
        <?php if (empty($_GET["a"])&& (!isset($_SESSION["username"]))) include ("main/slider.php"); ?>
	</div>        
</div>