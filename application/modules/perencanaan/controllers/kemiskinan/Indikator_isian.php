<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Indikator_isian extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->set_groups(['skpd', 'admin']);
		$this->load->model('perencanaan/kemiskinan/Indikator_isian_model', 'indikator_isian_model');
		$this->load->model('perencanaan/kemiskinan/Indikator_model', 'indikator_model');
	}

	public function index()
	{
		$data['indikator_list'] = $this->indikator_model->get_all();
		$data['page_title'] = 'Indikator Isian';
		$data['breadcrumb'] = array(
			array('title' => 'Perencanaan', 'url' => 'perencanaan'),
			array('title' => 'Data Master Kemiskinan', 'url' => ''),
			array('title' => 'Indikator Isian', 'url' => '')
		);
		$data['content'] = $this->load->view('perencanaan/kemiskinan/indikator_isian/index', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}

	public function create()
	{
		if ($this->input->post()) {
			$data = array(
				'nama' => $this->input->post('nama'),
				'indikator_id' => $this->input->post('indikator_id')
			);

			if ($this->indikator_isian_model->create($data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'Indikator Isian berhasil ditambahkan', 'redirect' => site_url('perencanaan/kemiskinan/indikator_isian')));
				} else {
					$this->session->set_flashdata('success', 'Indikator Isian berhasil ditambahkan');
					redirect('perencanaan/kemiskinan/indikator_isian');
				}
			} else {
				$message = 'Gagal menambahkan Indikator Isian';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('perencanaan/kemiskinan/indikator_isian/create');
				}
			}
		} else {
			$data['indikator_list'] = $this->indikator_model->get_all();
			// Get all existing isian grouped by indikator_id for reference
			$data['existing_isian'] = array();
			$all_isian = $this->indikator_isian_model->get_all();
			foreach ($all_isian as $isian) {
				if (!isset($data['existing_isian'][$isian->indikator_id])) {
					$data['existing_isian'][$isian->indikator_id] = array();
				}
				$data['existing_isian'][$isian->indikator_id][] = $isian;
			}
			$data['page_title'] = 'Tambah Indikator Isian';
			$data['breadcrumb'] = array(
				array('title' => 'Perencanaan', 'url' => 'perencanaan'),
				array('title' => 'Data Master Kemiskinan', 'url' => 'perencanaan/kemiskinan/indikator_isian'),
				array('title' => 'Tambah Indikator Isian', 'url' => '')
			);
			$data['content'] = $this->load->view('perencanaan/kemiskinan/indikator_isian/create', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function edit($id)
	{
		$indikator_isian = $this->indikator_isian_model->get($id);
		if (!$indikator_isian) {
			show_404();
		}

		if ($this->input->post()) {
			$data = array(
				'nama' => $this->input->post('nama'),
				'indikator_id' => $this->input->post('indikator_id')
			);

			if ($this->indikator_isian_model->update($id, $data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'Indikator Isian berhasil diupdate', 'redirect' => site_url('perencanaan/kemiskinan/indikator_isian')));
				} else {
					$this->session->set_flashdata('success', 'Indikator Isian berhasil diupdate');
					redirect('perencanaan/kemiskinan/indikator_isian');
				}
			} else {
				$message = 'Gagal mengupdate Indikator Isian';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('perencanaan/kemiskinan/indikator_isian/edit/' . $id);
				}
			}
		} else {
			$data['indikator_isian'] = $indikator_isian;
			$data['indikator_list'] = $this->indikator_model->get_all();
			// Get all existing isian grouped by indikator_id for reference
			$data['existing_isian'] = array();
			$all_isian = $this->indikator_isian_model->get_all();
			foreach ($all_isian as $isian) {
				if (!isset($data['existing_isian'][$isian->indikator_id])) {
					$data['existing_isian'][$isian->indikator_id] = array();
				}
				$data['existing_isian'][$isian->indikator_id][] = $isian;
			}
			$data['page_title'] = 'Edit Indikator Isian';
			$data['breadcrumb'] = array(
				array('title' => 'Perencanaan', 'url' => 'perencanaan'),
				array('title' => 'Data Master Kemiskinan', 'url' => 'perencanaan/kemiskinan/indikator_isian'),
				array('title' => 'Edit Indikator Isian', 'url' => '')
			);
			$data['content'] = $this->load->view('perencanaan/kemiskinan/indikator_isian/edit', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function delete($id)
	{
		if ($this->indikator_isian_model->delete($id)) {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'success', 'message' => 'Indikator Isian berhasil dihapus'));
			} else {
				$this->session->set_flashdata('success', 'Indikator Isian berhasil dihapus');
			}
		} else {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'error', 'message' => 'Gagal menghapus Indikator Isian'));
			} else {
				$this->session->set_flashdata('error', 'Gagal menghapus Indikator Isian');
			}
		}
		
		if (!$this->input->is_ajax_request()) {
			redirect('perencanaan/kemiskinan/indikator_isian');
		}
	}

	public function datatable()
	{
		$output = $this->indikator_isian_model->datatable();
		$this->output
			->set_content_type('application/json')
			->set_output(json_encode($output));
	}
}
