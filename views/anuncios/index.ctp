<div class="anuncios index">
	<h2><?php __('Anuncios');?></h2>
	
	<?php
	$i = 0;
	$tipoAnuncio = null;
	foreach ($anuncios as $anuncio):
		$class =  'altrow';
		if ($anuncio['AnuncioTipo']['anuncio_tipo']<>$tipoAnuncio){
			$tipoAnuncio = $anuncio['AnuncioTipo']['anuncio_tipo'];
			$i=0;
		?>
		<table cellpadding="0" cellspacing="0">
		<caption><?php echo $tipoAnuncio; ?></caption>
		<?php 
		}
		if ($i++ % 2 == 0) {
			$class = null;
		}
	?>
	
	<tr>
		<td class="<?php echo $class;?>"><?php echo $anuncio['Anuncio']['url_foto']; ?>&nbsp;</td>
		<td class="<?php echo $class;?>"><?php echo $this->Html->link($anuncio['Anuncio']['titulo'], array('action' => 'view', $anuncio['Anuncio']['anuncio_id'])); ?></td>
		<td class="<?php echo $class;?>"><?php echo $anuncio['Anuncio']['descripcion']; ?>&nbsp;</td>
		<td class="<?php echo $class;?>"><?php echo $this->Number->currency($anuncio['Anuncio']['precio']); ?>&nbsp;</td>
		<td class="actions <?php echo $class;?>">
			<?php echo $this->Html->link(__('Ver más', true), array('action' => 'view', $anuncio['Anuncio']['anuncio_id'])); ?>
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
</div>
