<?php
/**
 * Application level Controller
 *
 * This file is application-wide controller file. You can put all
 * application-wide controller-related methods here.
 *
 * PHP versions 4 and 5
 *
 * CakePHP(tm) : Rapid Development Framework (http://cakephp.org)
 * Copyright 2005-2010, Cake Software Foundation, Inc. (http://cakefoundation.org)
 *
 * Licensed under The MIT License
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright 2005-2010, Cake Software Foundation, Inc. (http://cakefoundation.org)
 * @link          http://cakephp.org CakePHP(tm) Project
 * @package       cake
 * @subpackage    cake.app
 * @since         CakePHP(tm) v 0.2.9
 * @license       MIT License (http://www.opensource.org/licenses/mit-license.php)
 */

/**
 * Application Controller
 *
 * Add your application-wide methods in the class below, your controllers
 * will inherit them.
 *
 * @package       cake
 * @subpackage    cake.app
 */
class AppController extends Controller {

	function setBanner(){
		$this->loadModel('Banner');
		$banner=$this->Banner->read(null, 1);
		$this->set(compact('banner',$banner));
	}

	function setCategorias(){
		$this->loadModel('Categoria');
		$menucategorias = $this->Categoria->query('SELECT Categoria.categoria_id, Categoria.categoria FROM categorias as Categoria order by orden');
		$this->set(compact('menucategorias',$menucategorias));
	}
	/**
	 * Outputs model >find list in json format.
	 * Used for dependent select to update data after parent select changed,
	 */ 	 
	function jsonList($model, $conditions) {
        if (!$conditions) {
            $mixes = array();
        }
        else{
            $mixes = $model->find('list', $conditions);
        }
 
		$json = array();
		$i = 0;  
		foreach ($mixes as $key => $mix) {
			$json[$i]['id'] = $key;
			$json[$i]['name'] = $mix;
			$i++;
		}
 
        $this->set('jsonVariables', $json);
        $this->render(null, 'ajax', '/elements/json');
        exit();

	}
	
}
