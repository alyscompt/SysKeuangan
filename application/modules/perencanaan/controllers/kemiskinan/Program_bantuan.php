<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Program_bantuan extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->set_groups(['skpd', 'admin']);
		$this->load->model('perencanaan/kemiskinan/Program_bantuan_model', 'program_bantuan_model');
		$this->load->model('perencanaan/kemiskinan/Sektor_model', 'sektor_model');
		$this->load->model('perencanaan/kemiskinan/Jenis_model', 'jenis_model');
		$this->load->model('perencanaan/kemiskinan/Indikator_model', 'indikator_model');
		$this->load->model('perencanaan/kemiskinan/Relasi_indikator_model', 'relasi_indikator_model');
		$this->load->model('perencanaan/kemiskinan/Data_jawaban_model', 'data_jawaban_model');
		$this->load->model('master/Skpd_model', 'skpd_model');
	}

	public function index()
	{
		$role = $this->session->userdata('role');
		if ($role == 'admin') {
			// Load all SKPD for filter dropdown (admin only)
			$data['skpd_list'] = $this->skpd_model->get_all();
		}
		$data['page_title'] = 'Program Bantuan';
		$data['breadcrumb'] = array(
			array('title' => 'Perencanaan', 'url' => 'perencanaan'),
			array('title' => 'Data Master Kemiskinan', 'url' => ''),
			array('title' => 'Program Bantuan', 'url' => '')
		);
		$data['content'] = $this->load->view('perencanaan/kemiskinan/program_bantuan/index', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}

	public function create()
	{
		$unit = $this->session->userdata('unit');
		$role = $this->session->userdata('role');
		
		if ($this->input->post()) {
			$data = array(
				'unit' => $role == 'skpd' ? $unit : $this->input->post('unit'),
				'nama' => $this->input->post('nama'),
				'sektor_id' => $this->input->post('sektor_id') ? $this->input->post('sektor_id') : null,
				'jenis_id' => $this->input->post('jenis_id') ? $this->input->post('jenis_id') : null,
				'kode_dpa_program' => $this->input->post('kode_dpa_program'),
				'nama_dpa_program' => $this->input->post('nama_dpa_program')
			);

			if ($this->program_bantuan_model->create($data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'Program Bantuan berhasil ditambahkan', 'redirect' => site_url('perencanaan/kemiskinan/program_bantuan')));
				} else {
					$this->session->set_flashdata('success', 'Program Bantuan berhasil ditambahkan');
					redirect('perencanaan/kemiskinan/program_bantuan');
				}
			} else {
				$message = 'Gagal menambahkan Program Bantuan';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('perencanaan/kemiskinan/program_bantuan/create');
				}
			}
		} else {
			$data['sektor_list'] = $this->sektor_model->get_all();
			$data['jenis_list'] = $this->jenis_model->get_all();
			if ($role == 'admin') {
				$data['skpd_list'] = $this->skpd_model->get_all();
			}
			$data['page_title'] = 'Tambah Program Bantuan';
			$data['breadcrumb'] = array(
				array('title' => 'Perencanaan', 'url' => 'perencanaan'),
				array('title' => 'Data Master Kemiskinan', 'url' => 'perencanaan/kemiskinan/program_bantuan'),
				array('title' => 'Tambah Program Bantuan', 'url' => '')
			);
			$data['content'] = $this->load->view('perencanaan/kemiskinan/program_bantuan/create', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function edit($id)
	{
		$program = $this->program_bantuan_model->get($id);
		if (!$program) {
			show_404();
		}

		$unit = $this->session->userdata('unit');
		$role = $this->session->userdata('role');

		if ($this->input->post()) {
			$data = array(
				'nama' => $this->input->post('nama'),
				'sektor_id' => $this->input->post('sektor_id') ? $this->input->post('sektor_id') : null,
				'jenis_id' => $this->input->post('jenis_id') ? $this->input->post('jenis_id') : null,
				'kode_dpa_program' => $this->input->post('kode_dpa_program'),
				'nama_dpa_program' => $this->input->post('nama_dpa_program')
			);

			if ($role == 'admin') {
				$data['unit'] = $this->input->post('unit');
			}

			if ($this->program_bantuan_model->update($id, $data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'Program Bantuan berhasil diupdate', 'redirect' => site_url('perencanaan/kemiskinan/program_bantuan')));
				} else {
					$this->session->set_flashdata('success', 'Program Bantuan berhasil diupdate');
					redirect('perencanaan/kemiskinan/program_bantuan');
				}
			} else {
				$message = 'Gagal mengupdate Program Bantuan';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('perencanaan/kemiskinan/program_bantuan/edit/' . $id);
				}
			}
		} else {
			$data['program'] = $program;
			$data['sektor_list'] = $this->sektor_model->get_all();
			$data['jenis_list'] = $this->jenis_model->get_all();
			if ($role == 'admin') {
				$data['skpd_list'] = $this->skpd_model->get_all();
			}
			$data['page_title'] = 'Edit Program Bantuan';
			$data['breadcrumb'] = array(
				array('title' => 'Perencanaan', 'url' => 'perencanaan'),
				array('title' => 'Data Master Kemiskinan', 'url' => 'perencanaan/kemiskinan/program_bantuan'),
				array('title' => 'Edit Program Bantuan', 'url' => '')
			);
			$data['content'] = $this->load->view('perencanaan/kemiskinan/program_bantuan/edit', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function delete($id)
	{
		if ($this->program_bantuan_model->delete($id)) {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'success', 'message' => 'Program Bantuan berhasil dihapus'));
			} else {
				$this->session->set_flashdata('success', 'Program Bantuan berhasil dihapus');
			}
		} else {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'error', 'message' => 'Gagal menghapus Program Bantuan'));
			} else {
				$this->session->set_flashdata('error', 'Gagal menghapus Program Bantuan');
			}
		}
		
		if (!$this->input->is_ajax_request()) {
			redirect('perencanaan/kemiskinan/program_bantuan');
		}
	}

	public function datatable()
	{
		$output = $this->program_bantuan_model->datatable();
		$this->output
			->set_content_type('application/json')
			->set_output(json_encode($output));
	}

	public function manage_indikator($program_id)
	{
		$program = $this->program_bantuan_model->get($program_id);
		if (!$program) {
			show_404();
		}

		if ($this->input->post()) {
			// Get posted data
			$indikator_ids = $this->input->post('indikator_ids');
			$indikator_isian_data = array();
			
			// Process indikator with isian (using kode_jawaban)
			if (!empty($indikator_ids) && is_array($indikator_ids)) {
				foreach ($indikator_ids as $indikator_id) {
					$isian_key = 'kode_jawaban_' . $indikator_id;
					$kode_jawaban_list = $this->input->post($isian_key);
					
					$indikator_isian_data[] = array(
						'indikator_id' => $indikator_id,
						'kode_jawaban_ids' => !empty($kode_jawaban_list) && is_array($kode_jawaban_list) ? $kode_jawaban_list : array()
					);
				}
			}
			
			// Save with isian using kode_jawaban
			if ($this->relasi_indikator_model->save_program_indikators_with_isian($program_id, $indikator_isian_data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'Indikator dan isian berhasil disimpan', 'redirect' => site_url('perencanaan/kemiskinan/program_bantuan')));
				} else {
					$this->session->set_flashdata('success', 'Indikator dan isian berhasil disimpan');
					redirect('perencanaan/kemiskinan/program_bantuan');
				}
			} else {
				$message = 'Gagal menyimpan indikator dan isian';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('perencanaan/kemiskinan/program_bantuan/manage_indikator/' . $program_id);
				}
			}
		} else {
			$data['program'] = $program;
			$data['indikator_list'] = $this->indikator_model->get_all();
			
			// Get selected indikator with isian (using kode_jawaban)
			$selected_indikator_data = $this->relasi_indikator_model->get_indikator_with_isian_by_program($program_id);
			$selected_indikator_ids = array();
			$selected_kode_jawaban = array();
			
			foreach ($selected_indikator_data as $indikator_item) {
				$selected_indikator_ids[] = $indikator_item['indikator_id'];
				if (!empty($indikator_item['kode_jawaban']) && is_array($indikator_item['kode_jawaban'])) {
					$selected_kode_jawaban[$indikator_item['indikator_id']] = $indikator_item['kode_jawaban'];
				}
			}
			
			$data['selected_indikator_ids'] = $selected_indikator_ids;
			$data['selected_kode_jawaban'] = $selected_kode_jawaban;
			
			// Get isian from data_jawaban_form_regsosek based on kode_variabel from indikator
			$data['isian_by_indikator'] = array();
			$kode_variabels = array();
			
			foreach ($data['indikator_list'] as $indikator) {
				if (isset($indikator->kode_variabel) && !empty($indikator->kode_variabel)) {
					$kode_variabels[] = $indikator->kode_variabel;
				}
			}
			
			if (!empty($kode_variabels)) {
				// Get all isian with form data for these kode_variabels
				$all_isian = $this->data_jawaban_model->get_with_form_data($kode_variabels);
				
				// Group by indikator_id
				foreach ($data['indikator_list'] as $indikator) {
					if (isset($indikator->kode_variabel) && !empty($indikator->kode_variabel)) {
						$isian_list = array();
						foreach ($all_isian as $isian) {
							if ($isian->kode_variabel == $indikator->kode_variabel) {
								$isian_list[] = $isian;
							}
						}
						if (!empty($isian_list)) {
							$data['isian_by_indikator'][$indikator->id] = $isian_list;
						}
					}
				}
			}
			
			$data['page_title'] = 'Manage Indikator - ' . $program->nama;
			$data['breadcrumb'] = array(
				array('title' => 'Perencanaan', 'url' => 'perencanaan'),
				array('title' => 'Data Master Kemiskinan', 'url' => 'perencanaan/kemiskinan/program_bantuan'),
				array('title' => 'Manage Indikator', 'url' => '')
			);
			$data['content'] = $this->load->view('perencanaan/kemiskinan/program_bantuan/manage_indikator', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}
}
