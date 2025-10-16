<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Dashboard_model');
        $this->load->model('Mahasiswa_model');
        $this->load->model('Dosen_model');
        $this->load->model('Prodi_model');
        $this->load->model('Judul_model');
        $this->load->model('Users_model');
        $this->load->model('Pembimbing_model');
        $this->load->model('Kuota_model');
        $this->load->library('upload');

        if ($this->session->userdata('logged_in') != true) {
            $this->session->set_flashdata('danger', 'Silahkan login terlebih dahulu!');
            redirect('auth/login');
        }
    }

    public function index()
    {
        $data = Config('Dashboard');
        $user_id = $this->session->userdata('id');
        $role = $this->session->userdata('role');

        if ($role == 1) {
            // Dashboard Admin
            $data['total_pengguna']  = $this->Dashboard_model->totalRow('tbl_users');
            $data['total_dosen']     = $this->Dashboard_model->totalRow('tbl_dosen');
            $data['total_mahasiswa'] = $this->Dashboard_model->totalRow('tbl_mahasiswa');
            $data['total_prodi']     = $this->Dashboard_model->totalRow('tbl_prodi');
            // --- Ambil rata-rata nilai per tipe seminar ---
            $this->db->select('t.nama_tipe, AVG(n.total_nilai) as rata_rata');
            $this->db->from('tbl_nilai n');
            $this->db->join('tbl_tipe_penilaian t', 't.id_tipe = n.id_tipe');
            $this->db->group_by('t.nama_tipe');
            $nilai = $this->db->get()->result_array();
            $avg_data = [
                'proposal' => 0,
                'hasil' => 0,
                'komprehensif' => 0
            ];
            foreach ($nilai as $n) {
                $nama = strtolower($n['nama_tipe']);
                if (strpos($nama, 'proposal') !== false) {
                    $avg_data['proposal'] = round($n['rata_rata'], 2);
                } elseif (strpos($nama, 'hasil') !== false) {
                    $avg_data['hasil'] = round($n['rata_rata'], 2);
                } elseif (strpos($nama, 'kompre') !== false) {
                    $avg_data['komprehensif'] = round($n['rata_rata'], 2);
                }
            }

            $data['avg_proposal'] = $avg_data['proposal'];
            $data['avg_hasil'] = $avg_data['hasil'];
            $data['avg_kompre'] = $avg_data['komprehensif'];
        }
        elseif ($role == 2) {
            // Dashboard Dosen
            $dosen = $this->Dosen_model->getByUserId($user_id);
            $data['dosen'] = $dosen;
            $data['kuota'] = $this->Kuota_model->getByDosen($dosen['id_dosen']);
            $data['total_mahasiswa'] = $this->Pembimbing_model->countMahasiswaAktif($dosen['id_dosen']);
            $data['total_seminar'] = 0; // Placeholder, nanti bisa ditambah real data
        } 
        elseif ($role == 3) {
            // Dashboard Mahasiswa
            $mahasiswa = $this->Mahasiswa_model->getByUserId($user_id);
            $data['mahasiswa'] = $mahasiswa;
            $data['pembimbing'] = $this->Pembimbing_model->getPembimbingByMahasiswa($mahasiswa['id_user']);
            $data['judul'] = $this->Judul_model->getLastByMahasiswa($user_id);
        }

        $this->template->load('admin/layout/template', 'admin/index', $data);
    }

    // =============================
    //  UPDATE PROFIL MAHASISWA
    // =============================
    public function update_profil_mahasiswa()
    {
        $id_user    = $this->input->post('id_user');
        $photo_lama = $this->input->post('photo_lama');
        $upload_path = FCPATH . 'uploads/photo/';

        if (!is_dir($upload_path)) mkdir($upload_path, 0777, true);

        $data_mhs = [
            'nama'          => $this->input->post('nama'),
            'tempat_lahir'  => $this->input->post('tempat_lahir'),
            'tanggal_lahir' => $this->input->post('tanggal_lahir'),
            'kontak'        => $this->input->post('kontak'),
            'alamat'        => $this->input->post('alamat')
        ];

        $data_user = ['fullname' => $this->input->post('nama')];
        $this->session->set_userdata('fullname', $this->input->post('nama'));

        // Upload foto baru
        $photo = $this->_upload_photo($photo_lama, $upload_path);
        if ($photo !== false) {
            $data_user['photo'] = $photo;
            $this->session->set_userdata('photo', $photo);
        }

        // Update database
        $this->db->update('tbl_mahasiswa', $data_mhs, ['id_user' => $id_user]);
        $this->db->update('tbl_users', $data_user, ['id_user' => $id_user]);

        $this->session->set_flashdata('success', 'Profil mahasiswa berhasil diperbarui!');
        redirect('admin/dashboard');
    }

    // =============================
    //  UPDATE PROFIL DOSEN
    // =============================
    public function update_profil_dosen()
    {
        $id_user    = $this->input->post('id_user');
        $photo_lama = $this->input->post('photo_lama');
        $upload_path = FCPATH . 'uploads/photo/';

        if (!is_dir($upload_path)) mkdir($upload_path, 0777, true);

        $data_dosen = [
            'nama'            => $this->input->post('nama'),
            'bidang_keahlian' => $this->input->post('bidang_keahlian'),
            'jabatan'         => $this->input->post('jabatan'),
            'alamat'          => $this->input->post('alamat'),
            'kontak'          => $this->input->post('kontak')
        ];

        $data_user = ['fullname' => $this->input->post('nama')];
        $this->session->set_userdata('fullname', $this->input->post('nama'));

        // Upload foto baru
        $photo = $this->_upload_photo($photo_lama, $upload_path);
        if ($photo !== false) {
            $data_user['photo'] = $photo;
            $this->session->set_userdata('photo', $photo);
        }

        // Update database
        $this->db->update('tbl_dosen', $data_dosen, ['id_user' => $id_user]);
        $this->db->update('tbl_users', $data_user, ['id_user' => $id_user]);

        $this->session->set_flashdata('success', 'Profil dosen berhasil diperbarui!');
        redirect('admin/dashboard');
    }

    // =============================
    //  HELPER UPLOAD FOTO
    // =============================
    private function _upload_photo($photo_lama, $upload_path)
    {
        if (empty($_FILES['photo']['name'])) {
            return $photo_lama; // Tidak upload baru
        }

        $config = [
            'upload_path'   => $upload_path,
            'allowed_types' => 'jpg|jpeg|png|gif|webp',
            'max_size'      => 5120,
            'file_name'     => 'profile_' . substr(md5(rand()), 0, 7),
            'overwrite'     => true,
        ];
        $this->upload->initialize($config);

        if ($this->upload->do_upload('photo')) {
            $upload_data = $this->upload->data();
            $new_photo = $upload_data['file_name'];

            // Hapus foto lama jika ada
            if (!empty($photo_lama) && file_exists($upload_path . $photo_lama)) {
                unlink($upload_path . $photo_lama);
            }
            return $new_photo;
        } else {
            $error = strip_tags($this->upload->display_errors());
            $this->session->set_flashdata('danger', 'Gagal mengunggah foto: ' . $error);
            return false;
        }
    }
}