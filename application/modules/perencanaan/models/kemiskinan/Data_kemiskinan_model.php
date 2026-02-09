<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Data_kemiskinan_model extends CI_Model
{
	// Mapping indikator isian ke field di pronangkis_data_potensi_sasaran
	// Ini akan diupdate berdasarkan nama indikator isian yang ada
	private $indikator_field_mapping = array();
	
	public function __construct()
	{
		parent::__construct();
		$this->db = $this->load->database('ugdk',true);
		$this->load->helper('data_filter');
		// Load model will be done when needed to avoid circular dependency
		
		// Initialize mapping - akan diupdate dari database atau config
		$this->load_indikator_mapping();
	}
	
	/**
	 * Load mapping indikator isian ke field dari database
	 * Mapping disimpan di field 'nama' indikator isian yang berisi nama field target
	 * Atau bisa juga disimpan di config file
	 */
	private function load_indikator_mapping()
	{
		// Get all indikator isian dan buat mapping berdasarkan nama
		// Asumsi: nama indikator isian mengandung atau sama dengan nama field di pronangkis_data_potensi_sasaran
		// Contoh: "Status Pernikahan" -> "STAT_KWN", "Jenis Kelamin" -> "JENIS_KLMIN"
		
		// Basic mapping based on common field patterns
		// This should be loaded from a config table or config file in production
		$mapping_config = array(
			'status_pernikahan' => 'STAT_KWN',
			'jenis_kelamin' => 'JENIS_KLMIN',
			'umur' => 'r407_umur',
			'status_hubungan_kepala_keluarga' => 'r409_status_hubungan_dengan_kepala_keluarga',
			'hamil' => 'r410_jika_merupakan_wanita_apakah_saat_ini_sedang_hamil',
			'kartu_identitas' => 'r411_apakah_memiliki_kartu_identitas',
			'partisipasi_sekolah' => 'r412_partisipasi_sekolah',
			'jenjang_pendidikan' => 'r413_jenjang_pendidikan_tertinggi_yang_pernah_sedang_diduduki',
			'kelas_tertinggi' => 'r414_kelas_tertinggi_yang_pernah/sedang_diduduki',
			'ijazah_sttb' => 'r415_ijazah_sttb_tertinggi_yang_dimiliki',
			'bekerja' => 'r416a_apakah_bekerja_membantu_bekerja_selama_seminggu_yang_lalu',
			'jam_bekerja' => 'r416b_berapa_jam_bekerja',
			'lapangan_usaha' => 'r417_lapangan_usaha_dari_pekerjaan_utama',
			'status_pekerjaan' => 'r418_status_dalam_pekerjaan_utama',
			'npwp' => 'r419_apakah_memiliki_npwp',
			'usaha_sendiri' => 'r420a_apakah_memiliki_usaha_sendiri_bersama',
			'jumlah_usaha' => 'r420b_berapa_jumlah_usaha_sendiri_bersama_yang_dimiliki',
			'lapangan_usaha_utama' => 'r421_apakah_lapangan_usaha_dari_usaha_utama_tersebut',
			'pekerja_dibayar' => 'r422_jumlah_pekerja_yang_dibayar_pada_usaha_utama',
			'pekerja_tidak_dibayar' => 'r423_jumlah_pekerja_yang_tidak_dibayar_pada_usaha_utama',
			'perizinan_usaha' => 'r424_kepemilikan_perizinan_usaha_utama',
			'omzet_usaha' => 'r425_omzet_usaha_utama_perbulan',
			'internet_usaha' => 'r426_penggunaan_internet_dalam_kegiatan_usaha_utama',
			'kondisi_gizi' => 'r427_kondisi_gizi_anak_dari_pemeriksaan_3_bulan_terakhir',
			'gangguan_penglihatan' => 'r428a_apakah_mengalami_kesulitan_gangguan_penglihatan',
			'gangguan_pendengaran' => 'r428b_apakah_mengalami_kesulitan_gangguan_pendengaran',
			'gangguan_berjalan' => 'r428c_apakah_mengalami_kesulitan_gangguan_berjalan',
			'gangguan_tangan' => 'r428d_apakah_mengalami_kesulitan_gangguan_menggunakan_tangan',
			'gangguan_belajar' => 'r428e_apakah_mengalami_kesulitan_gangguan_dalam_belajar',
			'gangguan_perilaku' => 'r428f_apakah_mengalami_kesulitan_mengendalikan_perilaku',
			'gangguan_komunikasi' => 'r428g_apakah_mengalami_kesulitan_gangguan_berkomunikasi',
			'gangguan_mengurus_diri' => 'r428h_apakah_mengalami_kesulitan_gangguan_mengurus_diri_sendiri',
			'gangguan_ingat' => 'r428i_apakah_mengalami_kesulitan_gangguan_mengingat',
			'gangguan_depresi' => 'r428j_seberapa_sering_mengalami_gangguan_kesedihan_depresi',
			'caregiver' => 'r429_apakah_memiliki_caregiver_pemberi_rawat_pengasuh/wali',
			'keluhan_kesehatan' => 'r430_apakah_memiliki_keluhan_kesehatan_kronis_menahun',
			'jaminan_kesehatan' => 'r431a_satu_tahun_terakhir_apakah_memiliki_jaminan_kesehatan',
			'program_pra_kerja' => 'r431b_dalam_1_tahun_terakhir_apakah_ikut_program_pra_kerja',
			'program_kur' => 'r431c_dalam_1_tahun_terakhir_apakah_ikut_program_kur',
			'program_umi' => 'r431d_dalam_1_tahun_terakhir_apakah_ikut_program_umi',
			'program_pip' => 'r431e_dalam_1_tahun_terakhir_apakah_ikut_program_pip',
			'jaminan_tenagakerja' => 'r431f_dalam_1_tahun_terakhir_apakah_memiliki_jaminan_tenagakerja',
			'status_keluarga' => 'status_keluarga',
			'status_kesejahteraan' => 'status_kesejahteraan',
			// Mapping untuk kolom rumah tangga
			'status_kepemilikan_bangunan' => 'r301a_status_kepemilikan_bangunan_tempat_tinggal_yang_ditempati',
			'jenis_bukti_kepemilikan' => 'r301b_apa_jenis_bukti_kepemilikan_tanah_bangunan_tempat_tinggal',
			'luas_lantai' => 'r302_luas_lantai_bangunan_tempat_tinggal',
			'jenis_lantai_terluas' => 'r303_jenis_lantai_terluas',
			'jenis_dinding_terluas' => 'r304_jenis_dinding_terluas',
			'jenis_atap_terluas' => 'r305_jenis_atap_terluas',
			'sumber_air_minum_utama' => 'r306a_sumber_air_minum_utama',
			'jarak_sumber_air' => 'r306b_jarak_sumber_air_minum_tempat_kotoran_tinja',
			'sumber_penerangan_utama' => 'r307a_sumber_penerangan_utama',
			'bahan_bakar_memasak' => 'r308_bahan_bakar_energi_utama_untuk_memasak',
			'fasilitas_tempat_bak' => 'r309a_kepemilikan_penggunaan_fasilitas_tempat_bak',
			'jenis_kloset' => 'r309b_jenis_kloset'
		);
		
		// Load from indikator isian table - assume nama contains field mapping info
		// Or create a separate mapping table in the future
		$this->indikator_field_mapping = $mapping_config;
	}
	
	/**
	 * Get field mapping untuk indikator isian
	 * @param int $indikator_isian_id
	 * @return array|null Array dengan 'field' dan 'value' atau null jika tidak ditemukan
	 */
	public function get_indikator_field_mapping($indikator_isian_id)
	{
		// Load model jika belum di-load
		if (!isset($this->indikator_isian_model)) {
			$this->load->model('perencanaan/kemiskinan/Indikator_isian_model', 'indikator_isian_model');
		}
		if (!isset($this->indikator_model)) {
			$this->load->model('perencanaan/kemiskinan/Indikator_model', 'indikator_model');
		}
		
		$indikator_isian = $this->indikator_isian_model->get($indikator_isian_id);
		if (!$indikator_isian || !isset($indikator_isian->indikator_id)) {
			return null;
		}
		
		// Get indikator to find kode_variabel or mapping
		$indikator = $this->indikator_model->get($indikator_isian->indikator_id);
		if (!$indikator) {
			return null;
		}
		
		$field_name = null;
		
		// Method 1: Use kode_variabel from indikator if available (most reliable)
		if (isset($indikator->kode_variabel) && !empty($indikator->kode_variabel)) {
			// Check if kode_variabel matches a column name (like r303, r304, etc.)
			$kode_variabel = $indikator->kode_variabel;
			
			// Check if field exists in table
			$db_temp = $this->load->database('ugdk', true);
			$table_fields = $db_temp->list_fields('pronangkis_data_potensi_sasaran');
			$db_temp->reset_query();
			
			if (in_array($kode_variabel, $table_fields)) {
				$field_name = $kode_variabel;
			} else {
				// Try case-insensitive match
				foreach ($table_fields as $field) {
					if (strtolower($field) == strtolower($kode_variabel)) {
						$field_name = $field;
						break;
					}
				}
			}
		}
		
		// Method 2: Use mapping config based on indikator nama
		if (!$field_name && isset($indikator->nama)) {
			$indikator_nama_lower = strtolower(str_replace(' ', '_', $indikator->nama));
			if (isset($this->indikator_field_mapping[$indikator_nama_lower])) {
				$field_name = $this->indikator_field_mapping[$indikator_nama_lower];
			}
		}
		
		// Method 3: Try mapping based on isian nama (fallback)
		if (!$field_name) {
			$nama_lower = strtolower(str_replace(' ', '_', $indikator_isian->nama));
			if (isset($this->indikator_field_mapping[$nama_lower])) {
				$field_name = $this->indikator_field_mapping[$nama_lower];
			}
		}
		
		if ($field_name) {
			return array(
				'field' => $field_name,
				'value' => $indikator_isian->nama // Nilai yang akan dicocokkan dengan data di kolom
			);
		}
		
		return null;
	}
	
	public function get_all($limit = null, $offset = null)
	{
		$this->db->from('pronangkis_data_potensi_sasaran');
		if ($limit) {
			$this->db->limit($limit, $offset);
		}
		return $this->db->get()->result();
	}
	
	public function get($id_sasaran)
	{
		$this->db->where('id_sasaran', $id_sasaran);
		return $this->db->get('pronangkis_data_potensi_sasaran')->row();
	}
	public function cekLastQuery(){
		return $this->db->last_query();
	}
	
	/**
	 * Get indikator isian details for mapping
	 */
	private function get_indikator_isians($indikator_isian_ids)
	{
		if (empty($indikator_isian_ids) || !is_array($indikator_isian_ids)) {
			return array();
		}
		
		// Use a separate query builder instance to avoid interfering with main query
		$db_temp = $this->load->database('ugdk', true);
		$db_temp->select('id, nama, indikator_id');
		$db_temp->where_in('id', $indikator_isian_ids);
		$result = $db_temp->get('program_bantuan_indikator_isian')->result();
		
		return $result;
	}
	
	/**
	 * Apply indikator filters to query
	 * @param object $query CI_DB_query_builder
	 * @param array $indikator_isian_ids Array of indikator isian IDs
	 * @param string $logic 'and' or 'or'
	 * @return object CI_DB_query_builder
	 */
	public function apply_indikator_filters($query, $indikator_isian_ids, $logic = 'and')
	{
		if (empty($indikator_isian_ids) || !is_array($indikator_isian_ids)) {
			return $query;
		}
		
		// Get indikator isian details
		$indikator_isians = $this->get_indikator_isians($indikator_isian_ids);
		
		if (empty($indikator_isians)) {
			return $query;
		}
		
		// Group by field name to handle multiple values for same field
		$field_filters = array();
		foreach ($indikator_isians as $indikator) {
			$mapping = $this->get_indikator_field_mapping($indikator->id);
			if ($mapping && isset($mapping['field'])) {
				$field = $mapping['field'];
				$value = isset($mapping['value']) ? $mapping['value'] : $indikator->nama;
				
				if (!isset($field_filters[$field])) {
					$field_filters[$field] = array();
				}
				$field_filters[$field][] = $value;
			}
		}
		
		if (empty($field_filters)) {
			return $query;
		}
		
		// Apply filters based on logic
		if ($logic == 'or') {
			$query->group_start();
			$first = true;
			foreach ($field_filters as $field => $values) {
				if (!$first) {
					$query->or_group_start();
				} else {
					$query->group_start();
					$first = false;
				}
				// For OR logic, check if field matches any of the values
				$query->where_in('pds.' . $field, $values);
				$query->group_end();
			}
			$query->group_end();
		} else {
			// AND logic - all conditions must be met
			foreach ($field_filters as $field => $values) {
				// For AND logic, check if field matches any of the values (within same field, use OR)
				$query->where_in('pds.' . $field, $values);
			}
		}
		
		return $query;
	}
	
	/**
	 * Get filtered data dengan complex filter logic
	 * @param array $filters Filter configuration
	 * @return array Filtered data
	 */
	public function get_filtered($filters = array())
	{
		$this->db->select('pds.*');
		$this->db->from('pronangkis_data_potensi_sasaran pds');
		
		// Apply program filter if specified
		if (isset($filters['program_bantuan_id']) && !empty($filters['program_bantuan_id'])) {
			// Try to use new method with kode_variabel and kode_jawaban
			$filter_data = $this->get_indikator_filter_data_by_program($filters['program_bantuan_id']);
			
			if (!empty($filter_data)) {
				// Use new filter method with kode_variabel and kode_jawaban
				$logic = isset($filters['indikator_logic']) ? $filters['indikator_logic'] : 'and';
				$this->apply_kode_variabel_filters($this->db, $filter_data, $logic);
			} else {
				// Fallback to old method using indikator_isian_ids
				$indikator_isian_ids = $this->get_indikator_isian_ids_by_program($filters['program_bantuan_id']);
				
				// Apply indikator filters
				if (!empty($indikator_isian_ids)) {
					$logic = isset($filters['indikator_logic']) ? $filters['indikator_logic'] : 'and';
					$this->apply_indikator_filters($this->db, $indikator_isian_ids, $logic);
				}
			}
		}
		
		// Apply direct indikator isian filter if specified
		if (isset($filters['indikator_isian_ids']) && !empty($filters['indikator_isian_ids'])) {
			$logic = isset($filters['indikator_logic']) ? $filters['indikator_logic'] : 'and';
			$this->apply_indikator_filters($this->db, $filters['indikator_isian_ids'], $logic);
		}
		
		// Apply complex grouping if specified
		if (isset($filters['indikator_groups']) && is_array($filters['indikator_groups']) && !empty($filters['indikator_groups'])) {
			$this->db->group_start();
			$group_logic = isset($filters['group_logic']) ? $filters['group_logic'] : 'or';
			
			foreach ($filters['indikator_groups'] as $group) {
				if (isset($group['indikator_isian_ids']) && !empty($group['indikator_isian_ids'])) {
					if ($group_logic == 'and') {
						$this->db->group_start();
						$group_inner_logic = isset($group['logic']) ? $group['logic'] : 'and';
						$this->apply_indikator_filters($this->db, $group['indikator_isian_ids'], $group_inner_logic);
						$this->db->group_end();
					} else {
						$this->db->or_group_start();
						$group_inner_logic = isset($group['logic']) ? $group['logic'] : 'and';
						$this->apply_indikator_filters($this->db, $group['indikator_isian_ids'], $group_inner_logic);
						$this->db->group_end();
					}
				}
			}
			$this->db->group_end();
		}
		
		// Apply additional filters
		if (isset($filters['additional_filters']) && is_array($filters['additional_filters'])) {
			foreach ($filters['additional_filters'] as $field => $value) {
				if (!empty($value)) {
					$this->db->where('pds.' . $field, $value);
				}
			}
		}
		
		return $this->db->get()->result();
	}
	
	/**
	 * Get by ID with alias
	 */
	public function get_by_id($id_sasaran)
	{
		return $this->get($id_sasaran);
	}
	
	/**
	 * Datatable dengan complex filtering
	 */
	public function datatable($filters = array())
	{
		try {
			$draw = intval($this->input->post("draw")) ? intval($this->input->post("draw")) : 1;
			$start = intval($this->input->post("start")) ? intval($this->input->post("start")) : 0;
			$length = intval($this->input->post("length")) ? intval($this->input->post("length")) : 10;
			$search = $this->input->post("search");
			$search_value = (isset($search["value"]) && !empty($search["value"])) ? $search["value"] : "";
			
			// Merge filters from POST data
			$post_filters = array();
			if ($this->input->post('filter_program_bantuan_id')) {
				$post_filters['program_bantuan_id'] = $this->input->post('filter_program_bantuan_id');
			}
			if ($this->input->post('filter_indikator_isian_ids')) {
				$post_filters['indikator_isian_ids'] = is_array($this->input->post('filter_indikator_isian_ids')) 
					? $this->input->post('filter_indikator_isian_ids') 
					: explode(',', $this->input->post('filter_indikator_isian_ids'));
			}
			if ($this->input->post('filter_indikator_logic')) {
				$post_filters['indikator_logic'] = $this->input->post('filter_indikator_logic');
			}
			
			$filters = array_merge($filters, $post_filters);
			
			// Load Go API Service library - semua filter dan select dilakukan di API
			$this->load->library('Go_api_service');
			$api_params = array();
			
			// Map filters to API parameters
			if (isset($filters['program_bantuan_id']) && !empty($filters['program_bantuan_id'])) {
				// Ensure program_id is sent as integer
				$program_id = intval($filters['program_bantuan_id']);
				if ($program_id > 0) {
					$api_params['program_id'] = $program_id;
					log_message('info', 'Data_kemiskinan: ✅ Sending program_id filter: ' . $program_id);
				} else {
					log_message('error', 'Data_kemiskinan: ⚠️ Invalid program_bantuan_id: ' . $filters['program_bantuan_id']);
				}
			} else {
				log_message('info', 'Data_kemiskinan: ℹ️ No program_bantuan_id filter provided');
			}
			
			if (isset($filters['indikator_logic']) && !empty($filters['indikator_logic'])) {
				$api_params['indikator_logic'] = $filters['indikator_logic'];
				log_message('info', 'Data_kemiskinan: ✅ Sending indikator_logic: ' . $api_params['indikator_logic']);
			} else {
				// Default to 'and' if not provided
				$api_params['indikator_logic'] = 'and';
				log_message('info', 'Data_kemiskinan: ℹ️ Using default indikator_logic: and');
			}
			
			// Log all API parameters for debugging
			log_message('info', 'Data_kemiskinan: 📤 API params being sent: ' . json_encode($api_params));
			
			// Add search parameter if exists (search by name)
			if (!empty($search_value)) {
				$api_params['name'] = $search_value;
			}
			
			// Calculate page and per_page for pagination
			$page = floor($start / $length) + 1;
			if ($page < 1) $page = 1;
			$api_params['page'] = $page;
			$api_params['per_page'] = $length;
			
			// Call API - semua filter dan select dilakukan di API
			$api_response = $this->go_api_service->get_sasaran($api_params);
			
			// Check if API response is valid
			if ($api_response === false || !is_array($api_response)) {
				// API call failed - invalid response
				log_message('error', 'Go API Service call failed - invalid response');
				$error_message = "Failed to fetch data from API service";
				if (is_array($api_response) && isset($api_response['message'])) {
					$error_message = $api_response['message'];
				}
				$output = array(
					"draw" => $draw,
					"recordsTotal" => 0,
					"recordsFiltered" => 0,
					"data" => array(),
					"error" => $error_message
				);
				
				// Add debug info in development
				if (ENVIRONMENT === 'development') {
					$output['debug'] = array(
						"source" => "go_api_service",
						"api_params" => $api_params,
						"api_response" => $api_response,
						"error_type" => "invalid_response"
					);
				}
			} else if (isset($api_response['status']) && $api_response['status'] === true) {
				// Convert API response to DataTables format
				$output = $this->go_api_service->convert_to_datatable_format($api_response, $draw);
				
				// Log filter status and validate
				$has_program_filter = isset($api_params['program_id']) && !empty($api_params['program_id']);
				$total_rows_from_api = isset($api_response['total_rows']) ? $api_response['total_rows'] : 0;
				
				if ($has_program_filter) {
					$program_id = $api_params['program_id'];
					log_message('info', 'Data_kemiskinan: ✅ Filter requested for program_id: ' . $program_id . ', Total rows returned: ' . $total_rows_from_api);
					
					// Check if filter seems to be working (total_rows should be less than total if filter works)
					// If total_rows is still very high (>500k), filter is likely not working
					if ($total_rows_from_api > 500000) {
						log_message('error', 'Data_kemiskinan: ❌ WARNING - Filter may not be working! program_id: ' . $program_id . ', but total_rows is very high: ' . $total_rows_from_api);
						log_message('error', 'Data_kemiskinan: This suggests the API Go service is not applying the filter correctly. Please check API logs.');
					} else {
						log_message('info', 'Data_kemiskinan: ✅ Filter appears to be working - total_rows reduced to: ' . $total_rows_from_api);
					}
				} else {
					log_message('info', 'Data_kemiskinan: ℹ️ No program filter applied - returning all data');
				}
				
				// Add debug info if needed
				if (ENVIRONMENT === 'development') {
					$output['debug'] = array(
						"source" => "go_api_service",
						"api_params" => $api_params,
						"api_response_status" => $api_response['status'],
						"api_message" => isset($api_response['message']) ? $api_response['message'] : '',
						"total_rows" => $total_rows_from_api,
						"has_program_filter" => $has_program_filter,
						"filter_applied" => $has_program_filter ? "Yes (program_id: " . $api_params['program_id'] . ")" : "No",
						"filter_working" => $has_program_filter ? ($total_rows_from_api < 500000 ? "Yes" : "No (total_rows too high)") : "N/A"
					);
				}
			} else {
				// API returned error status
				$error_message = isset($api_response['message']) ? $api_response['message'] : "API service returned an error";
				log_message('error', 'Go API Service error: ' . $error_message);
				
				$output = array(
					"draw" => $draw,
					"recordsTotal" => 0,
					"recordsFiltered" => 0,
					"data" => array(),
					"error" => $error_message
				);
				
				// Add debug info in development
				if (ENVIRONMENT === 'development') {
					$output['debug'] = array(
						"source" => "go_api_service",
						"api_params" => $api_params,
						"api_response" => $api_response,
						"error_type" => "api_error_status"
					);
				}
			}
			
		} catch (Exception $e) {
			log_message('error', 'Data_kemiskinan datatable error: ' . $e->getMessage());
			$output = array(
				"draw" => isset($draw) ? $draw : 1,
				"recordsTotal" => 0,
				"recordsFiltered" => 0,
				"data" => array(),
				"error" => "An error occurred while processing your request: " . $e->getMessage()
			);
		}
		
		return $output;
	}
	
	/**
	 * Get indikator isian IDs by program - mengambil indikator_isian_id yang dipilih di program
	 */
	private function get_indikator_isian_ids_by_program($program_bantuan_id)
	{
		// Use a separate query builder instance to avoid interfering with main query
		$db_temp = $this->load->database('ugdk', true);
		
		// Check if indikator_isian_id field exists in relasi table
		$fields = $db_temp->list_fields('program_bantuan_relasi_indikator');
		$has_indikator_isian_id = in_array('indikator_isian_id', $fields);
		
		if ($has_indikator_isian_id) {
			// Get indikator_isian_id yang dipilih untuk program ini
			$db_temp->select('indikator_isian_id');
			$db_temp->where('program_bantuan_id', $program_bantuan_id);
			$db_temp->where('indikator_isian_id IS NOT NULL');
			$result = $db_temp->get('program_bantuan_relasi_indikator')->result_array();
			
			$indikator_isian_ids = array_filter(array_column($result, 'indikator_isian_id'));
			return array_values($indikator_isian_ids);
		} else {
			// Fallback: Get all indikator IDs from program, then get all isian for those indikators
			$db_temp->select('program_indikator_id');
			$db_temp->where('program_bantuan_id', $program_bantuan_id);
			$indikator_ids_result = $db_temp->get('program_bantuan_relasi_indikator')->result_array();
			$indikator_ids = array_column($indikator_ids_result, 'program_indikator_id');
			
			if (empty($indikator_ids)) {
				return array();
			}
			
			// Reset query builder for next query
			$db_temp->reset_query();
			
			// Get indikator isian IDs for these indikators
			$db_temp->select('id');
			$db_temp->where_in('indikator_id', $indikator_ids);
			$result = $db_temp->get('program_bantuan_indikator_isian')->result_array();
			
			return array_column($result, 'id');
		}
	}

	/**
	 * Public: get filter data by program (untuk diteruskan ke API Go bila Go tidak akses ugdk)
	 * Coba get_indikator_filter_data_by_program dulu, fallback get_filter_data_from_trx_only (query sama dengan get_indikator_isian_by_program).
	 * @param int $program_bantuan_id
	 * @return array Array of ['kode_variabel' => [...nama_jawaban], ...]
	 */
	public function get_filter_data_by_program($program_bantuan_id)
	{
		$filter_data = $this->get_indikator_filter_data_by_program($program_bantuan_id);
		if (!empty($filter_data)) {
			return $filter_data;
		}
		return $this->get_filter_data_from_trx_only($program_bantuan_id);
	}

	/**
	 * Ambil filter data hanya dari trx + data_jawaban (query sama dengan get_indikator_isian_by_program di controller)
	 * @param int $program_bantuan_id
	 * @return array
	 */
	public function get_filter_data_from_trx_only($program_bantuan_id)
	{
		$db_temp = $this->load->database('ugdk', true);
		$db_temp->select('data_jawaban_form_regsosek.kode_variabel, data_jawaban_form_regsosek.nama_jawaban');
		$db_temp->from('pronangkis_potensi_sasaran_indikator_trx');
		$db_temp->join('data_jawaban_form_regsosek', 'pronangkis_potensi_sasaran_indikator_trx.id_jawaban = data_jawaban_form_regsosek.id', 'inner');
		$db_temp->where('pronangkis_potensi_sasaran_indikator_trx.id_bantuan', (int) $program_bantuan_id);
		$db_temp->where('data_jawaban_form_regsosek.kode_variabel IS NOT NULL');
		$db_temp->where('data_jawaban_form_regsosek.kode_variabel !=', '');
		$db_temp->where('data_jawaban_form_regsosek.nama_jawaban IS NOT NULL');
		$db_temp->where('data_jawaban_form_regsosek.nama_jawaban !=', '');
		$db_temp->group_by('data_jawaban_form_regsosek.kode_variabel, data_jawaban_form_regsosek.nama_jawaban');
		$result = $db_temp->get()->result();
		$filter_data = array();
		foreach ($result as $row) {
			$kode = trim($row->kode_variabel);
			$nama = trim($row->nama_jawaban);
			if ($kode === '' || $nama === '') continue;
			if (!isset($filter_data[$kode])) $filter_data[$kode] = array();
			if (!in_array($nama, $filter_data[$kode])) $filter_data[$kode][] = $nama;
		}
		return $filter_data;
	}

	/**
	 * Get indikator filter data by program (kode_variabel and nama_jawaban)
	 * Menggunakan query dari tabel pronangkis_potensi_sasaran_indikator_trx atau program_bantuan_relasi_indikator
	 * Mengambil nama_jawaban dari data_jawaban_form_regsosek untuk digunakan sebagai filter
	 * @param int $program_bantuan_id
	 * @return array Array of ['kode_variabel' => [...nama_jawaban], ...]
	 */
	private function get_indikator_filter_data_by_program($program_bantuan_id)
	{
		// Load Relasi_indikator_model if not loaded
		if (!isset($this->relasi_indikator_model)) {
			$this->load->model('perencanaan/kemiskinan/Relasi_indikator_model', 'relasi_indikator_model');
		}
		
		// Load Data_jawaban_model if not loaded
		if (!isset($this->data_jawaban_model)) {
			$this->load->model('perencanaan/kemiskinan/Data_jawaban_model', 'data_jawaban_model');
		}
		
		// Use a separate query builder instance to avoid interfering with main query
		$db_temp = $this->load->database('ugdk', true);
		
		// Method 1: Try using pronangkis_potensi_sasaran_indikator_trx table (preferred method)
		$tables = $db_temp->list_tables();
		$has_trx_table = in_array('pronangkis_potensi_sasaran_indikator_trx', $tables);
		
		if ($has_trx_table) {
			$db_temp->select('data_jawaban_form_regsosek.kode_variabel, data_jawaban_form_regsosek.nama_jawaban');
			$db_temp->from('pronangkis_potensi_sasaran_indikator_trx');
			$db_temp->join('data_jawaban_form_regsosek', 'pronangkis_potensi_sasaran_indikator_trx.id_jawaban = data_jawaban_form_regsosek.id', 'inner');
			$db_temp->where('pronangkis_potensi_sasaran_indikator_trx.id_bantuan', $program_bantuan_id);
			$db_temp->where('data_jawaban_form_regsosek.kode_variabel IS NOT NULL');
			$db_temp->where('data_jawaban_form_regsosek.nama_jawaban IS NOT NULL');
			$db_temp->group_by('data_jawaban_form_regsosek.kode_variabel, data_jawaban_form_regsosek.nama_jawaban');
			$result = $db_temp->get()->result();
			
			// Group by kode_variabel, using nama_jawaban as filter value
			$filter_data = array();
			foreach ($result as $row) {
				$kode_variabel = $row->kode_variabel;
				$nama_jawaban = trim($row->nama_jawaban);
				if (!isset($filter_data[$kode_variabel])) {
					$filter_data[$kode_variabel] = array();
				}
				if (!empty($nama_jawaban) && !in_array($nama_jawaban, $filter_data[$kode_variabel])) {
					$filter_data[$kode_variabel][] = $nama_jawaban;
				}
			}
			
			if (!empty($filter_data)) {
				log_message('debug', 'Filter data from pronangkis_potensi_sasaran_indikator_trx: ' . json_encode($filter_data));
				return $filter_data;
			}
		}
		
		// Method 2: Use program_bantuan_relasi_indikator (fallback - this should work)
		$selected_indikator_data = $this->relasi_indikator_model->get_indikator_with_isian_by_program($program_bantuan_id);
		
		if (!empty($selected_indikator_data)) {
			$filter_data = array();
			
			foreach ($selected_indikator_data as $indikator_item) {
				if (empty($indikator_item['kode_variabel']) || empty($indikator_item['kode_jawaban'])) {
					continue;
				}
				
				$kode_variabel = $indikator_item['kode_variabel'];
				$kode_jawaban_list = $indikator_item['kode_jawaban'];
				
				if (!is_array($kode_jawaban_list)) {
					$kode_jawaban_list = array($kode_jawaban_list);
				}
				
				if (!isset($filter_data[$kode_variabel])) {
					$filter_data[$kode_variabel] = array();
				}
				
				// Get nama_jawaban from data_jawaban_form_regsosek for each kode_jawaban
				foreach ($kode_jawaban_list as $kode_jawaban) {
					if (empty($kode_jawaban)) {
						continue;
					}
					
					// Get nama_jawaban from data_jawaban_form_regsosek
					$jawaban_data = $this->data_jawaban_model->get_by_kode_jawaban($kode_jawaban, $kode_variabel);
					if ($jawaban_data && !empty($jawaban_data->nama_jawaban)) {
						$nama_jawaban = trim($jawaban_data->nama_jawaban);
						if (!empty($nama_jawaban) && !in_array($nama_jawaban, $filter_data[$kode_variabel])) {
							$filter_data[$kode_variabel][] = $nama_jawaban;
						}
					}
				}
			}
			
			if (!empty($filter_data)) {
				log_message('debug', 'Filter data from program_bantuan_relasi_indikator: ' . json_encode($filter_data));
				return $filter_data;
			}
		}
		
		// Method 3: Direct query to program_bantuan_relasi_indikator (last fallback)
		$db_temp->reset_query();
		$fields = $db_temp->list_fields('program_bantuan_relasi_indikator');
		$has_kode_jawaban = in_array('kode_jawaban', $fields);
		
		if ($has_kode_jawaban) {
			$db_temp->select('pri.kode_jawaban, pi.kode_variabel');
			$db_temp->from('program_bantuan_relasi_indikator pri');
			$db_temp->join('program_bantuan_indikator pi', 'pi.id = pri.program_indikator_id', 'inner');
			$db_temp->where('pri.program_bantuan_id', $program_bantuan_id);
			$db_temp->where('pri.kode_jawaban IS NOT NULL');
			$db_temp->where('pri.kode_jawaban !=', '');
			$db_temp->where('pi.kode_variabel IS NOT NULL');
			$db_temp->where('pi.kode_variabel !=', '');
			$result = $db_temp->get()->result();
			
			log_message('debug', 'Direct query result count: ' . count($result));
			log_message('debug', 'Direct query SQL: ' . $db_temp->last_query());
			
			// Group by kode_variabel, get nama_jawaban from data_jawaban_form_regsosek
			$filter_data = array();
			foreach ($result as $row) {
				$kode_variabel = $row->kode_variabel;
				$kode_jawaban = $row->kode_jawaban;
				
				if (!isset($filter_data[$kode_variabel])) {
					$filter_data[$kode_variabel] = array();
				}
				
				// Get nama_jawaban from data_jawaban_form_regsosek
				$jawaban_data = $this->data_jawaban_model->get_by_kode_jawaban($kode_jawaban, $kode_variabel);
				if ($jawaban_data && !empty($jawaban_data->nama_jawaban)) {
					$nama_jawaban = trim($jawaban_data->nama_jawaban);
					if (!empty($nama_jawaban) && !in_array($nama_jawaban, $filter_data[$kode_variabel])) {
						$filter_data[$kode_variabel][] = $nama_jawaban;
					}
				}
			}
			
			if (!empty($filter_data)) {
				log_message('debug', 'Filter data from direct query: ' . json_encode($filter_data));
				return $filter_data;
			}
		}
		
		log_message('debug', 'No filter data found for program_bantuan_id: ' . $program_bantuan_id);
		return array();
	}

	/**
	 * Apply filter using kode_variabel and nama_jawaban
	 * @param object $query CI_DB_query_builder
	 * @param array $filter_data Array of ['kode_variabel' => [...nama_jawaban], ...]
	 * @param string $logic 'and' or 'or'
	 * @return object CI_DB_query_builder
	 */
	private function apply_kode_variabel_filters($query, $filter_data, $logic = 'and')
	{
		if (empty($filter_data) || !is_array($filter_data)) {
			log_message('debug', 'apply_kode_variabel_filters: filter_data is empty or not array');
			return $query;
		}
		
		// Get field names from table structure (cache it to avoid multiple queries)
		static $table_fields = null;
		if ($table_fields === null) {
			$db_temp = $this->load->database('ugdk', true);
			$table_fields = $db_temp->list_fields('pronangkis_data_potensi_sasaran');
			$db_temp->reset_query();
		}
		
		log_message('debug', 'apply_kode_variabel_filters: filter_data = ' . json_encode($filter_data));
		log_message('debug', 'apply_kode_variabel_filters: logic = ' . $logic);
		log_message('debug', 'apply_kode_variabel_filters: table_fields count = ' . count($table_fields));
		
		$filters_applied = 0;
		
		// Apply filters based on logic
		if ($logic == 'or') {
			$query->group_start();
			$first = true;
			foreach ($filter_data as $kode_variabel => $nama_jawaban_list) {
				if (empty($nama_jawaban_list) || !is_array($nama_jawaban_list)) {
					log_message('debug', 'apply_kode_variabel_filters: Skipping ' . $kode_variabel . ' - empty or not array');
					continue;
				}
				
				// Map kode_variabel to field name in pronangkis_data_potensi_sasaran
				// Format kolom di tabel: rXXX_nama_kolom (e.g., r307a_sumber_penerangan_utama)
				// kode_variabel bisa berupa: r505, r506, r307a, dll
				$field_name = $kode_variabel;
				$field_found = false;
				
				// Method 1: Exact match (jika kode_variabel sama persis dengan nama kolom)
				if (in_array($field_name, $table_fields)) {
					$field_found = true;
					log_message('debug', 'apply_kode_variabel_filters: Exact match found for ' . $kode_variabel);
				}
				
				// Method 2: Case-insensitive match
				if (!$field_found) {
					foreach ($table_fields as $field) {
						if (strtolower($field) == strtolower($field_name)) {
							$field_name = $field;
							$field_found = true;
							log_message('debug', 'apply_kode_variabel_filters: Case-insensitive match found: ' . $field);
							break;
						}
					}
				}
				
				// Method 3: Find field that starts with kode_variabel + underscore
				// e.g., r505 -> r505_xxx, r307a -> r307a_xxx
				if (!$field_found) {
					foreach ($table_fields as $field) {
						if (stripos($field, $kode_variabel . '_') === 0) {
							$field_name = $field;
							$field_found = true;
							log_message('debug', 'apply_kode_variabel_filters: Prefix match found: ' . $field . ' for kode_variabel ' . $kode_variabel);
							break;
						}
					}
				}
				
				// Method 4: Find field that starts with kode_variabel (without underscore, but longer)
				// e.g., r505 -> r505xxx (if exists)
				if (!$field_found) {
					foreach ($table_fields as $field) {
						if (stripos($field, $kode_variabel) === 0 && strlen($field) > strlen($kode_variabel)) {
							// Make sure it's not just a substring match
							$next_char = substr($field, strlen($kode_variabel), 1);
							if ($next_char === '_' || ctype_digit($next_char) || ctype_alpha($next_char)) {
								$field_name = $field;
								$field_found = true;
								log_message('debug', 'apply_kode_variabel_filters: Starts with match found: ' . $field . ' for kode_variabel ' . $kode_variabel);
								break;
							}
						}
					}
				}
				
				if (!$field_found) {
					log_message('debug', 'apply_kode_variabel_filters: Field not found for kode_variabel: ' . $kode_variabel);
					$matching_fields = array_filter($table_fields, function($f) use ($kode_variabel) {
						return stripos($f, $kode_variabel) === 0;
					});
					log_message('debug', 'apply_kode_variabel_filters: Available fields starting with ' . $kode_variabel . ': ' . json_encode(array_values($matching_fields)));
					continue;
				}
				
				log_message('debug', 'apply_kode_variabel_filters: Applying filter for field: ' . $field_name . ' with values: ' . json_encode($nama_jawaban_list));
				
				if (!$first) {
					$query->or_group_start();
				} else {
					$query->group_start();
					$first = false;
				}
				$query->where_in('pds.' . $field_name, $nama_jawaban_list);
				$query->group_end();
				$filters_applied++;
			}
			if (!$first) {
				$query->group_end();
			}
		} else {
			// AND logic - all conditions must be met
			foreach ($filter_data as $kode_variabel => $nama_jawaban_list) {
				if (empty($nama_jawaban_list) || !is_array($nama_jawaban_list)) {
					log_message('debug', 'apply_kode_variabel_filters: Skipping ' . $kode_variabel . ' - empty or not array');
					continue;
				}
				
				// Map kode_variabel to field name
				// Format kolom di tabel: rXXX_nama_kolom (e.g., r307a_sumber_penerangan_utama)
				// kode_variabel bisa berupa: r505, r506, r307a, dll
				$field_name = $kode_variabel;
				$field_found = false;
				
				// Method 1: Exact match (jika kode_variabel sama persis dengan nama kolom)
				if (in_array($field_name, $table_fields)) {
					$field_found = true;
					log_message('debug', 'apply_kode_variabel_filters: Exact match found for ' . $kode_variabel);
				}
				
				// Method 2: Case-insensitive match
				if (!$field_found) {
					foreach ($table_fields as $field) {
						if (strtolower($field) == strtolower($field_name)) {
							$field_name = $field;
							$field_found = true;
							log_message('debug', 'apply_kode_variabel_filters: Case-insensitive match found: ' . $field);
							break;
						}
					}
				}
				
				// Method 3: Find field that starts with kode_variabel + underscore
				// e.g., r505 -> r505_xxx, r307a -> r307a_xxx
				if (!$field_found) {
					foreach ($table_fields as $field) {
						if (stripos($field, $kode_variabel . '_') === 0) {
							$field_name = $field;
							$field_found = true;
							log_message('debug', 'apply_kode_variabel_filters: Prefix match found: ' . $field . ' for kode_variabel ' . $kode_variabel);
							break;
						}
					}
				}
				
				// Method 4: Find field that starts with kode_variabel (without underscore, but longer)
				// e.g., r505 -> r505xxx (if exists)
				if (!$field_found) {
					foreach ($table_fields as $field) {
						if (stripos($field, $kode_variabel) === 0 && strlen($field) > strlen($kode_variabel)) {
							// Make sure it's not just a substring match
							$next_char = substr($field, strlen($kode_variabel), 1);
							if ($next_char === '_' || ctype_digit($next_char) || ctype_alpha($next_char)) {
								$field_name = $field;
								$field_found = true;
								log_message('debug', 'apply_kode_variabel_filters: Starts with match found: ' . $field . ' for kode_variabel ' . $kode_variabel);
								break;
							}
						}
					}
				}
				
				if (!$field_found) {
					log_message('debug', 'apply_kode_variabel_filters: Field not found for kode_variabel: ' . $kode_variabel);
					$matching_fields = array_filter($table_fields, function($f) use ($kode_variabel) {
						return stripos($f, $kode_variabel) === 0;
					});
					log_message('debug', 'apply_kode_variabel_filters: Available fields starting with ' . $kode_variabel . ': ' . json_encode(array_values($matching_fields)));
					continue;
				}
				
				log_message('debug', 'apply_kode_variabel_filters: Applying filter for field: ' . $field_name . ' with values: ' . json_encode($nama_jawaban_list));
				
				$query->where_in('pds.' . $field_name, $nama_jawaban_list);
				$filters_applied++;
			}
		}
		
		log_message('debug', 'apply_kode_variabel_filters: Total filters applied: ' . $filters_applied);
		
		return $query;
	}
	
	/**
	 * Apply filters to query builder
	 */
	private function apply_filters_to_query($filters)
	{
		// Apply program filter if specified
		if (isset($filters['program_bantuan_id']) && !empty($filters['program_bantuan_id'])) {
			// Try to use new method with kode_variabel and kode_jawaban
			$filter_data = $this->get_indikator_filter_data_by_program($filters['program_bantuan_id']);
			
			// Log for debugging (can be removed later)
			log_message('debug', 'Filter program_bantuan_id: ' . $filters['program_bantuan_id']);
			log_message('debug', 'Filter data count: ' . count($filter_data));
			
			if (!empty($filter_data)) {
				// Use new filter method with kode_variabel and kode_jawaban
				$logic = isset($filters['indikator_logic']) ? $filters['indikator_logic'] : 'and';
				$this->apply_kode_variabel_filters($this->db, $filter_data, $logic);
			} else {
				// Fallback to old method using indikator_isian_ids
				$indikator_isian_ids = $this->get_indikator_isian_ids_by_program($filters['program_bantuan_id']);
				
				log_message('debug', 'Fallback: indikator_isian_ids count: ' . count($indikator_isian_ids));
				
				if (!empty($indikator_isian_ids)) {
					$logic = isset($filters['indikator_logic']) ? $filters['indikator_logic'] : 'and';
					$this->apply_indikator_filters($this->db, $indikator_isian_ids, $logic);
				}
			}
		}
		
		// Apply direct indikator isian filter if specified
		if (isset($filters['indikator_isian_ids']) && !empty($filters['indikator_isian_ids'])) {
			$logic = isset($filters['indikator_logic']) ? $filters['indikator_logic'] : 'and';
			$this->apply_indikator_filters($this->db, $filters['indikator_isian_ids'], $logic);
		}
		
		// Apply additional filters
		if (isset($filters['additional_filters']) && is_array($filters['additional_filters'])) {
			foreach ($filters['additional_filters'] as $field => $value) {
				if (!empty($value)) {
					$this->db->where('pds.' . $field, $value);
				}
			}
		}
		
		return $this->db;
	}
	
	/**
	 * Export to Excel
	 */
	public function export_to_excel($filters = array())
	{
		$data = $this->get_filtered($filters);
		
		// Load PhpSpreadsheet library (if available)
		// Or use simple CSV export
		// Implementation depends on available library
		
		return $data;
	}
}
