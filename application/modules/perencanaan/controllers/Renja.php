<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Renja extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		// Login check is handled by MY_Controller
		
		$this->load->model('perencanaan/Renja_model', 'renja_model');
		$this->load->model('master/Skpd_model', 'skpd_model');
	}

	public function index()
	{
		$skpd_id = $this->session->userdata('skpd_id');
		$role = $this->session->userdata('role');
		
		if ($role == 'admin' || $role == 'bappeda') {
			$data['renja_list'] = $this->renja_model->get_all();
		} else {
			$data['renja_list'] = $this->renja_model->get_by_skpd($skpd_id);
		}
		
		$data['page_title'] = 'Renja PD';
		$data['breadcrumb'] = array(
			array('title' => 'Perencanaan', 'url' => 'perencanaan'),
			array('title' => 'Renja PD', 'url' => '')
		);
		$data['content'] = $this->load->view('perencanaan/renja/index', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}

	public function create()
	{
		$skpd_id = $this->session->userdata('skpd_id');
		$role = $this->session->userdata('role');
		
		if ($this->input->post()) {
			$data = array(
				'tahun' => $this->input->post('tahun'),
				'skpd_id' => $role == 'skpd' ? $skpd_id : $this->input->post('skpd_id'),
				'subkegiatan_id' => $this->input->post('subkegiatan_id'),
				'pagu_anggaran' => $this->input->post('pagu_anggaran'),
				'tipe' => $this->input->post('tipe'),
				'status' => 'draft'
			);

			if ($this->renja_model->create($data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'Renja berhasil ditambahkan', 'redirect' => site_url('perencanaan/renja')));
				} else {
					$this->session->set_flashdata('success', 'Renja berhasil ditambahkan');
					redirect('perencanaan/renja');
				}
			} else {
				$message = 'Gagal menambahkan Renja';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('perencanaan/renja/create');
				}
			}
		} else {
			$data['subkegiatan_list'] = $this->renja_model->get_subkegiatan_list($skpd_id, $role);
			// Gunakan get_filtered untuk filter SKPD berdasarkan user
			$data['skpd_list'] = $this->skpd_model->get_filtered();
			$data['page_title'] = 'Tambah Renja PD';
			$data['breadcrumb'] = array(
				array('title' => 'Perencanaan', 'url' => 'perencanaan/renja'),
				array('title' => 'Tambah Renja', 'url' => '')
			);
			$data['content'] = $this->load->view('perencanaan/renja/create', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function edit($id)
	{
		$renja = $this->renja_model->get($id);
		if (!$renja) {
			show_404();
		}

		$skpd_id = $this->session->userdata('skpd_id');
		$role = $this->session->userdata('role');

		if ($this->input->post()) {
			$data = array(
				'tahun' => $this->input->post('tahun'),
				'subkegiatan_id' => $this->input->post('subkegiatan_id'),
				'pagu_anggaran' => $this->input->post('pagu_anggaran'),
				'tipe' => $this->input->post('tipe'),
				'status' => $this->input->post('status')
			);

			if ($role == 'admin' || $role == 'bappeda') {
				$data['skpd_id'] = $this->input->post('skpd_id');
			}

			if ($this->renja_model->update($id, $data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'Renja berhasil diupdate', 'redirect' => site_url('perencanaan/renja')));
				} else {
					$this->session->set_flashdata('success', 'Renja berhasil diupdate');
					redirect('perencanaan/renja');
				}
			} else {
				$message = 'Gagal mengupdate Renja';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('perencanaan/renja/edit/' . $id);
				}
			}
		} else {
			$data['renja'] = $renja;
			$data['subkegiatan_list'] = $this->renja_model->get_subkegiatan_list($renja->skpd_id, $role);
			// Gunakan get_filtered untuk filter SKPD berdasarkan user
			$data['skpd_list'] = $this->skpd_model->get_filtered();
			$data['page_title'] = 'Edit Renja PD';
			$data['breadcrumb'] = array(
				array('title' => 'Perencanaan', 'url' => 'perencanaan/renja'),
				array('title' => 'Edit Renja', 'url' => '')
			);
			$data['content'] = $this->load->view('perencanaan/renja/edit', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function delete($id)
	{
		if ($this->renja_model->delete($id)) {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'success', 'message' => 'Renja berhasil dihapus'));
			} else {
				$this->session->set_flashdata('success', 'Renja berhasil dihapus');
			}
		} else {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'error', 'message' => 'Gagal menghapus Renja'));
			} else {
				$this->session->set_flashdata('error', 'Gagal menghapus Renja');
			}
		}
		
		if (!$this->input->is_ajax_request()) {
			redirect('perencanaan/renja');
		}
	}
}

