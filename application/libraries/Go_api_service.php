<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Library untuk memanggil API Go Service
 */
class Go_api_service
{
	private $api_url;
	private $api_key;
	private $timeout;
	
	public function __construct($config = array())
	{
		// Get configuration from config file if not provided
		$CI =& get_instance();
		
		// Default configuration
		$this->api_url = isset($config['api_url']) ? $config['api_url'] : 
			($CI->config->item('go_api_service_url') ?: 'http://trust-ugdk.banyuwangikab.go.id:8080');
		$this->api_key = isset($config['api_key']) ? $config['api_key'] : 
			($CI->config->item('go_api_service_key') ?: '875h4wbfyusgbyufg78ws4y52y59245huifhgiufg');
		$this->timeout = isset($config['timeout']) ? $config['timeout'] : 
			($CI->config->item('go_api_service_timeout') ?: 30);
	}
	
	/**
	 * Get data sasaran dari API Go service
	 * 
	 * @param array $params Query parameters (kec, kel, name, nik, desil, program_id, indikator_logic, page, per_page)
	 * @return array|false Response data atau false jika error
	 */
	public function get_sasaran($params = array())
	{
		$url = $this->api_url . '/getSasaran';
		
		// Build query string
		$query_params = array();
		if (isset($params['kec']) && !empty($params['kec'])) {
			$query_params['kec'] = $params['kec'];
		}
		if (isset($params['kel']) && !empty($params['kel'])) {
			$query_params['kel'] = $params['kel'];
		}
		if (isset($params['name']) && !empty($params['name'])) {
			$query_params['name'] = $params['name'];
		}
		if (isset($params['nik']) && !empty($params['nik'])) {
			$query_params['nik'] = $params['nik'];
		}
		if (isset($params['desil']) && !empty($params['desil'])) {
			$query_params['desil'] = $params['desil'];
		}
		if (isset($params['program_id']) && !empty($params['program_id'])) {
			// Ensure program_id is sent as integer
			$program_id = intval($params['program_id']);
			if ($program_id > 0) {
				$query_params['program_id'] = $program_id;
				log_message('info', 'Go_api_service: Adding program_id filter to query: ' . $program_id);
			} else {
				log_message('error', 'Go_api_service: Invalid program_id value: ' . $params['program_id']);
			}
		}
		if (isset($params['indikator_logic']) && !empty($params['indikator_logic'])) {
			$query_params['indikator_logic'] = $params['indikator_logic'];
		}
		if (isset($params['filter_data']) && !empty($params['filter_data'])) {
			// JSON string dari PHP (filter indikator); Go API akan pakai ini jika ada
			$query_params['filter_data'] = $params['filter_data'];
		}
		if (isset($params['page']) && !empty($params['page'])) {
			$query_params['page'] = $params['page'];
		}
		if (isset($params['per_page']) && !empty($params['per_page'])) {
			$query_params['per_page'] = $params['per_page'];
		}
		
		// Jika ada filter_data, pakai POST agar URL tidak melebihi batas (payload di body)
		$use_post = isset($query_params['filter_data']);
		if (!empty($query_params) && !$use_post) {
			$url .= '?' . http_build_query($query_params);
		}
		
		log_message('info', 'Go_api_service: Calling API: ' . $url . ($use_post ? ' (POST with filter_data)' : ' (GET)'));
		log_message('info', 'Go_api_service: Params count: ' . count($query_params));
		
		if (isset($params['program_id']) && !empty($params['program_id']) && !isset($query_params['program_id'])) {
			log_message('error', 'Go_api_service: ERROR - program_id was requested but not added to query params!');
		}
		
		$curl = curl_init();
		$headers = array(
			'X-API-KEY: ' . $this->api_key,
			'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
			'Accept: application/json',
			'Cache-Control: no-cache',
			'Connection: keep-alive'
		);
		
		$curl_opts = array(
			CURLOPT_URL => $url,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => $this->timeout,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_HTTPHEADER => $headers,
			CURLOPT_SSL_VERIFYPEER => false,
			CURLOPT_SSL_VERIFYHOST => false,
		);
		if ($use_post && !empty($query_params)) {
			$curl_opts[CURLOPT_POST] = true;
			$curl_opts[CURLOPT_POSTFIELDS] = http_build_query($query_params);
			$headers[] = 'Content-Type: application/x-www-form-urlencoded';
			$curl_opts[CURLOPT_HTTPHEADER] = $headers;
		} else {
			$curl_opts[CURLOPT_CUSTOMREQUEST] = 'GET';
		}
		curl_setopt_array($curl, $curl_opts);
		
		$response = curl_exec($curl);
		$http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
		$curl_error = curl_error($curl);
		$curl_errno = curl_errno($curl);
		
		// Log request details for debugging
		log_message('debug', 'Go API Service Request URL: ' . $url);
		log_message('debug', 'Go API Service Request Headers: ' . json_encode(array('X-API-KEY: ' . $this->api_key)));
		
		curl_close($curl);
		
		// Check for cURL errors
		if ($curl_error || $curl_errno) {
			$error_msg = 'Go API Service cURL Error #' . $curl_errno . ': ' . $curl_error . ' | URL: ' . $url;
			log_message('error', $error_msg);
			return array(
				'status' => false,
				'message' => 'Connection error: ' . $curl_error,
				'error_code' => $curl_errno,
				'url' => $url
			);
		}
		
		// Check HTTP status code
		if ($http_code !== 200) {
			$error_msg = 'Go API Service HTTP Error: ' . $http_code . ' | URL: ' . $url . ' | Response: ' . substr($response, 0, 500);
			log_message('error', $error_msg);
			
			// Check if it's a 403 Forbidden (permission denied from Go API, or IP whitelist)
			if ($http_code == 403) {
				$data_403 = json_decode($response, true);
				if (is_array($data_403) && isset($data_403['message']) && !empty($data_403['message'])) {
					// Use API message (e.g. DB permission denied with GRANT instruction)
					return array(
						'status' => false,
						'message' => $data_403['message'],
						'http_code' => $http_code,
						'data' => isset($data_403['data']) ? $data_403['data'] : array()
					);
				}
				$server_ip = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : 'unknown';
				$remote_ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'unknown';
				$forwarded_for = isset($_SERVER['HTTP_X_FORWARDED_FOR']) ? $_SERVER['HTTP_X_FORWARDED_FOR'] : 'not set';
				// Check if response contains Cloudflare challenge
				if (stripos($response, 'Just a moment') !== false || stripos($response, 'cloudflare') !== false) {
					return array(
						'status' => false,
						'message' => 'HTTP 403 Forbidden: Cloudflare protection or IP not whitelisted. Please add server IP to API whitelist. Server IP: ' . $server_ip . ', Remote IP: ' . $remote_ip,
						'http_code' => $http_code,
						'server_ip' => $server_ip,
						'remote_ip' => $remote_ip,
						'forwarded_for' => $forwarded_for,
						'response_preview' => substr($response, 0, 200)
					);
				}
				return array(
					'status' => false,
					'message' => 'HTTP 403 Forbidden: Access denied. Your server IP (' . $server_ip . ') may not be in the API whitelist. Please contact administrator to add your IP to the whitelist in main.go',
					'http_code' => $http_code,
					'server_ip' => $server_ip,
					'remote_ip' => $remote_ip,
					'forwarded_for' => $forwarded_for,
					'response_preview' => substr($response, 0, 200)
				);
			}
			
			return array(
				'status' => false,
				'message' => 'HTTP Error ' . $http_code . ': ' . (strlen($response) > 0 ? substr($response, 0, 200) : 'No response'),
				'http_code' => $http_code,
				'response' => substr($response, 0, 500)
			);
		}
		
		// Decode JSON response
		$data = json_decode($response, true);
		
		if (json_last_error() !== JSON_ERROR_NONE) {
			$error_msg = 'Go API Service JSON Error: ' . json_last_error_msg() . ' | Response: ' . substr($response, 0, 500);
			log_message('error', $error_msg);
			return array(
				'status' => false,
				'message' => 'JSON decode error: ' . json_last_error_msg(),
				'response' => substr($response, 0, 500)
			);
		}
		
		// Log successful response (truncated)
		if (isset($data['status'])) {
			log_message('info', 'Go API Service Response Status: ' . ($data['status'] ? 'success' : 'failed'));
			if (isset($data['total_rows'])) {
				$total_rows = $data['total_rows'];
				log_message('info', 'Go API Service Total Rows: ' . $total_rows);
				
				// Check if program_id was requested but total_rows is still very high (possible filter issue)
				if (isset($query_params['program_id']) && $total_rows > 500000) {
					log_message('error', 'Go API Service: ⚠️ WARNING - program_id filter was sent (' . $query_params['program_id'] . ') but total_rows is very high (' . $total_rows . '). Filter may not be working!');
				}
			}
			if (isset($data['message'])) {
				log_message('info', 'Go API Service Message: ' . $data['message']);
			}
		}
		
		return $data;
	}
	
