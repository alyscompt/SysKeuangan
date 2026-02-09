<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jenis extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->set_groups(['skpd', 'admin']);
		$this->load->model('perencanaan/kemiskinan/Jenis_model', 'jenis_model');
		$this->load->model('perencanaan/kemiskinan/Indikator_model', 'indikator_model');
	}

	public function index()
	{
		$data['page_title'] = 'Jenis Program';
		$data['breadcrumb'] = array(
			array('title' => 'Perencanaan', 'url' => 'perencanaan'),
			array('title' => 'Data Master Kemiskinan', 'url' => ''),
			array('title' => 'Jenis Program', 'url' => '')
		);
		$data['content'] = $this->load->view('perencanaan/kemiskinan/jenis/index', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}

	public function create()
	{
		if ($this->input->post()) {
			$data = array(
				'nama' => $this->input->post('nama'),
				'indikator_id' => $this->input->post('indikator_id') ? $this->input->post('indikator_id') : null
			);

			if ($this->jenis_model->create($data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'Jenis Program berhasil ditambahkan', 'redirect' => site_url('perencanaan/kemiskinan/jenis')));
				} else {
					$this->session->set_flashdata('success', 'Jenis Program berhasil ditambahkan');
					redirect('perencanaan/kemiskinan/jenis');
				}
			} else {
				$message = 'Gagal menambahkan Jenis Program';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('perencanaan/kemiskinan/jenis/create');
				}
			}
		} else {
			$data['indikator_list'] = $this->indikator_model->get_all();
			$data['page_title'] = 'Tambah Jenis Program';
			$data['breadcrumb'] = array(
				array('title' => 'Perencanaan', 'url' => 'perencanaan'),
				array('title' => 'Data Master Kemiskinan', 'url' => 'perencanaan/kemiskinan/jenis'),
				array('title' => 'Tambah Jenis Program', 'url' => '')
			);
			$data['content'] = $this->load->view('perencanaan/kemiskinan/jenis/create', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function edit($id)
	{
		$jenis = $this->jenis_model->get($id);
		if (!$jenis) {
			show_404();
		}

		if ($this->input->post()) {
			$data = array(
				'nama' => $this->input->post('nama'),
				'indikator_id' => $this->input->post('indikator_id') ? $this->input->post('indikator_id') : null
			);

			if ($this->jenis_model->update($id, $data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'Jenis Program berhasil diupdate', 'redirect' => site_url('perencanaan/kemiskinan/jenis')));
				} else {
					$this->session->set_flashdata('success', 'Jenis Program berhasil diupdate');
					redirect('perencanaan/kemiskinan/jenis');
				}
			} else {
				$message = 'Gagal mengupdate Jenis Program';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('perencanaan/kemiskinan/jenis/edit/' . $id);
				}
			}
		} else {
			$data['jenis'] = $jenis;
			$data['indikator_list'] = $this->indikator_model->get_all();
			$data['page_title'] = 'Edit Jenis Program';
			$data['breadcrumb'] = array(
				array('title' => 'Perencanaan', 'url' => 'perencanaan'),
				array('title' => 'Data Master Kemiskinan', 'url' => 'perencanaan/kemiskinan/jenis'),
				array('title' => 'Edit Jenis Program', 'url' => '')
			);
			$data['content'] = $this->load->view('perencanaan/kemiskinan/jenis/edit', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function delete($id)
	{
		if ($this->jenis_model->delete($id)) {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'success', 'message' => 'Jenis Program berhasil dihapus'));
			} else {
				$this->session->set_flashdata('success', 'Jenis Program berhasil dihapus');
			}
		} else {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'error', 'message' => 'Gagal menghapus Jenis Program'));
			} else {
				$this->session->set_flashdata('error', 'Gagal menghapus Jenis Program');
			}
		}
		
		if (!$this->input->is_ajax_request()) {
			redirect('perencanaan/kemiskinan/jenis');
		}
	}

	public function datatable()
	{
		$output = $this->jenis_model->datatable();
		$this->output
			->set_content_type('application/json')
			->set_output(json_encode($output));
	}
}
