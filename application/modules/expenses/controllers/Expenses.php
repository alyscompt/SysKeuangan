<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Expenses extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		// Pastikan sudah login saat akses module expenses
		if (!$this->is_logged_in()) {
			redirect(site_url('security/auth'));
			exit;
		}
		$this->load->model('expenses/Expense_model', 'expense_model');
		$this->load->model('projects/Project_model', 'project_model');
	}
	
	public function index()
	{
		$this->data['title'] = 'Manajemen Pengeluaran';
		$this->data['projects'] = $this->project_model->get_all();
		$data = $this->data;
		$data['page_title'] = 'Manajemen Pengeluaran';
		$data['breadcrumb'] = array(array('title' => 'Pengeluaran', 'url' => ''));
		$data['content'] = $this->load->view('expenses/index', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}
	
	public function manage($project_id)
	{
		$project = $this->project_model->get_by_id($project_id);
		if (!$project) {
			show_404();
		}
		
		$this->data['title'] = 'Pengeluaran: ' . $project->project_name;
		$this->data['project'] = $project;
		$this->data['expenses'] = $this->expense_model->get_by_project($project_id);
		$this->data['materials'] = $this->expense_model->get_materials_by_project($project_id);
		$this->data['labor_entries'] = $this->expense_model->get_labor_by_project($project_id);
		$data = $this->data;
		$data['page_title'] = 'Pengeluaran: ' . $project->project_name;
		$data['breadcrumb'] = array(
			array('title' => 'Pengeluaran', 'url' => 'expenses'),
			array('title' => $project->project_name, 'url' => '')
		);
		$data['content'] = $this->load->view('expenses/manage', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}
	
	/**
	 * Get or create project_expenses row untuk labor (satu per proyek).
	 */
	private function _get_or_create_labor_expense($project_id)
	{
		$existing = $this->db->get_where('project_expenses', array('project_id' => $project_id, 'expense_type' => 'labor'))->row();
		if ($existing) {
			return $existing->id;
		}
		$this->db->insert('project_expenses', array(
			'project_id' => $project_id,
			'expense_type' => 'labor',
			'expense_name' => 'Biaya Tukang',
			'calculation_type' => 'nominal',
			'total_amount' => 0
		));
		return $this->db->insert_id();
	}

	/**
	 * Simpan satu item biaya tenaga (tukang): dari persentase kontrak atau nominal langsung.
	 * Terekam di expense_labor untuk monitor pengeluaran per item.
	 */
	public function ajax_save_labor_entry()
	{
		$project_id = (int) $this->input->post('project_id');
		$id = (int) $this->input->post('id');
		$calculation_type = $this->input->post('calculation_type') ?: 'nominal';
		$value = (float) str_replace(array('.', ','), '', $this->input->post('value'));
		$description = $this->input->post('description') ? trim($this->input->post('description')) : '';
		$entry_date = $this->input->post('entry_date') ?: date('Y-m-d');
		
		$project = $this->project_model->get_by_id($project_id);
		if (!$project) {
			$this->json_response(array('status' => false, 'message' => 'Proyek tidak ditemukan'), 404);
			return;
		}
		
		if (!($this->db->table_exists('expense_labor'))) {
			$this->json_response(array('status' => false, 'message' => 'Tabel expense_labor belum ada. Jalankan migration sql_add_expense_labor.sql'));
			return;
		}
		
		$contract_value = (float) $project->contract_value;
		$total_amount = 0;
		$percentage_value = 0;
		$nominal_value = 0;
		if ($calculation_type === 'percentage') {
			$percentage_value = $value;
			$total_amount = $contract_value > 0 ? ($contract_value * $value) / 100 : 0;
		} else {
			$nominal_value = $value;
			$total_amount = $value;
		}
		
		$expense_id = $this->_get_or_create_labor_expense($project_id);
		$data = array(
			'project_id' => $project_id,
			'expense_id' => $expense_id,
			'calculation_type' => $calculation_type,
			'percentage_value' => $percentage_value,
			'nominal_value' => $nominal_value,
			'total_amount' => $total_amount,
			'description' => $description,
			'entry_date' => $entry_date
		);
		
		if ($id > 0) {
			$entry = $this->db->get_where('expense_labor', array('id' => $id, 'project_id' => $project_id))->row();
			if (!$entry) {
				$this->json_response(array('status' => false, 'message' => 'Item tidak ditemukan'), 404);
				return;
			}
			$this->db->where('id', $id)->update('expense_labor', $data);
		} else {
			$this->db->insert('expense_labor', $data);
		}
		
		$this->expense_model->update_labor_total($expense_id);
		$sum = $this->db->select_sum('total_amount')->get_where('expense_labor', array('expense_id' => $expense_id))->row();
		
		$this->json_response(array(
			'status' => true,
			'message' => 'Biaya tenaga berhasil disimpan',
			'total_amount' => (float) ($sum && $sum->total_amount !== null ? $sum->total_amount : 0)
		));
	}

	public function ajax_get_labor_entry($id)
	{
		if (!$this->db->table_exists('expense_labor')) {
			$this->json_response(array('status' => false), 404);
			return;
		}
		$entry = $this->db->get_where('expense_labor', array('id' => $id))->row();
		if (!$entry) {
			$this->json_response(array('status' => false), 404);
			return;
		}
		$this->json_response($entry);
	}

	public function ajax_delete_labor_entry($id)
	{
		if (!$this->db->table_exists('expense_labor')) {
			$this->json_response(array('status' => false, 'message' => 'Tabel belum ada'), 400);
			return;
		}
		$entry = $this->db->get_where('expense_labor', array('id' => $id))->row();
		if (!$entry) {
			$this->json_response(array('status' => false, 'message' => 'Item tidak ditemukan'), 404);
			return;
		}
		$expense_id = $entry->expense_id;
		$this->db->where('id', $id)->delete('expense_labor');
		$this->expense_model->update_labor_total($expense_id);
		$this->json_response(array('status' => true, 'message' => 'Item biaya tenaga berhasil dihapus'));
	}

	/** @deprecated Gunakan ajax_save_labor_entry untuk tiap item. Tetap dipakai jika expense_labor belum ada. */
	public function ajax_save_labor()
	{
		$project_id = $this->input->post('project_id');
		$calculation_type = $this->input->post('calculation_type');
		$value = str_replace('.', '', $this->input->post('value'));
		
		$project = $this->project_model->get_by_id($project_id);
		if (!$project) {
			$this->json_response(array('status' => false, 'message' => 'Proyek tidak ditemukan'), 404);
			return;
		}
		
		$total_amount = 0;
		if ($calculation_type == 'percentage') {
			$total_amount = ($project->contract_value * $value) / 100;
		} else {
			$total_amount = $value;
		}
		
		$data = array(
			'project_id' => $project_id,
			'expense_type' => 'labor',
			'expense_name' => 'Biaya Tukang',
			'calculation_type' => $calculation_type,
			'percentage_value' => $calculation_type == 'percentage' ? $value : 0,
			'nominal_value' => $calculation_type == 'nominal' ? $value : 0,
			'total_amount' => $total_amount
		);
		
		$existing = $this->db->get_where('project_expenses', array('project_id' => $project_id, 'expense_type' => 'labor'))->row();
		if ($existing) {
			$this->db->where('id', $existing->id)->update('project_expenses', $data);
		} else {
			$this->db->insert('project_expenses', $data);
		}
		
		$this->json_response(array(
			'status' => true,
			'message' => 'Biaya tukang berhasil disimpan',
			'total_amount' => $total_amount
		));
	}
	
	public function ajax_save_material()
	{
		$expense_id = $this->input->post('expense_id');
		$material_name = $this->input->post('material_name');
		$quantity = $this->input->post('quantity');
		$unit = $this->input->post('unit');
		$unit_price = str_replace('.', '', $this->input->post('unit_price'));
		$total_price = $quantity * $unit_price;
		
		$data = array(
			'expense_id' => $expense_id,
			'material_name' => $material_name,
			'quantity' => $quantity,
			'unit' => $unit,
			'unit_price' => $unit_price,
			'total_price' => $total_price
		);
		
		$id = $this->input->post('id');
		
		if ($id) {
			$this->db->where('id', $id)->update('expense_materials', $data);
		} else {
			$this->db->insert('expense_materials', $data);
		}
		
		// Update total material expense
		$this->expense_model->update_material_total($expense_id);
		
		$this->json_response(array(
			'status' => true,
			'message' => 'Bahan berhasil disimpan'
		));
	}
	
	public function ajax_get_material($id)
	{
		$material = $this->db->get_where('expense_materials', array('id' => $id))->row();
		$this->json_response($material);
	}
	
	public function ajax_delete_material($id)
	{
		$material = $this->db->get_where('expense_materials', array('id' => $id))->row();
		if ($material) {
			$expense_id = $material->expense_id;
			$this->db->where('id', $id)->delete('expense_materials');
			$this->expense_model->update_material_total($expense_id);
			
			$this->json_response(array(
				'status' => true,
				'message' => 'Bahan berhasil dihapus'
			));
		} else {
			$this->json_response(array(
				'status' => false,
				'message' => 'Bahan tidak ditemukan'
			), 404);
		}
	}
	
	public function ajax_init_material_expense($project_id)
	{
		// Check if material expense exists
		$existing = $this->db->get_where('project_expenses', array('project_id' => $project_id, 'expense_type' => 'material'))->row();
		
		if (!$existing) {
			$data = array(
				'project_id' => $project_id,
				'expense_type' => 'material',
				'expense_name' => 'Biaya Bahan',
				'calculation_type' => 'nominal',
				'total_amount' => 0
			);
			$this->db->insert('project_expenses', $data);
			$expense_id = $this->db->insert_id();
		} else {
			$expense_id = $existing->id;
		}
		
		$this->json_response(array(
			'status' => true,
			'expense_id' => $expense_id
		));
	}
}
