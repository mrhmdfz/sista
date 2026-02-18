<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Prodi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Prodi_model');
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
        $data = Config('Program Studi');
        $data['prodi'] = $this->Prodi_model->getAll();
        $this->template->load('admin/layout/template', 'admin/data/prodi/list', $data);
    }

    public function add()
    {
        $data = Config('Data Program Studi');
        $this->form_validation->set_rules('kode_prodi', 'Kode Program Studi', 'required|trim');
        $this->form_validation->set_rules('nama_prodi', 'Nama Program Studi', 'required|trim');
        $this->form_validation->set_rules('ketua_prodi', 'Ketua Program Studi', 'required|trim');
        $this->form_validation->set_rules('nidn_ketua_prodi', 'NIDN Ketua Program Studi', 'required|trim');
        if ($this->form_validation->run() == false) {
            $this->template->load('admin/layout/template', 'admin/data/prodi/add', $data);
        } else {
            $data = [
                'kode_prodi' => $this->input->post('kode_prodi'),
                'nama_prodi' => $this->input->post('nama_prodi'),
                'ketua_prodi' => $this->input->post('ketua_prodi'),
                'nidn_ketua_prodi' => $this->input->post('nidn_ketua_prodi'),
            ];
            $this->Prodi_model->insert($data);
            $this->session->set_flashdata('success', 'Data berhasil ditambahkan!');
            redirect('admin/prodi');
        }
    }

    public function edit($id)
    {
        $data = Config('Data Prodi');
        $data['prodi'] = $this->Prodi_model->getById($id);
        $this->template->load('admin/layout/template', 'admin/data/prodi/edit', $data);
    }

    public function update()
    {
        $data = Config('Data Prodi');
        $id = $this->input->post('id_prodi');
        $this->form_validation->set_rules('kode_prodi', 'Kode Program Studi', 'required|trim');
        $this->form_validation->set_rules('nama_prodi', 'Nama Program Studi', 'required|trim');
        $this->form_validation->set_rules('ketua_prodi', 'Ketua Program Studi', 'required|trim');
        $this->form_validation->set_rules('nidn_ketua_prodi', 'NIDN Ketua Program Studi', 'required|trim');
        if ($this->form_validation->run() == false) {
            $this->edit($id);
        } else {
            $data = [
                'kode_prodi' => $this->input->post('kode_prodi'),
                'nama_prodi' => $this->input->post('nama_prodi'),
                'ketua_prodi' => $this->input->post('ketua_prodi'),
                'nidn_ketua_prodi' => $this->input->post('nidn_ketua_prodi'),
            ];
            $this->Prodi_model->update($data, $id);
            $this->session->set_flashdata('success', 'Data prodi berhasil diubah!');
            redirect('admin/prodi');
        }
    }

    // Proses Hapus
    public function delete($id)
    {
        $this->Prodi_model->delete($id);
        $this->session->set_flashdata('success', 'Data prodi berhasil dihapus!');
        redirect('admin/prodi');
    }
}