<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Ajuanjudul extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Judul_model');
        $this->load->model('Mahasiswa_model');
        $this->load->model('Pembimbing_model');
        $this->load->model('Dosen_model');

        if ($this->session->userdata('logged_in') != true) {
            $this->session->set_flashdata('danger', 'Silakan login terlebih dahulu!');
            redirect('auth/login');
        }

        if ($this->session->userdata('role') != 1) { // hanya admin
            redirect('admin/dashboard');
        }
    }

    public function index()
    {
        $data = Config('Ajuan Judul');
        $data['pengajuan'] = $this->Judul_model->getAllForAdmin(
            $this->session->userdata('id')
        );
        $this->template->load('admin/layout/template', 'admin/data/ajuanjudul/index', $data);
    }
    
    public function detail($id_judul)
    {
        $data = Config('Detail Judul');
        $data['judul'] = $this->Judul_model->getDetailJudulById($id_judul);

        if (!$data['judul']) {
            $this->session->set_flashdata('danger', 'Data judul tidak ditemukan.');
            redirect('admin/ajuanjudul');
        }

        $this->template->load('admin/layout/template', 'admin/data/ajuanjudul/detail', $data);
    }

    public function diterima($id_judul)
    {
        $this->Judul_model->updateAcc($id_judul, 'acc_admin', 'Diterima');
        $this->_cekStatusFinal($id_judul);

        $this->session->set_flashdata('success', 'Judul skripsi telah disetujui oleh admin.');
        redirect('admin/ajuanjudul');
    }

    public function ditolak($id_judul)
    {
        $komentar = trim($this->input->post('komentar'));
        $this->Judul_model->updateKomentar($id_judul, 'komentar_admin', $komentar);
        $this->Judul_model->updateAcc($id_judul, 'acc_admin', 'Ditolak');
        $this->_cekStatusFinal($id_judul);

        $this->session->set_flashdata('danger', 'Judul skripsi ditolak oleh admin/kaprodi.');
        redirect('admin/ajuanjudul');
    }

    private function _cekStatusFinal($id_judul)
    {
        $judul = $this->Judul_model->getById($id_judul);

        if ($judul['acc_utama'] == 'Diterima' &&
            $judul['acc_pendamping'] == 'Diterima' &&
            $judul['acc_admin'] == 'Diterima') {
            $this->Judul_model->updateStatus($id_judul, 'Diterima');
        } 
        elseif ($judul['acc_utama'] == 'Ditolak' ||
                $judul['acc_pendamping'] == 'Ditolak' ||
                $judul['acc_admin'] == 'Ditolak') {
            $this->Judul_model->updateStatus($id_judul, 'Ditolak');
        } 
        else {
            $this->Judul_model->updateStatus($id_judul, 'Sedang Diajukan');
        }
    }
    public function update_judul()
    {
        $id_judul = $this->input->post('id_judul');
        $judul_baru = trim($this->input->post('judul'));

        if (empty($judul_baru)) {
            $this->session->set_flashdata('danger', 'Judul tidak boleh kosong.');
            redirect('admin/ajuanjudul');
        }

        $this->db->where('id_judul', $id_judul);
        $this->db->update('tbl_judul', ['judul' => $judul_baru]);

        $this->session->set_flashdata('success', 'Judul skripsi berhasil diperbarui!');
        redirect('admin/ajuanjudul');
    }

    public function delete($id_judul)
    {
        $cek = $this->Judul_model->getById($id_judul);

        if (!$cek) {
            $this->session->set_flashdata('danger', 'Data judul tidak ditemukan.');
            redirect('admin/ajuanjudul');
        }

        // Hapus data utama
        $this->db->delete('tbl_judul', ['id_judul' => $id_judul]);

        $this->session->set_flashdata('success', 'Data judul skripsi berhasil dihapus!');
        redirect('admin/ajuanjudul');
    }

    public function acc_judul_pdf($id_judul)
    {
        $this->load->library('Dompdf_gen');
        $data['judul'] = $this->Judul_model->getById($id_judul);
        $id_mahasiswa = $data['judul']['id_mahasiswa'];
        $mahasiswa = $this->Mahasiswa_model->getByUserId($id_mahasiswa);
        if (!$mahasiswa) {
            $this->session->set_flashdata('danger', 'Data mahasiswa tidak ditemukan.');
            redirect('ajuanjudul');
            return;
        }

        // Ambil judul yang disetujui
        $judul = $this->db->get_where('tbl_judul', [
            'id_mahasiswa' => $id_mahasiswa,
            'status'       => 'Diterima'
        ])->row();
        if (!$judul) {
            $this->session->set_flashdata('danger', 'Mahasiswa ini belum memiliki judul yang diterima.');
            redirect('ajuanjudul');
            return;
        }

        $pembimbing = $this->Pembimbing_model->getApprovedPembimbingByMahasiswa($id_mahasiswa);
        $kaprodi = get_kaprodi_from_mahasiswa($mahasiswa['id_mahasiswa']);
        
        $logo_file = FCPATH . 'assets/img/default.png';
        $logo_base64 = '';
        if (file_exists($logo_file) && is_readable($logo_file)) {
            $contents = @file_get_contents($logo_file);
            if ($contents !== false) {
                $logo_base64 = base64_encode($contents);
            }
        }

        // Data untuk view PDF
        $data = [
            'mahasiswa'   => $mahasiswa,
            'judul'       => $judul,
            'kaprodi'     => $kaprodi,
            'pembimbing'  => $pembimbing,
            'logo_base64' => $logo_base64,
            'tanggal'     => date('d-m-Y'),
        ];

        // Load view PDF
        
        $html = $this->load->view('admin/data/ajuanjudul/cetak_pdf', $data, true);

        // Generate PDF
        $dompdf = new Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream('ACC_Judul_' . $mahasiswa['nim'] . '.pdf', ['Attachment' => 0]);
    }

}