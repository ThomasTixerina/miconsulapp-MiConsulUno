<div class="field_row clearfix">	
<?php echo form_label($this->lang->line('common_first_name').':', 'first_name',array('class'=>'required')); ?>
<input type="hidden" name="verificado" id="verificado" class="validate[required]">
<input type="hidden" name="mismocorreo" id="mismocorreo" class="validate[required]" value="0">
	<?php echo form_input(array(
		'name'=>'first_name',
		'id'=>'first_name',
        'class'=>'validate[required]',
		'value'=>$person_info->first_name)
	);?>
	</div>
</div>
<div class="field_row clearfix">	
<?php echo form_label($this->lang->line('common_last_name').':', 'last_name',array('class'=>'required')); ?>
	<div class='form_field'>
	<?php echo form_input(array(
		'name'=>'last_name',
		'id'=>'last_name',
		'class'=>'validate[required]',
        'value'=>$person_info->last_name)
	);?>
	</div>
</div>
<div class="field_row clearfix">	
<?php echo form_label($this->lang->line('common_last_name2').':', 'last_name2',array('class'=>'required')); ?>
	<div class='form_field'>
	<?php echo form_input(array(
		'name'=>'last_name2',
		'id'=>'last_name2',
        'class'=>'validate[required]',
		'value'=>$person_info->last_name2)
	);?>
	</div>
</div>


<div class="field_row clearfix">    
<?php echo form_label($this->lang->line('common_email').':', 'email',array('class'=>'required')); ?>
    <div class='form_field'>
    <?php echo form_input(array(
        'name'=>'email',
        'id'=>'email',
        'value'=>$person_info->email)
    );?>
    </div>
</div>
<div id="bloquecorreo" style="display: none">
    <div class="field_row clearfix">
    <div class="required">Este correo ya esta en la base de datos<br>Desea volverlo a utilizar:</div>
        <label for="email" class="required">&nbsp;</label>
        <div class='form_field'>
            <input type="radio" name="verificacion1" value="0" checked>No volver a utilizar<br>
            <input type="radio" name="verificacion1" value="1"> Utilizar el correo
        </div>
    </div>
    <div class="field_row clearfix">
    <?php echo form_label('Es familiar del paciente:','nada',array('class'=>'required')); ?>
        <div class='form_field'>
            <input type="radio" name="esfamiliar" value="0" checked> No es Familiar<br>
            <input type="radio" name="esfamiliar" value="1"> Si es familiar
        </div>
    </div>
</div>


<div class="field_row clearfix">
<?php echo form_label('fecha de nacimiento:', 'nacimiento',array('class'=>'required')); ?>
    <div class='form_field'>
    <?php echo form_input(array(
        'name'=>'nacimiento',
        'id'=>'nacimiento',
        'value'=>$person_info->nacimiento)
    );?>
    </div>
</div>
<div class="field_row clearfix" id="resultado"></div>
<div class="field_row clearfix" id="coincidencia"></div>
<div class="field_row clearfix">	
<?php echo form_label('G&eacute;nero:', 'genero'); ?>
	<div class='form_field'>
	masculino <?php echo form_radio('genero', 'masculino', $person_info->genero == 'masculino' ? TRUE : (boolean)$person_info->genero);?>
	| femenino <?php echo form_radio('genero', 'femenino', $person_info->genero == 'femenino' ? TRUE : (boolean)$person_info->genero);?>
	</div>
</div>


<div class="field_row clearfix">	
<?php echo form_label($this->lang->line('common_phone_number').':', 'phone_number',array('class'=>'required')); ?>
	<div class='form_field'>
	<?php echo form_input(array(
		'name'=>'phone_number',
		'id'=>'phone_number',
        'class'=>'validate[required]',
		'value'=>$person_info->phone_number));?>
	</div>
</div>

<div class="field_row clearfix">	
<?php echo form_label('Celular:', 'celular'); ?>
	<div class='form_field'>
	<?php echo form_input(array(
		'name'=>'celular',
		'id'=>'celular',
		'value'=>$person_info->celular));?>
	</div>
</div>

<div class="field_row clearfix">	
<?php echo form_label($this->lang->line('common_address_1').':', 'address_1',array('class'=>'required')); ?>
	<div class='form_field'>
	<?php echo form_input(array(
		'name'=>'address_1',
		'id'=>'address_1',
		'value'=>$person_info->address_1));?>
	</div>
</div>

<div class="field_row clearfix">	
<?php echo form_label('Colonia:', 'address_2',array('class'=>'required')); ?>
	<div class='form_field'>
    <?php echo form_input(array(
        'name'=>'address_2',
        'id'=>'address_2',
        'class'=>'validate[required]',
        'value'=>$person_info->address_2));?>	
       <input type="hidden" name="id_colonia" id="id_colonia">
	</div>
</div>

<div class="field_row clearfix">	
<?php echo form_label($this->lang->line('common_zip').':', 'zip'); ?>
	<div class='form_field'>
	<?php echo form_input(array(
		'name'=>'zip',
		'id'=>'zip',
		'value'=>$person_info->zip,
        'readonly'=>'readonly')
        );?>
	</div>
</div>


<div class="field_row clearfix">	
<?php echo form_label($this->lang->line('common_comments').':', 'comments'); ?>
	<div class='form_field'>
	<?php echo form_textarea(array(
		'name'=>'comments',
		'id'=>'comments',
		'value'=>$person_info->comments,
		'rows'=>'5',
		'cols'=>'17')		
	);?>
	</div>
</div>