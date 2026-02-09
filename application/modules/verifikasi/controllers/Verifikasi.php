<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Verifikasi extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		if (!$this->session->userdata('logged_in') || ($this->session->userdata('role') != 'bappeda' && $this->session->userdata('role') != 'admin')) {
			redirect('auth/login');
		}
		$this->load->model('verifikasi/Verifikasi_model', 'verifikasi_model');
	}

	public function index()
	{
		$data['verifikasi_list'] = $this->verifikasi_model->get_all();
		$data['page_title'] = 'Verifikasi Data';
		$data['breadcrumb'] = array(
			array('title' => 'Verifikasi', 'url' => '')
		);
		$data['content'] = $this->load->view('verifikasi/index', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}

	public function verify($id)
	{
		$verifikasi = $this->verifikasi_model->get($id);
		if (!$verifikasi) {
			show_404();
		}

		if ($this->input->post()) {
			$data = array(
				'status_verifikasi' => $this->input->post('status_verifikasi'),
				'catatan_verifikasi' => $this->input->post('catatan_verifikasi'),
				'catatan_reviu' => $this->input->post('catatan_reviu'),
				'is_dikembalikan' => $this->input->post('status_verifikasi') == 'dikembalikan' ? 1 : 0,
				'alasan_pengembalian' => $this->input->post('alasan_pengembalian'),
				'tanggal_verifikasi' => date('Y-m-d H:i:s'),
				'verified_by' => $this->session->userdata('user_id')
			);

			if ($this->verifikasi_model->update($id, $data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'Verifikasi berhasil', 'redirect' => site_url('verifikasi')));
				} else {
					$this->session->set_flashdata('success', 'Verifikasi berhasil');
					redirect('verifikasi');
				}
			}
		} else {
			$data['verifikasi'] = $verifikasi;
			$data['page_title'] = 'Verifikasi Data';
			$data['content'] = $this->load->view('verifikasi/verify', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}
}

