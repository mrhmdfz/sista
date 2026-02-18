<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Skripsi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(['Skripsi_model', 'Mahasiswa_model', 'Pembimbing_model']);
        $this->load->library('upload');

        if ($this->session->userdata('logged_in') != true || $this->session->userdata('role') != 3) {
            $this->session->set_flashdata('danger', 'Silakan login sebagai mahasiswa!');
            redirect('auth/login');
        }
    }

    public function index()
    {
        $data = Config('Skripsi/Jurnal');
        $id_user = $this->session->userdata('id');
        $data['mahasiswa'] = $this->Mahasiswa_model->getByUserId($id_user);
        if (!$data['mahasiswa']) {
            $this->session->set_flashdata('danger', 'Data mahasiswa tidak ditemukan.');
            redirect('admin/dashboard');
            return;
        }
        $data['pembimbing'] = $this->Pembimbing_model->getApprovedPembimbingByMahasiswa($data['mahasiswa']['id_user']);
        $approvedCount = 0;
        foreach ($data['pembimbing'] as $pb) {
            if ($pb['status'] == 'Disetujui') {
                $approvedCount++;
            }
        }
        if ($approvedCount < 2) {
            $this->session->set_flashdata('danger', 'Lengkapi kedua pembimbing terlebih dahulu!');
            redirect('mahasiswa/pilihpembimbing');
        }
        $data['skripsi'] = $this->db->get_where('tbl_skripsi', ['id_mahasiswa' => $id_user])->row_array();
        $this->template->load('admin/layout/template', 'admin/mahasiswa/skripsi/index', $data);
    }

    private function _upload_file($field, $namaDepan)
    {
        $config['upload_path']   = './uploads/skripsi/';
        $config['allowed_types'] = '*';
        $config['max_size']      = 10240; // 10MB
        $config['file_name']     = strtolower($namaDepan) . '_' . $field . '_' . date('YmdHis');

        $this->upload->initialize($config);

        if ($this->upload->do_upload($field)) {
            return $this->upload->data('file_name');
        }

        return null;
    }

    public function save()
    {
        $id_user = $this->session->userdata('id');

        // Ambil data mahasiswa
        $mhs = $this->db->get_where('tbl_mahasiswa', ['id_user' => $id_user])->row_array();
        $namaDepan = strtolower(explode(' ', trim($mhs['nama']))[0]);

        $existing = $this->db->get_where('tbl_skripsi', ['id_mahasiswa' => $id_user])->row_array();

        $fields = ['proposal', 'bab1', 'bab2', 'bab3', 'bab4', 'bab5', 'skripsi_full', 'jurnal'];
        $data_upload = [];

        foreach ($fields as $field) {
            if (!empty($_FILES[$field]['name'])) {
                // Jika sudah ada file lama, hapus dulu
                if (!empty($existing[$field]) && file_exists('./uploads/skripsi/' . $existing[$field])) {
                    unlink('./uploads/skripsi/' . $existing[$field]);
                }

                // Upload file baru
                $data_upload[$field] = $this->_upload_file($field, $namaDepan);
            }
        }

        $data_upload['updated_at'] = date('Y-m-d H:i:s');

        if ($existing) {
            $this->Skripsi_model->update($data_upload, $existing['id_skripsi']);
            $this->session->set_flashdata('success', 'File skripsi/jurnal berhasil diperbarui!');
        } else {
            $data_upload['id_mahasiswa'] = $id_user;
            $data_upload['created_at']   = date('Y-m-d H:i:s');
            $this->Skripsi_model->insert($data_upload);
            $this->session->set_flashdata('success', 'File skripsi/jurnal berhasil diunggah!');
        }

        redirect('mahasiswa/skripsi');
    }

}