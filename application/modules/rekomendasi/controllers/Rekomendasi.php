<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rekomendasi extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		// MY_Controller already handles login check
		// Additional role check for bappeda and admin only
		$role = $this->session->userdata('role');
		if ($role != 'bappeda' && $role != 'admin') {
			$this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
			redirect('dashboard');
		}
		$this->load->model('rekomendasi/Rekomendasi_model', 'rekomendasi_model');
	}

	public function index()
	{
		$data['rekomendasi_list'] = $this->rekomendasi_model->get_all();
		$data['page_title'] = 'Rekomendasi & Tindak Lanjut';
		$data['breadcrumb'] = array(
			array('title' => 'Rekomendasi', 'url' => '')
		);
		$data['content'] = $this->load->view('rekomendasi/index', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}

	public function create()
	{
		// Load required models
		$this->load->model('master/Skpd_model', 'skpd_model');
		$this->load->model('perencanaan/Subkegiatan_model', 'subkegiatan_model');
		
		$data['skpd_list'] = $this->skpd_model->get_all();
		$data['subkegiatan_list'] = $this->subkegiatan_model->get_all();
		$data['page_title'] = 'Tambah Rekomendasi';
		$data['breadcrumb'] = array(
			array('title' => 'Rekomendasi', 'url' => 'rekomendasi'),
			array('title' => 'Tambah', 'url' => '')
		);
		$data['content'] = $this->load->view('rekomendasi/create', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}

	public function store()
	{
		// Handle form submission
		if ($this->input->method() === 'post') {
			$data = array(
				'judul_rekomendasi' => $this->input->post('judul_rekomendasi'),
				'skpd_id' => $this->input->post('skpd_id'),
				'subkegiatan_id' => $this->input->post('subkegiatan_id'),
				'jenis' => $this->input->post('jenis'),
				'status' => $this->input->post('status') ? $this->input->post('status') : 'draft',
				'deskripsi' => $this->input->post('deskripsi'),
				'created_at' => date('Y-m-d H:i:s'),
				'created_by' => $this->session->userdata('user_id')
			);

			if ($this->rekomendasi_model->create($data)) {
				$this->session->set_flashdata('success', 'Rekomendasi berhasil ditambahkan.');
				redirect('rekomendasi');
			} else {
				$this->session->set_flashdata('error', 'Gagal menambahkan rekomendasi.');
				redirect('rekomendasi/create');
			}
		} else {
			show_404();
		}
	}
}

