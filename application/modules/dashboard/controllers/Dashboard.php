<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller {

	public function __construct() {
		parent::__construct();
		// MY_Controller already handles login check, no need to check again here
	}

	public function index()
	{
		$this->load->model('master/Skpd_model', 'skpd_model');
		$this->load->model('perencanaan/Program_model', 'program_model');
		$this->load->model('perencanaan/Kegiatan_model', 'kegiatan_model');
		$this->load->model('perencanaan/Subkegiatan_model', 'subkegiatan_model');
		$this->load->model('monitoring/Monitoring_model', 'monitoring_model');
		$this->load->helper('data_filter');
		
		$role = $this->session->userdata('role');
		$skpd_id = $this->session->userdata('skpd_id');
		$is_admin = is_admin_role();
		
		// Get statistics
		if ($is_admin) {
			$data['total_skpd'] = $this->db->from('skpd')->where('is_active', 1)->count_all_results();
			
			// Admin: hitung semua
			$data['total_program'] = $this->db->from('program')->count_all_results();
			$data['total_kegiatan'] = $this->db->from('kegiatan')->count_all_results();
			$data['total_subkegiatan'] = $this->db->from('subkegiatan')->count_all_results();
		} else {
			// Non-admin: hitung berdasarkan SKPD mereka
			if ($skpd_id) {
				// Count Program berdasarkan SKPD
				$data['total_program'] = $this->db->from('program')
					->where('skpd_id', $skpd_id)
					->count_all_results();
				
				// Count Kegiatan berdasarkan SKPD (via program)
				$data['total_kegiatan'] = $this->db->select('kegiatan.id')
					->from('kegiatan')
					->join('program', 'program.id = kegiatan.program_id', 'left')
					->where('program.skpd_id', $skpd_id)
					->count_all_results();
				
				// Count Sub-Kegiatan berdasarkan SKPD (via program)
				$data['total_subkegiatan'] = $this->db->select('subkegiatan.id')
					->from('subkegiatan')
					->join('kegiatan', 'kegiatan.id = subkegiatan.kegiatan_id', 'left')
					->join('program', 'program.id = kegiatan.program_id', 'left')
					->where('program.skpd_id', $skpd_id)
					->count_all_results();
			} else {
				// Jika user tidak punya skpd_id, set ke 0
				$data['total_program'] = 0;
				$data['total_kegiatan'] = 0;
				$data['total_subkegiatan'] = 0;
			}
		}
		
		// Get chart data for current year (monthly realisasi fisik)
		$current_year = date('Y');
		$chart_data = array(
			'labels' => array('Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'),
			'values' => array(0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0)
		);
		
		// Query realisasi fisik per bulan untuk tahun ini
		$this->db->select('MONTH(tanggal_laporan) as bulan, AVG(realisasi_fisik) as avg_realisasi');
		$this->db->from('realisasi_fisik');
		$this->db->where('YEAR(tanggal_laporan)', $current_year);
		$this->db->where('periode', 'bulanan');
		
		// Filter berdasarkan SKPD jika bukan admin
		if (!$is_admin && $skpd_id) {
			$this->db->where('realisasi_fisik.skpd_id', $skpd_id);
		}
		
		$this->db->group_by('MONTH(tanggal_laporan)');
		$chart_query = $this->db->get()->result();
		
		foreach ($chart_query as $row) {
			$month_index = (int)$row->bulan - 1; // Convert to 0-based index
			if ($month_index >= 0 && $month_index < 12) {
				$chart_data['values'][$month_index] = (float)$row->avg_realisasi;
			}
		}
		$data['chart_data'] = $chart_data;
		
		// Get recent activities (latest 5 realisasi fisik entries)
		$this->db->select('realisasi_fisik.*, subkegiatan.nama_subkegiatan, skpd.nama_skpd');
		$this->db->from('realisasi_fisik');
		$this->db->join('subkegiatan', 'subkegiatan.id = realisasi_fisik.subkegiatan_id', 'left');
		$this->db->join('skpd', 'skpd.id = realisasi_fisik.skpd_id', 'left');
		
		// Filter berdasarkan SKPD jika bukan admin
		if (!$is_admin && $skpd_id) {
			$this->db->where('realisasi_fisik.skpd_id', $skpd_id);
		}
		
		$this->db->order_by('realisasi_fisik.tanggal_laporan', 'DESC');
		$this->db->limit(5);
		$data['recent_activities'] = $this->db->get()->result();
		
		$data['page_title'] = 'Dashboard';
		$data['breadcrumb'] = array(
			array('title' => 'Dashboard', 'url' => '')
		);
		$data['content'] = $this->load->view('dashboard/index', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}

	public function member()
	{
		$data['page_title'] = 'Dashboard Member';
		$data['breadcrumb'] = array(
			array('title' => 'Dashboard', 'url' => 'dashboard'),
			array('title' => 'Member', 'url' => '')
		);
		$data['content'] = $this->load->view('dashboard/member', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}
}
