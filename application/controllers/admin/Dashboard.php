<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Dashboard_model');
        $this->load->model('Konsentrasi_model');
        $this->load->model('Mahasiswa_model');
        $this->load->model('Dosen_model');
        $this->load->model('Prodi_model');
        $this->load->model('Judul_model');
        $this->load->model('Users_model');
        $this->load->model('Pembimbing_model');
        $this->load->model('Kuota_model');
        $this->load->model('Pengajuan_model');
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
        $data['prodi'] = $this->Prodi_model->getAll();
        if ($role == 1) {
            // Ambil data admin dari session
            $admin_prodi = $this->session->userdata('prodi'); // ini udah dilempar dari Auth pas login

            // Inisialisasi default biar view tetap aman
            $data['total_pengguna']  = 0;
            $data['total_dosen']     = 0;
            $data['total_mahasiswa'] = 0;
            $data['total_prodi']     = 0;

            // ===================================
            // SUPER ADMIN (prodi kosong / null)
            // ===================================
            if (empty($admin_prodi)) {
                $data['total_pengguna']  = $this->Dashboard_model->totalRow('tbl_users');
                $data['total_dosen']     = $this->Dashboard_model->totalRow('tbl_dosen');
                $data['total_mahasiswa'] = $this->Dashboard_model->totalRow('tbl_mahasiswa');
                $data['total_prodi']     = $this->Dashboard_model->totalRow('tbl_prodi');

                // Ambil rata-rata nilai semua prodi
                $this->db->select('t.nama_tipe, AVG(n.total_nilai) as rata_rata');
                $this->db->from('tbl_nilai n');
                $this->db->join('tbl_tipe_penilaian t', 't.id_tipe = n.id_tipe');
            } 
            // ===================================
            // ADMIN PRODI (punya nama prodi)
            // ===================================
            else {
                $data['total_dosen']     = $this->Dashboard_model->countFiltered('tbl_dosen', ['prodi' => $admin_prodi]);
                $data['total_mahasiswa'] = $this->Dashboard_model->countFiltered('tbl_mahasiswa', ['prodi' => $admin_prodi]);
                $data['total_prodi']     = 1; // hanya 1 prodi-nya sendiri
                // total_pengguna gak perlu ditampilkan

                // Ambil rata-rata nilai mahasiswa dari prodi ini
                $this->db->select('t.nama_tipe, AVG(n.total_nilai) as rata_rata');
                $this->db->from('tbl_nilai n');
                $this->db->join('tbl_tipe_penilaian t', 't.id_tipe = n.id_tipe');
                $this->db->join('tbl_mahasiswa m', 'm.id_mahasiswa = n.id_mahasiswa');
                $this->db->where('m.prodi', $admin_prodi);
            }

            // Eksekusi dan hitung statistik nilai seminar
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
            $data['konsentrasi'] = $this->Konsentrasi_model->getAll();
            $pengajuan = $this->Pengajuan_model->getByMahasiswa($mahasiswa['id_user']);
            $data['status_pengajuan'] = $pengajuan['status_pengajuan'] ?? 'Menunggu';
        }

        $this->template->load('admin/layout/template', 'admin/index', $data);
    }

    // =============================
    //  UPDATE PROFIL MAHASISWA
    // =============================
    private function check_unique_nim($nim, $id_user)
    {
        $this->db->where('nim', $nim);
        $this->db->where('id_user !=', $id_user);
        $query = $this->db->get('tbl_mahasiswa');
        return $query->num_rows() == 0;
    }
    public function update_profil_mahasiswa()
    {
        $id_user    = $this->input->post('id_user');
        $photo_lama = $this->input->post('photo_lama');
        $upload_path = FCPATH . 'uploads/photo/';
        $nim        = $this->input->post('nim');
        $nim_lama   = $this->input->post('nim_lama');
        // Cek keunikan NIM dan jika nim tidak diubah, maka tidak perlu cek
        if ($nim != $nim_lama) {
            if (!$this->check_unique_nim($nim, $id_user)) {
                $this->session->set_flashdata('danger', 'NIM sudah digunakan oleh mahasiswa lain. Silahkan gunakan NIM yang berbeda.');
                redirect('admin/dashboard');
            }
        }
        if (!is_dir($upload_path)) mkdir($upload_path, 0777, true);

        $data_mhs = [
            'nim'           => $nim,
            'nama'          => $this->input->post('nama'),
            'jenis_kelamin' => $this->input->post('jenis_kelamin'),
            'prodi'         => $this->input->post('prodi'),
            'konsentrasi'   => $this->input->post('konsentrasi'),
            'tempat_lahir'  => $this->input->post('tempat_lahir'),
            'tanggal_lahir' => $this->input->post('tanggal_lahir'),
            'kontak'        => $this->input->post('kontak'),
            'alamat'        => $this->input->post('alamat')
        ];

        $data_user = ['fullname' => $this->input->post('nama')];
        $this->session->set_userdata('fullname', $this->input->post('nama'));

        // Upload foto baru
        if (empty($_FILES['photo']['name'])) {
            // jika foto null, maka photo di database juga di set null
            if (empty($photo_lama)) {
                $data_user['photo'] = null;
                $this->session->set_userdata('photo', null);
            }
        } else {
            $photo = $this->_upload_photo($photo_lama, $upload_path);
            if ($photo !== false) {
                $data_user['photo'] = $photo;
                $this->session->set_userdata('photo', $photo);
            }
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
    private function check_unique_nidn($nidn, $id_user)
    {
        $this->db->where('nidn', $nidn);
        $this->db->where('id_dosen !=', $id_user);
        $query = $this->db->get('tbl_dosen');
        return $query->num_rows() == 0;
    }
    public function update_profil_dosen()
    {
        $id_user    = $this->input->post('id_user');
        $photo_lama = $this->input->post('photo_lama');
        $upload_path = FCPATH . 'uploads/photo/';
        $nidn       = $this->input->post('nidn');
        $nidn_lama  = $this->input->post('nidn_lama');
        // Cek keunikan NIDN
        if ($nidn != $nidn_lama) {
            if (!$this->check_unique_nidn($nidn, $id_user)) {
                $this->session->set_flashdata('danger', 'NIDN sudah digunakan oleh dosen lain. Silahkan gunakan NIDN yang berbeda.');
                redirect('admin/dashboard');
            }
        }
        if (!is_dir($upload_path)) mkdir($upload_path, 0777, true);

        $data_dosen = [
            'nidn'            => $nidn,
            'nama'            => $this->input->post('nama'),
            'bidang_keahlian' => $this->input->post('bidang_keahlian'),
            'jabatan'         => $this->input->post('jabatan'),
            'alamat'          => $this->input->post('alamat'),
            'kontak'          => $this->input->post('kontak')
        ];

        $data_user = ['fullname' => $this->input->post('nama')];
        $this->session->set_userdata('fullname', $this->input->post('nama'));

        // Upload foto baru
        if (empty($_FILES['photo']['name'])) {
            // jika foto null, maka photo di database juga di set null
            if (empty($photo_lama)) {
                $data_user['photo'] = null;
                $this->session->set_userdata('photo', null);
            }
        } else {
            $photo = $this->_upload_photo($photo_lama, $upload_path);
            if ($photo !== false) {
                $data_user['photo'] = $photo;
                $this->session->set_userdata('photo', $photo);
            }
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