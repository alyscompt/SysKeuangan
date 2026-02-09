<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelaporan_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->load->model('perencanaan/Subkegiatan_model', 'subkegiatan_model');
		$this->load->model('master/Skpd_model', 'skpd_model');
		$this->load->helper('data_filter');
	}

	public function get_report_data($jenis, $tahun, $bulan = NULL, $triwulan = NULL)
	{
		// Get data based on jenis laporan
		$data = array();
		
		switch ($jenis) {
			case 'bulanan':
				return $this->get_report_bulanan($tahun, $bulan);
			case 'triwulanan':
				return $this->get_report_triwulanan($tahun, $triwulan);
			case 'tahunan':
				return $this->get_report_tahunan($tahun);
			case 'lima_tahunan':
				return $this->get_report_lima_tahunan($tahun);
			default:
				return $data;
		}
	}

	public function get_report_bulanan($tahun, $bulan, $skpd_id = NULL)
	{
		$data = array(
			'tahun' => $tahun,
			'bulan' => $bulan,
			'bulan_nama' => $this->get_nama_bulan($bulan),
			'subkegiatan' => array()
		);

		// Ambil data subkegiatan berdasarkan tahun dan bulan
		$this->db->select('subkegiatan.*, kegiatan.kode_kegiatan, kegiatan.nama_kegiatan, program.kode_program, program.nama_program, program.skpd_id, skpd.nama_skpd');
		$this->db->from('subkegiatan');
		$this->db->join('kegiatan', 'kegiatan.id = subkegiatan.kegiatan_id', 'left');
		$this->db->join('program', 'program.id = kegiatan.program_id', 'left');
		$this->db->join('skpd', 'skpd.id = program.skpd_id', 'left');
		
		// Filter berdasarkan SKPD
		if ($skpd_id) {
			$this->db->where('program.skpd_id', $skpd_id);
		} elseif (!is_admin_role()) {
			// Jika bukan admin dan tidak ada skpd_id, filter berdasarkan user
			$user_skpd_id = get_user_skpd_id();
			if ($user_skpd_id) {
				$this->db->where('program.skpd_id', $user_skpd_id);
			} else {
				// Jika user tidak punya skpd_id, return empty
				$data['subkegiatan'] = array();
				return $data;
			}
		}
		
		$this->db->order_by('skpd.nama_skpd', 'ASC');
		$this->db->order_by('program.nama_program', 'ASC');
		$this->db->order_by('kegiatan.nama_kegiatan', 'ASC');
		
		$data['subkegiatan'] = $this->db->get()->result();

		return $data;
	}

	public function get_report_triwulanan($tahun, $triwulan, $skpd_id = NULL)
	{
		$data = array(
			'tahun' => $tahun,
			'triwulan' => $triwulan,
			'triwulan_nama' => 'Triwulan ' . $triwulan,
			'subkegiatan' => array()
		);

		// Ambil data subkegiatan berdasarkan tahun dan triwulan
		$this->db->select('subkegiatan.*, kegiatan.kode_kegiatan, kegiatan.nama_kegiatan, program.kode_program, program.nama_program, program.skpd_id, skpd.nama_skpd');
		$this->db->from('subkegiatan');
		$this->db->join('kegiatan', 'kegiatan.id = subkegiatan.kegiatan_id', 'left');
		$this->db->join('program', 'program.id = kegiatan.program_id', 'left');
		$this->db->join('skpd', 'skpd.id = program.skpd_id', 'left');
		
		// Filter berdasarkan SKPD
		if ($skpd_id) {
			$this->db->where('program.skpd_id', $skpd_id);
		} elseif (!is_admin_role()) {
			// Jika bukan admin dan tidak ada skpd_id, filter berdasarkan user
			$user_skpd_id = get_user_skpd_id();
			if ($user_skpd_id) {
				$this->db->where('program.skpd_id', $user_skpd_id);
			} else {
				// Jika user tidak punya skpd_id, return empty
				$data['subkegiatan'] = array();
				return $data;
			}
		}
		
		$this->db->order_by('skpd.nama_skpd', 'ASC');
		$this->db->order_by('program.nama_program', 'ASC');
		$this->db->order_by('kegiatan.nama_kegiatan', 'ASC');
		
		$data['subkegiatan'] = $this->db->get()->result();

		return $data;
	}

	public function get_report_tahunan($tahun, $skpd_id = NULL)
	{
		$data = array(
			'tahun' => $tahun,
			'subkegiatan' => array()
		);

		// Ambil data subkegiatan berdasarkan tahun
		$this->db->select('subkegiatan.*, kegiatan.kode_kegiatan, kegiatan.nama_kegiatan, program.kode_program, program.nama_program, program.skpd_id, skpd.nama_skpd');
		$this->db->from('subkegiatan');
		$this->db->join('kegiatan', 'kegiatan.id = subkegiatan.kegiatan_id', 'left');
		$this->db->join('program', 'program.id = kegiatan.program_id', 'left');
		$this->db->join('skpd', 'skpd.id = program.skpd_id', 'left');
		
		// Filter berdasarkan SKPD
		if ($skpd_id) {
			$this->db->where('program.skpd_id', $skpd_id);
		} elseif (!is_admin_role()) {
			// Jika bukan admin dan tidak ada skpd_id, filter berdasarkan user
			$user_skpd_id = get_user_skpd_id();
			if ($user_skpd_id) {
				$this->db->where('program.skpd_id', $user_skpd_id);
			} else {
				// Jika user tidak punya skpd_id, return empty
				$data['subkegiatan'] = array();
				return $data;
			}
		}
		
		$this->db->order_by('skpd.nama_skpd', 'ASC');
		$this->db->order_by('program.nama_program', 'ASC');
		$this->db->order_by('kegiatan.nama_kegiatan', 'ASC');
		
		$data['subkegiatan'] = $this->db->get()->result();

		return $data;
	}

	public function get_report_lima_tahunan($tahun_awal, $skpd_id = NULL)
	{
		$tahun_akhir = $tahun_awal + 4;
		
		$data = array(
			'tahun_awal' => $tahun_awal,
			'tahun_akhir' => $tahun_akhir,
			'periode' => $tahun_awal . ' - ' . $tahun_akhir,
			'subkegiatan' => array()
		);

		// Ambil data subkegiatan untuk periode 5 tahun
		$this->db->select('subkegiatan.*, kegiatan.kode_kegiatan, kegiatan.nama_kegiatan, program.kode_program, program.nama_program, program.skpd_id, skpd.nama_skpd');
		$this->db->from('subkegiatan');
		$this->db->join('kegiatan', 'kegiatan.id = subkegiatan.kegiatan_id', 'left');
		$this->db->join('program', 'program.id = kegiatan.program_id', 'left');
		$this->db->join('skpd', 'skpd.id = program.skpd_id', 'left');
		
		// Filter berdasarkan SKPD
		if ($skpd_id) {
			$this->db->where('program.skpd_id', $skpd_id);
		} elseif (!is_admin_role()) {
			// Jika bukan admin dan tidak ada skpd_id, filter berdasarkan user
			$user_skpd_id = get_user_skpd_id();
			if ($user_skpd_id) {
				$this->db->where('program.skpd_id', $user_skpd_id);
			} else {
				// Jika user tidak punya skpd_id, return empty
				$data['subkegiatan'] = array();
				return $data;
			}
		}
		
		$this->db->order_by('skpd.nama_skpd', 'ASC');
		$this->db->order_by('program.nama_program', 'ASC');
		$this->db->order_by('kegiatan.nama_kegiatan', 'ASC');
		
		$data['subkegiatan'] = $this->db->get()->result();

		return $data;
	}

	private function get_nama_bulan($bulan)
	{
		$bulan_arr = array(
			1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
			5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
			9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
		);
		return isset($bulan_arr[$bulan]) ? $bulan_arr[$bulan] : '';
	}
}

