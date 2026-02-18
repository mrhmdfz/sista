<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Konsentrasi_model extends CI_Model
{
    private $your_table = 'tbl_konsentrasi';
    private $your_table_id = 'id_konsentrasi';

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
    
    public function getByProdi($prodi)
    {
        return $this->db->get_where($this->your_table, ['prodi' => $prodi])->result_array();
    }
    
}