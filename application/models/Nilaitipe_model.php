<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Nilaitipe_model extends CI_Model
{
    private $table = 'tbl_tipe_penilaian';
    private $id = 'id_tipe';

    public function getAll()
    {
        return $this->db->get($this->table)->result_array();
    }

    public function getById($id)
    {
        return $this->db->get_where($this->table, [$this->id => $id])->row_array();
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

    public function getByName($nama)
    {
        $this->db->like('nama_tipe', ucfirst($nama));
        return $this->db->get($this->table)->row_array();
    }

}