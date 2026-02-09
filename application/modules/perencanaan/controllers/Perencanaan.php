<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Perencanaan extends MY_Controller
{
	
	public function __construct() {
		parent::__construct();
		$this->set_groups([1]);
		
		$this->load->model('perencanaan/Perencanaan_model', 'perencanaan_model');
    }

	public function index()
	{
		$data['page_title'] = 'Perencanaan';
		$data['breadcrumb'] = array(
			array('title' => 'Perencanaan', 'url' => '')
		);
		$data['content'] = $this->load->view('perencanaan/index', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}
}

