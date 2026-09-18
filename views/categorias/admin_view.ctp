<div class="categorias view">
<h2><?php  __('Categoria');?></h2>
	<dl><?php $i = 0; $class = ' class="altrow"';?>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Categoria'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $this->Html->link($categoria['Categoria']['categoria'], array('controller' => 'categorias', 'action' => 'view', $categoria['Categoria']['categoria_id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Categoria'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $categoria['Categoria']['categoria']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Orden'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $categoria['Categoria']['orden']; ?>
			&nbsp;
		</dd>
	</dl>
</div>
<div class="actions">
	<h3><?php __('Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('Edit Categoria', true), array('action' => 'edit', $categoria['Categoria']['categoria_id'])); ?> </li>
		<li><?php echo $this->Html->link(__('Delete Categoria', true), array('action' => 'delete', $categoria['Categoria']['categoria_id']), null, sprintf(__('Are you sure you want to delete # %s?', true), $categoria['Categoria']['categoria_id'])); ?> </li>
		<li><?php echo $this->Html->link(__('List Categorias', true), array('action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Categoria', true), array('action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Categorias', true), array('controller' => 'categorias', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Categoria', true), array('controller' => 'categorias', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Clasificados', true), array('controller' => 'clasificados', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Clasificado', true), array('controller' => 'clasificados', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Cursos', true), array('controller' => 'cursos', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Curso', true), array('controller' => 'cursos', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Proveedores', true), array('controller' => 'proveedores', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Proveedor', true), array('controller' => 'proveedores', 'action' => 'add')); ?> </li>
	</ul>
</div>
<div class="related">
	<h3><?php __('Related Categorias');?></h3>
	<?php if (!empty($categoria['Categoria'])):?>
	<table cellpadding = "0" cellspacing = "0">
	<tr>
		<th><?php __('Categoria Id'); ?></th>
		<th><?php __('Categoria'); ?></th>
		<th><?php __('Orden'); ?></th>
		<th class="actions"><?php __('Actions');?></th>
	</tr>
	<?php
		$i = 0;
		foreach ($categoria['Categoria'] as $categoria):
			$class = null;
			if ($i++ % 2 == 0) {
				$class = ' class="altrow"';
			}
		?>
		<tr<?php echo $class;?>>
			<td><?php echo $categoria['categoria_id'];?></td>
			<td><?php echo $categoria['categoria'];?></td>
			<td><?php echo $categoria['orden'];?></td>
			<td class="actions">
				<?php echo $this->Html->link(__('View', true), array('controller' => 'categorias', 'action' => 'view', $categoria['categoria_id'])); ?>
				<?php echo $this->Html->link(__('Edit', true), array('controller' => 'categorias', 'action' => 'edit', $categoria['categoria_id'])); ?>
				<?php echo $this->Html->link(__('Delete', true), array('controller' => 'categorias', 'action' => 'delete', $categoria['categoria_id']), null, sprintf(__('Are you sure you want to delete # %s?', true), $categoria['categoria_id'])); ?>
			</td>
		</tr>
	<?php endforeach; ?>
	</table>
<?php endif; ?>

	<div class="actions">
		<ul>
			<li><?php echo $this->Html->link(__('New Categoria', true), array('controller' => 'categorias', 'action' => 'add'));?> </li>
		</ul>
	</div>
</div>
<div class="related">
	<h3><?php __('Related Clasificados');?></h3>
	<?php if (!empty($categoria['Clasificado'])):?>
	<table cellpadding = "0" cellspacing = "0">
	<tr>
		<th><?php __('Clasificado Id'); ?></th>
		<th><?php __('Clave Clasificado'); ?></th>
		<th><?php __('Institucion Id'); ?></th>
		<th><?php __('Categoria Id'); ?></th>
		<th><?php __('Proveedor Id'); ?></th>
		<th><?php __('Titulo'); ?></th>
		<th><?php __('Descripcion'); ?></th>
		<th><?php __('Costos'); ?></th>
		<th><?php __('Horarios'); ?></th>
		<th><?php __('Direccion'); ?></th>
		<th><?php __('Ciudad'); ?></th>
		<th><?php __('Telefonos'); ?></th>
		<th><?php __('Email'); ?></th>
		<th><?php __('Url Pagina'); ?></th>
		<th><?php __('Sobre Institucion'); ?></th>
		<th><?php __('Url Imagen'); ?></th>
		<th><?php __('Id Usuario'); ?></th>
		<th><?php __('Fecha Inicio'); ?></th>
		<th><?php __('Fecha Final'); ?></th>
		<th><?php __('Activo'); ?></th>
		<th><?php __('Principal'); ?></th>
		<th><?php __('Visitas'); ?></th>
		<th class="actions"><?php __('Actions');?></th>
	</tr>
	<?php
		$i = 0;
		foreach ($categoria['Clasificado'] as $clasificado):
			$class = null;
			if ($i++ % 2 == 0) {
				$class = ' class="altrow"';
			}
		?>
		<tr<?php echo $class;?>>
			<td><?php echo $clasificado['clasificado_id'];?></td>
			<td><?php echo $clasificado['clave_clasificado'];?></td>
			<td><?php echo $clasificado['institucion_id'];?></td>
			<td><?php echo $clasificado['categoria_id'];?></td>
			<td><?php echo $clasificado['proveedor_id'];?></td>
			<td><?php echo $clasificado['titulo'];?></td>
			<td><?php echo $clasificado['descripcion'];?></td>
			<td><?php echo $clasificado['costos'];?></td>
			<td><?php echo $clasificado['horarios'];?></td>
			<td><?php echo $clasificado['direccion'];?></td>
			<td><?php echo $clasificado['ciudad'];?></td>
			<td><?php echo $clasificado['telefonos'];?></td>
			<td><?php echo $clasificado['email'];?></td>
			<td><?php echo $clasificado['url_pagina'];?></td>
			<td><?php echo $clasificado['sobre_institucion'];?></td>
			<td><?php echo $clasificado['url_imagen'];?></td>
			<td><?php echo $clasificado['id_usuario'];?></td>
			<td><?php echo $clasificado['fecha_inicio'];?></td>
			<td><?php echo $clasificado['fecha_final'];?></td>
			<td><?php echo $clasificado['activo'];?></td>
			<td><?php echo $clasificado['principal'];?></td>
			<td><?php echo $clasificado['visitas'];?></td>
			<td class="actions">
				<?php echo $this->Html->link(__('View', true), array('controller' => 'clasificados', 'action' => 'view', $clasificado['id'])); ?>
				<?php echo $this->Html->link(__('Edit', true), array('controller' => 'clasificados', 'action' => 'edit', $clasificado['id'])); ?>
				<?php echo $this->Html->link(__('Delete', true), array('controller' => 'clasificados', 'action' => 'delete', $clasificado['id']), null, sprintf(__('Are you sure you want to delete # %s?', true), $clasificado['id'])); ?>
			</td>
		</tr>
	<?php endforeach; ?>
	</table>
<?php endif; ?>

	<div class="actions">
		<ul>
			<li><?php echo $this->Html->link(__('New Clasificado', true), array('controller' => 'clasificados', 'action' => 'add'));?> </li>
		</ul>
	</div>
</div>
<div class="related">
	<h3><?php __('Related Cursos');?></h3>
	<?php if (!empty($categoria['Curso'])):?>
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
		foreach ($categoria['Curso'] as $curso):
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
<div class="related">
	<h3><?php __('Related Proveedores');?></h3>
	<?php if (!empty($categoria['Proveedor'])):?>
	<table cellpadding = "0" cellspacing = "0">
	<tr>
		<th><?php __('Proveedor Id'); ?></th>
		<th><?php __('Usuario Id'); ?></th>
		<th><?php __('Proveedor'); ?></th>
		<th><?php __('Cargo'); ?></th>
		<th><?php __('Codigo Postal'); ?></th>
		<th><?php __('Ciudad Id'); ?></th>
		<th><?php __('Direccion'); ?></th>
		<th><?php __('Rfc'); ?></th>
		<th><?php __('Razon Social'); ?></th>
		<th><?php __('Telefono'); ?></th>
		<th><?php __('Email'); ?></th>
		<th><?php __('Pagina Web'); ?></th>
		<th><?php __('Descripcion'); ?></th>
		<th><?php __('Img Archivo'); ?></th>
		<th><?php __('Acepto Condicion'); ?></th>
		<th><?php __('Fecha Solicitud'); ?></th>
		<th><?php __('Relevancia'); ?></th>
		<th class="actions"><?php __('Actions');?></th>
	</tr>
	<?php
		$i = 0;
		foreach ($categoria['Proveedor'] as $proveedor):
			$class = null;
			if ($i++ % 2 == 0) {
				$class = ' class="altrow"';
			}
		?>
		<tr<?php echo $class;?>>
			<td><?php echo $proveedor['proveedor_id'];?></td>
			<td><?php echo $proveedor['usuario_id'];?></td>
			<td><?php echo $proveedor['proveedor'];?></td>
			<td><?php echo $proveedor['cargo'];?></td>
			<td><?php echo $proveedor['codigo_postal'];?></td>
			<td><?php echo $proveedor['ciudad_id'];?></td>
			<td><?php echo $proveedor['direccion'];?></td>
			<td><?php echo $proveedor['rfc'];?></td>
			<td><?php echo $proveedor['razon_social'];?></td>
			<td><?php echo $proveedor['telefono'];?></td>
			<td><?php echo $proveedor['email'];?></td>
			<td><?php echo $proveedor['pagina_web'];?></td>
			<td><?php echo $proveedor['descripcion'];?></td>
			<td><?php echo $proveedor['img_archivo'];?></td>
			<td><?php echo $proveedor['acepto_condicion'];?></td>
			<td><?php echo $proveedor['fecha_solicitud'];?></td>
			<td><?php echo $proveedor['relevancia'];?></td>
			<td class="actions">
				<?php echo $this->Html->link(__('View', true), array('controller' => 'proveedores', 'action' => 'view', $proveedor['proveedor_id'])); ?>
				<?php echo $this->Html->link(__('Edit', true), array('controller' => 'proveedores', 'action' => 'edit', $proveedor['proveedor_id'])); ?>
				<?php echo $this->Html->link(__('Delete', true), array('controller' => 'proveedores', 'action' => 'delete', $proveedor['proveedor_id']), null, sprintf(__('Are you sure you want to delete # %s?', true), $proveedor['proveedor_id'])); ?>
			</td>
		</tr>
	<?php endforeach; ?>
	</table>
<?php endif; ?>

	<div class="actions">
		<ul>
			<li><?php echo $this->Html->link(__('New Proveedor', true), array('controller' => 'proveedores', 'action' => 'add'));?> </li>
		</ul>
	</div>
</div>
