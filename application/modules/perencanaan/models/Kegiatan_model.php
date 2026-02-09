<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kegiatan_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->load->helper('data_filter');
	}

	public function get_all()
	{
		$this->db->select('kegiatan.*, program.kode_program, program.nama_program, program.skpd_id, skpd.nama_skpd');
		$this->db->from('kegiatan');
		$this->db->join('program', 'program.id = kegiatan.program_id', 'left');
		$this->db->join('skpd', 'skpd.id = program.skpd_id', 'left');
		$this->db->order_by('kegiatan.kode_kegiatan', 'ASC');
		return $this->db->get()->result();
	}

	public function get_by_skpd($skpd_id)
	{
		$this->db->select('kegiatan.*, program.kode_program, program.nama_program, program.skpd_id, skpd.nama_skpd');
		$this->db->from('kegiatan');
		$this->db->join('program', 'program.id = kegiatan.program_id', 'left');
		$this->db->join('skpd', 'skpd.id = program.skpd_id', 'left');
		$this->db->where('program.skpd_id', $skpd_id);
		$this->db->order_by('kegiatan.kode_kegiatan', 'ASC');
		return $this->db->get()->result();
	}

	public function get_by_program($program_id)
	{
		$this->db->select('kegiatan.*, program.kode_program, program.nama_program');
		$this->db->from('kegiatan');
		$this->db->join('program', 'program.id = kegiatan.program_id', 'left');
		$this->db->where('kegiatan.program_id', $program_id);
		$this->db->order_by('kegiatan.kode_kegiatan', 'ASC');
		return $this->db->get()->result();
	}

	public function get($id)
	{
		$this->db->select('kegiatan.*, program.kode_program, program.nama_program, program.skpd_id, skpd.nama_skpd');
		$this->db->from('kegiatan');
		$this->db->join('program', 'program.id = kegiatan.program_id', 'left');
		$this->db->join('skpd', 'skpd.id = program.skpd_id', 'left');
		$this->db->where('kegiatan.id', $id);
		return $this->db->get()->row();
	}

	public function create($data)
	{
		return $this->db->insert('kegiatan', $data);
	}

	public function update($id, $data)
	{
		$this->db->where('id', $id);
		return $this->db->update('kegiatan', $data);
	}

	public function delete($id)
	{
		$this->db->where('id', $id);
		return $this->db->delete('kegiatan');
	}

	public function get_program_list($skpd_id = null, $role = null)
	{
		if ($skpd_id && $role != 'admin' && $role != 'bappeda') {
			$this->db->where('skpd_id', $skpd_id);
		}
		$this->db->order_by('kode_program', 'ASC');
		return $this->db->get('program')->result();
	}

	/**
	 * Get kegiatan list dengan filter berdasarkan user yang login
	 * Admin bisa akses semua, user biasa hanya kegiatan SKPD mereka
	 */
	public function get_filtered()
	{
		$this->db->select('kegiatan.*, program.kode_program, program.nama_program, program.skpd_id, skpd.nama_skpd');
		$this->db->from('kegiatan');
		$this->db->join('program', 'program.id = kegiatan.program_id', 'left');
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
		
		$this->db->order_by('kegiatan.kode_kegiatan', 'ASC');
		return $this->db->get()->result();
	}
}
