<div class="anuncioTipos view">
<h2><?php  __('Anuncio Tipo');?></h2>
	<dl><?php $i = 0; $class = ' class="altrow"';?>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Anuncio Tipo Id'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $anuncioTipo['AnuncioTipo']['anuncio_tipo_id']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Anuncio Tipo'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $anuncioTipo['AnuncioTipo']['anuncio_tipo']; ?>
			&nbsp;
		</dd>
	</dl>
</div>
<div class="actions">
	<h3><?php __('Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('Edit Anuncio Tipo', true), array('action' => 'edit', $anuncioTipo['AnuncioTipo']['anuncio_tipo_id'])); ?> </li>
		<li><?php echo $this->Html->link(__('Delete Anuncio Tipo', true), array('action' => 'delete', $anuncioTipo['AnuncioTipo']['anuncio_tipo_id']), null, sprintf(__('Are you sure you want to delete # %s?', true), $anuncioTipo['AnuncioTipo']['anuncio_tipo_id'])); ?> </li>
		<li><?php echo $this->Html->link(__('List Anuncio Tipos', true), array('action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Anuncio Tipo', true), array('action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Anuncios', true), array('controller' => 'anuncios', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Anuncio', true), array('controller' => 'anuncios', 'action' => 'add')); ?> </li>
	</ul>
</div>
<div class="related">
	<h3><?php __('Related Anuncios');?></h3>
	<?php if (!empty($anuncioTipo['Anuncio'])):?>
	<table cellpadding = "0" cellspacing = "0">
	<tr>
		<th><?php __('Anuncio Id'); ?></th>
		<th><?php __('Usuario Id'); ?></th>
		<th><?php __('Anuncio Tipo Id'); ?></th>
		<th><?php __('Titulo'); ?></th>
		<th><?php __('Precio'); ?></th>
		<th><?php __('Descripcion'); ?></th>
		<th><?php __('Url Foto'); ?></th>
		<th><?php __('Activo'); ?></th>
		<th><?php __('Contacto'); ?></th>
		<th><?php __('Fecha Inicio'); ?></th>
		<th class="actions"><?php __('Actions');?></th>
	</tr>
	<?php
		$i = 0;
		foreach ($anuncioTipo['Anuncio'] as $anuncio):
			$class = null;
			if ($i++ % 2 == 0) {
				$class = ' class="altrow"';
			}
		?>
		<tr<?php echo $class;?>>
			<td><?php echo $anuncio['anuncio_id'];?></td>
			<td><?php echo $anuncio['usuario_id'];?></td>
			<td><?php echo $anuncio['anuncio_tipo_id'];?></td>
			<td><?php echo $anuncio['titulo'];?></td>
			<td><?php echo $anuncio['precio'];?></td>
			<td><?php echo $anuncio['descripcion'];?></td>
			<td><?php echo $anuncio['url_foto'];?></td>
			<td><?php echo $anuncio['activo'];?></td>
			<td><?php echo $anuncio['contacto'];?></td>
			<td><?php echo $anuncio['fecha_inicio'];?></td>
			<td class="actions">
				<?php echo $this->Html->link(__('View', true), array('controller' => 'anuncios', 'action' => 'view', $anuncio['id'])); ?>
				<?php echo $this->Html->link(__('Edit', true), array('controller' => 'anuncios', 'action' => 'edit', $anuncio['id'])); ?>
				<?php echo $this->Html->link(__('Delete', true), array('controller' => 'anuncios', 'action' => 'delete', $anuncio['id']), null, sprintf(__('Are you sure you want to delete # %s?', true), $anuncio['id'])); ?>
			</td>
		</tr>
	<?php endforeach; ?>
	</table>
<?php endif; ?>

	<div class="actions">
		<ul>
			<li><?php echo $this->Html->link(__('New Anuncio', true), array('controller' => 'anuncios', 'action' => 'add'));?> </li>
		</ul>
	</div>
</div>
