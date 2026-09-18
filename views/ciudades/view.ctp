<div class="ciudades view">
<h2><?php  __('Ciudad');?></h2>
	<dl><?php $i = 0; $class = ' class="altrow"';?>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Ciudad Id'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $ciudad['Ciudad']['ciudad_id']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Ciudad'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $ciudad['Ciudad']['ciudad']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Estado'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $this->Html->link($ciudad['Estado']['estado'], array('controller' => 'estados', 'action' => 'view', $ciudad['Estado']['estado_id'])); ?>
			&nbsp;
		</dd>
	</dl>
</div>
<div class="actions">
	<h3><?php __('Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('Edit Ciudad', true), array('action' => 'edit', $ciudad['Ciudad']['ciudad_id'])); ?> </li>
		<li><?php echo $this->Html->link(__('Delete Ciudad', true), array('action' => 'delete', $ciudad['Ciudad']['ciudad_id']), null, sprintf(__('Are you sure you want to delete # %s?', true), $ciudad['Ciudad']['ciudad_id'])); ?> </li>
		<li><?php echo $this->Html->link(__('List Ciudades', true), array('action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Ciudad', true), array('action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Estados', true), array('controller' => 'estados', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Estado', true), array('controller' => 'estados', 'action' => 'add')); ?> </li>
	</ul>
</div>
