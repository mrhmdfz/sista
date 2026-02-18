<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Skripsi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(['Skripsi_model', 'Mahasiswa_model']);
        $this->load->library('upload');

        if ($this->session->userdata('logged_in') != true || $this->session->userdata('role') != "1") {
            redirect('auth/login');
        }
    }

    public function index()
    {
        $data = Config('Skripsi');
        $id_user = $this->session->userdata('id');
        $user = $this->db->get_where('tbl_users', ['id_user' => $id_user])->row_array();

        if (!empty($user['prodi'])) {
            // Admin Prodi: hanya lihat data sesuai prodi
            $data['skripsi'] = $this->Skripsi_model->getAllJoinMahasiswaByProdi($user['prodi']);
        } else {
            // Superadmin: lihat semua
            $data['skripsi'] = $this->Skripsi_model->getAllJoinMahasiswa();
        }
        $this->template->load('admin/layout/template', 'admin/data/skripsi/index', $data);
    }

    public function detail($id_mahasiswa)
    {
        $data = Config('Detail Skripsi');
        $data['mahasiswa'] = $this->Mahasiswa_model->getByUserId($id_mahasiswa);
        $data['skripsi'] = $this->db->get_where('tbl_skripsi', ['id_mahasiswa' => $id_mahasiswa])->row_array();

        if (!$data['mahasiswa']) {
            $this->session->set_flashdata('danger', 'Data mahasiswa tidak ditemukan!');
            redirect('admin/skripsi');
        }

        $this->template->load('admin/layout/template', 'admin/data/skripsi/detail', $data);
    }

    public function update_file($id_mahasiswa)
    {
        $skripsi = $this->db->get_where('tbl_skripsi', ['id_mahasiswa' => $id_mahasiswa])->row_array();
        $mhs = $this->Mahasiswa_model->getByUserId($id_mahasiswa);
        if (!$mhs) {
            $this->session->set_flashdata('danger', 'Data mahasiswa tidak ditemukan!');
            redirect('admin/skripsi');
        }

        $namaDepan = strtolower(explode(' ', trim($mhs['nama']))[0]);
        $fields = ['proposal', 'bab1', 'bab2', 'bab3', 'bab4', 'bab5', 'skripsi_full', 'jurnal'];
        $data_update = [];

        foreach ($fields as $field) {
            if (!empty($_FILES[$field]['name'])) {
                $config['upload_path']   = './uploads/skripsi/';
                $config['allowed_types'] = '*';
                $config['max_size']      = 10240;
                $config['file_name']     = $namaDepan . '_' . $field . '_' . date('YmdHis');

                $this->upload->initialize($config);
                if ($this->upload->do_upload($field)) {
                    // hapus file lama
                    if (!empty($skripsi[$field]) && file_exists('./uploads/skripsi/'.$skripsi[$field])) {
                        unlink('./uploads/skripsi/'.$skripsi[$field]);
                    }
                    $data_update[$field] = $this->upload->data('file_name');
                }
            }
        }

        if (!empty($data_update)) {
            $data_update['updated_at'] = date('Y-m-d H:i:s');
            $this->Skripsi_model->updateByMahasiswa($data_update, $id_mahasiswa);
            $this->session->set_flashdata('success', 'File berhasil diperbarui!');
        } else {
            $this->session->set_flashdata('info', 'Tidak ada file yang diunggah.');
        }

        redirect('admin/skripsi/detail/'.$id_mahasiswa);
    }

    public function delete_file($id_mahasiswa, $field)
    {
        $skripsi = $this->db->get_where('tbl_skripsi', ['id_mahasiswa' => $id_mahasiswa])->row_array();
        if (!empty($skripsi[$field]) && file_exists('./uploads/skripsi/'.$skripsi[$field])) {
            unlink('./uploads/skripsi/'.$skripsi[$field]);
        }

        $this->Skripsi_model->updateByMahasiswa([$field => null], $id_mahasiswa);
        $this->session->set_flashdata('success', 'File berhasil dihapus.');
        redirect('admin/skripsi/detail/'.$id_mahasiswa);
    }

    public function update_catatan($id_mahasiswa)
    {
        $catatan = $this->input->post('catatan_admin');
        $this->Skripsi_model->updateByMahasiswa(['catatan_admin' => $catatan, 'updated_at' => date('Y-m-d H:i:s')], $id_mahasiswa);
        $this->session->set_flashdata('success', 'Catatan admin berhasil diperbarui!');
        redirect('admin/skripsi/detail/'.$id_mahasiswa);
    }
}