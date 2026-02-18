<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Bimbingan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Users_model');
        $this->load->model('Dosen_model');
        $this->load->model('Kuota_model');
        $this->load->model('Mahasiswa_model');
        $this->load->model('Pembimbing_model');
        $this->load->model('Bimbingan_model');
        if ($this->session->userdata('logged_in') != true) {
            $this->session->set_flashdata('danger', 'Silahkan login terlebih dahulu!');
            redirect('auth/login');
        }
        if ($this->session->userdata('role') != "2") {
            redirect('admin/dashboard');
        }
    }
    
    public function index()
    {
        $data = Config('Bimbingan');
        $id_user = $this->session->userdata('id');
        $dosen = $this->Dosen_model->getByUserId($id_user);
        if (!$dosen) {
            show_error('Data dosen tidak ditemukan.', 404);
        }
        $data['mahasiswa_bimbingan'] = $this->Pembimbing_model->getMahasiswaBimbingan($dosen['id_dosen']);
        $this->template->load('admin/layout/template', 'admin/dosen/bimbingan/index', $data);
    }
    
    public function chat($id_mahasiswa)
    {
        $data = Config('Bimbingan');
        $id_user = $this->session->userdata('id'); // id_user dari login
        $dosen = $this->Dosen_model->getByUserId($id_user);

        // ambil data mahasiswa berdasarkan id_user
        $this->db->select('m.*, u.photo');
        $this->db->from('tbl_mahasiswa m');
        $this->db->join('tbl_users u', 'u.id_user = m.id_user', 'left');
        $this->db->where('m.id_user', $id_mahasiswa);
        $data['mahasiswa'] = $this->db->get()->row_array();
        // $data['mahasiswa'] = $this->Mahasiswa_model->getByUserId($id_mahasiswa);

        // ambil seluruh chat
        $data['chat'] = $this->Bimbingan_model->get_chat($id_mahasiswa, $dosen['id_dosen']);

        $data['id_dosen'] = $dosen['id_dosen'];
        $data['id_mahasiswa'] = $id_mahasiswa;

        $this->template->load('admin/layout/template', 'admin/dosen/bimbingan/chat', $data);
    }


    public function send_message()
    {
        $id_dosen     = $this->input->post('id_dosen');
        $id_mahasiswa = $this->input->post('id_mahasiswa');
        $komentar     = $this->input->post('komentar');
        $attachment   = null;

        // proses upload (kalau ada file)
        if (!empty($_FILES['attachment']['name'])) {
            $config['upload_path']   = './uploads/bimbingan/';
            $config['allowed_types'] = 'pdf|doc|docx|jpg|png|jpeg|zip|rar';
            $config['max_size']      = 10240;
            $nama_file = $_FILES['attachment']['name'];
            $config['file_name'] = pathinfo($nama_file, PATHINFO_FILENAME) . '_' . time() . '.' . pathinfo($nama_file, PATHINFO_EXTENSION);
            $this->upload->initialize($config);
            if ($this->upload->do_upload('attachment')) {
                $attachment = $this->upload->data('file_name');
            }
        }

        $data = [
            'id_dosen'     => $id_dosen,
            'id_mahasiswa' => $id_mahasiswa,
            'pengirim'     => $this->session->userdata('username'),
            'komentar'     => $komentar ?: '',
            'attachment'   => $attachment
        ];

        $this->Bimbingan_model->insert_chat($data);

        redirect('dosen/bimbingan/chat/' . $id_mahasiswa);
    }

}