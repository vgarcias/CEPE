<div class="clasificados form">
<?php echo $this->Form->create('Clasificado');?>
	<fieldset>
 		<legend><?php __('Edit Clasificado'); ?></legend>
	<?php
		echo $this->Form->input('clasificado_id');
		echo $this->Form->input('clave_clasificado');
		echo $this->Form->input('categoria_id');
		echo $this->Form->input('proveedor_id');
		echo $this->Form->input('titulo');
		echo $this->Form->input('descripcion');
		echo $this->Form->input('costos');
		echo $this->Form->input('horarios');
		echo $this->Form->input('direccion');
		echo $this->Form->input('ciudad');
		echo $this->Form->input('telefonos');
		echo $this->Form->input('email');
		echo $this->Form->input('url_pagina');
		echo $this->Form->input('sobre_institucion');
		echo $this->Form->input('url_imagen');
		echo $this->Form->input('id_usuario');
		echo $this->Form->input('fecha_inicio');
		echo $this->Form->input('fecha_final');
		echo $this->Form->input('activo');
		echo $this->Form->input('principal');
		echo $this->Form->input('visitas');
	?>
	</fieldset>
<?php echo $this->Form->end(__('Submit', true));?>
</div>
<div class="actions">
	<h3><?php __('Actions'); ?></h3>
	<ul>

		<li><?php echo $this->Html->link(__('Delete', true), array('action' => 'delete', $this->Form->value('Clasificado.clasificado_id')), null, sprintf(__('Are you sure you want to delete # %s?', true), $this->Form->value('Clasificado.clasificado_id'))); ?></li>
		<li><?php echo $this->Html->link(__('List Clasificados', true), array('action' => 'index'));?></li>
		<li><?php echo $this->Html->link(__('List Categorias', true), array('controller' => 'categorias', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Categoria', true), array('controller' => 'categorias', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Proveedores', true), array('controller' => 'proveedores', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Proveedor', true), array('controller' => 'proveedores', 'action' => 'add')); ?> </li>
	</ul>
</div>