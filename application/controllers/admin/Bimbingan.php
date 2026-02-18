<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Bimbingan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Judul_model');
        $this->load->model('Dosen_model');
        $this->load->model('Mahasiswa_model');
        $this->load->model('Bimbingan_model');
        $this->load->model('Pembimbing_model');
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
        $data = Config('Bimbingan');
        $id_user = $this->session->userdata('id');
        $user = $this->db->get_where('tbl_users', ['id_user' => $id_user])->row_array();
        // Cek apakah admin punya prodi
        if (!empty($user['prodi'])) {
            // Admin Prodi: hanya lihat data mahasiswa dari prodi-nya
            $data['bimbingan'] = $this->Bimbingan_model->getAllSummaryByProdi($user['prodi']);
        } else {
            // Superadmin: lihat semua
            $data['bimbingan'] = $this->Bimbingan_model->getAllSummary();
        }
        $this->template->load('admin/layout/template', 'admin/data/bimbingan/index', $data);
    }
    
    public function detail($id_mahasiswa, $id_dosen)
    {
        $data = Config('Detail');
        $data['chat'] = $this->Bimbingan_model->get_chat($id_mahasiswa, $id_dosen);

        if (!empty($data['chat'])) {
            $data['nama_mahasiswa'] = $data['chat'][0]['nama_mahasiswa'];
            $data['nama_dosen'] = $data['chat'][0]['nama_dosen'];
        } else {
            // fallback kalau belum ada chat
            $data['nama_mahasiswa'] = $this->Mahasiswa_model->get_nama_by_id($id_mahasiswa);
            $data['nama_dosen'] = $this->Dosen_model->get_nama_by_id($id_dosen);
        }

        $this->template->load('admin/layout/template', 'admin/data/bimbingan/detail', $data);
    }
    
}