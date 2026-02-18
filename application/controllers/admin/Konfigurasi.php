<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Konfigurasi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Konfigurasi_model');
        $this->load->model('Keuangan_model');

        // Cek login
        if ($this->session->userdata('logged_in') != true) {
            $this->session->set_flashdata('danger', 'Silakan login terlebih dahulu!');
            redirect('auth/login');
        }

        // Cek role
        if ($this->session->userdata('role') != 1 && strtolower($this->session->userdata('username')) == "bendahara") {
            redirect('admin/dashboard');
        }
    }

    public function index()
    {
        $data = Config('Konfigurasi Honor');
        $data['konfigurasi'] = $this->Konfigurasi_model->get();
        $this->template->load('admin/layout/template', 'admin/data/keuangan/konfigurasi', $data);
    }

    public function update()
    {

        // Update per jabatan
        $peran_data = $this->input->post('peran');
        if ($peran_data) {
            $this->Konfigurasi_model->update_peran($peran_data);
        }

        // Sync honor dosen
        $this->Keuangan_model->sync_dosen_keuangan();

        $this->session->set_flashdata('success', 'Konfigurasi honor berhasil diperbarui.');
        redirect('admin/konfigurasi');
    }

}