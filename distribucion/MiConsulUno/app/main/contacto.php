
	 <script type="text/javascript" src="js/forms.js"></script><div class="block2">
	<div class="container_12">
    <!--==============================content================================-->
        <script type="text/javascript">
        $(document).ready(function(){
            $("#contact-form").submit(function(){
                var str = $(this).serialize();
                $.ajax({
                    type: "POST",
                    url: "main/contact_process.php",
                    data: str,
                    success: function(msg){
                        $("#note").ajaxComplete(function(event, request, settings){
                        if(msg == 'OK'){
                            result = '<div class="control-group success"><span class="help-inline">Mensaje enviado. &iexcl;Gracias!</span></div>';
                            $("#contact-form").hide();
                        }else if (msg == 'NOTOK'){
                            result = '<div class="control-group error"><span class="help-inline">Hubo un error al enviar el mensaje.<br/>Intente m&aacute;s tarde.</span></div>';
                        }else{
                            result = msg;
                        }
                        $(this).hide();
                        $(this).html(result).slideDown("slow");
                        $(this).html(result);
                        });
                    }
                });
                return false;
            });
        });
        </script>
        <section id="content">
            <div class="container_12">
                <div class="wrapper">
                    <?php /* <article class="grid_4">
                    	<h2 class="ind1"><span>Informaci&oacute;n</span></h2>
                        <span class="map_wrapper"><iframe id="map_canvas" width="300" height="300" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.com/maps?f=q&amp;source=s_q&amp;hl=en&amp;geocode=&amp;q=monterrey,+Mexico&amp;aq=&amp;sll=25.481789,-99.814151&amp;sspn=5.353946,10.733643&amp;t=m&amp;ie=UTF8&amp;hq=&amp;hnear=Monterrey,+Nuevo+Le%C3%B3n,+Mexico&amp;ll=25.673247,-100.309124&amp;spn=0.023207,0.025749&amp;z=14&amp;iwloc=A&amp;output=embed"></iframe>
                        </span>
						<dl class="adress">
                          <dt><strong class="black">Monterrey, Nuevo Le&oacute;n<br />M&eacute;xico</strong></dt>
                          <dd><span>Tel&eacute;fono:</span>+52 818 000 0000</dd>
                          <dd><span>FAX:</span>+52 818 000 0000</dd>
                          <dd>E-mail: <a href="#">miconsul<img src="images/at.png" style="vertical-align:middle;"/>miconsul.com</a></dd>
                        </dl>
                    </article>
                    */?>
                    <article class="grid_8 last-col">
                    	<h2 class="ind1"><span>Cont&aacute;ctenos</span></h2>
                        <div id="note"></div>
                        <form id="contact-form" class="form-horizontal">
                         <fieldset>
                            <div class="control-group">
                                <label class="control-label" for="name">Nombre</label>
                                <div class="controls">
                                  <input class="input-block-level" type="text" name="name" placeholder="Nombre">
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="email">E-mail</label>
                                <div class="controls">
                                  <input class="input-block-level" type="text" name="email" placeholder="E-mail">
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="phone">Tel&eacute;fono</label>
                                <div class="controls">
                                  <input class="input-block-level" type="text" name="phone" placeholder="Tel&eacute;fono">
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="message">Mensaje</label>
                                <div class="controls">
                                  <textarea class="input-block-level" rows="5" name="message" placeholder="Mensaje"></textarea>
                                </div>
                            </div>
                              <div class="buttons2">
                                  <input type="reset" class="btn btn-warning" value="Borrar"/>
                                  <input type="submit" class="btn btn-primary" value="Enviar"/>
                              </div>
                          </fieldset>
                      </form>
                    </article>
                </div>
            </div>
        </section>
    </div>
</div>