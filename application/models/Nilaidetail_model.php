<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Nilaidetail_model extends CI_Model
{
    private $table = 'tbl_nilai_detail';
    private $id = 'id_detail';

    public function getByNilai($id_nilai)
    {
        $this->db->select('tbl_nilai_detail.*, tbl_aspek_penilaian.nama_aspek, tbl_aspek_penilaian.persentase');
        $this->db->from($this->table);
        $this->db->join('tbl_aspek_penilaian', 'tbl_aspek_penilaian.id_aspek = tbl_nilai_detail.id_aspek');
        $this->db->where('id_nilai', $id_nilai);
        return $this->db->get()->result_array();
    }
    
    public function getByMahasiswaAndTipe($id_mahasiswa, $id_tipe)
    {
        $this->db->select('nd.*, nd.id_nilai, a.nama_aspek, a.persentase, n.id_dosen');
        $this->db->from('tbl_nilai_detail nd');
        $this->db->join('tbl_nilai n', 'n.id_nilai = nd.id_nilai', 'left');
        $this->db->join('tbl_aspek_penilaian a', 'a.id_aspek = nd.id_aspek', 'left');
        $this->db->where(['n.id_mahasiswa' => $id_mahasiswa, 'n.id_tipe' => $id_tipe]);
        return $this->db->get()->result_array();
    }

    public function insertBatch($data)
    {
        return $this->db->insert_batch($this->table, $data);
    }

    public function deleteByNilai($id_nilai)
    {
        return $this->db->delete($this->table, ['id_nilai' => $id_nilai]);
    }
}