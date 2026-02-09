<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Template extends MY_Controller
{
    public $menus = [
        [
            'id'    => 'kelompok',
            'name'  => 'Kelompok',
            'uri'   => 'pendaftaran/kelompok',
            'label' => 'new',
            'icon'  => 'fa fa-th',
            'role'  => [1]
        ],
    ];

    public function __construct()
    {
        parent::__construct();
    }

    public function index($data = [])
    {
        $this->loadTemplate($data, 'main');
    }

    public function user($data = [])
    {
        $this->loadTemplate($data, 'main');
    }

    // ⬇️ GANTI NAMA METHOD (JANGAN "public")
    public function public_page($data = [])
    {
        $data['header'] = 'template/header';
        $data['js']     = 'template/js';

        if (!empty($data['breadcrumbs'])) {
            foreach ($data['breadcrumbs'] as $key => $value) {
                $this->breadcrumbs->push($key, $value);
            }
        }

        $data['menus'] = $this->menus;
        $this->load->view('main_public', $data);
    }

    // helper internal
    private function loadTemplate($data, $view)
    {
        $data['header']           = 'template/header';
        $data['topbar']           = 'template/topbar';
        $data['sidebar']          = 'template/sidebar';
        $data['control_sidebar']  = 'template/control_sidebar';
        $data['content_header']   = 'template/content_header';
        $data['js']               = 'template/js';
        $data['footer']           = 'template/footer';

        if (!empty($data['breadcrumbs'])) {
            foreach ($data['breadcrumbs'] as $key => $value) {
                $this->breadcrumbs->push($key, $value);
            }
        }

        $data['menus'] = $this->menus;
        $this->load->view($view, $data);
    }
}
