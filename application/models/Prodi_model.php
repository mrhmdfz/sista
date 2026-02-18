<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Prodi_model extends CI_Model
{
    private $your_table = 'tbl_prodi';
    private $your_table_id = 'id_prodi';

    public function __construct()
    {
        parent::__construct();
    }

    public function getAll()
    {
        return $this->db->get($this->your_table)->result_array();
    }

    public function insert($data)
    {
        $this->db->insert($this->your_table, $data);
    }

    public function update($data, $id)
    {
        $this->db->update($this->your_table, $data, [$this->your_table_id => $id]);
    }

    public function delete($id)
    {
        $this->db->delete($this->your_table, [$this->your_table_id => $id]);
    }

    public function getById($id)
    {
        return $this->db->get_where($this->your_table, [$this->your_table_id => $id])->row_array();
    }
    
    public function getByNama($nama_prodi)
    {
        return $this->db->get_where('tbl_prodi', ['nama_prodi' => $nama_prodi])->result_array();
    }

    public function getNamaById($id)
    {
        $this->db->select('nama_prodi');
        $this->db->from($this->your_table);
        $this->db->where($this->your_table_id, $id);
        $query = $this->db->get();
        return $query->row_array();
    }
}