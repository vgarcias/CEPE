<?php
class ContactoController extends AppController
{
	var $name = 'Contacto';
	var $uses = 'Contacto';
	var $helpers = array('Html', 'Form', 'Javascript');
	var $components = array('Email', 'Session');
	
	function beforeFilter(){
		$this->setBanner();
		$this->setCategorias();
	}
	
	function index(){
		if(isset($this->data)) {
			$this->Contacto->create($this->data);
			// There is no save(), so we need to validate manually.
			if($this->Contacto->validates()){
				$this->Email->to = Configure::read('CONTACTO_EMAIL');
				$this->Email->replyTo = $this->data['Contacto']['email'];
				$this->Email->from = $this->data['Contacto']['nombre'].' <'.$this->data['Contacto']['email'].'>';
				$this->Email->subject = 'Form web: '.$this->data['Contacto']['titulo'];
				//$this->Email->delivery = 'debug';
				if ($this->Email->send($this->data['Contacto']['mensaje'])) {
					$this->Session->setFlash('Gracias por ponerse en contacto con nosotros');
					//$this->redirect('/');
				} else {
					$this->Session->setFlash('Mensaje no enviado');
				}
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash('Favor de corregir errores');
				//$this->redirect('/contacts');
			}
		}
	}

	function admin_index() {
		
		$this->redirect('/');
	}
	
	
}
?>