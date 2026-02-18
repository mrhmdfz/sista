<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Ajuanjudul extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Users_model');
        $this->load->model('Dosen_model');
        $this->load->model('Judul_model');
        $this->load->model('Mahasiswa_model');
        $this->load->model('Pembimbing_model');

        if ($this->session->userdata('logged_in') != true) {
            $this->session->set_flashdata('danger', 'Silahkan login terlebih dahulu!');
            redirect('auth/login');
        }

        if ($this->session->userdata('role') != 2) {
            redirect('admin/dashboard');
        }
    }

    public function index()
    {
        $data    = Config('Ajuan Judul');
        $id_user = $this->session->userdata('id');

        $dosen    = $this->Dosen_model->getByUserId($id_user);
        $id_dosen = $dosen['id_dosen'];

        $data['dosen'] = $dosen;

        // ✅ Ambil semua mahasiswa yang dosennya ini, dan punya judul “Sedang Diajukan”
        $data['ajuan_judul'] = $this->Judul_model->getJudulUntukDosen($id_dosen);

        $this->template->load('admin/layout/template', 'admin/dosen/ajuanjudul/index', $data);
    }

    public function detail($id_judul)
    {
        $data     = Config('Ajuan Judul');
        $id_user  = $this->session->userdata('id');
        $dosen    = $this->Dosen_model->getByUserId($id_user);
        $id_dosen = $dosen['id_dosen'];

        $data['judul']      = $this->Judul_model->getDetailJudulById($id_judul);
        $data['pembimbing'] = $this->Pembimbing_model->getRelasiByDosen($id_dosen);

        // Cek apakah dosen ini adalah pembimbing aktif mahasiswa tersebut
        $isPembimbing = $this->db->where('id_dosen', $id_dosen)
            ->where('id_mahasiswa', $data['judul']['id_mahasiswa'])
            ->where('status', 'Disetujui')
            ->get('tbl_pembimbing')
            ->num_rows();

        if ($isPembimbing == 0) {
            $this->session->set_flashdata('danger', 'Anda tidak memiliki akses ke data ini.');
            redirect('dosen/ajuanjudul');
        }

        $data['dosen'] = $dosen;
        $this->template->load('admin/layout/template', 'admin/dosen/ajuanjudul/detail', $data);
    }

    public function diterima($id_judul)
    {
        $user_id    = $this->session->userdata('id');
        $dosen      = $this->Dosen_model->getByUserId($user_id);
        $pembimbing = $this->Pembimbing_model->getRelasiByDosen($dosen['id_dosen']);

        $field = $pembimbing['tipe'] == 'utama' ? 'acc_utama' : 'acc_pendamping';

        $this->Judul_model->updateAcc($id_judul, $field, 'Diterima');
        $this->_cekStatusFinal($id_judul);

        $this->session->set_flashdata('success', 'Judul skripsi telah diterima.');
        redirect('dosen/ajuanjudul');
    }

    public function ditolak($id_judul)
    {
        $user_id        = $this->session->userdata('id');
        $dosen          = $this->Dosen_model->getByUserId($user_id);
        $pembimbing     = $this->Pembimbing_model->getRelasiByDosen($dosen['id_dosen']);
        $field_acc      = $pembimbing['tipe'] == 'utama' ? 'acc_utama' : 'acc_pendamping';
        $field_komentar = ($pembimbing['tipe'] == 'utama') ? 'komentar_utama' : 'komentar_pendamping';
        $komentar       = trim($this->input->post('komentar'));
        if ($this->input->post('komentar') == null) {
            $this->Judul_model->updateAcc($id_judul, $field_acc
                , 'Ditolak');
            $this->_cekStatusFinal($id_judul);
            $this->session->set_flashdata('danger', 'Judul skripsi telah ditolak.');
            redirect('dosen/ajuanjudul');
        } else {
            $this->Judul_model->updateKomentar($id_judul, $field_komentar
                , $komentar);
            $this->Judul_model->updateAcc($id_judul, $field_acc
                , 'Ditolak');
            $this->_cekStatusFinal($id_judul);
            $this->session->set_flashdata('danger', 'Judul skripsi telah ditolak.');
            redirect('dosen/ajuanjudul/');
        }
    }

    private function _cekStatusFinal($id_judul)
    {
        $judul = $this->Judul_model->getById($id_judul);

        if ($judul['acc_utama'] == 'Diterima' &&
            $judul['acc_pendamping'] == 'Diterima' &&
            $judul['acc_admin'] == 'Diterima') {
            $this->Judul_model->updateStatus($id_judul, 'Diterima');
        } elseif ($judul['acc_utama'] == 'Ditolak' ||
            $judul['acc_pendamping'] == 'Ditolak' ||
            $judul['acc_admin'] == 'Ditolak') {
            $this->Judul_model->updateStatus($id_judul, 'Ditolak');
        } else {
            $this->Judul_model->updateStatus($id_judul, 'Sedang Diajukan');
        }
    }

}