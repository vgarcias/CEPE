<div class="usuarios index">
	<h2><?php __('Usuarios');?></h2>
	<table cellpadding="0" cellspacing="0">
	<tr>
			<th><?php echo $this->Paginator->sort('usuario_id');?></th>
			<th><?php echo $this->Paginator->sort('correo_electronico');?></th>
			<th><?php echo $this->Paginator->sort('clave');?></th>
			<th><?php echo $this->Paginator->sort('nombre');?></th>
			<th><?php echo $this->Paginator->sort('apellido_paterno');?></th>
			<th><?php echo $this->Paginator->sort('apelido_materno');?></th>
			<th><?php echo $this->Paginator->sort('nivel_estudios');?></th>
			<th><?php echo $this->Paginator->sort('categoria');?></th>
			<th><?php echo $this->Paginator->sort('empresa');?></th>
			<th><?php echo $this->Paginator->sort('giro');?></th>
			<th><?php echo $this->Paginator->sort('puesto');?></th>
			<th><?php echo $this->Paginator->sort('direccion');?></th>
			<th><?php echo $this->Paginator->sort('colonia');?></th>
			<th><?php echo $this->Paginator->sort('ciudad_id');?></th>
			<th><?php echo $this->Paginator->sort('telefono');?></th>
			<th><?php echo $this->Paginator->sort('celular');?></th>
			<th><?php echo $this->Paginator->sort('nextel');?></th>
			<th><?php echo $this->Paginator->sort('tipo');?></th>
			<th><?php echo $this->Paginator->sort('activo');?></th>
			<th><?php echo $this->Paginator->sort('acepto_condiciones');?></th>
			<th class="actions"><?php __('Actions');?></th>
	</tr>
	<?php
	$i = 0;
	foreach ($usuarios as $usuario):
		$class = null;
		if ($i++ % 2 == 0) {
			$class = ' class="altrow"';
		}
	?>
	<tr<?php echo $class;?>>
		<td><?php echo $usuario['Usuario']['usuario_id']; ?>&nbsp;</td>
		<td><?php echo $usuario['Usuario']['correo_electronico']; ?>&nbsp;</td>
		<td><?php echo $usuario['Usuario']['clave']; ?>&nbsp;</td>
		<td><?php echo $usuario['Usuario']['nombre']; ?>&nbsp;</td>
		<td><?php echo $usuario['Usuario']['apellido_paterno']; ?>&nbsp;</td>
		<td><?php echo $usuario['Usuario']['apelido_materno']; ?>&nbsp;</td>
		<td><?php echo $usuario['Usuario']['nivel_estudios']; ?>&nbsp;</td>
		<td><?php echo $usuario['Usuario']['categoria']; ?>&nbsp;</td>
		<td><?php echo $usuario['Usuario']['empresa']; ?>&nbsp;</td>
		<td><?php echo $usuario['Usuario']['giro']; ?>&nbsp;</td>
		<td><?php echo $usuario['Usuario']['puesto']; ?>&nbsp;</td>
		<td><?php echo $usuario['Usuario']['direccion']; ?>&nbsp;</td>
		<td><?php echo $usuario['Usuario']['colonia']; ?>&nbsp;</td>
		<td><?php echo $usuario['Usuario']['ciudad_id']; ?>&nbsp;</td>
		<td><?php echo $usuario['Usuario']['telefono']; ?>&nbsp;</td>
		<td><?php echo $usuario['Usuario']['celular']; ?>&nbsp;</td>
		<td><?php echo $usuario['Usuario']['nextel']; ?>&nbsp;</td>
		<td><?php echo $usuario['Usuario']['tipo']; ?>&nbsp;</td>
		<td><?php echo $usuario['Usuario']['activo']; ?>&nbsp;</td>
		<td><?php echo $usuario['Usuario']['acepto_condiciones']; ?>&nbsp;</td>
		<td class="actions">
			<?php echo $this->Html->link(__('View', true), array('action' => 'view', $usuario['Usuario']['usuario_id'])); ?>
			<?php echo $this->Html->link(__('Edit', true), array('action' => 'edit', $usuario['Usuario']['usuario_id'])); ?>
			<?php echo $this->Html->link(__('Delete', true), array('action' => 'delete', $usuario['Usuario']['usuario_id']), null, sprintf(__('Are you sure you want to delete # %s?', true), $usuario['Usuario']['usuario_id'])); ?>
		</td>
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
<div class="actions">
	<h3><?php __('Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('New Usuario', true), array('action' => 'add')); ?></li>
	</ul>
</div>