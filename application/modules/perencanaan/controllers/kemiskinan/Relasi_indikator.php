<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Relasi_indikator extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->set_groups(['skpd', 'admin']);
		$this->load->model('perencanaan/kemiskinan/Relasi_indikator_model', 'relasi_indikator_model');
		$this->load->model('perencanaan/kemiskinan/Program_bantuan_model', 'program_bantuan_model');
		$this->load->model('perencanaan/kemiskinan/Indikator_model', 'indikator_model');
	}

	public function manage($program_id)
	{
		$program = $this->program_bantuan_model->get($program_id);
		if (!$program) {
			show_404();
		}

		if ($this->input->post()) {
			$indikator_ids = $this->input->post('indikator_ids');
			if ($this->relasi_indikator_model->save_program_indikators($program_id, $indikator_ids)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'Relasi indikator berhasil disimpan', 'redirect' => site_url('perencanaan/kemiskinan/program_bantuan')));
				} else {
					$this->session->set_flashdata('success', 'Relasi indikator berhasil disimpan');
					redirect('perencanaan/kemiskinan/program_bantuan');
				}
			} else {
				$message = 'Gagal menyimpan relasi indikator';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('perencanaan/kemiskinan/relasi_indikator/manage/' . $program_id);
				}
			}
		} else {
			$data['program'] = $program;
			$data['indikator_list'] = $this->indikator_model->get_all();
			$data['selected_indikator_ids'] = $this->relasi_indikator_model->get_indikator_ids_by_program($program_id);
			$data['page_title'] = 'Manage Relasi Indikator - ' . $program->nama;
			$data['breadcrumb'] = array(
				array('title' => 'Perencanaan', 'url' => 'perencanaan'),
				array('title' => 'Data Master Kemiskinan', 'url' => 'perencanaan/kemiskinan/program_bantuan'),
				array('title' => 'Manage Relasi Indikator', 'url' => '')
			);
			$data['content'] = $this->load->view('perencanaan/kemiskinan/relasi_indikator/manage', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}
}
