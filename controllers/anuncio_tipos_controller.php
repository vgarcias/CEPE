<?php
class AnuncioTiposController extends AppController {

	var $name = 'AnuncioTipos';

	function index() {
		$this->AnuncioTipo->recursive = 0;
		$this->set('anuncioTipos', $this->paginate());
	}

	function view($id = null) {
		if (!$id) {
			$this->Session->setFlash(__('Invalid anuncio tipo', true));
			$this->redirect(array('action' => 'index'));
		}
		$this->set('anuncioTipo', $this->AnuncioTipo->read(null, $id));
	}

	function add() {
		if (!empty($this->data)) {
			$this->AnuncioTipo->create();
			if ($this->AnuncioTipo->save($this->data)) {
				$this->Session->setFlash(__('The anuncio tipo has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The anuncio tipo could not be saved. Please, try again.', true));
			}
		}
	}

	function edit($id = null) {
		if (!$id && empty($this->data)) {
			$this->Session->setFlash(__('Invalid anuncio tipo', true));
			$this->redirect(array('action' => 'index'));
		}
		if (!empty($this->data)) {
			if ($this->AnuncioTipo->save($this->data)) {
				$this->Session->setFlash(__('The anuncio tipo has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The anuncio tipo could not be saved. Please, try again.', true));
			}
		}
		if (empty($this->data)) {
			$this->data = $this->AnuncioTipo->read(null, $id);
		}
	}

	function delete($id = null) {
		if (!$id) {
			$this->Session->setFlash(__('Invalid id for anuncio tipo', true));
			$this->redirect(array('action'=>'index'));
		}
		if ($this->AnuncioTipo->delete($id)) {
			$this->Session->setFlash(__('Anuncio tipo deleted', true));
			$this->redirect(array('action'=>'index'));
		}
		$this->Session->setFlash(__('Anuncio tipo was not deleted', true));
		$this->redirect(array('action' => 'index'));
	}
}
?>