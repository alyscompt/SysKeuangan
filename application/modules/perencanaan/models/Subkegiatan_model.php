<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Subkegiatan_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->load->helper('data_filter');
	}

	public function get_all()
	{
		$this->db->select('subkegiatan.*, kegiatan.kode_kegiatan, kegiatan.nama_kegiatan, program.kode_program, program.nama_program, program.skpd_id, skpd.nama_skpd');
		$this->db->from('subkegiatan');
		$this->db->join('kegiatan', 'kegiatan.id = subkegiatan.kegiatan_id', 'left');
		$this->db->join('program', 'program.id = kegiatan.program_id', 'left');
		$this->db->join('skpd', 'skpd.id = program.skpd_id', 'left');
		$this->db->order_by('subkegiatan.kode_subkegiatan', 'ASC');
		return $this->db->get()->result();
	}

	public function get_by_skpd($skpd_id)
	{
		$this->db->select('subkegiatan.*, kegiatan.kode_kegiatan, kegiatan.nama_kegiatan, program.kode_program, program.nama_program, program.skpd_id, skpd.nama_skpd');
		$this->db->from('subkegiatan');
		$this->db->join('kegiatan', 'kegiatan.id = subkegiatan.kegiatan_id', 'left');
		$this->db->join('program', 'program.id = kegiatan.program_id', 'left');
		$this->db->join('skpd', 'skpd.id = program.skpd_id', 'left');
		$this->db->where('program.skpd_id', $skpd_id);
		$this->db->order_by('subkegiatan.kode_subkegiatan', 'ASC');
		return $this->db->get()->result();
	}

	public function get_by_kegiatan($kegiatan_id)
	{
		$this->db->select('subkegiatan.*, kegiatan.kode_kegiatan, kegiatan.nama_kegiatan');
		$this->db->from('subkegiatan');
		$this->db->join('kegiatan', 'kegiatan.id = subkegiatan.kegiatan_id', 'left');
		$this->db->where('subkegiatan.kegiatan_id', $kegiatan_id);
		$this->db->order_by('subkegiatan.kode_subkegiatan', 'ASC');
		return $this->db->get()->result();
	}

	public function get($id)
	{
		$this->db->select('subkegiatan.*, kegiatan.kode_kegiatan, kegiatan.nama_kegiatan, kegiatan.program_id, program.kode_program, program.nama_program, program.skpd_id, skpd.nama_skpd');
		$this->db->from('subkegiatan');
		$this->db->join('kegiatan', 'kegiatan.id = subkegiatan.kegiatan_id', 'left');
		$this->db->join('program', 'program.id = kegiatan.program_id', 'left');
		$this->db->join('skpd', 'skpd.id = program.skpd_id', 'left');
		$this->db->where('subkegiatan.id', $id);
		return $this->db->get()->row();
	}

	public function create($data)
	{
		return $this->db->insert('subkegiatan', $data);
	}

	public function update($id, $data)
	{
		$this->db->where('id', $id);
		return $this->db->update('subkegiatan', $data);
	}

	public function delete($id)
	{
		$this->db->where('id', $id);
		return $this->db->delete('subkegiatan');
	}

	public function get_kegiatan_list($skpd_id = null, $role = null)
	{
		$this->db->select('kegiatan.*, program.kode_program, program.nama_program, program.skpd_id');
		$this->db->from('kegiatan');
		$this->db->join('program', 'program.id = kegiatan.program_id', 'left');
		if ($skpd_id && $role != 'admin' && $role != 'bappeda') {
			$this->db->where('program.skpd_id', $skpd_id);
		}
		$this->db->order_by('kegiatan.kode_kegiatan', 'ASC');
		return $this->db->get()->result();
	}

	/**
	 * Get subkegiatan list dengan filter berdasarkan user yang login
	 * Admin bisa akses semua, user biasa hanya subkegiatan SKPD mereka
	 */
	public function get_filtered()
	{
		$this->db->select('subkegiatan.*, kegiatan.kode_kegiatan, kegiatan.nama_kegiatan, program.kode_program, program.nama_program, program.skpd_id, skpd.nama_skpd');
		$this->db->from('subkegiatan');
		$this->db->join('kegiatan', 'kegiatan.id = subkegiatan.kegiatan_id', 'left');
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
		
		$this->db->order_by('subkegiatan.kode_subkegiatan', 'ASC');
		return $this->db->get()->result();
	}
}
