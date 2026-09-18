<div class="usuarios form">
<?php echo $this->Form->create('Usuario');?>
	<fieldset>
 		<legend><?php __('Edit Usuario'); ?></legend>
	<?php
		echo $this->Form->input('usuario_id');
		echo $this->Form->input('correo_electronico');
		echo $this->Form->input('clave');
		echo $this->Form->input('nombre');
		echo $this->Form->input('apellido_paterno');
		echo $this->Form->input('apelido_materno');
		echo $this->Form->input('nivel_estudios');
		echo $this->Form->input('categoria');
		echo $this->Form->input('empresa');
		echo $this->Form->input('giro');
		echo $this->Form->input('puesto');
		echo $this->Form->input('direccion');
		echo $this->Form->input('colonia');
		echo $this->Form->input('ciudad_id');
		echo $this->Form->input('telefono');
		echo $this->Form->input('celular');
		echo $this->Form->input('nextel');
		echo $this->Form->input('tipo');
		echo $this->Form->input('activo');
		echo $this->Form->input('acepto_condiciones');
	?>
	</fieldset>
<?php echo $this->Form->end(__('Submit', true));?>
</div>
<div class="actions">
	<h3><?php __('Actions'); ?></h3>
	<ul>

		<li><?php echo $this->Html->link(__('Delete', true), array('action' => 'delete', $this->Form->value('Usuario.usuario_id')), null, sprintf(__('Are you sure you want to delete # %s?', true), $this->Form->value('Usuario.usuario_id'))); ?></li>
		<li><?php echo $this->Html->link(__('List Usuarios', true), array('action' => 'index'));?></li>
	</ul>
</div>