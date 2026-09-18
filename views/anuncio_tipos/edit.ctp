<div class="anuncioTipos form">
<?php echo $this->Form->create('AnuncioTipo');?>
	<fieldset>
 		<legend><?php __('Edit Anuncio Tipo'); ?></legend>
	<?php
		echo $this->Form->input('anuncio_tipo_id');
		echo $this->Form->input('anuncio_tipo');
	?>
	</fieldset>
<?php echo $this->Form->end(__('Submit', true));?>
</div>
<div class="actions">
	<h3><?php __('Actions'); ?></h3>
	<ul>

		<li><?php echo $this->Html->link(__('Delete', true), array('action' => 'delete', $this->Form->value('AnuncioTipo.anuncio_tipo_id')), null, sprintf(__('Are you sure you want to delete # %s?', true), $this->Form->value('AnuncioTipo.anuncio_tipo_id'))); ?></li>
		<li><?php echo $this->Html->link(__('List Anuncio Tipos', true), array('action' => 'index'));?></li>
		<li><?php echo $this->Html->link(__('List Anuncios', true), array('controller' => 'anuncios', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Anuncio', true), array('controller' => 'anuncios', 'action' => 'add')); ?> </li>
	</ul>
</div>