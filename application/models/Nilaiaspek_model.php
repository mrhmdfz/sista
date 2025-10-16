<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Nilaiaspek_model extends CI_Model
{
    private $table = 'tbl_aspek_penilaian';
    private $id = 'id_aspek';

    public function getAllByTipe($id_tipe)
    {
        return $this->db->get_where($this->table, ['id_tipe' => $id_tipe])->result_array();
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
}