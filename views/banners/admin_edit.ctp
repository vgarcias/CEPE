<div class="banners form">
<?php echo $this->Form->create('Banner');?>
	<fieldset>
 		<legend><?php __('Admin Edit Banner'); ?></legend>
	<?php
		echo $this->Form->input('id_banner');
		echo $this->Form->input('ruta');
		echo $this->Form->input('url');
		echo $this->Form->input('textoalterno');
	?>
	</fieldset>
<?php echo $this->Form->end(__('Submit', true));?>
</div>
<div class="actions">
	<h3><?php __('Actions'); ?></h3>
	<ul>

		<li><?php echo $this->Html->link(__('Delete', true), array('action' => 'delete', $this->Form->value('Banner.id_banner')), null, sprintf(__('Are you sure you want to delete # %s?', true), $this->Form->value('Banner.id_banner'))); ?></li>
		<li><?php echo $this->Html->link(__('List Banners', true), array('action' => 'index'));?></li>
	</ul>
</div>