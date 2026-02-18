<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Auth_model');
    }
    
    public function index()
    {
        redirect('auth/login');
    }
    
    public function login()
    {
        if ($this->session->userdata('logged_in') == true) {
            $this->session->set_flashdata('info', 'Anda sudah login!');
            redirect('admin/dashboard');
        }
        
        $data = Config('Login');
        $this->form_validation->set_rules('username', 'Username', 'trim|required');
        $this->form_validation->set_rules('password', 'Password', 'trim|required');

        if ($this->form_validation->run() == false) {
            $this->load->view('login', $data);
        } else {

            $post = $this->input->post(null, true);
            
            if ($this->Auth_model->getByUsername($post['username'])->num_rows() > 0) {

                $user = $this->Auth_model->getByUsername($post['username'])->row_array();
                $status = $user['status'];
                if ($status != '1') {
                    $this->session->set_flashdata('danger', 'Akun kamu tidak aktif! Silahkan hubungi admin.');
                    redirect('auth/login');
                }
                if (!password_verify($post['password'], $user['password'])) {
                    $this->session->set_flashdata('danger', 'Password kamu invalid!');
                    redirect('auth/login');
                }
                $this->session->set_userdata([
                    'logged_in' => true,
                    'id' => $user['id_user'],
                    'username' => $user['username'],
                    'fullname' => $user['fullname'],
                    'role' => $user['role'],
                    'status' => $user['status'],
                    'prodi' => $user['prodi'],
                    'photo' => $user['photo']
                ]);
                
                redirect('admin/dashboard');
            } else {
                $this->session->set_flashdata('danger', 'User tidak tersedia! Silahkan hubungi admin.');
                redirect('auth/login');
            }
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        $this->session->set_flashdata('warning', 'Kamu sudah logout!');
        redirect('auth/login');
    }
    
}