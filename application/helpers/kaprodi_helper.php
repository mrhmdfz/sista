<?php
defined('BASEPATH') or exit('No direct script access allowed');

if (!function_exists('get_kaprodi_from_mahasiswa')) {
    function get_kaprodi_from_mahasiswa($id_mahasiswa)
    {
        $CI =& get_instance();

        // Ambil prodi mahasiswa
        $mhs = $CI->db->select('prodi')
                      ->get_where('tbl_mahasiswa', ['id_mahasiswa' => $id_mahasiswa])
                      ->row_array();

        if (!$mhs || empty($mhs['prodi'])) {
            return ['ketua_prodi' => '-', 'nidn_ketua_prodi' => '-'];
        }

        // Ambil data Kaprodi dari tabel prodi
        $prodi = $CI->db->get_where('tbl_prodi', ['nama_prodi' => $mhs['prodi']])->row_array();

        if (!$prodi) {
            return ['ketua_prodi' => '-', 'nidn_ketua_prodi' => '-'];
        }

        return [
            'ketua_prodi' => $prodi['ketua_prodi'] ?? '-',
            'nidn_ketua_prodi' => $prodi['nidn_ketua_prodi'] ?? '-'
        ];
    }
}