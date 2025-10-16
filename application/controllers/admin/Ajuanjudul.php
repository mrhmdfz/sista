<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Ajuanjudul extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Judul_model');
        $this->load->model('Mahasiswa_model');
        $this->load->model('Pembimbing_model');
        $this->load->model('Dosen_model');

        if ($this->session->userdata('logged_in') != true) {
            $this->session->set_flashdata('danger', 'Silakan login terlebih dahulu!');
            redirect('auth/login');
        }

        if ($this->session->userdata('role') != 1) { // hanya admin
            redirect('admin/dashboard');
        }
    }

    public function index()
    {
        $data = Config('Ajuan Judul');

        // Ambil semua pengajuan judul yang sudah punya dosen pembimbing aktif
        $data['pengajuan'] = $this->Judul_model->getAllForAdmin();

        $this->template->load('admin/layout/template', 'admin/data/ajuanjudul/index', $data);
    }
    
    public function detail($id_judul)
    {
        $data = Config('Detail Judul');
        $data['judul'] = $this->Judul_model->getDetailJudulById($id_judul);

        if (!$data['judul']) {
            $this->session->set_flashdata('danger', 'Data judul tidak ditemukan.');
            redirect('admin/ajuanjudul');
        }

        $this->template->load('admin/layout/template', 'admin/data/ajuanjudul/detail', $data);
    }

    public function diterima($id_judul)
    {
        $this->Judul_model->updateAcc($id_judul, 'acc_admin', 'Diterima');
        $this->_cekStatusFinal($id_judul);

        $this->session->set_flashdata('success', 'Judul skripsi telah disetujui oleh admin.');
        redirect('admin/ajuanjudul');
    }

    public function ditolak($id_judul)
    {
        $this->Judul_model->updateAcc($id_judul, 'acc_admin', 'Ditolak');
        $this->_cekStatusFinal($id_judul);

        $this->session->set_flashdata('danger', 'Judul skripsi ditolak oleh admin.');
        redirect('admin/ajuanjudul');
    }

    private function _cekStatusFinal($id_judul)
    {
        $judul = $this->Judul_model->getById($id_judul);

        if ($judul['acc_utama'] == 'Diterima' &&
            $judul['acc_pendamping'] == 'Diterima' &&
            $judul['acc_admin'] == 'Diterima') {
            $this->Judul_model->updateStatus($id_judul, 'Diterima');
        } 
        elseif ($judul['acc_utama'] == 'Ditolak' ||
                $judul['acc_pendamping'] == 'Ditolak' ||
                $judul['acc_admin'] == 'Ditolak') {
            $this->Judul_model->updateStatus($id_judul, 'Ditolak');
        } 
        else {
            $this->Judul_model->updateStatus($id_judul, 'Sedang Diajukan');
        }
    }
    public function update_judul()
    {
        $id_judul = $this->input->post('id_judul');
        $judul_baru = trim($this->input->post('judul'));

        if (empty($judul_baru)) {
            $this->session->set_flashdata('danger', 'Judul tidak boleh kosong.');
            redirect('admin/ajuanjudul');
        }

        $this->db->where('id_judul', $id_judul);
        $this->db->update('tbl_judul', ['judul' => $judul_baru]);

        $this->session->set_flashdata('success', 'Judul skripsi berhasil diperbarui!');
        redirect('admin/ajuanjudul');
    }

    public function delete($id_judul)
    {
        $cek = $this->Judul_model->getById($id_judul);

        if (!$cek) {
            $this->session->set_flashdata('danger', 'Data judul tidak ditemukan.');
            redirect('admin/ajuanjudul');
        }

        // Hapus data utama
        $this->db->delete('tbl_judul', ['id_judul' => $id_judul]);

        $this->session->set_flashdata('success', 'Data judul skripsi berhasil dihapus!');
        redirect('admin/ajuanjudul');
    }

}