<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		// Pastikan sudah login saat akses module reports
		if (!$this->is_logged_in()) {
			redirect(site_url('security/auth'));
			exit;
		}
		$this->load->model('reports/Report_model', 'report_model');
		$this->load->model('projects/Project_model', 'project_model');
	}
	
	public function index()
	{
		$this->data['title'] = 'Laporan';
		$this->data['projects'] = $this->project_model->get_all();
		$data = $this->data;
		$data['page_title'] = 'Laporan';
		$data['breadcrumb'] = array(array('title' => 'Laporan', 'url' => ''));
		$data['content'] = $this->load->view('reports/index', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}
	
	public function monthly($project_id)
	{
		$project = $this->project_model->get_by_id($project_id);
		if (!$project) {
			show_404();
		}
		
		$this->data['title'] = 'Laporan Bulanan: ' . $project->project_name;
		$this->data['project'] = $project;
		$this->data['year'] = $this->input->get('year') ?: date('Y');
		$this->data['monthly_reports'] = $this->report_model->get_monthly_reports($project_id, $this->data['year']);
		$this->data['calculations'] = $this->project_model->calculate_summary($project_id);
		// Rincian pengeluaran: Biaya Tenaga + Biaya Bahan dari project_expenses
		$expenses = $this->project_model->get_expenses($project_id);
		$labor_total = 0;
		$material_total = 0;
		foreach ($expenses as $e) {
			if (isset($e->expense_type)) {
				if ($e->expense_type === 'labor') $labor_total += (float) $e->total_amount;
				if ($e->expense_type === 'material') $material_total += (float) $e->total_amount;
			}
		}
		$this->data['expense_rincian'] = array('labor' => $labor_total, 'material' => $material_total);
		$this->data['monthly_labor'] = $this->report_model->get_monthly_labor_expenses($project_id, $this->data['year']);
		$data = $this->data;
		$data['page_title'] = 'Laporan Bulanan: ' . $project->project_name;
		$data['breadcrumb'] = array(
			array('title' => 'Laporan', 'url' => 'reports'),
			array('title' => $project->project_name, 'url' => '')
		);
		$data['content'] = $this->load->view('reports/monthly', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}
	
	public function annual($project_id)
	{
		$project = $this->project_model->get_by_id($project_id);
		if (!$project) {
			show_404();
		}
		
		$this->data['title'] = 'Laporan Tahunan: ' . $project->project_name;
		$this->data['project'] = $project;
		$this->data['year'] = $this->input->get('year') ?: date('Y');
		$this->data['annual_data'] = $this->report_model->get_annual_summary($project_id, $this->data['year']);
		$this->data['calculations'] = $this->project_model->calculate_summary($project_id);
		$data = $this->data;
		$data['page_title'] = 'Laporan Tahunan: ' . $project->project_name;
		$data['breadcrumb'] = array(
			array('title' => 'Laporan', 'url' => 'reports'),
			array('title' => $project->project_name, 'url' => '')
		);
		$data['content'] = $this->load->view('reports/annual', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}
	
	public function ajax_save_monthly()
	{
		$project_id = $this->input->post('project_id');
		$month = $this->input->post('month');
		$year = $this->input->post('year');
		$actual_expenses = str_replace('.', '', $this->input->post('actual_expenses'));
		
		$project = $this->project_model->get_by_id($project_id);
		if (!$project) {
			$this->json_response(array('status' => false, 'message' => 'Proyek tidak ditemukan'), 404);
			return;
		}
		
		$calculations = $this->project_model->calculate_summary($project_id);
		
		$data = array(
			'project_id' => $project_id,
			'report_month' => $month,
			'report_year' => $year,
			'contract_value' => $calculations['contract_value'],
			'total_tax' => $calculations['total_tax'],
			'net_contract_value' => $calculations['net_contract'],
			'estimated_expenses' => $calculations['total_expenses'],
			'actual_expenses' => $actual_expenses,
			'net_profit' => $calculations['net_contract'] - $actual_expenses,
			'profit_percentage' => $calculations['contract_value'] > 0 ? (($calculations['net_contract'] - $actual_expenses) / $calculations['contract_value']) * 100 : 0,
			'management_fee' => $calculations['management_fee']
		);
		
		// Check if exists
		$existing = $this->db->get_where('monthly_reports', array(
			'project_id' => $project_id,
			'report_month' => $month,
			'report_year' => $year
		))->row();
		
		if ($existing) {
			$this->db->where('id', $existing->id)->update('monthly_reports', $data);
		} else {
			$this->db->insert('monthly_reports', $data);
		}
		
		$this->json_response(array(
			'status' => true,
			'message' => 'Laporan bulanan berhasil disimpan'
		));
	}
	
	public function ajax_get_monthly($project_id, $month, $year)
	{
		$report = $this->db->get_where('monthly_reports', array(
			'project_id' => $project_id,
			'report_month' => $month,
			'report_year' => $year
		))->row();
		
		$this->json_response($report);
	}
	
	public function ajax_chart_data($project_id, $year)
	{
		$data = $this->report_model->get_chart_data($project_id, $year);
		$this->json_response($data);
	}
	
	/**
	 * Export Laporan Bulanan ke Excel (.xlsx atau CSV)
	 * Pendapatan = nilai kontrak bersih (sekali di baris TOTAL). Per bulan kolom Pendapatan "—".
	 */
	public function export_monthly_excel($project_id)
	{
		$year = $this->input->get('year') ?: date('Y');
		$project = $this->project_model->get_by_id($project_id);
		if (!$project) {
			show_404();
		}
		$monthly_reports = $this->report_model->get_monthly_reports($project_id, $year);
		$calculations = $this->project_model->calculate_summary($project_id);
		$project_net = isset($calculations['net_contract']) ? $calculations['net_contract'] : 0;
		$project_fee = isset($calculations['management_fee']) ? $calculations['management_fee'] : 0;
		$months = array('Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
		
		// Pengeluaran dari modul Pengeluaran (Biaya Tenaga + Biaya Bahan) + rincian
		$expenses = $this->project_model->get_expenses($project_id);
		$labor_total = 0;
		$material_total = 0;
		foreach ($expenses as $e) {
			if (isset($e->expense_type)) {
				if ($e->expense_type === 'labor') $labor_total += (float) $e->total_amount;
				if ($e->expense_type === 'material') $material_total += (float) $e->total_amount;
			}
		}
		$total_pengeluaran = isset($calculations['total_expenses']) ? $calculations['total_expenses'] : 0;
		$total_laba = isset($calculations['net_profit']) ? $calculations['net_profit'] : ($project_net - $total_pengeluaran);
		$headers = array('Bulan', 'Pendapatan', 'Pengeluaran', 'Laba Bersih', 'Fee Management');
		$rows = array();
		for ($i = 1; $i <= 12; $i++) {
			$rows[] = array($months[$i - 1], '—', '—', '—', '—');
		}
		$rows[] = array('TOTAL', $project_net, $total_pengeluaran, $total_laba, $project_fee);
		$rows[] = array('  Biaya Tenaga', '', $labor_total, '', '');
		$rows[] = array('  Biaya Bahan', '', $material_total, '', '');
		$filename = 'Laporan_Bulanan_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $project->project_name) . '_' . $year;
		$this->_download_excel($filename, $headers, $rows, array(1 => true, 2 => true, 3 => true, 4 => true, 5 => true), false);
	}
	
	/**
	 * Export Laporan Bulanan ke PDF
	 */
	public function export_monthly_pdf($project_id)
	{
		$year = $this->input->get('year') ?: date('Y');
		$project = $this->project_model->get_by_id($project_id);
		if (!$project) {
			show_404();
		}
		$monthly_reports = $this->report_model->get_monthly_reports($project_id, $year);
		$calculations = $this->project_model->calculate_summary($project_id);
		$expenses = $this->project_model->get_expenses($project_id);
		$labor_total = 0;
		$material_total = 0;
		foreach ($expenses as $e) {
			if (isset($e->expense_type)) {
				if ($e->expense_type === 'labor') $labor_total += (float) $e->total_amount;
				if ($e->expense_type === 'material') $material_total += (float) $e->total_amount;
			}
		}
		$data = array(
			'project' => $project,
			'year' => $year,
			'monthly_reports' => $monthly_reports,
			'calculations' => $calculations,
			'expense_rincian' => array('labor' => $labor_total, 'material' => $material_total),
			'type' => 'monthly'
		);
		$this->_output_pdf($data, 'Laporan_Bulanan_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $project->project_name) . '_' . $year . '.pdf');
	}
	
	/**
	 * Export Laporan Tahunan ke Excel (.xlsx atau CSV)
	 * Total Pendapatan = nilai kontrak bersih proyek (sekali). Total Laba = Pendapatan - Total Pengeluaran.
	 */
	public function export_annual_excel($project_id)
	{
		$year = $this->input->get('year') ?: date('Y');
		$project = $this->project_model->get_by_id($project_id);
		if (!$project) {
			show_404();
		}
		$calculations = $this->project_model->calculate_summary($project_id);
		$project_net_contract = isset($calculations['net_contract']) ? $calculations['net_contract'] : 0;
		$project_fee = isset($calculations['management_fee']) ? $calculations['management_fee'] : 0;
		$annual_data = $this->report_model->get_annual_summary($project_id, $year);
		$total_expenses = isset($calculations['total_expenses']) ? $calculations['total_expenses'] : 0;
		$total_profit = isset($calculations['net_profit']) ? $calculations['net_profit'] : ($project_net_contract - $total_expenses);
		$headers = array('Bulan', 'Pendapatan', 'Pengeluaran', 'Laba Bersih', 'Fee Management');
		$rows = array();
		foreach ($annual_data as $row) {
			$rows[] = array($row['month'], '—', '—', '—', '—');
		}
		$rows[] = array('TOTAL', $project_net_contract, $total_expenses, $total_profit, $project_fee);
		$filename = 'Laporan_Tahunan_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $project->project_name) . '_' . $year;
		$this->_download_excel($filename, $headers, $rows, array(1 => true, 2 => true, 3 => true, 4 => true, 5 => true), true);
	}
	
	/**
	 * Export Laporan Tahunan ke PDF
	 */
	public function export_annual_pdf($project_id)
	{
		$year = $this->input->get('year') ?: date('Y');
		$project = $this->project_model->get_by_id($project_id);
		if (!$project) {
			show_404();
		}
		$annual_data = $this->report_model->get_annual_summary($project_id, $year);
		$calculations = $this->project_model->calculate_summary($project_id);
		$data = array(
			'project' => $project,
			'year' => $year,
			'annual_data' => $annual_data,
			'calculations' => $calculations,
			'type' => 'annual'
		);
		$this->_output_pdf($data, 'Laporan_Tahunan_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $project->project_name) . '_' . $year . '.pdf');
	}
	
	/**
	 * Download Excel: .xlsx via PhpSpreadsheet (kolom rapi) atau CSV dengan pemisah koma
	 * @param string $filename Nama file tanpa ekstensi
	 * @param array $headers Judul kolom
	 * @param array $rows Data per baris
	 * @param array $numeric_cols Indeks kolom (1-based) yang format angka, e.g. [1=>true, 2=>true]
	 * @param bool $last_row_bold Baris terakhir dipertebal (untuk TOTAL)
	 */
	private function _download_excel($filename, $headers, $rows, $numeric_cols = array(), $last_row_bold = false)
	{
		$use_phpspreadsheet = false;
		// Composer dependencies memerlukan PHP >= 8.2; di bawah itu pakai CSV saja agar tidak error
		if (version_compare(PHP_VERSION, '8.2.0', '>=')) {
			$autoload = FCPATH . 'vendor/autoload.php';
			if (!file_exists($autoload)) {
				$autoload = APPPATH . '../vendor/autoload.php';
			}
			if (file_exists($autoload)) {
				try {
					require_once $autoload;
					$use_phpspreadsheet = class_exists('PhpOffice\PhpSpreadsheet\Spreadsheet');
				} catch (Throwable $e) {
					$use_phpspreadsheet = false;
				}
			}
		}
		if ($use_phpspreadsheet) {
			$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
			$sheet = $spreadsheet->getActiveSheet();
			$sheet->setTitle('Laporan');
			$col = 'A';
			foreach ($headers as $h) {
				$sheet->setCellValue($col . '1', $h);
				$col++;
			}
			$sheet->getStyle('A1:' . $col . '1')->getFont()->setBold(true);
			$rowNum = 2;
			$lastIdx = count($rows) - 1;
			foreach ($rows as $idx => $row) {
				$col = 'A';
				foreach ($row as $c => $val) {
					$cell = $col . $rowNum;
					$colNum = $c + 1;
					if (!empty($numeric_cols[$colNum]) && is_numeric($val)) {
						$sheet->setCellValue($cell, (float) $val);
						$sheet->getStyle($cell)->getNumberFormat()->setFormatCode('#,##0');
					} else {
						$sheet->setCellValue($cell, $val);
					}
					if ($last_row_bold && $idx === $lastIdx) {
						$sheet->getStyle($cell)->getFont()->setBold(true);
					}
					$col++;
				}
				$rowNum++;
			}
			foreach (range('A', $sheet->getHighestDataColumn()) as $c) {
				$sheet->getColumnDimension($c)->setAutoSize(true);
			}
			$writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
			header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=UTF-8');
			header('Content-Disposition: attachment; filename="' . $filename . '.xlsx"');
			$writer->save('php://output');
			exit;
		}
		// Fallback: CSV dengan pemisah koma agar Excel memecah kolom
		header('Content-Type: text/csv; charset=UTF-8');
		header('Content-Disposition: attachment; filename="' . $filename . '.csv"');
		$out = fopen('php://output', 'w');
		fprintf($out, "\xEF\xBB\xBF");
		fputcsv($out, $headers);
		foreach ($rows as $row) {
			fputcsv($out, $row);
		}
		fclose($out);
		exit;
	}
	
	/**
	 * Generate PDF via Html2Pdf or output HTML for print
	 * Di PHP < 8.2 tidak memuat vendor/autoload agar tidak kena Composer platform check.
	 */
	private function _output_pdf($data, $filename)
	{
		$html = $this->load->view('reports/export_pdf_content', $data, TRUE);
		$use_html2pdf = false;
		if (version_compare(PHP_VERSION, '8.2.0', '>=')) {
			$autoload = FCPATH . 'vendor/autoload.php';
			if (!file_exists($autoload)) {
				$autoload = APPPATH . '../vendor/autoload.php';
			}
			if (file_exists($autoload)) {
				try {
					require_once $autoload;
					$use_html2pdf = class_exists('Spipu\Html2Pdf\Html2Pdf');
				} catch (Throwable $e) {
					$use_html2pdf = false;
				}
			}
		}
		if ($use_html2pdf) {
			try {
				$html2pdf = new \Spipu\Html2Pdf\Html2Pdf('P', 'A4', 'id', true, 'UTF-8', array(10, 10, 10, 10));
				$html2pdf->writeHTML($html);
				$html2pdf->output($filename, 'D');
				return;
			} catch (Throwable $e) {
				// fallback to HTML
			}
		}
		header('Content-Type: text/html; charset=UTF-8');
		header('Content-Disposition: inline; filename="' . str_replace('.pdf', '.html', $filename) . '"');
		echo $html;
		exit;
	}
}
