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
		$data = $this->data;
		$data['page_title'] = 'Pengeluaran: ' . $project->project_name;
		$data['breadcrumb'] = array(
			array('title' => 'Pengeluaran', 'url' => 'expenses'),
			array('title' => $project->project_name, 'url' => '')
		);
		$data['content'] = $this->load->view('expenses/manage', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}
	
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
		
		// Check if labor expense exists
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
