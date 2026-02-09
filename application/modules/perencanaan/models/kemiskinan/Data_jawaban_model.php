<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Data_jawaban_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->db = $this->load->database('ugdk',true);
		$this->load->helper('data_filter');
	}

	public function get_all()
	{
		$this->db->from('data_jawaban_form_regsosek');
		$this->db->order_by('kode_variabel', 'ASC');
		$this->db->order_by('kode_jawaban', 'ASC');
		return $this->db->get()->result();
	}

	public function get($id)
	{
		$this->db->where('id', $id);
		return $this->db->get('data_jawaban_form_regsosek')->row();
	}

	/**
	 * Get isian by kode_variabel
	 * @param string $kode_variabel
	 * @return array
	 */
	public function get_by_kode_variabel($kode_variabel)
	{
		$this->db->where('kode_variabel', $kode_variabel);
		$this->db->order_by('kode_jawaban', 'ASC');
		return $this->db->get('data_jawaban_form_regsosek')->result();
	}

	/**
	 * Get isian by multiple kode_variabel
	 * @param array $kode_variabels
	 * @return array
	 */
	public function get_by_kode_variabels($kode_variabels)
	{
		if (empty($kode_variabels) || !is_array($kode_variabels)) {
			return array();
		}
		$this->db->where_in('kode_variabel', $kode_variabels);
		$this->db->order_by('kode_variabel', 'ASC');
		$this->db->order_by('kode_jawaban', 'ASC');
		return $this->db->get('data_jawaban_form_regsosek')->result();
	}

	/**
	 * Get distinct kode_variabel list
	 * @return array
	 */
	public function get_distinct_kode_variabel()
	{
		$this->db->select('kode_variabel');
		$this->db->distinct();
		$this->db->order_by('kode_variabel', 'ASC');
		$result = $this->db->get('data_jawaban_form_regsosek')->result();
		return array_column($result, 'kode_variabel');
	}

	/**
	 * Get by kode_jawaban
	 * @param string $kode_jawaban
	 * @return object
	 */
	public function get_by_kode_jawaban($kode_jawaban, $kode_variabel = null)
	{
		$this->db->where('kode_jawaban', $kode_jawaban);
		if ($kode_variabel) {
			$this->db->where('kode_variabel', $kode_variabel);
		}
		return $this->db->get('data_jawaban_form_regsosek')->row();
	}

	/**
	 * Get by multiple kode_jawaban with kode_variabel
	 * @param array $filters Array of ['kode_variabel' => '...', 'kode_jawaban' => '...']
	 * @return array
	 */
	public function get_by_filters($filters)
	{
		if (empty($filters) || !is_array($filters)) {
			return array();
		}
		
		$this->db->group_start();
		$first = true;
		foreach ($filters as $filter) {
			if (isset($filter['kode_variabel']) && isset($filter['kode_jawaban'])) {
				if (!$first) {
					$this->db->or_group_start();
				} else {
					$this->db->group_start();
					$first = false;
				}
				$this->db->where('kode_variabel', $filter['kode_variabel']);
				$this->db->where('kode_jawaban', $filter['kode_jawaban']);
				$this->db->group_end();
			}
		}
		$this->db->group_end();
		
		$this->db->order_by('kode_variabel', 'ASC');
		$this->db->order_by('kode_jawaban', 'ASC');
		return $this->db->get('data_jawaban_form_regsosek')->result();
	}

	/**
	 * Create new record
	 */
	public function create($data)
	{
		return $this->db->insert('data_jawaban_form_regsosek', $data);
	}

	/**
	 * Update record
	 */
	public function update($id, $data)
	{
		$this->db->where('id', $id);
		return $this->db->update('data_jawaban_form_regsosek', $data);
	}

	/**
	 * Delete record
	 */
	public function delete($id)
	{
		$this->db->where('id', $id);
		return $this->db->delete('data_jawaban_form_regsosek');
	}

	/**
	 * Get isian with form data (join with data_form_regsosek)
	 * @param string|array $kode_variabel Single kode_variabel or array of kode_variabels
	 * @return array
	 */
	public function get_with_form_data($kode_variabel)
	{
		$this->db->select('a.kode_variabel, a.kode_jawaban, a.nama_jawaban, b.nama_variabel, b.id_blok, b.id_sub_blok');
		$this->db->from('data_jawaban_form_regsosek a');
		$this->db->join('data_form_regsosek b', 'b.kode_variabel = a.kode_variabel', 'inner');
		
		if (is_array($kode_variabel)) {
			$this->db->where_in('a.kode_variabel', $kode_variabel);
		} else {
			$this->db->where('a.kode_variabel', $kode_variabel);
		}
		
		$this->db->order_by('a.kode_variabel', 'ASC');
		$this->db->order_by('a.kode_jawaban', 'ASC');
		
		return $this->db->get()->result();
	}
}
