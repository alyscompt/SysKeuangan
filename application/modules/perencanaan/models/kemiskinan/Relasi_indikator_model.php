<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Relasi_indikator_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->db = $this->load->database('ugdk',true);
		$this->load->helper('data_filter');
	}

	public function get_by_program($program_bantuan_id)
	{
		$this->db->select('pri.*, pi.nama as nama_indikator');
		$this->db->from('program_bantuan_relasi_indikator pri');
		$this->db->join('program_bantuan_indikator pi', 'pi.id = pri.program_indikator_id', 'inner');
		$this->db->where('pri.program_bantuan_id', $program_bantuan_id);
		return $this->db->get()->result();
	}

	public function get_indikator_ids_by_program($program_bantuan_id)
	{
		$this->db->select('program_indikator_id');
		$this->db->where('program_bantuan_id', $program_bantuan_id);
		$result = $this->db->get('program_bantuan_relasi_indikator')->result_array();
		return array_column($result, 'program_indikator_id');
	}

	public function create($data)
	{
		$user_id = $this->session->userdata('user_id');
		$data['creator_id'] = $user_id;
		$data['created_by'] = $user_id;
		$data['created_at'] = date('Y-m-d H:i:s');
		return $this->db->insert('program_bantuan_relasi_indikator', $data);
	}

	public function delete_by_program($program_bantuan_id)
	{
		$this->db->where('program_bantuan_id', $program_bantuan_id);
		return $this->db->delete('program_bantuan_relasi_indikator');
	}

	public function save_program_indikators($program_bantuan_id, $indikator_ids)
	{
		// Delete existing relations
		$this->delete_by_program($program_bantuan_id);
		
		// Insert new relations
		if (!empty($indikator_ids) && is_array($indikator_ids)) {
			$user_id = $this->session->userdata('user_id');
			$insert_data = array();
			foreach ($indikator_ids as $indikator_id) {
				$insert_data[] = array(
					'program_bantuan_id' => $program_bantuan_id,
					'program_indikator_id' => $indikator_id,
					'creator_id' => $user_id,
					'created_by' => $user_id,
					'created_at' => date('Y-m-d H:i:s')
				);
			}
			if (!empty($insert_data)) {
				return $this->db->insert_batch('program_bantuan_relasi_indikator', $insert_data);
			}
		}
		return true;
	}

	/**
	 * Save program indikator with isian (kode_jawaban from data_jawaban_form_regsosek)
	 * @param int $program_bantuan_id
	 * @param array $indikator_data Array of ['indikator_id' => ..., 'kode_jawaban_ids' => [...]]
	 * @return bool
	 */
	public function save_program_indikators_with_isian($program_bantuan_id, $indikator_data)
	{
		// Delete existing relations
		$this->delete_by_program($program_bantuan_id);
		
		// Insert new relations with isian
		if (!empty($indikator_data) && is_array($indikator_data)) {
			$user_id = $this->session->userdata('user_id');
			$insert_data = array();
			
			foreach ($indikator_data as $data) {
				$indikator_id = isset($data['indikator_id']) ? $data['indikator_id'] : null;
				$kode_jawaban_ids = isset($data['kode_jawaban_ids']) && is_array($data['kode_jawaban_ids']) 
					? $data['kode_jawaban_ids'] : array();
				
				if ($indikator_id) {
					// If no isian selected, just save the indikator relation
					if (empty($kode_jawaban_ids)) {
						$insert_data[] = array(
							'program_bantuan_id' => $program_bantuan_id,
							'program_indikator_id' => $indikator_id,
							'kode_jawaban' => null,
							'creator_id' => $user_id,
							'created_by' => $user_id,
							'created_at' => date('Y-m-d H:i:s')
						);
					} else {
						// Save relation for each selected kode_jawaban
						foreach ($kode_jawaban_ids as $kode_jawaban) {
							$insert_data[] = array(
								'program_bantuan_id' => $program_bantuan_id,
								'program_indikator_id' => $indikator_id,
								'kode_jawaban' => $kode_jawaban,
								'creator_id' => $user_id,
								'created_by' => $user_id,
								'created_at' => date('Y-m-d H:i:s')
							);
						}
					}
				}
			}
			
			if (!empty($insert_data)) {
				return $this->db->insert_batch('program_bantuan_relasi_indikator', $insert_data);
			}
		}
		return true;
	}

	/**
	 * Get indikator with isian by program
	 * @param int $program_bantuan_id
	 * @return array Array of ['indikator_id' => ..., 'kode_jawaban' => [...]]
	 */
	public function get_indikator_with_isian_by_program($program_bantuan_id)
	{
		// Check if kode_jawaban field exists in relasi table
		$fields = $this->db->list_fields('program_bantuan_relasi_indikator');
		$has_kode_jawaban = in_array('kode_jawaban', $fields);
		
		$this->db->select('pri.program_indikator_id, pi.nama as nama_indikator');
		if ($has_kode_jawaban) {
			$this->db->select('pri.kode_jawaban');
		}
		// Check if kode_variabel exists in indikator table
		$indikator_fields = $this->db->list_fields('program_bantuan_indikator');
		if (in_array('kode_variabel', $indikator_fields)) {
			$this->db->select('pi.kode_variabel');
		}
		$this->db->from('program_bantuan_relasi_indikator pri');
		$this->db->join('program_bantuan_indikator pi', 'pi.id = pri.program_indikator_id', 'inner');
		$this->db->where('pri.program_bantuan_id', $program_bantuan_id);
		$result = $this->db->get()->result();
		
		$grouped = array();
		foreach ($result as $row) {
			$indikator_id = $row->program_indikator_id;
			if (!isset($grouped[$indikator_id])) {
				$grouped[$indikator_id] = array(
					'indikator_id' => $indikator_id,
					'nama_indikator' => $row->nama_indikator,
					'kode_variabel' => isset($row->kode_variabel) ? $row->kode_variabel : null,
					'kode_jawaban' => array()
				);
			}
			if ($has_kode_jawaban && !empty($row->kode_jawaban)) {
				$grouped[$indikator_id]['kode_jawaban'][] = $row->kode_jawaban;
			}
		}
		
		return array_values($grouped);
	}

	/**
	 * Get kode_jawaban by program and indikator
	 * @param int $program_bantuan_id
	 * @param int $indikator_id
	 * @return array
	 */
	public function get_kode_jawaban_by_program_indikator($program_bantuan_id, $indikator_id)
	{
		$this->db->select('kode_jawaban');
		$this->db->where('program_bantuan_id', $program_bantuan_id);
		$this->db->where('program_indikator_id', $indikator_id);
		$this->db->where('kode_jawaban IS NOT NULL');
		$result = $this->db->get('program_bantuan_relasi_indikator')->result_array();
		return array_column($result, 'kode_jawaban');
	}

	public function delete($id)
	{
		$this->db->where('id', $id);
		return $this->db->delete('program_bantuan_relasi_indikator');
	}

	/**
	 * Save program indikator with isian using indikator_isian_id
	 * @param int $program_bantuan_id
	 * @param array $indikator_data Array of ['indikator_id' => ..., 'indikator_isian_ids' => [...]]
	 * @return bool
	 */
	 function cek_qtable()
        {
              return  $this->db->last_query();
        }
	public function save_program_indikators_with_isian_ids($program_bantuan_id, $indikator_data)
	{
		// Delete existing relations
		$this->delete_by_program($program_bantuan_id);
		
		// Check if indikator_isian_id field exists in table
		$fields = $this->db->list_fields('program_bantuan_relasi_indikator');
		$has_indikator_isian_id = in_array('indikator_isian_id', $fields);
		
		// Insert new relations with isian
		if (!empty($indikator_data) && is_array($indikator_data)) {
			$user_id = $this->session->userdata('user_id');
			$insert_data = array();
			
			foreach ($indikator_data as $data) {
				$indikator_id = isset($data['indikator_id']) ? $data['indikator_id'] : null;
				$indikator_isian_ids = isset($data['indikator_isian_ids']) && is_array($data['indikator_isian_ids']) 
					? $data['indikator_isian_ids'] : array();
				
				if ($indikator_id) {
					if ($has_indikator_isian_id) {
						// If no isian selected, just save the indikator relation
						if (empty($indikator_isian_ids)) {
							$insert_data[] = array(
								'program_bantuan_id' => $program_bantuan_id,
								'program_indikator_id' => $indikator_id,
								'indikator_isian_id' => null,
								'creator_id' => $user_id,
								'created_by' => $user_id,
								'created_at' => date('Y-m-d H:i:s')
							);
						} else {
							// Save relation for each selected indikator_isian_id
							foreach ($indikator_isian_ids as $indikator_isian_id) {
								$insert_data[] = array(
									'program_bantuan_id' => $program_bantuan_id,
									'program_indikator_id' => $indikator_id,
									'indikator_isian_id' => $indikator_isian_id,
									'creator_id' => $user_id,
									'created_by' => $user_id,
									'created_at' => date('Y-m-d H:i:s')
								);
							}
						}
					} else {
						// Fallback: if field doesn't exist, just save indikator relation
						$insert_data[] = array(
							'program_bantuan_id' => $program_bantuan_id,
							'program_indikator_id' => $indikator_id,
							'creator_id' => $user_id,
							'created_by' => $user_id,
							'created_at' => date('Y-m-d H:i:s')
						);
					}
				}
			}
			
			if (!empty($insert_data)) {
				return $this->db->insert_batch('program_bantuan_relasi_indikator', $insert_data);
			}
		}
		return true;
	}

	/**
	 * Get indikator with isian IDs by program
	 * @param int $program_bantuan_id
	 * @return array Array of ['indikator_id' => ..., 'indikator_isian_ids' => [...]]
	 */
	 public function get_indikator_with_isian_ids_by_program($program_bantuan_id)
    {
        // Check if indikator_isian_id field exists in table
        $fields = $this->db->list_fields('program_bantuan_relasi_indikator');
        $has_indikator_isian_id = in_array('indikator_isian_id', $fields);
        
        if ($has_indikator_isian_id) {
            $this->db->select('pri.program_indikator_id, pri.indikator_isian_id, pi.nama as nama_indikator');
            $this->db->from('program_bantuan_relasi_indikator pri');
            $this->db->join('program_bantuan_indikator pi', 'pi.id = pri.program_indikator_id', 'inner');
            $this->db->where('pri.program_bantuan_id', $program_bantuan_id);
            $result = $this->db->get()->result();
            
            $grouped = array();
            foreach ($result as $row) {
                $indikator_id = $row->program_indikator_id;
                if (!isset($grouped[$indikator_id])) {
                    $grouped[$indikator_id] = array(
                        'indikator_id' => $indikator_id,
                        'nama_indikator' => $row->nama_indikator,
                        'indikator_isian_ids' => array()
                    );
                }
                if (!empty($row->indikator_isian_id)) {
                    $grouped[$indikator_id]['indikator_isian_ids'][] = $row->indikator_isian_id;
                }
            }
            
            return array_values($grouped);
        } else {
            // Fallback: return empty array if field doesn't exist
            return array();
        }
    }
}
