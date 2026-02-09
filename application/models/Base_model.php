<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Base_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->db = $this->load->database('ugdk',true);
		$this->load->helper('data_filter');
	}

  public function insert_log_activity($data) {
        return $this->db->insert('log_activity', $data);
    }

  public function get_batas_waktu_input($modul)
  {
      return $this->db->get_where('batas_waktu_input_modul', [
          'modul' => $modul,
          'status' => 'aktif'
      ])->row();
  }

  function get_item($table,$where=false,$or_where=false)
    {
        $this->db->select('*');
        $this->db->from($table);
        if($where)
        {
            $this->db->where($where);
        }  
        if($or_where)
        {
            $this->db->or_where($or_where);
        } 
        return $this->db->get(); 

    }

  function get_master_pekerjaan()
  {
    $this->db->select('*');
    $this->db->from('PKRJN_MASTER');       
    $query = $this->db->get();
    $data[''] = '- Pilih Pekerjaan -';
    foreach ($query->result_array() as $row)
    {
      $data[$row['NO']] = $row['DESCRIP'];
    }

    $query->free_result();
    return $data;
  } 

	function get_kec_list()
    {
        $K = $this->db->query("SELECT * FROM m_kecamatan order by NAMA_KEC asc");

        $data[''] = '- SEMUA KECAMATAN -';
        foreach ($K->result_array() as $row)
        {
            $data[$row['no_kec']] = $row['NAMA_KEC'];
        }

        $K->free_result();
        return $data;
    }
	function list_total_table($table,$where,$like) {
		$this->db->select('count(*) as count');
		$this->db->from($table);       
		if($where)
		{
			$this->db->where($where);
		}               
		if($like) 
		{
			$this->db->like($like);
		}
		$query = $this->db->get();
		return $query->row('count');
	}

	function total_kecamatan($where) {
		$this->db->select('a.NO_KEC,kec.KEC_NAMA,count(*) as jml');
		$this->db->from('dtks_proc_2022 a');       
		if($where)
		{
			$this->db->where($where);
		} 
		$this->db->join('kecamatan kec','kec.kec_kode=a.NO_KEC','inner')  ;
		$this->db->group_by('a.no_kec');            
		$query = $this->db->get();
		return $query->result();
	}
   

	function total_desa($where) {
		$this->db->select('a.NO_KEC,a.NO_KEL,kec.KEC_NAMA,kel.DESA_NAMA,count(ID_DTKS) jml');
		$this->db->from('dtks_proc_2022 a');       
		if($where)
		{
			$this->db->where($where);
		} 
		$this->db->where('a.NO_KEC>0');
		$this->db->join('kecamatan kec','kec.kec_kode=a.NO_KEC','inner')  ;
		$this->db->join('kelurahan kel','kel.kec_kode=a.NO_KEC and kel.DESA_KODE=a.NO_KEL','inner')  ;
		$this->db->group_by('a.no_kec');            
		$query = $this->db->get();
		return $query->result();
	}
	
	function get_prop()
	{
		$K=$this->db->query("select * from setup_prop order by NO_PROP ASC");

		foreach ($K->result_array() as $row)
		{
			$data[$row['NO_PROP']] = $row['NAMA_PROP'];
		}

		$K->free_result();
		return $data;
	}
	
	function get_kab($idprop)
	{
		$K=$this->db->query("select * from setup_kab where NO_PROP = '$idprop' order by NO_KAB ASC");
		$data[''] = '';
		foreach ($K->result_array() as $row)
		{ 
			$data[$row['NO_KAB']] = $row['NAMA_KAB'];
		}

		$K->free_result();
		return $data;
	}




	function get_kec($idprop = false,$idkab = false)

	{
		$K=$this->db->query("select * from setup_kec where NO_PROP = '$idprop' AND NO_KAB = '$idkab' order by NO_KEC ASC");
		$data[''] = '';
		foreach ($K->result_array() as $row)
		{
			$data[$row['NO_KEC']] = $row['NAMA_KEC'];
		}

		$K->free_result();
		return $data;
	}

	function get_kecamatan()
	{
		$K=$this->db->query("select a.KEC_KODE, 
			a.KEC_NAMA from kecamatan a order by KEC_NAMA ASC");
		$data[''] = '- Pilih Kecamatan -';
		foreach ($K->result_array() as $row)
		{
			$data[$row['KEC_KODE']] = $row['KEC_NAMA'];
		}

		$K->free_result();
		return $data;
	} 

	function get_kel($idprop = false,$idkab = false,$idkec = false)
	{

		$K=$this->db->query("select * from setup_kel where NO_PROP = '$idprop' AND NO_KAB = '$idkab' AND NO_KEC = '$idkec' AND INACTIVE = '0' order by NO_KEL ASC");
		$data[''] = '-';
		foreach ($K->result_array() as $row)
		{
			$data[$row['NO_KEL']] = ucwords(strtoupper($row['NAMA_KEL']));
		}

		$K->free_result();
		return $data;
	}


	function get_kerja()
	{
		$K=$this->db->query("select * from PKRJN_MASTER order by NO ASC");
		$data[''] = '';
		foreach ($K->result_array() as $row)
		{
			$data[$row['NO']] = $row['DESCRIP'];
		}
		$K->free_result();
		return $data;
	}

	

	function get_pddk()
	{
		$K=$this->db->query("select * from pddkn_master order by NO ASC");
		$data[''] = '';
		foreach ($K->result_array() as $row)
		{
			$data[$row['NO']] = $row['DESCRIP'];
		}

		$K->free_result();
		return $data;
	}

	function get_kawin()
	{
		$K=$this->db->query("select * from m_kawin order by KODE ASC");
		$data[''] = '';
		foreach ($K->result_array() as $row)
		{
			$data[$row['KODE']] = $row['KET'];
		}

		$K->free_result();
		return $data;
	}
	function get_agama()
	{
		$K=$this->db->query("select * from agama_master");
		$data[''] = '- Pilih Agama -';
		foreach ($K->result_array() as $row)
		{
			$data[$row['NO']] = $row['DESCRIP'];
		}

		$K->free_result();
		return $data;
	} 

  function get_user_telegram($email)
  {   
      $this->db->select('t_id,t_kode,email');  
      $this->db->where('email',$email); 
      $query = $this->db->get('users_copy1');  
      return $query; 

  }

  function get_user_detail($userId)
  {   
      $this->db->select('id,email,first_name,last_name,NO_KEC,NO_KEL,unit,last_login,nik,ip_address,phone');  
      $this->db->where('id',$userId); 
      $query = $this->db->get('users');  
      return $query; 
  } 

	function get_unit_user()

	{		

		$this->db->select('unit_id,nama_unit,kategori_skpd,NO_KEC,NO_KEL,no_hp,unor');	
		$this->db->where('unit_id',$this->session->userdata('unit'));	
		return $this->db->get('unit_profiles');				

	}	

	function get_unit_user2($unit_id)

	{		

		$this->db->select('unit_id,nama_unit,kategori_skpd,NO_KEC,NO_KEL,no_hp');	
		$this->db->where('unit_id',$unit_id);	
		return $this->db->get('unit_profiles');				

	}	

	function get_unit_profiles($where=false)
	{		

		$this->db->select('unit_id,nama_unit,nm_kecamatan');
		if($where)
		{
			$this->db->where($where);	
		}	
    $this->db->where('is_aktif',1);
		$this->db->order_by('nama_unit','asc');
		$K =$this->db->get('unit_profiles');
		$data[''] = '- Semua -';
			foreach ($K->result_array() as $row)
			{
				$data[$row['unit_id']] = $row['nama_unit'].'-['.$row['nm_kecamatan'].']';
			}
		$K->free_result();
		return $data;			

	}	

  function get_unit_profiles_in($where=false)
  {   

    $this->db->select('unit_id,nama_unit');
    if($where)
    {
      $this->db->where_in($where); 
    } 
    $this->db->where('is_aktif',1);
    $this->db->order_by('nama_unit','asc');
    $K =$this->db->get('unit_profiles');
    $data[''] = '- Semua -';
      foreach ($K->result_array() as $row)
      {
        $data[$row['unit_id']] = $row['nama_unit'];
      }
    $K->free_result();
    return $data;     

  } 
  function get_kec_kel($where=false)
  {
      $this->db->select('kec.KEC_KODE NO_KEC,kel.DESA_KODE NO_KEL,kec.KEC_NAMA,kel.DESA_NAMA');
      $this->db->from('kecamatan kec');
      if($where)
      {
          $this->db->where($where);
      }
      $this->db->join('kelurahan kel','kel.KEC_KODE=kec.KEC_KODE','INNER');
      $this->db->order_by('kec.KEC_NAMA,kel.DESA_NAMA','ASC');
      return $this->db->get();
  }

	function get_kel_list($kec)
	{
    $this->db->select('*');
      $this->db->from('kelurahan ');
      if($kec)
      {
          $this->db->where('KEC_KODE',$kec);
      }
      $K= $this->db->get();
		// $K=$this->db->query("select * from kelurahan where KEC_KODE = $kec");
			$data[''] = '- Semua -';
			foreach ($K->result_array() as $row)
			{
				$data[$row['DESA_KODE']] = $row['DESA_NAMA'];
			}
		$K->free_result();
		return $data;
	} 
 
	function get_desa_kelurahan($idkec = false)
	{

		$K=$this->db->query("select DESA_KODE,DESA_NAMA FROM kelurahan where KEC_KODE='$idkec' order by DESA_NAMA ASC");
		$data[''] = '-SEMUA DESA-';
		foreach ($K->result_array() as $row)
		{
			$data[$row['DESA_KODE']] = ucwords(strtoupper($row['DESA_NAMA']));
		}

		$K->free_result();
		return $data;
	}

	function get_skpd()
	{
		
    $this->db->select('unit_id,nama_unit');
    $this->db->where('kategori_skpd',3); 
    if (!$this->ion_auth->in_group(array('admin')))
     {
      $this->db->where('unit_id',$this->session->userdata('unit'));
     }
    $this->db->where('is_aktif',1);
    $this->db->order_by('nama_unit','ASC');
    $K =$this->db->get('unit_profiles');
		$data[''] = '-SEMUA-';
		foreach ($K->result_array() as $row)
		{
			$data[$row['unit_id']] = ucwords(strtoupper($row['nama_unit']));
		}

		$K->free_result();
		return $data;
	}

  function get_up_custom($where=false)
  {

    $this->db->select('unit_id,nama_unit,NO_KEC,NO_KEL,kd_wilayah');
    if($where)
    {
      $this->db->where($where); 
    } 
    $this->db->where('is_aktif',1);
    $this->db->order_by('nama_unit','asc');
    $K =$this->db->get('unit_profiles');
    $data[''] = '-SEMUA-';
    foreach ($K->result_array() as $row)
    {
      $data[$row['unit_id']] = ucwords(strtoupper($row['nama_unit'])). ' ['.$row['kd_wilayah'].']';
    }

    $K->free_result();
    return $data;
  }

	function get_unit_list($where) {
		$this->db->select('*');
		$this->db->from('unit_profiles a');       
		if($where)
		{
			$this->db->where($where);
		}      
    $this->db->where('is_aktif',1);
		$this->db->order_by('a.nama_unit','ASC');            
		$query = $this->db->get();
		return $query;
	}

	function get_field_table($tablewp)
    {
            $fields = $this->db->list_fields($tablewp);
            $all_obj = new stdClass;            
            foreach ($fields as $field)
            {
                $all_obj->$field = '';
            }           
            return $all_obj;
    }

    function get_data_table($tablewp,$select,$where=false)
    {
        $this->db->select($select);
		$this->db->from($tablewp);       
		if($where)
		{
			$this->db->where($where);
		}                
		$query = $this->db->get();
		return $query;
    }



    function update_user_telegram($chatId,$t_username,$email)
    {
      $this->db->update('users_copy1',array('t_id'=>$chatId,'t_username'=>$t_username,'t_kode'=>$this->genRandomVar()),array('email'=>$email));
    }

    function genRandomVar($length = 12) {
      $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
      $charactersLength = strlen($characters);
      $randomPassword = '';
      for ($i = 0; $i < $length; $i++) {
          $randomPassword .= $characters[rand(0, $charactersLength - 1)];
      }
      return $randomPassword;
    }

    function get_lastUpdateId(){
      $this->db->select('telegram_last_id'); 
      return $this->db->get('telegram_log')->row('telegram_last_id');  
    
    }

    function update_lastUpdateId($lastUpdateId)
    {
       $this->db->update('telegram_log',array('telegram_last_id'=>$lastUpdateId),array('id'=>1));
    }

    function get_kec_kode_unik($no_kec=false)
    {
      if($no_kec){
        $qry = $this->db->query("SELECT KODE_UNIK,KEC_KODE NO_KEC FROM kecamatan where KEC_KODE ='".$no_kec."'")->row('KODE_UNIK');
        return $qry;
      } else { return null;} 
     
    }

    function get_kec_kode($kode=false)
    {
      if($kode){
        $qry = $this->db->query("SELECT KODE_UNIK,KEC_KODE NO_KEC FROM kecamatan where KODE_UNIK ='".$kode."'")->row('NO_KEC');
        return $qry;
      } else { return null;}
     
    }

    // MFA
    public function get_required_groups()
    {
        $query = $this->db->select('group_name')->get('mfa_required_groups');
        return array_column($query->result_array(), 'group_name');
    }


  public function get_kecamatan_scope2() {
        
        $this->db->select('KEC_KODE, KEC_NAMA');
        
        // Pastikan mapping kuncinya huruf kecil 'no_kec' (sesuai helper)
        apply_data_scope('kecamatan', [
            'no_kec' => 'KEC_KODE', 
            'no_kel' => FALSE
        ]);
        
        $this->db->order_by('KEC_NAMA', 'ASC');
        $query = $this->db->get('kecamatan');
        
        $data = [];
        $results = $query->result_array();
        $count = count($results);

        // [LOGIKA BARU]
        // Hanya tambahkan placeholder "Pilih" jika datanya lebih dari 1 (User Admin).
        // Jika datanya cuma 1 (User Scope), langsung isi data itu saja.
        if ($count !== 1) {
            $data[''] = '- Pilih Kecamatan -'; 
        }
        
        foreach ($results as $row) {
            $data[$row['KEC_KODE']] = ucwords(strtoupper($row['KEC_NAMA']));
        }

        return $data;
    }
    private function getCaller()
    {
        $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 3);

        /**
         * $trace[0] = fungsiA() di model ini
         * $trace[1] = internal CI loader
         * $trace[2] = controller / model lain yang memanggil fungsiA()
         */

        if (isset($trace[2]['class'])) {
            return $trace[2]['class'] . '::' . $trace[2]['function'];
        }

        return 'Tidak diketahui';
    }

    // wilayah berdasarkan scope
  public function get_kecamatan_scope() {

        //  $caller = $this->getCaller();
        // echo "Dipanggil oleh: " . $caller;
       $scope_type   = $this->session->userdata('scope_type');
        $this->db->select('KEC_KODE, KEC_NAMA');
        
        if($scope_type == 'KECAMATAN' || $scope_type == 'DESA')
        {
          apply_data_scope('kecamatan', [
              'NO_KEC' => 'KEC_KODE', 
              'NO_KEL' => FALSE
          ]);
        }
        
        
        $this->db->order_by('KEC_NAMA', 'ASC');
        
        $query = $this->db->get('kecamatan');

        $data = [];
        $results = $query->result_array();
        $count = count($results);
        if ($count !== 1) {
            $data[''] = '- Pilih Kecamatan -'; 
        }
        // if ($query->num_rows() > 0) {
            foreach ($results as $row) {
                $data[$row['KEC_KODE']] = ucwords(strtoupper($row['KEC_NAMA']));
            }
        // }

        return $data;
    }
    public function get_deskel_scope($no_kec=false) {

       
        $this->db->select('NO_KEL, NAMA_KEL');
        
       
        
        $this->db->where('NO_KEC', $no_kec);
        $this->db->order_by('NAMA_KEL', 'ASC');
        
        $query = $this->db->get('v_unor_smart');

        $data = [];
        $results = $query->result_array();
        $count = count($results);
        if ($count !== 1) {
            $data[''] = '- Pilih Desa/Kel -'; 
        }
        // if ($query->num_rows() > 0) {
            foreach ($results as $row) {
                $data[$row['NO_KEL']] = ucwords(strtoupper($row['NAMA_KEL']));
            }
        // }

        return $data;
    }

    public function get_desa_scope($no_kec) {

        $this->db->select('DESA_KODE NO_KEL,DESA_NAMA NAMA_KEL');
        apply_data_scope('kelurahan', [
            'NO_KEC' => 'KEC_KODE', 
            'NO_KEL' => 'DESA_KODE'
        ]);

        if (!empty($no_kec)) {
            $this->db->where('KEC_KODE', $no_kec);
        } 

        $this->db->order_by('DESA_NAMA', 'ASC');
        $results = $this->db->get('kelurahan')->result();

       /* $scope_type = $this->session->userdata('scope_type');

        if ($scope_type !== 'DESA' && $scope_type !== 'KELURAHAN') {
            
            $default_option = new stdClass();
            $default_option->NO_KEL   = '';        
            $default_option->NAMA_KEL = '- PILIH DESA -';

            // Masukkan ke urutan pertama array
            array_unshift($results, $default_option);
        }*/
        return $results;
    }



}