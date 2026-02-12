<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Project_model extends CI_Model
{
	private $table = 'projects';
	private $column_order = array('project_code', 'project_name', 'contract_value', 'status');
	private $column_search = array('project_code', 'project_name');
	
	public function __construct()
	{
		parent::__construct();
		// Don't load database automatically - let it fail gracefully
		// Database will be loaded on-demand when needed
	}
	
	public function get_by_id($id)
	{
		return $this->db->get_where($this->table, array('id' => $id))->row();
	}
	
	public function get_recent_projects($limit = 5)
	{
		// Load database if not loaded
		if (!isset($this->db) || !$this->db->conn_id) {
			try {
				$this->load->database();
			} catch (Exception $e) {
				log_message('error', 'Database connection failed in get_recent_projects: ' . $e->getMessage());
				return array();
			}
		}
		
		// Check database connection
		if (!$this->db->conn_id) {
			return array();
		}
		
		try {
			return $this->db->order_by('created_at', 'DESC')
				->limit($limit)
				->get($this->table)
				->result();
		} catch (Exception $e) {
			log_message('error', 'Recent projects error: ' . $e->getMessage());
			return array();
		}
	}

	/**
	 * Proyek terbaru dengan paginasi (untuk dashboard).
	 * @return array ['items' => ..., 'total' => ..., 'per_page' => ..., 'page' => ..., 'total_pages' => ...]
	 */
	public function get_recent_projects_paginated($per_page = 5, $page = 1)
	{
		if (!isset($this->db) || !$this->db->conn_id) {
			try { $this->load->database(); } catch (Exception $e) { return array('items' => array(), 'total' => 0, 'per_page' => $per_page, 'page' => 1, 'total_pages' => 0); }
		}
		if (!$this->db->conn_id) {
			return array('items' => array(), 'total' => 0, 'per_page' => $per_page, 'page' => 1, 'total_pages' => 0);
		}
		try {
			$total = $this->db->count_all($this->table);
			$page = max(1, (int) $page);
			$offset = ($page - 1) * $per_page;
			$items = $this->db->order_by('created_at', 'DESC')
				->limit($per_page, $offset)
				->get($this->table)
				->result();
			$total_pages = $total > 0 ? (int) ceil($total / $per_page) : 0;
			return array(
				'items' => $items,
				'total' => $total,
				'per_page' => $per_page,
				'page' => $page,
				'total_pages' => $total_pages
			);
		} catch (Exception $e) {
			log_message('error', 'Recent projects paginated error: ' . $e->getMessage());
			return array('items' => array(), 'total' => 0, 'per_page' => $per_page, 'page' => 1, 'total_pages' => 0);
		}
	}
	
	public function get_all()
	{
		return $this->db->order_by('project_name', 'ASC')->get($this->table)->result();
	}
	
	public function get_datatables()
	{
		$this->_get_datatables_query();
		$length = isset($_POST['length']) ? (int) $_POST['length'] : 10;
		$start  = isset($_POST['start']) ? (int) $_POST['start'] : 0;
		if ($length != -1) {
			$this->db->limit($length, $start);
		}
		return $this->db->get()->result();
	}
	
	private function _get_datatables_query()
	{
		$this->db->from($this->table);
		
		$search_value = isset($_POST['search']['value']) ? $_POST['search']['value'] : '';
		$i = 0;
		foreach ($this->column_search as $item) {
			if (!empty($search_value)) {
				if ($i === 0) {
					$this->db->group_start();
					$this->db->like($item, $search_value);
				} else {
					$this->db->or_like($item, $search_value);
				}
				if (count($this->column_search) - 1 == $i) {
					$this->db->group_end();
				}
			}
			$i++;
		}
		
		if (isset($_POST['order'][0]['column']) && isset($_POST['order'][0]['dir'])) {
			$col = (int) $_POST['order'][0]['column'];
			$dir = $_POST['order'][0]['dir'];
			if (isset($this->column_order[$col])) {
				$this->db->order_by($this->column_order[$col], $dir);
			} else {
				$this->db->order_by('id', 'DESC');
			}
		} else {
			$this->db->order_by('id', 'DESC');
		}
	}
	
	public function count_filtered()
	{
		$this->_get_datatables_query();
		return $this->db->get()->num_rows();
	}
	
	public function count_all()
	{
		$this->db->from($this->table);
		return $this->db->count_all_results();
	}
	
	public function save($data)
	{
		$this->db->insert($this->table, $data);
		return $this->db->insert_id();
	}
	
	public function update($id, $data)
	{
		$this->db->where('id', $id);
		return $this->db->update($this->table, $data);
	}
	
	public function delete($id)
	{
		$this->db->where('id', $id);
		return $this->db->delete($this->table);
	}
	
	public function get_taxes($project_id)
	{
		return $this->db->get_where('project_taxes', array('project_id' => $project_id))->result();
	}
	
	public function get_expenses($project_id)
	{
		return $this->db->get_where('project_expenses', array('project_id' => $project_id))->result();
	}
	
	public function get_fee($project_id)
	{
		return $this->db->get_where('project_fees', array('project_id' => $project_id))->row();
	}
	
	public function auto_calculate_taxes($project_id, $contract_value)
	{
		// PPN 10%
		$ppn = array(
			'project_id' => $project_id,
			'tax_type' => 'PPN',
			'tax_name' => 'PPN 10%',
			'percentage' => 10.00,
			'amount' => ($contract_value * 10) / 100,
			'is_auto_calculate' => 1
		);
		
		// PPh 2%
		$pph = array(
			'project_id' => $project_id,
			'tax_type' => 'PPh',
			'tax_name' => 'PPh 2%',
			'percentage' => 2.00,
			'amount' => ($contract_value * 2) / 100,
			'is_auto_calculate' => 1
		);
		
		// Check if exists
		$existing_ppn = $this->db->get_where('project_taxes', array('project_id' => $project_id, 'tax_type' => 'PPN'))->row();
		$existing_pph = $this->db->get_where('project_taxes', array('project_id' => $project_id, 'tax_type' => 'PPh'))->row();
		
		if ($existing_ppn) {
			$this->db->where('id', $existing_ppn->id)->update('project_taxes', $ppn);
		} else {
			$this->db->insert('project_taxes', $ppn);
		}
		
		if ($existing_pph) {
			$this->db->where('id', $existing_pph->id)->update('project_taxes', $pph);
		} else {
			$this->db->insert('project_taxes', $pph);
		}
	}
	
	public function calculate_summary($project_id)
	{
		$project = $this->get_by_id($project_id);
		$taxes = $this->get_taxes($project_id);
		$expenses = $this->get_expenses($project_id);
		$fee = $this->get_fee($project_id);
		
		$total_tax = 0;
		foreach ($taxes as $tax) {
			$total_tax += $tax->amount;
		}
		
		$net_contract = $project->contract_value - $total_tax;
		
		$total_expenses = 0;
		foreach ($expenses as $exp) {
			$total_expenses += $exp->total_amount;
		}
		
		$net_profit = $net_contract - $total_expenses;
		$profit_percentage = $project->contract_value > 0 ? ($net_profit / $project->contract_value) * 100 : 0;
		
		return array(
			'contract_value' => $project->contract_value,
			'total_tax' => $total_tax,
			'net_contract' => $net_contract,
			'total_expenses' => $total_expenses,
			'net_profit' => $net_profit,
			'profit_percentage' => $profit_percentage,
			'management_fee' => $fee ? $fee->total_fee : 0
		);
	}
}
