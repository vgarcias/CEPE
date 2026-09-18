<div class="cursos index">
	<h2><?php __('Admin Cursos');?></h2>
	
	<div class="actions">
	<ul>
		<li><?php echo $this->Html->link(__('New Curso', true), array('action' => 'add')); ?></li>
	</ul>
	</div>
	
	<table>
	<?php
	$i = 1;
	foreach ($cursos as $curso):
		$class = null;
		if ($i++ % 2 == 0) {
			$class = ' class="altrow"';
		}
	?>
	<tr <?php echo $class;?>>
	
		<td><?php echo $this->Html->link($curso['Curso']['curso'], array('controller' => 'cursos', 'action' => 'view', $curso['Curso']['curso_id'])); ?></td>
		<td><?php echo $curso['Curso']['lugar']; ?>&nbsp;
		<?php echo $curso['Curso']['horario']; ?>&nbsp;
		<?php echo $curso['Curso']['costo']; ?>&nbsp;</td>
		<td>
		<?php echo $curso['Categoria']['categoria']; ?></td>
		<td>
		<?php if ($this->Session->check('Usuario')) { ?>
			<?php echo $this->Html->link(__('Edit', true), array('action' => 'edit', $curso['Curso']['curso_id'])); ?>
			<?php echo $this->Html->link(__('Delete', true), array('action' => 'delete', $curso['Curso']['curso_id']), null, sprintf(__('Are you sure you want to delete # %s?', true), $curso['Curso']['curso_id'])); ?>
		<?} ?></td>
	</tr>
<?php endforeach; ?>
	</table>
	<p>
	<?php
	echo $this->Paginator->counter(array(
	'format' => __('Page %page% of %pages%, showing %current% records out of %count% total, starting on record %start%, ending on %end%', true)
	));
	?>	</p>

	<div class="paging">
		<?php echo $this->Paginator->prev('<< ' . __('previous', true), array(), null, array('class'=>'disabled'));?>
	 | 	<?php echo $this->Paginator->numbers();?>
 |
		<?php echo $this->Paginator->next(__('next', true) . ' >>', array(), null, array('class' => 'disabled'));?>
	</div>
</div>
