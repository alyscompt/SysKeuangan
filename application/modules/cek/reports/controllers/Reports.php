<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->require_login();
		$this->load->model('reports/Report_model', 'report_model');
		$this->load->model('projects/Project_model', 'project_model');
	}
	
	public function index()
	{
		$this->data['title'] = 'Laporan';
		$this->data['projects'] = $this->project_model->get_all();
		$this->load->view('reports/index', $this->data);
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
		$this->load->view('reports/monthly', $this->data);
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
		$this->load->view('reports/annual', $this->data);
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
}
