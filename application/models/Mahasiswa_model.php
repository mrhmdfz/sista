<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model
{
    private $your_table = 'tbl_mahasiswa';
    private $your_table_id = 'id_mahasiswa';
    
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

    public function getByUserId($id_user)
    {
        return $this->db->get_where($this->your_table, ['id_user' => $id_user])->row_array();
    }
    
    public function get_nama_by_id($id_user)
    {
        return $this->db->select('nama')
            ->where('id_user', $id_user)
            ->get('tbl_mahasiswa')
            ->row('nama');
    }
    
    public function getPembimbingByMahasiswa($id_mahasiswa)
    {
        $this->db->select('
            d.id_dosen,
            d.nama,
            p.tipe
        ');
        $this->db->from('tbl_pembimbing p');
        $this->db->join('tbl_dosen d', 'd.id_dosen = p.id_dosen', 'left');
        $this->db->where('p.id_mahasiswa', $id_mahasiswa);
        $this->db->where('p.status', 'Disetujui');
        $result = $this->db->get()->result_array();

        $data = [
            'id_utama' => null,
            'utama' => null,
            'id_pendamping' => null,
            'pendamping' => null
        ];

        foreach ($result as $row) {
            if (strtolower($row['tipe']) == 'utama') {
                $data['id_utama'] = $row['id_dosen'];
                $data['utama'] = $row['nama'];
            } elseif (strtolower($row['tipe']) == 'pendamping') {
                $data['id_pendamping'] = $row['id_dosen'];
                $data['pendamping'] = $row['nama'];
            }
        }

        return $data;
    }
    
    public function getMahasiswaWithPembimbingLengkap()
    {
        $this->db->select('
            m.id_user AS id_mahasiswa,
            m.nama,
            m.nim,
            COUNT(CASE WHEN p.status = "Disetujui" THEN 1 END) AS total_pembimbing
        ');
        $this->db->from('tbl_mahasiswa m');
        $this->db->join('tbl_pembimbing p', 'p.id_mahasiswa = m.id_user', 'left');
        $this->db->group_by('m.id_user');
        $this->db->having('total_pembimbing >=', 2);
        $this->db->order_by('m.nama', 'ASC');
        return $this->db->get()->result_array();
    }

}