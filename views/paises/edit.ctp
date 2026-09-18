<div class="paises form">
<?php echo $this->Form->create('Pais');?>
	<fieldset>
 		<legend><?php __('Edit Pais'); ?></legend>
	<?php
		echo $this->Form->input('pais_id');
		echo $this->Form->input('pais');
	?>
	</fieldset>
<?php echo $this->Form->end(__('Submit', true));?>
</div>
<div class="actions">
	<h3><?php __('Actions'); ?></h3>
	<ul>

		<li><?php echo $this->Html->link(__('Delete', true), array('action' => 'delete', $this->Form->value('Pais.pais_id')), null, sprintf(__('Are you sure you want to delete # %s?', true), $this->Form->value('Pais.pais_id'))); ?></li>
		<li><?php echo $this->Html->link(__('List Paises', true), array('action' => 'index'));?></li>
		<li><?php echo $this->Html->link(__('List Estados', true), array('controller' => 'estados', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Estado', true), array('controller' => 'estados', 'action' => 'add')); ?> </li>
	</ul>
</div>