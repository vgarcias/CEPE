<?php
class CursosController extends AppController {

	var $name = 'Cursos';	
	var $helpers = array('Html','Form','Ajax','Javascript','Number','Time');      
	var $components = array('RequestHandler');

	function beforeFilter(){
		$this->setBanner();
		$this->setCategorias();
		$this->__validarStatusUsuario();
	}


	function index() {
		$this->Curso->recursive = 0;
		$this->set('cursos', $this->paginate());
	}

	function view($id = null) {
		if (!$id) {
			$this->Session->setFlash(__('Invalid curso', true));
			$this->redirect(array('action' => 'index'));
		}
		$this->set('curso', $this->Curso->read(null, $id));
	}

	function add() {
		if (!empty($this->data)) {
			$this->Curso->create();
			if ($this->Curso->save($this->data)) {
				$this->Session->setFlash(__('The curso has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The curso could not be saved. Please, try again.', true));
			}
		}
		$usuarioid = $this->Session->read('Usuario');
		//$this->Session->setFlash($usuarioid['usuario_id']);
		$this->Curso->Proveedor->unbindModel(array('belongsTo' => array('Usuario')));
		$this->Curso->Proveedor->unbindModel(array('belongsTo' => array('Ciudad')));
		$proveedores = $this->Curso->Proveedor->findAllByUsuarioId($usuarioid['usuario_id'],array('Proveedor.proveedor_id','Proveedor.proveedor'));
		$categorias = $this->Curso->Categoria->find('list');
		$this->set('usuario',$this->Session->read('Usuario'));
		$this->set(compact('proveedores', 'categorias'));
	}

	function edit($id = null) {
		if (!$id && empty($this->data)) {
			$this->Session->setFlash(__('Invalid curso', true));
			$this->redirect(array('action' => 'index'));
		}
		if (!empty($this->data)) {
			if ($this->Curso->save($this->data)) {
				$this->Session->setFlash(__('The curso has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The curso could not be saved. Please, try again.', true));
			}
		}
		if (empty($this->data)) {
			$this->data = $this->Curso->read(null, $id);
		}
		$proveedores = $this->Curso->Proveedor->find('list');
		$categorias = $this->Curso->Categoria->find('list');
		$this->set('usuario',$this->Session->read('Usuario'));
		$this->set(compact('proveedores', 'categorias', 'usuarios'));
	}

	function delete($id = null) {
		if (!$id) {
			$this->Session->setFlash(__('Invalid id for curso', true));
			$this->redirect(array('action'=>'index'));
		}
		if ($this->Curso->delete($id)) {
			$this->Session->setFlash(__('Curso deleted', true));
			$this->redirect(array('action'=>'index'));
		}
		$this->Session->setFlash(__('Curso was not deleted', true));
		$this->redirect(array('action' => 'index'));
	}
	
	function admin_index() {
		
		//$this->Curso->recursive = 0;
		$objSession = $this->Session->read('Usuario');
		$this->paginate = array('conditions' => array('Curso.usuario_id' => $objSession['usuario_id']));
		$this->Curso->findByUsuarioId($objSession['usuario_id']);
		//$this->Curso->find('all', array('conditions' => array('Curso.usuario_id' => $objSession['usuario_id'])));
		$this->set('cursos', $this->paginate());
	}

	function admin_view($id = null) {
		if (!$id) {
			$this->Session->setFlash(__('Invalid curso', true));
			$this->redirect(array('action' => 'index'));
		}
		$objUsuario = $this->Curso->read(null,$id);
		$objSession = $this->Session->read('Usuario');
		$varUsuario =$objUsuario['Curso']['usuario_id'];
		if ($objSession['usuario_id']==$varUsuario){
			$this->set('curso', $this->Curso->read(null, $id));
		} else {
			$this->redirect(array('action' => 'index'));
		}
	}

	function admin_add() {
		if (!empty($this->data)) {
			$this->Curso->create();
			if ($this->Curso->save($this->data)) {
				$this->Session->setFlash(__('The curso has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The curso could not be saved. Please, try again.', true));
			}
		}
		$proveedores = $this->Curso->Proveedor->find('list');
		$categorias = $this->Curso->Categoria->find('list');
		$usuarios = $this->Curso->Usuario->find('list');
		$this->set(compact('proveedores', 'categorias', 'usuarios'));
	}

	function admin_edit($id = null) {
		if (!$id && empty($this->data)) {
			$this->Session->setFlash(__('Invalid curso', true));
			$this->redirect(array('action' => 'index'));
		}
		if (!empty($this->data)) {
			if ($this->Curso->save($this->data)) {
				$this->Session->setFlash(__('The curso has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The curso could not be saved. Please, try again.', true));
			}
		}
		if (empty($this->data)) {
			$objUsuario = $this->Curso->read(null,$id);
			$objSession = $this->Session->read('Usuario');
			$varUsuario =$objUsuario['Curso']['usuario_id'];
			if ($objSession['usuario_id']==$varUsuario){
				$this->data = $this->Curso->read(null, $id);
			} else {
				$this->redirect(array('action' => 'index'));
			}
		}
		$proveedores = $this->Curso->Proveedor->find('list');
		$categorias = $this->Curso->Categoria->find('list');
		$usuarios = $this->Curso->Usuario->find('list');
		$this->set(compact('proveedores', 'categorias', 'usuarios'));
	}

	function admin_delete($id = null) {
		if (!$id) {
			$this->Session->setFlash(__('Invalid id for curso', true));
			$this->redirect(array('action'=>'index'));
		}
		if ($this->Curso->delete($id)) {
			$this->Session->setFlash(__('Curso deleted', true));
			$this->redirect(array('action'=>'index'));
		}
		$this->Session->setFlash(__('Curso was not deleted', true));
		$this->redirect(array('action' => 'index'));
	}
	
	function __validarStatusUsuario() 
    { 
        if($this->action != 'entrar' && $this->action != 'salir' && $this->action != 'index' && $this->action != 'view') 
        { 
            if($this->Session->check('Usuario') == false) 
            { 
                $this->Session->setFlash('The URL you\'ve followed requires you login.'); 
				$this->Session->write('urlreferer', '/'.strtolower($this->name).'/'.$this->action);
                $this->redirect('/usuarios/entrar'); 
            } 
        } 
    } 	
}
?>