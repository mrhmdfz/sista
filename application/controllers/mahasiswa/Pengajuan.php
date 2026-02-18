<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengajuan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Prodi_model');
        $this->load->model('Konsentrasi_model');
        $this->load->model('Pengajuan_model');
        if ($this->session->userdata('logged_in') != true || $this->session->userdata('role') != 3) {
            $this->session->set_flashdata('danger', 'Silakan login sebagai mahasiswa!');
            redirect('auth/login');
        }
    }

    public function index()
    {
        $data = Config('Pengajuan TA');
        $id_user = $this->session->userdata('id');
        $data['mahasiswa'] = $this->db->get_where('tbl_mahasiswa', ['id_user' => $id_user])->row_array();
        $data['prodi'] = $this->Prodi_model->getAll();
        $data['konsentrasi'] = $this->Konsentrasi_model->getAll();
        $data['pengajuan'] = $this->Pengajuan_model->getByMahasiswa($id_user);
        // ambil riwayat (history) semua pengajuan milik mahasiswa ini
        if (!empty($data['pengajuan'])) {
            $data['history'] = $this->Pengajuan_model->getHistoryByPengajuan($data['pengajuan']['id_pengajuan']);
        } else {
            $data['history'] = [];
        }
        $this->template->load('admin/layout/template', 'admin/mahasiswa/pengajuan/form', $data);
    }

    public function submit()
    {
        $id_user = $this->session->userdata('id');
        $data = [
            'nim' => $this->input->post('nim'),
            'nama' => $this->input->post('nama'),
            'prodi' => $this->input->post('prodi'),
            'konsentrasi' => $this->input->post('konsentrasi'),
            'tempat_lahir' => $this->input->post('tempat_lahir'),
            'tanggal_lahir' => $this->input->post('tanggal_lahir'),
            'alamat' => $this->input->post('alamat'),
            'kontak' => $this->input->post('kontak'),
            'pekerjaan' => $this->input->post('pekerjaan'),
            'link_berkas' => $this->input->post('link_berkas'),
            'note' => $this->input->post('note'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        $this->Pengajuan_model->saveOrUpdate($id_user, $data);
        $this->session->set_flashdata('success', 'Pengajuan berhasil disimpan / diperbarui.');
        redirect('mahasiswa/pengajuan');
    }
    
    public function add_note()
    {
        $id_user = $this->session->userdata('id');
        $pengajuan = $this->Pengajuan_model->getByMahasiswa($id_user);
        if (!$pengajuan) {
            $this->session->set_flashdata('danger', 'Belum ada pengajuan aktif.');
            redirect('mahasiswa/pengajuan');
        }

        $note = $this->input->post('note');
        if (!empty(trim($note))) {
            $data = [
                'note' => $note,
                'updated_at' => date('Y-m-d H:i:s')
            ];
            $this->Pengajuan_model->updateStatus($pengajuan['id_pengajuan'], $data, 'mahasiswa');
            $this->session->set_flashdata('success', 'Catatan berhasil dikirim.');
        } else {
            $this->session->set_flashdata('info', 'Catatan kosong, tidak disimpan.');
        }

        redirect('mahasiswa/pengajuan');
    }

    // optional: halaman riwayat terpisah (jika ingin)
    public function history()
    {
        $id_user = $this->session->userdata('id');
        $pengajuan = $this->Pengajuan_model->getByMahasiswa($id_user);
        if (!$pengajuan) {
            $this->session->set_flashdata('info', 'Belum ada pengajuan.');
            redirect('mahasiswa/pengajuan');
        }
        $data = Config('Riwayat Pengajuan');
        $data['history'] = $this->Pengajuan_model->getHistoryByPengajuan($pengajuan['id_pengajuan']);
        $data['pengajuan'] = $pengajuan;
        $this->template->load('admin/layout/template', 'admin/mahasiswa/pengajuan/history', $data);
    }
}