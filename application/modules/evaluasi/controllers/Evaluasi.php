<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Evaluasi extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		if (!$this->session->userdata('logged_in') || ($this->session->userdata('role') != 'bappeda' && $this->session->userdata('role') != 'admin')) {
			redirect('auth/login');
		}
		$this->load->model('evaluasi/Evaluasi_model', 'evaluasi_model');
	}

	public function index()
	{
		$data['evaluasi_list'] = $this->evaluasi_model->get_all();
		$data['page_title'] = 'Evaluasi Kinerja';
		$data['breadcrumb'] = array(
			array('title' => 'Evaluasi', 'url' => '')
		);
		$data['content'] = $this->load->view('evaluasi/index', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}

	public function calculate($skpd_id, $tahun, $periode, $bulan = NULL, $triwulan = NULL)
	{
		// Calculate performance evaluation
		$result = $this->evaluasi_model->calculate_evaluasi($skpd_id, $tahun, $periode, $bulan, $triwulan);
		
		if ($result) {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'success', 'message' => 'Evaluasi berhasil dihitung', 'redirect' => site_url('evaluasi')));
			} else {
				$this->session->set_flashdata('success', 'Evaluasi berhasil dihitung');
				redirect('evaluasi');
			}
		}
	}
}

