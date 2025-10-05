<?php
    if (isset($_SESSION)){
        ?>
        <script type="text/javascript">
                        var n = noty({
                      		text: '&iexcl;Bienvenid<?php echo $_SESSION["genero"]=="femenino"?"a":"o"; ?>, <i><?php echo htmlentities($_SESSION['nombre']); ?></i>!',
                      		type: 'success',
                            dismissQueue: true,
                      		layout: 'top',
                            template: '<div class="noty_message"><span class="noty_text"></span><div class="noty_close"></div></div>',
                            animation: {
                                open: {height: 'toggle'},
                                close: {height: 'toggle'},
                                easing: 'swing',
                                speed: 500 // opening & closing animation speed
                            },
                            timeout: 5000,
                            closeWith: ['hover'], // ['click', 'button', 'hover']
                            callback: {
                                onShow: function() {
                                    $.post('caja/index.php/login', {username:"<?php echo $_SESSION["username"]; ?>", password:"<?php echo $_SESSION["password"]; ?>"});
                                }
                            }
                      	});
        </script>
    <?php
    
    //echo "<pre>".print_r($_SESSION)."</pre>";
    //require_once('expediente.php');
    }
    ?>
    <?php //<div style="font-size: 2em;padding:100px;left: 50%;margin-left:auto;margin-right:auto;">&iexcl;Observa una prueba piloto del sistema de <a href="index.php?a=expediente&t=crear">Expediente Electr&oacute;nico</a>!</div>
    ?>