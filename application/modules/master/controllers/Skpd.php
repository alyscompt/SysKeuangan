<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Skpd extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		// Access control is handled by MY_Controller
		// Remove set_groups() to allow all logged-in users, or set specific groups if access restriction needed
		// $this->set_groups(['admin']); // Uncomment if only admin should access
		$this->load->model('master/Skpd_model', 'skpd_model');
	}

	public function index()
	{
		$data['page_title'] = 'Master SKPD';
		$data['breadcrumb'] = array(
			array('title' => 'Master Data', 'url' => ''),
			array('title' => 'SKPD', 'url' => '')
		);
		$data['content'] = $this->load->view('master/skpd/index', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}

	public function datatable()
	{
		// Allow both AJAX and direct access for debugging (remove direct access check in production)
		// if (!$this->input->is_ajax_request()) {
		// 	show_404();
		// }

		try {
			// Get DataTables parameters
			$draw = intval($this->input->post("draw")) ? intval($this->input->post("draw")) : 1;
			$start = intval($this->input->post("start")) ? intval($this->input->post("start")) : 0;
			$length = intval($this->input->post("length")) ? intval($this->input->post("length")) : 10;
			$search = $this->input->post("search");
			$search_value = (isset($search["value"]) && !empty($search["value"])) ? $search["value"] : "";
			$order = $this->input->post("order");
			
			// Get total records count (without filtering)
			$total_records = $this->db->count_all('skpd');
			
			// Build query for filtered count
			$this->db->from('skpd');
			
			// Apply search filter for count
			if (!empty($search_value)) {
				$this->db->group_start();
				$this->db->like('kode_skpd', $search_value);
				$this->db->or_like('nama_skpd', $search_value);
				$this->db->or_like('singkatan', $search_value);
				$this->db->or_like('kepala_skpd', $search_value);
				$this->db->group_end();
			}
			
			// Get filtered count (with FALSE to keep query builder state)
			$filtered_records = $this->db->count_all_results('', FALSE);
			
			// Reset query builder to start fresh query for data
			$this->db->reset_query();
			
			// Build query for data
			$this->db->select('id, kode_skpd, nama_skpd, singkatan, kepala_skpd, is_active');
			$this->db->from('skpd');
			
			// Apply search filter for data
			if (!empty($search_value)) {
				$this->db->group_start();
				$this->db->like('kode_skpd', $search_value);
				$this->db->or_like('nama_skpd', $search_value);
				$this->db->or_like('singkatan', $search_value);
				$this->db->or_like('kepala_skpd', $search_value);
				$this->db->group_end();
			}
			
			// Apply ordering
			if (!empty($order) && isset($order[0])) {
				$column_index = intval($order[0]["column"]);
				$column_dir = $order[0]["dir"];
				
				// Map column index to column name (matching the columns array in view)
				$columns = array(
					0 => 'id',
					1 => 'kode_skpd',
					2 => 'nama_skpd',
					3 => 'singkatan',
					4 => 'kepala_skpd',
					5 => 'is_active'
				);
				
				if (isset($columns[$column_index])) {
					$this->db->order_by($columns[$column_index], $column_dir);
				} else {
					$this->db->order_by('nama_skpd', 'ASC');
				}
			} else {
				$this->db->order_by('nama_skpd', 'ASC');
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
					'kode_skpd' => $row->kode_skpd,
					'nama_skpd' => $row->nama_skpd,
					'singkatan' => $row->singkatan ? $row->singkatan : '',
					'kepala_skpd' => $row->kepala_skpd ? $row->kepala_skpd : '',
					'is_active' => intval($row->is_active)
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
			log_message('error', 'Datatable error: ' . $e->getMessage());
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

	public function create()
	{
		if ($this->input->post()) {
			$data = array(
				'kode_skpd' => $this->input->post('kode_skpd'),
				'nama_skpd' => $this->input->post('nama_skpd'),
				'singkatan' => $this->input->post('singkatan'),
				'kepala_skpd' => $this->input->post('kepala_skpd'),
				'nip_kepala' => $this->input->post('nip_kepala'),
				'is_active' => 1
			);

			if ($this->skpd_model->create($data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'SKPD berhasil ditambahkan', 'redirect' => site_url('master/skpd')));
				} else {
					$this->session->set_flashdata('success', 'SKPD berhasil ditambahkan');
					redirect('master/skpd');
				}
			} else {
				$message = 'Gagal menambahkan SKPD';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('master/skpd/create');
				}
			}
		} else {
			$data['page_title'] = 'Tambah SKPD';
			$data['breadcrumb'] = array(
				array('title' => 'Master Data', 'url' => 'master/skpd'),
				array('title' => 'Tambah SKPD', 'url' => '')
			);
			$data['content'] = $this->load->view('master/skpd/create', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function edit($id)
	{
		$skpd = $this->skpd_model->get($id);
		if (!$skpd) {
			show_404();
		}

		if ($this->input->post()) {
			$data = array(
				'kode_skpd' => $this->input->post('kode_skpd'),
				'nama_skpd' => $this->input->post('nama_skpd'),
				'singkatan' => $this->input->post('singkatan'),
				'kepala_skpd' => $this->input->post('kepala_skpd'),
				'nip_kepala' => $this->input->post('nip_kepala'),
				'is_active' => $this->input->post('is_active')
			);

			if ($this->skpd_model->update($id, $data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'SKPD berhasil diupdate', 'redirect' => site_url('master/skpd')));
				} else {
					$this->session->set_flashdata('success', 'SKPD berhasil diupdate');
					redirect('master/skpd');
				}
			} else {
				$message = 'Gagal mengupdate SKPD';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('master/skpd/edit/' . $id);
				}
			}
		} else {
			$data['skpd'] = $skpd;
			$data['page_title'] = 'Edit SKPD';
			$data['breadcrumb'] = array(
				array('title' => 'Master Data', 'url' => 'master/skpd'),
				array('title' => 'Edit SKPD', 'url' => '')
			);
			$data['content'] = $this->load->view('master/skpd/edit', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function delete($id)
	{
		if ($this->skpd_model->delete($id)) {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'success', 'message' => 'SKPD berhasil dihapus'));
			} else {
				$this->session->set_flashdata('success', 'SKPD berhasil dihapus');
			}
		} else {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'error', 'message' => 'Gagal menghapus SKPD'));
			} else {
				$this->session->set_flashdata('error', 'Gagal menghapus SKPD');
			}
		}
		
		if (!$this->input->is_ajax_request()) {
			redirect('master/skpd');
		}
	}
}

