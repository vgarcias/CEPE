<div class="eventos view">
<h2><?php  __('Evento');?></h2>

	<ul class="viewdata">
		<li><strong><?php __('Evento'); ?></strong>: 
			<?php echo $this->Html->image('proveedores/'.$evento['Proveedor']['img_archivo'],array('alt'=>$evento['Proveedor']['proveedor'],'align'=>'right')); ?>
			<?php echo $this->Html->link($evento['Evento']['titulo'], array('controller' => 'eventos', 'action' => 'view', $evento['Evento']['evento_id'])); ?>
			&nbsp;
		</li>
		<li><strong><?php __('Proveedor'); ?></strong>: 
		
			<?php echo $this->Html->link($evento['Proveedor']['proveedor'], array('controller' => 'proveedores', 'action' => 'view', $evento['Proveedor']['proveedor_id'])); ?>
			&nbsp;
		</li>
		<li><strong><?php __('Titulo'); ?></strong>: 
		
			<?php echo $evento['Evento']['titulo']; ?>
			&nbsp;
		</li>
		<li><strong><?php __('Fecha'); ?></strong>: 
		
			<?php echo $evento['Evento']['fecha']; ?>
			&nbsp;
		</li>
		<li><strong><?php __('Hora'); ?></strong>: 
		
			<?php echo $evento['Evento']['hora']; ?>
			&nbsp;
		</li>
		<li><strong><?php __('Fecha Final'); ?></strong>: 
		
			<?php echo $evento['Evento']['fecha_final']; ?>
			&nbsp;
		</li>
		<li><strong><?php __('Hora Final'); ?></strong>: 
		
			<?php echo $evento['Evento']['hora_final']; ?>
			&nbsp;
		</li>
		<li><strong><?php __('Lugar'); ?></strong>: 
		
			<?php echo $evento['Evento']['lugar']; ?>
			&nbsp;
		</li>
		<li><strong><?php __('Admision'); ?></strong>: 
		
			<?php echo $evento['Evento']['admision']; ?>
			&nbsp;
		</li>
		<li><strong><?php __('Costo'); ?></strong>: 
		
			<?php echo $this->Number->currency($evento['Evento']['costo']); ?>
			&nbsp;
		</li>
		<li><strong><?php __('Clasificacion'); ?></strong>: 
		
			<?php echo $evento['Evento']['clasificacion']; ?>
			&nbsp;
		</li>
		<li><strong><?php __('Descripcion'); ?></strong>: 
		<?php echo $this->Html->image('eventos/'.$evento['Evento']['url_imagen'],array('alt'=>$evento['Evento']['titulo'],'align'=>'right')); ?>
		
			<?php echo $evento['Evento']['descripcion']; ?>
			&nbsp;
		</li>
		<li><strong><?php __('Ciudad'); ?></strong>: 
		
			<?php echo $this->Html->link($evento['Ciudad']['ciudad'], array('controller' => 'ciudades', 'action' => 'view', $evento['Ciudad']['ciudad_id'])); ?>
			&nbsp;
		</li>
		<li><strong><?php __('Telefonos'); ?></strong>: 
		
			<?php echo $evento['Evento']['telefonos']; ?>
			&nbsp;
		</li>
		<li><strong><?php __('Url Pagina'); ?></strong>: 
		
			<?php echo $evento['Evento']['url_pagina']; ?>
			&nbsp;
		</li>
		<li><strong><?php __('Fecha Publicado'); ?></strong>: 
		
			<?php echo $evento['Evento']['fecha_publicado']; ?>
			&nbsp;
		</li>
		<li><strong><?php __('Categoria'); ?></strong>: 
		
			<?php echo $this->Html->link($evento['Categoria']['categoria'], array('controller' => 'categorias', 'action' => 'view', $evento['Categoria']['categoria_id'])); ?>
			&nbsp;
		</li>
	</ul>
</div>
<div class="actions">
	<h3><?php echo $this->Html->link(__('Ver otros Eventos', true), array('action' => 'index')); ?> </h3>
</div>