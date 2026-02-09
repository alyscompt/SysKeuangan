<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Skpd_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->load->helper('data_filter');
	}

	public function get_all()
	{
		$this->db->where('is_active', 1);
		$this->db->order_by('nama_skpd', 'ASC');
		return $this->db->get('skpd')->result();
	}

	/**
	 * Get SKPD list dengan filter berdasarkan user yang login
	 * Admin bisa akses semua, user biasa hanya SKPD mereka
	 */
	public function get_filtered()
	{
		$this->db->where('is_active', 1);
		
		// Apply filter berdasarkan user
		if (!is_admin_role()) {
			$skpd_id = get_user_skpd_id();
			if ($skpd_id) {
				$this->db->where('id', $skpd_id);
			} else {
				// Jika user tidak punya skpd_id, return empty
				return array();
			}
		}
		
		$this->db->order_by('nama_skpd', 'ASC');
		return $this->db->get('skpd')->result();
	}

	public function get($id)
	{
		return $this->db->get_where('skpd', array('id' => $id))->row();
	}

	public function create($data)
	{
		return $this->db->insert('skpd', $data);
	}

	public function update($id, $data)
	{
		$this->db->where('id', $id);
		return $this->db->update('skpd', $data);
	}

	public function delete($id)
	{
		$this->db->where('id', $id);
		return $this->db->delete('skpd');
	}
}

