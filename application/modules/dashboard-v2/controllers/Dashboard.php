<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		// Pastikan sudah login saat akses module dashboard-v2
		if (!$this->is_logged_in()) {
			redirect(site_url('security/auth'));
			exit;
		}
		try {
			$this->load->model('Dashboard_model', 'dashboard_model');
			$this->load->model('projects/Project_model', 'project_model');
		} catch (Exception $e) {
			log_message('error', 'Dashboard model load error: ' . $e->getMessage());
		}
	}
	
	public function index()
	{
		// MY_Controller sudah cek login di constructor, user di sini sudah terautentikasi (sama seperti modules/dashboard)
		$this->data['title'] = 'Dashboard';
		
		// Initialize default values
		$this->data['stats'] = array(
			'total_projects' => 0,
			'active_projects' => 0,
			'total_contract' => 0,
			'total_expenses' => 0,
			'total_profit' => 0
		);
		$this->data['recent_projects'] = array();
		$this->data['recent_projects_pagination'] = array('page' => 1, 'total_pages' => 0, 'total' => 0, 'per_page' => 5);
		$this->data['monthly_data'] = array();
		
		// Add error handling to prevent loop
		// Always set default values first to prevent undefined variable errors
		try {
			if (isset($this->dashboard_model)) {
				try {
					$this->data['stats'] = $this->dashboard_model->get_statistics();
					$this->data['monthly_data'] = $this->dashboard_model->get_monthly_summary();
				} catch (Exception $e) {
					log_message('error', 'Dashboard statistics error: ' . $e->getMessage());
					// Keep default values
				}
			}
			
			if (isset($this->project_model)) {
				try {
					$page = max(1, (int) $this->input->get('page'));
					$result = $this->project_model->get_recent_projects_paginated(5, $page);
					$this->data['recent_projects'] = isset($result['items']) ? $result['items'] : array();
					$this->data['recent_projects_pagination'] = array(
						'page' => isset($result['page']) ? $result['page'] : 1,
						'total_pages' => isset($result['total_pages']) ? $result['total_pages'] : 0,
						'total' => isset($result['total']) ? $result['total'] : 0,
						'per_page' => isset($result['per_page']) ? $result['per_page'] : 5
					);
				} catch (Exception $e) {
					log_message('error', 'Recent projects error: ' . $e->getMessage());
					// Keep default empty array
				}
			}
		} catch (Exception $e) {
			log_message('error', 'Dashboard error: ' . $e->getMessage());
		} catch (Error $e) {
			log_message('error', 'Dashboard fatal error: ' . $e->getMessage());
		}
		
		// Ensure all required variables are set
		if (!isset($this->data['stats'])) {
			$this->data['stats'] = array(
				'total_projects' => 0,
				'active_projects' => 0,
				'total_contract' => 0,
				'total_expenses' => 0,
				'total_profit' => 0
			);
		}
		if (!isset($this->data['recent_projects'])) {
			$this->data['recent_projects'] = array();
		}
		if (!isset($this->data['recent_projects_pagination'])) {
			$this->data['recent_projects_pagination'] = array('page' => 1, 'total_pages' => 0, 'total' => 0, 'per_page' => 5);
		}
		if (!isset($this->data['monthly_data'])) {
			$this->data['monthly_data'] = array();
		}
		
		// Load view dengan template duralux (sama seperti module dashboard)
		try {
			// Ensure models are loaded even if constructor failed
			if (!isset($this->dashboard_model)) {
				try {
					$this->load->model('Dashboard_model', 'dashboard_model');
				} catch (Exception $e) {
					log_message('error', 'Failed to load dashboard model: ' . $e->getMessage());
				}
			}
			
			if (!isset($this->project_model)) {
				try {
					$this->load->model('projects/Project_model', 'project_model');
				} catch (Exception $e) {
					log_message('error', 'Failed to load project model: ' . $e->getMessage());
				}
			}
			
			$data = $this->data;
			$data['page_title'] = 'Dashboard';
			$data['breadcrumb'] = array(
				array('title' => 'Dashboard', 'url' => '')
			);
			$data['content'] = $this->load->view('index', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		} catch (Exception $e) {
			log_message('error', 'Dashboard view error: ' . $e->getMessage());
			show_error('Error Loading Dashboard: ' . $e->getMessage(), 500);
		}
	}
	
	public function ajax_chart_data()
	{
		// MY_Controller already ensures user is logged in (sama seperti modules/dashboard)
		try {
			$data = $this->dashboard_model->get_chart_data();
			$this->json_response($data);
		} catch (Exception $e) {
			log_message('error', 'Chart data error: ' . $e->getMessage());
			$this->json_response(array(
				'labels' => array(),
				'profit' => array(),
				'expenses' => array()
			));
		}
	}
}
