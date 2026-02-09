<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Program_bantuan_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->db = $this->load->database('ugdk',true);
		$this->load->helper('data_filter');
	}

	public function get_all()
	{
		$this->db->select('pb.*, ps.nama as nama_sektor, pj.nama as nama_jenis');
		$this->db->from('program_bantuan pb');
		$this->db->join('program_bantuan_sektor ps', 'ps.id = pb.sektor_id', 'left');
		$this->db->join('program_bantuan_jenis pj', 'pj.id = pb.jenis_id', 'left');
		$this->db->order_by('pb.nama', 'ASC');
		return $this->db->get()->result();
	}

	public function get_by_unit($unit)
	{
		$this->db->select('pb.*, ps.nama as nama_sektor, pj.nama as nama_jenis');
		$this->db->from('program_bantuan pb');
		$this->db->join('program_bantuan_sektor ps', 'ps.id = pb.sektor_id', 'left');
		$this->db->join('program_bantuan_jenis pj', 'pj.id = pb.jenis_id', 'left');
		$this->db->where('pb.unit', $unit);
		$this->db->order_by('pb.nama', 'ASC');
		return $this->db->get()->result();
	}

	public function get($id)
	{
		$this->db->select('pb.*, ps.nama as nama_sektor, pj.nama as nama_jenis');
		$this->db->from('program_bantuan pb');
		$this->db->join('program_bantuan_sektor ps', 'ps.id = pb.sektor_id', 'left');
		$this->db->join('program_bantuan_jenis pj', 'pj.id = pb.jenis_id', 'left');
		$this->db->where('pb.id', $id);
		return $this->db->get()->row();
	}

	public function get_with_relations($id)
	{
		$program = $this->get($id);
		if ($program) {
			// Get related indicators
			$this->db->select('pi.id, pi.nama, pri.id as relasi_id');
			$this->db->from('program_bantuan_relasi_indikator pri');
			$this->db->join('program_bantuan_indikator pi', 'pi.id = pri.program_indikator_id', 'inner');
			$this->db->where('pri.program_bantuan_id', $id);
			$program->indikators = $this->db->get()->result();
		}
		return $program;
	}

	public function create($data)
	{
		$user_id = $this->session->userdata('user_id');
		$data['creator_id'] = $user_id;
		$data['created_by'] = $user_id;
		$data['created_at'] = date('Y-m-d H:i:s');
		return $this->db->insert('program_bantuan', $data);
	}

	public function update($id, $data)
	{
		$user_id = $this->session->userdata('user_id');
		$data['updated_by'] = $user_id;
		$data['updater_id'] = $user_id;
		$data['updated_at'] = date('Y-m-d H:i:s');
		$this->db->where('id', $id);
		return $this->db->update('program_bantuan', $data);
	}

	public function delete($id)
	{
		$this->db->where('id', $id);
		return $this->db->delete('program_bantuan');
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
			
			$role = $this->session->userdata('role');
			$unit = $this->session->userdata('unit');
			
			// Get total records count
			if ($role == 'admin') {
				$total_records = $this->db->count_all('program_bantuan');
			} else {
				$this->db->where('unit', $unit);
				$total_records = $this->db->count_all_results('program_bantuan');
			}
			
			$this->db->reset_query();
			
			// Build query for filtered count
			$this->db->from('program_bantuan pb');
			$this->db->join('program_bantuan_sektor ps', 'ps.id = pb.sektor_id', 'left');
			$this->db->join('program_bantuan_jenis pj', 'pj.id = pb.jenis_id', 'left');
			
			if ($role != 'admin') {
				$this->db->where('pb.unit', $unit);
			}
			
			// Apply filter unit from dropdown
			$filter_unit = $this->input->post('filter_unit');
			if (!empty($filter_unit) && $role == 'admin') {
				$this->db->where('pb.unit', $filter_unit);
			}
			
			// Apply search filter
			if (!empty($search_value)) {
				$this->db->group_start();
				$this->db->like('pb.unit', $search_value);
				$this->db->or_like('pb.nama', $search_value);
				$this->db->or_like('pb.kode_dpa_program', $search_value);
				$this->db->or_like('pb.nama_dpa_program', $search_value);
				$this->db->or_like('ps.nama', $search_value);
				$this->db->or_like('pj.nama', $search_value);
				$this->db->group_end();
			}
			
			$filtered_records = $this->db->count_all_results('', FALSE);
			
			$this->db->reset_query();
			
			// Build query for data
			$this->db->select('pb.id, pb.unit, pb.nama, pb.sektor_id, pb.jenis_id, pb.kode_dpa_program, pb.nama_dpa_program, ps.nama as nama_sektor, pj.nama as nama_jenis');
			$this->db->from('program_bantuan pb');
			$this->db->join('program_bantuan_sektor ps', 'ps.id = pb.sektor_id', 'left');
			$this->db->join('program_bantuan_jenis pj', 'pj.id = pb.jenis_id', 'left');
			
			if ($role != 'admin') {
				$this->db->where('pb.unit', $unit);
			}
			
			// Apply filter unit from dropdown
			if (!empty($filter_unit) && $role == 'admin') {
				$this->db->where('pb.unit', $filter_unit);
			}
			
			// Apply search filter
			if (!empty($search_value)) {
				$this->db->group_start();
				$this->db->like('pb.unit', $search_value);
				$this->db->or_like('pb.nama', $search_value);
				$this->db->or_like('pb.kode_dpa_program', $search_value);
				$this->db->or_like('pb.nama_dpa_program', $search_value);
				$this->db->or_like('ps.nama', $search_value);
				$this->db->or_like('pj.nama', $search_value);
				$this->db->group_end();
			}
			
			// Apply ordering
			if (!empty($order) && isset($order[0])) {
				$column_index = intval($order[0]["column"]);
				$column_dir = $order[0]["dir"];
				
				$columns = array(
					0 => 'pb.id',
					1 => 'pb.unit',
					2 => 'pb.nama',
					3 => 'ps.nama',
					4 => 'pj.nama',
					5 => 'pb.kode_dpa_program'
				);
				
				if (isset($columns[$column_index])) {
					$this->db->order_by($columns[$column_index], $column_dir);
				} else {
					$this->db->order_by('pb.nama', 'ASC');
				}
			} else {
				$this->db->order_by('pb.nama', 'ASC');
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
					'unit' => $row->unit,
					'nama' => $row->nama,
					'sektor_id' => $row->sektor_id,
					'jenis_id' => $row->jenis_id,
					'kode_dpa_program' => $row->kode_dpa_program,
					'nama_dpa_program' => $row->nama_dpa_program,
					'nama_sektor' => $row->nama_sektor ? $row->nama_sektor : '-',
					'nama_jenis' => $row->nama_jenis ? $row->nama_jenis : '-'
				);
			}
			
			$output = array(
				"draw" => $draw,
				"recordsTotal" => intval($total_records),
				"recordsFiltered" => intval($filtered_records),
				"data" => $data
			);
			
		} catch (Exception $e) {
			log_message('error', 'Program_bantuan datatable error: ' . $e->getMessage());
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
