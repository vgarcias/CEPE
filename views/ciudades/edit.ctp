<div class="ciudades form">
<?php echo $this->Form->create('Ciudad');?>
	<fieldset>
 		<legend><?php __('Edit Ciudad'); ?></legend>
	<?php
		echo $this->Form->input('ciudad_id');
		echo $this->Form->input('ciudad');
		echo $this->Form->input('estado_id');
	?>
	</fieldset>
<?php echo $this->Form->end(__('Submit', true));?>
</div>
<div class="actions">
	<h3><?php __('Actions'); ?></h3>
	<ul>

		<li><?php echo $this->Html->link(__('Delete', true), array('action' => 'delete', $this->Form->value('Ciudad.ciudad_id')), null, sprintf(__('Are you sure you want to delete # %s?', true), $this->Form->value('Ciudad.ciudad_id'))); ?></li>
		<li><?php echo $this->Html->link(__('List Ciudades', true), array('action' => 'index'));?></li>
		<li><?php echo $this->Html->link(__('List Estados', true), array('controller' => 'estados', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Estado', true), array('controller' => 'estados', 'action' => 'add')); ?> </li>
	</ul>
</div>