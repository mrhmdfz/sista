<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Seminar_model extends CI_Model
{
    private $table = 'tbl_seminar';
    private $id = 'id_seminar';
    
    public function getById($id)
    {
        $this->db->select('
            s.*, 
            m.nama AS nama_mahasiswa, 
            m.nim, 
            j.judul, 
            d1.nama AS pembimbing_utama,
            d2.nama AS pembimbing_pendamping,
            d3.nama AS penguji_utama,
            d4.nama AS penguji_pendamping
        ');
        $this->db->from('tbl_seminar s');
        $this->db->join('tbl_mahasiswa m', 'm.id_user = s.id_mahasiswa', 'left');
        $this->db->join('tbl_judul j', 'j.id_mahasiswa = m.id_user', 'left');
        $this->db->join('tbl_dosen d1', 'd1.id_dosen = s.id_pembimbing_utama', 'left');
        $this->db->join('tbl_dosen d2', 'd2.id_dosen = s.id_pembimbing_pendamping', 'left');
        $this->db->join('tbl_dosen d3', 'd3.id_dosen = s.id_penguji_utama', 'left');
        $this->db->join('tbl_dosen d4', 'd4.id_dosen = s.id_penguji_pendamping', 'left');
        $this->db->where('s.id_seminar', $id);
        return $this->db->get()->row_array();
    }

    public function getAllJoin()
    {
        $this->db->select('
            s.*, 
            m.nama AS nama_mahasiswa, 
            m.nim, 
            j.judul, 
            d1.nama AS pembimbing_utama,
            d2.nama AS pembimbing_pendamping,
            d3.nama AS penguji_utama,
            d4.nama AS penguji_pendamping
        ');
        $this->db->from('tbl_seminar s');
        $this->db->join('tbl_mahasiswa m', 'm.id_user = s.id_mahasiswa', 'left');
        // ✅ ambil hanya judul terbaru yang diterima
        $this->db->join('tbl_judul j', 'j.id_mahasiswa = m.id_user AND j.status = "Diterima"', 'left');
        $this->db->join('tbl_dosen d1', 'd1.id_dosen = s.id_pembimbing_utama', 'left');
        $this->db->join('tbl_dosen d2', 'd2.id_dosen = s.id_pembimbing_pendamping', 'left');
        $this->db->join('tbl_dosen d3', 'd3.id_dosen = s.id_penguji_utama', 'left');
        $this->db->join('tbl_dosen d4', 'd4.id_dosen = s.id_penguji_pendamping', 'left');
        $this->db->group_by('s.id_seminar'); // 🔥 pastikan tidak dobel
        $this->db->order_by('s.tanggal', 'DESC');

        return $this->db->get()->result_array();
    }

    public function getAllJoinByProdi($prodi)
    {
        $this->db->select('
            s.*, 
            m.nama AS nama_mahasiswa, 
            m.nim, 
            m.prodi,
            j.judul, 
            d1.nama AS pembimbing_utama,
            d2.nama AS pembimbing_pendamping,
            d3.nama AS penguji_utama,
            d4.nama AS penguji_pendamping
        ');
        $this->db->from('tbl_seminar s');
        $this->db->join('tbl_mahasiswa m', 'm.id_user = s.id_mahasiswa', 'left');
        $this->db->join('tbl_judul j', 'j.id_mahasiswa = m.id_user AND j.status = "Diterima"', 'left');
        $this->db->join('tbl_dosen d1', 'd1.id_dosen = s.id_pembimbing_utama', 'left');
        $this->db->join('tbl_dosen d2', 'd2.id_dosen = s.id_pembimbing_pendamping', 'left');
        $this->db->join('tbl_dosen d3', 'd3.id_dosen = s.id_penguji_utama', 'left');
        $this->db->join('tbl_dosen d4', 'd4.id_dosen = s.id_penguji_pendamping', 'left');
        $this->db->where('m.prodi', $prodi);
        $this->db->group_by('s.id_seminar');
        $this->db->order_by('s.tanggal', 'DESC');
        return $this->db->get()->result_array();
    }
    
    public function getByDosen($id_dosen, $tipe = null)
    {
        $this->db->distinct(); // ✅ ini otomatis taruh DISTINCT di depan SELECT
        $this->db->select('
            s.*, 
            m.nama AS nama_mahasiswa, 
            m.nim, 
            j.judul,
            d1.nama AS pembimbing_utama,
            d2.nama AS pembimbing_pendamping,
            d3.nama AS penguji_utama,
            d4.nama AS penguji_pendamping
        ');
        $this->db->from('tbl_seminar s');
        $this->db->join('tbl_mahasiswa m', 'm.id_user = s.id_mahasiswa', 'left');
        $this->db->join('tbl_judul j', 'j.id_mahasiswa = m.id_user AND j.status = "Diterima"', 'left');
        $this->db->join('tbl_dosen d1', 'd1.id_dosen = s.id_pembimbing_utama', 'left');
        $this->db->join('tbl_dosen d2', 'd2.id_dosen = s.id_pembimbing_pendamping', 'left');
        $this->db->join('tbl_dosen d3', 'd3.id_dosen = s.id_penguji_utama', 'left');
        $this->db->join('tbl_dosen d4', 'd4.id_dosen = s.id_penguji_pendamping', 'left');

        $this->db->group_start();
        $this->db->where('s.id_pembimbing_utama', $id_dosen);
        $this->db->or_where('s.id_pembimbing_pendamping', $id_dosen);
        $this->db->or_where('s.id_penguji_utama', $id_dosen);
        $this->db->or_where('s.id_penguji_pendamping', $id_dosen);
        $this->db->group_end();

        if (!empty($tipe)) {
            $this->db->where('s.tipe', $tipe);
        }

        $this->db->group_by('s.id_seminar');
        $this->db->order_by('s.tanggal', 'DESC');
        return $this->db->get()->result_array();
    }

    public function getByMahasiswa($id_mahasiswa, $tipe = null)
    {
        $this->db->distinct();
        $this->db->select('
            s.*, 
            m.nama AS nama_mahasiswa, 
            m.nim, 
            j.judul,
            d1.nama AS pembimbing_utama,
            d2.nama AS pembimbing_pendamping,
            d3.nama AS penguji_utama,
            d4.nama AS penguji_pendamping
        ');
        $this->db->from('tbl_seminar s');
        $this->db->join('tbl_mahasiswa m', 'm.id_user = s.id_mahasiswa', 'left');
        $this->db->join('tbl_judul j', 'j.id_mahasiswa = m.id_user AND j.status = "Diterima"', 'left');
        $this->db->join('tbl_dosen d1', 'd1.id_dosen = s.id_pembimbing_utama', 'left');
        $this->db->join('tbl_dosen d2', 'd2.id_dosen = s.id_pembimbing_pendamping', 'left');
        $this->db->join('tbl_dosen d3', 'd3.id_dosen = s.id_penguji_utama', 'left');
        $this->db->join('tbl_dosen d4', 'd4.id_dosen = s.id_penguji_pendamping', 'left');
        $this->db->where('s.id_mahasiswa', $id_mahasiswa);

        if (!empty($tipe)) {
            $this->db->where('s.tipe', $tipe);
        }

        $this->db->group_by('s.id_seminar');
        $this->db->order_by('s.tanggal', 'DESC');

        return $this->db->get()->result_array();
    }


    public function insert($data)
    {
        $this->db->insert($this->table, $data);
    }

    public function update($data, $id)
    {
        $this->db->where($this->id, $id);
        $this->db->update($this->table, $data);
    }

    public function delete($id)
    {
        $this->db->delete($this->table, [$this->id => $id]);
    }
    
}