<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Konsentrasi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Prodi_model');
        $this->load->model('Konsentrasi_model');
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
        $data = Config('Konsentrasi');
        $data['prodi'] = $this->Prodi_model->getAll();
        $data['konsentrasi'] = $this->Konsentrasi_model->getAll();
        $this->template->load('admin/layout/template', 'admin/data/konsentrasi/list', $data);
    }

    public function add()
    {
        $data = Config('Tambah Konsentrasi');
        $data['prodi'] = $this->Prodi_model->getAll();
        $this->form_validation->set_rules('prodi', 'Program Studi', 'required|trim');
        $this->form_validation->set_rules('konsentrasi', 'Konsentrasi', 'required|trim');
        if ($this->form_validation->run() == false) {
            $this->template->load('admin/layout/template', 'admin/data/konsentrasi/add', $data);
        } else {
            $insertData = [
                'prodi' => $this->input->post('prodi', true),
                'konsentrasi' => $this->input->post('konsentrasi', true),
            ];
            $this->Konsentrasi_model->insert($insertData);
            $this->session->set_flashdata('success', 'Data konsentrasi berhasil ditambahkan!');
            redirect('admin/konsentrasi');
        }
    }

    public function edit($id)
    {
        $data = Config('Ubah Konsentrasi');
        $data['prodi'] = $this->Prodi_model->getAll();
        $data['konsentrasi'] = $this->Konsentrasi_model->getById($id);
        $this->template->load('admin/layout/template', 'admin/data/konsentrasi/edit', $data);
    }

    public function update()
    {
        $id = $this->input->post('id_konsentrasi');
        $this->form_validation->set_rules('prodi', 'Program Studi', 'required|trim');
        $this->form_validation->set_rules('kosentrasi', 'Konsentrasi', 'required|trim');
        if ($this->form_validation->run() == false) {
            $this->edit($id);
        } else {
            $updateData = [
                'prodi' => $this->input->post('prodi', true),
                'kosentrasi' => $this->input->post('kosentrasi', true),
            ];
            $this->Konsentrasi_model->update($updateData, $id);
            $this->session->set_flashdata('success', 'Data konsentrasi berhasil diperbarui!');
            redirect('admin/konsentrasi');
        }
    }

    public function delete($id)
    {
        $this->Konsentrasi_model->delete($id);
        $this->session->set_flashdata('success', 'Data konsentrasi berhasil dihapus!');
        redirect('admin/kosentrasi');
    }
}