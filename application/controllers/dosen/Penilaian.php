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

        // Ambil parameter filter dari GET
        $tipe = $this->input->get('tipe');

        // Query seminar
        $this->db->select('s.*, m.nama as nama_mahasiswa, m.nim');
        $this->db->from('tbl_seminar s');
        $this->db->join('tbl_mahasiswa m', 'm.id_user = s.id_mahasiswa');

        // hanya ambil seminar di mana dosen terlibat
        $this->db->group_start();
        $this->db->where('s.id_pembimbing_utama', $id_dosen);
        $this->db->or_where('s.id_pembimbing_pendamping', $id_dosen);
        $this->db->or_where('s.id_penguji_utama', $id_dosen);
        $this->db->or_where('s.id_penguji_pendamping', $id_dosen);
        $this->db->group_end();

        // filter berdasarkan tipe seminar
        if (!empty($tipe)) {
            $this->db->where('s.tipe', $tipe);
        }

        $this->db->order_by('s.tanggal', 'DESC');
        $data['seminar'] = $this->db->get()->result_array();

        // kirim juga nilai filter ke view agar dropdown bisa tetap terpilih
        $data['tipe'] = $tipe;

        // Load view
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
        $data['catatan'] = $cek_nilai ? $cek_nilai['catatan'] : '';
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
        $nilai_huruf = '';
        if ($total >= 85) {
            $nilai_huruf = 'A';
        } elseif ($total >= 70) {
            $nilai_huruf = 'B';
        } elseif ($total >= 55) {
            $nilai_huruf = 'C';
        } elseif ($total >= 40) {
            $nilai_huruf = 'D';
        } else {
            $nilai_huruf = 'E';
        }
        $catatan = $this->input->post('catatan');
        $data_nilai = [
            'id_dosen' => $id_dosen,
            'id_mahasiswa' => $id_mahasiswa,
            'id_tipe' => $id_tipe,
            'total_nilai' => $total,
            'nilai_huruf' => $nilai_huruf,
            'catatan' => $catatan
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
    
    public function detail($id_seminar)
    {
        $data = Config('Detail Nilai Mahasiswa');
        // Ambil dosen dari user login
        $id_user = $this->session->userdata('id');
        $dosen = $this->db->get_where('tbl_dosen', ['id_user' => $id_user])->row_array();
        if (!$dosen) {
            show_error('Data dosen tidak ditemukan.', 404);
        }
        $id_dosen = $dosen['id_dosen'];

        // Ambil data seminar (mengambil id_mahasiswa sebagai user id)
        $this->db->select('s.*, m.nama as nama_mahasiswa, m.nim');
        $this->db->from('tbl_seminar s');
        $this->db->join('tbl_mahasiswa m', 'm.id_user = s.id_mahasiswa', 'left');
        $this->db->where('s.id_seminar', $id_seminar);
        $seminar = $this->db->get()->row_array();
        if (!$seminar) show_404();
        // Ambil record mahasiswa (baris tbl_mahasiswa) berdasarkan id_user yang disimpan di seminar
        $mahasiswa = $this->Mahasiswa_model->getByUserId($seminar['id_mahasiswa']);
        if (!$mahasiswa) show_error('Data mahasiswa tidak ditemukan.', 404);

        // Ambil tipe penilaian (id_tipe) berdasarkan nama tipe seminar (lowercase)
        $tipeName = strtolower($seminar['tipe']);
        $tipeData = $this->Nilaitipe_model->getByName($tipeName);
        $id_tipe = $tipeData ? $tipeData['id_tipe'] : null;

        // Ambil record tbl_nilai untuk dosen ini, mahasiswa ini, dan tipe ini
        $nilai_row = null;
        if ($id_tipe) {
            $nilai_row = $this->db->get_where('tbl_nilai', [
                'id_dosen' => $id_dosen,
                'id_mahasiswa' => $mahasiswa['id_mahasiswa'],
                'id_tipe' => $id_tipe
            ])->row_array();
        }

        // Ambil detail aspek berdasarkan id_nilai (jika ada)
        $detail_nilai = [];
        if ($nilai_row) {
            $detail_nilai = $this->Nilaidetail_model->getByNilai($nilai_row['id_nilai']);
        }

        // Hitung total (nilai sudah berupa poin sesuai persentase input pada form dosen)
        $total = 0;
        foreach ($detail_nilai as $d) {
            $total += floatval($d['nilai']);
        }
        $data['catatan'] = $nilai_row ? $nilai_row['catatan'] : '';
        // Siapkan data untuk view
        $data['seminar'] = $seminar;
        $data['mahasiswa'] = $mahasiswa;
        $data['dosen'] = $dosen;
        $data['tipe'] = $tipeData;
        $data['nilai_row'] = $nilai_row;
        $data['detail_nilai'] = $detail_nilai;
        $data['total'] = $total;

        $this->template->load('admin/layout/template', 'admin/dosen/penilaian/detail', $data);
    }
    
    public function cetak_pdf($id_seminar)
    {
        $this->load->library('pdf'); // pastikan library mPDF/TCPDF sudah di-load
        $this->load->model(['Mahasiswa_model', 'Nilaidetail_model', 'Nilaitipe_model']);

        // Ambil dosen login
        $id_user = $this->session->userdata('id');
        $dosen = $this->db->get_where('tbl_dosen', ['id_user' => $id_user])->row_array();
        if (!$dosen) show_error('Data dosen tidak ditemukan.', 404);
        $id_dosen = $dosen['id_dosen'];

        // Ambil data seminar
        $this->db->select('s.*, m.nama as nama_mahasiswa, m.nim, j.judul');
        $this->db->from('tbl_seminar s');
        $this->db->join('tbl_mahasiswa m', 'm.id_user = s.id_mahasiswa', 'left');
        $this->db->join('tbl_judul j', 'j.id_mahasiswa = s.id_mahasiswa', 'left'); // <- join ke tabel judul
        $this->db->where('s.id_seminar', $id_seminar);
        $seminar = $this->db->get()->row_array();
        if (!$seminar) show_404();

        // Ambil data mahasiswa
        $mahasiswa = $this->Mahasiswa_model->getByUserId($seminar['id_mahasiswa']);

        // Ambil tipe penilaian
        $tipeName = strtolower($seminar['tipe']);
        $tipeData = $this->Nilaitipe_model->getByName($tipeName);
        $id_tipe = $tipeData ? $tipeData['id_tipe'] : null;

        // Ambil nilai dan detail
        $nilai_row = [];
        $detail_nilai = [];
        $total = 0;
        if ($id_tipe) {
            $nilai_row = $this->db->get_where('tbl_nilai', [
                'id_dosen' => $id_dosen,
                'id_mahasiswa' => $mahasiswa['id_mahasiswa'],
                'id_tipe' => $id_tipe
            ])->row_array();

            if ($nilai_row) {
                $detail_nilai = $this->Nilaidetail_model->getByNilai($nilai_row['id_nilai']);
                foreach ($detail_nilai as $d) {
                    $total += floatval($d['nilai']);
                }
            }
        }

        // Tentukan peran dosen
        if ($seminar['id_pembimbing_utama'] == $id_dosen)
            $peran = 'Pembimbing Utama';
        elseif ($seminar['id_pembimbing_pendamping'] == $id_dosen)
            $peran = 'Pembimbing Pendamping';
        elseif ($seminar['id_penguji_utama'] == $id_dosen)
            $peran = 'Penguji 1';
        elseif ($seminar['id_penguji_pendamping'] == $id_dosen)
            $peran = 'Penguji 2';
        else
            $peran = 'Dosen Penilai';

        // Konversi nilai ke huruf
        $huruf = $this->konversiNilaiHuruf($total);
        $kaprodi = get_kaprodi_from_mahasiswa($mahasiswa['id_mahasiswa']);
        // Siapkan data untuk view
        $data = [
            'seminar' => $seminar,
            'mahasiswa' => $mahasiswa,
            'dosen' => $dosen,
            'peran' => $peran,
            'detail_nilai' => $detail_nilai,
            'total' => $total,
            'huruf' => $huruf,
            'kaprodi' => $kaprodi
        ];

        // Load view HTML
        $html = $this->load->view('admin/dosen/penilaian/pdf_penilaian', $data, true);

        // Generate PDF
        $this->pdf->loadHtml($html);
        $this->pdf->setPaper('A4', 'portrait');
        $this->pdf->render();
        $filename = 'Penilaian_'.$mahasiswa['nim'].'_'.$seminar['tipe'].'.pdf';
        $this->pdf->stream($filename, ['Attachment' => false]);
    }

    private function konversiNilaiHuruf($nilai)
    {
        if ($nilai >= 85) return 'A';
        elseif ($nilai >= 75) return 'B+';
        elseif ($nilai >= 70) return 'B';
        elseif ($nilai >= 60) return 'C';
        elseif ($nilai >= 50) return 'D';
        else return 'E';
    }

}