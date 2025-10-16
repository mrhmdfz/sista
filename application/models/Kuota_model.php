<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kuota_model extends CI_Model
{
    private $table = 'tbl_kuota';
    private $id = 'id_kuota';

    public function getByDosen($id_dosen)
    {
        return $this->db->get_where($this->table, ['id_dosen' => $id_dosen])->row_array();
    }

    public function insert($data)
    {
        $this->db->insert($this->table, $data);
    }

    public function update($data, $id)
    {
        $this->db->update($this->table, $data, [$this->id => $id]);
    }

    public function updateByDosen($id_dosen, $data)
    {
        $this->db->update($this->table, $data, ['id_dosen' => $id_dosen]);
    }

    public function deleteByDosen($id_dosen)
    {
        $this->db->delete('tbl_kuota', ['id_dosen' => $id_dosen]);
    }
    
    public function tambahKuota($id_dosen)
    {
        $this->db->set('kuota_terpakai', 'kuota_terpakai - 1', FALSE);
        $this->db->where('id_dosen', $id_dosen);
        $this->db->update('tbl_kuota');
    }

    public function kurangiKuota($id_dosen)
    {
        $this->db->set('kuota_terpakai', 'kuota_terpakai + 1', FALSE);
        $this->db->where('id_dosen', $id_dosen);
        $this->db->update('tbl_kuota');
    }

    public function sisaKuota($id_dosen)
    {
        $kuota = $this->db->get_where('tbl_kuota', ['id_dosen' => $id_dosen])->row_array();
        if (!$kuota) return 0;
        return $kuota['kuota_total'] - $kuota['kuota_terpakai'];
    }
    
}