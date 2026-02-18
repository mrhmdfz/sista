<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pilihpembimbing extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Users_model');
        $this->load->model('Dosen_model');
        $this->load->model('Kuota_model');
        $this->load->model('Mahasiswa_model');
        $this->load->model('Pembimbing_model');
        if ($this->session->userdata('logged_in') != true || $this->session->userdata('role') != 3) {
            $this->session->set_flashdata('danger', 'Silakan login sebagai mahasiswa!');
            redirect('auth/login');
        }
    }

    public function index()
    {
        $data = Config('Pilih Pembimbing');
        $id_user = $this->session->userdata('id');
        $mahasiswa = $this->Mahasiswa_model->getByUserId($id_user);
        if (!$mahasiswa) {
            $this->session->set_flashdata('danger', 'Data mahasiswa tidak ditemukan.');
            redirect('mahasiswa/dashboard');
            return;
        }
        // Cek status pengajuan TA
        $this->load->model('Pengajuan_model');
        $pengajuan = $this->Pengajuan_model->getByMahasiswa($mahasiswa['id_user']);
        // Cek status pengajuan sudah disetujui belum
        if (!$pengajuan || $pengajuan['status_pengajuan'] != 'Disetujui') {
            $this->session->set_flashdata('danger', 'Pastikan berkas pengajuan telah lengkap dan diverifikasi admin.');
            redirect('mahasiswa/pengajuan');
            return;
        }
        $mahasiswa = $this->Mahasiswa_model->getByUserId($id_user);
        $data['mahasiswa'] = $mahasiswa;
        $prodi = $mahasiswa['prodi'];

        // ambil dosen berdasarkan tipe_pembimbing
        $data['dosen_utama'] = $this->Dosen_model->getDosenByProdiAndTipe($prodi, 1);
        $data['dosen_pendamping'] = $this->Dosen_model->getDosenByProdiAndTipe($prodi, 2);

        // hitung kuota masing-masing dosen
        foreach ($data['dosen_utama'] as &$d) {
            $d['kuota_sisa'] = $this->Kuota_model->sisaKuota($d['id_dosen']);
        }
        unset($d);
        foreach ($data['dosen_pendamping'] as &$d) {
            $d['kuota_sisa'] = $this->Kuota_model->sisaKuota($d['id_dosen']);
        }
        unset($d);

        $data['pembimbing'] = $this->Pembimbing_model->getByMahasiswa($mahasiswa['id_user']);

        $this->template->load('admin/layout/template', 'admin/mahasiswa/pilihpembimbing/index', $data);
    }

    public function pilih($id_dosen, $tipe)
    {
        $id_mahasiswa = $this->session->userdata('id');

        $dosen = $this->Dosen_model->getById($id_dosen);
        if (!$dosen) {
            $this->session->set_flashdata('danger', 'Dosen tidak ditemukan!');
            redirect('mahasiswa/pilihpembimbing');
        }

        // validasi tipe_pembimbing
        if ($tipe == 'utama' && $dosen['tipe_pembimbing'] != 1) {
            $this->session->set_flashdata('danger', 'Dosen ini bukan pembimbing utama!');
            redirect('mahasiswa/pilihpembimbing');
        }
        if ($tipe == 'pendamping' && $dosen['tipe_pembimbing'] != 2) {
            $this->session->set_flashdata('danger', 'Dosen ini bukan pembimbing pendamping!');
            redirect('mahasiswa/pilihpembimbing');
        }

        // cek apakah sudah punya pembimbing tipe yang sama
        if ($this->Pembimbing_model->exists($id_mahasiswa, $tipe)) {
            $this->session->set_flashdata('danger', "Kamu sudah memilih pembimbing $tipe!");
            redirect('mahasiswa/pilihpembimbing');
        }

        // cek kuota
        if ($this->Kuota_model->sisaKuota($id_dosen) <= 0) {
            $this->session->set_flashdata('danger', 'Kuota dosen ini sudah penuh!');
            redirect('mahasiswa/pilihpembimbing');
        }

        // simpan ke tabel pembimbing
        $data = [
            'id_dosen' => $id_dosen,
            'id_mahasiswa' => $id_mahasiswa,
            'tipe' => $tipe,
            'status' => 'Pending',
            'assigned_at' => date('Y-m-d H:i:s')
        ];
        $this->Pembimbing_model->insert($data);

        $this->Kuota_model->kurangiKuota($id_dosen);

        $this->session->set_flashdata('success', "Pembimbing $tipe berhasil dipilih! Menunggu persetujuan dosen.");
        redirect('mahasiswa/pilihpembimbing');
    }

}