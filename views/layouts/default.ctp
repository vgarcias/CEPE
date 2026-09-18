<?php
/**
 *
 * PHP versions 4 and 5
 *
 * CakePHP(tm) : Rapid Development Framework (http://cakephp.org)
 * Copyright 2005-2009, Cake Software Foundation, Inc. (http://cakefoundation.org)
 *
 * Licensed under The MIT License
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright 2005-2009, Cake Software Foundation, Inc. (http://cakefoundation.org)
 * @link          http://cakephp.org CakePHP(tm) Project
 * @package       cake
 * @subpackage    cake.cake.console.libs.templates.skel.views.layouts
 * @since         CakePHP(tm) v 0.10.0.1076
 * @license       MIT License (http://www.opensource.org/licenses/mit-license.php)
 */
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<?php echo $this->Html->charset(); ?>
	<title>
		<?php echo Configure::read('Company.name'); ?>
		<?php echo $title_for_layout; ?>
	</title>
	<?php
		echo $this->Html->meta('icon');

		echo $this->Html->css('cepe');
		
		echo $scripts_for_layout;
	?>
</head>
<body>
		<div id="header">
			<?php echo $this->Html->image('logo_encabezado.jpg',array('alt'=>Configure::read('Company.name'),'url'=>'/')); ?>
			<span id="banner">
			<?php echo $this->Html->image('banners/'.$banner['Banner']['ruta'],array('alt'=>$banner['Banner']['textoalterno'],'url'=>$banner['Banner']['url'])); ?>
			</span>
		</div>
<div id="nav"> 
  <ul> 
    <li><a href="/pages/somos">Quienes somos<span class="nav_tr">&nbsp;</span><span class="nav_br">&nbsp;</span><span class="nav_bl">&nbsp;</span></a></li> 
    <li><a href="/cursos">Cursos<span class="nav_tr">&nbsp;</span><span class="nav_br">&nbsp;</span><span class="nav_bl">&nbsp;</span></a></li> 
    <li><a href="/eventos">Eventos<span class="nav_tr">&nbsp;</span><span class="nav_br">&nbsp;</span><span class="nav_bl">&nbsp;</span></a></li> 
    <li><a href="/anuncios">Anuncios<span class="nav_tr">&nbsp;</span><span class="nav_br">&nbsp;</span><span class="nav_bl">&nbsp;</span></a></li> 
    <li><a href="/clasificados">Clasificados<span class="nav_tr">&nbsp;</span><span class="nav_br">&nbsp;</span><span class="nav_bl">&nbsp;</span></a></li> 
    <li><a href="/contacto">Contacto<span class="nav_tr">&nbsp;</span><span class="nav_br">&nbsp;</span><span class="nav_bl">&nbsp;</span></a></li> 
	<?php if (!$this->Session->check('Usuario')){ ?>
    <li><a href="/usuarios/entrar">Inicio de sesi&oacute;n<span class="nav_tr">&nbsp;</span><span class="nav_br">&nbsp;</span><span class="nav_bl">&nbsp;</span></a></li> 
	<?php } else { ?>
    <li><a href="/usuarios/salir">Cerrar sesi&oacute;n<span class="nav_tr">&nbsp;</span><span class="nav_br">&nbsp;</span><span class="nav_bl">&nbsp;</span></a></li> 	
	<?php } ?>
  </ul> 
</div> 		
 
	<div id="container">


			<div id="center" class="column">
				<?php echo $this->Session->flash(); ?>

				<?php echo $content_for_layout; ?>
			</div>
		<div id="left" class="column">
			<div id="menu">
				<ul>
					<li><span id="menu_title">Indique lo que busca</span></li>
					<li>
					<?php
						foreach ($menucategorias as $menucategoria):
						echo $this->Html->link($menucategoria['Categoria']['categoria'], array('controller' => 'categorias', 'action' => 'view', $menucategoria['Categoria']['categoria_id'])); 
						endforeach;
						?>
					</li>
				</ul>
			</div>
		</div>
 
		<div id="right" class="column">
			<h2>This is the right sidebar.</h2>
			<p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat. Ut wisi enim ad minim veniam, quis nostrud exerci tation ullamcorper suscipit lobortis nisl ut aliquip ex ea commodo consequat. Duis autem vel eum iriure dolor in hendrerit in vulputate velit esse molestie consequat, vel illum dolore eu feugiat nulla facilisis at vero eros et accumsan et iusto odio dignissim qui blandit praesent luptatum zzril delenit augue duis dolore te feugait nulla.</p>
		</div>
	</div>

	<div id="footer-wrapper">
		
		<div id="pie_pagina">
		<img src="/img/pie_pagina.jpg" alt="----------" >
		</div>
		<div id="footer">
			<?php echo $this->Html->link('Aviso legal','/pages/legal');?> | 
			<?php echo $this->Html->link('Reglas de uso','/pages/legal');?> | 
			<?php echo utf8_encode($this->Html->link('Política de privacidad','/pages/legal'));?> | 
			<?php echo $this->Html->link('Preguntas frecuentes','/pages/faq');?>
			<br />
			&copy;Derechos Reservados. Comunidad Educadora Proveedora de &Eacute;xito
		</div>
	</div>
	<?php echo $this->element('sql_dump'); ?>
</body>
</html>