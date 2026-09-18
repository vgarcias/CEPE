<?php
class ProveedoresController extends AppController {

	var $name = 'Proveedores';
	
	function beforeFilter(){
		$this->setBanner();
		$this->setCategorias();
	}

	function index() {
		$this->Proveedor->recursive = 0;
		$this->set('proveedores', $this->paginate());
	}

	function view($id = null) {
		if (!$id) {
			$this->Session->setFlash(__('Invalid proveedor', true));
			$this->redirect(array('action' => 'index'));
		}
		$this->set('proveedor', $this->Proveedor->read(null, $id));
	}

	function add() {
		if (!empty($this->data)) {
			$this->Proveedor->create();
			if ($this->Proveedor->save($this->data)) {
				$this->Session->setFlash(__('The proveedor has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The proveedor could not be saved. Please, try again.', true));
			}
		}
		$usuarios = $this->Proveedor->Usuario->find('list');
		$ciudades = $this->Proveedor->Ciudad->find('list');
		$this->set(compact('usuarios', 'ciudades'));
	}

	function edit($id = null) {
		if (!$id && empty($this->data)) {
			$this->Session->setFlash(__('Invalid proveedor', true));
			$this->redirect(array('action' => 'index'));
		}
		if (!empty($this->data)) {
			if ($this->Proveedor->save($this->data)) {
				$this->Session->setFlash(__('The proveedor has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The proveedor could not be saved. Please, try again.', true));
			}
		}
		if (empty($this->data)) {
			$this->data = $this->Proveedor->read(null, $id);
		}
		$usuarios = $this->Proveedor->Usuario->find('list');
		$ciudades = $this->Proveedor->Ciudad->find('list');
		$this->set(compact('usuarios', 'ciudades'));
	}

	function delete($id = null) {
		if (!$id) {
			$this->Session->setFlash(__('Invalid id for proveedor', true));
			$this->redirect(array('action'=>'index'));
		}
		if ($this->Proveedor->delete($id)) {
			$this->Session->setFlash(__('Proveedor deleted', true));
			$this->redirect(array('action'=>'index'));
		}
		$this->Session->setFlash(__('Proveedor was not deleted', true));
		$this->redirect(array('action' => 'index'));
	}
	function admin_index() {
		$this->Proveedor->recursive = 0;
		$this->set('proveedores', $this->paginate());
	}

	function admin_view($id = null) {
		if (!$id) {
			$this->Session->setFlash(__('Invalid proveedor', true));
			$this->redirect(array('action' => 'index'));
		}
		$this->set('proveedor', $this->Proveedor->read(null, $id));
	}

	function admin_add() {
		if (!empty($this->data)) {
			$this->Proveedor->create();
			if ($this->Proveedor->save($this->data)) {
				$this->Session->setFlash(__('The proveedor has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The proveedor could not be saved. Please, try again.', true));
			}
		}
		$usuarios = $this->Proveedor->Usuario->find('list');
		$ciudades = $this->Proveedor->Ciudad->find('list');
		$this->set(compact('usuarios', 'ciudades'));
	}

	function admin_edit($id = null) {
		if (!$id && empty($this->data)) {
			$this->Session->setFlash(__('Invalid proveedor', true));
			$this->redirect(array('action' => 'index'));
		}
		if (!empty($this->data)) {
			if ($this->Proveedor->save($this->data)) {
				$this->Session->setFlash(__('The proveedor has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The proveedor could not be saved. Please, try again.', true));
			}
		}
		if (empty($this->data)) {
			$this->data = $this->Proveedor->read(null, $id);
		}
		$usuarios = $this->Proveedor->Usuario->find('list');
		$ciudades = $this->Proveedor->Ciudad->find('list');
		$this->set(compact('usuarios', 'ciudades'));
	}

	function admin_delete($id = null) {
		if (!$id) {
			$this->Session->setFlash(__('Invalid id for proveedor', true));
			$this->redirect(array('action'=>'index'));
		}
		if ($this->Proveedor->delete($id)) {
			$this->Session->setFlash(__('Proveedor deleted', true));
			$this->redirect(array('action'=>'index'));
		}
		$this->Session->setFlash(__('Proveedor was not deleted', true));
		$this->redirect(array('action' => 'index'));
	}
}
?>