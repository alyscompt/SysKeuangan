<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Data_kemiskinan extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->set_groups(['skpd', 'admin']);
		$this->load->model('perencanaan/kemiskinan/Data_kemiskinan_model', 'data_kemiskinan_model');
		$this->load->model('perencanaan/kemiskinan/Program_bantuan_model', 'program_bantuan_model');
		$this->load->model('perencanaan/kemiskinan/Indikator_model', 'indikator_model');
		$this->load->model('perencanaan/kemiskinan/Indikator_isian_model', 'indikator_isian_model');
		$this->load->model('perencanaan/kemiskinan/Relasi_indikator_model', 'relasi_indikator_model');
		$this->load->model('perencanaan/kemiskinan/dtsen_model', 'dtsen_model');
		$this->load->model('base_model', 'base_model');

		 $this->apiUrl  = $this->config->item('go_api_service_url');
    	$this->apiKey  = $this->config->item('go_api_service_key');
	}

	public function master_apidtsen(){
    //check_permission('master_apidtsen');
    $unit_user = $this->base_model->get_unit_user()->row();
    $data = [
        'apiKey' => $this->apiKey,       
        'apiUrl' => $this->apiUrl,
        'opt_kecamatan' => $this->base_model->get_kecamatan_scope(),
        'menu' => 'master_dtsen'
    ];
        if ($this->ion_auth->in_group(array('admin'))) {
            $data['program_list'] = $this->dtsen_model->get_all();
        } else {
            $data['program_list'] = $this->dtsen_model->get_by_unit($unit_user->unit_id);
        }
   

	$data['page_title'] = 'Data Kemiskinan';
		$data['breadcrumb'] = array(
			array('title' => 'Perencanaan', 'url' => 'perencanaan'),
			array('title' => 'Data Master Kemiskinan', 'url' => ''),
			array('title' => 'Data Kemiskinan', 'url' => '')
		);
		$data['content'] = $this->load->view('perencanaan/kemiskinan/data_kemiskinan/v_opsion_dtsen', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);

  }

   public function ajax_dtsen_list() {
        // DataTables bisa kirim GET atau POST; baca dari POST dulu (saat type POST), fallback GET
        $draw   = $this->input->post('draw') ? intval($this->input->post('draw')) : ($this->input->get('draw') ? intval($this->input->get('draw')) : 1);
        $start  = $this->input->post('start') ? intval($this->input->post('start')) : ($this->input->get('start') ? intval($this->input->get('start')) : 0);
        $length = $this->input->post('length') ? intval($this->input->post('length')) : ($this->input->get('length') ? intval($this->input->get('length')) : 10);
        
        $page = floor($start / $length) + 1;
        if ($page < 1) $page = 1;

        // Load Go API Service library
        $this->load->library('Go_api_service');
        
        // Map parameters untuk Go API (baca POST dulu agar filter dari DataTable POST ikut terbaca)
        $api_params = array();
        
        $get_name = $this->input->post('name') ?: $this->input->get('name');
        if ($get_name) $api_params['name'] = $get_name;
        
        $get_nik = $this->input->post('nik') ?: $this->input->get('nik');
        if ($get_nik) $api_params['nik'] = $get_nik;
        
        $get_desil = $this->input->post('desil') ?: $this->input->get('desil');
        if ($get_desil) $api_params['desil'] = $get_desil;
        
        $get_kec = $this->input->post('kec') ?: $this->input->get('kec');
        if ($get_kec) $api_params['kec'] = $get_kec;
        
        $get_kel = $this->input->post('kel') ?: $this->input->get('kel');
        if ($get_kel) $api_params['kel'] = $get_kel;
        
        // Map program_bantuan_id ke program_id untuk API Go (PENTING: baca dari POST saat DataTable pakai POST)
        $program_bantuan_id_input = $this->input->post('program_bantuan_id') ?: $this->input->get('program_bantuan_id');
        if (!empty($program_bantuan_id_input)) {
            $program_bantuan_id = intval($program_bantuan_id_input);
            if ($program_bantuan_id > 0) {
                $api_params['program_id'] = $program_bantuan_id;
                
                $indikator_logic = $this->input->post('indikator_logic') ?: $this->input->get('indikator_logic');
                $api_params['indikator_logic'] = !empty($indikator_logic) ? $indikator_logic : 'and';
                
                // Ambil filter data dari PHP (ugdk) dan kirim ke Go API agar filter jalan meski Go tidak akses ugdk
                $filter_data = $this->data_kemiskinan_model->get_filter_data_by_program($program_bantuan_id);
                if (!empty($filter_data)) {
                    $api_params['filter_data'] = json_encode($filter_data);
                    log_message('info', 'ajax_dtsen_list: ✅ Sending filter_data from PHP ('.count($filter_data).' kode_variabel) for program_id=' . $program_bantuan_id);
                }
                
                log_message('info', 'ajax_dtsen_list: ✅ Sending program_id=' . $program_bantuan_id . ', indikator_logic=' . $api_params['indikator_logic']);
            } else {
                log_message('warning', 'ajax_dtsen_list: ⚠️ Invalid program_bantuan_id value: ' . $program_bantuan_id_input);
            }
        } else {
            log_message('info', 'ajax_dtsen_list: ℹ️ No program_bantuan_id provided');
        }
        
        $api_params['page'] = $page;
        $api_params['per_page'] = $length;

        // Log all API parameters
        log_message('debug', 'ajax_dtsen_list: API params: ' . json_encode($api_params));

        // Call Go API
        $api_response = $this->go_api_service->get_sasaran($api_params);
        
        // Log API response status
        if (isset($api_response['status']) && $api_response['status'] === true) {
            $total_rows = isset($api_response['total_rows']) ? $api_response['total_rows'] : 0;
            log_message('info', 'ajax_dtsen_list: API response success, total_rows=' . $total_rows);
            
            // Check if filter was applied (if program_id was sent but total_rows is still very high)
            if (isset($api_params['program_id']) && $total_rows > 500000) {
                log_message('error', 'ajax_dtsen_list: WARNING - program_id filter was sent (' . $api_params['program_id'] . ') but total_rows is very high (' . $total_rows . '). Filter may not be working!');
            }
        } else {
            log_message('error', 'ajax_dtsen_list: API response failed: ' . (isset($api_response['message']) ? $api_response['message'] : 'Unknown error'));
        }

        // Check if API response is valid
        if ($api_response === false || !is_array($api_response)) {
            log_message('error', 'Go API Service call failed in ajax_dtsen_list - invalid response');
            $output = array(
                "draw" => $draw,
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => array(),
                "error" => "Failed to fetch data from API service"
            );
        } else if (isset($api_response['status']) && $api_response['status'] === true) {
            // Convert API response to DataTables format
            $output = $this->go_api_service->convert_to_datatable_format($api_response, $draw);
            
            // Always add debug info if program_id was sent (for debugging purposes)
            if (isset($api_params['program_id'])) {
                // Use debug info from Go API response if available
                if (isset($api_response['debug'])) {
                    $output['debug'] = $api_response['debug'];
                } else {
                    // Fallback: Add basic debug info if not in response
                    $output['debug'] = array(
                        'program_id' => (string)$api_params['program_id'],
                        'indikator_logic' => isset($api_params['indikator_logic']) ? $api_params['indikator_logic'] : 'and',
                        'total_rows_from_api' => isset($api_response['total_rows']) ? $api_response['total_rows'] : 0,
                        'filter_applied' => isset($api_response['total_rows']) && $api_response['total_rows'] < 500000,
                        'note' => 'Debug info from Go API not available. This means Go API might not be returning debug field. Check Go API response and logs.'
                    );
                }
                
                // Log debug info for troubleshooting
                log_message('debug', 'ajax_dtsen_list: Debug info - ' . json_encode($output['debug']));
            }
        } else {
            // API returned error status
            $error_message = isset($api_response['message']) ? $api_response['message'] : "API service returned an error";
            log_message('error', 'Go API Service error in ajax_dtsen_list: ' . $error_message);
            
            $output = array(
                "draw" => $draw,
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => array(),
                "error" => $error_message
            );
        }

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($output));
     } 
