<div class="anuncios form">
<?php echo $this->Form->create('Anuncio');?>
	<fieldset>
 		<legend><?php __('Edit Anuncio'); ?></legend>
	<?php
		echo $this->Form->input('anuncio_id');
		echo $this->Form->input('usuario_id');
		echo $this->Form->input('anuncio_tipo_id');
		echo $this->Form->input('titulo');
		echo $this->Form->input('precio');
		echo $this->Form->input('descripcion');
		echo $this->Form->input('url_foto');
		echo $this->Form->input('activo');
		echo $this->Form->input('contacto');
		echo $this->Form->input('fecha_inicio');
	?>
	</fieldset>
<?php echo $this->Form->end(__('Submit', true));?>
</div>
<div class="actions">
	<h3><?php __('Actions'); ?></h3>
	<ul>

		<li><?php echo $this->Html->link(__('Delete', true), array('action' => 'delete', $this->Form->value('Anuncio.anuncio_id')), null, sprintf(__('Are you sure you want to delete # %s?', true), $this->Form->value('Anuncio.anuncio_id'))); ?></li>
		<li><?php echo $this->Html->link(__('List Anuncios', true), array('action' => 'index'));?></li>
		<li><?php echo $this->Html->link(__('List Usuarios', true), array('controller' => 'usuarios', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Usuario', true), array('controller' => 'usuarios', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Anuncio Tipos', true), array('controller' => 'anuncio_tipos', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Anuncio Tipo', true), array('controller' => 'anuncio_tipos', 'action' => 'add')); ?> </li>
	</ul>
</div>