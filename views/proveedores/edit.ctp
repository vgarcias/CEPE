<div class="proveedores form">
<?php echo $this->Form->create('Proveedor');?>
	<fieldset>
 		<legend><?php __('Edit Proveedor'); ?></legend>
	<?php
		echo $this->Form->input('proveedor_id');
		echo $this->Form->input('usuario_id');
		echo $this->Form->input('proveedor');
		echo $this->Form->input('cargo');
		echo $this->Form->input('codigo_postal');
		echo $this->Form->input('ciudad_id');
		echo $this->Form->input('direccion');
		echo $this->Form->input('rfc');
		echo $this->Form->input('razon_social');
		echo $this->Form->input('telefono');
		echo $this->Form->input('email');
		echo $this->Form->input('pagina_web');
		echo $this->Form->input('descripcion');
		echo $this->Form->input('img_archivo');
		echo $this->Form->input('acepto_condicion');
		echo $this->Form->input('fecha_solicitud');
		echo $this->Form->input('relevancia');
	?>
	</fieldset>
<?php echo $this->Form->end(__('Submit', true));?>
</div>
<div class="actions">
	<h3><?php __('Actions'); ?></h3>
	<ul>

		<li><?php echo $this->Html->link(__('Delete', true), array('action' => 'delete', $this->Form->value('Proveedor.proveedor_id')), null, sprintf(__('Are you sure you want to delete # %s?', true), $this->Form->value('Proveedor.proveedor_id'))); ?></li>
		<li><?php echo $this->Html->link(__('List Proveedores', true), array('action' => 'index'));?></li>
		<li><?php echo $this->Html->link(__('List Usuarios', true), array('controller' => 'usuarios', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Usuario', true), array('controller' => 'usuarios', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Ciudades', true), array('controller' => 'ciudades', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Ciudad', true), array('controller' => 'ciudades', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Clasificados', true), array('controller' => 'clasificados', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Clasificado', true), array('controller' => 'clasificados', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Eventos', true), array('controller' => 'eventos', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Evento', true), array('controller' => 'eventos', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Proveedor Categorias', true), array('controller' => 'proveedor_categorias', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Proveedor Categoria', true), array('controller' => 'proveedor_categorias', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Trabajos', true), array('controller' => 'trabajos', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Trabajo', true), array('controller' => 'trabajos', 'action' => 'add')); ?> </li>
	</ul>
</div>