<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Renstra extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		// Login check is handled by MY_Controller
		
		$this->load->model('perencanaan/Renstra_model', 'renstra_model');
		$this->load->model('master/Skpd_model', 'skpd_model');
	}

	public function index()
	{
		$data['renstra_list'] = $this->renstra_model->get_all();
		$data['page_title'] = 'Renstra SKPD';
		$data['breadcrumb'] = array(
			array('title' => 'Perencanaan', 'url' => 'perencanaan'),
			array('title' => 'Renstra SKPD', 'url' => '')
		);
		$data['content'] = $this->load->view('perencanaan/renstra/index', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}

	public function create()
	{
		if ($this->input->post()) {
			$data = array(
				'skpd_id' => $this->input->post('skpd_id'),
				'tahun_awal' => $this->input->post('tahun_awal'),
				'tahun_akhir' => $this->input->post('tahun_akhir'),
				'visi' => $this->input->post('visi'),
				'misi' => $this->input->post('misi'),
				'tujuan' => $this->input->post('tujuan'),
				'sasaran' => $this->input->post('sasaran')
			);

			if ($this->renstra_model->create($data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'Renstra berhasil ditambahkan', 'redirect' => site_url('perencanaan/renstra')));
				} else {
					$this->session->set_flashdata('success', 'Renstra berhasil ditambahkan');
					redirect('perencanaan/renstra');
				}
			} else {
				$message = 'Gagal menambahkan Renstra';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('perencanaan/renstra/create');
				}
			}
		} else {
			// Gunakan get_filtered untuk filter SKPD berdasarkan user
			$data['skpd_list'] = $this->skpd_model->get_filtered();
			$data['page_title'] = 'Tambah Renstra SKPD';
			$data['breadcrumb'] = array(
				array('title' => 'Perencanaan', 'url' => 'perencanaan/renstra'),
				array('title' => 'Tambah Renstra', 'url' => '')
			);
			$data['content'] = $this->load->view('perencanaan/renstra/create', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function edit($id)
	{
		$renstra = $this->renstra_model->get($id);
		if (!$renstra) {
			show_404();
		}

		if ($this->input->post()) {
			$data = array(
				'skpd_id' => $this->input->post('skpd_id'),
				'tahun_awal' => $this->input->post('tahun_awal'),
				'tahun_akhir' => $this->input->post('tahun_akhir'),
				'visi' => $this->input->post('visi'),
				'misi' => $this->input->post('misi'),
				'tujuan' => $this->input->post('tujuan'),
				'sasaran' => $this->input->post('sasaran')
			);

			if ($this->renstra_model->update($id, $data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'Renstra berhasil diupdate', 'redirect' => site_url('perencanaan/renstra')));
				} else {
					$this->session->set_flashdata('success', 'Renstra berhasil diupdate');
					redirect('perencanaan/renstra');
				}
			} else {
				$message = 'Gagal mengupdate Renstra';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('perencanaan/renstra/edit/' . $id);
				}
			}
		} else {
			$data['renstra'] = $renstra;
			// Gunakan get_filtered untuk filter SKPD berdasarkan user
			$data['skpd_list'] = $this->skpd_model->get_filtered();
			$data['page_title'] = 'Edit Renstra SKPD';
			$data['breadcrumb'] = array(
				array('title' => 'Perencanaan', 'url' => 'perencanaan/renstra'),
				array('title' => 'Edit Renstra', 'url' => '')
			);
			$data['content'] = $this->load->view('perencanaan/renstra/edit', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function delete($id)
	{
		if ($this->renstra_model->delete($id)) {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'success', 'message' => 'Renstra berhasil dihapus'));
			} else {
				$this->session->set_flashdata('success', 'Renstra berhasil dihapus');
			}
		} else {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'error', 'message' => 'Gagal menghapus Renstra'));
			} else {
				$this->session->set_flashdata('error', 'Gagal menghapus Renstra');
			}
		}
		
		if (!$this->input->is_ajax_request()) {
			redirect('perencanaan/renstra');
		}
	}
}

