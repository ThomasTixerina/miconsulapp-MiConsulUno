        <script type="text/javascript">
                        var n = noty({
                      		text: '&iexcl;Hasta pronto!',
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
                                    $.post('caja/index.php/home/logout');
                                }
                            }
                      	});
        </script>
