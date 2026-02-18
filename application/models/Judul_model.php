<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Judul_model extends CI_Model
{
    private $your_table    = 'tbl_judul';
    private $your_table_id = 'id_judul';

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
        return $this->db->affected_rows() > 0;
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

    public function getByMahasiswa($id_user)
    {
        return $this->db->get_where($this->your_table, ['id_mahasiswa' => $id_user])->row_array();
    }

    public function updateByMahasiswa($id_user, $data)
    {
        $this->db->where('id_mahasiswa', $id_user);
        $this->db->update($this->your_table, $data);
        return $this->db->affected_rows() > 0;
    }

    public function getAllByMahasiswa($id_user)
    {
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get_where($this->your_table, ['id_mahasiswa' => $id_user])->result_array();
    }

    public function updateAcc($id_judul, $field, $value)
    {
        $this->db->set($field, $value);
        $this->db->where('id_judul', $id_judul);
        $this->db->update($this->your_table);
        return $this->db->affected_rows() > 0;
    }

    public function getDetailJudulById($id_judul)
    {
        return $this->db->select('
            tbl_judul.*,
            tbl_mahasiswa.nama AS nama_mahasiswa,
            tbl_mahasiswa.nim,
            tbl_mahasiswa.prodi,
            tbl_mahasiswa.konsentrasi,
            pu.nama AS pembimbing_utama,
            pu.bidang_keahlian AS bidang_utama,
            pp.nama AS pembimbing_pendamping,
            pp.bidang_keahlian AS bidang_pendamping
        ')
            ->from('tbl_judul')
            ->join('tbl_mahasiswa', 'tbl_mahasiswa.id_user = tbl_judul.id_mahasiswa')
            ->join('tbl_pembimbing pbu', 'pbu.id_mahasiswa = tbl_mahasiswa.id_user AND pbu.tipe = "utama" AND pbu.status = "Disetujui"', 'left')
            ->join('tbl_dosen pu', 'pu.id_dosen = pbu.id_dosen', 'left')
            ->join('tbl_pembimbing pbp', 'pbp.id_mahasiswa = tbl_mahasiswa.id_user AND pbp.tipe = "pendamping" AND pbp.status = "Disetujui"', 'left')
            ->join('tbl_dosen pp', 'pp.id_dosen = pbp.id_dosen', 'left')
            ->where('tbl_judul.id_judul', $id_judul)
            ->get()
            ->row_array();
    }

    public function getJudulUntukDosen($id_dosen)
    {
        return $this->db->select('tbl_judul.*, tbl_mahasiswa.nama, tbl_mahasiswa.nim, tbl_pembimbing.tipe')
            ->from('tbl_judul')
            ->join('tbl_mahasiswa', 'tbl_mahasiswa.id_user = tbl_judul.id_mahasiswa')
            ->join('tbl_pembimbing', 'tbl_pembimbing.id_mahasiswa = tbl_mahasiswa.id_user')
            ->where('tbl_pembimbing.id_dosen', $id_dosen)
            ->where('tbl_pembimbing.status', 'Disetujui')                              // hanya bimbingan aktif
            ->where_in('tbl_judul.status', ['Sedang Diajukan', 'Diterima', 'Ditolak']) // hanya judul yang relevan
            ->order_by('tbl_judul.created_at', 'DESC')
            ->get()
            ->result_array();
    }

    public function updateStatus($id_judul, $status)
    {
        $this->db->set('status', $status);
        $this->db->where('id_judul', $id_judul);
        $this->db->update($this->your_table);
    }

    public function getLastByMahasiswa($id_mahasiswa)
    {
        return $this->db
            ->where('id_mahasiswa', $id_mahasiswa)
            ->order_by('created_at', 'DESC')
            ->limit(1)
            ->get('tbl_judul')
            ->row_array();
    }

    public function getAllForAdmin($id_user)
    {
        $admin = $this->db->get_where('tbl_users', ['id_user' => $id_user])->row_array();

        $this->db->select('j.*, m.nama AS nama_mahasiswa, m.nim, m.prodi, m.konsentrasi');
        $this->db->from('tbl_judul AS j');
        $this->db->join('tbl_mahasiswa AS m', 'm.id_user = j.id_mahasiswa', 'left');

        if (! empty($admin['prodi'])) {
            $this->db->where('m.prodi', $admin['prodi']);
        }

        $this->db->order_by('j.created_at', 'DESC');
        return $this->db->get()->result_array();
    }

    public function updateKomentar($id_judul, $field, $komentar)
    {
        $this->db->set($field, $komentar);
        $this->db->where('id_judul', $id_judul);
        $this->db->update($this->your_table);
        return $this->db->affected_rows() > 0;
    }

}