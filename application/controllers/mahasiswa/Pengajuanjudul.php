<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengajuanjudul extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Dosen_model');
        $this->load->model('Mahasiswa_model');
        $this->load->model('Pembimbing_model');
        $this->load->model('Judul_model');
        $this->load->library('form_validation');

        if ($this->session->userdata('logged_in') != true || $this->session->userdata('role') != 3) {
            $this->session->set_flashdata('danger', 'Silakan login sebagai mahasiswa!');
            redirect('auth/login');
        }
        
    }

    public function index()
    {
        $data = Config('Pengajuan Judul');
        $user_id = $this->session->userdata('id');
        $data['mahasiswa'] = $this->Mahasiswa_model->getByUserId($user_id);
        $data['pembimbing'] = $this->Pembimbing_model->getApprovedPembimbingByMahasiswa($data['mahasiswa']['id_user']);
        $data['riwayat_judul'] = $this->Judul_model->getAllByMahasiswa($data['mahasiswa']['id_user']);
        $data['last_judul'] = $this->Judul_model->getLastByMahasiswa($data['mahasiswa']['id_user']);
        
        $approvedCount = 0;
        foreach ($data['pembimbing'] as $pb) {
            if ($pb['status'] == 'Disetujui') {
                $approvedCount++;
            }
        }

        if ($approvedCount < 2) {
            $this->session->set_flashdata('danger', 'Lengkapi kedua pembimbing terlebih dahulu sebelum mengajukan judul!');
            redirect('mahasiswa/pilihpembimbing');
        }

        $this->template->load('admin/layout/template', 'admin/mahasiswa/pengajuanjudul/index', $data);
    }

    public function submit()
    {
        $data = Config('Pengajuan Judul');
        $user_id = $this->session->userdata('id');
        $mahasiswa = $this->Mahasiswa_model->getByUserId($user_id);

        $this->form_validation->set_rules('judul', 'Judul Skripsi', 'required|min_length[10]', [
            'required' => 'Judul skripsi wajib diisi.',
            'min_length' => 'Judul skripsi minimal 10 karakter.'
        ]);

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('danger', 'Judul skripsi tidak valid. Pastikan sudah diisi dengan benar.');
            redirect('mahasiswa/pengajuanjudul');
        }

        // ✅ Reset judul lama yang sudah ditolak
        $this->db->where('id_mahasiswa', $mahasiswa['id_user']);
        $this->db->where('status', 'Ditolak');
        $this->db->or_group_start()
            ->where('acc_utama', 'Ditolak')
            ->or_where('acc_pendamping', 'Ditolak')
            ->or_where('acc_admin', 'Ditolak')
        ->group_end();
        $this->db->update('tbl_judul', [
            'status' => 'Ditolak',
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        // ✅ Cek apakah masih ada judul aktif yang belum selesai
        $this->db->where('id_mahasiswa', $mahasiswa['id_user']);
        $this->db->where_in('status', ['Sedang Diajukan', 'Diterima']);
        $cekAktif = $this->db->get('tbl_judul')->row_array();

        if ($cekAktif) {
            $this->session->set_flashdata('warning', 'Masih ada pengajuan judul yang aktif. Tidak bisa mengajukan lagi.');
            redirect('mahasiswa/pengajuanjudul');
        }

        // ✅ Insert pengajuan baru
        $data = [
            'id_mahasiswa' => $mahasiswa['id_user'],
            'judul'        => $this->input->post('judul', true),
            'prodi'        => $mahasiswa['prodi'],
            'konsentrasi'  => $mahasiswa['konsentrasi'],
            'status'       => 'Sedang Diajukan',
            'acc_utama'    => NULL,
            'acc_pendamping' => NULL,
            'acc_admin'    => NULL,
            'created_at'   => date('Y-m-d H:i:s')
        ];

        $insert = $this->Judul_model->insert($data);

        if ($insert) {
            $this->session->set_flashdata('success', 'Judul skripsi berhasil diajukan! Menunggu persetujuan dosen pembimbing.');
            // Bersihkan pembimbing yang sudah ditolak sebelumnya
            $this->db->where('id_mahasiswa', $mahasiswa['id_user']);
            $this->db->where('status', 'Ditolak');
            $this->db->delete('tbl_pembimbing');
            redirect('admin/dashboard');
        } else {
            $this->session->set_flashdata('danger', 'Gagal mengajukan judul, coba lagi.');
            redirect('mahasiswa/pengajuanjudul');
        }
    }
    
    public function acc_judul_pdf($id_judul)
    {
        $this->load->library('Dompdf_gen');
        $data['judul'] = $this->Judul_model->getById($id_judul);
        $id_mahasiswa = $data['judul']['id_mahasiswa'];
        $mahasiswa = $this->Mahasiswa_model->getByUserId($id_mahasiswa);
        if (!$mahasiswa) {
            $this->session->set_flashdata('danger', 'Data mahasiswa tidak ditemukan.');
            redirect('mahasiswa/pengajuanjudul');
            return;
        }

        // Ambil judul yang disetujui
        $judul = $this->db->get_where('tbl_judul', [
            'id_mahasiswa' => $id_mahasiswa,
            'status'       => 'Diterima'
        ])->row();
        if (!$judul) {
            $this->session->set_flashdata('danger', 'Mahasiswa ini belum memiliki judul yang diterima.');
            redirect('mahasiswa/pengajuanjudul');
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
        
        $html = $this->load->view('admin/mahasiswa/pengajuanjudul/cetak_pdf', $data, true);

        // Generate PDF
        $dompdf = new Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream('ACC_Judul_' . $mahasiswa['nim'] . '.pdf', ['Attachment' => 0]);
    }

}