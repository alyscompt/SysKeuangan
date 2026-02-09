<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model laporan bulanan/tahunan.
 * Catatan semantik:
 * - Pendapatan = nilai kontrak bersih proyek (satu nilai). Tampil hanya di baris TOTAL, per bulan "—".
 * - Pengeluaran Estimasi = total estimasi proyek (dari project_expenses). Satu nilai, tampil di TOTAL saja.
 * - Pengeluaran Realisasi = per bulan (input laporan). Total = jumlah per bulan.
 * - Fee Management = total fee proyek (dari project_fees). Satu nilai, tampil di TOTAL saja.
 * - Total Laba = Pendapatan - Total Pengeluaran Realisasi.
 */
class Report_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}
	
	public function get_monthly_reports($project_id, $year)
	{
		return $this->db->where('project_id', $project_id)
			->where('report_year', $year)
			->order_by('report_month', 'ASC')
			->get('monthly_reports')
			->result();
	}
	
	public function get_annual_summary($project_id, $year)
	{
		$reports = $this->get_monthly_reports($project_id, $year);
		$months = array('Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec');
		$data = array();
		
		foreach ($months as $index => $month) {
			$month_num = $index + 1;
			$report = null;
			
			foreach ($reports as $r) {
				if ($r->report_month == $month_num) {
					$report = $r;
					break;
				}
			}
			
			$data[] = array(
				'month' => $month,
				'month_num' => $month_num,
				'report' => $report
			);
		}
		
		return $data;
	}
	
	public function get_chart_data($project_id, $year)
	{
		$data = array();
		$data['labels'] = array();
		$data['income'] = array();
		$data['expenses'] = array();
		$data['profit'] = array();
		
		$months = array('Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec');
		
		foreach ($months as $index => $month) {
			$month_num = $index + 1;
			$data['labels'][] = $month;
			
			$report = $this->db->get_where('monthly_reports', array(
				'project_id' => $project_id,
				'report_year' => $year,
				'report_month' => $month_num
			))->row();
			
			$data['income'][] = floatval($report ? $report->net_contract_value : 0);
			$data['expenses'][] = floatval($report ? $report->actual_expenses : 0);
			$data['profit'][] = floatval($report ? $report->net_profit : 0);
		}
		
		return $data;
	}
}
