<div class="usuarios form">
<?php echo $this->Form->create('Usuario');?>
	<fieldset>
 		<legend><?php __('Add Usuario'); ?></legend>
	<?php
		echo $this->Form->input('correo_electronico') . "\n";
		echo $this->Html->div('input text',
			$form->label('clave') .
			$form->password('clave')
			) . "\n";     		
		echo $this->Form->input('nombre') . "\n";
		echo $this->Form->input('apellido_paterno') . "\n";
		echo $this->Form->input('apelido_materno') . "\n";
		echo $this->Form->input('nivel_estudios') . "\n";
		echo $this->Form->input('categoria') . "\n";
		echo $this->Form->input('empresa') . "\n";
		echo $this->Form->input('giro') . "\n";
		echo $this->Form->input('puesto') . "\n";
		echo $this->Form->input('direccion') . "\n";
		echo $this->Form->input('colonia') . "\n";
		echo $this->Html->div('input text',
			$form->label('estados') .
			$form->select('estado_id',array($estados),null,array('id'=>'estados'),false)
			) . "\n";     		
		//echo $this->Form->input('estado_id');
		echo $this->Html->div('input text',
			$form->label('ciudades') .
			$form->select('ciudad_id',array(),null,array('id'=>'ciudades'),false)
			) . "\n";     		
		//echo $this->Form->input('ciudad_id');
		echo $this->Form->input('telefono') . "\n";
		echo $this->Form->input('celular') . "\n";
		echo $this->Form->input('nextel') . "\n";
		echo $this->Form->hidden('tipo',array('value'=>'1')) . "\n";
		echo $this->Form->hidden('activo',array('value'=>'1')) . "\n";
		echo $this->Form->input('acepto_condiciones') . "\n";
	?>
	</fieldset>
	
<?php echo $ajax->observeField('estados',array('url'=>'update_ciudad_select','update'=>'ciudades'));?>
	
<?php echo $this->Form->end(__('Submit', true));?>
</div>
<div class="actions">
	<h3><?php __('Actions'); ?></h3>
	<ul>

		<li><?php echo $this->Html->link(__('List Usuarios', true), array('action' => 'index'));?></li>
	</ul>
</div>