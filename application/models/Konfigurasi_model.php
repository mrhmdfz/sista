<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Konfigurasi_model extends CI_Model
{
    // private $table = 'tbl_konfigurasi_honor';
    private $table_peran = 'tbl_honor_jabatan_peran';

    public function get()
    {
        // $global = $this->db->get_where($this->table, ['id' => 1])->row();

        // // Jika belum ada record, buat default otomatis
        // if (!$global) {
        //     $this->db->insert($this->table, [
        //         'id' => 1,
        //         'honor_bimbing' => 0,
        //         'honor_uji_proposal' => 0,
        //         'honor_uji_kompre' => 0,
        //         'honor_profesor' => 0,
        //         'honor_lektor_kepala' => 0,
        //         'honor_lektor' => 0,
        //         'honor_asisten_ahli' => 0,
        //         'updated_at' => date('Y-m-d H:i:s')
        //     ]);
        //     $global = $this->db->get_where($this->table, ['id' => 1])->row();
        // }

        $peran = $this->db->get($this->table_peran)->result();

        return [
            // 'global' => $global,
            'peran' => $peran
        ];
    }

    // public function update_global($id, $data)
    // {
    //     $this->db->where('id', $id);
    //     return $this->db->update($this->table, $data);
    // }

    public function update_peran($peran_data)
    {
        foreach ($peran_data as $id => $row) {
            $this->db->where('id', $id);
            $this->db->update($this->table_peran, $row);
        }
    }
}