<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Ajuanpembimbing extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Users_model');
        $this->load->model('Dosen_model');
        $this->load->model('Kuota_model');
        $this->load->model('Mahasiswa_model');
        $this->load->model('Pembimbing_model');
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
        $data = Config('Pembimbing');
        $id_user = $this->session->userdata('id');

        $dosen = $this->Dosen_model->getByUserId($id_user);
        $id_dosen = $dosen['id_dosen'];

        $data['dosen'] = $dosen;
        $data['ajuan'] = $this->Pembimbing_model->getAjuanByDosen($id_dosen);
        $data['kuota'] = $this->Kuota_model->getByDosen($id_dosen);

        $this->template->load('admin/layout/template', 'admin/dosen/ajuanpembimbing/index', $data);
    }

    public function setujui($id_pembimbing)
    {
        $pembimbing = $this->Pembimbing_model->getById($id_pembimbing);
        $id_dosen = $pembimbing['id_dosen'];

        // Kurangi kuota
        // $this->Kuota_model->kurangiKuota($id_dosen);

        // Update status
        $this->db->update('tbl_pembimbing', ['status' => 'Disetujui'], ['id_pembimbing' => $id_pembimbing]);
        // hapus status yang pending jika dosen sudah disetujui
        $this->db->where('id_mahasiswa', $pembimbing['id_mahasiswa']);
        $this->db->where('tipe', $pembimbing['tipe']);
        $this->db->where('status', 'Pending');
        $this->db->delete('tbl_pembimbing');
        
        $this->session->set_flashdata('success', 'Ajuan pembimbing telah disetujui!');
        redirect('dosen/ajuanpembimbing');
    }

    public function tolak($id_pembimbing)
    {
        $pembimbing = $this->Pembimbing_model->getById($id_pembimbing);
        $id_mahasiswa = $pembimbing['id_mahasiswa'];
        $tipe = $pembimbing['tipe'];

        // update status
        $this->db->update('tbl_pembimbing', ['status' => 'Ditolak'], ['id_pembimbing' => $id_pembimbing]);

        // kuota tidak berkurang karena ditolak
        $this->Kuota_model->tambahKuota($pembimbing['id_dosen']);
        
        $this->session->set_flashdata('danger', 'Ajuan pembimbing telah ditolak.');
        redirect('dosen/ajuanpembimbing');
    }

}