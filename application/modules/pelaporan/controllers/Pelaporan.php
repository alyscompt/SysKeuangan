<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelaporan extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		if (!$this->session->userdata('logged_in')) {
			redirect('security/auth', 'refresh');
		}
		$this->load->model('pelaporan/Pelaporan_model', 'pelaporan_model');
		$this->load->model('perencanaan/Subkegiatan_model', 'subkegiatan_model');
		$this->load->model('master/Skpd_model', 'skpd_model');
		$this->load->helper('data_filter');
	}

	public function index()
	{
		$data['page_title'] = 'Pelaporan';
		$data['breadcrumb'] = array(
			array('title' => 'Pelaporan', 'url' => '')
		);
		$data['content'] = $this->load->view('pelaporan/index', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}

	public function bulanan()
	{
		// Load SKPD list untuk admin
		if (is_admin_role()) {
			$data['skpd_list'] = $this->skpd_model->get_all();
		} else {
			$data['skpd_list'] = array();
		}
		
		$data['page_title'] = 'Laporan Bulanan';
		$data['breadcrumb'] = array(
			array('title' => 'Pelaporan', 'url' => 'pelaporan'),
			array('title' => 'Laporan Bulanan', 'url' => '')
		);
		$data['content'] = $this->load->view('pelaporan/bulanan', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}

	public function triwulanan()
	{
		// Load SKPD list untuk admin
		if (is_admin_role()) {
			$data['skpd_list'] = $this->skpd_model->get_all();
		} else {
			$data['skpd_list'] = array();
		}
		
		$data['page_title'] = 'Laporan Triwulanan';
		$data['breadcrumb'] = array(
			array('title' => 'Pelaporan', 'url' => 'pelaporan'),
			array('title' => 'Laporan Triwulanan', 'url' => '')
		);
		$data['content'] = $this->load->view('pelaporan/triwulanan', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}

	public function tahunan()
	{
		// Load SKPD list untuk admin
		if (is_admin_role()) {
			$data['skpd_list'] = $this->skpd_model->get_all();
		} else {
			$data['skpd_list'] = array();
		}
		
		$data['page_title'] = 'Laporan Tahunan';
		$data['breadcrumb'] = array(
			array('title' => 'Pelaporan', 'url' => 'pelaporan'),
			array('title' => 'Laporan Tahunan', 'url' => '')
		);
		$data['content'] = $this->load->view('pelaporan/tahunan', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}

	public function lima_tahunan()
	{
		// Load SKPD list untuk admin
		if (is_admin_role()) {
			$data['skpd_list'] = $this->skpd_model->get_all();
		} else {
			$data['skpd_list'] = array();
		}
		
		$data['page_title'] = 'Laporan 5 Tahunan';
		$data['breadcrumb'] = array(
			array('title' => 'Pelaporan', 'url' => 'pelaporan'),
			array('title' => 'Laporan 5 Tahunan', 'url' => '')
		);
		$data['content'] = $this->load->view('pelaporan/lima_tahunan', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}

	public function generate_bulanan()
	{
		$tahun = $this->input->post('tahun');
		$bulan = $this->input->post('bulan');
		$format = $this->input->post('format') ? $this->input->post('format') : 'pdf';
		$skpd_id = $this->input->post('skpd_id');

		if (empty($tahun) || empty($bulan)) {
			$this->session->set_flashdata('error', 'Tahun dan Bulan harus diisi');
			redirect('pelaporan/bulanan');
			return;
		}

		// Jika bukan admin, gunakan skpd_id dari session
		if (!is_admin_role()) {
			$skpd_id = get_user_skpd_id();
		}

		$data = $this->pelaporan_model->get_report_bulanan($tahun, $bulan, $skpd_id);
		
		if ($format == 'pdf') {
			$this->generate_pdf($data, 'bulanan', $tahun, $bulan);
		} else {
			$this->generate_excel($data, 'bulanan', $tahun, $bulan);
		}
	}

	public function generate_triwulanan()
	{
		$tahun = $this->input->post('tahun');
		$triwulan = $this->input->post('triwulan');
		$format = $this->input->post('format') ? $this->input->post('format') : 'pdf';
		$skpd_id = $this->input->post('skpd_id');

		if (empty($tahun) || empty($triwulan)) {
			$this->session->set_flashdata('error', 'Tahun dan Triwulan harus diisi');
			redirect('pelaporan/triwulanan');
			return;
		}

		// Jika bukan admin, gunakan skpd_id dari session
		if (!is_admin_role()) {
			$skpd_id = get_user_skpd_id();
		}

		$data = $this->pelaporan_model->get_report_triwulanan($tahun, $triwulan, $skpd_id);
		
		if ($format == 'pdf') {
			$this->generate_pdf($data, 'triwulanan', $tahun, NULL, $triwulan);
		} else {
			$this->generate_excel($data, 'triwulanan', $tahun, NULL, $triwulan);
		}
	}

	public function generate_tahunan()
	{
		$tahun = $this->input->post('tahun');
		$format = $this->input->post('format') ? $this->input->post('format') : 'pdf';
		$skpd_id = $this->input->post('skpd_id');

		if (empty($tahun)) {
			$this->session->set_flashdata('error', 'Tahun harus diisi');
			redirect('pelaporan/tahunan');
			return;
		}

		// Jika bukan admin, gunakan skpd_id dari session
		if (!is_admin_role()) {
			$skpd_id = get_user_skpd_id();
		}

		$data = $this->pelaporan_model->get_report_tahunan($tahun, $skpd_id);
		
		if ($format == 'pdf') {
			$this->generate_pdf($data, 'tahunan', $tahun);
		} else {
			$this->generate_excel($data, 'tahunan', $tahun);
		}
	}

	public function generate_lima_tahunan()
	{
		$tahun_awal = $this->input->post('tahun_awal');
		$format = $this->input->post('format') ? $this->input->post('format') : 'pdf';
		$skpd_id = $this->input->post('skpd_id');

		if (empty($tahun_awal)) {
			$this->session->set_flashdata('error', 'Tahun Awal harus diisi');
			redirect('pelaporan/lima_tahunan');
			return;
		}

		// Jika bukan admin, gunakan skpd_id dari session
		if (!is_admin_role()) {
			$skpd_id = get_user_skpd_id();
		}

		$data = $this->pelaporan_model->get_report_lima_tahunan($tahun_awal, $skpd_id);
		
		if ($format == 'pdf') {
			$this->generate_pdf($data, 'lima_tahunan', $tahun_awal);
		} else {
			$this->generate_excel($data, 'lima_tahunan', $tahun_awal);
		}
	}

	private function generate_pdf($data, $jenis, $tahun, $bulan = NULL, $triwulan = NULL)
	{
		// Load data untuk view PDF
		$view_data = array(
			'data' => $data,
			'jenis' => $jenis,
			'tahun' => $tahun,
			'bulan' => $bulan,
			'triwulan' => $triwulan
		);

		// Untuk sementara, tampilkan data dalam view HTML
		// Nanti bisa diintegrasikan dengan library PDF seperti DomPDF atau TCPDF
		$data['page_title'] = 'Laporan ' . ucfirst($jenis);
		$data['breadcrumb'] = array(
			array('title' => 'Pelaporan', 'url' => 'pelaporan'),
			array('title' => 'Laporan ' . ucfirst($jenis), 'url' => '')
		);
		$data['content'] = $this->load->view('pelaporan/view_report', $view_data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}

	private function generate_excel($data, $jenis, $tahun, $bulan = NULL, $triwulan = NULL)
	{
		// Load library PHPExcel atau PhpSpreadsheet
		// Untuk sementara, redirect dengan pesan
		$this->session->set_flashdata('info', 'Fitur export Excel sedang dalam pengembangan');
		redirect('pelaporan');
	}
}
