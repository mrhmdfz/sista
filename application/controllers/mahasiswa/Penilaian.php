<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Penilaian extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(['Dosen_model', 'Nilai_model', 'Nilaidetail_model', 'Mahasiswa_model', 'Pembimbing_model', 'Bimbingan_model']);

        if ($this->session->userdata('logged_in') != true || $this->session->userdata('role') != 3) {
            $this->session->set_flashdata('danger', 'Silakan login sebagai mahasiswa!');
            redirect('auth/login');
        }
    }

    public function index()
    {
        $data = Config('Penilaian');

        $id_user = $this->session->userdata('id');
        $mahasiswa = $this->Mahasiswa_model->getByUserId($id_user);
        $id_mahasiswa = $mahasiswa['id_mahasiswa'];

        // Ambil semua nilai mahasiswa ini
        $this->db->select('n.*, d.nama as nama_dosen, t.nama_tipe');
        $this->db->from('tbl_nilai n');
        $this->db->join('tbl_dosen d', 'd.id_dosen = n.id_dosen');
        $this->db->join('tbl_tipe_penilaian t', 't.id_tipe = n.id_tipe');
        $this->db->where('n.id_mahasiswa', $id_mahasiswa);
        $this->db->order_by('t.id_tipe', 'ASC');
        $nilai = $this->db->get()->result_array();

        // Ambil detail nilai per aspek
        foreach ($nilai as &$n) {
            $n['detail'] = $this->Nilaidetail_model->getByNilai($n['id_nilai']);
        }

        $data['mahasiswa'] = $mahasiswa;
        $data['nilai'] = $nilai;

        $this->template->load('admin/layout/template', 'admin/mahasiswa/penilaian/index', $data);
    }

}