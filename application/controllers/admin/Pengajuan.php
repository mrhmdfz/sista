<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengajuan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Pengajuan_model');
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
        $data = Config('Data Pengajuan');
        $id_user = $this->session->userdata('id');
        $user = $this->db->get_where('tbl_users', ['id_user' => $id_user])->row_array();
        // Filter data pengajuan
        if (!empty($user['prodi'])) {
            // Admin Prodi: hanya lihat pengajuan mahasiswa dari prodi-nya
            $data['pengajuan'] = $this->Pengajuan_model->getAllByProdi($user['prodi']);
        } else {
            // Superadmin: lihat semua
            $data['pengajuan'] = $this->Pengajuan_model->getAll();
        }
        $this->template->load('admin/layout/template', 'admin/data/pengajuan/list', $data);
    }

    public function detail($id)
    {
        $data = Config('Detail Pengajuan');
        $data['pengajuan'] = $this->Pengajuan_model->getById($id);
        $data['history'] = $this->Pengajuan_model->getHistoryByPengajuan($id);
        $this->template->load('admin/layout/template', 'admin/data/pengajuan/detail', $data);
    }

    public function update($id)
    {
        $link_berkas = $this->input->post('link_berkas');
        $note = $this->input->post('note');
        $status = $this->input->post('status_pengajuan');

        $data = [];

        if (!empty($link_berkas)) $data['link_berkas'] = $link_berkas;
        if (!empty($note)) $data['note'] = $note;
        if (!empty($status)) $data['status_pengajuan'] = $status;

        if (!empty($data)) {
            $data['updated_at'] = date('Y-m-d H:i:s');
            $this->Pengajuan_model->updateStatus($id, $data, 'admin');
            $this->session->set_flashdata('success', 'Data pengajuan berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('info', 'Tidak ada perubahan yang disimpan.');
        }

        redirect('admin/pengajuan/detail/' . $id);
    }

}