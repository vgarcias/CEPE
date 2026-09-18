<div class="cursos view">
<h2><?php  __('Curso');?></h2>
<?php //echo $varusuario; ?>
	<dl><?php $i = 0; $class = ' class="altrow"';?>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Curso'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $this->Html->link($curso['Curso']['curso'], array('controller' => 'cursos', 'action' => 'view', $curso['Curso']['curso_id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Proveedor'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $this->Html->link($curso['Proveedor']['proveedor'], array('controller' => 'proveedores', 'action' => 'view', $curso['Proveedor']['proveedor_id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Curso'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $curso['Curso']['curso']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Lugar'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $curso['Curso']['lugar']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Horario'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $curso['Curso']['horario']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Categoria'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $this->Html->link($curso['Categoria']['categoria'], array('controller' => 'categorias', 'action' => 'view', $curso['Categoria']['categoria_id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Descripcion'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $curso['Curso']['descripcion']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Usuario'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $this->Html->link($curso['Usuario']['nombre'], array('controller' => 'usuarios', 'action' => 'view', $curso['Usuario']['usuario_id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Costo'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $curso['Curso']['costo']; ?>
			&nbsp;
		</dd>
	</dl>
</div>
<div class="actions">
	<h3><?php __('Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('Edit Curso', true), array('action' => 'edit', $curso['Curso']['curso_id'])); ?> </li>
		<li><?php echo $this->Html->link(__('Delete Curso', true), array('action' => 'delete', $curso['Curso']['curso_id']), null, sprintf(__('Are you sure you want to delete # %s?', true), $curso['Curso']['curso_id'])); ?> </li>
		<li><?php echo $this->Html->link(__('List Cursos', true), array('action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Curso', true), array('action' => 'add')); ?> </li>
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
<div class="related">
	<h3><?php __('Related Cursos');?></h3>
	<?php if (!empty($curso['Curso'])):?>
	<table cellpadding = "0" cellspacing = "0">
	<tr>
		<th><?php __('Curso Id'); ?></th>
		<th><?php __('Proveedor Id'); ?></th>
		<th><?php __('Curso'); ?></th>
		<th><?php __('Lugar'); ?></th>
		<th><?php __('Horario'); ?></th>
		<th><?php __('Categoria Id'); ?></th>
		<th><?php __('Descripcion'); ?></th>
		<th><?php __('Usuario Id'); ?></th>
		<th><?php __('Costo'); ?></th>
		<th class="actions"><?php __('Actions');?></th>
	</tr>
	<?php
		$i = 0;
		foreach ($curso['Curso'] as $curso):
			$class = null;
			if ($i++ % 2 == 0) {
				$class = ' class="altrow"';
			}
		?>
		<tr<?php echo $class;?>>
			<td><?php echo $curso['curso_id'];?></td>
			<td><?php echo $curso['proveedor_id'];?></td>
			<td><?php echo $curso['curso'];?></td>
			<td><?php echo $curso['lugar'];?></td>
			<td><?php echo $curso['horario'];?></td>
			<td><?php echo $curso['categoria_id'];?></td>
			<td><?php echo $curso['descripcion'];?></td>
			<td><?php echo $curso['usuario_id'];?></td>
			<td><?php echo $curso['costo'];?></td>
			<td class="actions">
				<?php echo $this->Html->link(__('View', true), array('controller' => 'cursos', 'action' => 'view', $curso['curso_id'])); ?>
				<?php echo $this->Html->link(__('Edit', true), array('controller' => 'cursos', 'action' => 'edit', $curso['curso_id'])); ?>
				<?php echo $this->Html->link(__('Delete', true), array('controller' => 'cursos', 'action' => 'delete', $curso['curso_id']), null, sprintf(__('Are you sure you want to delete # %s?', true), $curso['curso_id'])); ?>
			</td>
		</tr>
	<?php endforeach; ?>
	</table>
<?php endif; ?>

	<div class="actions">
		<ul>
			<li><?php echo $this->Html->link(__('New Curso', true), array('controller' => 'cursos', 'action' => 'add'));?> </li>
		</ul>
	</div>
</div>
