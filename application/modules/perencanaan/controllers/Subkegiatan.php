<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Subkegiatan extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		// Access control is handled by MY_Controller
		// Remove set_groups() call to allow all logged-in users, or set specific groups if needed
		// $this->set_groups(['admin']); // Uncomment and set groups if access restriction needed
		$this->load->model('perencanaan/Subkegiatan_model', 'subkegiatan_model');
		$this->load->model('perencanaan/Program_model', 'program_model');
		$this->load->model('perencanaan/Kegiatan_model', 'kegiatan_model');
		$this->load->model('master/Skpd_model', 'skpd_model');
		$this->load->model('master/Satuan_model', 'satuan_model');
	}

	public function index()
	{
		// Load SKPD list for filter dropdown
		$data['skpd_list'] = $this->skpd_model->get_all();
		$data['page_title'] = 'Sub Kegiatan';
		$data['breadcrumb'] = array(
			array('title' => 'Perencanaan', 'url' => 'perencanaan'),
			array('title' => 'Sub Kegiatan', 'url' => '')
		);
		$data['content'] = $this->load->view('perencanaan/subkegiatan/index', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}

	public function create()
	{
		$skpd_id = $this->session->userdata('skpd_id');
		$role = $this->session->userdata('role');
		
		if ($this->input->post()) {
			$data = array(
				'kode_subkegiatan' => $this->input->post('kode_subkegiatan'),
				'nama_subkegiatan' => $this->input->post('nama_subkegiatan'),
				'kegiatan_id' => $this->input->post('kegiatan_id'),
				'target_subkegiatan' => $this->input->post('target_subkegiatan') ? $this->input->post('target_subkegiatan') : NULL,
				'satuan_target' => $this->input->post('satuan_target') ? $this->input->post('satuan_target') : NULL
			);

			if ($this->subkegiatan_model->create($data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'Sub Kegiatan berhasil ditambahkan', 'redirect' => site_url('perencanaan/subkegiatan')));
				} else {
					$this->session->set_flashdata('success', 'Sub Kegiatan berhasil ditambahkan');
					redirect('perencanaan/subkegiatan');
				}
			} else {
				$message = 'Gagal menambahkan Sub Kegiatan';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('perencanaan/subkegiatan/create');
				}
			}
		} else {
			// Always load SKPD list for all users
			// Program and Kegiatan will be loaded via AJAX when SKPD/Program is selected
			$data['skpd_list'] = $this->skpd_model->get_all();
			$data['satuan_list'] = $this->satuan_model->get_all();
			
			$data['page_title'] = 'Tambah Sub Kegiatan';
			$data['breadcrumb'] = array(
				array('title' => 'Perencanaan', 'url' => 'perencanaan/subkegiatan'),
				array('title' => 'Tambah Sub Kegiatan', 'url' => '')
			);
			$data['content'] = $this->load->view('perencanaan/subkegiatan/create', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function edit($id)
	{
		$subkegiatan = $this->subkegiatan_model->get($id);
		if (!$subkegiatan) {
			show_404();
		}

		$skpd_id = $this->session->userdata('skpd_id');
		$role = $this->session->userdata('role');

		if ($this->input->post()) {
			$data = array(
				'kode_subkegiatan' => $this->input->post('kode_subkegiatan'),
				'nama_subkegiatan' => $this->input->post('nama_subkegiatan'),
				'kegiatan_id' => $this->input->post('kegiatan_id'),
				'target_subkegiatan' => $this->input->post('target_subkegiatan') ? $this->input->post('target_subkegiatan') : NULL,
				'satuan_target' => $this->input->post('satuan_target') ? $this->input->post('satuan_target') : NULL
			);

			if ($this->subkegiatan_model->update($id, $data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'Sub Kegiatan berhasil diupdate', 'redirect' => site_url('perencanaan/subkegiatan')));
				} else {
					$this->session->set_flashdata('success', 'Sub Kegiatan berhasil diupdate');
					redirect('perencanaan/subkegiatan');
				}
			} else {
				$message = 'Gagal mengupdate Sub Kegiatan';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('perencanaan/subkegiatan/edit/' . $id);
				}
			}
		} else {
			$data['subkegiatan'] = $subkegiatan;
			// Always load SKPD list for all users
			// Program and Kegiatan will be loaded via AJAX when SKPD/Program is selected
			$data['skpd_list'] = $this->skpd_model->get_all();
			$data['satuan_list'] = $this->satuan_model->get_all();
			// Get current SKPD ID and Program ID from subkegiatan
			$data['current_skpd_id'] = $subkegiatan->skpd_id;
			$data['current_program_id'] = $subkegiatan->program_id;
			$data['current_kegiatan_id'] = $subkegiatan->kegiatan_id;
			
			$data['page_title'] = 'Edit Sub Kegiatan';
			$data['breadcrumb'] = array(
				array('title' => 'Perencanaan', 'url' => 'perencanaan/subkegiatan'),
				array('title' => 'Edit Sub Kegiatan', 'url' => '')
			);
			$data['content'] = $this->load->view('perencanaan/subkegiatan/edit', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function delete($id)
	{
		if ($this->subkegiatan_model->delete($id)) {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'success', 'message' => 'Sub Kegiatan berhasil dihapus'));
			} else {
				$this->session->set_flashdata('success', 'Sub Kegiatan berhasil dihapus');
			}
		} else {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'error', 'message' => 'Gagal menghapus Sub Kegiatan'));
			} else {
				$this->session->set_flashdata('error', 'Gagal menghapus Sub Kegiatan');
			}
		}
		
		if (!$this->input->is_ajax_request()) {
			redirect('perencanaan/subkegiatan');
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
				$total_records = $this->db->count_all('subkegiatan');
			} else {
				// For non-admin, need to count via join
				$this->db->from('subkegiatan');
				$this->db->join('kegiatan', 'kegiatan.id = subkegiatan.kegiatan_id', 'left');
				$this->db->join('program', 'program.id = kegiatan.program_id', 'left');
				$this->db->where('program.skpd_id', $skpd_id);
				$total_records = $this->db->count_all_results();
			}
			
			// Reset query builder
			$this->db->reset_query();
			
			// Build query for filtered count
			$this->db->from('subkegiatan');
			$this->db->join('kegiatan', 'kegiatan.id = subkegiatan.kegiatan_id', 'left');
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
			
			// Apply filter Kegiatan from dropdown
			$filter_kegiatan_id = $this->input->post('filter_kegiatan_id');
			if (!empty($filter_kegiatan_id)) {
				$this->db->where('subkegiatan.kegiatan_id', $filter_kegiatan_id);
			}
			
			// Apply search filter for count
			if (!empty($search_value)) {
				$this->db->group_start();
				$this->db->like('subkegiatan.kode_subkegiatan', $search_value);
				$this->db->or_like('subkegiatan.nama_subkegiatan', $search_value);
				$this->db->or_like('kegiatan.kode_kegiatan', $search_value);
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
			$this->db->select('subkegiatan.id, subkegiatan.kode_subkegiatan, subkegiatan.nama_subkegiatan, subkegiatan.target_subkegiatan, subkegiatan.satuan_target, kegiatan.kode_kegiatan, kegiatan.nama_kegiatan, program.kode_program, program.nama_program, skpd.nama_skpd');
			$this->db->from('subkegiatan');
			$this->db->join('kegiatan', 'kegiatan.id = subkegiatan.kegiatan_id', 'left');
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
			
			// Apply filter Kegiatan from dropdown
			$filter_kegiatan_id = $this->input->post('filter_kegiatan_id');
			if (!empty($filter_kegiatan_id)) {
				$this->db->where('subkegiatan.kegiatan_id', $filter_kegiatan_id);
			}
			
			// Apply search filter for data
			if (!empty($search_value)) {
				$this->db->group_start();
				$this->db->like('subkegiatan.kode_subkegiatan', $search_value);
				$this->db->or_like('subkegiatan.nama_subkegiatan', $search_value);
				$this->db->or_like('kegiatan.kode_kegiatan', $search_value);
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
					0 => 'subkegiatan.id',
					1 => 'subkegiatan.kode_subkegiatan',
					2 => 'subkegiatan.nama_subkegiatan',
					3 => 'kegiatan.kode_kegiatan',
					4 => 'program.kode_program',
					5 => 'skpd.nama_skpd',
					6 => 'subkegiatan.target_subkegiatan'
				);
				
				if (isset($columns[$column_index])) {
					$this->db->order_by($columns[$column_index], $column_dir);
				} else {
					$this->db->order_by('subkegiatan.kode_subkegiatan', 'ASC');
				}
			} else {
				$this->db->order_by('subkegiatan.kode_subkegiatan', 'ASC');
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
					'kode_subkegiatan' => $row->kode_subkegiatan,
					'nama_subkegiatan' => $row->nama_subkegiatan,
					'kode_kegiatan' => $row->kode_kegiatan,
					'nama_kegiatan' => $row->nama_kegiatan,
					'kode_program' => $row->kode_program,
					'nama_program' => $row->nama_program,
					'nama_skpd' => $row->nama_skpd ? $row->nama_skpd : '-',
					'target_subkegiatan' => $row->target_subkegiatan,
					'satuan_target' => $row->satuan_target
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
			log_message('error', 'Subkegiatan datatable error: ' . $e->getMessage());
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

	public function get_kegiatan_by_program()
	{
		$program_id = $this->input->post('program_id');
		
		if (!$program_id) {
			$this->output
				->set_content_type('application/json')
				->set_output(json_encode(array('status' => 'error', 'message' => 'Program ID is required')));
			return;
		}

		$kegiatans = $this->kegiatan_model->get_by_program($program_id);
		
		$data = array();
		foreach ($kegiatans as $kegiatan) {
			$data[] = array(
				'id' => $kegiatan->id,
				'kode_kegiatan' => $kegiatan->kode_kegiatan,
				'nama_kegiatan' => $kegiatan->nama_kegiatan
			);
		}

		$this->output
			->set_content_type('application/json')
			->set_output(json_encode(array('status' => 'success', 'data' => $data)));
	}
}
