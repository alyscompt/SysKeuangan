<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Dtsen_model extends CI_Model
{ 
    public function __construct()
	{
		parent::__construct();
		$this->db = $this->load->database('ugdk',true);
		$this->load->helper('data_filter');
	}
  function get_info_tabel($table, $where)
        {
                $this->db->from($table);
                $this->db->where($where);
                $query = $this->db->get();

                if ($query->num_rows() == 1) {
                    return $query->row();
                } else {
                    $fields = $this->db->list_fields($table);
                    $all_obj = new stdClass;
                    foreach ($fields as $field) {
                        $all_obj->$field = '';
                    }
                    return $all_obj;
                }
        }
public function get_all()
    {
        $this->db->select('pb.*, ps.nama as nama_sektor, pj.nama as nama_jenis');
        $this->db->from('program_bantuan pb');
        $this->db->join('program_bantuan_sektor ps', 'ps.id = pb.sektor_id', 'left');
        $this->db->join('program_bantuan_jenis pj', 'pj.id = pb.jenis_id', 'left');
        $this->db->order_by('pb.nama', 'ASC');
        return $this->db->get()->result();
    }

    public function get_by_unit($unit)
    {
        $this->db->select('pb.*, ps.nama as nama_sektor, pj.nama as nama_jenis');
        $this->db->from('program_bantuan pb');
        $this->db->join('program_bantuan_sektor ps', 'ps.id = pb.sektor_id', 'left');
        $this->db->join('program_bantuan_jenis pj', 'pj.id = pb.jenis_id', 'left');
        $this->db->where('pb.unit', $unit);
        $this->db->order_by('pb.nama', 'ASC');
        return $this->db->get()->result();
    }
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
  function list_data($table, $options = [])
    {
        $this->db->select(isset($options['select']) ? $options['select'] : '*');
        $this->db->from($table);

 
        if (!empty($options['where'])) {
            foreach ($options['where'] as $key => $val) {
                if (is_int($key)) {
                    $this->db->where($val, null, false); 
                } else {
                    $this->db->where($key, $val);
                }
            }
        }

        if (!empty($options['or_where'])) {
            foreach ($options['or_where'] as $key => $val) {
                if (is_int($key)) {
                    $this->db->or_where($val, null, false);
                } else {
                    $this->db->or_where($key, $val);
                }
            }
        }

        if (!empty($options['like'])) {
            foreach ($options['like'] as $key => $val) {
                $this->db->like($key, $val);
            }
        }

        if (!empty($options['or_like'])) {
            foreach ($options['or_like'] as $key => $val) {
                $this->db->or_like($key, $val);
            }
        }

        if (!empty($options['where_in'])) {
            foreach ($options['where_in'] as $field => $values) {
                $this->db->where_in($field, $values);
            }
        }
        // scope data
        $scope_type   = $this->session->userdata('scope_type');
        
        if($scope_type == 'KECAMATAN' || $scope_type == 'DESA')
        {
          apply_data_scope($table, [
              'NO_KEC' => 'NO_KEC', 
              'NO_KEL' => 'NO_KEL'
          ]); 
        }

        if (!empty($options['order_by'])) {
            if (is_array($options['order_by'])) {
                foreach ($options['order_by'] as $field => $dir) {
                    $this->db->order_by($field, $dir);
                }
            } else {
                $this->db->order_by($options['order_by']);
            }
        }

        if (!empty($options['group_by'])) {
            $this->db->group_by($options['group_by']);
        }

        $limit  = isset($options['limit']) ? $options['limit'] : null;
        $offset = isset($options['offset']) ? $options['offset'] : null;

        if ($limit !== null) {
            $this->db->limit($limit, $offset);
        }

        $query = $this->db->get();
        return $query->result();
    }

    function list_data_total($table, $options = [])
    {
        $this->db->select('COUNT(*) AS total', false);
        $this->db->from($table);

        if (!empty($options['where'])) {
            foreach ($options['where'] as $key => $val) {
                if (is_int($key)) {
                    $this->db->where($val, null, false); 
                } else {
                    $this->db->where($key, $val);
                }
            }
        }

        if (!empty($options['or_where'])) {
            foreach ($options['or_where'] as $key => $val) {
                if (is_int($key)) {
                    $this->db->or_where($val, null, false);
                } else {
                    $this->db->or_where($key, $val);
                }
            }
        }

        if (!empty($options['like'])) {
            foreach ($options['like'] as $key => $val) {
                $this->db->like($key, $val);
            }
        }

        if (!empty($options['or_like'])) {
            foreach ($options['or_like'] as $key => $val) {
                $this->db->or_like($key, $val);
            }
        }

        if (!empty($options['where_in'])) {
            foreach ($options['where_in'] as $field => $values) {
                $this->db->where_in($field, $values);
            }
        }

       // scope data
        $scope_type   = $this->session->userdata('scope_type');
        
        if($scope_type == 'KECAMATAN' || $scope_type == 'DESA')
        {
          apply_data_scope($table, [
              'NO_KEC' => 'NO_KEC', 
              'NO_KEL' => 'NO_KEL'
          ]); 
        }
        
        if (!empty($options['group_by'])) {
            $this->db->group_by($options['group_by']);
        }

        $query = $this->db->get();

        if (!empty($options['group_by'])) {
            return $query->num_rows();
        }

        $row = $query->row();
        return isset($row->total) ? (int)$row->total : 0;
    }


  function list_data_individu($where, $where_in, $pencarian, $limit, $offset)
    {
        $this->db->select('a.*');
        $this->db->from('padan_dtsen AS a');

        $this->db->where("NO_KEC IS NOT NULL");
        $this->db->where("NO_KEL IS NOT NULL");

        if ($where) {
            $this->db->where($where);
        }
        if ($where_in) {
            $this->multiple_where_in($where_in);
        }
        if (!empty($pencarian)) {
            $this->db->like('a.NAMA_LGKP', $pencarian);
        }
        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        return $query->result();
    }

    function list_total_individu($where, $where_in, $pencarian)
    {
        $this->db->select('count(*) as count');
        $this->db->from('padan_dtsen AS a');

        $this->db->where("NO_KEC IS NOT NULL");
        $this->db->where("NO_KEL IS NOT NULL");

        if ($where) {
            $this->db->where($where);
        }
        if ($where_in) {

            $this->multiple_where_in($where_in);
        }
        if (!empty($pencarian)) {
            $this->db->like('a.NAMA_LGKP', $pencarian);
        }
        $query = $this->db->get();

        return $query->row('count');
    }

    function get_kec_list()
    {
        $K = $this->db->query("SELECT * FROM m_kecamatan order by NAMA_KEC asc");

        $data[''] = '- SEMUA -';
        foreach ($K->result_array() as $row) {
            $data[$row['no_kec']] = $row['NAMA_KEC'];
        }

        $K->free_result();
        return $data;
    }

    
    function multiple_where_in($array)
    {
        foreach ($array as $key => $data) {
            $this->db->where_in($key, $data);
        }
    }

    function list_data_keluarga_download($where, $where_in, $pencarian, $limit, $offset)
    {
        $this->db->select('kec.KEC_NAMA,kel.DESA_NAMA, a.*');
        $this->db->from('padan_dtsen AS a');
        if ($where) {
            $this->db->where($where);
        }
        if ($where_in) {
            $this->multiple_where_in($where_in);
        }
        if (!empty($pencarian)) {
            $this->db->like('a.Kepala_Keluarga', $pencarian);
        }
        $this->db->join("kecamatan as kec", "kec.KEC_KODE=a.NO_KEC", "INNER");
        $this->db->join("kelurahan as kel", "kel.KEC_KODE=a.NO_KEC and kel.DESA_KODE=a.NO_KEL", "INNER");
        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        return $query->result();
    }


    public function fetch_data_from_api($page = 1)
{
    $url = $this->config->item('external_api_url') . '?page=' . (int)$page;

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTPHEADER => [
            'Accept: application/json',
            'X-API-KEY: '. $this->config->item('external_api_key'),
            'User-Agent: Mozilla/5.0'
        ]
    ]);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($http_code === 200) {
        $data = json_decode($response, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            return $data;
        }
    }

    return null;
}


    public function get_api_pagination_info($page = 1)
{
    $api_data = $this->fetch_data_from_api($page);

    if ($api_data && isset($api_data['status']) && $api_data['status'] === true) {
        return $api_data; // FULL response
    }

    return null;
}


