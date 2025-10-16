<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kuotapembimbing extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Dosen_model');
        $this->load->model('Kuota_model');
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
        $data = Config('Atur Kuota');

        $data['dosen'] = $this->Dosen_model->getAll();

        foreach ($data['dosen'] as &$d) {
            $kuota = $this->Kuota_model->getByDosen($d['id_dosen']);
            $terpakai = $this->Pembimbing_model->countByDosen($d['id_dosen']);

            $d['kuota_total'] = $kuota ? $kuota['kuota_total'] : 0;
            $d['kuota_terpakai'] = $terpakai;
            $d['sisa_kuota'] = $d['kuota_total'] - $terpakai;
        }

        $this->template->load('admin/layout/template', 'admin/data/kuota/list', $data);
    }

    // Update kuota dosen
    public function update()
    {
        $id_dosen = $this->input->post('id_dosen');
        $kuota_total = $this->input->post('kuota_total');

        $existing = $this->Kuota_model->getByDosen($id_dosen);

        if ($existing) {
            $this->Kuota_model->update(['kuota_total' => $kuota_total], $existing['id_kuota']);
        } else {
            $insert = [
                'id_dosen' => $id_dosen,
                'kuota_total' => $kuota_total,
                'kuota_terpakai' => 0
            ];
            $this->Kuota_model->insert($insert);
        }

        $this->session->set_flashdata('success', 'Kuota pembimbing berhasil diperbarui!');
        redirect('admin/kuotapembimbing');
    }

    public function sync()
    {
        $dosen = $this->Dosen_model->getAll();
        foreach ($dosen as $d) {
            $terpakai = $this->Pembimbing_model->countByDosen($d['id_dosen']);
            $this->Kuota_model->updateByDosen($d['id_dosen'], ['kuota_terpakai' => $terpakai]);
        }
        $this->session->set_flashdata('success', 'Kuota terpakai berhasil disinkronkan!');
        redirect('admin/kuotapembimbing');
    }
}