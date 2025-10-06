<?php 
//$this->load->view("partial/header"); 
?>

<?php
echo form_open('customers/save/'.$person_info->person_id,array('id'=>'customer_form'));
?>
<div id="required_fields_message"><?php echo $this->lang->line('common_fields_required_message'); ?></div>
<ul id="error_message_box"></ul>
<fieldset id="customer_basic_info">
<legend><?php echo $this->lang->line("customers_basic_information"); ?></legend>
<?php $this->load->view("people/form_basic_info"); ?>

<?php
echo form_submit(array(
	'name'=>'submit',
	'id'=>'submit',
	'value'=>$this->lang->line('common_submit'),
	'class'=>'btn btn-primary float_right') //'submit_button float_right')
);
?>
</fieldset>
<?php 
echo form_close();
?>
<script type='text/javascript'>

//validation and submit handling
$(document).ready(function()
{

$("#nacimiento").DatePicker({
    format:'Y-m-d',
date:"<?php echo date("Y-m-d",time());?>",
    current:"<?php echo date("Y-m-d",time());?>",
    starts: 1,
    position: 'r',
onBeforeShow: function(){
    if($('#nacimiento').val()==""){
    $('#nacimiento').DatePickerSetDate("<?php echo date("Y-m-d",time());?>", true);
}else {
    $('#nacimiento').DatePickerSetDate($('#nacimiento').val(), true);
}
},
onChange: function(formated, dates){
    $('#nacimiento').val(formated);

    }
    });


$("#address_2").autocomplete(
            "<?php echo base_url();?>../expediente/colonias.php",
            {
      minLength: 2, max:100}
        );
        
    $("#address_2").result(function(event, data, formatted)
    {
    //    $("#item").val("");
    if (data!='') {
          var n=data[1].split("_");
          $('#customer_form input[name=id_colonia]').val(n[0]);
          $('#customer_form input[name=zip]').val(n[1]);
    }
    });    


    
        $("#customer_form input[name=first_name], #customer_form input[name=last_name], #customer_form input[name=last_name2], #customer_form input[name=email], #customer_form input[name=phone_number]").change(function(){
        var nombre = $('#customer_form input[name=first_name]').val();
        var apellidop = $('#customer_form input[name=last_name]').val();
        var apellidom = $('#customer_form input[name=last_name2]').val();
        var email = $('#customer_form input[name=email]').val();
        var phone = $('#customer_form input[name=phone_number]').val();
        
        var parametros = {
            "nombre" : nombre,
            "apellidop" : apellidop,
            "apellidom" : apellidom,
            "email" : email,
            "phone" : phone
        };

         $.ajax({
                    data:  parametros,
                    url:   '<?php echo base_url();?>../expediente/verificar.php',
                    type:  'post',
                    beforeSend: function () {
                            $("#resultado").html("Procesando, espere por favor...");
                    },
                    success:  function (response) {
                            if(response!='Correcto' && response!='correo' ){
                                $("#resultado").html(response);
                                  $('#customer_form input[name=verificado]').val(null);
                                $('#customer_form input[name=mismocorreo]').val(null);
                                 $('#bloquecorreo').hide();
                            } else if(response=='correo'){
                                $('#customer_form input[name=mismocorreo]').val(1);
                                $('#customer_form input[name=verificado]').val(1);
                                $('#bloquecorreo').show(1000);
                            }else{
                                  $("#resultado").html("Paciente valido");
                                  $('#customer_form input[name=verificado]').val(1);
                                $('#customer_form input[name=mismocorreo]').val(null);
                                $('#bloquecorreo').hide();
                                }
                    }
            });
         $.ajax({
                    data:  parametros,
                    url:   '<?php echo base_url();?>../expediente/coincidencias.php',
                    type:  'post',
                    beforeSend: function () {
                            $("#coincidencia").html("Procesando, espere por favor...");
                    },
                    success:  function (response) {
                             $("#coincidencia").html(response);
                    }
            });
    });

    
    
    
    
    
	$('#customer_form').validate({
		submitHandler:function(form)
		{
            if($("#mismocorreo").val()==1){

               if($('input[name=verificacion1]:checked', '#customer_form').val() !=1 || $('input[name=esfamiliar]:checked', '#customer_form').val() !=1 ){
                    alert('No se puede utilizar ese correo');
                    return;
                }
            }

			$(form).ajaxSubmit({
			success:function(response)
			{
				tb_remove();
				post_person_form_submit(response);
			},
			dataType:'json'
		});

		},
		errorLabelContainer: "#error_message_box",
 		wrapper: "li",
		rules: 
		{
			first_name: "required",
            last_name: "required",
			last_name2: "required",
            email: "required",
            phone_number: "required",
            address_1: "required",
            address_2: "required",
            verificado: "required"
   		},
		messages: 
		{
     		first_name: "<?php echo $this->lang->line('common_first_name_required'); ?>",
             last_name: "<?php echo $this->lang->line('common_last_name_required'); ?>",
             last_name2: "Apellido materno <?php echo $this->lang->line('common_required'); ?>",
             email: "Correo requerido",
             phone_number: "Telefono de contacto requerido",
             address_1: "Calle y numero requerido",
             address_2: "Colonia requerida",
     		verificado: "El usuario no esta verificado"
		}
	});
});
</script>