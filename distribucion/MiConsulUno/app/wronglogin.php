<?php //defined( '_JEXEC') or die; ?>
<div class="block2">
	<div class="container_12">
    <!--==============================content================================-->
        <section id="content">
            <div class="container_12">
                <div class="wrapper">
                    <article class="grid_12">

	<div id="divlogin">
		<form id="login" action="login.php" method="POST" name="login">
			<table>
				<tr>
					<td>
						Nombre de usuario:
					</td>
					<td>
						<input name="username" type="text" />
					</td>
				</tr>
				<tr>
					<td>
						Contrase&ntilde;a:
					</td>
					<td>
						<input name="password" type="password" />
					</td>
				</tr>
				<tr>
					<td colspan="2">
						<input type="submit" class="btn btn-primary btn-large" value="Acceso" />
					</td>
				</tr>
				<tr>
					<td colspan="2">
						<br />
						<a href="?a=restaurar">Restaurar contrase&ntilde;a</a>
					</td>
				</tr>
			</table>
		</form>
	</div>
    
    
                        </article>
                </div>
            </div>
        </section>
    </div>
</div>
        <script type="text/javascript">
                        var n = noty({
                      		text: 'Usuario/contrase&ntilde;a incorrecto/a. Por favor intente de nuevo.',
                      		type: 'error',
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
                            callback: {}
                      	});
        </script>
