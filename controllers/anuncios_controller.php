<?php
class AnunciosController extends AppController {

	var $name = 'Anuncios';
	var $helpers = array('Html','Form','Ajax','Javascript','Number','Time');      
	var $components = array('RequestHandler');

	function beforeFilter(){
		$this->setBanner();
		$this->setCategorias();
	}

	function index() {
		$this->Anuncio->recursive = 0;
		$this->paginate = array('order' => array('anuncio.anuncio_tipo_id' => 'asc'));
		$this->set('anuncios', $this->paginate());
	}

	function view($id = null) {
		if (!$id) {
			$this->Session->setFlash(__('Invalid anuncio', true));
			$this->redirect(array('action' => 'index'));
		}
		$this->set('anuncio', $this->Anuncio->read(null, $id));
	}

	function add() {
		if (!empty($this->data)) {
			$this->Anuncio->create();
			if ($this->Anuncio->save($this->data)) {
				$this->Session->setFlash(__('The anuncio has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The anuncio could not be saved. Please, try again.', true));
			}
		}
		$usuarios = $this->Anuncio->Usuario->find('list');
		$anuncioTipos = $this->Anuncio->AnuncioTipo->find('list');
		$this->set(compact('usuarios', 'anuncioTipos'));
	}

	function edit($id = null) {
		if (!$id && empty($this->data)) {
			$this->Session->setFlash(__('Invalid anuncio', true));
			$this->redirect(array('action' => 'index'));
		}
		if (!empty($this->data)) {
			if ($this->Anuncio->save($this->data)) {
				$this->Session->setFlash(__('The anuncio has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The anuncio could not be saved. Please, try again.', true));
			}
		}
		if (empty($this->data)) {
			$this->data = $this->Anuncio->read(null, $id);
		}
		$usuarios = $this->Anuncio->Usuario->find('list');
		$anuncioTipos = $this->Anuncio->AnuncioTipo->find('list');
		$this->set(compact('usuarios', 'anuncioTipos'));
	}

	function delete($id = null) {
		if (!$id) {
			$this->Session->setFlash(__('Invalid id for anuncio', true));
			$this->redirect(array('action'=>'index'));
		}
		if ($this->Anuncio->delete($id)) {
			$this->Session->setFlash(__('Anuncio deleted', true));
			$this->redirect(array('action'=>'index'));
		}
		$this->Session->setFlash(__('Anuncio was not deleted', true));
		$this->redirect(array('action' => 'index'));
	}
}
?>