	/**
	 * Convert API response to DataTables format
	 * 
	 * @param array $api_response Response dari API Go service
	 * @param int $draw Draw counter untuk DataTables
	 * @return array DataTables formatted response
	 */
	public function convert_to_datatable_format($api_response, $draw = 1)
	{
		if (!$api_response || !isset($api_response['status']) || !$api_response['status']) {
			return array(
				'draw' => $draw,
				'recordsTotal' => 0,
				'recordsFiltered' => 0,
				'data' => array(),
				'error' => isset($api_response['message']) ? $api_response['message'] : 'Failed to fetch data from API'
			);
		}
		
		$data = isset($api_response['data']) ? $api_response['data'] : array();
		$total_rows = isset($api_response['total_rows']) ? $api_response['total_rows'] : 0;
		
		// Convert data format to match DataTables expected format
		// Mapping dari response Go API ke format DataTables
		// Go API response menggunakan field: ID, Name, NIK, NO_KK, alamat, NAMA_KEC, NAMA_KEL, rt, rw, PBI_JK, BANSOS_PKH, BANSOS_SEMBAKO, desil_nasional
		$datatable_data = array();
		foreach ($data as $row) {
			// Get values with fallback for different field name formats
			$id_sasaran = isset($row['id_sasaran']) ? $row['id_sasaran'] : (isset($row['ID']) ? $row['ID'] : '');
			$nik = isset($row['NIK']) ? $row['NIK'] : '';
			$no_kk = isset($row['NO_KK']) ? $row['NO_KK'] : (isset($row['NoKK']) ? $row['NoKK'] : '');
			$nama_lengkap = isset($row['nama_lengkap']) ? $row['nama_lengkap'] : (isset($row['Name']) ? $row['Name'] : (isset($row['NAMA_LGKP']) ? $row['NAMA_LGKP'] : ''));
			$alamat = isset($row['alamat']) ? $row['alamat'] : (isset($row['ALAMAT']) ? $row['ALAMAT'] : '');
			$rt = isset($row['rt']) ? $row['rt'] : (isset($row['NoRT']) ? $row['NoRT'] : '');
			$rw = isset($row['rw']) ? $row['rw'] : (isset($row['NoRW']) ? $row['NoRW'] : '');
			$nama_kec = isset($row['NAMA_KEC']) ? $row['NAMA_KEC'] : (isset($row['NamaKec']) ? $row['NamaKec'] : '');
			$nama_kel = isset($row['NAMA_KEL']) ? $row['NAMA_KEL'] : (isset($row['NamaKel']) ? $row['NamaKel'] : '');
			$no_kec = isset($row['NO_KEC']) ? $row['NO_KEC'] : (isset($row['Kec']) ? $row['Kec'] : (isset($row['Unit']) ? $row['Unit'] : ''));
			$no_kel = isset($row['NO_KEL']) ? $row['NO_KEL'] : (isset($row['Kel']) ? $row['Kel'] : '');
			$pbi_jk = isset($row['PBI_JK']) ? $row['PBI_JK'] : (isset($row['PbiJK']) ? $row['PbiJK'] : '');
			$bansos_pkh = isset($row['BANSOS_PKH']) ? $row['BANSOS_PKH'] : (isset($row['BansosPKH']) ? $row['BansosPKH'] : '');
			$bansos_sembako = isset($row['BANSOS_SEMBAKO']) ? $row['BANSOS_SEMBAKO'] : (isset($row['BansosSembako']) ? $row['BansosSembako'] : '');
			$desil_nasional = isset($row['desil_nasional']) ? $row['desil_nasional'] : (isset($row['DesilNasional']) ? $row['DesilNasional'] : '');
			
			$datatable_data[] = array(
				'id_sasaran' => $id_sasaran,
				'NIK' => $nik,
				'NO_KK' => $no_kk,
				'NAMA_LGKP' => $nama_lengkap,
				'nama_lengkap' => $nama_lengkap, // For view compatibility
				'ALAMAT' => $alamat,
				'alamat' => $alamat, // For view compatibility (lowercase)
				'rt' => $rt,
				'rw' => $rw,
				'nama_kecamatan' => $nama_kec,
				'NAMA_KEC' => $nama_kec,
				'nama_desa' => $nama_kel,
				'NAMA_KEL' => $nama_kel,
				'NO_PROP' => isset($row['NO_PROP']) ? $row['NO_PROP'] : '',
				'NO_KAB' => isset($row['NO_KAB']) ? $row['NO_KAB'] : '',
				'NO_KEC' => $no_kec,
				'NO_KEL' => $no_kel,
				'PBI_JK' => $pbi_jk,
				'BANSOS_PKH' => $bansos_pkh,
				'BANSOS_SEMBAKO' => $bansos_sembako,
				'desil_nasional' => $desil_nasional
			);
		}
		
		$output = array(
			'draw' => $draw,
			'recordsTotal' => $total_rows,
			'recordsFiltered' => $total_rows,
			'data' => $datatable_data
		);
		
		// Preserve debug info from API response if available
		if (isset($api_response['debug'])) {
			$output['debug'] = $api_response['debug'];
		}
		
		return $output;
	}
	
	/**
	 * Test API connection
	 * 
	 * @return array Test result dengan status dan message
	 */
	public function test_connection()
	{
		$test_params = array(
			'page' => 1,
			'per_page' => 1
		);
		
		$result = $this->get_sasaran($test_params);
		
		if ($result === false || !is_array($result)) {
			return array(
				'status' => false,
				'message' => 'Failed to connect to API service',
				'details' => $result
			);
		}
		
		if (isset($result['status']) && $result['status'] === true) {
			return array(
				'status' => true,
				'message' => 'API connection successful',
				'api_url' => $this->api_url,
				'response' => $result
			);
		} else {
			return array(
				'status' => false,
				'message' => isset($result['message']) ? $result['message'] : 'API returned error',
				'api_url' => $this->api_url,
				'response' => $result
			);
		}
	}
}
