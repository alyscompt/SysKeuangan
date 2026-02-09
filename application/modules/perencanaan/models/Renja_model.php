<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Renja_model extends CI_Model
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
		apply_skpd_filter($this->db, 'renja_pd', 'skpd_id', true);
		return $this->db->get('renja_pd')->result();
	}

	public function get_by_skpd($skpd_id)
	{
		return $this->db->get_where('renja_pd', array('skpd_id' => $skpd_id))->result();
	}

	public function get($id)
	{
		return $this->db->get_where('renja_pd', array('id' => $id))->row();
	}

	public function create($data)
	{
		// Auto-set skpd_id jika belum ada
		$data = auto_set_skpd_id($data, 'skpd_id', true);
		return $this->db->insert('renja_pd', $data);
	}

	public function update($id, $data)
	{
		$this->db->where('id', $id);
		return $this->db->update('renja_pd', $data);
	}

	public function delete($id)
	{
		$this->db->where('id', $id);
		return $this->db->delete('renja_pd');
	}

	public function get_subkegiatan_list($skpd_id = null, $role = null)
	{
		// Load helper dan model
		$this->load->helper('data_filter');
		$this->load->model('perencanaan/Subkegiatan_model', 'subkegiatan_model');
		
		// Gunakan method get_filtered dari Subkegiatan_model
		return $this->subkegiatan_model->get_filtered();
	}
}
