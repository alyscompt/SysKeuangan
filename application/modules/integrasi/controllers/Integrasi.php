<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Integrasi extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		
		// // Ensure ion_auth is loaded
		// if (!$this->ion_auth->logged_in() || $this->ion_auth->in_group(array('admin'))) {
		// 	redirect('security/auth');
		// }
		
		// MY_Controller already checks login via ion_auth->logged_in()
		// So we only need to verify admin role
		// Check role from session (set during login) or use ion_auth as fallback
		
		
		$this->load->model('integrasi/Integrasi_model', 'integrasi_model');
	}

	public function index()
	{
		$data['import_errors'] = $this->session->flashdata('import_errors');
		$data['import_summary'] = $this->session->flashdata('import_summary');
		$data['page_title'] = 'Integrasi Data';
		$data['breadcrumb'] = array(
			array('title' => 'Integrasi', 'url' => '')
		);
		$data['content'] = $this->load->view('integrasi/index', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}

	public function import_excel()
	{
		if ($this->input->post()) {
			// Handle Excel import
			$upload_path = './uploads/excel/';
			
			// Ensure upload directory exists
			if (!is_dir($upload_path)) {
				mkdir($upload_path, 0755, true);
			}
			
			$config['upload_path'] = $upload_path;
			$config['allowed_types'] = 'xlsx|xls';
			$config['max_size'] = 5120;
			$config['overwrite'] = TRUE;
			
			$this->load->library('upload', $config);
			
			log_message('debug', 'Starting Excel import process');
			
			if ($this->upload->do_upload('file_excel')) {
				$upload_data = $this->upload->data();
				log_message('debug', 'File uploaded successfully: ' . $upload_data['full_path']);
				
				// Check for library error
				$lib_error = $this->session->userdata('import_error_message');
				if ($lib_error) {
					$this->session->set_flashdata('error', $lib_error);
					$this->session->unset_userdata('import_error_message');
					redirect('integrasi');
					return;
				}
				
				// Call import function
				$result = $this->integrasi_model->import_from_excel($upload_data['full_path']);
				
				// Get import errors and summary from session
				$import_errors = $this->session->userdata('import_errors');
				$import_summary = $this->session->userdata('import_summary');
				
				log_message('debug', 'Import result: ' . ($result ? 'success' : 'failed'));
				
				// Convert to flashdata for display
				if (!empty($import_errors)) {
					$this->session->set_flashdata('import_errors', $import_errors);
					$this->session->unset_userdata('import_errors');
				}
				if (!empty($import_summary)) {
					$this->session->set_flashdata('import_summary', $import_summary);
					$this->session->unset_userdata('import_summary');
				}
				
				if ($result) {
					$message = 'Data berhasil diimport';
					if (!empty($import_summary)) {
						$message .= ' (' . $import_summary['success'] . ' baris berhasil';
						if ($import_summary['error'] > 0) {
							$message .= ', ' . $import_summary['error'] . ' baris gagal';
						}
						$message .= ')';
					}
					$this->session->set_flashdata('success', $message);
				} else {
					$message = 'Gagal mengimport data';
					if (!empty($import_summary)) {
						if ($import_summary['error'] > 0) {
							$message .= ' (' . $import_summary['error'] . ' baris error)';
						}
						if ($import_summary['success'] == 0 && $import_summary['error'] == 0) {
							$message .= '. Tidak ada data yang dapat diimport.';
						}
					} else {
						$message .= '. Silakan cek log untuk detail error.';
					}
					$this->session->set_flashdata('error', $message);
				}
			} else {
				$upload_error = $this->upload->display_errors('', '');
				log_message('error', 'Upload error: ' . $upload_error);
				$this->session->set_flashdata('error', 'Error upload file: ' . $upload_error);
			}
			
			redirect('integrasi');
		} else {
			$data['page_title'] = 'Import Excel';
			$data['breadcrumb'] = array(
				array('title' => 'Integrasi', 'url' => 'integrasi'),
				array('title' => 'Import Excel', 'url' => '')
			);
			$data['content'] = $this->load->view('integrasi/import_excel', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function sync_bipa4()
	{
		// Sync with Bipa4 API
		$result = $this->integrasi_model->sync_from_bipa4();
		
		if ($result) {
			$this->session->set_flashdata('success', 'Data berhasil disinkronkan dari Bipa4');
		} else {
			$this->session->set_flashdata('error', 'Gagal menyinkronkan data dari Bipa4');
		}
		
		redirect('integrasi');
	}
}

