<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Penilaian extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Dosen_model');
        $this->load->model('Mahasiswa_model');
        $this->load->model('Pembimbing_model');
        $this->load->model('Nilai_model');
        $this->load->model('Nilaitipe_model');
        $this->load->model('Nilaiaspek_model');
        $this->load->model('Nilaidetail_model');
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
        $data = Config('Penilaian');
        $data['tipe_penilaian'] = $this->Nilaitipe_model->getAll();
        $this->template->load('admin/layout/template', 'admin/data/penilaian/index', $data);
    }

    public function aspek($id_tipe)
    {
        $data = Config('Penilaian');
        $data['tipe'] = $this->Nilaitipe_model->getById($id_tipe);
        $data['aspek'] = $this->Nilaiaspek_model->getAllByTipe($id_tipe);
        $this->template->load('admin/layout/template', 'admin/data/penilaian/aspek', $data);
    }

    public function add_aspek($id_tipe)
    {
        $data = [
            'id_tipe' => $id_tipe,
            'nama_aspek' => $this->input->post('nama_aspek'),
            'persentase' => $this->input->post('persentase')
        ];
        $this->Nilaiaspek_model->insert($data);
        $this->session->set_flashdata('success', 'Aspek penilaian berhasil ditambahkan!');
        redirect('admin/penilaian/aspek/' . $id_tipe);
    }

    public function add_tipe()
    {
        $data = [
            'nama_tipe' => $this->input->post('nama_tipe'),
            'deskripsi' => $this->input->post('deskripsi')
        ];

        $this->Nilaitipe_model->insert($data);
        $this->session->set_flashdata('success', 'Tipe penilaian berhasil ditambahkan!');
        redirect('admin/penilaian');
    }

    public function hapus_tipe($id)
    {
        $this->Nilaitipe_model->delete($id);
        $this->session->set_flashdata('success', 'Tipe penilaian berhasil dihapus!');
        redirect('admin/penilaian');
    }

    public function hapus_aspek($id_aspek, $id_tipe)
    {
        $this->Nilaiaspek_model->delete($id_aspek);
        $this->session->set_flashdata('success', 'Aspek penilaian berhasil dihapus!');
        redirect('admin/penilaian/aspek/' . $id_tipe);
    }

}