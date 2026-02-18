<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Keuangan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Keuangan_model');
        $this->load->model('Dosen_model');

        if ($this->session->userdata('logged_in') != true) {
            $this->session->set_flashdata('danger', 'Silakan login terlebih dahulu!');
            redirect('auth/login');
        }

        if ($this->session->userdata('role') != 1 && strtolower($this->session->userdata('username')) == "bendahara") {
            redirect('admin/dashboard');
        }
    }

    public function index()
    {
        $data = Config('Keuangan');
        $data['keuangan'] = $this->Keuangan_model->getAll();
        $this->template->load('admin/layout/template', 'admin/data/keuangan/list', $data);
    }

    public function sync()
    {
        $this->Keuangan_model->sync_dosen_keuangan();
        echo json_encode(['status' => 'success']);
    }

    public function add()
    {
        $data = Config('Tambah Honor');
        $data['dosen'] = $this->db->select('id_dosen, nama, jabatan, tipe_pembimbing')
                                  ->from('tbl_dosen')
                                  ->order_by('nama', 'ASC')
                                  ->get()->result();
        $this->template->load('admin/layout/template', 'admin/data/keuangan/add', $data);
    }

    public function store()
    {
        $id_dosen = $this->input->post('id_dosen');
        $dosen = $this->db->get_where('tbl_dosen', ['id_dosen' => $id_dosen])->row();

        if (!$dosen) {
            $this->session->set_flashdata('danger', 'Dosen tidak ditemukan.');
            redirect('admin/keuangan/add');
        }

        // Cegah duplikat
        if ($this->db->get_where('tbl_keuangan', ['id_dosen' => $id_dosen])->num_rows() > 0) {
            $this->session->set_flashdata('danger', 'Data keuangan untuk dosen tersebut sudah ada.');
            redirect('admin/keuangan/add');
        }

        // Ambil honor dari tabel honor_jabatan_peran
        $honor = $this->db->get_where('tbl_honor_jabatan_peran', ['jabatan' => $dosen->jabatan])->row();
        if (!$honor) {
            $this->session->set_flashdata('danger', 'Honor untuk jabatan ' . $dosen->jabatan . ' belum diatur.');
            redirect('admin/keuangan/add');
        }

        $data_keuangan = [
            'id_dosen'            => $id_dosen,
            'id_honor_jabatan_peran' => $honor->id,
            'total_bimbing'       => 0,
            'total_uji_proposal'  => 0,
            'total_uji_kompre'    => 0,
            'honor_bimbing'       => $honor->honor_bimbing,
            'honor_uji_proposal'  => $honor->honor_uji_proposal,
            'honor_uji_kompre'    => $honor->honor_uji_kompre,
            'total_honor'         => 0,
            'updated_at'          => date('Y-m-d H:i:s')
        ];

        $this->db->insert('tbl_keuangan', $data_keuangan);

        $this->session->set_flashdata('success', 'Data keuangan dosen berhasil ditambahkan.');
        redirect('admin/keuangan');
    }

    public function edit($id)
    {
        $data = Config('Ubah Honor');
        $data['row'] = $this->Keuangan_model->getById($id);
        $this->template->load('admin/layout/template', 'admin/data/keuangan/edit', $data);
    }

    public function update($id_keuangan)
    {
        $total_bimbing      = $this->input->post('total_bimbing');
        $total_uji_proposal = $this->input->post('total_uji_proposal');
        $total_uji_kompre   = $this->input->post('total_uji_kompre');

        $this->Keuangan_model->recalculate($id_keuangan, $total_bimbing, $total_uji_proposal, $total_uji_kompre);

        // Update waktu di tabel relasi
        $this->db->update(
            'tbl_honor_jabatan_peran',
            ['updated_at' => date('Y-m-d H:i:s')],
            ['id' => $id_keuangan]
        );

        $this->session->set_flashdata('success', 'Data keuangan dosen berhasil diperbarui.');
        redirect('admin/keuangan');
    }

    public function detail($id_keuangan)
    {
        $data = Config('Detail Honor');
        $data['keuangan'] = $this->Keuangan_model->getById($id_keuangan);
        $this->template->load('admin/layout/template', 'admin/data/keuangan/detail', $data);
    }

    public function cetak_proposal($id_dosen)
    {
        $this->load->library('dompdf_gen');
        $this->load->model('Keuangan_model');

        $data['keuangan'] = $this->Keuangan_model->getByDosenProposal($id_dosen);

        $html = $this->load->view('admin/data/keuangan/pdf_proposal', $data, true);
        $this->dompdf_gen->dompdf->loadHtml($html);
        $this->dompdf_gen->dompdf->setPaper('A4', 'portrait');
        $this->dompdf_gen->dompdf->render();
        $this->dompdf_gen->dompdf->stream("rekap_honor_proposal.pdf", ["Attachment" => false]);
    }

    public function cetak_kompre($id_dosen)
    {
        $this->load->library('dompdf_gen');
        $this->load->model('Keuangan_model');

        $data['keuangan'] = $this->Keuangan_model->getByDosenKompre($id_dosen);

        $html = $this->load->view('admin/data/keuangan/pdf_kompre', $data, true);
        $this->dompdf_gen->dompdf->loadHtml($html);
        $this->dompdf_gen->dompdf->setPaper('A4', 'portrait');
        $this->dompdf_gen->dompdf->render();
        $this->dompdf_gen->dompdf->stream("rekap_honor_kompre.pdf", ["Attachment" => false]);
    }

    public function delete($id)
    {
        $this->db->delete('tbl_honor_jabatan_peran', ['id' => $id]);
        $this->db->delete('tbl_keuangan', ['id_keuangan' => $id]);

        $this->session->set_flashdata('success', 'Data keuangan berhasil dihapus.');
        redirect('admin/keuangan');
    }
}