public function ajax_kelurahan($no_kec) {
        $data = $this->base_model->get_deskel_scope($no_kec);
        echo json_encode($data);
    }
         
    public function ajax_action_sasaran()
    {
        $id_sasaran = $this->input->get('id_sasaran', true);

        if (!$id_sasaran) {
            echo json_encode([
                'status' => false,
                'html'   => ''
            ]);
            return;
        }

        // cek sasaran terkunci
        $cek_trgt = $this->dtsen_model->get_info_tabel(
            'pronangkis_data_potensi_sasaran_trx',
            ['pronangkis_sasaran_id' => $id_sasaran]
        );

        if (!empty($cek_trgt) && !empty($cek_trgt->pronangkis_sasaran_id)) {
            $cl_dis       = 'disabled';
            $cl_dis_sts   = 'Sasaran Locked';
            $cl_dis_btn   = 'btn-success';
            $cek_btn_kunci= 'btn-success';
        } else {
            $cl_dis       = '';
            $cl_dis_sts   = 'Pilih Sasaran ?';
            $cl_dis_btn   = 'btn-default';
            $cek_btn_kunci= 'btn-primary';
        }

        // cek group user
        if ($this->ion_auth->in_group(['desa'])) {

            $html = '
            <div class="btn-group dropup">
                <button type="button" class="btn '.$cek_btn_kunci.' btn-sm">- Pilihan -</button>
                <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown">
                    <span class="caret"></span>
                </button>
                <ul class="dropdown-menu" style="width:100%;">
                    <li>
                        <a class="btn btn-xs btn-info" href="javascript:void(0)" 
                           onclick="cekProfile('.$id_sasaran.')">
                            <i class="fa fa-user"></i> Profil Sasaran (Verval)
                        </a>
                    </li>
                </ul>
            </div>';

        } else {

            $html = '
            <div class="btn-group dropup">
                <button type="button" class="btn '.$cek_btn_kunci.' btn-sm">- Pilihan -</button>
                <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown">
                    <span class="caret"></span>
                </button>
                <ul class="dropdown-menu" style="width:100%;">
                    <li>
                        <a class="btn btn-xs btn-info" href="javascript:void(0)" 
                           onclick="cekProfile('.$id_sasaran.')">
                            <i class="fa fa-user"></i> Profil Sasaran (Verval)
                        </a>
                    </li>
                    <li>
                        <a class="btn btn-xs '.$cl_dis_btn.' '.$cl_dis.'" 
                           href="javascript:void(0)" 
                           onclick="kunciSasaran('.$id_sasaran.')">
                            <i class="fa fa-check-square"></i> '.$cl_dis_sts.'
                        </a>
                    </li>
                </ul>
            </div>';
        }

        echo json_encode([
            'status' => true,
            'html'   => $html
        ]);
    }
	public function index()
	{
		$unit = $this->session->userdata('unit');
		$role = $this->session->userdata('role');
		
		// Get program list for filter dropdown
		if ($role == 'admin') {
			$data['program_list'] = $this->program_bantuan_model->get_all();
		} else {
			$data['program_list'] = $this->program_bantuan_model->get_by_unit($unit);
		}
		
		$data['page_title'] = 'Data Kemiskinan';
		$data['breadcrumb'] = array(
			array('title' => 'Perencanaan', 'url' => 'perencanaan'),
			array('title' => 'Data Master Kemiskinan', 'url' => ''),
			array('title' => 'Data Kemiskinan', 'url' => '')
		);
		$data['content'] = $this->load->view('perencanaan/kemiskinan/data_kemiskinan/index', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}

	public function detail($id_sasaran)
	{
		$data_kemiskinan = $this->data_kemiskinan_model->get($id_sasaran);
		if (!$data_kemiskinan) {
			show_404();
		}
		
		$data['data'] = $data_kemiskinan;
		$data['page_title'] = 'Detail Data Kemiskinan';
		$data['breadcrumb'] = array(
			array('title' => 'Perencanaan', 'url' => 'perencanaan'),
			array('title' => 'Data Master Kemiskinan', 'url' => 'perencanaan/kemiskinan/data_kemiskinan'),
			array('title' => 'Detail Data Kemiskinan', 'url' => '')
		);
		$data['content'] = $this->load->view('perencanaan/kemiskinan/data_kemiskinan/detail', $data, TRUE);
		$this->load->view('templates/duralux/layout', $data);
	}

	public function datatable()
	{
		$output = $this->data_kemiskinan_model->datatable();
		$this->output
			->set_content_type('application/json')
			->set_output(json_encode($output));
		
	}

	public function get_indikator_isian_by_program()
    {
        $program_id = $this->input->post('program_id');
        
        if (empty($program_id)) {
            echo json_encode(array('status' => 'error', 'message' => 'Program ID is required'));
            return;
        }
        
        // Use separate database instance to avoid interfering with main query
        $db_temp = $this->load->database('ugdk', true);
        
        // Check if pronangkis_potensi_sasaran_indikator_trx table exists
        $tables = $db_temp->list_tables();
        $has_trx_table = in_array('pronangkis_potensi_sasaran_indikator_trx', $tables);
        
        if (!$has_trx_table) {
            echo json_encode(array('status' => 'error', 'message' => 'Table pronangkis_potensi_sasaran_indikator_trx tidak ditemukan'));
            return;
        }
        
        // Query dari pronangkis_potensi_sasaran_indikator_trx
        // Join dengan data_jawaban_form_regsosek untuk mendapatkan kode_variabel dan nama_jawaban
        $db_temp->select('
            pronangkis_potensi_sasaran_indikator_trx.id_jawaban,
            data_jawaban_form_regsosek.kode_variabel,
            data_jawaban_form_regsosek.kode_jawaban,
            data_jawaban_form_regsosek.nama_jawaban
        ');
        $db_temp->from('pronangkis_potensi_sasaran_indikator_trx');
        $db_temp->join('data_jawaban_form_regsosek', 'pronangkis_potensi_sasaran_indikator_trx.id_jawaban = data_jawaban_form_regsosek.id', 'inner');
        $db_temp->where('pronangkis_potensi_sasaran_indikator_trx.id_bantuan', $program_id);
        $db_temp->where('data_jawaban_form_regsosek.kode_variabel IS NOT NULL');
        $db_temp->where('data_jawaban_form_regsosek.kode_variabel !=', '');
        $db_temp->where('data_jawaban_form_regsosek.nama_jawaban IS NOT NULL');
        $db_temp->where('data_jawaban_form_regsosek.nama_jawaban !=', '');
        $db_temp->group_by('data_jawaban_form_regsosek.kode_variabel, data_jawaban_form_regsosek.kode_jawaban, data_jawaban_form_regsosek.nama_jawaban');
        $db_temp->order_by('data_jawaban_form_regsosek.kode_variabel', 'ASC');
        $db_temp->order_by('data_jawaban_form_regsosek.nama_jawaban', 'ASC');
        
        $result = $db_temp->get()->result();
        
        if (empty($result)) {
            echo json_encode(array('status' => 'success', 'data' => array(), 'message' => 'Tidak ada indikator yang dikonfigurasi untuk program ini'));
            return;
        }
        
        // Format data untuk response
        $indikator_list = array();
        foreach ($result as $row) {
            $indikator_list[] = array(
                'id_jawaban' => $row->id_jawaban,
                'kode_variabel' => $row->kode_variabel,
                'kode_jawaban' => $row->kode_jawaban,
                'nama_jawaban' => $row->nama_jawaban
            );
        }
        
        echo json_encode(array('status' => 'success', 'data' => $indikator_list));
    }

	public function export()
	{
		// Get filters from POST
		$filters = array();
		if ($this->input->post('filter_program_bantuan_id')) {
			$filters['program_bantuan_id'] = $this->input->post('filter_program_bantuan_id');
		}
		if ($this->input->post('filter_indikator_isian_ids')) {
			$filters['indikator_isian_ids'] = is_array($this->input->post('filter_indikator_isian_ids')) 
				? $this->input->post('filter_indikator_isian_ids') 
				: explode(',', $this->input->post('filter_indikator_isian_ids'));
		}
		if ($this->input->post('filter_indikator_logic')) {
			$filters['indikator_logic'] = $this->input->post('filter_indikator_logic');
		}
		
		// Get filtered data
		$data = $this->data_kemiskinan_model->get_filtered($filters);
		
		// Export to CSV for now (can be enhanced to Excel later)
		$filename = 'data_kemiskinan_' . date('YmdHis') . '.csv';
		
		header('Content-Type: text/csv; charset=utf-8');
		header('Content-Disposition: attachment; filename="' . $filename . '"');
		
		$output = fopen('php://output', 'w');
		
		// BOM for Excel UTF-8 support
		fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
		
		if (!empty($data)) {
			// Header row
			$headers = array('ID Sasaran', 'NIK', 'NO KK', 'Nama Lengkap', 'Alamat', 'Kecamatan', 'Desa', 'NO PROP', 'NO KAB', 'NO KEC', 'NO KEL');
			fputcsv($output, $headers);
			
			// Data rows
			foreach ($data as $row) {
				fputcsv($output, array(
					$row->id_sasaran,
					$row->NIK,
					$row->NO_KK,
					$row->NAMA_LGKP,
					$row->ALAMAT,
					$row->nama_kecamatan,
					$row->nama_desa,
					$row->NO_PROP,
					$row->NO_KAB,
					$row->NO_KEC,
					$row->NO_KEL
				));
			}
		} else {
			fputcsv($output, array('No data found'));
		}
		
		fclose($output);
		exit;
	}
	
	/**
	 * Test API connection - untuk debugging
	 * Akses: perencanaan/kemiskinan/data_kemiskinan/test_api
	 */
	public function test_api()
	{
		$this->load->library('Go_api_service');
		
		$test_result = $this->go_api_service->test_connection();
		
		$this->output
			->set_content_type('application/json')
			->set_output(json_encode($test_result, JSON_PRETTY_PRINT));
	}
	
	/**
	 * Test filter data untuk program tertentu
	 * Akses: perencanaan/kemiskinan/data_kemiskinan/test_filter_data/25
	 */
	public function test_filter_data($program_id = null)
	{
		if (empty($program_id)) {
			$program_id = $this->input->get('program_id');
		}
		
		if (empty($program_id)) {
			echo json_encode(array('status' => 'error', 'message' => 'Program ID is required'));
			return;
		}
		
		// Use separate database instance
		$db_temp = $this->load->database('ugdk', true);
		
		// Check if pronangkis_potensi_sasaran_indikator_trx table exists
		$tables = $db_temp->list_tables();
		$has_trx_table = in_array('pronangkis_potensi_sasaran_indikator_trx', $tables);
		
		$result = array(
			'program_id' => $program_id,
			'table_exists' => $has_trx_table,
			'filter_data' => array()
		);
		
		if ($has_trx_table) {
			// Query dari pronangkis_potensi_sasaran_indikator_trx
			$db_temp->select('
				pronangkis_potensi_sasaran_indikator_trx.id_jawaban,
				data_jawaban_form_regsosek.kode_variabel,
				data_jawaban_form_regsosek.kode_jawaban,
				data_jawaban_form_regsosek.nama_jawaban
			');
			$db_temp->from('pronangkis_potensi_sasaran_indikator_trx');
			$db_temp->join('data_jawaban_form_regsosek', 'pronangkis_potensi_sasaran_indikator_trx.id_jawaban = data_jawaban_form_regsosek.id', 'inner');
			$db_temp->where('pronangkis_potensi_sasaran_indikator_trx.id_bantuan', $program_id);
			$db_temp->where('data_jawaban_form_regsosek.kode_variabel IS NOT NULL');
			$db_temp->where('data_jawaban_form_regsosek.kode_variabel !=', '');
			$db_temp->where('data_jawaban_form_regsosek.nama_jawaban IS NOT NULL');
			$db_temp->where('data_jawaban_form_regsosek.nama_jawaban !=', '');
			$db_temp->group_by('data_jawaban_form_regsosek.kode_variabel, data_jawaban_form_regsosek.kode_jawaban, data_jawaban_form_regsosek.nama_jawaban');
			$db_temp->order_by('data_jawaban_form_regsosek.kode_variabel', 'ASC');
			$db_temp->order_by('data_jawaban_form_regsosek.nama_jawaban', 'ASC');
			
			$query_result = $db_temp->get()->result();
			$result['query_sql'] = $db_temp->last_query();
			$result['row_count'] = count($query_result);
			
			// Group by kode_variabel
			$filter_data = array();
			foreach ($query_result as $row) {
				$kode_variabel = $row->kode_variabel;
				$nama_jawaban = trim($row->nama_jawaban);
				if (!isset($filter_data[$kode_variabel])) {
					$filter_data[$kode_variabel] = array();
				}
				if (!empty($nama_jawaban) && !in_array($nama_jawaban, $filter_data[$kode_variabel])) {
					$filter_data[$kode_variabel][] = $nama_jawaban;
				}
			}
			
			$result['filter_data'] = $filter_data;
			$result['filter_data_count'] = count($filter_data);
		}
		
		$this->output
			->set_content_type('application/json')
			->set_output(json_encode($result, JSON_PRETTY_PRINT));
	}
}
