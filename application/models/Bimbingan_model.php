<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Bimbingan_model extends CI_Model
{
    private $your_table = 'tbl_bimbingan';
    private $your_table_id = 'id_bimbingan';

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
    
    // daftar pembimbing mahasiswa (utama & pendamping)
    public function get_pembimbing_by_mahasiswa($id_user)
    {
        return $this->db->select('
                p.id_pembimbing,
                p.id_dosen,
                p.id_mahasiswa,
                p.tipe,
                p.status,
                p.assigned_at,
                d.nama AS nama_dosen,
                d.bidang_keahlian,
                d.jabatan,
                d.tipe_pembimbing,
                u.photo
            ')
            ->from('tbl_pembimbing p')
            ->join('tbl_dosen d', 'p.id_dosen = d.id_dosen') // penting: id_dosen menunjuk ke id_user
            ->join('tbl_users u', 'd.id_user = u.id_user', 'left')
            ->where('p.id_mahasiswa', $id_user) // id_mahasiswa = id_user mahasiswa
            ->where('p.status', 'Disetujui')
            ->order_by('p.tipe', 'ASC')
            ->get()
            ->result_array();
    }

    // daftar mahasiswa bimbingan (untuk dosen)
    public function get_mahasiswa_by_dosen($id_dosen)
    {
        $this->db->select('p.*, m.nama as nama_mahasiswa, m.id_user as id_user_mahasiswa');
        $this->db->from('tbl_pembimbing p');
        $this->db->join('tbl_mahasiswa m', 'p.id_mahasiswa = m.id_user');
        $this->db->where('p.id_dosen', $id_dosen);
        $this->db->where('p.status', 'Disetujui');
        return $this->db->get()->result();
    }

    // Ambil seluruh chat antara mahasiswa dan dosen tertentu
    // public function get_chat($id_mahasiswa, $id_dosen)
    // {
    //     $this->db->select('b.*, u.fullname AS nama_pengirim, u.role');
    //     $this->db->from('tbl_bimbingan b');
    //     $this->db->join('tbl_users u', 'b.pengirim = u.username', 'left');
    //     $this->db->where('b.id_mahasiswa', $id_mahasiswa);
    //     $this->db->where('b.id_dosen', $id_dosen);
    //     $this->db->order_by('b.created_at', 'ASC');
    //     return $this->db->get()->result_array();
    // }
    
    public function get_chat($id_mahasiswa, $id_dosen)
    {
        return $this->db->select('
                b.*, 
                m.nama AS nama_mahasiswa,
                d.nama AS nama_dosen,
                u.fullname AS nama_pengirim,
                u.role
            ')
            ->from('tbl_bimbingan b')
            ->join('tbl_mahasiswa m', 'b.id_mahasiswa = m.id_user', 'left')
            ->join('tbl_dosen d', 'b.id_dosen = d.id_dosen', 'left')
            ->join('tbl_users u', 'b.pengirim = u.username', 'left')
            ->where('b.id_mahasiswa', $id_mahasiswa)
            ->where('b.id_dosen', $id_dosen)
            ->order_by('b.created_at', 'ASC')
            ->get()
            ->result_array();
    }

    // Simpan pesan baru (teks atau dengan lampiran)
    public function insert_chat($data)
    {
        return $this->db->insert('tbl_bimbingan', $data);
    }

    public function getAllSummary()
    {
        return $this->db->select('
            b.id_mahasiswa,
            b.id_dosen,
            m.nama AS nama_mahasiswa,
            d.nama AS nama_dosen,
            COUNT(b.id_bimbingan) AS total_chat,
            MAX(b.created_at) AS last_chat
        ')
        ->from('tbl_bimbingan b')
        ->join('tbl_mahasiswa m', 'b.id_mahasiswa = m.id_user')
        ->join('tbl_dosen d', 'b.id_dosen = d.id_dosen')
        ->group_by(['b.id_mahasiswa', 'b.id_dosen'])
        ->order_by('last_chat', 'DESC')
        ->get()
        ->result_array();
    }
    public function getAllSummaryByProdi($prodi)
    {
        return $this->db->select('
            b.id_mahasiswa,
            b.id_dosen,
            m.nama AS nama_mahasiswa,
            d.nama AS nama_dosen,
            COUNT(b.id_bimbingan) AS total_chat,
            MAX(b.created_at) AS last_chat
        ')
        ->from('tbl_bimbingan b')
        ->join('tbl_mahasiswa m', 'b.id_mahasiswa = m.id_user')
        ->join('tbl_dosen d', 'b.id_dosen = d.id_dosen')
        ->where('m.prodi', $prodi)
        ->group_by(['b.id_mahasiswa', 'b.id_dosen'])
        ->order_by('last_chat', 'DESC')
        ->get()
        ->result_array();
    }

}