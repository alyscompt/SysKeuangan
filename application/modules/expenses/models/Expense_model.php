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

	/**
	 * Ambil semua item biaya tenaga (tukang) per proyek untuk monitor pengeluaran.
	 */
	public function get_labor_by_project($project_id)
	{
		if (!$this->db->table_exists('expense_labor')) {
			return array();
		}
		return $this->db->order_by('entry_date', 'DESC')
			->order_by('id', 'DESC')
			->get_where('expense_labor', array('project_id' => $project_id))
			->result();
	}

	/**
	 * Update total biaya tukang di project_expenses dari jumlah expense_labor.
	 */
	public function update_labor_total($expense_id)
	{
		if (!$this->db->table_exists('expense_labor')) {
			return;
		}
		$row = $this->db->select_sum('total_amount')
			->get_where('expense_labor', array('expense_id' => $expense_id))
			->row();
		$total = $row && $row->total_amount !== null ? (float) $row->total_amount : 0;
		$this->db->where('id', $expense_id)
			->update('project_expenses', array('total_amount' => $total));
	}
}
