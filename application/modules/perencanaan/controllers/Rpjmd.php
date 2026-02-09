<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rpjmd extends MY_Controller
{
	

	public function __construct() {
		parent::__construct();
		$this->set_groups([1]);
		
		$this->load->model('perencanaan/Rpjmd_model', 'rpjmd_model');
		$this->load->model('master/Skpd_model', 'skpd_model');
    }

	public function index()
	{
		$data['rpjmd_list'] = $this->rpjmd_model->get_all();
		$data['page_title'] = 'RPJMD';
		$data['breadcrumb'] = array(
			array('title' => 'Perencanaan', 'url' => 'perencanaan'),
			array('title' => 'RPJMD', 'url' => '')
		);
		$data['content'] = $this->load->view('perencanaan/rpjmd/index', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}

	public function create()
	{
		if ($this->input->post()) {
			$data = array(
				'tahun_awal' => $this->input->post('tahun_awal'),
				'tahun_akhir' => $this->input->post('tahun_akhir'),
				'tujuan' => $this->input->post('tujuan'),
				'sasaran' => $this->input->post('sasaran'),
				'indikator_sasaran' => $this->input->post('indikator_sasaran'),
				'target_sasaran' => $this->input->post('target_sasaran'),
				'satuan_target' => $this->input->post('satuan_target')
			);

			if ($this->rpjmd_model->create($data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'RPJMD berhasil ditambahkan', 'redirect' => site_url('perencanaan/rpjmd')));
				} else {
					$this->session->set_flashdata('success', 'RPJMD berhasil ditambahkan');
					redirect('perencanaan/rpjmd');
				}
			} else {
				$message = 'Gagal menambahkan RPJMD';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('perencanaan/rpjmd/create');
				}
			}
		} else {
			$data['page_title'] = 'Tambah RPJMD';
			$data['breadcrumb'] = array(
				array('title' => 'Perencanaan', 'url' => 'perencanaan/rpjmd'),
				array('title' => 'Tambah RPJMD', 'url' => '')
			);
			$data['content'] = $this->load->view('perencanaan/rpjmd/create', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function edit($id)
	{
		$rpjmd = $this->rpjmd_model->get($id);
		if (!$rpjmd) {
			show_404();
		}

		if ($this->input->post()) {
			$data = array(
				'tahun_awal' => $this->input->post('tahun_awal'),
				'tahun_akhir' => $this->input->post('tahun_akhir'),
				'tujuan' => $this->input->post('tujuan'),
				'sasaran' => $this->input->post('sasaran'),
				'indikator_sasaran' => $this->input->post('indikator_sasaran'),
				'target_sasaran' => $this->input->post('target_sasaran'),
				'satuan_target' => $this->input->post('satuan_target')
			);

			if ($this->rpjmd_model->update($id, $data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'RPJMD berhasil diupdate', 'redirect' => site_url('perencanaan/rpjmd')));
				} else {
					$this->session->set_flashdata('success', 'RPJMD berhasil diupdate');
					redirect('perencanaan/rpjmd');
				}
			} else {
				$message = 'Gagal mengupdate RPJMD';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('perencanaan/rpjmd/edit/' . $id);
				}
			}
		} else {
			$data['rpjmd'] = $rpjmd;
			$data['page_title'] = 'Edit RPJMD';
			$data['breadcrumb'] = array(
				array('title' => 'Perencanaan', 'url' => 'perencanaan/rpjmd'),
				array('title' => 'Edit RPJMD', 'url' => '')
			);
			$data['content'] = $this->load->view('perencanaan/rpjmd/edit', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function delete($id)
	{
		if ($this->rpjmd_model->delete($id)) {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'success', 'message' => 'RPJMD berhasil dihapus'));
			} else {
				$this->session->set_flashdata('success', 'RPJMD berhasil dihapus');
			}
		} else {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'error', 'message' => 'Gagal menghapus RPJMD'));
			} else {
				$this->session->set_flashdata('error', 'Gagal menghapus RPJMD');
			}
		}
		
		if (!$this->input->is_ajax_request()) {
			redirect('perencanaan/rpjmd');
		}
	}
}

