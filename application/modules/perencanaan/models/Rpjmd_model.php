<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rpjmd_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->load->helper('data_filter');
	}

	public function get_all()
	{
		// Apply SKPD filter otomatis
		apply_skpd_filter($this->db, 'rpjmd', 'skpd_id', true);
		return $this->db->get('rpjmd')->result();
	}

	public function get($id)
	{
		return $this->db->get_where('rpjmd', array('id' => $id))->row();
	}

	public function create($data)
	{
		// Auto-set skpd_id jika belum ada
		$data = auto_set_skpd_id($data, 'skpd_id', true);
		return $this->db->insert('rpjmd', $data);
	}

	public function update($id, $data)
	{
		$this->db->where('id', $id);
		return $this->db->update('rpjmd', $data);
	}

	public function delete($id)
	{
		$this->db->where('id', $id);
		return $this->db->delete('rpjmd');
	}
}

