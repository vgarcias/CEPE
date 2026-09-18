<div class="eventos form">
<?php echo $this->Form->create('Evento');?>
	<fieldset>
 		<legend><?php __('Edit Evento'); ?></legend>
	<?php
		echo $this->Form->input('evento_id');
		echo $this->Form->input('proveedor_id');
		echo $this->Form->input('titulo');
		echo $this->Form->input('fecha');
		echo $this->Form->input('hora');
		echo $this->Form->input('fecha_final');
		echo $this->Form->input('hora_final');
		echo $this->Form->input('lugar');
		echo $this->Form->input('admision');
		echo $this->Form->input('costo');
		echo $this->Form->input('clasificacion');
		echo $this->Form->input('descripcion');
		echo $this->Form->input('ciudad_id');
		echo $this->Form->input('telefonos');
		echo $this->Form->input('url_pagina');
		echo $this->Form->input('url_imagen');
		echo $this->Form->input('activo');
		echo $this->Form->input('fecha_publicado');
		echo $this->Form->input('categoria_id');
	?>
	</fieldset>
<?php echo $this->Form->end(__('Submit', true));?>
</div>
<div class="actions">
	<h3><?php __('Actions'); ?></h3>
	<ul>

		<li><?php echo $this->Html->link(__('Delete', true), array('action' => 'delete', $this->Form->value('Evento.evento_id')), null, sprintf(__('Are you sure you want to delete # %s?', true), $this->Form->value('Evento.evento_id'))); ?></li>
		<li><?php echo $this->Html->link(__('List Eventos', true), array('action' => 'index'));?></li>
		<li><?php echo $this->Html->link(__('List Eventos', true), array('controller' => 'eventos', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Evento', true), array('controller' => 'eventos', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Proveedores', true), array('controller' => 'proveedores', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Proveedor', true), array('controller' => 'proveedores', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Ciudades', true), array('controller' => 'ciudades', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Ciudad', true), array('controller' => 'ciudades', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Categorias', true), array('controller' => 'categorias', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Categoria', true), array('controller' => 'categorias', 'action' => 'add')); ?> </li>
	</ul>
</div>