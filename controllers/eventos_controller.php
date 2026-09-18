<?php
class EventosController extends AppController {

	var $name = 'Eventos';
	var $helpers = array('Html','Form','Ajax','Javascript','Number','Time');      
	var $components = array('RequestHandler');
	
	function beforeFilter(){
		$this->setBanner();
		$this->setCategorias();
		$this->__validarStatusUsuario();
	}

	
	function index() {
		$this->Evento->recursive = 0;
		$this->set('eventos', $this->paginate());
	}

	function view($id = null) {
		if (!$id) {
			$this->Session->setFlash(__('Invalid evento', true));
			$this->redirect(array('action' => 'index'));
		}
		$this->set('evento', $this->Evento->read(null, $id));
	}

	function add() {
		if (!empty($this->data)) {
			$this->Evento->create();
			if ($this->Evento->save($this->data)) {
				$this->Session->setFlash(__('The evento has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The evento could not be saved. Please, try again.', true));
			}
		}
		$eventos = $this->Evento->Evento->find('list');
		$proveedores = $this->Evento->Proveedor->find('list');
		$ciudades = $this->Evento->Ciudad->find('list');
		$categorias = $this->Evento->Categorium->find('list');
		$this->set(compact('eventos', 'proveedores', 'ciudades', 'categorias'));
	}

	function edit($id = null) {
		if (!$id && empty($this->data)) {
			$this->Session->setFlash(__('Invalid evento', true));
			$this->redirect(array('action' => 'index'));
		}
		if (!empty($this->data)) {
			if ($this->Evento->save($this->data)) {
				$this->Session->setFlash(__('The evento has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The evento could not be saved. Please, try again.', true));
			}
		}
		if (empty($this->data)) {
			$this->data = $this->Evento->read(null, $id);
		}
		$eventos = $this->Evento->Evento->find('list');
		$proveedores = $this->Evento->Proveedor->find('list');
		$ciudades = $this->Evento->Ciudad->find('list');
		$categorias = $this->Evento->Categorium->find('list');
		$this->set(compact('eventos', 'proveedores', 'ciudades', 'categorias'));
	}

	function delete($id = null) {
		if (!$id) {
			$this->Session->setFlash(__('Invalid id for evento', true));
			$this->redirect(array('action'=>'index'));
		}
		if ($this->Evento->delete($id)) {
			$this->Session->setFlash(__('Evento deleted', true));
			$this->redirect(array('action'=>'index'));
		}
		$this->Session->setFlash(__('Evento was not deleted', true));
		$this->redirect(array('action' => 'index'));
	}

	function __validarStatusUsuario() 
    { 
        if($this->action != 'entrar' && $this->action != 'salir' && $this->action != 'index' && $this->action != 'view') 
        { 
            if($this->Session->check('Usuario') == false) 
            { 
                $this->Session->setFlash('The URL you\'ve followed requires you login.'); 
                $this->redirect('/usuarios/entrar'); 
            } 
        } 
    } 	
}
?>