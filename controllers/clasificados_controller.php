<?php
class ClasificadosController extends AppController {

	var $name = 'Clasificados';
	var $helpers = array('Html','Form','Ajax','Javascript','Number','Time');      
	var $components = array('RequestHandler');
	
	function beforeFilter(){
		$this->setBanner();
		$this->setCategorias();
	}

	function index() {
		$this->Clasificado->recursive = 0;
		$this->paginate = array('order' => array('clasificado.categoria_id' => 'asc'));
		$this->set('clasificados', $this->paginate());
	}

	function view($id = null) {
		if (!$id) {
			$this->Session->setFlash(__('Invalid clasificado', true));
			$this->redirect(array('action' => 'index'));
		}
		$this->set('clasificado', $this->Clasificado->read(null, $id));
	}

	function category($id = null) {
		if (!$id) {
			$this->Session->setFlash(__('Invalid category', true));
			$this->redirect(array('action' => 'index'));
		}
		$otrascategorias = $this->Categoria->find('all');
		$this->set('otrascategorias',$otrascategorias);
		$this->set('categoria',$this->Categoria->read(null, $id));
		//$this->paginate = array('order' => array('clasificado.categoria_id' => 'asc'));		
		//$this->set('clasificados', $this->Clasificado->FindByCategoriaId($id));
		$this->paginate = array('conditions' => array('clasificado.categoria_id' => $id));
		$this->set('clasificados', $this->paginate());

	}
	
	
	function add() {
		if (!empty($this->data)) {
			$this->Clasificado->create();
			if ($this->Clasificado->save($this->data)) {
				$this->Session->setFlash(__('The clasificado has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The clasificado could not be saved. Please, try again.', true));
			}
		}
		$categorias = $this->Clasificado->Categoria->find('list');
		$proveedores = $this->Clasificado->Proveedor->find('list');
		$this->set(compact('categorias', 'proveedores'));
	}

	function edit($id = null) {
		if (!$id && empty($this->data)) {
			$this->Session->setFlash(__('Invalid clasificado', true));
			$this->redirect(array('action' => 'index'));
		}
		if (!empty($this->data)) {
			if ($this->Clasificado->save($this->data)) {
				$this->Session->setFlash(__('The clasificado has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The clasificado could not be saved. Please, try again.', true));
			}
		}
		if (empty($this->data)) {
			$this->data = $this->Clasificado->read(null, $id);
		}
		$categorias = $this->Clasificado->Categoria->find('list');
		$proveedores = $this->Clasificado->Proveedor->find('list');
		$this->set(compact('categorias', 'proveedores'));
	}

	function delete($id = null) {
		if (!$id) {
			$this->Session->setFlash(__('Invalid id for clasificado', true));
			$this->redirect(array('action'=>'index'));
		}
		if ($this->Clasificado->delete($id)) {
			$this->Session->setFlash(__('Clasificado deleted', true));
			$this->redirect(array('action'=>'index'));
		}
		$this->Session->setFlash(__('Clasificado was not deleted', true));
		$this->redirect(array('action' => 'index'));
	}
	function admin_index() {
		$this->Clasificado->recursive = 0;
		$this->set('clasificados', $this->paginate());
	}

	function admin_view($id = null) {
		if (!$id) {
			$this->Session->setFlash(__('Invalid clasificado', true));
			$this->redirect(array('action' => 'index'));
		}
		$this->set('clasificado', $this->Clasificado->read(null, $id));
	}

	function admin_add() {
		if (!empty($this->data)) {
			$this->Clasificado->create();
			if ($this->Clasificado->save($this->data)) {
				$this->Session->setFlash(__('The clasificado has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The clasificado could not be saved. Please, try again.', true));
			}
		}
		$categorias = $this->Clasificado->Categoria->find('list');
		$proveedores = $this->Clasificado->Proveedor->find('list');
		$this->set(compact('categorias', 'proveedores'));
	}

	function admin_edit($id = null) {
		if (!$id && empty($this->data)) {
			$this->Session->setFlash(__('Invalid clasificado', true));
			$this->redirect(array('action' => 'index'));
		}
		if (!empty($this->data)) {
			if ($this->Clasificado->save($this->data)) {
				$this->Session->setFlash(__('The clasificado has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The clasificado could not be saved. Please, try again.', true));
			}
		}
		if (empty($this->data)) {
			$this->data = $this->Clasificado->read(null, $id);
		}
		$categorias = $this->Clasificado->Categoria->find('list');
		$proveedores = $this->Clasificado->Proveedor->find('list');
		$this->set(compact('categorias', 'proveedores'));
	}

	function admin_delete($id = null) {
		if (!$id) {
			$this->Session->setFlash(__('Invalid id for clasificado', true));
			$this->redirect(array('action'=>'index'));
		}
		if ($this->Clasificado->delete($id)) {
			$this->Session->setFlash(__('Clasificado deleted', true));
			$this->redirect(array('action'=>'index'));
		}
		$this->Session->setFlash(__('Clasificado was not deleted', true));
		$this->redirect(array('action' => 'index'));
	}
}
?>