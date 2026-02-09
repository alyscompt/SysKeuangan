<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rekomendasi_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	public function get_all()
	{
		$this->db->select('rekomendasi.*, skpd.nama_skpd, subkegiatan.nama_subkegiatan');
		$this->db->from('rekomendasi');
		$this->db->join('skpd', 'skpd.id = rekomendasi.skpd_id', 'left');
		$this->db->join('subkegiatan', 'subkegiatan.id = rekomendasi.subkegiatan_id', 'left');
		$this->db->order_by('rekomendasi.created_at', 'DESC');
		return $this->db->get()->result();
	}

	public function create($data)
	{
		return $this->db->insert('rekomendasi', $data);
	}

	public function get_by_id($id)
	{
		$this->db->select('rekomendasi.*, skpd.nama_skpd, subkegiatan.nama_subkegiatan');
		$this->db->from('rekomendasi');
		$this->db->join('skpd', 'skpd.id = rekomendasi.skpd_id', 'left');
		$this->db->join('subkegiatan', 'subkegiatan.id = rekomendasi.subkegiatan_id', 'left');
		$this->db->where('rekomendasi.id', $id);
		return $this->db->get()->row();
	}
}

