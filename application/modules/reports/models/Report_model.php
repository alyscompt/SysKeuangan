<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model laporan bulanan/tahunan.
 * Pendapatan dan pengeluaran bersumber dari modul expenses (manage): total Biaya Tenaga + Biaya Bahan.
 * Tidak ada entry Pengeluaran Realisasi manual; pengeluaran = total dari project_expenses (labor + material).
 * - Pendapatan = nilai kontrak bersih proyek. Tampil di baris TOTAL.
 * - Pengeluaran = total dari modul Pengeluaran (Biaya Tukang + Biaya Bahan), dari project_expenses.
 * - Total Laba = Pendapatan - Pengeluaran (dari calculations).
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
	
	/**
	 * Rincian pengeluaran per bulan (Biaya Tenaga dari expense_labor by entry_date).
	 * Return array(1=>jumlah_jan, 2=>jumlah_feb, ..., 12=>jumlah_des).
	 */
	public function get_monthly_labor_expenses($project_id, $year)
	{
		$out = array();
		for ($i = 1; $i <= 12; $i++) {
			$out[$i] = 0;
		}
		if (!$this->db->table_exists('expense_labor')) {
			return $out;
		}
		$this->db->select('MONTH(entry_date) AS mn, SUM(total_amount) AS total');
		$this->db->from('expense_labor');
		$this->db->where('project_id', (int) $project_id);
		$this->db->where('YEAR(entry_date)', (int) $year);
		$this->db->where('entry_date IS NOT NULL');
		$this->db->group_by('mn');
		$rows = $this->db->get()->result();
		foreach ($rows as $r) {
			$m = (int) $r->mn;
			if ($m >= 1 && $m <= 12) {
				$out[$m] = (float) $r->total;
			}
		}
		return $out;
	}

	/**
	 * Data grafik: bersumber dari modul Pengeluaran (calculations), satu titik "Total Tahun".
	 */
	public function get_chart_data($project_id, $year)
	{
		$this->load->model('projects/Project_model', 'project_model');
		$calc = $this->project_model->calculate_summary($project_id);
		$income = isset($calc['net_contract']) ? (float) $calc['net_contract'] : 0;
		$expenses = isset($calc['total_expenses']) ? (float) $calc['total_expenses'] : 0;
		$profit = isset($calc['net_profit']) ? (float) $calc['net_profit'] : ($income - $expenses);
		return array(
			'labels' => array('Total ' . (int) $year),
			'income' => array($income),
			'expenses' => array($expenses),
			'profit' => array($profit)
		);
	}
}
