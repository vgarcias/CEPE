<div class="login"> 
<h2>Entrar</h2>     
    <?php echo $form->create('Usuario', array('action' => 'entrar'));?> 
        <?php echo $form->input('correo_electronico');?> 
        <?php echo $form->input('clave');?> 
		<?php echo $form->input('urlreferer', array('value'=>$urlreferer,'type' => 'hidden'));?>
        <?php echo $form->submit('Entrar');?> 
    <?php echo $form->end(); ?> 
</div> 