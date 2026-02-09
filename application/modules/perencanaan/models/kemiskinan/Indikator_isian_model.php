<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Indikator_isian_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->db = $this->load->database('ugdk',true);
		$this->load->helper('data_filter');
	}

	public function get_all()
	{
		$this->db->select('pii.*, pi.nama as nama_indikator');
		$this->db->from('program_bantuan_indikator_isian pii');
		$this->db->join('program_bantuan_indikator pi', 'pi.id = pii.indikator_id', 'left');
		$this->db->order_by('pi.nama', 'ASC');
		$this->db->order_by('pii.nama', 'ASC');
		return $this->db->get()->result();
	}

	public function get_by_indikator($indikator_id)
	{
		$this->db->where('indikator_id', $indikator_id);
		$this->db->order_by('nama', 'ASC');
		return $this->db->get('program_bantuan_indikator_isian')->result();
	}

	public function get($id)
	{
		$this->db->select('pii.*, pi.nama as nama_indikator');
		$this->db->from('program_bantuan_indikator_isian pii');
		$this->db->join('program_bantuan_indikator pi', 'pi.id = pii.indikator_id', 'left');
		$this->db->where('pii.id', $id);
		return $this->db->get()->row();
	}

	public function create($data)
	{
		$user_id = $this->session->userdata('user_id');
		$data['creator_id'] = $user_id;
		$data['created_by'] = $user_id;
		$data['created_at'] = date('Y-m-d H:i:s');
		return $this->db->insert('program_bantuan_indikator_isian', $data);
	}

	public function update($id, $data)
	{
		$user_id = $this->session->userdata('user_id');
		$data['updated_by'] = $user_id;
		$data['updater_id'] = $user_id;
		$data['updated_at'] = date('Y-m-d H:i:s');
		$this->db->where('id', $id);
		return $this->db->update('program_bantuan_indikator_isian', $data);
	}

	public function delete($id)
	{
		$this->db->where('id', $id);
		return $this->db->delete('program_bantuan_indikator_isian');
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
			$filter_indikator_id = $this->input->post('filter_indikator_id');
			
			// Get total records count
			$this->db->from('program_bantuan_indikator_isian');
			if (!empty($filter_indikator_id)) {
				$this->db->where('indikator_id', $filter_indikator_id);
			}
			$total_records = $this->db->count_all_results('', FALSE);
			
			$this->db->reset_query();
			
			// Build query for filtered count
			$this->db->from('program_bantuan_indikator_isian pii');
			$this->db->join('program_bantuan_indikator pi', 'pi.id = pii.indikator_id', 'left');
			
			if (!empty($filter_indikator_id)) {
				$this->db->where('pii.indikator_id', $filter_indikator_id);
			}
			
			if (!empty($search_value)) {
				$this->db->group_start();
				$this->db->like('pii.nama', $search_value);
				$this->db->or_like('pi.nama', $search_value);
				$this->db->group_end();
			}
			
			$filtered_records = $this->db->count_all_results('', FALSE);
			
			$this->db->reset_query();
			
			// Build query for data
			$this->db->select('pii.id, pii.nama, pii.indikator_id, pi.nama as nama_indikator');
			$this->db->from('program_bantuan_indikator_isian pii');
			$this->db->join('program_bantuan_indikator pi', 'pi.id = pii.indikator_id', 'left');
			
			if (!empty($filter_indikator_id)) {
				$this->db->where('pii.indikator_id', $filter_indikator_id);
			}
			
			if (!empty($search_value)) {
				$this->db->group_start();
				$this->db->like('pii.nama', $search_value);
				$this->db->or_like('pi.nama', $search_value);
				$this->db->group_end();
			}
			
			// Apply ordering
			if (!empty($order) && isset($order[0])) {
				$column_index = intval($order[0]["column"]);
				$column_dir = $order[0]["dir"];
				
				$columns = array(
					0 => 'pii.id',
					1 => 'pi.nama',
					2 => 'pii.nama'
				);
				
				if (isset($columns[$column_index])) {
					$this->db->order_by($columns[$column_index], $column_dir);
				} else {
					$this->db->order_by('pi.nama', 'ASC');
					$this->db->order_by('pii.nama', 'ASC');
				}
			} else {
				$this->db->order_by('pi.nama', 'ASC');
				$this->db->order_by('pii.nama', 'ASC');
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
					'nama' => $row->nama,
					'indikator_id' => $row->indikator_id,
					'nama_indikator' => $row->nama_indikator ? $row->nama_indikator : '-'
				);
			}
			
			$output = array(
				"draw" => $draw,
				"recordsTotal" => intval($total_records),
				"recordsFiltered" => intval($filtered_records),
				"data" => $data
			);
			
		} catch (Exception $e) {
			log_message('error', 'Indikator_isian datatable error: ' . $e->getMessage());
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
