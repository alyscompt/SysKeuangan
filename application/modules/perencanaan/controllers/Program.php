<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Program extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		// Access control is handled by MY_Controller
		// Remove set_groups() call to allow all logged-in users, or set specific groups if needed
		// $this->set_groups(['admin']); // Uncomment and set groups if access restriction needed
		$this->load->model('perencanaan/Program_model', 'program_model');
		$this->load->model('master/Skpd_model', 'skpd_model');
	}

	public function index()
	{
		// Load SKPD list for filter dropdown
		$data['skpd_list'] = $this->skpd_model->get_all();
		$data['page_title'] = 'Program';
		$data['breadcrumb'] = array(
			array('title' => 'Perencanaan', 'url' => 'perencanaan'),
			array('title' => 'Program', 'url' => '')
		);
		$data['content'] = $this->load->view('perencanaan/program/index', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}

	public function create()
	{
		$skpd_id = $this->session->userdata('skpd_id');
		$role = $this->session->userdata('role');
		
		if ($this->input->post()) {
			$data = array(
				'kode_program' => $this->input->post('kode_program'),
				'nama_program' => $this->input->post('nama_program'),
				'skpd_id' => $role == 'skpd' ? $skpd_id : $this->input->post('skpd_id')
			);

			if ($this->program_model->create($data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'Program berhasil ditambahkan', 'redirect' => site_url('perencanaan/program')));
				} else {
					$this->session->set_flashdata('success', 'Program berhasil ditambahkan');
					redirect('perencanaan/program');
				}
			} else {
				$message = 'Gagal menambahkan Program';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('perencanaan/program/create');
				}
			}
		} else {
			if ($role == 'admin' || $role == 'bappeda') {
				$data['skpd_list'] = $this->skpd_model->get_all();
			}
			$data['page_title'] = 'Tambah Program';
			$data['breadcrumb'] = array(
				array('title' => 'Perencanaan', 'url' => 'perencanaan/program'),
				array('title' => 'Tambah Program', 'url' => '')
			);
			$data['content'] = $this->load->view('perencanaan/program/create', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function edit($id)
	{
		$program = $this->program_model->get($id);
		if (!$program) {
			show_404();
		}

		$skpd_id = $this->session->userdata('skpd_id');
		$role = $this->session->userdata('role');

		if ($this->input->post()) {
			$data = array(
				'kode_program' => $this->input->post('kode_program'),
				'nama_program' => $this->input->post('nama_program')
			);

			if ($role == 'admin' || $role == 'bappeda') {
				$data['skpd_id'] = $this->input->post('skpd_id');
			}

			if ($this->program_model->update($id, $data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'Program berhasil diupdate', 'redirect' => site_url('perencanaan/program')));
				} else {
					$this->session->set_flashdata('success', 'Program berhasil diupdate');
					redirect('perencanaan/program');
				}
			} else {
				$message = 'Gagal mengupdate Program';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('perencanaan/program/edit/' . $id);
				}
			}
		} else {
			$data['program'] = $program;
			if ($role == 'admin' || $role == 'bappeda') {
				$data['skpd_list'] = $this->skpd_model->get_all();
			}
			$data['page_title'] = 'Edit Program';
			$data['breadcrumb'] = array(
				array('title' => 'Perencanaan', 'url' => 'perencanaan/program'),
				array('title' => 'Edit Program', 'url' => '')
			);
			$data['content'] = $this->load->view('perencanaan/program/edit', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function delete($id)
	{
		if ($this->program_model->delete($id)) {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'success', 'message' => 'Program berhasil dihapus'));
			} else {
				$this->session->set_flashdata('success', 'Program berhasil dihapus');
			}
		} else {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'error', 'message' => 'Gagal menghapus Program'));
			} else {
				$this->session->set_flashdata('error', 'Gagal menghapus Program');
			}
		}
		
		if (!$this->input->is_ajax_request()) {
			redirect('perencanaan/program');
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
				$total_records = $this->db->count_all('program');
			} else {
				$this->db->where('skpd_id', $skpd_id);
				$total_records = $this->db->count_all_results('program');
			}
			
			// Reset query builder
			$this->db->reset_query();
			
			// Build query for filtered count
			$this->db->from('program');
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
			
			// Apply search filter for count
			if (!empty($search_value)) {
				$this->db->group_start();
				$this->db->like('program.kode_program', $search_value);
				$this->db->or_like('program.nama_program', $search_value);
				$this->db->or_like('skpd.nama_skpd', $search_value);
				$this->db->group_end();
			}
			
			$filtered_records = $this->db->count_all_results('', FALSE);
			
			// Reset query builder
			$this->db->reset_query();
			
			// Build query for data
			$this->db->select('program.id, program.kode_program, program.nama_program, skpd.nama_skpd');
			$this->db->from('program');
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
			
			// Apply search filter for data
			if (!empty($search_value)) {
				$this->db->group_start();
				$this->db->like('program.kode_program', $search_value);
				$this->db->or_like('program.nama_program', $search_value);
				$this->db->or_like('skpd.nama_skpd', $search_value);
				$this->db->group_end();
			}
			
			// Apply ordering
			if (!empty($order) && isset($order[0])) {
				$column_index = intval($order[0]["column"]);
				$column_dir = $order[0]["dir"];
				
				$columns = array(
					0 => 'program.id',
					1 => 'program.kode_program',
					2 => 'program.nama_program',
					3 => 'skpd.nama_skpd'
				);
				
				if (isset($columns[$column_index])) {
					$this->db->order_by($columns[$column_index], $column_dir);
				} else {
					$this->db->order_by('program.kode_program', 'ASC');
				}
			} else {
				$this->db->order_by('program.kode_program', 'ASC');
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
			log_message('error', 'Program datatable error: ' . $e->getMessage());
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
}
