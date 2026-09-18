<div class="proveedores view">
<h2><?php  __('Proveedor');?></h2>
</div>
<div class="related">

	<ul><!-- 
		<li><strong><?php __('Proveedor Id'); ?></strong>: 
		
			<?php echo $proveedor['Proveedor']['proveedor_id']; ?>
			&nbsp;
		</li>
		-->
		<li><strong><?php __('Nombre'); ?></strong>: 
		
			<?php echo $proveedor['Proveedor']['proveedor']; ?>
			&nbsp;
		</li>
		<li><strong><?php __('Usuario'); ?></strong>: 
		
			<?php echo $this->Html->link($proveedor['Usuario']['nombre'].' '.$proveedor['Usuario']['apellido_paterno'], array('controller' => 'usuarios', 'action' => 'view', 
			$proveedor['Usuario']['usuario_id'])); ?>
			&nbsp;
		</li>
		<li><strong><?php __('Cargo'); ?></strong>: 
		
			<?php echo utf8_encode($proveedor['Proveedor']['cargo']); ?>
			&nbsp;
		</li>
		<li><strong><?php __('Codigo Postal'); ?></strong>: 
		
			<?php echo $proveedor['Proveedor']['codigo_postal']; ?>
			&nbsp;
		</li>
		<li><strong><?php __('Ciudad'); ?></strong>: 
		
			<?php echo $this->Html->link($proveedor['Ciudad']['ciudad'], array('controller' => 'ciudades', 'action' => 'view', $proveedor['Ciudad']['ciudad_id'])); ?>
			&nbsp;
		</li>
		<li><strong><?php __('Direccion'); ?></strong>: 
		
			<?php echo $proveedor['Proveedor']['direccion']; ?>
			&nbsp;
		</li>
		<li><strong><?php __('Rfc'); ?></strong>: 
		
			<?php echo $proveedor['Proveedor']['rfc']; ?>
			&nbsp;
		</li>
		<li><strong><?php __('Razon Social'); ?></strong>: 
		
			<?php echo $proveedor['Proveedor']['razon_social']; ?>
			&nbsp;
		</li>
		<li><strong><?php __('Telefono'); ?></strong>: 
		
			<?php echo $proveedor['Proveedor']['telefono']; ?>
			&nbsp;
		</li>
		<li><strong><?php __('Email'); ?></strong>: 
		
			<?php echo $proveedor['Proveedor']['email']; ?>
			&nbsp;
		</li>
		<li><strong><?php __('Pagina Web'); ?></strong>: 
		
			<?php echo $proveedor['Proveedor']['pagina_web']; ?>
			&nbsp;
		</li>
		<li><strong><?php __('Descripcion'); ?></strong>: 
		
			<?php echo $proveedor['Proveedor']['descripcion']; ?>
			&nbsp;
		</li>
		<li><strong><?php __('Img Archivo'); ?></strong>: 
		
			<?php echo $proveedor['Proveedor']['img_archivo']; ?>
			&nbsp;
		</li>
		<li><strong><?php __('Acepto Condicion'); ?></strong>: 
		
			<?php echo $proveedor['Proveedor']['acepto_condicion']; ?>
			&nbsp;
		</li>
		<li><strong><?php __('Fecha Solicitud'); ?></strong>: 
		
			<?php echo $proveedor['Proveedor']['fecha_solicitud']; ?>
			&nbsp;
		</li>
		<li><strong><?php __('Relevancia'); ?></strong>: 
		
			<?php echo $proveedor['Proveedor']['relevancia']; ?>
			&nbsp;
		</li>
	</ul>
</div>
<div class="related">
	<h3><?php __('Related Clasificados');?></h3>
	<?php if (!empty($proveedor['Clasificado'])):?>
	<ul>
	<li>
	<?php
		$i = 0;
		foreach ($proveedor['Clasificado'] as $clasificado):
			$class = null;
			if ($i++ % 2 == 0) {
				$class = ' class="altrow"';
			}
		?>
	<?php echo $this->Html->link($clasificado['titulo'], array('controller' => 'clasificados', 'action' => 'view', $clasificado['clasificado_id'])); ?><br  />
	<?php echo $clasificado['descripcion'];?>
	
	<?php endforeach; ?>
	</li>
 <?php endif; ?>
	</ul>
</div>
	<div class="actions">
		<ul>
			<li><?php echo $this->Html->link(__('New Clasificado', true), array('controller' => 'clasificados', 'action' => 'add'));?> </li>
		</ul>
	</div>

<div class="related">
	<h3><?php __('Related Eventos');?></h3>
	<?php if (!empty($proveedor['Evento'])):?>
	<ul>
	<?php
		$i = 0;
		foreach ($proveedor['Evento'] as $evento):
			$class = null;
			if ($i++ % 2 == 0) {
				$class = ' class="altrow"';
			}
		?>
		<li>
		<?php echo $this->Html->link($evento['titulo'], array('controller' => 'eventos', 'action' => 'view', $evento['evento_id'])); ?><br />
		<?php echo $evento['descripcion'];?>
		</li>
	<?php endforeach; ?>
	</ul>
<?php endif; ?>
</div>

	<div class="actions">
		<ul>
			<li><?php echo $this->Html->link(__('New Evento', true), array('controller' => 'eventos', 'action' => 'add'));?> </li>
		</ul>
	</div>


<div class="related">
	<h3><?php __('Related Trabajos');?></h3>
	<?php if (!empty($proveedor['Trabajo'])):?>
	<ul>
	<?php
		$i = 0;
		foreach ($proveedor['Trabajo'] as $trabajo):
			$class = null;
			if ($i++ % 2 == 0) {
				$class = ' class="altrow"';
			}
		?>
		<li>
		<?php echo $this->Html->link($trabajo['puesto'], array('controller' => 'trabajos', 'action' => 'view', $trabajo['id'])); ?><br />
		<?php echo $trabajo['caracteristicas'];?>
	<?php endforeach; ?>
	</ul>
<?php endif; ?>
</div>
<div>
	<div class="actions">
		<ul>
			<li><?php echo $this->Html->link(__('New Trabajo', true), array('controller' => 'trabajos', 'action' => 'add'));?> </li>
		</ul>
	</div>
</div>
