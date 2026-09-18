<?php 
echo $form->create(null, array('action' => 'index'));
echo $form->input('nombre');
echo $form->input('email');
echo $form->input('titulo');
echo $form->input('mensaje');
echo $form->submit();
echo $form->end();
?>
