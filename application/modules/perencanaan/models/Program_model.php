<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Program_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->load->helper('data_filter');
	}

	public function get_all()
	{
		$this->db->select('program.*, skpd.nama_skpd');
		$this->db->from('program');
		$this->db->join('skpd', 'skpd.id = program.skpd_id', 'left');
		$this->db->order_by('program.kode_program', 'ASC');
		return $this->db->get()->result();
	}

	public function get_by_skpd($skpd_id)
	{
		$this->db->select('program.*, skpd.nama_skpd');
		$this->db->from('program');
		$this->db->join('skpd', 'skpd.id = program.skpd_id', 'left');
		$this->db->where('program.skpd_id', $skpd_id);
		$this->db->order_by('program.kode_program', 'ASC');
		return $this->db->get()->result();
	}

	public function get($id)
	{
		$this->db->select('program.*, skpd.nama_skpd');
		$this->db->from('program');
		$this->db->join('skpd', 'skpd.id = program.skpd_id', 'left');
		$this->db->where('program.id', $id);
		return $this->db->get()->row();
	}

	public function create($data)
	{
		return $this->db->insert('program', $data);
	}

	public function update($id, $data)
	{
		$this->db->where('id', $id);
		return $this->db->update('program', $data);
	}

	public function delete($id)
	{
		$this->db->where('id', $id);
		return $this->db->delete('program');
	}

	/**
	 * Get program list dengan filter berdasarkan user yang login
	 * Admin bisa akses semua, user biasa hanya program SKPD mereka
	 */
	public function get_filtered()
	{
		$this->db->select('program.*, skpd.nama_skpd');
		$this->db->from('program');
		$this->db->join('skpd', 'skpd.id = program.skpd_id', 'left');
		
		// Apply filter berdasarkan user
		if (!is_admin_role()) {
			$skpd_id = get_user_skpd_id();
			if ($skpd_id) {
				$this->db->where('program.skpd_id', $skpd_id);
			} else {
				// Jika user tidak punya skpd_id, return empty
				return array();
			}
		}
		
		$this->db->order_by('program.kode_program', 'ASC');
		return $this->db->get()->result();
	}
}
