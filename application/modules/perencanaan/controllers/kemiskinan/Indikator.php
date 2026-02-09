<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Indikator extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->set_groups(['skpd', 'admin']);
		$this->load->model('perencanaan/kemiskinan/Indikator_model', 'indikator_model');
	}

	public function index()
	{
		$data['page_title'] = 'Indikator';
		$data['breadcrumb'] = array(
			array('title' => 'Perencanaan', 'url' => 'perencanaan'),
			array('title' => 'Data Master Kemiskinan', 'url' => ''),
			array('title' => 'Indikator', 'url' => '')
		);
		$data['content'] = $this->load->view('perencanaan/kemiskinan/indikator/index', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}

	public function create()
	{
		if ($this->input->post()) {
			$data = array(
				'nama' => $this->input->post('nama')
			);

			if ($this->indikator_model->create($data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'Indikator berhasil ditambahkan', 'redirect' => site_url('perencanaan/kemiskinan/indikator')));
				} else {
					$this->session->set_flashdata('success', 'Indikator berhasil ditambahkan');
					redirect('perencanaan/kemiskinan/indikator');
				}
			} else {
				$message = 'Gagal menambahkan Indikator';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('perencanaan/kemiskinan/indikator/create');
				}
			}
		} else {
			$data['page_title'] = 'Tambah Indikator';
			$data['breadcrumb'] = array(
				array('title' => 'Perencanaan', 'url' => 'perencanaan'),
				array('title' => 'Data Master Kemiskinan', 'url' => 'perencanaan/kemiskinan/indikator'),
				array('title' => 'Tambah Indikator', 'url' => '')
			);
			$data['content'] = $this->load->view('perencanaan/kemiskinan/indikator/create', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function edit($id)
	{
		$indikator = $this->indikator_model->get($id);
		if (!$indikator) {
			show_404();
		}

		if ($this->input->post()) {
			$data = array(
				'nama' => $this->input->post('nama')
			);

			if ($this->indikator_model->update($id, $data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'Indikator berhasil diupdate', 'redirect' => site_url('perencanaan/kemiskinan/indikator')));
				} else {
					$this->session->set_flashdata('success', 'Indikator berhasil diupdate');
					redirect('perencanaan/kemiskinan/indikator');
				}
			} else {
				$message = 'Gagal mengupdate Indikator';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('perencanaan/kemiskinan/indikator/edit/' . $id);
				}
			}
		} else {
			$data['indikator'] = $indikator;
			$data['page_title'] = 'Edit Indikator';
			$data['breadcrumb'] = array(
				array('title' => 'Perencanaan', 'url' => 'perencanaan'),
				array('title' => 'Data Master Kemiskinan', 'url' => 'perencanaan/kemiskinan/indikator'),
				array('title' => 'Edit Indikator', 'url' => '')
			);
			$data['content'] = $this->load->view('perencanaan/kemiskinan/indikator/edit', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function delete($id)
	{
		if ($this->indikator_model->delete($id)) {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'success', 'message' => 'Indikator berhasil dihapus'));
			} else {
				$this->session->set_flashdata('success', 'Indikator berhasil dihapus');
			}
		} else {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'error', 'message' => 'Gagal menghapus Indikator'));
			} else {
				$this->session->set_flashdata('error', 'Gagal menghapus Indikator');
			}
		}
		
		if (!$this->input->is_ajax_request()) {
			redirect('perencanaan/kemiskinan/indikator');
		}
	}

	public function datatable()
	{
		$output = $this->indikator_model->datatable();
		$this->output
			->set_content_type('application/json')
			->set_output(json_encode($output));
	}
}
