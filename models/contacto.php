<?php
class Contacto extends AppModel {
	var $name = 'Contacto';
	var $useTable = false;  // Not using the database, of course.

	// All the fancy validation you could ever want.
	var $validate = array(
	    'name' => array(
	        'rule' => '/.+/',
			'allowEmpty' => false,
	        'required' => true,
	    ),
		'mensaje' => array(
	        'rule' => array('minLength', 5),
			'message' => 'El campo de Mensaje es requerido'
	    ),
		'email' => array(
	        'rule' => 'email',
			'message' => 'El campo de email debe ser una direccion de correo electrónico válida'
	    ),
	);

	// This is where the magic happens
	function schema() {
		return array (
			'nombre' => array('type' => 'string', 'length' => 60),
			'email' => array('type' => 'string', 'length' => 60),
			'mensaje' => array('type' => 'text', 'length' => 2000),
			'titulo' => array('type' => 'string', 'length' => 100),
		);
	}
}

?>