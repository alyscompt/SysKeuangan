<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	public function get_all()
	{
		$this->db->select('users.*, skpd.nama_skpd');
		$this->db->from('users');
		$this->db->join('skpd', 'skpd.id = users.skpd_id', 'left');
		return $this->db->get()->result();
	}

	public function get($id)
	{
		$this->db->select('users.*, skpd.nama_skpd');
		$this->db->from('users');
		$this->db->join('skpd', 'skpd.id = users.skpd_id', 'left');
		$this->db->where('users.id', $id);
		return $this->db->get()->row();
	}

	public function create($data)
	{
		return $this->db->insert('users', $data);
	}

	public function update($id, $data)
	{
		$this->db->where('id', $id);
		return $this->db->update('users', $data);
	}

	public function delete($id)
	{
		$this->db->where('id', $id);
		return $this->db->delete('users');
	}
}

