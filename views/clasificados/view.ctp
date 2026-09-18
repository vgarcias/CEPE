<div class="clasificados view">
<h2><?php  __('Clasificado');?></h2>
	<dl class="viewdata"><?php $i = 0; $class = ' class="altrow"';?>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Clave Clasificado'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $clasificado['Clasificado']['clave_clasificado']; ?>
			<br />
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Categoria'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $this->Html->link($clasificado['Categoria']['categoria'], array('controller' => 'categorias', 'action' => 'view', $clasificado['Categoria']['categoria_id'])); ?>
			<br />
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Proveedor'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $this->Html->link($clasificado['Proveedor']['proveedor'], array('controller' => 'proveedores', 'action' => 'view', $clasificado['Proveedor']['proveedor_id'])); ?>
			<br />
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Titulo'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $this->Html->image($clasificado['Clasificado']['url_imagen'],array('alt'=>$clasificado['Clasificado']['titulo'],'align'=>'right')); ?>
			<?php echo $clasificado['Clasificado']['titulo']; ?>
			<br />
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Descripcion'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $clasificado['Clasificado']['descripcion']; ?>
			<br />
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Costos'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $this->Number->currency($clasificado['Clasificado']['costos']); ?>
			<br />
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Horarios'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $clasificado['Clasificado']['horarios']; ?>
			<br />
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Direccion'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $clasificado['Clasificado']['direccion']; ?>
			<br />
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Ciudad'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $clasificado['Clasificado']['ciudad']; ?>
			<br />
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Telefonos'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $clasificado['Clasificado']['telefonos']; ?>
			<br />
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Email'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $clasificado['Clasificado']['email']; ?>
			<br />
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Url Pagina'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $clasificado['Clasificado']['url_pagina']; ?>
			<br />
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Fecha Inicio'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $clasificado['Clasificado']['fecha_inicio']; ?>
			<br />
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Fecha Final'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $clasificado['Clasificado']['fecha_final']; ?>
			<br />
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Visitas'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $clasificado['Clasificado']['visitas']; ?>
			<br />
		</dd>
	</dl>
</div>
<div class="actions">
	<h3>
	<?php echo $this->Html->link(__('Otros Clasificados', true), array('action' => 'index')); ?>
	</h3>
</div>
