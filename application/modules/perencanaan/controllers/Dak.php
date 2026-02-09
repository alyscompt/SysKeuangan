<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dak extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		// Login check is handled by MY_Controller
		
		$this->load->model('perencanaan/Dak_model', 'dak_model');
		$this->load->model('master/Skpd_model', 'skpd_model');
	}

	public function index()
	{
		$data['dak_list'] = $this->dak_model->get_all();
		$data['page_title'] = 'DAK';
		$data['breadcrumb'] = array(
			array('title' => 'Perencanaan', 'url' => 'perencanaan'),
			array('title' => 'DAK', 'url' => '')
		);
		$data['content'] = $this->load->view('perencanaan/dak/index', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}

	public function create()
	{
		if ($this->input->post()) {
			$this->load->helper('data_filter');
			$role = get_user_role();
			$skpd_id = get_user_skpd_id();
			
			$data = array(
				'tahun' => $this->input->post('tahun'),
				'kode_dak' => $this->input->post('kode_dak'),
				'nama_dak' => $this->input->post('nama_dak'),
				'jenis' => $this->input->post('jenis'),
				'skpd_id' => (is_admin_role() && $this->input->post('skpd_id')) ? $this->input->post('skpd_id') : $skpd_id,
				'subkegiatan_id' => $this->input->post('subkegiatan_id'),
				'pagu_anggaran' => $this->input->post('pagu_anggaran'),
				'lokasi' => $this->input->post('lokasi')
			);

			if ($this->dak_model->create($data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'DAK berhasil ditambahkan', 'redirect' => site_url('perencanaan/dak')));
				} else {
					$this->session->set_flashdata('success', 'DAK berhasil ditambahkan');
					redirect('perencanaan/dak');
				}
			} else {
				$message = 'Gagal menambahkan DAK';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('perencanaan/dak/create');
				}
			}
		} else {
			// Gunakan get_filtered untuk filter SKPD berdasarkan user
			$data['skpd_list'] = $this->skpd_model->get_filtered();
			$data['subkegiatan_list'] = $this->dak_model->get_subkegiatan_list();
			$data['page_title'] = 'Tambah DAK';
			$data['breadcrumb'] = array(
				array('title' => 'Perencanaan', 'url' => 'perencanaan/dak'),
				array('title' => 'Tambah DAK', 'url' => '')
			);
			$data['content'] = $this->load->view('perencanaan/dak/create', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function edit($id)
	{
		$dak = $this->dak_model->get($id);
		if (!$dak) {
			show_404();
		}

		if ($this->input->post()) {
			$this->load->helper('data_filter');
			$role = get_user_role();
			
			$data = array(
				'tahun' => $this->input->post('tahun'),
				'kode_dak' => $this->input->post('kode_dak'),
				'nama_dak' => $this->input->post('nama_dak'),
				'jenis' => $this->input->post('jenis'),
				'skpd_id' => (is_admin_role() && $this->input->post('skpd_id')) ? $this->input->post('skpd_id') : $dak->skpd_id,
				'subkegiatan_id' => $this->input->post('subkegiatan_id'),
				'pagu_anggaran' => $this->input->post('pagu_anggaran'),
				'lokasi' => $this->input->post('lokasi')
			);

			if ($this->dak_model->update($id, $data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'DAK berhasil diupdate', 'redirect' => site_url('perencanaan/dak')));
				} else {
					$this->session->set_flashdata('success', 'DAK berhasil diupdate');
					redirect('perencanaan/dak');
				}
			} else {
				$message = 'Gagal mengupdate DAK';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('perencanaan/dak/edit/' . $id);
				}
			}
		} else {
			$data['dak'] = $dak;
			// Gunakan get_filtered untuk filter SKPD berdasarkan user
			$data['skpd_list'] = $this->skpd_model->get_filtered();
			$data['subkegiatan_list'] = $this->dak_model->get_subkegiatan_list();
			$data['page_title'] = 'Edit DAK';
			$data['breadcrumb'] = array(
				array('title' => 'Perencanaan', 'url' => 'perencanaan/dak'),
				array('title' => 'Edit DAK', 'url' => '')
			);
			$data['content'] = $this->load->view('perencanaan/dak/edit', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function delete($id)
	{
		if ($this->dak_model->delete($id)) {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'success', 'message' => 'DAK berhasil dihapus'));
			} else {
				$this->session->set_flashdata('success', 'DAK berhasil dihapus');
			}
		} else {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'error', 'message' => 'Gagal menghapus DAK'));
			} else {
				$this->session->set_flashdata('error', 'Gagal menghapus DAK');
			}
		}
		
		if (!$this->input->is_ajax_request()) {
			redirect('perencanaan/dak');
		}
	}
}

