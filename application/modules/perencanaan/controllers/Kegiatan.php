<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kegiatan extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		// Access control is handled by MY_Controller
		// Remove set_groups() call to allow all logged-in users, or set specific groups if needed
		// $this->set_groups(['admin']); // Uncomment and set groups if access restriction needed
		$this->load->model('perencanaan/Kegiatan_model', 'kegiatan_model');
		$this->load->model('perencanaan/Program_model', 'program_model');
		$this->load->model('master/Skpd_model', 'skpd_model');
	}

	public function index()
	{
		// Load SKPD list for filter dropdown
		$data['skpd_list'] = $this->skpd_model->get_all();
		$data['page_title'] = 'Kegiatan';
		$data['breadcrumb'] = array(
			array('title' => 'Perencanaan', 'url' => 'perencanaan'),
			array('title' => 'Kegiatan', 'url' => '')
		);
		$data['content'] = $this->load->view('perencanaan/kegiatan/index', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}

	public function create()
	{
		$skpd_id = $this->session->userdata('skpd_id');
		$role = $this->session->userdata('role');
		
		if ($this->input->post()) {
			$data = array(
				'kode_kegiatan' => $this->input->post('kode_kegiatan'),
				'nama_kegiatan' => $this->input->post('nama_kegiatan'),
				'program_id' => $this->input->post('program_id')
			);

			if ($this->kegiatan_model->create($data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'Kegiatan berhasil ditambahkan', 'redirect' => site_url('perencanaan/kegiatan')));
				} else {
					$this->session->set_flashdata('success', 'Kegiatan berhasil ditambahkan');
					redirect('perencanaan/kegiatan');
				}
			} else {
				$message = 'Gagal menambahkan Kegiatan';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('perencanaan/kegiatan/create');
				}
			}
		} else {
			// Always load SKPD list for all users
			// Program list will be loaded via AJAX when SKPD is selected
			$data['skpd_list'] = $this->skpd_model->get_all();
			
			$data['page_title'] = 'Tambah Kegiatan';
			$data['breadcrumb'] = array(
				array('title' => 'Perencanaan', 'url' => 'perencanaan/kegiatan'),
				array('title' => 'Tambah Kegiatan', 'url' => '')
			);
			$data['content'] = $this->load->view('perencanaan/kegiatan/create', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function edit($id)
	{
		$kegiatan = $this->kegiatan_model->get($id);
		if (!$kegiatan) {
			show_404();
		}

		$skpd_id = $this->session->userdata('skpd_id');
		$role = $this->session->userdata('role');

		if ($this->input->post()) {
			$data = array(
				'kode_kegiatan' => $this->input->post('kode_kegiatan'),
				'nama_kegiatan' => $this->input->post('nama_kegiatan'),
				'program_id' => $this->input->post('program_id')
			);

			if ($this->kegiatan_model->update($id, $data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'Kegiatan berhasil diupdate', 'redirect' => site_url('perencanaan/kegiatan')));
				} else {
					$this->session->set_flashdata('success', 'Kegiatan berhasil diupdate');
					redirect('perencanaan/kegiatan');
				}
			} else {
				$message = 'Gagal mengupdate Kegiatan';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('perencanaan/kegiatan/edit/' . $id);
				}
			}
		} else {
			$data['kegiatan'] = $kegiatan;
			// Always load SKPD list for all users
			$data['skpd_list'] = $this->skpd_model->get_all();
			// Load program list for the current SKPD (program will be loaded via AJAX when SKPD changes)
			$data['current_skpd_id'] = $kegiatan->skpd_id;
			$data['page_title'] = 'Edit Kegiatan';
			$data['breadcrumb'] = array(
				array('title' => 'Perencanaan', 'url' => 'perencanaan/kegiatan'),
				array('title' => 'Edit Kegiatan', 'url' => '')
			);
			$data['content'] = $this->load->view('perencanaan/kegiatan/edit', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function delete($id)
	{
		if ($this->kegiatan_model->delete($id)) {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'success', 'message' => 'Kegiatan berhasil dihapus'));
			} else {
				$this->session->set_flashdata('success', 'Kegiatan berhasil dihapus');
			}
		} else {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'error', 'message' => 'Gagal menghapus Kegiatan'));
			} else {
				$this->session->set_flashdata('error', 'Gagal menghapus Kegiatan');
			}
		}
		
		if (!$this->input->is_ajax_request()) {
			redirect('perencanaan/kegiatan');
		}
	}

	public function datatable()
	{
		try {
			// Get DataTables parameters
			$draw = intval($this->input->post("draw")) ? intval($this->input->post("draw")) : 1;
			$start = intval($this->input->post("start")) ? intval($this->input->post("start")) : 0;
			$length = intval($this->input->post("length")) ? intval($this->input->post("length")) : 10;
			$search = $this->input->post("search");
			$search_value = (isset($search["value"]) && !empty($search["value"])) ? $search["value"] : "";
			$order = $this->input->post("order");
			
			// Get user role and skpd_id for filtering
			$role = $this->session->userdata('role');
			$skpd_id = $this->session->userdata('skpd_id');
			
			// Get total records count (without filtering)
			if ($role == 'admin' || $role == 'bappeda') {
				$total_records = $this->db->count_all('kegiatan');
			} else {
				// For non-admin, need to count via join
				$this->db->from('kegiatan');
				$this->db->join('program', 'program.id = kegiatan.program_id', 'left');
				$this->db->where('program.skpd_id', $skpd_id);
				$total_records = $this->db->count_all_results();
			}
			
			// Reset query builder
			$this->db->reset_query();
			
			// Build query for filtered count
			$this->db->from('kegiatan');
			$this->db->join('program', 'program.id = kegiatan.program_id', 'left');
			$this->db->join('skpd', 'skpd.id = program.skpd_id', 'left');
			
			// Apply role-based filter
			if ($role != 'admin' && $role != 'bappeda') {
				$this->db->where('program.skpd_id', $skpd_id);
			}
			
			// Apply filter SKPD from dropdown
			$filter_skpd_id = $this->input->post('filter_skpd_id');
			if (!empty($filter_skpd_id)) {
				$this->db->where('program.skpd_id', $filter_skpd_id);
			}
			
			// Apply filter Program from dropdown
			$filter_program_id = $this->input->post('filter_program_id');
			if (!empty($filter_program_id)) {
				$this->db->where('kegiatan.program_id', $filter_program_id);
			}
			
			// Apply search filter for count
			if (!empty($search_value)) {
				$this->db->group_start();
				$this->db->like('kegiatan.kode_kegiatan', $search_value);
				$this->db->or_like('kegiatan.nama_kegiatan', $search_value);
				$this->db->or_like('program.kode_program', $search_value);
				$this->db->or_like('program.nama_program', $search_value);
				$this->db->or_like('skpd.nama_skpd', $search_value);
				$this->db->group_end();
			}
			
			$filtered_records = $this->db->count_all_results('', FALSE);
			
			// Reset query builder
			$this->db->reset_query();
			
			// Build query for data
			$this->db->select('kegiatan.id, kegiatan.kode_kegiatan, kegiatan.nama_kegiatan, program.kode_program, program.nama_program, skpd.nama_skpd');
			$this->db->from('kegiatan');
			$this->db->join('program', 'program.id = kegiatan.program_id', 'left');
			$this->db->join('skpd', 'skpd.id = program.skpd_id', 'left');
			
			// Apply role-based filter
			if ($role != 'admin' && $role != 'bappeda') {
				$this->db->where('program.skpd_id', $skpd_id);
			}
			
			// Apply filter SKPD from dropdown
			$filter_skpd_id = $this->input->post('filter_skpd_id');
			if (!empty($filter_skpd_id)) {
				$this->db->where('program.skpd_id', $filter_skpd_id);
			}
			
			// Apply filter Program from dropdown
			$filter_program_id = $this->input->post('filter_program_id');
			if (!empty($filter_program_id)) {
				$this->db->where('kegiatan.program_id', $filter_program_id);
			}
			
			// Apply search filter for data
			if (!empty($search_value)) {
				$this->db->group_start();
				$this->db->like('kegiatan.kode_kegiatan', $search_value);
				$this->db->or_like('kegiatan.nama_kegiatan', $search_value);
				$this->db->or_like('program.kode_program', $search_value);
				$this->db->or_like('program.nama_program', $search_value);
				$this->db->or_like('skpd.nama_skpd', $search_value);
				$this->db->group_end();
			}
			
			// Apply ordering
			if (!empty($order) && isset($order[0])) {
				$column_index = intval($order[0]["column"]);
				$column_dir = $order[0]["dir"];
				
				$columns = array(
					0 => 'kegiatan.id',
					1 => 'kegiatan.kode_kegiatan',
					2 => 'kegiatan.nama_kegiatan',
					3 => 'program.kode_program',
					4 => 'skpd.nama_skpd'
				);
				
				if (isset($columns[$column_index])) {
					$this->db->order_by($columns[$column_index], $column_dir);
				} else {
					$this->db->order_by('kegiatan.kode_kegiatan', 'ASC');
				}
			} else {
				$this->db->order_by('kegiatan.kode_kegiatan', 'ASC');
			}
			
			// Apply limit and offset
			if ($length > 0) {
				$this->db->limit($length, $start);
			}
			
			// Execute query
			$query = $this->db->get();
			$data = array();
			
			foreach ($query->result() as $row) {
				$data[] = array(
					'id' => intval($row->id),
					'kode_kegiatan' => $row->kode_kegiatan,
					'nama_kegiatan' => $row->nama_kegiatan,
					'kode_program' => $row->kode_program,
					'nama_program' => $row->nama_program,
					'nama_skpd' => $row->nama_skpd ? $row->nama_skpd : '-'
				);
			}
			
			// Prepare response
			$output = array(
				"draw" => $draw,
				"recordsTotal" => intval($total_records),
				"recordsFiltered" => intval($filtered_records),
				"data" => $data
			);
			
		} catch (Exception $e) {
			log_message('error', 'Kegiatan datatable error: ' . $e->getMessage());
			$output = array(
				"draw" => isset($draw) ? $draw : 1,
				"recordsTotal" => 0,
				"recordsFiltered" => 0,
				"data" => array(),
				"error" => "An error occurred while processing your request."
			);
		}
		
		$this->output
			->set_content_type('application/json')
			->set_output(json_encode($output));
	}

	public function get_program_by_skpd()
	{
		$skpd_id = $this->input->post('skpd_id');
		
		if (!$skpd_id) {
			$this->output
				->set_content_type('application/json')
				->set_output(json_encode(array('status' => 'error', 'message' => 'SKPD ID is required')));
			return;
		}

		$this->load->model('perencanaan/Program_model', 'program_model');
		$programs = $this->program_model->get_by_skpd($skpd_id);
		
		$data = array();
		foreach ($programs as $program) {
			$data[] = array(
				'id' => $program->id,
				'kode_program' => $program->kode_program,
				'nama_program' => $program->nama_program
			);
		}

		$this->output
			->set_content_type('application/json')
			->set_output(json_encode(array('status' => 'success', 'data' => $data)));
	}
}
