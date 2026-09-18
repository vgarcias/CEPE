<?php
class CategoriasController extends AppController {

	var $name = 'Categorias';
	var $helpers = array('Html','Form','Ajax','Javascript','Number','Time');      
	var $components = array('RequestHandler');
	
	function beforeFilter(){
		$this->setBanner();
		$this->setCategorias();
	}

	function view($id = null) {
		if (!$id) {
			$this->Session->setFlash(__('Invalid categoria', true));
			$this->redirect(array('action' => 'index'));
		}
		$this->set('categoria', $this->Categoria->read(null, $id));
		$this->loadModel('Proveedor');
		$proveedores = $this->Proveedor->query('SELECT * FROM  proveedores as P INNER JOIN proveedor_categorias as PC ON P.proveedor_id = PC.proveedor_id WHERE PC.categoria_id ='.$id);
		$this->set('proveedores',$proveedores);
		}
	
	function admin_index() {
		$this->Categoria->recursive = 0;
		$this->set('categorias', $this->paginate());
	}

	function admin_view($id = null) {
		if (!$id) {
			$this->Session->setFlash(__('Invalid categoria', true));
			$this->redirect(array('action' => 'index'));
		}
		$this->set('categoria', $this->Categoria->read(null, $id));
	}

	function admin_add() {
		if (!empty($this->data)) {
			$this->Categoria->create();
			if ($this->Categoria->save($this->data)) {
				$this->Session->setFlash(__('The categoria has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The categoria could not be saved. Please, try again.', true));
			}
		}
		$categorias = $this->Categoria->find('list');
		$this->set(compact('categorias'));
	}

	function admin_edit($id = null) {
		if (!$id && empty($this->data)) {
			$this->Session->setFlash(__('Invalid categoria', true));
			$this->redirect(array('action' => 'index'));
		}
		if (!empty($this->data)) {
			if ($this->Categoria->save($this->data)) {
				$this->Session->setFlash(__('The categoria has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The categoria could not be saved. Please, try again.', true));
			}
		}
		if (empty($this->data)) {
			$this->data = $this->Categoria->read(null, $id);
		}
	}

	function admin_delete($id = null) {
		if (!$id) {
			$this->Session->setFlash(__('Invalid id for categoria', true));
			$this->redirect(array('action'=>'index'));
		}
		if ($this->Categoria->delete($id)) {
			$this->Session->setFlash(__('Categoria deleted', true));
			$this->redirect(array('action'=>'index'));
		}
		$this->Session->setFlash(__('Categoria was not deleted', true));
		$this->redirect(array('action' => 'index'));
	}
}
?>