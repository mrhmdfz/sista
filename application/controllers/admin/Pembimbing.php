<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pembimbing extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Dosen_model');
        $this->load->model('Kuota_model');
        $this->load->model('Pembimbing_model');
        if ($this->session->userdata('logged_in') != true) {
            $this->session->set_flashdata('danger', 'Silahkan login terlebih dahulu!');
            redirect('auth/login');
        }
        if ($this->session->userdata('role') != "1") {
            redirect('admin/dashboard');
        }
    }

    public function index()
    {
        $data = Config('Pembimbing');
        $data['pembimbing'] = $this->Pembimbing_model->getPembimbingDisetujui();
        $this->template->load('admin/layout/template', 'admin/data/pembimbing/list', $data);
    }

    public function hapus($id_user)
    {
        $this->db->delete('tbl_pembimbing', ['id_mahasiswa' => $id_user]);
        $this->session->set_flashdata('success', 'Data pembimbing berhasil dihapus!');
        $pembimbing = $this->Pembimbing_model->getByMahasiswa($id_mahasiswa);
        foreach ($pembimbing as $p) {
            $this->Kuota_model->tambahKuota($p['id_dosen']);
        }
        redirect('admin/pembimbing');
    }

    public function detail($id_user)
    {
        $data = Config('Detail Pembimbing');
        $data['detail'] = $this->Pembimbing_model->getDetailPembimbingMahasiswa($id_user);

        // ambil foto mahasiswa dari tbl_users
        $data['user'] = $this->db->get_where('tbl_users', ['id_user' => $id_user])->row_array();

        if (!$data['detail']) {
            $this->session->set_flashdata('danger', 'Data pembimbing tidak ditemukan.');
            redirect('admin/pembimbing');
            return;
        }

        $this->template->load('admin/layout/template', 'admin/data/pembimbing/detail', $data);
    }

    
}