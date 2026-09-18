<div class="categorias view">
<h2><?php  echo $categoria['Categoria']['categoria'];?></h2>
	
</div>

<h3><?php __('Proveedores');?></h3>
<div class="viewdata">
	<?php if (!empty($proveedores)):?>
	<?php
		$i = 0;
		foreach ($proveedores as $proveedor):
			$class = null;
			if ($i++ % 2 == 0) {
				$class = ' class="altrow"';
			}
		?>
		<ul <?php echo $class;?>>
			<li>	
				<?php echo $this->Html->link($proveedor['P']['proveedor'], array('controller' => 'proveedores', 'action' => 'view', $proveedor['P']['proveedor_id'])); ?>
			</li>
		</ul>
	<?php endforeach; ?>
	<?php else : ?>
	<?php echo "No hay registros."?>
<?php endif; ?>
</div>

<h3><?php __('Cursos');?></h3>
<div class="viewdata">
	<?php if (!empty($categoria['Curso'])):?>
	<?php
		$i = 0;
		foreach ($categoria['Curso'] as $curso):
			$class = null;
			if ($i++ % 2 == 0) {
				$class = ' class="altrow"';
			}
		?>
		<ul <?php echo $class;?>>
			<li>
				<?php echo $this->Html->link($curso['curso'], array('controller' => 'cursos', 'action' => 'view', $curso['curso_id'])); ?>
			</li>
		</ul>
	<?php endforeach; ?>
	<?php else : ?>
	<?php echo "No hay registros."?>
<?php endif; ?>
</div>

<h3><?php __('Eventos');?></h3>
<div class="viewdata">
	<?php if (!empty($categoria['Evento'])):?>
	<?php
		$i = 0;
		foreach ($categoria['Evento'] as $evento):
			$class = null;
			if ($i++ % 2 == 0) {
				$class = ' class="altrow"';
			}
		?>
		<ul <?php echo $class;?>>
			<li>
				<?php echo $this->Html->link($evento['titulo'], array('controller' => 'eventos', 'action' => 'view', $evento['evento_id'])); ?>
			</li>
		</ul>
	<?php endforeach; ?>
	<?php else : ?>
	<?php echo "No hay registros."?>
	<?php endif; ?>
</div>



<h3><?php __('Clasificados');?></h3>
<div class="viewdata">
	<?php if (!empty($categoria['Clasificado'])):?>
	<?php
		$i = 0;
		foreach ($categoria['Clasificado'] as $clasificado):
			$class = null;
			if ($i++ % 2 == 0) {
				$class = ' class="altrow"';
			}
		?>
		<ul <?php echo $class;?>>
			<li>
				<?php echo $this->Html->link($clasificado['titulo'], array('controller' => 'clasificados', 'action' => 'view', $clasificado['clasificado_id'])); ?>
			</li>
		</ul>
	<?php endforeach; ?>
	<?php else : ?>
	<?php echo "No hay registros."?>
<?php endif; ?>
</div>


