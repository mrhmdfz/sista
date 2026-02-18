<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Users extends CI_Controller
{
    private $photo = null;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Users_model');
        $this->load->model('Prodi_model');
        if ($this->session->userdata('logged_in') != true) {
            $this->session->set_flashdata('danger', 'Silahkan login terlebih dahulu!');
            redirect('auth/login');
        }
    }

    public function upload_photo()
    {
        $config = [
            'upload_path' => './uploads/photo/',
            'allowed_types' => '*',
            'file_name' => 'profile_' . substr(md5(rand()), 0, 7),
            'overwrite' => true,
            'max_size' => 1024 * 5,
        ];
        $this->upload->initialize($config);
        if (empty($_FILES['photo']['name'])) {
            $this->photo = $this->input->post('photo_lama');
            return true;
        }
        if ($this->input->post('photo_lama') != null) {
            if (file_exists('uploads/photo/' . $this->input->post('photo_lama'))) {
                unlink('uploads/photo/' . $this->input->post('photo_lama'));
            }
        }
        if (!$this->upload->do_upload('photo')) {
            $this->form_validation->set_message('upload_photo', $this->upload->display_errors());
            return false;
        } else {
            $this->photo = $this->upload->data('file_name');
            return true;
        }
    }

    public function index()
    {
        if ($this->session->userdata('role') != "1") {
            redirect('admin/dashboard');
        }
        $data = Config('Pengguna');
        $data['users'] = $this->Users_model->getAll();
        $this->template->load('admin/layout/template', 'admin/data/users/list', $data);
    }

    public function add()
    {
        if ($this->session->userdata('role') != "1") {
            redirect('admin/dashboard');
        }
        $data = Config('Data Pengguna');
        $data['prodi'] = $this->Prodi_model->getAll();
        $this->form_validation->set_rules('fullname', 'Nama Lengkap', 'required|trim');
        $this->form_validation->set_rules('username', 'Username', 'required|trim|is_unique[tbl_users.username]', [
            'is_unique' => 'Username telah ada!',
        ]);
        $this->form_validation->set_rules('password', 'Password', 'required|trim');
        $this->form_validation->set_rules('role', 'Role', 'required|trim');
        $this->form_validation->set_rules('status', 'Status', 'required|trim');
        $this->form_validation->set_rules('photo', 'Foto Profil', 'callback_upload_photo');
        if ($this->form_validation->run() == false) {
            if ($this->photo != null) {
                if (file_exists('uploads/photo/' . $this->photo)) {
                    unlink('uploads/photo/' . $this->photo);
                }
            }
            $this->template->load('admin/layout/template', 'admin/data/users/add', $data);
        } else {
            if ($this->input->post('prodi') == '') {
                $prodi = null;
            } else {
                $prodi = $this->input->post('prodi');
            }
            $pass = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
            $data = [
                'fullname' => $this->input->post('fullname'),
                'username' => $this->input->post('username'),
                'role' => $this->input->post('role'),
                'status' => $this->input->post('status'),
                'prodi' => $prodi,
                'password' => $pass,
                'photo' => $this->photo,
            ];
            $this->Users_model->insert($data);
            $this->session->set_flashdata('success', 'Data berhasil ditambahkan!');
            redirect('admin/users');
        }
    }

    public function detail($id)
    {
        $data = Config('Profil');
        $data['users'] = $this->Users_model->getById($id);
        $data['prodi'] = $this->Prodi_model->getAll();
        $this->template->load('admin/layout/template', 'admin/data/users/detail', $data);
    }

    public function edit($id)
    {
        $data = Config('Data Pengguna');
        $data['users'] = $this->Users_model->getById($id);
        $data['prodi'] = $this->Prodi_model->getAll();
        $this->template->load('admin/layout/template', 'admin/data/users/edit', $data);
    }
    public function check_username_unique($username)
    {
        $id_user = $this->input->post('id_user');
        $this->db->where('username', $username);
        $this->db->where('id_user !=', $id_user);
        $exists = $this->db->get('tbl_users')->num_rows();

        if ($exists > 0) {
            $this->form_validation->set_message('check_username_unique', 'Username ini sudah digunakan oleh mahasiswa lain.');
            return FALSE;
        } else {
            return TRUE;
        }
    }
    public function update()
    {
        $data = Config('Data Pengguna');
        $id = $this->input->post('id_user');
        $this->form_validation->set_rules('fullname', 'Nama Lengkap', 'required|trim');
        $this->form_validation->set_rules('username', 'Username', 'required|callback_check_username_unique');
        $this->form_validation->set_rules('status', 'Status', 'required|trim');
        $this->form_validation->set_rules('photo', 'Foto Profil', 'callback_upload_photo');
        if ($this->form_validation->run() == false) {
            if ($this->photo != null) {
                if (file_exists('uploads/photo/' . $this->photo)) {
                    unlink('uploads/photo/' . $this->photo);
                }
            }
            $this->edit($id);
        } else {
            $password = $this->input->post('password');
            $password_old = $this->input->post('password_old');
            $password_new = $this->input->post('password_new');
            if ($password_new && $password_old != NULL) {
                if (password_verify($password_old,  $password)) {
                    $pass = password_hash($this->input->post('password_new'), PASSWORD_DEFAULT);
                    if ($this->input->post('photo_lama') == null && $this->photo == null) {
                        $this->photo = null;
                    }
                    if ($this->input->post('prodi') == '') {
                        $prodi = null;
                    } else {
                        $prodi = $this->input->post('prodi');
                    }
                    $data = [
                        'fullname' => $this->input->post('fullname'),
                        'username' => $this->input->post('username'),
                        'role' => $this->input->post('role'),
                        'status' => $this->input->post('status'),
                        'prodi' => $prodi,
                        'password' => $pass,
                        'photo' => $this->photo,
                    ];
                    $this->Users_model->update($data, $id);
                    if ($this->session->userdata('role') == "1") {
                        $this->session->set_flashdata('success', 'Data pengguna berhasil diubah!');
                        if($this->session->userdata('id') == $id){
                            $this->session->set_userdata([
                                'fullname' => $this->input->post('fullname'),
                                'photo' => $this->photo,
                            ]);
                        }
                        redirect('admin/users');
                    } else {
                        $this->session->set_flashdata('success', 'Profil berhasil diubah!');
                        redirect('admin/dashboard');
                    }
                } else {
                    $this->session->set_flashdata('danger', 'Password lama kamu salah!');
                    redirect('admin/users/edit/'.$id);
                }
            } else {
                    // jika foto lama itu null dan tidak diubah maka tetap akan null
                    if ($this->input->post('photo_lama') == null && $this->photo == null) {
                        $this->photo = null;
                    }
                    if ($this->input->post('prodi') == '') {
                        $prodi = null;
                    } else {
                        $prodi = $this->input->post('prodi');
                    }
                    $data = [
                        'fullname' => $this->input->post('fullname'),
                        'username' => $this->input->post('username'),
                        'role' => $this->input->post('role'),
                        'status' => $this->input->post('status'),
                        'prodi' => $prodi,
                        'photo' => $this->photo,
                    ];
                    $this->Users_model->update($data, $id);
                    if ($this->session->userdata('role') == "1") {
                        $this->session->set_flashdata('success', 'Data pengguna berhasil diubah!');
                        if($this->session->userdata('id') == $id){
                            $this->session->set_userdata([
                                'fullname' => $this->input->post('fullname'),
                                'photo' => $this->photo,
                            ]);
                        }
                        redirect('admin/users');
                    } else {
                        $this->session->set_flashdata('success', 'Profil berhasil diubah!');
                        redirect('admin/dashboard');
                    }
            }
        }
    }

    public function delete($id)
    {
        if ($this->session->userdata('role') != "1") {
            redirect('admin/dashboard');
        }
        if($this->session->userdata('id') != $id){
            $data = $this->Users_model->getById($id);
            $photo = $data['photo'];
            if (file_exists('uploads/photo/' . $photo)) {
                unlink('uploads/photo/' . $photo);
            }
            $this->Users_model->delete($id);
            $this->session->set_flashdata('success', 'Data pengguna berhasil dihapus!');
            redirect('admin/users');
        } else {
            $this->session->set_flashdata('danger', 'Silahkan hubungi superadmin!');
            redirect('admin/users');
        }

    }
}