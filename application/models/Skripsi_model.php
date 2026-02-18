<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Skripsi_model extends CI_Model
{
    private $your_table = 'tbl_skripsi';
    private $your_table_id = 'id_skripsi';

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
    
    public function updateByMahasiswa($data, $id_mahasiswa)
    {
        $this->db->update($this->your_table, $data, ['id_mahasiswa' => $id_mahasiswa]);
    }

    public function getAllJoinMahasiswa()
    {
        $this->db->select('tbl_skripsi.*, tbl_mahasiswa.nama, tbl_mahasiswa.nim');
        $this->db->from('tbl_skripsi');
        $this->db->join('tbl_mahasiswa', 'tbl_mahasiswa.id_user = tbl_skripsi.id_mahasiswa');
        return $this->db->get()->result_array();
    }

    public function getAllJoinMahasiswaByProdi($prodi)
    {
        $this->db->select('tbl_skripsi.*, tbl_mahasiswa.nama, tbl_mahasiswa.nim, tbl_mahasiswa.prodi');
        $this->db->from('tbl_skripsi');
        $this->db->join('tbl_mahasiswa', 'tbl_mahasiswa.id_user = tbl_skripsi.id_mahasiswa');
        $this->db->where('tbl_mahasiswa.prodi', $prodi);
        return $this->db->get()->result_array();
    }

}