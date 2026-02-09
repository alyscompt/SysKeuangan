<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Satuan_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	public function get_all()
	{
		$this->db->where('is_active', 1);
		$this->db->order_by('nama_satuan', 'ASC');
		return $this->db->get('satuan')->result();
	}

	public function get($id)
	{
		return $this->db->get_where('satuan', array('id' => $id))->row();
	}

	public function create($data)
	{
		return $this->db->insert('satuan', $data);
	}

	public function update($id, $data)
	{
		$this->db->where('id', $id);
		return $this->db->update('satuan', $data);
	}

	public function delete($id)
	{
		$this->db->where('id', $id);
		return $this->db->delete('satuan');
	}

	public function get_last_kode()
	{
		// Get all kode_satuan and find the maximum numeric value
		$this->db->select('kode_satuan');
		$this->db->from('satuan');
		$this->db->where('kode_satuan IS NOT NULL');
		$this->db->where('kode_satuan !=', '');
		$query = $this->db->get();
		
		$max_number = 0;
		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				if ($row->kode_satuan) {
					// Extract numeric part from kode_satuan (handle leading zeros)
					$numeric_part = preg_replace('/[^0-9]/', '', $row->kode_satuan);
					$number = intval($numeric_part);
					if ($number > $max_number) {
						$max_number = $number;
					}
				}
			}
		}
		
		return $max_number;
	}

	public function generate_kode()
	{
		$last_number = $this->get_last_kode();
		$next_number = $last_number + 1;
		// Format dengan 3 digit: 001, 002, 003, dst
		return str_pad($next_number, 3, '0', STR_PAD_LEFT);
	}
}
