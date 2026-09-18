<div class="banners form">
<?php echo $this->Form->create('Banner');?>
	<fieldset>
 		<legend><?php __('Admin Add Banner'); ?></legend>
	<?php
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

		<li><?php echo $this->Html->link(__('List Banners', true), array('action' => 'index'));?></li>
	</ul>
</div>