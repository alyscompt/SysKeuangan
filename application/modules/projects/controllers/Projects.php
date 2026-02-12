<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Projects extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		// Pastikan sudah login saat akses module projects
		if (!$this->is_logged_in()) {
			redirect(site_url('security/auth'));
			exit;
		}
		$this->load->model('projects/Project_model', 'project_model');
	}
	
	public function index()
	{
		$this->data['title'] = 'Manajemen Proyek';
		$data = $this->data;
		$data['page_title'] = 'Manajemen Proyek';
		$data['breadcrumb'] = array(array('title' => 'Proyek', 'url' => ''));
		$data['content'] = $this->load->view('projects/index', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}
	
	public function ajax_list()
	{
		$list = $this->project_model->get_datatables();
		$data = array();
		$start = isset($_POST['start']) ? (int) $_POST['start'] : 0;
		$no = $start;
		
		foreach ($list as $project) {
			$no++;
			$row = array();
			$row[] = $no;
			$row[] = $project->project_code;
			$row[] = $project->project_name;
			$row[] = $this->format_rupiah($project->contract_value);
			$row[] = '<span class="badge bg-'.($project->status == 'active' ? 'success' : ($project->status == 'completed' ? 'info' : 'secondary')).'">'.ucfirst($project->status).'</span>';
			$row[] = '<a href="'.base_url('projects/detail/'.$project->id).'" class="btn btn-sm btn-info"><i class="bi bi-eye"></i> Detail</a> 
					  <button class="btn btn-sm btn-primary" onclick="editProject('.$project->id.')"><i class="bi bi-pencil"></i> Edit</button> 
					  <button class="btn btn-sm btn-danger" onclick="deleteProject('.$project->id.')"><i class="bi bi-trash"></i> Hapus</button>';
			$data[] = $row;
		}
		
		$draw = isset($_POST['draw']) ? (int) $_POST['draw'] : 0;
		$output = array(
			"draw" => $draw,
			"recordsTotal" => $this->project_model->count_all(),
			"recordsFiltered" => $this->project_model->count_filtered(),
			"data" => $data
		);
		
		$this->json_response($output);
	}
	
	public function detail($id)
	{
		$this->data['project'] = $this->project_model->get_by_id($id);
		if (!$this->data['project']) {
			show_404();
		}
		
		$this->data['title'] = 'Detail Proyek: ' . $this->data['project']->project_name;
		$this->data['taxes'] = $this->project_model->get_taxes($id);
		$this->data['expenses'] = $this->project_model->get_expenses($id);
		$this->data['fee'] = $this->project_model->get_fee($id);
		$this->data['calculations'] = $this->project_model->calculate_summary($id);
		
		$data = $this->data;
		$data['page_title'] = 'Detail Proyek: ' . $this->data['project']->project_name;
		$data['breadcrumb'] = array(
			array('title' => 'Proyek', 'url' => 'projects'),
			array('title' => $this->data['project']->project_name, 'url' => '')
		);
		$data['content'] = $this->load->view('projects/detail', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}
	
	public function ajax_get($id)
	{
		$project = $this->project_model->get_by_id($id);
		$this->json_response($project);
	}
	
	public function ajax_save()
	{
		// Load form_validation on-demand
		if (!isset($this->form_validation))
		{
			$this->load->library('form_validation');
		}
		$this->form_validation->set_rules('project_code', 'Kode Proyek', 'required|trim');
		$this->form_validation->set_rules('project_name', 'Nama Proyek', 'required|trim');
		$this->form_validation->set_rules('contract_value', 'Nilai Kontrak', 'required|numeric');
		
		if ($this->form_validation->run() == FALSE) {
			$this->json_response(array(
				'status' => false,
				'message' => validation_errors()
			), 400);
			return;
		}
		
		$contract_value = str_replace('.', '', $this->input->post('contract_value'));
		
		$data = array(
			'project_code' => $this->input->post('project_code'),
			'project_name' => $this->input->post('project_name'),
			'contract_value' => $contract_value,
			'contract_date' => $this->input->post('contract_date') ?: NULL,
			'start_date' => $this->input->post('start_date') ?: NULL,
			'end_date' => $this->input->post('end_date') ?: NULL,
			'description' => $this->input->post('description'),
			'status' => $this->input->post('status') ?: 'draft',
			'created_by' => $this->get_user_id()
		);
		
		$id = $this->input->post('id');
		
		if ($id) {
			// Update
			if ($this->project_model->update($id, $data)) {
				// Auto calculate taxes
				$this->project_model->auto_calculate_taxes($id, $contract_value);
				
				$this->json_response(array(
					'status' => true,
					'message' => 'Proyek berhasil diupdate'
				));
			} else {
				$this->json_response(array(
					'status' => false,
					'message' => 'Gagal mengupdate proyek'
				), 500);
			}
		} else {
			// Insert
			if ($project_id = $this->project_model->save($data)) {
				// Auto calculate taxes
				$this->project_model->auto_calculate_taxes($project_id, $contract_value);
				
				$this->json_response(array(
					'status' => true,
					'message' => 'Proyek berhasil ditambahkan',
					'project_id' => $project_id
				));
			} else {
				$this->json_response(array(
					'status' => false,
					'message' => 'Gagal menambahkan proyek'
				), 500);
			}
		}
	}
	
	public function ajax_delete($id)
	{
		if ($this->project_model->delete($id)) {
			$this->json_response(array(
				'status' => true,
				'message' => 'Proyek berhasil dihapus'
			));
		} else {
			$this->json_response(array(
				'status' => false,
				'message' => 'Gagal menghapus proyek'
			), 500);
		}
	}
	
	public function ajax_update_tax()
	{
		$project_id = $this->input->post('project_id');
		$tax_type = $this->input->post('tax_type');
		$percentage = $this->input->post('percentage');
		
		$project = $this->project_model->get_by_id($project_id);
		if (!$project) {
			$this->json_response(array('status' => false, 'message' => 'Proyek tidak ditemukan'), 404);
			return;
		}
		
		$amount = ($project->contract_value * $percentage) / 100;
		
		$tax_data = array(
			'project_id' => $project_id,
			'tax_type' => $tax_type,
			'tax_name' => $tax_type == 'PPN' ? 'PPN 10%' : 'PPh 2%',
			'percentage' => $percentage,
			'amount' => $amount,
			'is_auto_calculate' => 1
		);
		
		// Check if tax exists
		$existing = $this->db->get_where('project_taxes', array('project_id' => $project_id, 'tax_type' => $tax_type))->row();
		
		if ($existing) {
			$this->db->where('id', $existing->id)->update('project_taxes', $tax_data);
		} else {
			$this->db->insert('project_taxes', $tax_data);
		}
		
		$this->json_response(array(
			'status' => true,
			'message' => 'Pajak berhasil diupdate'
		));
	}
	
	/**
	 * Update pajak berdasarkan nominal (jumlah). Persentase dihitung otomatis: (amount / nilai kontrak) * 100.
	 * Kolom Jenis Pajak dan Persentase terisi otomatis dari nominal.
	 */
	public function ajax_update_tax_amount()
	{
		$project_id = (int) $this->input->post('project_id');
		$tax_type = $this->input->post('tax_type'); // PPN atau PPh
		$amount = (float) str_replace(array('.', ','), '', $this->input->post('amount'));
		
		$project = $this->project_model->get_by_id($project_id);
		if (!$project) {
			$this->json_response(array('status' => false, 'message' => 'Proyek tidak ditemukan'), 404);
			return;
		}
		
		$contract_value = (float) $project->contract_value;
		$percentage = $contract_value > 0 ? ($amount / $contract_value) * 100 : 0;
		$tax_name = $tax_type . ' ' . number_format($percentage, 2, '.', '') . '%';
		
		$tax_data = array(
			'amount' => $amount,
			'percentage' => round($percentage, 2),
			'tax_name' => $tax_name,
			'is_auto_calculate' => 0
		);
		
		$existing = $this->db->get_where('project_taxes', array('project_id' => $project_id, 'tax_type' => $tax_type))->row();
		if ($existing) {
			$this->db->where('id', $existing->id)->update('project_taxes', $tax_data);
		} else {
			$this->db->insert('project_taxes', array_merge($tax_data, array(
				'project_id' => $project_id,
				'tax_type' => $tax_type
			)));
		}
		
		$this->json_response(array(
			'status' => true,
			'message' => 'Pajak berhasil diupdate',
			'percentage' => round($percentage, 2),
			'tax_name' => $tax_name,
			'amount' => $amount
		));
	}
	
	/**
	 * Mengembalikan ringkasan keuangan proyek (setelah update pajak dll) untuk auto-update di view.
	 */
	public function ajax_get_summary($project_id)
	{
		$project = $this->project_model->get_by_id($project_id);
		if (!$project) {
			$this->json_response(array('status' => false), 404);
			return;
		}
		$calc = $this->project_model->calculate_summary($project_id);
		$this->json_response(array(
			'status' => true,
			'contract_value' => (float) $calc['contract_value'],
			'total_tax' => (float) $calc['total_tax'],
			'net_contract' => (float) $calc['net_contract'],
			'total_expenses' => (float) $calc['total_expenses'],
			'net_profit' => (float) $calc['net_profit'],
			'profit_percentage' => (float) $calc['profit_percentage'],
			'management_fee' => (float) $calc['management_fee']
		));
	}
	  public function get_user_id()
  {
    if (!property_exists($this, 'ion_auth') || !isset($this->ion_auth)) {
      $this->load->library('ion_auth');
    }
    return isset($this->ion_auth) ? $this->ion_auth->get_user_id() : null;
  }
}
