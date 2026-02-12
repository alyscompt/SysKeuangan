<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        
        //load template here
        // $this->template_main = 'template/index';
        // $this->template_member = 'template/user';
        
        $this->load->library('form_validation');
        // $this->load->model('regencies_model');
        $this->load->library('curl');
        
        // Load Ion_auth library if not already loaded
        if (!isset($this->ion_auth)) {
            $this->load->library('ion_auth');
        }
        
        // Cegah cache halaman login/auth di Chrome mobile (agresif cache bisa bikin session/cookie tidak terbaca)
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
        $this->output->set_header('Expires: 0');
    }

    public function generate_captcha()
    {
        // init captcha
        $vals = array(
            // 'word'          => 'Random word',
            'img_path'      => './captcha/',
            'img_url'       => base_url() . 'captcha/',
            // 'font_path'     => './path/to/fonts/texb.ttf',
            'img_width'     => '150',
            'img_height'    => 30,
            'expiration'    => 7200,
            'word_length'   => 5,
            'font_size'     => 16,
            'img_id'        => 'Imageid',
            'pool'          => '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ',

            // White background and border, black text and red grid
            'colors'        => array(
                'background' => array(255, 255, 255),
                'border' => array(255, 255, 255),
                'text' => array(0, 0, 0),
                'grid' => array(255, 40, 40)
            )
        );

        // var_dump($vals);
        $cap = create_captcha($vals);
        return $cap;
    }
    public function index()
    {
        // echo "test";
        // add breadcrumbs
        // $data['breadcrumbs'] = array('Dashboard' => '/dashboard');
        // echo Modules::run($this->template_main, $data);



        // $cap = $this->generate_captcha();
        // var_dump($cap);
        // $data = array(
        //     'captcha_time'  => $cap['time'],
        //     'ip_address'    => $this->input->ip_address(),
        //     'word'          => $cap['word']
        // );

        // $query = $this->db->insert_string('captcha', $data);
        // $this->db->query($query);

        // die();
        // echo $cap['image'];

        $this->config->load('recaptcha', TRUE);
        $recaptcha_site_key = $this->config->item('recaptcha_site_key', 'recaptcha');
        $this->load->view('auth-template', ['page' => 'login', 'recaptcha_site_key' => $recaptcha_site_key ?: '']);
    }

    public function check()
    {
        log_message('error', 'Auth::check() - Starting login process');
        
        $this->config->load('recaptcha', TRUE);
        $recaptcha_secret = $this->config->item('recaptcha_secret_key', 'recaptcha');
        $is_mobile = $this->_is_mobile_request();
        if (!empty($recaptcha_secret)) {
            $recaptcha_response = $this->input->post('g-recaptcha-response');
            if (empty($recaptcha_response) || !$this->_verify_recaptcha($recaptcha_response, $recaptcha_secret)) {
                // Di Chrome mobile, reCAPTCHA sering gagal (iframe/touch). Izinkan lewati hanya untuk mobile.
                if (!$is_mobile) {
                    $this->session->set_flashdata('error', 'Verifikasi reCAPTCHA gagal. Silakan centang "Saya bukan robot" dan coba lagi.');
                    redirect(site_url('security/auth'), 'refresh');
                    return;
                }
            }
        }
        
        $email = $this->input->post('email');
        $password = $this->input->post('password');
        $remember = ($this->input->post('remember')) ? true : false;
        
        log_message('error', 'Auth::check() - Email: ' . $email);
        
        // Validasi email dan password tidak kosong
        if (empty($email) || empty($password)) {
            log_message('error', 'Auth::check() - Email or password empty');
            $this->session->set_flashdata('error', 'Email dan Password harus diisi.');
            redirect(site_url('security/auth'), 'refresh');
            return;
        }

        // Always logout first to ensure clean session state
        // This prevents issues where logged_in() returns true but session is invalid
        if ($this->ion_auth->logged_in()) {
            log_message('error', 'Auth::check() - User already logged in, logging out first');
            @$this->ion_auth->logout();
            log_message('error', 'Auth::check() - Logout completed');
        } else {
            log_message('error', 'Auth::check() - User not logged in, proceeding with login');
        }
        
        // Attempt login
        log_message('error', 'Auth::check() - Attempting login with email: ' . $email);
        $ok = @$this->ion_auth->login($email, $password, $remember);
        log_message('error', 'Auth::check() - Login result: ' . ($ok ? 'SUCCESS' : 'FAILED'));
        
        if ($ok) {
            $user = $this->ion_auth->user()->row();
            if (!$user) {
                $this->session->set_flashdata('error', 'Sesi tidak valid.');
                redirect(site_url('security/auth'), 'refresh');
                return;
            }

            // Cek apakah user punya Google Authenticator (2FA) aktif
            $ga_secret = $this->db->select('ga_secret')->where('id', $user->id)->get('users')->row();
            $ga_secret = $ga_secret && !empty($ga_secret->ga_secret) ? $ga_secret->ga_secret : null;

            if ($ga_secret) {
                // Jangan panggil logout() karena sess_destroy() akan hapus seluruh session
                // dan pending_2fa_user_id akan hilang di request berikutnya.
                // Cukup hapus data login saja, lalu simpan pending_2fa_user_id.
                $identity = $this->config->item('identity', 'ion_auth');
                $this->session->unset_userdata([$identity, 'id', 'user_id', 'email', 'old_last_login', 'last_check', 'logged_in', 'nama', 'role', 'skpd_id']);
                $this->session->set_userdata('pending_2fa_user_id', $user->id);
                redirect(site_url('security/auth/verify_2fa'), 'refresh');
                return;
            }

            // Tidak pakai 2FA: set session seperti biasa
            $this->session->set_userdata('logged_in', TRUE);
            $first_name = isset($user->first_name) ? $user->first_name : '';
            $last_name = isset($user->last_name) ? $user->last_name : '';
            $nama = trim($first_name . ' ' . $last_name);
            $this->session->set_userdata('nama', $nama ? $nama : $user->email);
            $groups = $this->ion_auth->get_users_groups($user->id);
            $role = 'user';
            if ($groups && $groups->num_rows() > 0) {
                $role = $groups->row()->name;
            }
            $this->session->set_userdata('role', $role);
            $this->session->set_userdata('user_id', $user->id);
            if (isset($user->skpd_id)) {
                $this->session->set_userdata('skpd_id', $user->skpd_id);
            }
            redirect(site_url('dashboard-v2/dashboard'), 'refresh');
        } else {
            log_message('error', 'Auth::check() - Login failed');
            // Login failed
            $errors = $this->ion_auth->errors_array();
            $error_message = 'Email / Password anda salah.';
            if (!empty($errors)) {
                if (is_array($errors)) {
                    $error_message = !empty($errors[0]) ? $errors[0] : $error_message;
                } else {
                    $error_message = $errors;
                }
            }
            log_message('error', 'Auth::check() - Error message: ' . $error_message);
            $this->session->set_flashdata('error', $error_message);
            
            // Clean any output buffers to ensure redirect works
            if (ob_get_level() > 0) {
                ob_end_clean();
            }
            
            redirect(site_url('security/auth'), 'refresh');
            exit;
        }
    }

    /**
     * Verifikasi Google reCAPTCHA response dengan API Google
     * @param string $response g-recaptcha-response dari form
     * @param string $secret Secret key reCAPTCHA
     * @return bool
     */
    private function _verify_recaptcha($response, $secret)
    {
        $url = 'https://www.google.com/recaptcha/api/siteverify';
        $data = [
            'secret'   => $secret,
            'response' => $response,
            'remoteip' => $this->input->ip_address(),
        ];
        $options = [
            'http' => [
                'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                'method'  => 'POST',
                'content' => http_build_query($data),
            ],
        ];
        $context = stream_context_create($options);
        $result = @file_get_contents($url, false, $context);
        if ($result === false) {
            return false;
        }
        $json = json_decode($result, true);
        return !empty($json['success']);
    }

    /**
     * Deteksi request dari perangkat mobile (smartphone/tablet) via User-Agent.
     * Dipakai agar reCAPTCHA bisa dilewati di mobile bila gagal (Chrome mobile sering bermasalah).
     */
    private function _is_mobile_request()
    {
        $ua = $this->input->user_agent();
        if (empty($ua)) {
            return false;
        }
        return (bool) preg_match('/Mobile|Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i', $ua);
    }

    /**
     * Halaman verifikasi kode Google Authenticator (setelah email/password benar dan user punya 2FA)
     */
    public function verify_2fa()
    {
        $pending_user_id = $this->session->userdata('pending_2fa_user_id');
        if (empty($pending_user_id)) {
            $this->session->set_flashdata('error', 'Sesi verifikasi tidak valid. Silakan login kembali.');
            redirect(site_url('security/auth'), 'refresh');
            return;
        }

        if ($this->input->method(TRUE) === 'POST') {
            $code = trim($this->input->post('code', TRUE));
            $this->load->library('Google_authenticator');
            $user = $this->db->select('id, email, first_name, last_name, ga_secret, last_login')->where('id', $pending_user_id)->get('users')->row();
            if (!$user || empty($user->ga_secret)) {
                $this->session->unset_userdata('pending_2fa_user_id');
                $this->session->set_flashdata('error', 'Akun tidak memiliki 2FA atau data tidak valid.');
                redirect(site_url('security/auth'), 'refresh');
                return;
            }
            if (!$this->google_authenticator->verifyCode($user->ga_secret, $code)) {
                $this->session->set_flashdata('error', 'Kode verifikasi salah atau sudah kadaluarsa. Coba lagi.');
                redirect(site_url('security/auth/verify_2fa'), 'refresh');
                return;
            }
            // Verifikasi berhasil: set session ion_auth + custom
            $identity_col = $this->config->item('identity', 'ion_auth');
            $session_data = [
                'identity'        => $user->email,
                $identity_col     => $user->email,
                'email'           => $user->email,
                'user_id'         => (int) $user->id,
                'old_last_login'  => $user->last_login,
                'last_check'      => time(),
            ];
            $this->session->set_userdata($session_data);
            $this->session->set_userdata('logged_in', TRUE);
            $nama = trim((isset($user->first_name) ? $user->first_name : '') . ' ' . (isset($user->last_name) ? $user->last_name : ''));
            $this->session->set_userdata('nama', $nama ?: $user->email);
            $this->session->set_userdata('user_id', $user->id);
            $groups = $this->ion_auth->get_users_groups($user->id);
            $role = 'user';
            if ($groups && $groups->num_rows() > 0) {
                $role = $groups->row()->name;
            }
            $this->session->set_userdata('role', $role);
            $user_skpd = $this->db->select('skpd_id')->where('id', $user->id)->get('users')->row();
            if ($user_skpd && isset($user_skpd->skpd_id)) {
                $this->session->set_userdata('skpd_id', $user_skpd->skpd_id);
            }
            $this->db->where('id', $user->id)->update('users', ['last_login' => time()]);
            $this->session->unset_userdata('pending_2fa_user_id');
            redirect(site_url('dashboard-v2/dashboard'), 'refresh');
            return;
        }

        $this->load->view('auth-template', ['page' => 'verify_2fa']);
    }

    public function logout()
    {
        if (isset($this->ion_auth)) {
            $this->ion_auth->logout();
        }
        $this->session->unset_userdata('pending_2fa_user_id');
        $this->session->unset_userdata('logged_in');
        $this->session->unset_userdata('nama');
        $this->session->unset_userdata('role');
        $this->session->unset_userdata('user_id');
        redirect(site_url('security/auth'), 'refresh');
    }

    /**
     * Halaman pengaturan Google Authenticator (aktifkan / nonaktifkan 2FA)
     * Harus sudah login.
     */
    public function setup_2fa()
    {
        if (!$this->ion_auth->logged_in()) {
            redirect(site_url('security/auth'), 'refresh');
            return;
        }
        $user = $this->ion_auth->user()->row();
        $user_id = (int) $user->id;
        $ga_row = $this->db->select('ga_secret')->where('id', $user_id)->get('users')->row();
        $has_2fa = $ga_row && !empty($ga_row->ga_secret);
        $this->load->library('Google_authenticator');

        if ($this->input->method(TRUE) === 'POST') {
            $action = $this->input->post('action', TRUE);
            if ($action === 'enable') {
                $code = trim($this->input->post('code', TRUE));
                $pending_secret = $this->session->userdata('pending_ga_secret');
                if (empty($pending_secret)) {
                    $this->session->set_flashdata('error', 'Sesi habis. Silakan mulai lagi dari langkah 1.');
                    redirect(site_url('security/auth/setup_2fa'), 'refresh');
                    return;
                }
                if (!$this->google_authenticator->verifyCode($pending_secret, $code)) {
                    $this->session->set_flashdata('error', 'Kode verifikasi salah. Pastikan Anda memasukkan kode terbaru dari aplikasi.');
                    redirect(site_url('security/auth/setup_2fa'), 'refresh');
                    return;
                }
                $this->db->where('id', $user_id)->update('users', ['ga_secret' => $pending_secret]);
                $this->session->unset_userdata('pending_ga_secret');
                $this->session->set_flashdata('success', 'Google Authenticator berhasil diaktifkan. Login berikutnya akan meminta kode verifikasi.');
                redirect(site_url('security/auth/setup_2fa'), 'refresh');
                return;
            }
            if ($action === 'disable') {
                $password = $this->input->post('password_disable', TRUE);
                $this->load->model('ion_auth_model');
                $user_with_password = $this->db->select('password')->where('id', $user_id)->get('users')->row();
                $password_ok = $user_with_password && $this->ion_auth_model->verify_password($password, $user_with_password->password, $user->email);
                if (empty($password) || !$password_ok) {
                    $this->session->set_flashdata('error', 'Password salah. 2FA tidak dinonaktifkan.');
                    redirect(site_url('security/auth/setup_2fa'), 'refresh');
                    return;
                }
                $this->db->where('id', $user_id)->update('users', ['ga_secret' => null]);
                $this->session->set_flashdata('success', 'Google Authenticator telah dinonaktifkan.');
                redirect(site_url('security/auth/setup_2fa'), 'refresh');
                return;
            }
        }

        $data = ['has_2fa' => $has_2fa, 'email' => $user->email];
        if (!$has_2fa) {
            $pending_secret = $this->session->userdata('pending_ga_secret');
            if (empty($pending_secret)) {
                $pending_secret = $this->google_authenticator->getSecret();
                $this->session->set_userdata('pending_ga_secret', $pending_secret);
            }
            $data['ga_secret'] = $pending_secret;
            $data['otpauth_url'] = $this->google_authenticator->getOtpAuthUrl($pending_secret, $user->email);
            $data['qr_url'] = $this->google_authenticator->getQrCodeImageUrl($data['otpauth_url']);
        }
        $this->load->view('auth-template', ['page' => 'setup_2fa', 'data' => $data]);
    }

    public function register()
    {

        //process register
        if (!empty($username = $this->input->post('email'))) {
            $username = $this->input->post('email');
            $password = $this->input->post('password');
            $email = $this->input->post('email');
            $additional_data = [
                'first_name' => $this->input->post('nama'),
                //              'tempat' => $this->input->post('tempat'),
                //              'id_kota' => $this->input->post('id_kota'),
            ];
            $group = ['2']; //member

            $ok = $this->ion_auth->register($username, $password, $email, $additional_data, $group);

            //var_dump($ok);
            if ($ok) {
                $this->session->set_flashdata('success', 'Register berhasil, silahkan cek email anda untuk verifikasi');
                $message = $this->load->view('email-verification', $ok, true);
                //$send = kpi_send_email($email, 'Registration KPI User', $message);
                // var_dump($send);
            } else {
                $this->session->set_flashdata('error', 'Register Gagal, silahkan kontak admin atau coba lagi.');
            }
        }
        //get regency

        //$regencies = $this->regencies_model->get_all();
        // var_dump($regencies);
        $this->load->view(
            'auth-template',
            [
                'page' => 'register',
                'data' => [
                    //'regencies' => $regencies
                ]
            ]
        );
    }

    /**
     * Activate the user
     *
     * @param int         $id   The user ID
     * @param string|bool $code The activation code
     */
    public function activate($id, $code = FALSE)
    {
        $activation = FALSE;

        if ($code !== FALSE) {
            $activation = $this->ion_auth->activate($id, $code);
        } else if ($this->ion_auth->is_admin()) {
            $activation = $this->ion_auth->activate($id);
        }

        if ($activation) {
            // redirect them to the auth page
            $this->session->set_flashdata('success', $this->ion_auth->messages());
            redirect("security/auth", 'refresh');
        } else {
            // redirect them to the forgot password page
            $this->session->set_flashdata('error', $this->ion_auth->errors());
            redirect("security/auth", 'refresh');
        }
    }

    public function forgot()
    {
        $this->load->view(
            'auth-template',
            [
                'page' => 'forgot',
            ]
        );
    }

    public function process_forgot_password()
    {
        $email = $this->input->post('email');

        //validate 
        $this->form_validation->set_rules('email', 'Email Address', 'required');
        if ($this->form_validation->run() == false) {
           
            //set any errors and display the form
            $message = (validation_errors()) ? validation_errors() : $this->session->flashdata('message');

            $this->session->set_flashdata('error', $message);
            redirect('security/auth/forgot', 'refresh');

        } else {

            //run the forgotten password method to email an activation code to the user
            $forgotten = $this->ion_auth->forgotten_password($this->input->post('email'));

            // var_dump($forgotten);die();

            if ($forgotten) { //if there were no errors

                //send the email to reset password

                $message = $this->load->view('email-forgotpassword', $forgotten, true);
                //$send = kpi_send_email($email, 'Reset Password KPI User', $message);

                //set success message
                $this->session->set_flashdata('success', $this->ion_auth->messages());
                redirect("security/auth/", 'refresh'); //we should display a confirmation page here instead of the login page
            } else {
                $this->session->set_flashdata('error', $this->ion_auth->errors());
                redirect("security/auth/forgot", 'refresh');
            }

            redirect('security/auth/forgot', 'refresh');
        }
        //process forgot password

    }

    /**
     * @return array A CSRF key-value pair
     */
    public function _get_csrf_nonce()
    {
        $this->load->helper('string');
        $key = random_string('alnum', 8);
        $value = random_string('alnum', 20);
        $this->session->set_flashdata('csrfkey', $key);
        $this->session->set_flashdata('csrfvalue', $value);

        return [$key => $value];
    }
    
    /**
     * @return bool Whether the posted CSRF token matches
     */
    public function _valid_csrf_nonce(){
        $csrfkey = $this->input->post($this->session->flashdata('csrfkey'));
        if ($csrfkey && $csrfkey === $this->session->flashdata('csrfvalue'))
        {
            return TRUE;
        }
            return FALSE;
    }

    public function reset_password($code = NULL){
        if (!$code)
        {
            // Redirect to forgot password page if no code is provided
            $this->session->set_flashdata('error', 'Kode reset password tidak ditemukan. Silakan request reset password terlebih dahulu.');
            redirect("security/auth/forgot", 'refresh');
            return;
        }
        
        $user = $this->ion_auth->forgotten_password_check($code);

        if ($user) {
            //code id valid

            // if the code is valid then display the password reset form

            $this->form_validation->set_rules('new', $this->lang->line('reset_password_validation_new_password_label'), 'required|min_length[' . $this->config->item('min_password_length', 'ion_auth') . ']|matches[new_confirm]');
            $this->form_validation->set_rules('new_confirm', $this->lang->line('reset_password_validation_new_password_confirm_label'), 'required');

            if ($this->form_validation->run() === FALSE)
            {
                // display the form

                $this->data=[];
                // set the flash data error message if there is one
                $this->data['message'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('message');

                $this->data['min_password_length'] = $this->config->item('min_password_length', 'ion_auth');
                $this->data['new_password'] = [
                    'name' => 'new',
                    'id' => 'new',
                    'type' => 'password',
                    'pattern' => '^.{' . $this->data['min_password_length'] . '}.*$',
                ];
                $this->data['new_password_confirm'] = [
                    'name' => 'new_confirm',
                    'id' => 'new_confirm',
                    'type' => 'password',
                    'pattern' => '^.{' . $this->data['min_password_length'] . '}.*$',
                ];
                $this->data['user_id'] = [
                    'name' => 'user_id',
                    'id' => 'user_id',
                    'type' => 'hidden',
                    'value' => $user->id,
                ];
                $this->data['csrf'] = $this->_get_csrf_nonce();
                $this->data['code'] = $code;

                // render
                $this->load->view(
                    'auth-template',
                    [
                        'page' => 'reset_password',
                        'data' => $this->data
                    ]
                );
            }
            else
            {
                $identity = $user->{$this->config->item('identity', 'ion_auth')};

                // do we have a valid request?
                if ($this->_valid_csrf_nonce() === FALSE || $user->id != $this->input->post('user_id'))
                {

                    // something fishy might be up
                    $this->ion_auth->clear_forgotten_password_code($identity);

                    show_error($this->lang->line('error_csrf'));

                }
                else
                {
                    // finally change the password
                    $change = $this->ion_auth->reset_password($identity, $this->input->post('new'));
                    // var_dump($change);
                    // var_dump($identity);
                    // var_dump('valie');die();
                    
                    if ($change)
                    {
                        // if the password was successfully changed
                        $this->session->set_flashdata('success', $this->ion_auth->messages());
                        redirect("security/auth", 'refresh');
                    }
                    else
                    {
                        $this->session->set_flashdata('success', $this->ion_auth->errors());
                        redirect('security/auth/reset_password/' . $code, 'refresh');
                    }
                }
            }
        }else{
            // if the code is invalid then send them back to the forgot password page
            $this->session->set_flashdata('error', $this->ion_auth->errors());
            redirect("security/auth/forgot", 'refresh');

        }
    }

    /**
     * Change password
     */
    public function change_password()
    {
        // Check if user is logged in
        if (!$this->ion_auth->logged_in()) {
            $this->session->set_flashdata('error', 'Anda harus login terlebih dahulu.');
            redirect('security/auth', 'refresh');
            return;
        }

        $user = $this->ion_auth->user()->row();
        if (!$user) {
            $this->session->set_flashdata('error', 'User tidak ditemukan.');
            redirect('security/auth', 'refresh');
            return;
        }

        // Set validation rules
        $this->form_validation->set_rules('old', 'Password Lama', 'required');
        $this->form_validation->set_rules('new', 'Password Baru', 'required|min_length[' . $this->config->item('min_password_length', 'ion_auth') . ']|matches[new_confirm]');
        $this->form_validation->set_rules('new_confirm', 'Konfirmasi Password Baru', 'required');

        if ($this->form_validation->run() === FALSE) {
            // Display the form
            $this->data = [];
            $this->data['message'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('message');
            $this->data['min_password_length'] = $this->config->item('min_password_length', 'ion_auth');
            $this->data['user_id'] = $user->id;

            // Render view
            $this->load->view(
                'auth-template',
                [
                    'page' => 'change_password',
                    'data' => $this->data
                ]
            );
        } else {
            // Process password change
            $identity = $user->{$this->config->item('identity', 'ion_auth')};
            $old_password = $this->input->post('old');
            $new_password = $this->input->post('new');

            $change = $this->ion_auth->change_password($identity, $old_password, $new_password);

            if ($change) {
                // Password successfully changed
                $this->session->set_flashdata('success', $this->ion_auth->messages());
                // Logout user to force re-login with new password
                $this->logout();
            } else {
                // Password change failed
                $errors = $this->ion_auth->errors_array();
                $error_message = !empty($errors) ? implode('<br>', $errors) : 'Gagal mengubah password. Pastikan password lama benar.';
                $this->session->set_flashdata('error', $error_message);
                redirect('security/auth/change_password', 'refresh');
            }
        }
    }

    /**
     * List all users
     */
    public function users()
    {
        if (!$this->ion_auth->logged_in() || !$this->ion_auth->is_admin()) {
            redirect('security/auth', 'refresh');
        }

        // Load helper dan model
        $this->load->helper('data_filter');
        $this->load->model('master/Skpd_model', 'skpd_model');
        
        // Get SKPD list untuk filter (admin bisa pilih semua atau filter per SKPD)
        if (is_admin_role()) {
            $data['skpd_list'] = $this->skpd_model->get_all();
        } else {
            // Non-admin hanya bisa lihat SKPD mereka sendiri
            $user_skpd_id = get_user_skpd_id();
            if ($user_skpd_id) {
                $skpd = $this->skpd_model->get($user_skpd_id);
                $data['skpd_list'] = $skpd ? array($skpd) : array();
            } else {
                $data['skpd_list'] = array();
            }
        }
        
        // Get groups/roles untuk filter
        $data['groups'] = $this->ion_auth->groups()->result_array();

        $data['page_title'] = 'Manajemen User';
        $data['breadcrumb'] = array(
            array('title' => 'Security', 'url' => ''),
            array('title' => 'Manajemen User', 'url' => '')
        );
        $data['content'] = $this->load->view('security/users/index', $data, TRUE);
        $this->load->view('templates/duralux/layout', $data);
    }

    /**
     * Get users for datatable
     */
    public function users_datatable()
    {
        if (!$this->ion_auth->logged_in() || !$this->ion_auth->is_admin()) {
            show_404();
        }

        // Load helper
        $this->load->helper('data_filter');
        $this->load->model('master/Skpd_model', 'skpd_model');

        try {
            $draw = intval($this->input->post("draw")) ? intval($this->input->post("draw")) : 1;
            $start = intval($this->input->post("start")) ? intval($this->input->post("start")) : 0;
            $length = intval($this->input->post("length")) ? intval($this->input->post("length")) : 10;
            $search = $this->input->post("search");
            $search_value = (isset($search["value"]) && !empty($search["value"])) ? $search["value"] : "";
            $order = $this->input->post("order");
            
            // Get filter parameters
            $filter_skpd_id = $this->input->post("filter_skpd_id");
            $filter_role = $this->input->post("filter_role");

            // Get all users
            $users_query = $this->ion_auth->users()->result();
            
            // Apply SKPD filter
            if (!empty($filter_skpd_id)) {
                $users_query = array_filter($users_query, function($user) use ($filter_skpd_id) {
                    return isset($user->skpd_id) && $user->skpd_id == $filter_skpd_id;
                });
            } elseif (!is_admin_role()) {
                // Non-admin hanya bisa lihat users dari SKPD mereka
                $user_skpd_id = get_user_skpd_id();
                if ($user_skpd_id) {
                    $users_query = array_filter($users_query, function($user) use ($user_skpd_id) {
                        return isset($user->skpd_id) && $user->skpd_id == $user_skpd_id;
                    });
                } else {
                    $users_query = array();
                }
            }
            
            // Apply role/group filter
            if (!empty($filter_role)) {
                $users_query = array_filter($users_query, function($user) use ($filter_role) {
                    $user_groups = $this->ion_auth->get_users_groups($user->id)->result();
                    foreach ($user_groups as $group) {
                        if ($group->id == $filter_role || $group->name == $filter_role) {
                            return true;
                        }
                    }
                    return false;
                });
            }
            
            // Get total records
            $total_records = count($users_query);

            // Apply search filter
            $filtered_users = $users_query;
            if (!empty($search_value)) {
                $filtered_users = array_filter($users_query, function($user) use ($search_value) {
                    return (
                        stripos($user->first_name, $search_value) !== false ||
                        stripos($user->last_name, $search_value) !== false ||
                        stripos($user->email, $search_value) !== false ||
                        stripos($user->username, $search_value) !== false
                    );
                });
            }

            $filtered_records = count($filtered_users);

            // Apply ordering
            if (!empty($order) && isset($order[0])) {
                $column_index = intval($order[0]["column"]);
                $column_dir = $order[0]["dir"];
                
                usort($filtered_users, function($a, $b) use ($column_index, $column_dir) {
                    $columns = array('id', 'first_name', 'last_name', 'email', 'active');
                    $field = isset($columns[$column_index]) ? $columns[$column_index] : 'first_name';
                    
                    $value_a = isset($a->$field) ? $a->$field : '';
                    $value_b = isset($b->$field) ? $b->$field : '';
                    
                    if ($column_dir == 'asc') {
                        return strcmp($value_a, $value_b);
                    } else {
                        return strcmp($value_b, $value_a);
                    }
                });
            }

            // Apply pagination
            $paginated_users = array_slice($filtered_users, $start, $length);

            // Build data array
            $data = array();
            foreach ($paginated_users as $user) {
                $groups = $this->ion_auth->get_users_groups($user->id)->result();
                $group_names = array();
                foreach ($groups as $group) {
                    $group_names[] = $group->name;
                }
                
                // Check for active status (could be 'active' or 'is_active')
                $active_status = 0;
                if (isset($user->active)) {
                    $active_status = intval($user->active);
                } elseif (isset($user->is_active)) {
                    $active_status = intval($user->is_active);
                }
                
                // Get SKPD name
                $skpd_name = '-';
                if (isset($user->skpd_id) && $user->skpd_id) {
                    $skpd = $this->skpd_model->get($user->skpd_id);
                    if ($skpd) {
                        $skpd_name = $skpd->nama_skpd;
                    }
                }
                
                $data[] = array(
                    'id' => intval($user->id),
                    'first_name' => $user->first_name ? $user->first_name : '',
                    'last_name' => $user->last_name ? $user->last_name : '',
                    'email' => $user->email,
                    'username' => $user->username ? $user->username : $user->email,
                    'groups' => implode(', ', $group_names),
                    'skpd' => $skpd_name,
                    'active' => $active_status
                );
            }

            $output = array(
                "draw" => $draw,
                "recordsTotal" => intval($total_records),
                "recordsFiltered" => intval($filtered_records),
                "data" => $data
            );

        } catch (Exception $e) {
            log_message('error', 'Users datatable error: ' . $e->getMessage());
            $output = array(
                "draw" => isset($draw) ? $draw : 1,
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => array(),
                "error" => "An error occurred while processing your request."
            );
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($output));
    }

    /**
     * Create a new user
     */
    public function create_user()
    {
        if (!$this->ion_auth->logged_in() || !$this->ion_auth->is_admin()) {
            redirect('security/auth', 'refresh');
        }

        // Load SKPD model
        $this->load->model('master/Skpd_model', 'skpd_model');

        if ($this->input->post()) {
            $identity = $this->input->post('email');
            $password = $this->input->post('password');
            $email = $this->input->post('email');
            $additional_data = array(
                'first_name' => $this->input->post('first_name'),
                'last_name' => $this->input->post('last_name'),
                'phone' => $this->input->post('phone'),
                'company' => $this->input->post('company')
            );
            
            // Tambahkan skpd_id ke additional_data jika ada
            $skpd_id = $this->input->post('skpd_id');
            if ($skpd_id) {
                $additional_data['skpd_id'] = $skpd_id;
            }
            
            $groups = $this->input->post('groups') ? $this->input->post('groups') : array();

            // Register user (skpd_id akan otomatis ter-insert jika ada di tabel users)
            $user_id = $this->ion_auth->register($identity, $password, $email, $additional_data, $groups);
            
            if ($user_id) {
                // Jika register mengembalikan array (email activation), ambil id dari array
                if (is_array($user_id) && isset($user_id['id'])) {
                    $user_id = $user_id['id'];
                }
                
                // Update skpd_id jika belum ter-insert (backup method)
                if ($skpd_id && is_numeric($user_id)) {
                    $this->db->where('id', $user_id);
                    $this->db->update('users', array('skpd_id' => $skpd_id));
                }
                
                $this->session->set_flashdata('success', 'User berhasil ditambahkan');
                redirect('security/auth/users', 'refresh');
            } else {
                $errors = $this->ion_auth->errors_array();
                $error_message = !empty($errors) ? implode('<br>', $errors) : 'Gagal menambahkan user';
                $this->session->set_flashdata('error', $error_message);
                redirect('security/auth/create_user', 'refresh');
            }
        } else {
            $data['groups'] = $this->ion_auth->groups()->result_array();
            // Create role to group mapping
            $data['role_group_mapping'] = array();
            foreach ($data['groups'] as $group) {
                $data['role_group_mapping'][$group['name']] = $group['id'];
            }
            
            // Load SKPD list untuk dropdown
            $data['skpd_list'] = $this->skpd_model->get_all();
            
            $data['page_title'] = 'Tambah User';
            $data['breadcrumb'] = array(
                array('title' => 'Security', 'url' => 'security/auth/users'),
                array('title' => 'Tambah User', 'url' => '')
            );
            $data['content'] = $this->load->view('security/users/create', $data, TRUE);
            $this->load->view('templates/duralux/layout', $data);
        }
    }

    /**
     * Edit a user
     */
    public function edit_user($id)
    {
        if (!$this->ion_auth->logged_in() || !$this->ion_auth->is_admin()) {
            redirect('security/auth', 'refresh');
        }

        // Load SKPD model
        $this->load->model('master/Skpd_model', 'skpd_model');

        $user = $this->ion_auth->user($id)->row();
        if (!$user) {
            show_404();
        }

        if ($this->input->post()) {
            $data = array(
                'first_name' => $this->input->post('first_name'),
                'last_name' => $this->input->post('last_name'),
                'phone' => $this->input->post('phone'),
                'company' => $this->input->post('company')
            );

            if ($this->input->post('password')) {
                $data['password'] = $this->input->post('password');
            }

            // Update skpd_id (bisa diupdate langsung melalui ion_auth->update karena akan di-filter)
            $skpd_id = $this->input->post('skpd_id');
            if ($skpd_id) {
                $data['skpd_id'] = $skpd_id;
            } else {
                // Jika tidak dipilih, set null
                $data['skpd_id'] = NULL;
            }

            // Update groups
            $this->ion_auth->remove_from_group('', $id);
            $groupData = $this->input->post('groups');
            if (isset($groupData) && !empty($groupData)) {
                foreach ($groupData as $grp) {
                    $this->ion_auth->add_to_group($grp, $id);
                }
            }

            if ($this->ion_auth->update($user->id, $data)) {
                $this->session->set_flashdata('success', 'User berhasil diupdate');
                redirect('security/auth/users', 'refresh');
            } else {
                $errors = $this->ion_auth->errors_array();
                $error_message = !empty($errors) ? implode('<br>', $errors) : 'Gagal mengupdate user';
                $this->session->set_flashdata('error', $error_message);
                redirect('security/auth/edit_user/' . $id, 'refresh');
            }
        } else {
            $data['user'] = $user;
            $data['groups'] = $this->ion_auth->groups()->result_array();
            $currentGroups = $this->ion_auth->get_users_groups($id)->result();
            $data['currentGroups'] = array();
            $data['currentRole'] = '';
            foreach ($currentGroups as $group) {
                $data['currentGroups'][] = $group->id;
                // Set current role from first group (usually there's only one primary group)
                if (empty($data['currentRole'])) {
                    $data['currentRole'] = $group->name;
                }
            }
            
            // Create role to group mapping
            $data['role_group_mapping'] = array();
            foreach ($data['groups'] as $group) {
                $data['role_group_mapping'][$group['name']] = $group['id'];
            }

            // Load SKPD list untuk dropdown
            $data['skpd_list'] = $this->skpd_model->get_all();

            $data['page_title'] = 'Edit User';
            $data['breadcrumb'] = array(
                array('title' => 'Security', 'url' => 'security/auth/users'),
                array('title' => 'Edit User', 'url' => '')
            );
            $data['content'] = $this->load->view('security/users/edit', $data, TRUE);
            $this->load->view('templates/duralux/layout', $data);
        }
    }

    /**
     * Delete a user
     */
    public function delete_user($id)
    {
        if (!$this->ion_auth->logged_in() || !$this->ion_auth->is_admin()) {
            redirect('security/auth', 'refresh');
        }

        if ($this->ion_auth->delete_user($id)) {
            $this->session->set_flashdata('success', 'User berhasil dihapus');
        } else {
            $errors = $this->ion_auth->errors_array();
            $error_message = !empty($errors) ? implode('<br>', $errors) : 'Gagal menghapus user';
            $this->session->set_flashdata('error', $error_message);
        }

        redirect('security/auth/users', 'refresh');
    }

    /**
     * Activate/Deactivate user
     */
    public function toggle_user($id)
    {
        if (!$this->ion_auth->logged_in() || !$this->ion_auth->is_admin()) {
            redirect('security/auth', 'refresh');
        }

        $user = $this->ion_auth->user($id)->row();
        if (!$user) {
            show_404();
        }

        // Check for active status (could be 'active' or 'is_active')
        $is_active = false;
        if (isset($user->active)) {
            $is_active = ($user->active == 1);
        } elseif (isset($user->is_active)) {
            $is_active = ($user->is_active == 1);
        }

        if ($is_active) {
            $this->ion_auth->deactivate($id);
            $this->session->set_flashdata('success', 'User berhasil dinonaktifkan');
        } else {
            $this->ion_auth->activate($id);
            $this->session->set_flashdata('success', 'User berhasil diaktifkan');
        }

        redirect('security/auth/users', 'refresh');
    }
}
