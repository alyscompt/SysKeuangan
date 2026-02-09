<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Monitoring extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		if (!$this->session->userdata('logged_in')) {
			redirect('auth/login');
		}
		$this->load->model('monitoring/Monitoring_model', 'monitoring_model');
	}

	public function index()
	{
		$skpd_id = $this->session->userdata('skpd_id');
		$role = $this->session->userdata('role');

		$data['realisasi_list'] = $this->monitoring_model->get_realisasi($skpd_id, $role);
		$data['page_title'] = 'Monitoring Realisasi';
		$data['breadcrumb'] = array(
			array('title' => 'Monitoring', 'url' => '')
		);
		$data['content'] = $this->load->view('monitoring/index', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}

	public function realisasi_fisik()
	{
		$skpd_id = $this->session->userdata('skpd_id');
		
		if ($this->input->post()) {
			$data = array(
				'tahun' => $this->input->post('tahun'),
				'subkegiatan_id' => $this->input->post('subkegiatan_id'),
				'skpd_id' => $skpd_id,
				'bulan' => $this->input->post('bulan'),
				'triwulan' => $this->input->post('triwulan'),
				'periode' => $this->input->post('periode'),
				'realisasi_fisik' => $this->input->post('realisasi_fisik'),
				'tanggal_laporan' => $this->input->post('tanggal_laporan'),
				'status' => 'draft',
				'created_by' => $this->session->userdata('user_id')
			);

			// Calculate capaian
			$target = $this->monitoring_model->get_target_fisik($data['subkegiatan_id']);
			if ($target && $target->target_subkegiatan > 0) {
				if ($target->jenis_indikator == 'negatif') {
					$capaian = (($target->target_subkegiatan - ($data['realisasi_fisik'] - $target->target_subkegiatan) * $target->target_subkegiatan) / $target->target_subkegiatan) * 100;
				} else {
					$capaian = ($data['realisasi_fisik'] / $target->target_subkegiatan) * 100;
				}
				$data['capaian_fisik'] = $capaian;
			}

			if ($this->monitoring_model->create_realisasi_fisik($data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'Realisasi fisik berhasil disimpan', 'redirect' => site_url('monitoring')));
				} else {
					$this->session->set_flashdata('success', 'Realisasi fisik berhasil disimpan');
					redirect('monitoring');
				}
			}
		} else {
			$data['subkegiatan_list'] = $this->monitoring_model->get_subkegiatan_by_skpd($skpd_id);
			$data['page_title'] = 'Input Realisasi Fisik';
			$data['breadcrumb'] = array(
				array('title' => 'Monitoring', 'url' => 'monitoring'),
				array('title' => 'Realisasi Fisik', 'url' => '')
			);
			$data['content'] = $this->load->view('monitoring/realisasi_fisik', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function realisasi_keuangan()
	{
		$skpd_id = $this->session->userdata('skpd_id');
		
		if ($this->input->post()) {
			$data = array(
				'tahun' => $this->input->post('tahun'),
				'subkegiatan_id' => $this->input->post('subkegiatan_id'),
				'skpd_id' => $skpd_id,
				'bulan' => $this->input->post('bulan'),
				'triwulan' => $this->input->post('triwulan'),
				'periode' => $this->input->post('periode'),
				'realisasi_keuangan' => $this->input->post('realisasi_keuangan'),
				'sumber_data' => $this->input->post('sumber_data'),
				'tanggal_laporan' => $this->input->post('tanggal_laporan'),
				'status' => 'draft',
				'created_by' => $this->session->userdata('user_id')
			);

			// Calculate capaian
			$pagu = $this->monitoring_model->get_pagu_anggaran($data['subkegiatan_id'], $data['tahun'], $data['periode'], $data['bulan'], $data['triwulan']);
			if ($pagu && $pagu->pagu_anggaran > 0) {
				$data['capaian_keuangan'] = ($data['realisasi_keuangan'] / $pagu->pagu_anggaran) * 100;
			}

			if ($this->monitoring_model->create_realisasi_keuangan($data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'Realisasi keuangan berhasil disimpan', 'redirect' => site_url('monitoring')));
				} else {
					$this->session->set_flashdata('success', 'Realisasi keuangan berhasil disimpan');
					redirect('monitoring');
				}
			}
		} else {
			$data['subkegiatan_list'] = $this->monitoring_model->get_subkegiatan_by_skpd($skpd_id);
			$data['page_title'] = 'Input Realisasi Keuangan';
			$data['breadcrumb'] = array(
				array('title' => 'Monitoring', 'url' => 'monitoring'),
				array('title' => 'Realisasi Keuangan', 'url' => '')
			);
			$data['content'] = $this->load->view('monitoring/realisasi_keuangan', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}
}

