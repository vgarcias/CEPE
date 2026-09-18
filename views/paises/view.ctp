<div class="paises view">
<h2><?php  __('Pais');?></h2>
	<dl><?php $i = 0; $class = ' class="altrow"';?>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Pais Id'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $pais['Pais']['pais_id']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Pais'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $pais['Pais']['pais']; ?>
			&nbsp;
		</dd>
	</dl>
</div>
<div class="actions">
	<h3><?php __('Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('Edit Pais', true), array('action' => 'edit', $pais['Pais']['pais_id'])); ?> </li>
		<li><?php echo $this->Html->link(__('Delete Pais', true), array('action' => 'delete', $pais['Pais']['pais_id']), null, sprintf(__('Are you sure you want to delete # %s?', true), $pais['Pais']['pais_id'])); ?> </li>
		<li><?php echo $this->Html->link(__('List Paises', true), array('action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Pais', true), array('action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Estados', true), array('controller' => 'estados', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Estado', true), array('controller' => 'estados', 'action' => 'add')); ?> </li>
	</ul>
</div>
<div class="related">
	<h3><?php __('Related Estados');?></h3>
	<?php if (!empty($pais['Estado'])):?>
	<table cellpadding = "0" cellspacing = "0">
	<tr>
		<th><?php __('Estado Id'); ?></th>
		<th><?php __('Estado'); ?></th>
		<th><?php __('Pais Id'); ?></th>
		<th class="actions"><?php __('Actions');?></th>
	</tr>
	<?php
		$i = 0;
		foreach ($pais['Estado'] as $estado):
			$class = null;
			if ($i++ % 2 == 0) {
				$class = ' class="altrow"';
			}
		?>
		<tr<?php echo $class;?>>
			<td><?php echo $estado['estado_id'];?></td>
			<td><?php echo $estado['estado'];?></td>
			<td><?php echo $estado['pais_id'];?></td>
			<td class="actions">
				<?php echo $this->Html->link(__('View', true), array('controller' => 'estados', 'action' => 'view', $estado['estado_id'])); ?>
				<?php echo $this->Html->link(__('Edit', true), array('controller' => 'estados', 'action' => 'edit', $estado['estado_id'])); ?>
				<?php echo $this->Html->link(__('Delete', true), array('controller' => 'estados', 'action' => 'delete', $estado['estado_id']), null, sprintf(__('Are you sure you want to delete # %s?', true), $estado['estado_id'])); ?>
			</td>
		</tr>
	<?php endforeach; ?>
	</table>
<?php endif; ?>

	<div class="actions">
		<ul>
			<li><?php echo $this->Html->link(__('New Estado', true), array('controller' => 'estados', 'action' => 'add'));?> </li>
		</ul>
	</div>
</div>
