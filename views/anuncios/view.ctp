<div class="anuncios view">
<h2><?php  __('Anuncio');?></h2>

	<dl class="viewdata"><?php $i = 0; $class = ' class="altrow"';?>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php echo $anuncio['AnuncioTipo']['anuncio_tipo']; ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $this->Html->image('anuncios/'.$anuncio['Anuncio']['url_foto'],array('alt'=>$anuncio['Anuncio']['titulo'],'align'=>'right')); ?>
			<?php echo $anuncio['Anuncio']['titulo']; ?>
			<br />
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Descripcion'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $anuncio['Anuncio']['descripcion']; ?>
			<br />
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Precio'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $this->Number->currency($anuncio['Anuncio']['precio']); ?>
			<br />
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Url Foto'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $anuncio['Anuncio']['url_foto']; ?>
			<br />
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Usuario'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $this->Html->link($anuncio['Usuario']['nombre'].' '.$anuncio['Usuario']['apellido_paterno'], array('controller' => 'usuarios', 'action' => 'view', $anuncio['Usuario']['usuario_id'])); ?>
			<br />
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Fecha Inicio'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $anuncio['Anuncio']['fecha_inicio']; ?>
			<br />
		</dd>
	</dl>
</div>
<div class="actions">
	<h3><?php echo $this->Html->link(__('Otros Anuncios', true), array('action' => 'index')); ?></h3>
</div>
