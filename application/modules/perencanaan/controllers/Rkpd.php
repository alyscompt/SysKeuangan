<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rkpd extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		// Login check is handled by MY_Controller
		
		$this->load->model('perencanaan/Rkpd_model', 'rkpd_model');
	}

	public function index()
	{
		$data['rkpd_list'] = $this->rkpd_model->get_all();
		$data['page_title'] = 'RKPD';
		$data['breadcrumb'] = array(
			array('title' => 'Perencanaan', 'url' => 'perencanaan'),
			array('title' => 'RKPD', 'url' => '')
		);
		$data['content'] = $this->load->view('perencanaan/rkpd/index', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}

	public function create()
	{
		if ($this->input->post()) {
			$data = array(
				'tahun' => $this->input->post('tahun'),
				'subkegiatan_id' => $this->input->post('subkegiatan_id'),
				'pagu_anggaran' => $this->input->post('pagu_anggaran'),
				'tipe' => $this->input->post('tipe'),
				'status' => 'draft'
			);

			if ($this->rkpd_model->create($data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'RKPD berhasil ditambahkan', 'redirect' => site_url('perencanaan/rkpd')));
				} else {
					$this->session->set_flashdata('success', 'RKPD berhasil ditambahkan');
					redirect('perencanaan/rkpd');
				}
			} else {
				$message = 'Gagal menambahkan RKPD';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('perencanaan/rkpd/create');
				}
			}
		} else {
			$data['subkegiatan_list'] = $this->rkpd_model->get_subkegiatan_list();
			$data['page_title'] = 'Tambah RKPD';
			$data['breadcrumb'] = array(
				array('title' => 'Perencanaan', 'url' => 'perencanaan/rkpd'),
				array('title' => 'Tambah RKPD', 'url' => '')
			);
			$data['content'] = $this->load->view('perencanaan/rkpd/create', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function edit($id)
	{
		$rkpd = $this->rkpd_model->get($id);
		if (!$rkpd) {
			show_404();
		}

		if ($this->input->post()) {
			$data = array(
				'tahun' => $this->input->post('tahun'),
				'subkegiatan_id' => $this->input->post('subkegiatan_id'),
				'pagu_anggaran' => $this->input->post('pagu_anggaran'),
				'tipe' => $this->input->post('tipe'),
				'status' => $this->input->post('status')
			);

			if ($this->rkpd_model->update($id, $data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'RKPD berhasil diupdate', 'redirect' => site_url('perencanaan/rkpd')));
				} else {
					$this->session->set_flashdata('success', 'RKPD berhasil diupdate');
					redirect('perencanaan/rkpd');
				}
			} else {
				$message = 'Gagal mengupdate RKPD';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('perencanaan/rkpd/edit/' . $id);
				}
			}
		} else {
			$data['rkpd'] = $rkpd;
			$data['subkegiatan_list'] = $this->rkpd_model->get_subkegiatan_list();
			$data['page_title'] = 'Edit RKPD';
			$data['breadcrumb'] = array(
				array('title' => 'Perencanaan', 'url' => 'perencanaan/rkpd'),
				array('title' => 'Edit RKPD', 'url' => '')
			);
			$data['content'] = $this->load->view('perencanaan/rkpd/edit', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function delete($id)
	{
		if ($this->rkpd_model->delete($id)) {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'success', 'message' => 'RKPD berhasil dihapus'));
			} else {
				$this->session->set_flashdata('success', 'RKPD berhasil dihapus');
			}
		} else {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'error', 'message' => 'Gagal menghapus RKPD'));
			} else {
				$this->session->set_flashdata('error', 'Gagal menghapus RKPD');
			}
		}
		
		if (!$this->input->is_ajax_request()) {
			redirect('perencanaan/rkpd');
		}
	}
}

