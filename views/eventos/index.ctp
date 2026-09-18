<div class="eventos index">
	<div style="float:right;margin-top:4px">
	<?php echo $form->create('NavSelect'); ?>
	Ordernar por:
	<?php $navselects = array(
		$this->Html->cleanPaginator($this->Paginator->sort('proveedor_id'))=>'Proveedor',
		$this->Html->cleanPaginator($this->Paginator->sort('titulo'))=>('Titulo'),
		$this->Html->cleanPaginator($this->Paginator->sort('fecha'))=>('Fecha'),
		$this->Html->cleanPaginator($this->Paginator->sort('lugar'))=>('Lugar'),
		$this->Html->cleanPaginator($this->Paginator->sort('ciudad_id'))=>('Ciudad'),
		$this->Html->cleanPaginator($this->Paginator->sort('categoria_id'))=>('Categoria')
		
		); ?>
		<?php echo $form->select('opciones',$navselects,null,array('onChange'=>'location.href=NavSelectIndexForm.NavSelectOpciones.options[selectedIndex].value')); ?>
	<?php echo $form->end(); ?>
	</div>

	<h2><?php __('Eventos');?></h2>
	

	<ul id="lista">
	
	<?php
	$i = 0;
	foreach ($eventos as $evento):
		$class = null;
		if ($i++ % 2 == 0) {
			$class = ' class="altrow"';
		}
	?>
	<li>
		<dl>
		<h3><?php echo $this->Html->link($evento['Evento']['titulo'], array('controller' => 'eventos', 'action' => 'view', $evento['Evento']['evento_id'])); ?></h3>
		<dl>
		<dt>Por:</dt><dd>
		<?php echo $this->Html->image('proveedores/'.$evento['Proveedor']['img_archivo'],array('alt'=>$evento['Proveedor']['proveedor'],'align'=>'right')); ?>
		<?php echo $this->Html->link($evento['Proveedor']['proveedor'], array('controller' => 'proveedores', 'action' => 'view', $evento['Proveedor']['proveedor_id'])); ?><br /></dd>
		<dt>Fecha y hora:</dt><dd>
		<?php echo $evento['Evento']['fecha']; ?>&nbsp;		<?php echo $evento['Evento']['hora']; ?><br /></dd>
		<dt>Lugar:</dt><dd>
		<?php echo $evento['Evento']['lugar']; ?>&nbsp;<?php echo $this->Html->link($evento['Ciudad']['ciudad'], array('controller' => 'ciudades', 'action' => 'view', $evento['Ciudad']['ciudad_id'])); ?><br /></dd>
		<dt>Categoria:</dt><dd>
		<?php echo $this->Html->link($evento['Categoria']['categoria'], array('controller' => 'categorias', 'action' => 'view', $evento['Categoria']['categoria_id'])); ?><br /></dd>
		</dl>
		<h4><?php echo $this->Html->link(__('Más...', true), array('action' => 'view', $evento['Evento']['evento_id'])); ?></h4>
		
		
<?php endforeach; ?>
	</li>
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
