<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Data Filter Helper
 * Helper untuk filtering data berdasarkan SKPD dan role user
 */

if (!function_exists('get_user_skpd_id')) {
    /**
     * Mendapatkan SKPD ID dari user yang sedang login
     * @return int|null
     */
    function get_user_skpd_id() {
        $CI =& get_instance();
        $skpd_id = $CI->session->userdata('skpd_id');
        
        // Jika belum ada di session, ambil dari database
        if (!$skpd_id && $CI->ion_auth->logged_in()) {
            $user = $CI->ion_auth->user()->row();
            if ($user && isset($user->skpd_id)) {
                $CI->session->set_userdata('skpd_id', $user->skpd_id);
                return $user->skpd_id;
            }
        }
        
        return $skpd_id;
    }
}

if (!function_exists('get_user_role')) {
    /**
     * Mendapatkan role dari user yang sedang login
     * @return string
     */
    function get_user_role() {
        $CI =& get_instance();
        $role = $CI->session->userdata('role');
        
        if (!$role && $CI->ion_auth->logged_in()) {
            $user = $CI->ion_auth->user()->row();
            if ($user) {
                $groups = $CI->ion_auth->get_users_groups($user->id);
                $role = 'user';
                if ($groups && $groups->num_rows() > 0) {
                    $role = $groups->row()->name;
                }
                $CI->session->set_userdata('role', $role);
            }
        }
        
        return $role ? $role : 'user';
    }
}

if (!function_exists('is_admin_role')) {
    /**
     * Cek apakah user adalah admin
     * @return bool
     */
    function is_admin_role() {
        $role = get_user_role();
        $admin_roles = ['admin', 'administrator', 'super_admin', 'bappeda'];
        return in_array(strtolower($role), $admin_roles);
    }
}

if (!function_exists('apply_skpd_filter')) {
    /**
     * Apply filter SKPD pada query builder
     * @param object $db CI_DB_query_builder instance
     * @param string $table_name Nama tabel
     * @param string $skpd_field Nama field SKPD (default: 'skpd_id')
     * @param bool $allow_admin_override Jika true, admin bisa bypass filter
     * @return object CI_DB_query_builder
     */
    function apply_skpd_filter($db, $table_name = '', $skpd_field = 'skpd_id', $allow_admin_override = true) {
        $CI =& get_instance();
        
        // Jika admin dan allow override, skip filter
        if ($allow_admin_override && is_admin_role()) {
            // Admin bisa akses semua, tapi bisa filter manual via parameter
            $filter_skpd = $CI->input->get('skpd_id');
            if ($filter_skpd) {
                $field = $table_name ? $table_name . '.' . $skpd_field : $skpd_field;
                $db->where($field, $filter_skpd);
            }
            return $db;
        }
        
        // Non-admin: filter berdasarkan SKPD mereka
        $skpd_id = get_user_skpd_id();
        if ($skpd_id) {
            $field = $table_name ? $table_name . '.' . $skpd_field : $skpd_field;
            $db->where($field, $skpd_id);
        }
        
        return $db;
    }
}

if (!function_exists('get_skpd_filter_where')) {
    /**
     * Mendapatkan kondisi WHERE untuk filter SKPD
     * @param string $table_name Nama tabel
     * @param string $skpd_field Nama field SKPD (default: 'skpd_id')
     * @param bool $allow_admin_override Jika true, admin bisa bypass filter
     * @return array|false Array kondisi WHERE atau false jika tidak perlu filter
     */
    function get_skpd_filter_where($table_name = '', $skpd_field = 'skpd_id', $allow_admin_override = true) {
        // Jika admin dan allow override, return false (tidak perlu filter)
        if ($allow_admin_override && is_admin_role()) {
            $CI =& get_instance();
            $filter_skpd = $CI->input->get('skpd_id');
            if ($filter_skpd) {
                $field = $table_name ? $table_name . '.' . $skpd_field : $skpd_field;
                return [$field => $filter_skpd];
            }
            return false; // Admin bisa akses semua
        }
        
        // Non-admin: filter berdasarkan SKPD mereka
        $skpd_id = get_user_skpd_id();
        if ($skpd_id) {
            $field = $table_name ? $table_name . '.' . $skpd_field : $skpd_field;
            return [$field => $skpd_id];
        }
        
        return false;
    }
}

if (!function_exists('auto_set_skpd_id')) {
    /**
     * Auto-set skpd_id pada data sebelum insert/update
     * @param array $data Data yang akan di-insert/update
     * @param string $skpd_field Nama field SKPD (default: 'skpd_id')
     * @param bool $allow_admin_override Jika true, admin bisa set manual
     * @return array Data dengan skpd_id yang sudah di-set
     */
    function auto_set_skpd_id($data, $skpd_field = 'skpd_id', $allow_admin_override = true) {
        // Jika admin dan allow override, biarkan mereka set manual
        if ($allow_admin_override && is_admin_role()) {
            // Jika sudah ada di data, gunakan yang ada
            if (isset($data[$skpd_field]) && !empty($data[$skpd_field])) {
                return $data;
            }
        }
        
        // Auto-set skpd_id jika belum ada
        if (!isset($data[$skpd_field]) || empty($data[$skpd_field])) {
            $skpd_id = get_user_skpd_id();
            if ($skpd_id) {
                $data[$skpd_field] = $skpd_id;
            }
        }
        
        return $data;
    }
}
