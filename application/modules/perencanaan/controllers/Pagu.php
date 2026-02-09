<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pagu extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		// Login check is handled by MY_Controller
		
		$this->load->model('perencanaan/Pagu_model', 'pagu_model');
	}

	public function index()
	{
		$data['pagu_list'] = $this->pagu_model->get_all();
		$data['page_title'] = 'Pagu Anggaran';
		$data['breadcrumb'] = array(
			array('title' => 'Perencanaan', 'url' => 'perencanaan'),
			array('title' => 'Pagu Anggaran', 'url' => '')
		);
		$data['content'] = $this->load->view('perencanaan/pagu/index', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}

	public function create()
	{
		if ($this->input->post()) {
			$data = array(
				'tahun' => $this->input->post('tahun'),
				'subkegiatan_id' => $this->input->post('subkegiatan_id'),
				'periode' => $this->input->post('periode'),
				'bulan' => $this->input->post('bulan') ? $this->input->post('bulan') : NULL,
				'triwulan' => $this->input->post('triwulan') ? $this->input->post('triwulan') : NULL,
				'pagu_anggaran' => $this->input->post('pagu_anggaran'),
				'jenis' => $this->input->post('jenis')
			);

			if ($this->pagu_model->create($data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'Pagu anggaran berhasil ditambahkan', 'redirect' => site_url('perencanaan/pagu')));
				} else {
					$this->session->set_flashdata('success', 'Pagu anggaran berhasil ditambahkan');
					redirect('perencanaan/pagu');
				}
			} else {
				$message = 'Gagal menambahkan pagu anggaran';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('perencanaan/pagu/create');
				}
			}
		} else {
			$data['subkegiatan_list'] = $this->pagu_model->get_subkegiatan_list();
			$data['page_title'] = 'Tambah Pagu Anggaran';
			$data['breadcrumb'] = array(
				array('title' => 'Perencanaan', 'url' => 'perencanaan/pagu'),
				array('title' => 'Tambah Pagu', 'url' => '')
			);
			$data['content'] = $this->load->view('perencanaan/pagu/create', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function edit($id)
	{
		$pagu = $this->pagu_model->get($id);
		if (!$pagu) {
			show_404();
		}

		if ($this->input->post()) {
			$data = array(
				'tahun' => $this->input->post('tahun'),
				'subkegiatan_id' => $this->input->post('subkegiatan_id'),
				'periode' => $this->input->post('periode'),
				'bulan' => $this->input->post('bulan') ? $this->input->post('bulan') : NULL,
				'triwulan' => $this->input->post('triwulan') ? $this->input->post('triwulan') : NULL,
				'pagu_anggaran' => $this->input->post('pagu_anggaran'),
				'jenis' => $this->input->post('jenis')
			);

			if ($this->pagu_model->update($id, $data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'Pagu anggaran berhasil diupdate', 'redirect' => site_url('perencanaan/pagu')));
				} else {
					$this->session->set_flashdata('success', 'Pagu anggaran berhasil diupdate');
					redirect('perencanaan/pagu');
				}
			} else {
				$message = 'Gagal mengupdate pagu anggaran';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('perencanaan/pagu/edit/' . $id);
				}
			}
		} else {
			$data['pagu'] = $pagu;
			$data['subkegiatan_list'] = $this->pagu_model->get_subkegiatan_list();
			$data['page_title'] = 'Edit Pagu Anggaran';
			$data['breadcrumb'] = array(
				array('title' => 'Perencanaan', 'url' => 'perencanaan/pagu'),
				array('title' => 'Edit Pagu', 'url' => '')
			);
			$data['content'] = $this->load->view('perencanaan/pagu/edit', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function delete($id)
	{
		if ($this->pagu_model->delete($id)) {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'success', 'message' => 'Pagu anggaran berhasil dihapus'));
			} else {
				$this->session->set_flashdata('success', 'Pagu anggaran berhasil dihapus');
			}
		} else {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'error', 'message' => 'Gagal menghapus pagu anggaran'));
			} else {
				$this->session->set_flashdata('error', 'Gagal menghapus pagu anggaran');
			}
		}
		
		if (!$this->input->is_ajax_request()) {
			redirect('perencanaan/pagu');
		}
	}
}

