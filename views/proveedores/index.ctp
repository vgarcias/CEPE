<div class="proveedores index">
	<h2><?php __('Proveedores');?></h2>
	<table cellpadding="0" cellspacing="0">
	<tr>
			<th><?php echo $this->Paginator->sort('proveedor_id');?></th>
			<th><?php echo $this->Paginator->sort('usuario_id');?></th>
			<th><?php echo $this->Paginator->sort('proveedor');?></th>
			<th><?php echo $this->Paginator->sort('cargo');?></th>
			<th><?php echo $this->Paginator->sort('codigo_postal');?></th>
			<th><?php echo $this->Paginator->sort('ciudad_id');?></th>
			<th><?php echo $this->Paginator->sort('direccion');?></th>
			<th><?php echo $this->Paginator->sort('rfc');?></th>
			<th><?php echo $this->Paginator->sort('razon_social');?></th>
			<th><?php echo $this->Paginator->sort('telefono');?></th>
			<th><?php echo $this->Paginator->sort('email');?></th>
			<th><?php echo $this->Paginator->sort('pagina_web');?></th>
			<th><?php echo $this->Paginator->sort('descripcion');?></th>
			<th><?php echo $this->Paginator->sort('img_archivo');?></th>
			<th><?php echo $this->Paginator->sort('acepto_condicion');?></th>
			<th><?php echo $this->Paginator->sort('fecha_solicitud');?></th>
			<th><?php echo $this->Paginator->sort('relevancia');?></th>
			<th class="actions"><?php __('Actions');?></th>
	</tr>
	<?php
	$i = 0;
	foreach ($proveedores as $proveedor):
		$class = null;
		if ($i++ % 2 == 0) {
			$class = ' class="altrow"';
		}
	?>
	<tr<?php echo $class;?>>
		<td><?php echo $proveedor['Proveedor']['proveedor_id']; ?>&nbsp;</td>
		<td>
			<?php echo $this->Html->link($proveedor['Usuario']['usuario'], array('controller' => 'usuarios', 'action' => 'view', $proveedor['Usuario']['usuario_id'])); ?>
		</td>
		<td><?php echo $proveedor['Proveedor']['proveedor']; ?>&nbsp;</td>
		<td><?php echo $proveedor['Proveedor']['cargo']; ?>&nbsp;</td>
		<td><?php echo $proveedor['Proveedor']['codigo_postal']; ?>&nbsp;</td>
		<td>
			<?php echo $this->Html->link($proveedor['Ciudad']['ciudad'], array('controller' => 'ciudades', 'action' => 'view', $proveedor['Ciudad']['ciudad_id'])); ?>
		</td>
		<td><?php echo $proveedor['Proveedor']['direccion']; ?>&nbsp;</td>
		<td><?php echo $proveedor['Proveedor']['rfc']; ?>&nbsp;</td>
		<td><?php echo $proveedor['Proveedor']['razon_social']; ?>&nbsp;</td>
		<td><?php echo $proveedor['Proveedor']['telefono']; ?>&nbsp;</td>
		<td><?php echo $proveedor['Proveedor']['email']; ?>&nbsp;</td>
		<td><?php echo $proveedor['Proveedor']['pagina_web']; ?>&nbsp;</td>
		<td><?php echo $proveedor['Proveedor']['descripcion']; ?>&nbsp;</td>
		<td><?php echo $proveedor['Proveedor']['img_archivo']; ?>&nbsp;</td>
		<td><?php echo $proveedor['Proveedor']['acepto_condicion']; ?>&nbsp;</td>
		<td><?php echo $proveedor['Proveedor']['fecha_solicitud']; ?>&nbsp;</td>
		<td><?php echo $proveedor['Proveedor']['relevancia']; ?>&nbsp;</td>
		<td class="actions">
			<?php echo $this->Html->link(__('View', true), array('action' => 'view', $proveedor['Proveedor']['proveedor_id'])); ?>
			<?php echo $this->Html->link(__('Edit', true), array('action' => 'edit', $proveedor['Proveedor']['proveedor_id'])); ?>
			<?php echo $this->Html->link(__('Delete', true), array('action' => 'delete', $proveedor['Proveedor']['proveedor_id']), null, sprintf(__('Are you sure you want to delete # %s?', true), $proveedor['Proveedor']['proveedor_id'])); ?>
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
		<li><?php echo $this->Html->link(__('New Proveedor', true), array('action' => 'add')); ?></li>
		<li><?php echo $this->Html->link(__('List Usuarios', true), array('controller' => 'usuarios', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Usuario', true), array('controller' => 'usuarios', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Ciudades', true), array('controller' => 'ciudades', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Ciudad', true), array('controller' => 'ciudades', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Clasificados', true), array('controller' => 'clasificados', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Clasificado', true), array('controller' => 'clasificados', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Eventos', true), array('controller' => 'eventos', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Evento', true), array('controller' => 'eventos', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Proveedor Categorias', true), array('controller' => 'proveedor_categorias', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Proveedor Categoria', true), array('controller' => 'proveedor_categorias', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Trabajos', true), array('controller' => 'trabajos', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Trabajo', true), array('controller' => 'trabajos', 'action' => 'add')); ?> </li>
	</ul>
</div>