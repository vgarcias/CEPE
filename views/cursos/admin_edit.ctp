<div class="cursos form">
<?php echo $this->Form->create('Curso');?>
	<fieldset>
 		<legend><?php __('Admin Edit Curso'); ?></legend>
	<?php
		echo $this->Form->input('curso_id');
		echo $this->Form->input('proveedor_id');
		echo $this->Form->input('curso');
		echo $this->Form->input('lugar');
		echo $this->Form->input('horario');
		echo $this->Form->input('categoria_id');
		echo $this->Form->input('descripcion');
		echo $this->Form->input('usuario_id');
		echo $this->Form->input('costo');
	?>
	</fieldset>
<?php echo $this->Form->end(__('Submit', true));?>
</div>
<div class="actions">
	<h3><?php __('Actions'); ?></h3>
	<ul>

		<li><?php echo $this->Html->link(__('Delete', true), array('action' => 'delete', $this->Form->value('Curso.curso_id')), null, sprintf(__('Are you sure you want to delete # %s?', true), $this->Form->value('Curso.curso_id'))); ?></li>
		<li><?php echo $this->Html->link(__('List Cursos', true), array('action' => 'index'));?></li>
		<li><?php echo $this->Html->link(__('List Cursos', true), array('controller' => 'cursos', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Curso', true), array('controller' => 'cursos', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Proveedores', true), array('controller' => 'proveedores', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Proveedor', true), array('controller' => 'proveedores', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Categorias', true), array('controller' => 'categorias', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Categoria', true), array('controller' => 'categorias', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Usuarios', true), array('controller' => 'usuarios', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Usuario', true), array('controller' => 'usuarios', 'action' => 'add')); ?> </li>
	</ul>
</div>