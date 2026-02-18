<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('is_admin_prodi')) {
    function is_admin_prodi()
    {
        $CI =& get_instance(); // ambil instance CI
        $id_user = $CI->session->userdata('id');
        
        // kalau belum login, amanin aja
        if (!$id_user) return false;

        $user = $CI->db->get_where('tbl_users', ['id_user' => $id_user])->row_array();

        // return true kalau admin punya prodi
        return !empty($user['prodi']);
    }
}