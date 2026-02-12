<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * REST API untuk aplikasi mobile SysKeuangan.
 * Base controller - semua endpoint API extends ini.
 */
class Api extends CI_Controller
{
	protected $user_id;
	protected $user;

	public function __construct()
	{
		parent::__construct();
		$this->output->set_content_type('application/json', 'utf-8');
		$this->load->database();
	}
	
	protected function _require_auth()
	{
		$token = $this->input->get_request_header('X-API-Token', TRUE);
		if (empty($token)) {
			$auth = $this->input->get_request_header('Authorization', TRUE);
			if ($auth && preg_match('/Bearer\s+(.+)/i', $auth, $m)) {
				$token = trim($m[1]);
			}
		}
		if (empty($token)) {
			$this->_json_response(array('success' => false, 'message' => 'Token tidak ditemukan'), 401);
			exit;
		}
		$row = $this->db->get_where('api_tokens', array(
			'token' => $token,
			'expires_at >' => date('Y-m-d H:i:s')
		))->row();
		if (!$row) {
			$this->_json_response(array('success' => false, 'message' => 'Token tidak valid atau expired'), 401);
			exit;
		}
		$this->user_id = $row->user_id;
		$this->user = $this->db->get_where('users', array('id' => $this->user_id))->row();
		if (!$this->user) {
			$this->_json_response(array('success' => false, 'message' => 'User tidak ditemukan'), 401);
			exit;
		}
	}
	
	protected function _json_response($data, $status = 200)
	{
		$this->output->set_status_header($status)
			->set_content_type('application/json', 'utf-8')
			->set_output(json_encode($data));
	}
}
