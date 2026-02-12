<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once dirname(__DIR__) . '/controllers/Api.php';

/**
 * API untuk login mobile.
 */
class Auth extends Api
{
	public function __construct()
	{
		parent::__construct();
		$this->load->library('ion_auth');
	}
	
	/**
	 * POST /api/auth/login
	 * Body: email, password
	 * Returns: { success, token, user: { id, email, name } }
	 */
	public function login()
	{
		if (strtolower($this->input->method()) !== 'post') {
			$this->_json_response(array('success' => false, 'message' => 'Method harus POST'), 405);
			return;
		}
		$email = $this->input->post('email');
		$password = $this->input->post('password');
		if (empty($email) || empty($password)) {
			$raw = @file_get_contents('php://input');
			if ($raw) {
				$json = json_decode($raw, true);
				if (is_array($json)) {
					$email = $email ?: (isset($json['email']) ? trim($json['email']) : '');
					$password = $password ?: (isset($json['password']) ? (string) $json['password'] : '');
				} else {
					parse_str($raw, $parsed);
					$email = $email ?: (isset($parsed['email']) ? trim($parsed['email']) : '');
					$password = $password ?: (isset($parsed['password']) ? (string) $parsed['password'] : '');
				}
			}
		}
		if (empty($email) || empty($password)) {
			$this->_json_response(array('success' => false, 'message' => 'Email dan password tidak boleh kosong'), 400);
			return;
		}
		$email = trim($email);
		$password = (string) $password;
		$identity = $email;
		if (strpos($email, '@') === false && $this->db->table_exists('users') && $this->db->field_exists('username', 'users')) {
			$u = $this->db->select('email')->where('username', $email)->limit(1)->get('users')->row();
			if ($u && !empty($u->email)) $identity = $u->email;
		}
		$ok = $this->ion_auth->login($identity, $password, false);
		if (!$ok) {
			$err = $this->ion_auth->errors();
			$msg = is_string($err) ? strip_tags(trim($err)) : 'Login gagal.';
			if (empty($msg)) $msg = 'Login gagal. Pastikan email dan password benar.';
			$this->_json_response(array('success' => false, 'message' => $msg), 401);
			return;
		}
		$user = $this->ion_auth->user()->row();
		if (!$user) {
			$this->_json_response(array('success' => false, 'message' => 'User tidak ditemukan'), 500);
			return;
		}
		// Catatan: 2FA tidak dicek untuk API mobile - login langsung berhasil
		$token = bin2hex(random_bytes(32));
		$expires = date('Y-m-d H:i:s', strtotime('+30 days'));
		if (!$this->db->table_exists('api_tokens')) {
			$this->ion_auth->logout();
			$this->_json_response(array('success' => false, 'message' => 'Tabel api_tokens belum ada. Jalankan migration sql_add_api_tokens.sql'), 500);
			return;
		}
		$this->db->insert('api_tokens', array(
			'user_id' => $user->id,
			'token' => $token,
			'expires_at' => $expires
		));
		$name = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
		$this->_json_response(array(
			'success' => true,
			'token' => $token,
			'expires_at' => $expires,
			'user' => array(
				'id' => (int) $user->id,
				'email' => $user->email,
				'name' => $name ?: $user->email
			)
		));
		$this->ion_auth->logout(); // Session logout, token tetap valid
	}
	
	/**
	 * POST /api/auth/logout
	 * Header: X-API-Token
	 * Invalidates the token.
	 */
	public function logout()
	{
		$this->_require_auth();
		$token = $this->input->get_request_header('X-API-Token', TRUE);
		if (empty($token)) {
			$auth = $this->input->get_request_header('Authorization', TRUE);
			if ($auth && preg_match('/Bearer\s+(.+)/i', $auth, $m)) $token = trim($m[1]);
		}
		if ($token) {
			$this->db->where('token', $token)->delete('api_tokens');
		}
		$this->_json_response(array('success' => true, 'message' => 'Berhasil logout'));
	}
}
