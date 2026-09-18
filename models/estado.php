<?php
class Estado extends AppModel {
	var $name = 'Estado';
	var $primaryKey = 'estado_id';
	var $displayField = 'estado';
	var $order = 'Estado.estado ASC';

	//The Associations below have been created with all possible keys, those that are not needed can be removed

	var $belongsTo = array(
		'Pais' => array(
			'className' => 'Pais',
			'foreignKey' => 'pais_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		)
	);

	var $hasMany = array(
		'Ciudad' => array(
			'className' => 'Ciudad',
			'foreignKey' => 'estado_id',
			'dependent' => false,
			'conditions' => '',
			'fields' => '',
			'order' => '',
			'limit' => '',
			'offset' => '',
			'exclusive' => '',
			'finderQuery' => '',
			'counterQuery' => ''
		),'Usuario'=>array()
	);

}
?>