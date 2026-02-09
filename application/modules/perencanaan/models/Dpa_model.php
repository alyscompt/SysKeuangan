<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dpa_model extends CI_Model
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
		apply_skpd_filter($this->db, 'dpa_pd', 'skpd_id', true);
		return $this->db->get('dpa_pd')->result();
	}

	public function get_by_skpd($skpd_id)
	{
		return $this->db->get_where('dpa_pd', array('skpd_id' => $skpd_id))->result();
	}

	public function get($id)
	{
		return $this->db->get_where('dpa_pd', array('id' => $id))->row();
	}

	public function create($data)
	{
		// Auto-set skpd_id jika belum ada
		$data = auto_set_skpd_id($data, 'skpd_id', true);
		return $this->db->insert('dpa_pd', $data);
	}

	public function update($id, $data)
	{
		$this->db->where('id', $id);
		return $this->db->update('dpa_pd', $data);
	}

	public function delete($id)
	{
		$this->db->where('id', $id);
		return $this->db->delete('dpa_pd');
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
