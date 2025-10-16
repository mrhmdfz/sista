<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Seminar extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(['Seminar_model', 'Mahasiswa_model', 'Dosen_model']);
        if ($this->session->userdata('logged_in') != true || $this->session->userdata('role') != "1") {
            redirect('auth/login');
        }
    }

    public function index()
    {
        $data = Config('Jadwal Seminar');
        
        // Ambil semua data seminar
        $seminar = $this->Seminar_model->getAllJoin();

        // Pisahkan berdasarkan tipe
        $data['proposal'] = array_filter($seminar, function($s) {
            return $s['tipe'] === 'proposal';
        });

        $data['hasil'] = array_filter($seminar, function($s) {
            return $s['tipe'] === 'hasil';
        });

        $data['komprehensif'] = array_filter($seminar, function($s) {
            return $s['tipe'] === 'komprehensif';
        });

        $data['dosen'] = $this->Dosen_model->getAll();
        $data['mahasiswa'] = $this->Mahasiswa_model->getMahasiswaWithPembimbingLengkap();

        $this->template->load('admin/layout/template', 'admin/data/seminar/index', $data);
    }

    public function getPembimbing($id_mahasiswa)
    {
        $pembimbing = $this->Mahasiswa_model->getPembimbingByMahasiswa($id_mahasiswa);
        echo json_encode($pembimbing);
    }

    public function getDosenPenguji($id_mahasiswa)
    {
        $data = $this->Dosen_model->getAllForPenguji($id_mahasiswa);
        echo json_encode($data);
    }
    
    public function detail($id_seminar)
    {
        $data = Config('Detail Jadwal Seminar');
        $data['seminar'] = $this->Seminar_model->getById($id_seminar);

        if (!$data['seminar']) {
            $this->session->set_flashdata('danger', 'Data seminar tidak ditemukan!');
            redirect('admin/seminar');
        }

        $this->template->load('admin/layout/template', 'admin/data/seminar/detail', $data);
    }

    public function save()
    {
        $post = $this->input->post();

        $data = [
            'id_mahasiswa' => $post['id_mahasiswa'],
            'tipe' => $post['tipe'],
            'id_pembimbing_utama' => $post['id_pembimbing_utama'],
            'id_pembimbing_pendamping' => $post['id_pembimbing_pendamping'],
            'id_penguji_utama' => $post['id_penguji_utama'],
            'id_penguji_pendamping' => $post['id_penguji_pendamping'],
            'tanggal' => $post['tanggal'],
            'waktu' => $post['waktu'],
            'ruang' => $post['ruang']
        ];

        // Cek duplikat dosen di posisi berbeda
        $ids = array_filter([
            $post['id_pembimbing_utama'],
            $post['id_pembimbing_pendamping'],
            $post['id_penguji_utama'],
            $post['id_penguji_pendamping']
        ]);
        if (count($ids) !== count(array_unique($ids))) {
            $this->session->set_flashdata('danger', 'Dosen tidak boleh sama pada posisi yang berbeda!');
            redirect('admin/seminar');
            return;
        }

        // 🔍 Cek bentrok jadwal (tanggal + waktu + ruang sama)
        $this->db->where('tanggal', $post['tanggal']);
        $this->db->where('waktu', $post['waktu']);
        $this->db->where('ruang', $post['ruang']);

        // kalau update, abaikan dirinya sendiri
        if (!empty($post['id_seminar'])) {
            $this->db->where('id_seminar !=', $post['id_seminar']);
        }

        $bentrok = $this->db->get('tbl_seminar')->num_rows();

        if ($bentrok > 0) {
            $this->session->set_flashdata('danger', 'Jadwal bentrok! Ruangan ini sudah dipakai pada waktu tersebut.');
            if (!empty($post['id_seminar'])) {
                redirect('admin/seminar/detail/' . $post['id_seminar']);
            } else {
                redirect('admin/seminar');
            }
            return;
        }

        // ✅ Jika tidak bentrok, lanjut simpan
        if (empty($post['id_seminar'])) {
            $this->Seminar_model->insert($data);
            $this->session->set_flashdata('success', 'Jadwal seminar berhasil ditambahkan!');
        } else {
            $this->Seminar_model->update($data, $post['id_seminar']);
            $this->session->set_flashdata('success', 'Jadwal seminar berhasil diperbarui!');
        }

        redirect('admin/seminar');
    }

    public function delete($id)
    {
        $this->Seminar_model->delete($id);
        $this->session->set_flashdata('success', 'Jadwal seminar berhasil dihapus.');
        redirect('admin/seminar');
    }

    public function export_pdf()
    {
        $this->load->library('Dompdf_gen');

        $seminar = $this->Seminar_model->getAllJoin();
        $data['proposal'] = array_filter($seminar, function($s) {
            return $s['tipe'] === 'proposal';
        });
        $data['hasil'] = array_filter($seminar, function($s) {
            return $s['tipe'] === 'hasil';
        });
        $data['komprehensif'] = array_filter($seminar, function($s) {
            return $s['tipe'] === 'komprehensif';
        });
        $data['title'] = "Jadwal Seminar Mahasiswa";

        $html = $this->load->view('admin/data/seminar/export_pdf', $data, TRUE);

        $this->dompdf_gen->dompdf->setPaper('A4', 'portrait');
        $this->dompdf_gen->dompdf->loadHtml($html);
        $this->dompdf_gen->dompdf->render();
        $this->dompdf_gen->dompdf->stream("Jadwal_Seminar.pdf", ["Attachment" => false]);
    }

}