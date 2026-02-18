<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pembimbing_model extends CI_Model
{
    private $your_table = 'tbl_pembimbing';
    private $your_table_id = 'id_pembimbing';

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

    public function getByMahasiswa($id_user)
    {
        $this->db->select('p.*, d.nama as nama_dosen, d.bidang_keahlian');
        $this->db->from('tbl_pembimbing p');
        $this->db->join('tbl_dosen d', 'd.id_dosen = p.id_dosen');
        $this->db->where('p.id_mahasiswa', $id_user); // pakai id_user mahasiswa
        return $this->db->get()->result_array();
    }

    public function getPembimbingByMahasiswa($id_user)
    {
        $this->db->select('p.*, d.nama, d.bidang_keahlian');
        $this->db->from('tbl_pembimbing p');
        $this->db->join('tbl_dosen d', 'p.id_dosen = d.id_dosen', 'left');
        $this->db->where('p.id_mahasiswa', $id_user);
        $this->db->order_by('p.tipe', 'ASC'); // supaya pembimbing utama tampil duluan
        return $this->db->get()->result_array();
    }

    public function getDataMahasiswa($id_user)
    {
        return $this->db->get_where($this->your_table, ['id_mahasiswa' => $id_user])->row_array();
    }

    public function getPembimbingUtama($id_mahasiswa)
    {
        return $this->db->get_where($this->your_table, [
            'id_mahasiswa' => $id_mahasiswa,
            'tipe' => 'utama'
        ])->row_array();
    }

    public function getPembimbingPendamping($id_mahasiswa)
    {
        return $this->db->get_where($this->your_table, [
            'id_mahasiswa' => $id_mahasiswa,
            'tipe' => 'pendamping'
        ])->row_array();
    }

    public function exists($id_mahasiswa, $tipe)
    {
        $this->db->where('id_mahasiswa', $id_mahasiswa);
        $this->db->where('tipe', $tipe);
        $this->db->where_in('status', ['Pending', 'Disetujui']); // ✅ hanya hitung yang aktif
        return $this->db->count_all_results('tbl_pembimbing') > 0;
    }

    public function getApprovedPembimbingByMahasiswa($id_user)
    {
        return $this->db->select('tbl_pembimbing.*, tbl_dosen.nama, tbl_dosen.nidn,  tbl_dosen.bidang_keahlian, tbl_dosen.tipe_pembimbing')
            ->from('tbl_pembimbing')
            ->join('tbl_dosen', 'tbl_pembimbing.id_dosen = tbl_dosen.id_dosen')
            ->where('tbl_pembimbing.id_mahasiswa', $id_user)
            ->where('tbl_pembimbing.status', 'Disetujui')
            ->get()
            ->result_array();
    }

    public function getMahasiswaBimbingan($id_dosen_user)
    {
        return $this->db->select('
                p.id_pembimbing,
                p.tipe,
                p.status,
                p.assigned_at,
                m.nama AS nama_mahasiswa,
                m.nim,
                m.prodi,
                m.konsentrasi,
                u.photo,
                m.id_user AS id_mahasiswa
            ')
            ->from('tbl_pembimbing p')
            ->join('tbl_mahasiswa m', 'p.id_mahasiswa = m.id_user')
            ->join('tbl_users u', 'm.id_user = u.id_user', 'left')
            ->where('p.id_dosen', $id_dosen_user) // id_dosen = id_user dosen
            ->where('p.status', 'Disetujui')
            ->order_by('p.tipe', 'ASC')
            ->order_by('m.nama', 'ASC')
            ->get()
            ->result_array();
    }

    public function getActivePembimbingByMahasiswa($id_mahasiswa)
    {
        return $this->db->select('*')
            ->from('tbl_pembimbing')
            ->where('id_mahasiswa', $id_mahasiswa)
            ->where('status', 'Disetujui')
            ->get()
            ->result_array();
    }
    
    public function getByDosen($id_dosen)
    {
        $this->db->select('p.*, m.nama AS nama_mahasiswa, m.nim, m.konsentrasi, m.prodi');
        $this->db->from('tbl_pembimbing p');
        $this->db->join('tbl_mahasiswa m', 'p.id_mahasiswa = m.id_mahasiswa', 'left');
        $this->db->where('p.id_dosen', $id_dosen);
        return $this->db->get()->result_array();
    }

    public function countMahasiswaAktif($id_dosen)
    {
        if ($id_dosen == null) return 0;
        $this->db->where('id_dosen', $id_dosen);
        $this->db->where('status', 'Disetujui');
        return $this->db->count_all_results($this->your_table);
    }

    public function countByDosen($id_dosen)
    {
        $this->db->where('id_dosen', $id_dosen);
        $this->db->where_in('status', ['Pending', 'Disetujui']);
        return $this->db->count_all_results($this->your_table);
    }

    public function countAllByDosen($id_dosen)
    {
        $this->db->where('id_dosen', $id_dosen);
        return $this->db->count_all_results($this->table);
    }

    public function countSeminar($id_dosen)
    {
        // Jika nanti sudah ada tabel seminar, bisa diganti query join
        return 0;
    }

    public function deleteByMahasiswa($id_mahasiswa)
    {
        return $this->db->delete($this->table, ['id_mahasiswa' => $id_mahasiswa]);
    }

    public function getAjuanByDosen($id_dosen)
    {
        $this->db->select('p.*, m.nama AS nama_mahasiswa, m.nim, m.prodi, m.konsentrasi');
        $this->db->from('tbl_pembimbing p');
        $this->db->join('tbl_mahasiswa m', 'p.id_mahasiswa = m.id_user', 'left');
        $this->db->where('p.id_dosen', $id_dosen);
        $this->db->order_by('p.assigned_at', 'DESC');
        return $this->db->get()->result_array();
    }

    public function getMahasiswaByDosen($id_dosen)
    {
        $this->db->select('m.id_mahasiswa, m.id_user, m.nama, m.nim, p.tipe');
        $this->db->from('tbl_pembimbing AS p');
        $this->db->join('tbl_mahasiswa AS m', 'm.id_user = p.id_mahasiswa', 'left');
        $this->db->where('p.id_dosen', $id_dosen);
        $this->db->where('p.status', 'Disetujui'); // hanya yang sudah aktif
        return $this->db->get()->result_array();
    }
    
    public function getRelasiByDosen($id_dosen)
    {
        $this->db->select('*');
        $this->db->from('tbl_pembimbing');
        $this->db->where('id_dosen', $id_dosen);
        return $this->db->get()->row_array();
    }

    public function getPembimbingDisetujui()
    {
        $id_user = $this->session->userdata('id');
        $admin = $this->db->get_where('tbl_users', ['id_user' => $id_user])->row_array();
        $prodi_admin = $admin['prodi']; // bisa NULL kalau superadmin

        $this->db->select("
            m.id_user,
            m.nim,
            m.nama AS nama_mahasiswa,
            MAX(CASE WHEN p.tipe = 'utama' THEN d.nama END) AS pembimbing_utama,
            MAX(CASE WHEN p.tipe = 'pendamping' THEN d.nama END) AS pembimbing_pendamping
        ");
        $this->db->from('tbl_pembimbing p');
        $this->db->join('tbl_mahasiswa m', 'm.id_user = p.id_mahasiswa');
        $this->db->join('tbl_dosen d', 'd.id_dosen = p.id_dosen');
        $this->db->where('p.status', 'Disetujui');

        // Filter hanya kalau admin punya prodi
        if (!empty($prodi_admin)) {
            $this->db->where('m.prodi', $prodi_admin);
        }

        $this->db->group_by(['m.id_user', 'm.nim', 'm.nama']);
        $this->db->order_by('m.nama', 'ASC');
        
        return $this->db->get()->result_array();
    }
    
    public function getDetailPembimbingMahasiswa($id_user)
    {
        $admin = $this->db->get_where('tbl_users', ['id_user' => $this->session->userdata('id')])->row_array();
        $prodi_admin = $admin['prodi'];

        $this->db->select('
            m.id_mahasiswa, m.id_user, m.nim, m.nama AS nama_mahasiswa, 
            m.prodi, m.konsentrasi, m.kontak, m.alamat,
            d1.nama AS pembimbing_utama, d1.bidang_keahlian AS bidang_utama, 
            d2.nama AS pembimbing_pendamping, d2.bidang_keahlian AS bidang_pendamping
        ');
        $this->db->from('tbl_mahasiswa m');
        $this->db->join('tbl_pembimbing p1', "p1.id_mahasiswa = m.id_user AND p1.tipe = 'utama' AND p1.status = 'Disetujui'", 'left');
        $this->db->join('tbl_pembimbing p2', "p2.id_mahasiswa = m.id_user AND p2.tipe = 'pendamping' AND p2.status = 'Disetujui'", 'left');
        $this->db->join('tbl_dosen d1', 'd1.id_dosen = p1.id_dosen', 'left');
        $this->db->join('tbl_dosen d2', 'd2.id_dosen = p2.id_dosen', 'left');
        $this->db->where('m.id_user', $id_user);

        // Filter keamanan per-prodi
        if (!empty($prodi_admin)) {
            $this->db->where('m.prodi', $prodi_admin);
        }

        return $this->db->get()->row_array();
    }


}