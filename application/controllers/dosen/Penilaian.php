<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Penilaian extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Mahasiswa_model');
        $this->load->model('Nilai_model');
        $this->load->model('Nilaitipe_model');
        $this->load->model('Nilaiaspek_model');
        $this->load->model('Nilaidetail_model');
        if ($this->session->userdata('logged_in') != true) {
            $this->session->set_flashdata('danger', 'Silakan login terlebih dahulu!');
            redirect('auth/login');
        }
        if ($this->session->userdata('role') != "2") {
            redirect('admin/dashboard');
        }
    }

    public function index()
    {
        $data = Config('Entry Nilai');

        // Ambil id_dosen berdasarkan id_user login
        $id_user = $this->session->userdata('id');
        $dosen = $this->db->get_where('tbl_dosen', ['id_user' => $id_user])->row_array();
        $id_dosen = $dosen ? $dosen['id_dosen'] : 0;

        // Ambil seminar yang melibatkan dosen ini
        $this->db->select('s.*, m.nama as nama_mahasiswa, m.nim');
        $this->db->from('tbl_seminar s');
        $this->db->join('tbl_mahasiswa m', 'm.id_user = s.id_mahasiswa');
        $this->db->group_start();
        $this->db->where('s.id_pembimbing_utama', $id_dosen);
        $this->db->or_where('s.id_pembimbing_pendamping', $id_dosen);
        $this->db->or_where('s.id_penguji_utama', $id_dosen);
        $this->db->or_where('s.id_penguji_pendamping', $id_dosen);
        $this->db->group_end();
        $data['seminar'] = $this->db->get()->result_array();

        $this->template->load('admin/layout/template', 'admin/dosen/penilaian/index', $data);
    }

    public function form($id_seminar)
    {
        $data = Config('Entry Nilai');

        $id_user = $this->session->userdata('id');
        $dosen = $this->db->get_where('tbl_dosen', ['id_user' => $id_user])->row_array();
        $id_dosen = $dosen['id_dosen'];

        $data['seminar'] = $this->db->get_where('tbl_seminar', ['id_seminar' => $id_seminar])->row_array();
        $data['mahasiswa'] = $this->Mahasiswa_model->getByUserId($data['seminar']['id_mahasiswa']);

        $tipe = strtolower($data['seminar']['tipe']);
        $tipeData = $this->Nilaitipe_model->getByName($tipe);
        $data['tipe'] = $tipeData;
        $data['aspek'] = $this->Nilaiaspek_model->getAllByTipe($tipeData['id_tipe']);

        // Cek nilai existing
        $cek_nilai = $this->db->get_where('tbl_nilai', [
            'id_dosen' => $id_dosen,
            'id_mahasiswa' => $data['mahasiswa']['id_mahasiswa'],
            'id_tipe' => $tipeData['id_tipe'],
        ])->row_array();

        if ($cek_nilai) {
            $data['nilai'] = $cek_nilai;
            $data['detail'] = $this->Nilaidetail_model->getByNilai($cek_nilai['id_nilai']);
        } else {
            $data['nilai'] = null;
            $data['detail'] = [];
        }

        $this->template->load('admin/layout/template', 'admin/dosen/penilaian/form', $data);
    }

    public function simpan()
    {
        $id_user = $this->session->userdata('id');
        $dosen = $this->db->get_where('tbl_dosen', ['id_user' => $id_user])->row_array();
        $id_dosen = $dosen['id_dosen'];

        $id_mahasiswa = $this->input->post('id_mahasiswa');
        $id_tipe = $this->input->post('id_tipe');
        $aspek = $this->input->post('aspek');

        // Total = langsung jumlahkan nilai aspek (karena bobot sudah diterapkan di input)
        $total = array_sum($aspek);

        $data_nilai = [
            'id_dosen' => $id_dosen,
            'id_mahasiswa' => $id_mahasiswa,
            'id_tipe' => $id_tipe,
            'total_nilai' => $total,
        ];

        $cek = $this->db->get_where('tbl_nilai', [
            'id_dosen' => $id_dosen,
            'id_mahasiswa' => $id_mahasiswa,
            'id_tipe' => $id_tipe,
        ])->row_array();

        if ($cek) {
            $this->Nilai_model->update($data_nilai, $cek['id_nilai']);
            $id_nilai = $cek['id_nilai'];
            $this->Nilaidetail_model->deleteByNilai($id_nilai);
        } else {
            $this->Nilai_model->insert($data_nilai);
            $id_nilai = $this->db->insert_id();
        }

        $batch = [];
        foreach ($aspek as $id_aspek => $nilai) {
            $batch[] = [
                'id_nilai' => $id_nilai,
                'id_aspek' => $id_aspek,
                'nilai' => $nilai
            ];
        }
        $this->Nilaidetail_model->insertBatch($batch);

        $this->session->set_flashdata('success', 'Nilai berhasil disimpan!');
        redirect('dosen/penilaian');
    }

}