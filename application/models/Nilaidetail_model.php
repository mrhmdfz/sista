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

    public function insertBatch($data)
    {
        return $this->db->insert_batch($this->table, $data);
    }

    public function deleteByNilai($id_nilai)
    {
        return $this->db->delete($this->table, ['id_nilai' => $id_nilai]);
    }
}