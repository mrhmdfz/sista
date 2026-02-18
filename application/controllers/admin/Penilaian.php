<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Penilaian extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Dosen_model');
        $this->load->model('Mahasiswa_model');
        $this->load->model('Pembimbing_model');
        $this->load->model('Nilai_model');
        $this->load->model('Seminar_model');
        $this->load->model('Nilaitipe_model');
        $this->load->model('Nilaiaspek_model');
        $this->load->model('Nilaidetail_model');

        if ($this->session->userdata('logged_in') != true) {
            $this->session->set_flashdata('danger', 'Silahkan login terlebih dahulu!');
            redirect('auth/login');
        }

        // hanya role admin
        if ($this->session->userdata('role') != "1") {
            redirect('admin/dashboard');
        }
    }

    // =====================================================
    //   TIPE PENILAIAN
    // =====================================================
    public function index()
    {
        $data = Config('Penilaian');

        // filter otomatis berdasarkan prodi admin
        $prodi = $this->session->userdata('prodi');
        $data['tipe_penilaian'] = $this->Nilaitipe_model->getAll($prodi);

        $this->template->load('admin/layout/template', 'admin/data/penilaian/index', $data);
    }

    public function add_tipe()
    {
        $prodi = $this->session->userdata('prodi');

        $data = [
            'nama_tipe' => $this->input->post('nama_tipe'),
            'deskripsi' => $this->input->post('deskripsi'),
            'prodi'     => $prodi ?? null // null artinya global (admin pusat)
        ];

        $this->Nilaitipe_model->insert($data);
        $this->session->set_flashdata('success', 'Tipe penilaian berhasil ditambahkan!');
        redirect('admin/penilaian');
    }

    public function hapus_tipe($id)
    {
        $this->Nilaitipe_model->delete($id);
        $this->session->set_flashdata('success', 'Tipe penilaian berhasil dihapus!');
        redirect('admin/penilaian');
    }

    // =====================================================
    //   ASPEK PENILAIAN
    // =====================================================
    public function aspek($id_tipe)
    {
        $data = Config('Penilaian');
        $data['tipe'] = $this->Nilaitipe_model->getById($id_tipe);
        $data['aspek'] = $this->Nilaiaspek_model->getAllByTipe($id_tipe);

        // pastikan hanya prodi terkait bisa akses aspek-nya
        $session_prodi = $this->session->userdata('prodi');
        if ($session_prodi && $data['tipe']['prodi'] !== $session_prodi) {
            $this->session->set_flashdata('danger', 'Anda tidak memiliki akses ke tipe penilaian prodi lain.');
            redirect('admin/penilaian');
        }

        $this->template->load('admin/layout/template', 'admin/data/penilaian/aspek', $data);
    }

    public function add_aspek($id_tipe)
    {
        $tipe = $this->Nilaitipe_model->getById($id_tipe);
        $session_prodi = $this->session->userdata('prodi');

        // proteksi biar admin prodi gak nambah aspek ke prodi lain
        if ($session_prodi && $tipe['prodi'] !== $session_prodi) {
            $this->session->set_flashdata('danger', 'Tidak bisa menambahkan aspek untuk prodi lain.');
            redirect('admin/penilaian');
        }

        $data = [
            'id_tipe'     => $id_tipe,
            'nama_aspek'  => $this->input->post('nama_aspek'),
            'persentase'  => $this->input->post('persentase'),
            'keterangan'  => $this->input->post('keterangan')
        ];
        $this->Nilaiaspek_model->insert($data);

        $this->session->set_flashdata('success', 'Aspek penilaian berhasil ditambahkan!');
        redirect('admin/penilaian/aspek/' . $id_tipe);
    }

    public function hapus_aspek($id_aspek, $id_tipe)
    {
        $tipe = $this->Nilaitipe_model->getById($id_tipe);
        $session_prodi = $this->session->userdata('prodi');

        if ($session_prodi && $tipe['prodi'] !== $session_prodi) {
            $this->session->set_flashdata('danger', 'Tidak bisa menghapus aspek prodi lain.');
            redirect('admin/penilaian');
        }

        $this->Nilaiaspek_model->delete($id_aspek);
        $this->session->set_flashdata('success', 'Aspek penilaian berhasil dihapus!');
        redirect('admin/penilaian/aspek/' . $id_tipe);
    }

    // =====================================================
    //   REKAP & NILAI MAHASISWA
    // =====================================================
    public function rekap()
    {
        $data = Config('Rekap Nilai');

        $prodi = $this->session->userdata('prodi');
        $data['rekap_nilai'] = $this->Nilai_model->getRekapNilai($prodi);

        $this->template->load('admin/layout/template', 'admin/data/penilaian/rekap', $data);
    }

    public function daftar_nilai()
    {
        $data = Config('Daftar Nilai Mahasiswa');
        $prodi = $this->session->userdata('prodi');

        $this->db->select('m.id_mahasiswa, m.nim, m.nama, m.prodi');
        $this->db->from('tbl_mahasiswa m');
        $this->db->join('tbl_nilai n', 'n.id_mahasiswa = m.id_mahasiswa', 'inner');
        if ($prodi) {
            $this->db->where('m.prodi', $prodi);
        }
        $this->db->group_by('m.id_mahasiswa');

        $data['mahasiswa_nilai'] = $this->db->get()->result_array();

        $this->template->load('admin/layout/template', 'admin/data/penilaian/daftar_nilai', $data);
    }

    public function detail_nilai($id_mahasiswa)
    {
        $data = Config('Detail Nilai Mahasiswa');
        $data['mahasiswa'] = $this->Mahasiswa_model->getById($id_mahasiswa);

        // proteksi prodi
        $session_prodi = $this->session->userdata('prodi');
        if ($session_prodi && $data['mahasiswa']['prodi'] !== $session_prodi) {
            $this->session->set_flashdata('danger', 'Anda tidak memiliki akses ke data nilai mahasiswa dari prodi lain.');
            redirect('admin/penilaian/daftar_nilai');
        }

        $data['nilai_grouped'] = $this->Nilai_model->getByMahasiswa($id_mahasiswa);
        $data['pembimbing'] = $this->Mahasiswa_model->getPembimbingByMahasiswa($id_mahasiswa);

        $this->template->load('admin/layout/template', 'admin/data/penilaian/detail_nilai', $data);
    }

    public function toggle_visibility($id_mahasiswa, $id_tipe)
    {
        $nilai = $this->Nilai_model->getByMahasiswaAndTipe($id_mahasiswa, $id_tipe);
        if (empty($nilai)) {
            $this->session->set_flashdata('danger', 'Data nilai tidak ditemukan.');
            redirect('admin/penilaian/daftar_nilai');
        }

        $current_status = $nilai[0]['visible_to_student'];
        $new_status = $current_status ? 0 : 1;

        foreach ($nilai as $n) {
            $this->Nilai_model->update(['visible_to_student' => $new_status], $n['id_nilai']);
        }

        $this->session->set_flashdata('success', 'Visibilitas nilai berhasil diubah!');
        redirect('admin/penilaian/detail_nilai/' . $id_mahasiswa);
    }

    // =====================================================
    //   EXPORT PDF
    // =====================================================
    public function export_pdf_admin($id_mahasiswa, $id_tipe)
    {
        $mahasiswa = $this->Mahasiswa_model->getById($id_mahasiswa);
        $tipe_data = $this->Nilaitipe_model->getById($id_tipe);

        // cek akses prodi
        $session_prodi = $this->session->userdata('prodi');
        if ($session_prodi && $mahasiswa['prodi'] !== $session_prodi) {
            show_error('Anda tidak memiliki izin untuk mengakses data mahasiswa dari prodi lain.');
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
        $html = $this->load->view('admin/data/penilaian/pdf_template_admin', $data, true);
        $filename = 'Rekap_Nilai_' . $mahasiswa['nim'] . '_' . str_replace(' ', '_', $tipe_data['nama_tipe']);

        $this->pdf->loadHtml($html);
        $this->pdf->setPaper('A4', 'portrait');
        $this->pdf->render();
        $this->pdf->stream($filename . '.pdf', ["Attachment" => false]);
    }
}