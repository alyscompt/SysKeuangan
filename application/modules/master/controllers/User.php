<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'admin') {
			redirect('auth/login');
		}
		$this->load->model('master/User_model', 'user_model');
		$this->load->model('master/Skpd_model', 'skpd_model');
	}

	public function index()
	{
		$data['page_title'] = 'Manajemen User';
		$data['breadcrumb'] = array(
			array('title' => 'Master Data', 'url' => ''),
			array('title' => 'User', 'url' => '')
		);
		$data['content'] = $this->load->view('master/user/index', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}

	public function datatable()
	{
		if (!$this->input->is_ajax_request()) {
			show_404();
		}

		$this->load->library('datatables');
		$this->datatables->select('users.id, users.username, users.nama, users.email, users.role, skpd.nama_skpd, users.is_active');
		$this->datatables->from('users');
		$this->datatables->join('skpd', 'skpd.id = users.skpd_id', 'left');
		
		echo $this->datatables->generate();
	}

	public function create()
	{
		if ($this->input->post()) {
			$data = array(
				'username' => $this->input->post('username'),
				'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
				'nama' => $this->input->post('nama'),
				'email' => $this->input->post('email'),
				'role' => $this->input->post('role'),
				'skpd_id' => $this->input->post('skpd_id') ? $this->input->post('skpd_id') : NULL,
				'is_active' => 1
			);

			if ($this->user_model->create($data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'User berhasil ditambahkan', 'redirect' => site_url('master/user')));
				} else {
					$this->session->set_flashdata('success', 'User berhasil ditambahkan');
					redirect('master/user');
				}
			} else {
				$message = 'Gagal menambahkan user';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('master/user/create');
				}
			}
		} else {
			$data['skpd_list'] = $this->skpd_model->get_all();
			$data['page_title'] = 'Tambah User';
			$data['breadcrumb'] = array(
				array('title' => 'Master Data', 'url' => 'master/user'),
				array('title' => 'Tambah User', 'url' => '')
			);
			$data['content'] = $this->load->view('master/user/create', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function edit($id)
	{
		$user = $this->user_model->get($id);
		if (!$user) {
			show_404();
		}

		if ($this->input->post()) {
			$data = array(
				'nama' => $this->input->post('nama'),
				'email' => $this->input->post('email'),
				'role' => $this->input->post('role'),
				'skpd_id' => $this->input->post('skpd_id') ? $this->input->post('skpd_id') : NULL,
				'is_active' => $this->input->post('is_active')
			);

			if ($this->input->post('password') && $this->input->post('password') != '') {
				$data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
			}

			if ($this->user_model->update($id, $data)) {
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'success', 'message' => 'User berhasil diupdate', 'redirect' => site_url('master/user')));
				} else {
					$this->session->set_flashdata('success', 'User berhasil diupdate');
					redirect('master/user');
				}
			} else {
				$message = 'Gagal mengupdate user';
				if ($this->input->is_ajax_request()) {
					echo json_encode(array('status' => 'error', 'message' => $message));
				} else {
					$this->session->set_flashdata('error', $message);
					redirect('master/user/edit/' . $id);
				}
			}
		} else {
			$data['user'] = $user;
			$data['skpd_list'] = $this->skpd_model->get_all();
			$data['page_title'] = 'Edit User';
			$data['breadcrumb'] = array(
				array('title' => 'Master Data', 'url' => 'master/user'),
				array('title' => 'Edit User', 'url' => '')
			);
			$data['content'] = $this->load->view('master/user/edit', $data, TRUE);
			$this->load->view('templates/duralux/layout', $data);
		}
	}

	public function delete($id)
	{
		if ($this->user_model->delete($id)) {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'success', 'message' => 'User berhasil dihapus'));
			} else {
				$this->session->set_flashdata('success', 'User berhasil dihapus');
			}
		} else {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'error', 'message' => 'Gagal menghapus user'));
			} else {
				$this->session->set_flashdata('error', 'Gagal menghapus user');
			}
		}
		
		if (!$this->input->is_ajax_request()) {
			redirect('master/user');
		}
	}
}