public function transform_to_datatables(
    $api_data,
    $draw,
    $start,
    $length,
    $search_value = ''
) {
    if (!$api_data || !isset($api_data['data'])) {
        return [
            'draw' => intval($draw),
            'recordsTotal' => 0,
            'recordsFiltered' => 0,
            'data' => []
        ];
    }

    $records = $api_data['data'];

    // Client-side search (karena API tidak support search)
    if (!empty($search_value)) {
        $records = $this->filter_records($records, $search_value);
    }

    $data = [];
    foreach ($records as $record) {
        $data[] = [
            (string)$record['NIK'],
            $record['nama_lengkap'],
            $record['alamat'],
            $record['NAMA_KEC'],
            $record['NAMA_KEL'],
            $record['rt'] . '/' . $record['rw'],
            $record['PBI_JK'],
            $record['BANSOS_PKH'],
            $record['BANSOS_SEMBAKO'],
            $record['desil_nasional']
        ];
    }

    return [
        'draw' => intval($draw),
        'recordsTotal' => intval($api_data['total_rows']),
        'recordsFiltered' => intval($api_data['total_rows']),
        'data' => $data,
        'pagination' => [
            'current_page' => intval($api_data['page']),
            'per_page' => intval($api_data['per_page']),
            'total_pages' => intval($api_data['total_pages']),
            'total_rows' => intval($api_data['total_rows'])
        ]
    ];
}


private function filter_records($records, $search_value)
{
    $filtered = [];
    $search_lower = strtolower($search_value);

    foreach ($records as $record) {
        if (strpos(strtolower(json_encode($record)), $search_lower) !== false) {
            $filtered[] = $record;
        }
    }

    return $filtered;
}
public function get_kelurahan($no_kec) {
        return $this._curl_request($this->base_url . '/getKelurahan?kec=' . $no_kec);
    }
public function get_api_dtsen($params) {
      

         // Hilangkan parameter kosong
        $query_data = array_filter($params, function($value) {
            return ($value !== null && $value !== '');
        });

        $url = $this->config->item('external_api_url').'?' . http_build_query($query_data);

        $ch = curl_init();
        
        curl_setopt_array($ch, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30, // Ditambah untuk data besar
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_SSL_VERIFYPEER => false, // Penting jika localhost tidak ada sertifikat
            CURLOPT_HTTPHEADER => array(
                'X-API-KEY: '.$this->config->item('external_api_key'),
                'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) CodeIgniter/3.x', // Menghindari blokir bot
                'Accept: application/json'
            ), 
        ));

        $response = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);

        if ($err) {
            log_message('error', 'cURL Error: ' . $err);
            return ['status' => false, 'total_rows' => 0, 'data' => []];
        } else {
            $decoded = json_decode($response, true);
            return is_array($decoded) ? $decoded : ['status' => false, 'total_rows' => 0, 'data' => []];
        }
    
    }
}