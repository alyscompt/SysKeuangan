<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Expense_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}
	
	public function get_by_project($project_id)
	{
		return $this->db->get_where('project_expenses', array('project_id' => $project_id))->result();
	}
	
	public function get_materials_by_project($project_id)
	{
		$this->db->select('em.*, pe.project_id');
		$this->db->from('expense_materials em');
		$this->db->join('project_expenses pe', 'pe.id = em.expense_id');
		$this->db->where('pe.project_id', $project_id);
		$this->db->where('pe.expense_type', 'material');
		return $this->db->get()->result();
	}
	
	public function update_material_total($expense_id)
	{
		$total = $this->db->select_sum('total_price')
			->get_where('expense_materials', array('expense_id' => $expense_id))
			->row()
			->total_price ?? 0;
		
		$this->db->where('id', $expense_id)
			->update('project_expenses', array('total_amount' => $total));
	}
}
