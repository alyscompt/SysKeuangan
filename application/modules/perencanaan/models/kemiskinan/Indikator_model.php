<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Indikator_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->db = $this->load->database('ugdk',true);
		$this->load->helper('data_filter');
	}

	public function get_all()
	{
		$this->db->select('*');
		$this->db->from('program_bantuan_indikator');
		$this->db->order_by('nama', 'ASC');
		return $this->db->get()->result();
	}

	public function get($id)
	{
		$this->db->select('*');
		$this->db->where('id', $id);
		return $this->db->get('program_bantuan_indikator')->row();
	}

	public function create($data)
	{
		$user_id = $this->session->userdata('user_id');
		$data['creator_id'] = $user_id;
		$data['created_by'] = $user_id;
		$data['created_at'] = date('Y-m-d H:i:s');
		return $this->db->insert('program_bantuan_indikator', $data);
	}

	public function update($id, $data)
	{
		$user_id = $this->session->userdata('user_id');
		$data['updated_by'] = $user_id;
		$data['updater_id'] = $user_id;
		$data['updated_at'] = date('Y-m-d H:i:s');
		$this->db->where('id', $id);
		return $this->db->update('program_bantuan_indikator', $data);
	}

	public function delete($id)
	{
		$this->db->where('id', $id);
		return $this->db->delete('program_bantuan_indikator');
	}

	public function datatable()
	{
		try {
			$draw = intval($this->input->post("draw")) ? intval($this->input->post("draw")) : 1;
			$start = intval($this->input->post("start")) ? intval($this->input->post("start")) : 0;
			$length = intval($this->input->post("length")) ? intval($this->input->post("length")) : 10;
			$search = $this->input->post("search");
			$search_value = (isset($search["value"]) && !empty($search["value"])) ? $search["value"] : "";
			$order = $this->input->post("order");
			
			// Get total records count
			$total_records = $this->db->count_all('program_bantuan_indikator');
			
			// Build query for filtered count
			$this->db->from('program_bantuan_indikator');
			
			if (!empty($search_value)) {
				$this->db->like('nama', $search_value);
			}
			
			$filtered_records = $this->db->count_all_results('', FALSE);
			
			$this->db->reset_query();
			
			// Build query for data
			$this->db->select('id, nama');
			$this->db->from('program_bantuan_indikator');
			
			if (!empty($search_value)) {
				$this->db->like('nama', $search_value);
			}
			
			// Apply ordering
			if (!empty($order) && isset($order[0])) {
				$column_index = intval($order[0]["column"]);
				$column_dir = $order[0]["dir"];
				
				$columns = array(
					0 => 'id',
					1 => 'nama'
				);
				
				if (isset($columns[$column_index])) {
					$this->db->order_by($columns[$column_index], $column_dir);
				} else {
					$this->db->order_by('nama', 'ASC');
				}
			} else {
				$this->db->order_by('nama', 'ASC');
			}
			
			// Apply limit and offset
			if ($length > 0) {
				$this->db->limit($length, $start);
			}
			
			$query = $this->db->get();
			$data = array();
			
			foreach ($query->result() as $row) {
				$data[] = array(
					'id' => intval($row->id),
					'nama' => $row->nama
				);
			}
			
			$output = array(
				"draw" => $draw,
				"recordsTotal" => intval($total_records),
				"recordsFiltered" => intval($filtered_records),
				"data" => $data
			);
			
		} catch (Exception $e) {
			log_message('error', 'Indikator datatable error: ' . $e->getMessage());
			$output = array(
				"draw" => isset($draw) ? $draw : 1,
				"recordsTotal" => 0,
				"recordsFiltered" => 0,
				"data" => array(),
				"error" => "An error occurred while processing your request."
			);
		}
		
		return $output;
	}
}
