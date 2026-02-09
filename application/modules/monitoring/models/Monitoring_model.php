<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Monitoring_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	public function get_realisasi($skpd_id = NULL, $role = NULL)
	{
		$this->db->select('realisasi_fisik.*, subkegiatan.nama_subkegiatan, skpd.nama_skpd');
		$this->db->from('realisasi_fisik');
		$this->db->join('subkegiatan', 'subkegiatan.id = realisasi_fisik.subkegiatan_id');
		$this->db->join('skpd', 'skpd.id = realisasi_fisik.skpd_id');
		
		if ($role == 'skpd' && $skpd_id) {
			$this->db->where('realisasi_fisik.skpd_id', $skpd_id);
		}
		
		$this->db->order_by('realisasi_fisik.tanggal_input', 'DESC');
		return $this->db->get()->result();
	}

	public function get_subkegiatan_by_skpd($skpd_id)
	{
		$this->db->select('subkegiatan.*, kegiatan.nama_kegiatan, program.nama_program');
		$this->db->from('subkegiatan');
		$this->db->join('kegiatan', 'kegiatan.id = subkegiatan.kegiatan_id');
		$this->db->join('program', 'program.id = kegiatan.program_id');
		$this->db->where('program.skpd_id', $skpd_id);
		return $this->db->get()->result();
	}

	public function get_target_fisik($subkegiatan_id)
	{
		return $this->db->get_where('subkegiatan', array('id' => $subkegiatan_id))->row();
	}

	public function get_pagu_anggaran($subkegiatan_id, $tahun, $periode, $bulan = NULL, $triwulan = NULL)
	{
		$this->db->where('subkegiatan_id', $subkegiatan_id);
		$this->db->where('tahun', $tahun);
		$this->db->where('periode', $periode);
		
		if ($periode == 'bulanan' && $bulan) {
			$this->db->where('bulan', $bulan);
		}
		
		if ($periode == 'triwulanan' && $triwulan) {
			$this->db->where('triwulan', $triwulan);
		}
		
		return $this->db->get('pagu_anggaran')->row();
	}

	public function create_realisasi_fisik($data)
	{
		return $this->db->insert('realisasi_fisik', $data);
	}

	public function create_realisasi_keuangan($data)
	{
		return $this->db->insert('realisasi_keuangan', $data);
	}
}

