<div class="cursos index">
	<h2><?php __('Cursos');?></h2>
	<ul id="lista">
	<?php
	$i = 1;
	foreach ($cursos as $curso):
		$class = null;
		if ($i++ % 2 == 0) {
			$class = 'class="altrow"';
		}
	?>
	<li <?php echo $class;?>>
		<dl>
		<?php //echo $curso['Curso']['curso_id']; ?>
		<dt><span class="titulo">
		<?php echo $this->Html->link($curso['Curso']['curso'], array('action' => 'view', $curso['Curso']['curso_id'])); ?></span><br />
		<?php echo $this->Html->image('proveedores/'.$curso['Proveedor']['img_archivo'],array('alt'=>$curso['Proveedor']['proveedor'],'align'=>'right')); ?>
		<dt>Lugar:</dt><dd><?php echo $curso['Curso']['lugar']; ?><br /></dd>
		<dt>Categoria:</dt><dd><?php echo $curso['Categoria']['categoria']; ?><br /></dd>

		<dt>Por:</dt><dd><?php echo $this->Html->link($curso['Proveedor']['proveedor'], array('controller' => 'proveedores', 'action' => 'view', $curso['Proveedor']['proveedor_id'])); ?>
		<?php if (empty($curso['Usuario']['empresa'])) { ?>
			<?php echo $this->Html->link($curso['Usuario']['nombre'].' '.$curso['Usuario']['apellido_paterno'].' '.$curso['Usuario']['apellido_materno'], array('controller' => 'usuarios', 'action' => 'view', $curso['Usuario']['usuario_id'])); ?>
			<?php } else { ?>
			<?php echo $this->Html->link($curso['Usuario']['empresa'], array('controller' => 'usuarios', 'action' => 'view', $curso['Usuario']['usuario_id'])); ?>
			<?php } ?>
		<br />		
			<?php echo $this->Html->link(__('Más...', true), array('action' => 'view', $curso['Curso']['curso_id'])); ?>
			</dl>
	</li>
<?php endforeach; ?>
	</ul>
	<p>
	<?php
	echo $this->Paginator->counter(array(
	'format' => __('P&aacute;gina %page% de %pages%, mostrando %current% registros de un total de %count%, desde el registro %start%, hasta el %end%', true)
	));
	?>	</p>

	<div class="paging">
		<?php echo $this->Paginator->prev('<< ' . __('anterior', true), array(), null, array('class'=>'disabled'));?>
	 | 	<?php echo $this->Paginator->numbers();?>
 |
		<?php echo $this->Paginator->next(__('siguiente', true) . ' >>', array(), null, array('class' => 'disabled'));?>
	</div>
</div>