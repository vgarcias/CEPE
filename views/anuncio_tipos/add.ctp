<div class="anuncioTipos form">
<?php echo $this->Form->create('AnuncioTipo');?>
	<fieldset>
 		<legend><?php __('Add Anuncio Tipo'); ?></legend>
	<?php
		echo $this->Form->input('anuncio_tipo');
	?>
	</fieldset>
<?php echo $this->Form->end(__('Submit', true));?>
</div>
<div class="actions">
	<h3><?php __('Actions'); ?></h3>
	<ul>

		<li><?php echo $this->Html->link(__('List Anuncio Tipos', true), array('action' => 'index'));?></li>
		<li><?php echo $this->Html->link(__('List Anuncios', true), array('controller' => 'anuncios', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Anuncio', true), array('controller' => 'anuncios', 'action' => 'add')); ?> </li>
	</ul>
</div>