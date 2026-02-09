<?php
defined('BASEPATH') or exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{

  public $access_group = [];

  public function __construct()
  {
    parent::__construct();

    // load Breadcrumbs
    $this->load->library('breadcrumbs');

    // Skip login check for Auth controller to avoid infinite redirect loop
    $controller = $this->router->fetch_class();
    $module = $this->router->fetch_module();
    
    // Only check login if not in security/auth module
    // Skip check if module is 'security' OR controller is 'auth'  
    if ($module != 'security' && $controller != 'auth') {
      // Ensure ion_auth is loaded (it should be autoloaded, but check anyway)
      if (!property_exists($this, 'ion_auth') || !isset($this->ion_auth)) {
        $this->load->library('ion_auth');
      }
      
      // Check if ion_auth library is available
      if (!isset($this->ion_auth)) {
        // If ion_auth cannot be loaded, redirect to login
        redirect(site_url('security/auth'));
        exit;
      }
      
      //check login - MUST check logged_in() before proceeding
      if (!$this->ion_auth->logged_in()) {
        redirect(site_url('security/auth'));
        exit; // Stop execution after redirect
      }

      // Ensure session data is set (for users already logged in)
      // This ensures role, nama, and logged_in are always available
      if (isset($this->ion_auth) && $this->ion_auth->logged_in()) {
        // Check if session role is missing, if so set it from ion_auth groups
        $role = $this->session->userdata('role');
        // Check if role is not set or empty (using strict comparison)
        if ($role === FALSE || $role === NULL || $role === '') {
          $user = $this->ion_auth->user()->row();
          if ($user) {
            // Set logged_in flag if not set
            if (!$this->session->userdata('logged_in')) {
              $this->session->set_userdata('logged_in', TRUE);
            }
            
            // Set nama if not set
            if (!$this->session->userdata('nama')) {
              $first_name = isset($user->first_name) ? $user->first_name : '';
              $last_name = isset($user->last_name) ? $user->last_name : '';
              $nama = trim($first_name . ' ' . $last_name);
              $this->session->set_userdata('nama', $nama ? $nama : $user->email);
            }
            
            // Get and set role from groups
            $groups = $this->ion_auth->get_users_groups($user->id);
            $role = 'user';
            if ($groups && $groups->num_rows() > 0) {
              $role = $groups->row()->name;
            }
            $this->session->set_userdata('role', $role);
            
            // Set user_id if not set
            if (!$this->session->userdata('user_id')) {
              $this->session->set_userdata('user_id', $user->id);
            }
            
            // Set skpd_id if not set
            if (!$this->session->userdata('skpd_id') && isset($user->skpd_id)) {
              $this->session->set_userdata('skpd_id', $user->skpd_id);
            }
          }
        }
      }

      // Load data filter helper
      $this->load->helper('data_filter');

      //check controller permited{
      $this->permited_controller();
    }
  }

  public function permited_controller()
  {
    // var_dump($this->access_group);
    if (empty($this->access_group)) {
      // echo "empty";
      $is_allowed = true;
    } else {
      // Ensure ion_auth is loaded before using it
      if (!property_exists($this, 'ion_auth') || !isset($this->ion_auth)) {
        $this->load->library('ion_auth');
      }
      $is_allowed = $this->ion_auth->in_group($this->access_group);
    }

    // var_dump($is_allowed);
    // var_dump($this->access_group);
    if(!$is_allowed){
      $this->session->set_flashdata('error','Anda tidak diijinkan membuka halaman ini');
      redirect(site_url('dashboard'));
      exit; // Stop execution after redirect
    }
    // var_dump($is_allowed);
  }

  public function set_groups($groups)
  {
    $this->access_group = $groups;
    // var_dump($this->access_group);
  }

  /**
   * Check if the current user is logged in.
   * @return bool
   */
  public function is_logged_in()
  {
    if (!property_exists($this, 'ion_auth') || !isset($this->ion_auth)) {
      $this->load->library('ion_auth');
    }
    return isset($this->ion_auth) && $this->ion_auth->logged_in();
  }

  /**
   * Format number as Indonesian Rupiah (Rp 1.234.567).
   * @param mixed $number
   * @return string
   */
  public function format_rupiah($number)
  {
    $num = (float) $number;
    return 'Rp ' . number_format($num, 0, ',', '.');
  }

  /**
   * Output JSON response and stop execution.
   * @param mixed $data Data to encode as JSON
   * @param int $status_code HTTP status code (default 200)
   */
  public function json_response($data, $status_code = 200)
  {
    if ($status_code !== 200) {
      $this->output->set_status_header($status_code);
    }
    $this->output
      ->set_content_type('application/json', 'utf-8')
      ->set_output(json_encode($data))
      ->_display();
    exit;
  }
}
