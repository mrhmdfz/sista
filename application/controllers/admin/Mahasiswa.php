<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mahasiswa extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Prodi_model');
        $this->load->model('Users_model');
        $this->load->model('Judul_model');
        $this->load->model('Mahasiswa_model');
        $this->load->model('Konsentrasi_model');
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
        $data = Config('Mahasiswa');
        $id_user = $this->session->userdata('id');
        $admin = $this->db->get_where('tbl_users', ['id_user' => $id_user])->row_array();
        if (!empty($admin['prodi'])) {
            // Filter mahasiswa berdasarkan prodi admin
            $data['mahasiswa'] = $this->Mahasiswa_model->getByProdi($admin['prodi']);
        } else {
            // Superadmin bisa lihat semua
            $data['mahasiswa'] = $this->Mahasiswa_model->getAll();
        }
        $this->template->load('admin/layout/template', 'admin/data/mahasiswa/list', $data);
    }

    public function add()
    {
        $data = Config('Data Mahasiswa');
        $id_user = $this->session->userdata('id');
        $admin = $this->db->get_where('tbl_users', ['id_user' => $id_user])->row_array();
        if (!empty($admin['prodi'])) {
            $data['prodi'] = $this->Prodi_model->getByNama($admin['prodi']);
            $data['konsentrasi'] = $this->Konsentrasi_model->getByProdi($admin['prodi']);
        } else {
            $data['prodi'] = $this->Prodi_model->getAll();
            $data['konsentrasi'] = $this->Konsentrasi_model->getAll();
        }
        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required|trim');
        $this->form_validation->set_rules('nim', 'NIM', 'required|trim|is_unique[tbl_mahasiswa.nim]', [
            'is_unique' => 'NIM sudah terdaftar!'
        ]);
        $this->form_validation->set_rules('tempat_lahir', 'Tempat Lahir', 'required|trim');
        $this->form_validation->set_rules('tanggal_lahir', 'Tanggal Lahir', 'required|trim');
        $this->form_validation->set_rules('jenis_kelamin', 'Jenis Kelamin', 'required|trim');
        $this->form_validation->set_rules('prodi', 'Program Studi', 'required|trim');
        $this->form_validation->set_rules('konsentrasi', 'Konsentrasi', 'required|trim');
        $this->form_validation->set_rules('alamat', 'Alamat', 'required|trim');
        $this->form_validation->set_rules('kontak', 'Kontak', 'required|trim');

        if ($this->form_validation->run() == false) {
            $this->template->load('admin/layout/template', 'admin/data/mahasiswa/add', $data);
        } else {
            $username = $this->input->post('nim');
            $password_default = password_hash($this->input->post('nim'), PASSWORD_DEFAULT);
            $fullname = $this->input->post('nama');
            // Buat akun user baru
            if ($this->Users_model->check_username_exists($username)) {
                $this->session->set_flashdata('danger', 'Username sudah terdaftar. Silahkan gunakan NIM lain.');
                redirect('admin/mahasiswa/add');
            }
            $user_data = [
                'fullname'   => $fullname,
                'username'   => $username,
                'password'   => $password_default,
                'role'       => 3, // 3 = Mahasiswa
                'status'     => 1, // aktif
                'photo'      => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            $this->Users_model->insert($user_data);
            $id_user = $this->db->insert_id();
            
            // Simpan data mahasiswa
            $mhs_data = [
                'id_user'       => $id_user,
                'nama'          => $this->input->post('nama'),
                'nim'           => $this->input->post('nim'),
                'tempat_lahir'  => $this->input->post('tempat_lahir'),
                'tanggal_lahir' => $this->input->post('tanggal_lahir'),
                'jenis_kelamin' => $this->input->post('jenis_kelamin'),
                'prodi'         => $this->input->post('prodi'),
                'konsentrasi'   => $this->input->post('konsentrasi'),
                'alamat'        => $this->input->post('alamat'),
                'kontak'        => $this->input->post('kontak')
            ];
            $this->Mahasiswa_model->insert($mhs_data);
            $this->session->set_flashdata('success', 'Data mahasiswa dan akun login berhasil ditambahkan!');
            redirect('admin/mahasiswa');
        }
    }

    public function detail($id)
    {
        $data = Config('Detail Mahasiswa');
        $this->db->select('m.*, u.photo');
        $this->db->from('tbl_mahasiswa m');
        $this->db->join('tbl_users u', 'u.id_user = m.id_user', 'left');
        $this->db->where('m.id_mahasiswa', $id);
        $data['mahasiswa'] = $this->db->get()->row_array();
        $this->template->load('admin/layout/template', 'admin/data/mahasiswa/detail', $data);
    }

    public function edit($id)
    {
        $data = Config('Edit Mahasiswa');
        $data['mahasiswa'] = $this->Mahasiswa_model->getById($id);
        $data['users'] = $this->Users_model->getAll();
        $id_user = $this->session->userdata('id');
        $admin = $this->db->get_where('tbl_users', ['id_user' => $id_user])->row_array();
        if (!empty($admin['prodi'])) {
            $data['prodi'] = $this->Prodi_model->getByNama($admin['prodi']);
            $data['konsentrasi'] = $this->Konsentrasi_model->getByProdi($admin['prodi']);
        } else {
            $data['prodi'] = $this->Prodi_model->getAll();
            $data['konsentrasi'] = $this->Konsentrasi_model->getAll();
        }
        $this->template->load('admin/layout/template', 'admin/data/mahasiswa/edit', $data);
    }

    public function check_nim_unique($nim)
    {
        $id_mahasiswa = $this->input->post('id_mahasiswa');
        $this->db->where('nim', $nim);
        $this->db->where('id_mahasiswa !=', $id_mahasiswa);
        $exists = $this->db->get('tbl_mahasiswa')->num_rows();

        if ($exists > 0) {
            $this->form_validation->set_message('check_nim_unique', 'NIM ini sudah digunakan oleh mahasiswa lain.');
            return FALSE;
        } else {
            return TRUE;
        }
    }

    public function update()
    {
        $id_mahasiswa = $this->input->post('id_mahasiswa');
        $data['prodi'] = $this->Prodi_model->getAll();
        $mahasiswa = $this->Mahasiswa_model->getById($id_mahasiswa);
        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required|trim');
        $this->form_validation->set_rules('nim', 'NIM', 'required|callback_check_nim_unique');
        $this->form_validation->set_rules('tempat_lahir', 'Tempat Lahir', 'required|trim');
        $this->form_validation->set_rules('tanggal_lahir', 'Tanggal Lahir', 'required|trim');
        $this->form_validation->set_rules('jenis_kelamin', 'Jenis Kelamin', 'required|trim');
        $this->form_validation->set_rules('prodi', 'Program Studi', 'required|trim');
        $this->form_validation->set_rules('alamat', 'Alamat', 'required|trim');
        $this->form_validation->set_rules('kontak', 'Kontak', 'required|trim');

        if ($this->form_validation->run() == false) {
            $this->edit($id_mahasiswa);
        } else {
            $update_mhs = [
                'nama'          => $this->input->post('nama'),
                'nim'           => $this->input->post('nim'),
                'tempat_lahir'  => $this->input->post('tempat_lahir'),
                'tanggal_lahir' => $this->input->post('tanggal_lahir'),
                'jenis_kelamin' => $this->input->post('jenis_kelamin'),
                'prodi'         => $this->input->post('prodi'),
                'konsentrasi'   => $this->input->post('konsentrasi'),
                'alamat'        => $this->input->post('alamat'),
                'kontak'        => $this->input->post('kontak')
            ];

            $this->Mahasiswa_model->update($update_mhs, $id_mahasiswa);

            if (!empty($mahasiswa['id_user'])) {
                $update_user = [
                    'fullname'   => $this->input->post('nama'),
                    'updated_at' => date('Y-m-d H:i:s')
                ];
                $this->db->where('id_user', $mahasiswa['id_user']);
                $this->db->update('tbl_users', $update_user);
            }

            $this->session->set_flashdata('success', 'Data mahasiswa berhasil diperbarui!');
            redirect('admin/mahasiswa');
        }
    }
    public function delete($id)
    {
        $mahasiswa = $this->Mahasiswa_model->getById($id);
        if (!empty($mahasiswa['id_user'])) {
            $this->db->delete('tbl_users', ['id_user' => $mahasiswa['id_user']]);
        }
        $this->Mahasiswa_model->delete($id);
        $this->session->set_flashdata('success', 'Data mahasiswa berhasil dihapus!');
        redirect('admin/mahasiswa');
    }
}