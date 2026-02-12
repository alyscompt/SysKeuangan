<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once dirname(__DIR__) . '/controllers/Api.php';

/**
 * API Dashboard.
 */
class Dashboard extends Api
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('dashboard-v2/Dashboard_model', 'dashboard_model');
		$this->load->model('projects/Project_model', 'project_model');
	}
	
	/**
	 * GET /api/dashboard
	 * Header: X-API-Token
	 */
	public function index()
	{
		$this->_require_auth();
		$stats = array(
			'total_projects' => 0,
			'active_projects' => 0,
			'total_contract' => 0,
			'total_expenses' => 0,
			'total_profit' => 0
		);
		$recent_projects = array();
		try {
			if (isset($this->dashboard_model)) {
				$stats = $this->dashboard_model->get_statistics();
			}
			if (isset($this->project_model)) {
				$rows = $this->project_model->get_recent_projects(5);
				foreach ($rows as $p) {
					$recent_projects[] = array(
						'id' => (int) $p->id,
						'project_code' => $p->project_code ?? '',
						'project_name' => $p->project_name ?? '',
						'contract_value' => (float) ($p->contract_value ?? 0),
						'status' => $p->status ?? ''
					);
				}
			}
		} catch (Exception $e) {
			log_message('error', 'API Dashboard error: ' . $e->getMessage());
		}
		$this->_json_response(array(
			'success' => true,
			'stats' => $stats,
			'recent_projects' => $recent_projects
		));
	}
}
