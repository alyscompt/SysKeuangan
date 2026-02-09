<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sektor extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->set_groups(['skpd', 'admin']);
		$this->load->model('perencanaan/kemiskinan/Sektor_model', 'sektor_model');
	}

	public function index()
	{
		$data['page_title'] = 'Sektor Program';
		$data['breadcrumb'] = array(
			array('title' => 'Perencanaan', 'url' => 'perencanaan'),
			array('title' => 'Data Master Kemiskinan', 'url' => ''),
			array('title' => 'Sektor Program', 'url' => '')
		);
		$data['content'] = $this->load->view('perencanaan/kemiskinan/sektor/index', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}

	public function create()
	{
		if ($this->input->post()) {
			$data = array(
				'nama' => $this->input->post('nama')
			);

			if ($this->sektor_model->create($data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'Sektor Program berhasil ditambahkan', 'redirect' => site_url('perencanaan/kemiskinan/sektor')));
				} else {
					$this->session->set_flashdata('success', 'Sektor Program berhasil ditambahkan');
					redirect('perencanaan/kemiskinan/sektor');
				}
			} else {
				$message = 'Gagal menambahkan Sektor Program';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('perencanaan/kemiskinan/sektor/create');
				}
			}
		} else {
			$data['page_title'] = 'Tambah Sektor Program';
			$data['breadcrumb'] = array(
				array('title' => 'Perencanaan', 'url' => 'perencanaan'),
				array('title' => 'Data Master Kemiskinan', 'url' => 'perencanaan/kemiskinan/sektor'),
				array('title' => 'Tambah Sektor Program', 'url' => '')
			);
			$data['content'] = $this->load->view('perencanaan/kemiskinan/sektor/create', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function edit($id)
	{
		$sektor = $this->sektor_model->get($id);
		if (!$sektor) {
			show_404();
		}

		if ($this->input->post()) {
			$data = array(
				'nama' => $this->input->post('nama')
			);

			if ($this->sektor_model->update($id, $data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'Sektor Program berhasil diupdate', 'redirect' => site_url('perencanaan/kemiskinan/sektor')));
				} else {
					$this->session->set_flashdata('success', 'Sektor Program berhasil diupdate');
					redirect('perencanaan/kemiskinan/sektor');
				}
			} else {
				$message = 'Gagal mengupdate Sektor Program';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('perencanaan/kemiskinan/sektor/edit/' . $id);
				}
			}
		} else {
			$data['sektor'] = $sektor;
			$data['page_title'] = 'Edit Sektor Program';
			$data['breadcrumb'] = array(
				array('title' => 'Perencanaan', 'url' => 'perencanaan'),
				array('title' => 'Data Master Kemiskinan', 'url' => 'perencanaan/kemiskinan/sektor'),
				array('title' => 'Edit Sektor Program', 'url' => '')
			);
			$data['content'] = $this->load->view('perencanaan/kemiskinan/sektor/edit', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function delete($id)
	{
		if ($this->sektor_model->delete($id)) {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'success', 'message' => 'Sektor Program berhasil dihapus'));
			} else {
				$this->session->set_flashdata('success', 'Sektor Program berhasil dihapus');
			}
		} else {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'error', 'message' => 'Gagal menghapus Sektor Program'));
			} else {
				$this->session->set_flashdata('error', 'Gagal menghapus Sektor Program');
			}
		}
		
		if (!$this->input->is_ajax_request()) {
			redirect('perencanaan/kemiskinan/sektor');
		}
	}

	public function datatable()
	{
		$output = $this->sektor_model->datatable();
		$this->output
			->set_content_type('application/json')
			->set_output(json_encode($output));
	}
}
