<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Verifikasi_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	public function get_all()
	{
		$this->db->select('verifikasi.*, subkegiatan.nama_subkegiatan, skpd.nama_skpd');
		$this->db->from('verifikasi');
		$this->db->join('subkegiatan', 'subkegiatan.id = verifikasi.subkegiatan_id');
		$this->db->join('skpd', 'skpd.id = verifikasi.skpd_id');
		$this->db->order_by('verifikasi.created_at', 'DESC');
		return $this->db->get()->result();
	}

	public function get($id)
	{
		$this->db->select('verifikasi.*, subkegiatan.nama_subkegiatan, skpd.nama_skpd');
		$this->db->from('verifikasi');
		$this->db->join('subkegiatan', 'subkegiatan.id = verifikasi.subkegiatan_id');
		$this->db->join('skpd', 'skpd.id = verifikasi.skpd_id');
		$this->db->where('verifikasi.id', $id);
		return $this->db->get()->row();
	}

	public function update($id, $data)
	{
		$this->db->where('id', $id);
		return $this->db->update('verifikasi', $data);
	}
}

