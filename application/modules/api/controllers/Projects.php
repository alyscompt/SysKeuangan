<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once dirname(__DIR__) . '/controllers/Api.php';

/**
 * API Projects.
 */
class Projects extends Api
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('projects/Project_model', 'project_model');
	}
	
	/**
	 * GET /api/projects
	 * Header: X-API-Token
	 */
	public function index()
	{
		$this->_require_auth();
		$list = array();
		try {
			$rows = $this->project_model->get_all();
			foreach ($rows as $p) {
				$list[] = array(
					'id' => (int) $p->id,
					'project_code' => $p->project_code ?? '',
					'project_name' => $p->project_name ?? '',
					'contract_value' => (float) ($p->contract_value ?? 0),
					'status' => $p->status ?? ''
				);
			}
		} catch (Exception $e) {
			log_message('error', 'API Projects error: ' . $e->getMessage());
		}
		$this->_json_response(array('success' => true, 'projects' => $list));
	}
	
	/**
	 * GET /api/projects/detail/{id}
	 */
	public function detail($id)
	{
		$this->_require_auth();
		$p = $this->project_model->get_by_id($id);
		if (!$p) {
			$this->_json_response(array('success' => false, 'message' => 'Proyek tidak ditemukan'), 404);
			return;
		}
		$calc = $this->project_model->calculate_summary($id);
		$this->_json_response(array(
			'success' => true,
			'project' => array(
				'id' => (int) $p->id,
				'project_code' => $p->project_code ?? '',
				'project_name' => $p->project_name ?? '',
				'contract_value' => (float) ($p->contract_value ?? 0),
				'status' => $p->status ?? ''
			),
			'calculations' => $calc
		));
	}
}
