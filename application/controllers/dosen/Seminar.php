<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Seminar extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(['Dosen_model', 'Seminar_model', 'Mahasiswa_model', 'Pembimbing_model']);
        
        if ($this->session->userdata('logged_in') != true) {
            $this->session->set_flashdata('danger', 'Silakan login terlebih dahulu!');
            redirect('auth/login');
        }
        if ($this->session->userdata('role') != "2") {
            redirect('admin/dashboard');
        }
    }

    public function index()
    {
        $data = Config('Jadwal Seminar');
        $id_user = $this->session->userdata('id');
        $dosen = $this->Dosen_model->getByUserId($id_user);
        $id_dosen = $dosen['id_dosen'];
        
        $filter = $this->input->get('tipe'); // ambil dari query string
        $data['filter'] = $filter;
        
        $data['seminar'] = $this->Seminar_model->getByDosen($id_dosen, $filter);

        $this->template->load('admin/layout/template', 'admin/dosen/seminar/index', $data);
    }
}