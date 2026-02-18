<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dosen_model extends CI_Model
{
    private $your_table = 'tbl_dosen';
    private $your_table_id = 'id_dosen';
    
    public function __construct()
    {
        parent::__construct();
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

    public function getAll()
    {
        // Ambil admin yang sedang login
        $id_user = $this->session->userdata('id');
        $admin = $this->db->get_where('tbl_users', ['id_user' => $id_user])->row_array();

        $this->db->select('tbl_dosen.*, tbl_users.photo');
        $this->db->from('tbl_dosen');
        $this->db->join('tbl_users', 'tbl_users.id_user = tbl_dosen.id_user', 'left');

        // Kalau admin punya prodi, filter dosen dari prodi itu saja
        if (!empty($admin['prodi'])) {
            $this->db->where('tbl_dosen.prodi', $admin['prodi']);
        }

        $this->db->order_by('tbl_dosen.nama', 'ASC');
        return $this->db->get()->result_array();
    }


    public function get_nama_by_id($id_user)
    {
        return $this->db->select('nama')
            ->where('id_user', $id_user)
            ->get('tbl_dosen')
            ->row('nama');
    }

    public function getById($id)
    {
        $admin = $this->db->get_where('tbl_users', ['id_user' => $this->session->userdata('id')])->row_array();

        $this->db->select('tbl_dosen.*, tbl_users.photo');
        $this->db->from('tbl_dosen');
        $this->db->join('tbl_users', 'tbl_users.id_user = tbl_dosen.id_user', 'left');
        $this->db->where('tbl_dosen.id_dosen', $id);

        // Jika admin punya prodi, batasi ke dosen prodi itu saja
        if (!empty($admin['prodi'])) {
            $this->db->where('tbl_dosen.prodi', $admin['prodi']);
        }

        return $this->db->get()->row_array();
    }
    
    public function getByUserId($id_user)
    {
        return $this->db->get_where($this->your_table, ['id_user' => $id_user])->row_array();
    }

    public function getByProdi($prodi)
    {
        $this->db->select('tbl_dosen.*, tbl_users.photo');
        $this->db->from('tbl_dosen');
        $this->db->join('tbl_users', 'tbl_users.id_user = tbl_dosen.id_user', 'left');
        $this->db->where('tbl_dosen.prodi', $prodi);
        return $this->db->get()->result_array();
    }

    public function getDosenByProdiAndTipe($prodi, $tipe)
    {
        $this->db->select('d.*, u.photo');
        $this->db->from('tbl_dosen d');
        $this->db->join('tbl_users u', 'u.id_user = d.id_user', 'left');
        $this->db->where('d.prodi', $prodi);
        $this->db->where('d.tipe_pembimbing', $tipe);
        return $this->db->get()->result_array();
    }
    
    public function getAllForPenguji($id_mahasiswa)
    {
        // ambil nidn pembimbing mahasiswa ini
        $sub = $this->db->select('d.nidn')
            ->from('tbl_pembimbing p')
            ->join('tbl_dosen d', 'd.id_dosen = p.id_dosen', 'left')
            ->where('p.id_mahasiswa', $id_mahasiswa)
            ->get_compiled_select();

        // ambil semua dosen kecuali yang nidn-nya sudah jadi pembimbing
        $this->db->select('id_dosen, nidn, nama, tipe_pembimbing');
        $this->db->from('tbl_dosen');
        $this->db->where("nidn NOT IN ($sub)", null, false);
        $this->db->order_by('nama', 'ASC');
        return $this->db->get()->result_array();
    }

    public function getAllByProdi($prodi)
    {
        return $this->db->get_where('tbl_dosen', ['prodi' => $prodi])->result_array();
    }
}