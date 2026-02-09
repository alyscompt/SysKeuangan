<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Evaluasi_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	public function get_all()
	{
		$this->db->select('evaluasi_kinerja.*, skpd.nama_skpd, subkegiatan.nama_subkegiatan');
		$this->db->from('evaluasi_kinerja');
		$this->db->join('skpd', 'skpd.id = evaluasi_kinerja.skpd_id');
		$this->db->join('subkegiatan', 'subkegiatan.id = evaluasi_kinerja.subkegiatan_id');
		$this->db->order_by('evaluasi_kinerja.created_at', 'DESC');
		return $this->db->get()->result();
	}

	public function calculate_evaluasi($skpd_id, $tahun, $periode, $bulan = NULL, $triwulan = NULL)
	{
		// Get all subkegiatan for this SKPD
		$this->db->select('subkegiatan.*, kegiatan.id as kegiatan_id, program.id as program_id');
		$this->db->from('subkegiatan');
		$this->db->join('kegiatan', 'kegiatan.id = subkegiatan.kegiatan_id');
		$this->db->join('program', 'program.id = kegiatan.program_id');
		$this->db->where('program.skpd_id', $skpd_id);
		$subkegiatan_list = $this->db->get()->result();

		foreach ($subkegiatan_list as $sub) {
			// Get realisasi
			$this->db->where('subkegiatan_id', $sub->id);
			$this->db->where('tahun', $tahun);
			$this->db->where('periode', $periode);
			if ($periode == 'bulanan' && $bulan) {
				$this->db->where('bulan', $bulan);
			}
			if ($periode == 'triwulanan' && $triwulan) {
				$this->db->where('triwulan', $triwulan);
			}
			$realisasi_fisik = $this->db->get('realisasi_fisik')->row();
			$realisasi_keuangan = $this->db->get('realisasi_keuangan')->row();

			// Calculate status (5 warna)
			$capaian = ($realisasi_fisik ? $realisasi_fisik->capaian_fisik : 0);
			$status = 'biru';
			if ($capaian >= 100) $status = 'hijau';
			elseif ($capaian >= 80) $status = 'kuning';
			elseif ($capaian >= 60) $status = 'orange';
			elseif ($capaian > 0) $status = 'merah';

			$data = array(
				'tahun' => $tahun,
				'skpd_id' => $skpd_id,
				'subkegiatan_id' => $sub->id,
				'program_id' => $sub->program_id,
				'kegiatan_id' => $sub->kegiatan_id,
				'periode' => $periode,
				'bulan' => $bulan,
				'triwulan' => $triwulan,
				'capaian_fisik' => $realisasi_fisik ? $realisasi_fisik->capaian_fisik : 0,
				'capaian_keuangan' => $realisasi_keuangan ? $realisasi_keuangan->capaian_keuangan : 0,
				'status_kinerja' => $status,
				'evaluated_by' => $this->session->userdata('user_id')
			);

			// Check if exists
			$this->db->where('tahun', $tahun);
			$this->db->where('skpd_id', $skpd_id);
			$this->db->where('subkegiatan_id', $sub->id);
			$this->db->where('periode', $periode);
			$exist = $this->db->get('evaluasi_kinerja')->row();

			if ($exist) {
				$this->db->where('id', $exist->id);
				$this->db->update('evaluasi_kinerja', $data);
			} else {
				$this->db->insert('evaluasi_kinerja', $data);
			}
		}

		return TRUE;
	}
}

