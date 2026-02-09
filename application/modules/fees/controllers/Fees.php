<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Fees extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		// Pastikan sudah login saat akses module fees
		if (!$this->is_logged_in()) {
			redirect(site_url('security/auth'));
			exit;
		}
		$this->load->model('fees/Fee_model', 'fee_model');
		$this->load->model('projects/Project_model', 'project_model');
	}
	
	public function index()
	{
		$this->data['title'] = 'Fee Management';
		$this->data['projects'] = $this->project_model->get_all();
		$data = $this->data;
		$data['page_title'] = 'Fee Management';
		$data['breadcrumb'] = array(array('title' => 'Fee Management', 'url' => ''));
		$data['content'] = $this->load->view('fees/index', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}
	
	public function manage($project_id)
	{
		$project = $this->project_model->get_by_id($project_id);
		if (!$project) {
			show_404();
		}
		
		$this->data['title'] = 'Fee Management: ' . $project->project_name;
		$this->data['project'] = $project;
		$this->data['fee'] = $this->fee_model->get_by_project($project_id);
		$this->data['calculations'] = $this->project_model->calculate_summary($project_id);
		$data = $this->data;
		$data['page_title'] = 'Fee Management: ' . $project->project_name;
		$data['breadcrumb'] = array(
			array('title' => 'Fee Management', 'url' => 'fees'),
			array('title' => $project->project_name, 'url' => '')
		);
		$data['content'] = $this->load->view('fees/manage', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}
	
	public function ajax_save()
	{
		$project_id = $this->input->post('project_id');
		$fee_type = $this->input->post('fee_type');
		$value = str_replace('.', '', $this->input->post('value'));
		
		$calculations = $this->project_model->calculate_summary($project_id);
		$net_profit = $calculations['net_profit'];
		
		if ($net_profit <= 0) {
			$this->json_response(array(
				'status' => false,
				'message' => 'Laba bersih harus lebih dari 0 untuk menghitung fee management'
			), 400);
			return;
		}
		
		$total_fee = 0;
		if ($fee_type == 'percentage') {
			$total_fee = ($net_profit * $value) / 100;
		} else {
			$total_fee = $value;
		}
		
		$data = array(
			'project_id' => $project_id,
			'fee_type' => $fee_type,
			'percentage_value' => $fee_type == 'percentage' ? $value : 0,
			'nominal_value' => $fee_type == 'nominal' ? $value : 0,
			'total_fee' => $total_fee
		);
		
		// Check if fee exists
		$existing = $this->db->get_where('project_fees', array('project_id' => $project_id))->row();
		
		if ($existing) {
			$this->db->where('id', $existing->id)->update('project_fees', $data);
		} else {
			$this->db->insert('project_fees', $data);
		}
		
		$this->json_response(array(
			'status' => true,
			'message' => 'Fee management berhasil disimpan',
			'total_fee' => $total_fee
		));
	}
}
