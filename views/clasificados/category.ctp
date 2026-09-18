<div class="clasificados index">
	<h2><?php __('Clasificados');?>: <?php echo $categoria['Categoria']['categoria']; ?></h2>
		<table cellpadding="0" cellspacing="0">

	<?php
	//.$clasificados['Categoria']['categoria'];
	$i = 0;
	$categoria_id=null;
	foreach ($clasificados as $clasificado):
		$class = null;
		if ($i++ % 2 == 0) {
			$class = ' class="altrow"';
		}
	?>
	
	<tr<?php echo $class;?>>
		<td><?php echo $clasificado['Clasificado']['url_imagen']; ?>&nbsp;</td>
		<td>
			<?php echo $this->Html->link($clasificado['Proveedor']['proveedor'], array('controller' => 'proveedores', 'action' => 'view', $clasificado['Proveedor']['proveedor_id'])); ?>
		</td>
		<td><?php echo $clasificado['Clasificado']['titulo']; ?>&nbsp;</td>
		<td><?php echo $clasificado['Clasificado']['descripcion']; ?>&nbsp;</td>
		<td><?php echo $clasificado['Clasificado']['costos']; ?>&nbsp;</td>
		<td class="actions">
			<?php echo $this->Html->link('Ver más', array('action' => 'view', $clasificado['Clasificado']['clasificado_id'])); ?>
		</td>
	</tr>
<?php endforeach; ?>
	</table>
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
	
	<h3>Otras categorias</h3>
	<ul id="otrascategorias">
	<li><?php foreach ($otrascategorias as $otracategoria): ?>
		<?php 
		if ($categoria['Categoria']['categoria']<>$otracategoria['Categoria']['categoria']){
			echo $this->Html->link($otracategoria['Categoria']['categoria'], array('controller' => 'clasificados', 'action' => 'category', $otracategoria['Categoria']['categoria_id'])); 
		}
		?>
	<?php endforeach; ?>
	</ul>
</div>
