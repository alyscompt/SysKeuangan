<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Fee_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}
	
	public function get_by_project($project_id)
	{
		return $this->db->get_where('project_fees', array('project_id' => $project_id))->row();
	}
}
