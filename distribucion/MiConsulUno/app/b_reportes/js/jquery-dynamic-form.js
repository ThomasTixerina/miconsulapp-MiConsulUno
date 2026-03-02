
$(function () {
	$('#plus').click(function () {

			lc=lc+1;
			if(lc==1){
			contenedor='#fcontendor';
			}else{
			contenedor='#fcontendor'+(lc-1);
			}
			
			newElem = $('#fcontendor').clone().attr('id', 'fcontendor'+(lc) ).insertAfter(contenedor).fadeIn('slow'); 

		    var newaddress= $("#fcontendor"+lc);
		    newaddress.find('input,textarea,select').each(function() {
			    name = $(this).attr('name');
			    $(this).attr('name', name + '_' + lc);
			    $(this).attr('id', name + '_' + lc);
		    });

		$('#minus').show();

		if (lc == 10)
		$('#plus').hide();
	});

	$('#minus').click(function () {


			if (lc  > 0){
			 $('#fcontendor' + lc).slideUp('slow', function () {$(this).remove(); });
			 lc=lc-1;
			}

			if(lc == 0){
			$('#minus').hide();
			}

	});

    $('#plus').show();
	$('#minus').hide();
});