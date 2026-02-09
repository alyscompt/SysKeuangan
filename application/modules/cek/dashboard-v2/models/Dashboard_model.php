<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		// Don't load database automatically - let it fail gracefully
		// Database will be loaded on-demand when needed
	}
	
	public function get_statistics()
	{
		$stats = array(
			'total_projects' => 0,
			'active_projects' => 0,
			'total_contract' => 0,
			'total_expenses' => 0,
			'total_profit' => 0
		);
		
		// Load database if not loaded
		if (!isset($this->db) || !$this->db->conn_id) {
			try {
				$this->load->database();
			} catch (Exception $e) {
				log_message('error', 'Database connection failed in get_statistics: ' . $e->getMessage());
				return $stats;
			}
		}
		
		// Check database connection
		if (!$this->db->conn_id) {
			return $stats;
		}
		
		try {
			// Total Projects
			$stats['total_projects'] = $this->db->count_all('projects');
			
			// Active Projects
			$stats['active_projects'] = $this->db->where('status', 'active')->count_all_results('projects');
			
			// Total Contract Value
			$contract_result = $this->db->select_sum('contract_value')->get('projects')->row();
			$stats['total_contract'] = $contract_result ? (float)$contract_result->contract_value : 0;
			
			// Total Expenses
			$expense_result = $this->db->select_sum('total_amount')->get('project_expenses')->row();
			$stats['total_expenses'] = $expense_result ? (float)$expense_result->total_amount : 0;
			
			// Total Net Profit
			$stats['total_profit'] = $stats['total_contract'] - $stats['total_expenses'];
		} catch (Exception $e) {
			log_message('error', 'Dashboard statistics error: ' . $e->getMessage());
		}
		
		return $stats;
	}
	
	public function get_monthly_summary()
	{
		$data = array();
		
		// Load database if not loaded
		if (!isset($this->db) || !$this->db->conn_id) {
			try {
				$this->load->database();
			} catch (Exception $e) {
				log_message('error', 'Database connection failed in get_monthly_summary: ' . $e->getMessage());
				return $data;
			}
		}
		
		// Check database connection
		if (!$this->db->conn_id) {
			return $data;
		}
		
		try {
			$current_year = date('Y');
			
			for ($i = 1; $i <= 12; $i++) {
				$month_data = $this->db->select_sum('net_profit')
					->where('report_year', $current_year)
					->where('report_month', $i)
					->get('monthly_reports')
					->row();
				
				$data[] = array(
					'month' => date('M', mktime(0, 0, 0, $i, 1)),
					'profit' => $month_data ? (float)($month_data->net_profit ?? 0) : 0
				);
			}
		} catch (Exception $e) {
			log_message('error', 'Monthly summary error: ' . $e->getMessage());
		}
		
		return $data;
	}
	
	public function get_chart_data()
	{
		$data = array();
		$data['labels'] = array();
		$data['profit'] = array();
		$data['expenses'] = array();
		
		// Load database if not loaded
		if (!isset($this->db) || !$this->db->conn_id) {
			try {
				$this->load->database();
			} catch (Exception $e) {
				log_message('error', 'Database connection failed in get_chart_data: ' . $e->getMessage());
				return $data;
			}
		}
		
		// Check database connection
		if (!$this->db->conn_id) {
			return $data;
		}
		
		try {
			$current_year = date('Y');
			$months = array('Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec');
			
			foreach ($months as $index => $month) {
				$month_num = $index + 1;
				$data['labels'][] = $month;
				
				$monthly = $this->db->select_sum('net_profit')
					->select_sum('actual_expenses')
					->where('report_year', $current_year)
					->where('report_month', $month_num)
					->get('monthly_reports')
					->row();
				
				$data['profit'][] = floatval($monthly->net_profit ?? 0);
				$data['expenses'][] = floatval($monthly->actual_expenses ?? 0);
			}
		} catch (Exception $e) {
			log_message('error', 'Chart data error: ' . $e->getMessage());
		}
		
		return $data;
	}
}
