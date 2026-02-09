<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tte extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		if (!$this->session->userdata('logged_in')) {
			redirect('auth/login');
		}
		$this->load->model('tte/Tte_model', 'tte_model');
	}

	public function index()
	{
		$data['tte_list'] = $this->tte_model->get_all();
		$data['page_title'] = 'Tanda Tangan Elektronik';
		$data['breadcrumb'] = array(
			array('title' => 'TTE', 'url' => '')
		);
		$data['content'] = $this->load->view('tte/index', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}
}

