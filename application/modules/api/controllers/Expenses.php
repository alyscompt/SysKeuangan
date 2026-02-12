<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once dirname(__DIR__) . '/controllers/Api.php';

/**
 * API Pengeluaran (Expenses).
 */
class Expenses extends Api
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('expenses/Expense_model', 'expense_model');
		$this->load->model('projects/Project_model', 'project_model');
	}
	
	/**
	 * GET /api/expenses/{project_id}
	 * Header: X-API-Token
	 * Returns: expenses (labor + material), rincian, calculations
	 */
	public function index($project_id)
	{
		$this->_require_auth();
		$project = $this->project_model->get_by_id($project_id);
		if (!$project) {
			$this->_json_response(array('success' => false, 'message' => 'Proyek tidak ditemukan'), 404);
			return;
		}
		$calc = $this->project_model->calculate_summary($project_id);
		$expenses = $this->expense_model->get_by_project($project_id);
		$labor_total = 0;
		$material_total = 0;
		$labor_entries = array();
		$material_entries = array();
		foreach ($expenses as $e) {
			if (isset($e->expense_type)) {
				if ($e->expense_type === 'labor') $labor_total += (float) $e->total_amount;
				if ($e->expense_type === 'material') $material_total += (float) $e->total_amount;
			}
		}
		foreach ($this->expense_model->get_labor_by_project($project_id) as $le) {
			$labor_entries[] = array(
				'id' => (int) $le->id,
				'description' => $le->description ?? '',
				'calculation_type' => $le->calculation_type ?? 'nominal',
				'total_amount' => (float) ($le->total_amount ?? 0),
				'entry_date' => $le->entry_date ?? ''
			);
		}
		foreach ($this->expense_model->get_materials_by_project($project_id) as $m) {
			$material_entries[] = array(
				'id' => (int) $m->id,
				'material_name' => $m->material_name ?? '',
				'quantity' => (float) ($m->quantity ?? 0),
				'unit' => $m->unit ?? '',
				'unit_price' => (float) ($m->unit_price ?? 0),
				'total_price' => (float) ($m->total_price ?? 0)
			);
		}
		$this->_json_response(array(
			'success' => true,
			'project' => array(
				'id' => (int) $project->id,
				'project_name' => $project->project_name ?? ''
			),
			'calculations' => $calc,
			'expense_rincian' => array(
				'labor' => $labor_total,
				'material' => $material_total,
				'total' => $labor_total + $material_total
			),
			'labor_entries' => $labor_entries,
			'material_entries' => $material_entries
		));
	}
}
