<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pagu_model extends CI_Model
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
		apply_skpd_filter($this->db, 'pagu_anggaran', 'skpd_id', true);
		return $this->db->get('pagu_anggaran')->result();
	}

	public function get($id)
	{
		return $this->db->get_where('pagu_anggaran', array('id' => $id))->row();
	}

	public function create($data)
	{
		// Auto-set skpd_id jika belum ada
		$data = auto_set_skpd_id($data, 'skpd_id', true);
		return $this->db->insert('pagu_anggaran', $data);
	}

	public function update($id, $data)
	{
		$this->db->where('id', $id);
		return $this->db->update('pagu_anggaran', $data);
	}

	public function delete($id)
	{
		$this->db->where('id', $id);
		return $this->db->delete('pagu_anggaran');
	}

	public function get_subkegiatan_list()
	{
		// Load helper dan model
		$this->load->helper('data_filter');
		$this->load->model('perencanaan/Subkegiatan_model', 'subkegiatan_model');
		
		// Gunakan method get_filtered dari Subkegiatan_model
		return $this->subkegiatan_model->get_filtered();
	}
}
