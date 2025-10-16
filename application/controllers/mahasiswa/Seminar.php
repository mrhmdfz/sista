<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Seminar extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(['Seminar_model', 'Mahasiswa_model', 'Dosen_model']);
        
        if ($this->session->userdata('logged_in') != true) {
            $this->session->set_flashdata('danger', 'Silakan login terlebih dahulu!');
            redirect('auth/login');
        }
        if ($this->session->userdata('role') != "3") { // 3 = mahasiswa
            redirect('admin/dashboard');
        }
    }

    public function index()
    {
        $data = Config('Jadwal Seminar');
        $id_user = $this->session->userdata('id');

        // ambil id mahasiswa berdasarkan user login
        $mahasiswa = $this->Mahasiswa_model->getByUserId($id_user);
        $id_mahasiswa = $mahasiswa['id_user']; // di tabel seminar id_mahasiswa = id_user mahasiswa

        // ambil filter dari query string (?tipe=proposal)
        $filter = $this->input->get('tipe');
        $data['filter'] = $filter;
        
        // ambil semua jadwal seminar mahasiswa ini
        $data['seminar'] = $this->Seminar_model->getByMahasiswa($id_mahasiswa, $filter);

        $this->template->load('admin/layout/template', 'admin/mahasiswa/seminar/index', $data);
    }
}