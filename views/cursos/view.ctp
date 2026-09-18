<div class="cursos view">
<h2><?php  __('Curso');?> 			
	<?php echo $curso['Curso']['curso']; ?>
</h2>
			<!-- <?php echo $curso['Curso']['curso_id']; ?> -->

		<dl class="viewdata">
		<dt>
		<?php echo $this->Html->image('proveedores/'.$curso['Proveedor']['img_archivo'],array('alt'=>$curso['Proveedor']['proveedor'],'align'=>'right')); ?>
			<?php __('Por'); ?></dt>
			<?php echo $this->Html->link($curso['Proveedor']['proveedor'], array('controller' => 'proveedores', 'action' => 'view', $curso['Proveedor']['proveedor_id'])); ?>
			<br />
		
		</dd><dt><?php __('Lugar'); ?></dt><dd>
		
			<?php echo $curso['Curso']['lugar']; ?>
			<br />
		
		</dd><dt><?php __('Horario'); ?></dt><dd>
		
			<?php echo $curso['Curso']['horario']; ?>
			<br />
		
		</dd><dt><?php __('Categoria'); ?></dt><dd>
		
			<?php echo $this->Html->link($curso['Categoria']['categoria'], array('controller' => 'categorias', 'action' => 'view', $curso['Categoria']['categoria_id'])); ?>
			<br />
		
		</dd><dt><?php __('Descripcion'); ?></dt><dd>
		
			<?php echo $curso['Curso']['descripcion']; ?>
			<br />
		
		</dd><dt><?php __('Costo'); ?></dt><dd><big>
		
			<?php echo $this->Number->currency($curso['Curso']['costo']) ; ?></big>
			<br />
		</dd>
	</dl>
</div>
<div class="actions">
	<h3><?php echo $this->Html->link(__('Ver otros cursos', true), array('action' => 'index')); ?> </li>
	</h3>
</div>
