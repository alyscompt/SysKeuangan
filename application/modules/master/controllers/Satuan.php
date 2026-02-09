<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Satuan extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		// Access control is handled by MY_Controller
		$this->load->model('master/Satuan_model', 'satuan_model');
	}

	public function index()
	{
		$data['page_title'] = 'Master Satuan';
		$data['breadcrumb'] = array(
			array('title' => 'Master Data', 'url' => ''),
			array('title' => 'Satuan', 'url' => '')
		);
		$data['content'] = $this->load->view('master/satuan/index', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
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
			
			// Get total records count (without filtering)
			$total_records = $this->db->count_all('satuan');
			
			// Build query for filtered count
			$this->db->from('satuan');
			
			// Apply search filter for count
			if (!empty($search_value)) {
				$this->db->group_start();
				$this->db->like('kode_satuan', $search_value);
				$this->db->or_like('nama_satuan', $search_value);
				$this->db->group_end();
			}
			
			// Get filtered count (with FALSE to keep query builder state)
			$filtered_records = $this->db->count_all_results('', FALSE);
			
			// Reset query builder to start fresh query for data
			$this->db->reset_query();
			
			// Build query for data
			$this->db->select('id, kode_satuan, nama_satuan, is_active');
			$this->db->from('satuan');
			
			// Apply search filter for data
			if (!empty($search_value)) {
				$this->db->group_start();
				$this->db->like('kode_satuan', $search_value);
				$this->db->or_like('nama_satuan', $search_value);
				$this->db->group_end();
			}
			
			// Apply ordering
			if (!empty($order) && isset($order[0])) {
				$column_index = intval($order[0]["column"]);
				$column_dir = $order[0]["dir"];
				
				// Map column index to column name (matching the columns array in view)
				$columns = array(
					0 => 'id',
					1 => 'kode_satuan',
					2 => 'nama_satuan',
					3 => 'is_active'
				);
				
				if (isset($columns[$column_index])) {
					$this->db->order_by($columns[$column_index], $column_dir);
				} else {
					$this->db->order_by('nama_satuan', 'ASC');
				}
			} else {
				$this->db->order_by('nama_satuan', 'ASC');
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
					'kode_satuan' => $row->kode_satuan ? $row->kode_satuan : '',
					'nama_satuan' => $row->nama_satuan,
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
			// Auto-generate kode satuan if not provided
			$kode_satuan = $this->input->post('kode_satuan');
			if (empty($kode_satuan)) {
				$kode_satuan = $this->satuan_model->generate_kode();
			}
			
			$data = array(
				'kode_satuan' => $kode_satuan,
				'nama_satuan' => $this->input->post('nama_satuan'),
				'is_active' => 1
			);

			if ($this->satuan_model->create($data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'Satuan berhasil ditambahkan', 'redirect' => site_url('master/satuan')));
				} else {
					$this->session->set_flashdata('success', 'Satuan berhasil ditambahkan');
					redirect('master/satuan');
				}
			} else {
				$message = 'Gagal menambahkan satuan';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('master/satuan/create');
				}
			}
		} else {
			// Generate next kode for preview
			$data['next_kode'] = $this->satuan_model->generate_kode();
			
			$data['page_title'] = 'Tambah Satuan';
			$data['breadcrumb'] = array(
				array('title' => 'Master Data', 'url' => 'master/satuan'),
				array('title' => 'Tambah Satuan', 'url' => '')
			);
			$data['content'] = $this->load->view('master/satuan/create', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function edit($id)
	{
		$satuan = $this->satuan_model->get($id);
		if (!$satuan) {
			show_404();
		}

		if ($this->input->post()) {
			$data = array(
				'kode_satuan' => $this->input->post('kode_satuan'),
				'nama_satuan' => $this->input->post('nama_satuan'),
				'is_active' => $this->input->post('is_active')
			);

			if ($this->satuan_model->update($id, $data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'Satuan berhasil diupdate', 'redirect' => site_url('master/satuan')));
				} else {
					$this->session->set_flashdata('success', 'Satuan berhasil diupdate');
					redirect('master/satuan');
				}
			} else {
				$message = 'Gagal mengupdate satuan';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('master/satuan/edit/' . $id);
				}
			}
		} else {
			$data['satuan'] = $satuan;
			$data['page_title'] = 'Edit Satuan';
			$data['breadcrumb'] = array(
				array('title' => 'Master Data', 'url' => 'master/satuan'),
				array('title' => 'Edit Satuan', 'url' => '')
			);
			$data['content'] = $this->load->view('master/satuan/edit', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function delete($id)
	{
		if ($this->satuan_model->delete($id)) {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'success', 'message' => 'Satuan berhasil dihapus'));
			} else {
				$this->session->set_flashdata('success', 'Satuan berhasil dihapus');
			}
		} else {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'error', 'message' => 'Gagal menghapus satuan'));
			} else {
				$this->session->set_flashdata('error', 'Gagal menghapus satuan');
			}
		}
		
		if (!$this->input->is_ajax_request()) {
			redirect('master/satuan');
		}
	}
}
