<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Bidang extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Bidang_model');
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
        $data = Config('Bidang Keahlian');
        $data['bidang'] = $this->Bidang_model->getAll();
        $this->template->load('admin/layout/template', 'admin/data/bidang/list', $data);
    }

    public function add()
    {
        $data = Config('Tambah Bidang');
        $this->form_validation->set_rules('bidang_keahlian', 'Bidang Keahlian', 'required|trim');
        if ($this->form_validation->run() == false) {
            $this->template->load('admin/layout/template', 'admin/data/bidang/add', $data);
        } else {
            $insertData = [
                'bidang_keahlian' => $this->input->post('bidang_keahlian', true),
            ];
            $this->Bidang_model->insert($insertData);
            $this->session->set_flashdata('success', 'Data bidang keahlian berhasil ditambahkan!');
            redirect('admin/bidang');
        }
    }

    public function edit($id)
    {
        $data = Config('Ubah Bidang');
        $data['bidang'] = $this->Bidang_model->getById($id);
        $this->template->load('admin/layout/template', 'admin/data/bidang/edit', $data);
    }

    public function update()
    {
        $id = $this->input->post('id_bidang');

        $this->form_validation->set_rules('bidang_keahlian', 'Bidang Keahlian', 'required|trim');
        if ($this->form_validation->run() == false) {
            $this->edit($id);
        } else {
            $updateData = [
                'bidang_keahlian' => $this->input->post('bidang_keahlian', true),
            ];
            $this->Bidang_model->update($updateData, $id);
            $this->session->set_flashdata('success', 'Data bidang keahlian berhasil diperbarui!');
            redirect('admin/bidang');
        }
    }

    public function delete($id)
    {
        $this->Bidang_model->delete($id);
        $this->session->set_flashdata('success', 'Data bidang keahlian berhasil dihapus!');
        redirect('admin/bidang');
    }
}