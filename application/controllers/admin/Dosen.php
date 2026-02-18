<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dosen extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Dosen_model');
        $this->load->model('Prodi_model');
        $this->load->model('Kuota_model');
        $this->load->model('Users_model');
        $this->load->model('Bidang_model');
        $this->load->model('Pembimbing_model');
        if ($this->session->userdata('logged_in') != true) {
            $this->session->set_flashdata('danger', 'Silahkan login terlebih dahulu!');
            redirect('auth/login');
        }
        if ($this->session->userdata('role') != "1") {
            redirect('admin/dashboard');
        }
    }

    public function index()
    {
        $data = Config('Dosen');
        $data['dosen'] = $this->Dosen_model->getAll();
        $this->template->load('admin/layout/template', 'admin/data/dosen/list', $data);
    }

    public function add()
    {
        $data = Config('Data Dosen');
        $id_user = $this->session->userdata('id');
        $admin = $this->db->get_where('tbl_users', ['id_user' => $id_user])->row_array();

        if (!empty($admin['prodi'])) {
            // Kalau admin punya prodi, cuma ambil 1 prodi itu aja
            $data['prodi'] = $this->Prodi_model->getByNama($admin['prodi']);
        } else {
            // Kalau superadmin, ambil semua
            $data['prodi'] = $this->Prodi_model->getAll();
        }
        $data['data_bidang'] = $this->Bidang_model->getAll();

        // Validasi form input
        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required|trim');
        $this->form_validation->set_rules('nidn', 'NIDN', 'required|trim|callback_check_nidn_tipe_unique');
        $this->form_validation->set_rules('username', 'Username', 'required|trim|is_unique[tbl_users.username]', [
            'is_unique' => 'Username sudah digunakan, silakan pilih username lain!'
        ]);
        $this->form_validation->set_rules('password', 'Password', 'required|trim|min_length[5]');
        $this->form_validation->set_rules('jenis_kelamin', 'Jenis Kelamin', 'required|trim');
        $this->form_validation->set_rules('prodi', 'Program Studi', 'required|trim');
        $this->form_validation->set_rules('tipe_pembimbing', 'Tipe Pembimbing', 'required|trim');
        $this->form_validation->set_rules('bidang_keahlian', 'Bidang Keahlian', 'required|trim');
        $this->form_validation->set_rules('jabatan', 'Jabatan', 'required|trim');
        $this->form_validation->set_rules('alamat', 'Alamat', 'required|trim');
        $this->form_validation->set_rules('kontak', 'Kontak', 'required|trim');

        if ($this->form_validation->run() == false) {
            $this->template->load('admin/layout/template', 'admin/data/dosen/add', $data);
        } else {

            // Ambil input
            $username = $this->input->post('username');
            $password_plain = $this->input->post('password');
            $password_hash = password_hash($password_plain, PASSWORD_DEFAULT);
            $fullname = $this->input->post('nama');
            // Insert ke tabel users
            $user_data = [
                'fullname'   => $fullname,
                'username'   => $username,
                'password'   => $password_hash,
                'role'       => 2, // 2 = Dosen
                'status'     => 1,
                'photo'      => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $this->Users_model->insert($user_data);
            $id_user = $this->db->insert_id();

            // Bersihkan bidang keahlian (dipisahkan koma)
            $raw_tags = $this->input->post('bidang_keahlian', true);
            $tags = array_filter(array_map('trim', explode(',', $raw_tags)));
            $bidang_clean = implode(', ', $tags);

            // Insert ke tabel dosen
            $dosen_data = [
                'id_user'         => $id_user,
                'nama'            => $this->input->post('nama'),
                'nidn'            => $this->input->post('nidn'),
                'jenis_kelamin'   => $this->input->post('jenis_kelamin'),
                'prodi'           => $this->input->post('prodi'),
                'tipe_pembimbing' => $this->input->post('tipe_pembimbing'),
                'bidang_keahlian' => $bidang_clean,
                'jabatan'         => $this->input->post('jabatan'),
                'alamat'          => $this->input->post('alamat'),
                'kontak'          => $this->input->post('kontak')
            ];
            $this->Dosen_model->insert($dosen_data);
            $id_dosen = $this->db->insert_id();

            // Tambahkan kuota default
            $kuota_data = [
                'id_dosen'       => $id_dosen,
                'kuota_total'    => 5,
                'kuota_terpakai' => 0
            ];
            $this->Kuota_model->insert($kuota_data);

            $this->session->set_flashdata('success', 'Data dosen dan akun login berhasil ditambahkan!');
            redirect('admin/dosen');
        }
    }

    public function detail($id)
    {
        $data = Config('Detail Dosen');
        $this->db->select('d.*, u.photo');
        $this->db->from('tbl_dosen d');
        $this->db->join('tbl_users u', 'u.id_user = d.id_user', 'left');
        $this->db->where('d.id_dosen', $id);
        $data['dosen'] = $this->db->get()->row_array();
        $this->template->load('admin/layout/template', 'admin/data/dosen/detail', $data);
    }
    
    public function edit($id)
    {
        $data = Config('Data Dosen');
        $data['dosen'] = $this->Dosen_model->getById($id);
        $data['users'] = $this->Users_model->getAll();
        $data['prodi'] = $this->Prodi_model->getAll();
        $data['data_bidang'] = $this->Bidang_model->getAll();
        $this->template->load('admin/layout/template', 'admin/data/dosen/edit', $data);
    }
    
    public function check_nidn_tipe_unique()
    {
        $nidn = $this->input->post('nidn');
        $tipe = $this->input->post('tipe_pembimbing');

        $this->db->where('nidn', $nidn);
        $this->db->where('tipe_pembimbing', $tipe);
        $exists = $this->db->get('tbl_dosen')->num_rows();

        if ($exists > 0) {
            $this->form_validation->set_message('check_nidn_tipe_unique', 'NIDN dengan tipe pembimbing ini sudah terdaftar!');
            return FALSE;
        }
        return TRUE;
    }
    
    public function check_nidn_tipe_unique_edit()
    {
        $nidn = $this->input->post('nidn');
        $tipe = $this->input->post('tipe_pembimbing');
        $id_dosen = $this->input->post('id_dosen');

        $this->db->where('nidn', $nidn);
        $this->db->where('tipe_pembimbing', $tipe);
        $this->db->where('id_dosen !=', $id_dosen); // abaikan data yang sedang diedit
        $exists = $this->db->get('tbl_dosen')->num_rows();

        if ($exists > 0) {
            $this->form_validation->set_message(
                'check_nidn_tipe_unique_edit',
                'NIDN dengan tipe pembimbing ini sudah digunakan oleh dosen lain!'
            );
            return FALSE;
        }
        return TRUE;
    }

    public function update()
    {
        $data = Config('Data Dosen');
        $id_dosen = $this->input->post('id_dosen');

        // Ambil data dosen lama (untuk id_user)
        $dosen = $this->Dosen_model->getById($id_dosen);
        $data['prodi'] = $this->Prodi_model->getAll();
        $data['data_bidang'] = $this->Bidang_model->getAll();

        // Validasi form
        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required|trim');
        $this->form_validation->set_rules('nidn', 'NIDN', 'required|trim|callback_check_nidn_tipe_unique_edit');
        $this->form_validation->set_rules('jenis_kelamin', 'Jenis Kelamin', 'required|trim');
        $this->form_validation->set_rules('prodi', 'Program Studi', 'required|trim');
        $this->form_validation->set_rules('tipe_pembimbing', 'Tipe Pembimbing', 'required|trim');
        $this->form_validation->set_rules('jabatan', 'Jabatan', 'required|trim');
        $this->form_validation->set_rules('alamat', 'Alamat', 'required|trim');
        $this->form_validation->set_rules('kontak', 'Kontak', 'required|trim');

        if ($this->form_validation->run() == false) {
            $this->edit($id_dosen);
        } else {
            // Siapkan data update dosen
            $raw_tags = $this->input->post('bidang_keahlian', true);
            $tags = array_filter(array_map('trim', explode(',', $raw_tags)));
            $bidang_clean = implode(', ', $tags);

            $update_dosen = [
                'nama'            => $this->input->post('nama'),
                'nidn'            => $this->input->post('nidn'),
                'jenis_kelamin'   => $this->input->post('jenis_kelamin'),
                'prodi'           => $this->input->post('prodi'),
                'tipe_pembimbing' => $this->input->post('tipe_pembimbing'),
                'bidang_keahlian' => $bidang_clean,
                'jabatan'         => $this->input->post('jabatan'),
                'alamat'          => $this->input->post('alamat'),
                'kontak'          => $this->input->post('kontak')
            ];
            $this->Dosen_model->update($update_dosen, $id_dosen);

            // Jika dosen punya user terkait, update akun login juga
            if (!empty($dosen['id_user'])) {
                $username_input = trim($this->input->post('username'));
                $password_input = trim($this->input->post('password'));

                // Ambil data user lama
                $user = $this->db->get_where('tbl_users', ['id_user' => $dosen['id_user']])->row_array();

                // Update username jika berubah
                if (!empty($username_input) && $username_input != $user['username']) {
                    // Cek username sudah ada atau belum
                    $exists = $this->db->get_where('tbl_users', ['username' => $username_input])->num_rows();
                    if ($exists > 0) {
                        $this->session->set_flashdata('danger', 'Username sudah digunakan, silakan pilih username lain!');
                        redirect('admin/dosen/edit/' . $id_dosen);
                        return;
                    }

                    $this->db->set('username', $username_input);
                }

                // Update password jika diisi
                if (!empty($password_input)) {
                    $password_hash = password_hash($password_input, PASSWORD_DEFAULT);
                    $this->db->set('password', $password_hash);
                }

                // Update fullname & updated_at
                $this->db->set('fullname', $this->input->post('nama'));
                $this->db->set('updated_at', date('Y-m-d H:i:s'));
                $this->db->where('id_user', $dosen['id_user']);
                $this->db->update('tbl_users');
            }

            $this->session->set_flashdata('success', 'Data dosen berhasil diperbarui!');
            redirect('admin/dosen');
        }
    }

    public function delete($id)
    {
        $dosen = $this->Dosen_model->getById($id);
        if (!$dosen) {
            $this->session->set_flashdata('danger', 'Data dosen tidak ditemukan!');
            redirect('admin/dosen');
        }

        $jumlah_bimbingan = $this->Pembimbing_model->countByDosen($id);
        if ($jumlah_bimbingan > 0) {
            $this->session->set_flashdata('danger', 'Dosen ini masih memiliki mahasiswa bimbingan aktif! Hapus bimbingan terlebih dahulu.');
            redirect('admin/dosen');
        }

        // Hapus data kuota pembimbing terkait
        $this->Kuota_model->deleteByDosen($id);

        // Hapus akun user jika ada
        if (!empty($dosen['id_user'])) {
            $this->db->delete('tbl_users', ['id_user' => $dosen['id_user']]);
        }

        $this->Dosen_model->delete($id);
        $this->session->set_flashdata('success', 'Data dosen, akun login, dan kuota pembimbing berhasil dihapus!');
        redirect('admin/dosen');
    }

}