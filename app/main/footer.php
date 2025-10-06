<div class="block3">
    <div class="container_12">
       	<footer>
				<div class="wrapper">
                
            <?php if (!isset($_SESSION["username"])) { ?>
					  <div class="grid_6">
							<div class="title">MiConsul en breve</div>
            					MiConsul busca ser una herramienta integral y total para
                                administrar el consultorio dental. Creemos que un consultorio 
                                eficiente y exitoso es aquel que mantiene organizada la informaci&oacute;n
                                de los servicios, los pacientes y el equipo de trabajo.
					  </div>
					  <div class="grid_3">
						  <div class="title" id="contacto">Contactos</div>
							<ul class="social">
								<li>
									<a href="http://twitter.com/Mi_Consul"><figure><img src="images/soc1.png" width="31" height="24" alt=""></figure>
									S&iacute;ganos en Twitter</a>
								 </li>
								 <li>
									<a href="http://facebook.com/MiConsul"><figure><img src="images/soc2.png" width="31" height="26" alt=""></figure>
									Agr&eacute;guenos en Facebook</a>
								 </li>
								 <?php /*<li>
									<a href="#"><figure><img src="images/soc3.png" width="31" height="26" alt=""></figure>
									Subscr&iacute;base a nuestro blog</a>
								 </li>
                                 */?>
								 <li class="cont_item m_bottom_zero">
									<a href="mailto:miconsul@miconsul.com"><figure><img src="images/soc4.png" width="31" height="20" alt=""></figure>
									Env&iacute;enos un e-mail</a>
								 </li>
							</ul>
					  </div>
                      
                        
                        <?php } ?>
                        
					  <div class="grid_3 privacy last-col">
						<?php if (!isset($_SESSION["username"])) { ?><div class="title">Legal</div><?php } ?>
							<span class="reg">MiConsul</span>&reg; 2013 <br />
                            Una marca de <span class="reg">The Systems S.C.</span><br />
                            <a href="?a=privacidad">Pol&iacute;tica de privacidad</a><br />
                            <a href="?a=tos">T&eacute;rminos de uso</a><br />
					  </div>
				 </div>
        </footer>
    </div>
</div>