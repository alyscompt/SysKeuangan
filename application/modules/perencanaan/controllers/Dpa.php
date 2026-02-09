<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dpa extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		// Login check is handled by MY_Controller
		
		$this->load->model('perencanaan/Dpa_model', 'dpa_model');
		$this->load->model('master/Skpd_model', 'skpd_model');
	}

	public function index()
	{
		$skpd_id = $this->session->userdata('skpd_id');
		$role = $this->session->userdata('role');
		
		if ($role == 'admin' || $role == 'bappeda') {
			$data['dpa_list'] = $this->dpa_model->get_all();
		} else {
			$data['dpa_list'] = $this->dpa_model->get_by_skpd($skpd_id);
		}
		
		$data['page_title'] = 'DPA PD';
		$data['breadcrumb'] = array(
			array('title' => 'Perencanaan', 'url' => 'perencanaan'),
			array('title' => 'DPA PD', 'url' => '')
		);
		$data['content'] = $this->load->view('perencanaan/dpa/index', $data, TRUE);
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

			if ($this->dpa_model->create($data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'DPA berhasil ditambahkan', 'redirect' => site_url('perencanaan/dpa')));
				} else {
					$this->session->set_flashdata('success', 'DPA berhasil ditambahkan');
					redirect('perencanaan/dpa');
				}
			} else {
				$message = 'Gagal menambahkan DPA';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('perencanaan/dpa/create');
				}
			}
		} else {
			$data['subkegiatan_list'] = $this->dpa_model->get_subkegiatan_list($skpd_id, $role);
			// Gunakan get_filtered untuk filter SKPD berdasarkan user
			$data['skpd_list'] = $this->skpd_model->get_filtered();
			$data['page_title'] = 'Tambah DPA PD';
			$data['breadcrumb'] = array(
				array('title' => 'Perencanaan', 'url' => 'perencanaan/dpa'),
				array('title' => 'Tambah DPA', 'url' => '')
			);
			$data['content'] = $this->load->view('perencanaan/dpa/create', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function edit($id)
	{
		$dpa = $this->dpa_model->get($id);
		if (!$dpa) {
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

			if ($this->dpa_model->update($id, $data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'DPA berhasil diupdate', 'redirect' => site_url('perencanaan/dpa')));
				} else {
					$this->session->set_flashdata('success', 'DPA berhasil diupdate');
					redirect('perencanaan/dpa');
				}
			} else {
				$message = 'Gagal mengupdate DPA';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('perencanaan/dpa/edit/' . $id);
				}
			}
		} else {
			$data['dpa'] = $dpa;
			$data['subkegiatan_list'] = $this->dpa_model->get_subkegiatan_list($dpa->skpd_id, $role);
			// Gunakan get_filtered untuk filter SKPD berdasarkan user
			$data['skpd_list'] = $this->skpd_model->get_filtered();
			$data['page_title'] = 'Edit DPA PD';
			$data['breadcrumb'] = array(
				array('title' => 'Perencanaan', 'url' => 'perencanaan/dpa'),
				array('title' => 'Edit DPA', 'url' => '')
			);
			$data['content'] = $this->load->view('perencanaan/dpa/edit', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function delete($id)
	{
		if ($this->dpa_model->delete($id)) {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'success', 'message' => 'DPA berhasil dihapus'));
			} else {
				$this->session->set_flashdata('success', 'DPA berhasil dihapus');
			}
		} else {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'error', 'message' => 'Gagal menghapus DPA'));
			} else {
				$this->session->set_flashdata('error', 'Gagal menghapus DPA');
			}
		}
		
		if (!$this->input->is_ajax_request()) {
			redirect('perencanaan/dpa');
		}
	}
}

