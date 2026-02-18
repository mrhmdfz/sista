<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Bimbingan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(['Users_model', 'Dosen_model', 'Kuota_model', 'Mahasiswa_model', 'Pembimbing_model', 'Bimbingan_model']);

        if ($this->session->userdata('logged_in') != true || $this->session->userdata('role') != 3) {
            $this->session->set_flashdata('danger', 'Silakan login sebagai mahasiswa!');
            redirect('auth/login');
        }
    }

    public function index()
    {
        $data = Config('Bimbingan');
        $id_user = $this->session->userdata('id');
        $mahasiswa = $this->Mahasiswa_model->getByUserId($id_user);
        if (!$mahasiswa) {
            $this->session->set_flashdata('danger', 'Data mahasiswa tidak ditemukan.');
            redirect('mahasiswa/dashboard');
            return;
        }
        $data['pembimbing'] = $this->Pembimbing_model->getApprovedPembimbingByMahasiswa($mahasiswa['id_user']);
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

        $data['mahasiswa'] = $this->Mahasiswa_model->getByUserId($id_user);
        $data['pembimbing'] = $this->Bimbingan_model->get_pembimbing_by_mahasiswa($id_user);

        $this->template->load('admin/layout/template', 'admin/mahasiswa/bimbingan/index', $data);
    }

    public function chat($id_dosen)
    {
        $data = Config('Bimbingan');
        $id_mahasiswa = $this->session->userdata('id');

        // Ambil data dosen tujuan
        $data['dosen'] = $this->Dosen_model->getById($id_dosen);
        $data['chat'] = $this->Bimbingan_model->get_chat($id_mahasiswa, $id_dosen);
        $data['id_mahasiswa'] = $id_mahasiswa;
        $data['id_dosen'] = $id_dosen;

        $this->template->load('admin/layout/template', 'admin/mahasiswa/bimbingan/chat', $data);
    }

    public function send_message()
    {
        $id_mahasiswa = $this->input->post('id_mahasiswa');
        $id_dosen = $this->input->post('id_dosen');
        $komentar = $this->input->post('komentar');
        $file_name = null;

        if (!empty($_FILES['attachment']['name'])) {
            $config['upload_path'] = './uploads/bimbingan/';
            $config['allowed_types'] = '*';
            $config['max_size'] = 10240;
            $nama_file = $_FILES['attachment']['name'];
            $ext = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
            $config['file_name'] = pathinfo($nama_file, PATHINFO_FILENAME) . '_' . time() . '.' . $ext;

            $config['detect_mime']   = FALSE;
            $config['mod_mime_fix']  = FALSE;
            
            $this->upload->initialize($config);
            $allowed_ext = ['pdf','doc','docx','png','jpg','jpeg'];
            if (!in_array($ext, $allowed_ext)) {
                $this->session->set_flashdata('danger', 'Format file tidak diizinkan.');
                redirect('mahasiswa/bimbingan/chat/' . $id_dosen);
            }
            if ($this->upload->do_upload('attachment')) {
                $file_name = $this->upload->data('file_name');
            } else {
                $this->session->set_flashdata('danger', "Ada masalah saat upload file: " . $this->upload->display_errors());
                redirect('mahasiswa/bimbingan/chat/' . $id_dosen);
            }
        }

        $data = [
            'id_mahasiswa' => $id_mahasiswa,
            'id_dosen' => $id_dosen,
            'pengirim' => 'mahasiswa',
            'komentar' => $komentar,
            'attachment' => $file_name,
        ];

        $this->Bimbingan_model->insert_chat($data);
        redirect('mahasiswa/bimbingan/chat/' . $id_dosen);
    }

}