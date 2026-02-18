<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Penilaian extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(['Dosen_model', 'Nilai_model', 'Nilaidetail_model', 'Seminar_model' ,'Nilaitipe_model', 'Mahasiswa_model', 'Pembimbing_model', 'Bimbingan_model']);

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
        foreach ($nilai as $key => $n) {
            if($n['visible_to_student'] == 0) {
                unset($nilai[$key]); // sembunyikan jika belum dibuka admin
            } else {
                $nilai[$key]['detail'] = $this->Nilaidetail_model->getByNilai($n['id_nilai']);
            }
        }

        $data['mahasiswa'] = $mahasiswa;
        $data['nilai'] = $nilai;

        $this->template->load('admin/layout/template', 'admin/mahasiswa/penilaian/index', $data);
    }

    public function export_pdf($id_tipe)
    {
        $id_user = $this->session->userdata('id');
        $mahasiswa = $this->Mahasiswa_model->getByUserId($id_user);
        $id_mahasiswa = $mahasiswa['id_mahasiswa'];

        // Ambil tipe penilaian
        $tipe_data = $this->Nilaitipe_model->getById($id_tipe);
        if (!$tipe_data) {
            show_error('Tipe penilaian tidak ditemukan.', 404);
            return;
        }
        
        $mapping_tipe = [
            'seminar proposal' => 'proposal',
            'seminar hasil' => 'hasil',
            'seminar komprehensif' => 'komprehensif'
        ];
        $nama_tipe_db = strtolower(trim($tipe_data['nama_tipe']));
        $nama_tipe = $mapping_tipe[$nama_tipe_db] ?? strtolower($nama_tipe_db);
        $seminar_raw = $this->db
            ->order_by('tanggal', 'DESC')
            ->limit(1)
            ->get_where('tbl_seminar', [
                'id_mahasiswa' => $mahasiswa['id_user'],
                'tipe' => $nama_tipe,
            ])
            ->row_array();

        if (empty($seminar_raw)) {
            show_error('Data seminar untuk mahasiswa ini tidak ditemukan.', 404, 'Data Tidak Ditemukan');
            return;
        }

        $seminar = $this->Seminar_model->getById($seminar_raw['id_seminar']);
        $penilaian = $this->Nilai_model->getByMahasiswaAndTipe($id_mahasiswa, $id_tipe);

        // Ambil daftar dosen penilai
        $dosen_penilai = [];
        foreach ($penilaian as $nilai) {
            $dosen_penilai[$nilai['id_dosen']] = [
                'nama' => $nilai['nama_dosen'],
                'nidn' => $nilai['nidn']
            ];
        }
        $kaprodi = get_kaprodi_from_mahasiswa($id_mahasiswa);
        $data = [
            'mahasiswa'     => $mahasiswa,
            'tipe'          => $tipe_data,
            'seminar'       => $seminar,
            'penilaian'     => $penilaian,
            'kaprodi'       => $kaprodi,
            'dosen_penilai' => $dosen_penilai,
            'tanggal'       => date('d F Y')
        ];

        $this->load->library('pdf');
        $html = $this->load->view('admin/mahasiswa/penilaian/pdf_template_mahasiswa', $data, true);
        $filename = 'Rekap_Nilai_' . $mahasiswa['nim'] . '_' . str_replace(' ', '_', $tipe_data['nama_tipe']);

        $this->pdf->loadHtml($html);
        $this->pdf->setPaper('A4', 'portrait');
        $this->pdf->render();
        $this->pdf->stream($filename . '.pdf', ["Attachment" => false]);
    }

}