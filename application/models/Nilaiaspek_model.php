<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Nilaiaspek_model extends CI_Model
{
    private $table = 'tbl_aspek_penilaian';
    private $id = 'id_aspek';

    // ✅ ambil semua aspek berdasarkan tipe penilaian
    public function getAllByTipe($id_tipe)
    {
        return $this->db
            ->where('id_tipe', $id_tipe)
            ->get($this->table)
            ->result_array();
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data)
    {
        return $this->db->update($this->table, $data, [$this->id => $id]);
    }

    public function delete($id)
    {
        return $this->db->delete($this->table, [$this->id => $id]);
    }

    public function getById($id)
    {
        return $this->db
            ->where($this->id, $id)
            ->get($this->table)
            ->row_array();
    }
}