<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tte_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	public function get_all()
	{
		$this->db->select('tte.*, users.nama as nama_user');
		$this->db->from('tte');
		$this->db->join('users', 'users.id = tte.user_id');
		$this->db->order_by('tte.created_at', 'DESC');
		return $this->db->get()->result();
	}
}

