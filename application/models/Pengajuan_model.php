<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengajuan_model extends CI_Model
{
    private $table = 'tbl_pengajuan';
    private $table_history = 'tbl_pengajuan_history';

    public function getByMahasiswa($id_user)
    {
        return $this->db->get_where($this->table, ['id_mahasiswa' => $id_user])->row_array();
    }

    public function saveOrUpdate($id_user, $data)
    {
        $exists = $this->db->get_where($this->table, ['id_mahasiswa' => $id_user])->row_array();

        if ($exists) {
            // ✅ Jika status sebelumnya "Ditolak", ubah jadi "Menunggu" karena mahasiswa mengajukan ulang
            if ($exists['status_pengajuan'] === 'Ditolak') {
                $data['status_pengajuan'] = 'Menunggu';
            }

            $this->db->where('id_mahasiswa', $id_user);
            $this->db->update($this->table, $data);

            // Simpan ke history
            $history = [
                'id_pengajuan'     => $exists['id_pengajuan'],
                'id_mahasiswa'     => $id_user,
                'actor'            => 'mahasiswa',
                'status_pengajuan' => isset($data['status_pengajuan']) ? $data['status_pengajuan'] : $exists['status_pengajuan'],
                'link_berkas'      => isset($data['link_berkas']) ? $data['link_berkas'] : $exists['link_berkas'],
                'note'             => isset($data['note']) ? $data['note'] : null,
                'created_at'       => date('Y-m-d H:i:s')
            ];
            $this->db->insert($this->table_history, $history);

        } else {
            // Pengajuan baru
            $data['id_mahasiswa'] = $id_user;
            $data['status_pengajuan'] = 'Menunggu';
            $data['created_at'] = date('Y-m-d H:i:s');
            $this->db->insert($this->table, $data);
            $new_id = $this->db->insert_id();

            // Simpan history pengajuan baru
            $history = [
                'id_pengajuan'     => $new_id,
                'id_mahasiswa'     => $id_user,
                'actor'            => 'mahasiswa',
                'status_pengajuan' => 'Menunggu',
                'link_berkas'      => isset($data['link_berkas']) ? $data['link_berkas'] : null,
                'note'             => isset($data['note']) ? $data['note'] : null,
                'created_at'       => $data['created_at']
            ];
            $this->db->insert($this->table_history, $history);
        }
    }

    public function getAll()
    {
        $this->db->select('p.*, m.nama, m.nim, m.prodi, m.konsentrasi');
        $this->db->from($this->table . ' p');
        $this->db->join('tbl_mahasiswa m', 'm.id_user = p.id_mahasiswa');
        return $this->db->get()->result_array();
    }
    
    public function getAllByProdi($prodi)
    {
        $this->db->select('p.*, m.nama, m.nim, m.prodi, m.konsentrasi');
        $this->db->from($this->table . ' p');
        $this->db->join('tbl_mahasiswa m', 'm.id_user = p.id_mahasiswa');
        $this->db->where('m.prodi', $prodi);
        return $this->db->get()->result_array();
    }

    public function getById($id)
    {
        $this->db->select('p.*, m.nama, m.nim, m.prodi, m.konsentrasi, m.kontak');
        $this->db->from($this->table . ' p');
        $this->db->join('tbl_mahasiswa m', 'm.id_user = p.id_mahasiswa');
        $this->db->where('p.id_pengajuan', $id);
        return $this->db->get()->row_array();
    }
    
    public function updateStatus($id_pengajuan, $data, $actor = 'admin')
    {
        // ambil data pengajuan untuk tahu id_mahasiswa
        $pengajuan = $this->db->get_where($this->table, ['id_pengajuan' => $id_pengajuan])->row_array();
        $id_mahasiswa = $pengajuan ? $pengajuan['id_mahasiswa'] : null;

        // update tabel utama
        $this->db->where('id_pengajuan', $id_pengajuan);
        $this->db->update($this->table, $data);

        // simpan ke tabel history
        $history = [
            'id_pengajuan'     => $id_pengajuan,
            'id_mahasiswa'     => $id_mahasiswa,
            'status_pengajuan' => isset($data['status_pengajuan']) ? $data['status_pengajuan'] : $pengajuan['status_pengajuan'],
            'link_berkas'      => isset($data['link_berkas']) ? $data['link_berkas'] : $pengajuan['link_berkas'],
            'note'             => isset($data['note']) ? $data['note'] : null,
            'actor'            => $actor,
            'created_at'       => date('Y-m-d H:i:s')
        ];
        $this->db->insert($this->table_history, $history);
    }

    public function getHistoryByPengajuan($id_pengajuan)
    {
        $this->db->select('h.*');
        $this->db->from($this->table_history . ' h');
        $this->db->where('h.id_pengajuan', $id_pengajuan);
        $this->db->order_by('h.created_at', 'DESC');
        return $this->db->get()->result_array();
    }

    public function getHistoryByMahasiswa($id_mahasiswa)
    {
        $this->db->select('h.*, p.nim, p.nama');
        $this->db->from($this->table_history . ' h');
        $this->db->join($this->table . ' p', 'p.id_pengajuan = h.id_pengajuan', 'left');
        $this->db->where('h.id_mahasiswa', $id_mahasiswa);
        $this->db->order_by('h.created_at', 'DESC');
        return $this->db->get()->result_array();
    }
}