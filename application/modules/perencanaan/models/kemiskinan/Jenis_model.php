<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jenis_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->db = $this->load->database('ugdk',true);
		$this->load->helper('data_filter');
	}

	public function get_all()
	{
		//$this->db->select('pj.*, pi.nama as nama_indikator');
		$this->db->select('pj.*');
		$this->db->from('program_bantuan_jenis pj');
		//$this->db->join('program_bantuan_indikator pi', 'pi.id = pj.indikator_id', 'left');
		$this->db->order_by('pj.nama', 'ASC');
		return $this->db->get()->result();
	}

	public function get($id)
	{
		//$this->db->select('pj.*, pi.nama as nama_indikator');
		$this->db->select('pj.*');
		$this->db->from('program_bantuan_jenis pj');
		//$this->db->join('program_bantuan_indikator pi', 'pi.id = pj.indikator_id', 'left');
		$this->db->where('pj.id', $id);
		return $this->db->get()->row();
	}

	public function create($data)
	{
		$user_id = $this->session->userdata('user_id');
		$data['creator_id'] = $user_id;
		$data['created_by'] = $user_id;
		$data['created_at'] = date('Y-m-d H:i:s');
		return $this->db->insert('program_bantuan_jenis', $data);
	}

	public function update($id, $data)
	{
		$user_id = $this->session->userdata('user_id');
		$data['updated_by'] = $user_id;
		$data['updater_id'] = $user_id;
		$data['updated_at'] = date('Y-m-d H:i:s');
		$this->db->where('id', $id);
		return $this->db->update('program_bantuan_jenis', $data);
	}

	public function delete($id)
	{
		$this->db->where('id', $id);
		return $this->db->delete('program_bantuan_jenis');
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
			$total_records = $this->db->count_all('program_bantuan_jenis');
			
			$this->db->reset_query();
			
			// Build query for filtered count
			$this->db->from('program_bantuan_jenis pj');
			//$this->db->join('program_bantuan_indikator pi', 'pi.id = pj.indikator_id', 'left');
			
			if (!empty($search_value)) {
				$this->db->group_start();
				$this->db->like('pj.nama', $search_value);
				$this->db->or_like('pi.nama', $search_value);
				$this->db->group_end();
			}
			
			$filtered_records = $this->db->count_all_results('', FALSE);
			
			$this->db->reset_query();
			
			// Build query for data
			$this->db->select('pj.id, pj.nama');
			$this->db->from('program_bantuan_jenis pj');
			//$this->db->join('program_bantuan_indikator pi', 'pi.id = pj.indikator_id', 'left');
			
			if (!empty($search_value)) {
				$this->db->group_start();
				$this->db->like('pj.nama', $search_value);
				$this->db->or_like('pi.nama', $search_value);
				$this->db->group_end();
			}
			
			// Apply ordering
			if (!empty($order) && isset($order[0])) {
				$column_index = intval($order[0]["column"]);
				$column_dir = $order[0]["dir"];
				
				$columns = array(
					0 => 'pj.id',
					1 => 'pj.nama',
					2 => 'pi.nama'
				);
				
				if (isset($columns[$column_index])) {
					$this->db->order_by($columns[$column_index], $column_dir);
				} else {
					$this->db->order_by('pj.nama', 'ASC');
				}
			} else {
				$this->db->order_by('pj.nama', 'ASC');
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
			log_message('error', 'Jenis datatable error: ' . $e->getMessage());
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
