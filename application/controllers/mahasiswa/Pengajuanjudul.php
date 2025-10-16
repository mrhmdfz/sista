<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengajuanjudul extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Mahasiswa_model');
        $this->load->model('Pembimbing_model');
        $this->load->model('Judul_model');
        $this->load->library('form_validation');

        if ($this->session->userdata('logged_in') != true || $this->session->userdata('role') != 3) {
            $this->session->set_flashdata('danger', 'Silakan login sebagai mahasiswa!');
            redirect('auth/login');
        }
        
    }

    public function index()
    {
        $data = Config('Pengajuan Judul');
        $user_id = $this->session->userdata('id');
        $data['mahasiswa'] = $this->Mahasiswa_model->getByUserId($user_id);
        $data['pembimbing'] = $this->Pembimbing_model->getApprovedPembimbingByMahasiswa($data['mahasiswa']['id_user']);
        $data['riwayat_judul'] = $this->Judul_model->getAllByMahasiswa($data['mahasiswa']['id_user']);
        $data['last_judul'] = $this->Judul_model->getLastByMahasiswa($data['mahasiswa']['id_user']);
        
        $approvedCount = 0;
        foreach ($data['pembimbing'] as $pb) {
            if ($pb['status'] == 'Disetujui') {
                $approvedCount++;
            }
        }

        if ($approvedCount < 2) {
            $this->session->set_flashdata('danger', 'Lengkapi kedua pembimbing terlebih dahulu sebelum mengajukan judul!');
            redirect('mahasiswa/pilihpembimbing');
        }

        $this->template->load('admin/layout/template', 'admin/mahasiswa/pengajuanjudul/index', $data);
    }

    public function submit()
    {
        $data = Config('Pengajuan Judul');
        $user_id = $this->session->userdata('id');
        $mahasiswa = $this->Mahasiswa_model->getByUserId($user_id);

        $this->form_validation->set_rules('judul', 'Judul Skripsi', 'required|min_length[10]', [
            'required' => 'Judul skripsi wajib diisi.',
            'min_length' => 'Judul skripsi minimal 10 karakter.'
        ]);

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('danger', 'Judul skripsi tidak valid. Pastikan sudah diisi dengan benar.');
            redirect('mahasiswa/pengajuanjudul');
        }

        // ✅ Reset judul lama yang sudah ditolak
        $this->db->where('id_mahasiswa', $mahasiswa['id_user']);
        $this->db->where('status', 'Ditolak');
        $this->db->or_group_start()
            ->where('acc_utama', 'Ditolak')
            ->or_where('acc_pendamping', 'Ditolak')
            ->or_where('acc_admin', 'Ditolak')
        ->group_end();
        $this->db->update('tbl_judul', [
            'status' => 'Ditolak',
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        // ✅ Cek apakah masih ada judul aktif yang belum selesai
        $this->db->where('id_mahasiswa', $mahasiswa['id_user']);
        $this->db->where_in('status', ['Sedang Diajukan', 'Diterima']);
        $cekAktif = $this->db->get('tbl_judul')->row_array();

        if ($cekAktif) {
            $this->session->set_flashdata('warning', 'Masih ada pengajuan judul yang aktif. Tidak bisa mengajukan lagi.');
            redirect('mahasiswa/pengajuanjudul');
        }

        // ✅ Insert pengajuan baru
        $data = [
            'id_mahasiswa' => $mahasiswa['id_user'],
            'judul'        => $this->input->post('judul', true),
            'prodi'        => $mahasiswa['prodi'],
            'konsentrasi'  => $mahasiswa['konsentrasi'],
            'status'       => 'Sedang Diajukan',
            'acc_utama'    => NULL,
            'acc_pendamping' => NULL,
            'acc_admin'    => NULL,
            'created_at'   => date('Y-m-d H:i:s')
        ];

        $insert = $this->Judul_model->insert($data);

        if ($insert) {
            $this->session->set_flashdata('success', 'Judul skripsi berhasil diajukan! Menunggu persetujuan dosen pembimbing.');
            // Bersihkan pembimbing yang sudah ditolak sebelumnya
            $this->db->where('id_mahasiswa', $mahasiswa['id_user']);
            $this->db->where('status', 'Ditolak');
            $this->db->delete('tbl_pembimbing');
            redirect('admin/dashboard');
        } else {
            $this->session->set_flashdata('danger', 'Gagal mengajukan judul, coba lagi.');
            redirect('mahasiswa/pengajuanjudul');
        }
    }

}