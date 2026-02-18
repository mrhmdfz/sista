<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Seminar extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(['Seminar_model', 'Mahasiswa_model', 'Dosen_model']);
        if ($this->session->userdata('logged_in') != true || $this->session->userdata('role') != "1") {
            redirect('auth/login');
        }
    }

    public function index()
    {
        $data = Config('Jadwal Seminar');
        
        // Ambil info admin login
        $id_user = $this->session->userdata('id');
        $user = $this->db->get_where('tbl_users', ['id_user' => $id_user])->row_array();

        // Filter data seminar sesuai prodi
        if (!empty($user['prodi'])) {
        // Admin Prodi
        $seminar = $this->Seminar_model->getAllJoinByProdi($user['prodi']);
        $data['mahasiswa'] = $this->Mahasiswa_model->getMahasiswaSudahAjukanJudulByProdi($user['prodi']);
        $data['dosen'] = $this->Dosen_model->getAllByProdi($user['prodi']);
        } else {
            // Superadmin
            $seminar = $this->Seminar_model->getAllJoin();
            $data['mahasiswa'] = $this->Mahasiswa_model->getMahasiswaSudahAjukanJudul();
            $data['dosen'] = $this->Dosen_model->getAll();
        }

        // Pisahkan berdasarkan tipe
        $data['proposal'] = array_filter($seminar, function($s) {
            return $s['tipe'] === 'proposal';
        });

        $data['hasil'] = array_filter($seminar, function($s) {
            return $s['tipe'] === 'hasil';
        });

        $data['komprehensif'] = array_filter($seminar, function($s) {
            return $s['tipe'] === 'komprehensif';
        });

        $this->template->load('admin/layout/template', 'admin/data/seminar/index', $data);
    }

    public function getPembimbing($id_mahasiswa)
    {
        $pembimbing = $this->Mahasiswa_model->getPembimbingByMahasiswa($id_mahasiswa);
        echo json_encode($pembimbing);
    }

    public function getDosenPenguji($id_mahasiswa)
    {
        // ambil prodi mahasiswa
        $mahasiswa = $this->db->select('prodi')
            ->get_where('tbl_mahasiswa', ['id_user' => $id_mahasiswa])
            ->row_array();
        $prodi = $mahasiswa ? $mahasiswa['prodi'] : null;

        // ambil semua id dosen pembimbing mahasiswa ini (pakai id_mahasiswa, bukan id_user)
        $pembimbing_ids = $this->db->select('id_dosen')
            ->from('tbl_pembimbing')
            ->where('id_mahasiswa', $id_mahasiswa)
            ->where('status', 'Disetujui')
            ->get()
            ->result_array();

        $exclude_ids = array_column($pembimbing_ids, 'id_dosen');

        // ambil dosen dari prodi yang sama, kecuali pembimbing
        $this->db->select('id_dosen, nama, tipe_pembimbing, prodi');
        $this->db->from('tbl_dosen');
        if ($prodi) {
            $this->db->where('prodi', $prodi);
        }
        if (!empty($exclude_ids)) {
            $this->db->where_not_in('id_dosen', $exclude_ids);
        }
        $this->db->order_by('nama', 'ASC');
        $dosen = $this->db->get()->result_array();

        echo json_encode($dosen);
    }

    public function detail($id_seminar)
    {
        $data = Config('Detail Jadwal Seminar');
        $data['seminar'] = $this->Seminar_model->getById($id_seminar);

        if (!$data['seminar']) {
            $this->session->set_flashdata('danger', 'Data seminar tidak ditemukan!');
            redirect('admin/seminar');
        }

        $this->template->load('admin/layout/template', 'admin/data/seminar/detail', $data);
    }

    public function save()
    {
        $post = $this->input->post();

        $data = [
            'id_mahasiswa' => $post['id_mahasiswa'],
            'tipe' => $post['tipe'],
            'id_pembimbing_utama' => $post['id_pembimbing_utama'],
            'id_pembimbing_pendamping' => $post['id_pembimbing_pendamping'],
            'id_penguji_utama' => $post['id_penguji_utama'],
            'id_penguji_pendamping' => $post['id_penguji_pendamping'],
            'tanggal' => $post['tanggal'],
            'waktu' => $post['waktu'],
            'ruang' => $post['ruang']
        ];

        // ✅ Cegah dosen dobel di posisi berbeda
        $ids = array_filter([
            $post['id_pembimbing_utama'],
            $post['id_pembimbing_pendamping'],
            $post['id_penguji_utama'],
            $post['id_penguji_pendamping']
        ]);

        if (count($ids) !== count(array_unique($ids))) {
            $this->session->set_flashdata('danger', 'Dosen tidak boleh sama pada posisi berbeda!');
            redirect('admin/seminar');
            return;
        }
        
        $cek_judul = $this->db->get_where('tbl_judul', [
            'id_mahasiswa' => $post['id_mahasiswa'],
            'status' => 'Diterima'
        ])->num_rows();

        if ($cek_judul == 0) {
            $this->session->set_flashdata('danger', 'Mahasiswa ini belum memiliki judul yang diterima!');
            redirect('admin/seminar');
            return;
        }

        // ✅ Cek bentrok jadwal (tanggal + waktu + ruang sama)
        $this->db->where([
            'tanggal' => $post['tanggal'],
            'waktu' => $post['waktu'],
            'ruang' => $post['ruang']
        ]);
        if (!empty($post['id_seminar'])) {
            $this->db->where('id_seminar !=', $post['id_seminar']);
        }
        if ($this->db->get('tbl_seminar')->num_rows() > 0) {
            $this->session->set_flashdata('danger', 'Jadwal bentrok! Ruangan ini sudah dipakai pada waktu tersebut.');
            redirect('admin/seminar');
            return;
        }

        // ✅ Cegah mahasiswa punya seminar dobel tipe sama (hanya jika tambah baru)
        if (empty($post['id_seminar'])) {
            $exists = $this->db->where('id_mahasiswa', $post['id_mahasiswa'])
                ->where('tipe', $post['tipe'])
                ->get('tbl_seminar')
                ->num_rows();

            if ($exists > 0) {
                $this->session->set_flashdata('danger', 'Mahasiswa ini sudah memiliki jadwal seminar tipe yang sama!');
                redirect('admin/seminar');
                return;
            }
            $this->Seminar_model->insert($data);
            $this->session->set_flashdata('success', 'Jadwal seminar berhasil ditambahkan!');
        } else {
            $this->Seminar_model->update($data, $post['id_seminar']);
            $this->session->set_flashdata('success', 'Jadwal seminar berhasil diperbarui!');
        }

        redirect('admin/seminar');
    }

    public function delete($id)
    {
        $this->Seminar_model->delete($id);
        $this->session->set_flashdata('success', 'Jadwal seminar berhasil dihapus.');
        redirect('admin/seminar');
    }

    public function export_pdf()
    {
        $this->load->library('Dompdf_gen');
        $tanggal = $this->input->get('tanggal');
        
        if (!empty($tanggal) && strpos($tanggal, '/') !== false) {
            [$d, $m, $y] = explode('/', $tanggal);
            $tanggal = "$y-$m-$d"; // jadi 2025-10-24
        }
        $seminar = $this->Seminar_model->getAllJoin();
        if (!empty($tanggal)) {
            $seminar = array_filter($seminar, function($s) use ($tanggal) {
                return $s['tanggal'] === $tanggal;
            });
        }
        if (empty($seminar)) {
            $this->session->set_flashdata(
                'danger',
                'Tidak ada jadwal seminar pada tanggal ' . tgl_indo($tanggal)
            );
            redirect('admin/seminar');
            return;
        }
        $data['proposal'] = array_filter($seminar, function($s) {
            return $s['tipe'] === 'proposal';
        });
        $data['hasil'] = array_filter($seminar, function($s) {
            return $s['tipe'] === 'hasil';
        });
        $data['komprehensif'] = array_filter($seminar, function($s) {
            return $s['tipe'] === 'komprehensif';
        });
        $data['title'] = "Jadwal Seminar Mahasiswa";
        if (!empty($seminar)) {
            $first = reset($seminar);
            $mahasiswa = $this->Mahasiswa_model->getByUserId($first['id_mahasiswa']);
            $data['prodi'] = $mahasiswa['prodi'];
            $data['kaprodi'] = get_kaprodi_from_mahasiswa($mahasiswa['id_mahasiswa']);
        }
        $html = $this->load->view('admin/data/seminar/export_pdf', $data, TRUE);

        $this->dompdf_gen->dompdf->setPaper('A4', 'portrait');
        $this->dompdf_gen->dompdf->loadHtml($html);
        $this->dompdf_gen->dompdf->render();
        $this->dompdf_gen->dompdf->stream("Jadwal_Seminar.pdf", ["Attachment" => false]);
    }
    
    public function export_rekap_pdf()
    {
        $this->load->library('Dompdf_gen');
        $this->load->model(['Seminar_model', 'Mahasiswa_model']);

        $tipe = $this->input->get('tipe');
        if (!$tipe) {
            $this->session->set_flashdata('danger', 'Silakan pilih tipe seminar terlebih dahulu.');
            redirect('admin/seminar');
            return;
        }

        // Ambil semua data seminar dari model
        $seminar = $this->Seminar_model->getAllJoin();

        // Filter sesuai tipe yang dipilih
        $rekap = array_filter($seminar, function ($s) use ($tipe) {
            return strtolower($s['tipe']) === strtolower($tipe);
        });

        // Jika data kosong → flashdata & redirect
        if (empty($rekap)) {
            $this->session->set_flashdata('danger', 'Tidak ada data seminar dengan tipe: Seminar ' . ucfirst($tipe));
            redirect('admin/seminar');
            return;
        }

        // Ambil data kaprodi dari mahasiswa pertama
        $first = reset($rekap);
        $mahasiswa = $this->Mahasiswa_model->getByUserId($first['id_mahasiswa']);

        $data['prodi'] = $mahasiswa['prodi'] ?? '-';
        $data['kaprodi'] = get_kaprodi_from_mahasiswa($mahasiswa['id_mahasiswa']);
        $data['rekap'] = $rekap;
        if ($tipe === 'komprehensif') {
            $data['tipe'] = 'Ujian Komprehensif';
        } else if ($tipe === 'hasil') {
            $data['tipe'] = 'Seminar Hasil';
        } else {
            $data['tipe'] = 'Seminar Proposal';
        }
        $data['title'] = 'Rekap Dosen Pembimbing & Penguji Seminar ' . ucfirst($tipe);

        // Render ke view PDF
        $html = $this->load->view('admin/data/seminar/rekap_pdf', $data, TRUE);

        // Generate PDF potrait A4
        $this->dompdf_gen->dompdf->setPaper('A4', 'portrait');
        $this->dompdf_gen->dompdf->loadHtml($html);
        $this->dompdf_gen->dompdf->render();
        $this->dompdf_gen->dompdf->stream("Rekap_Seminar_" . ucfirst($tipe) . ".pdf", ["Attachment" => false]);
    }

    public function absen_pdf($id_seminar)
    {
        // load lib
        $this->load->library('Dompdf_gen');

        // ambil seminar
        $seminar = $this->Seminar_model->getById($id_seminar);
        if (!$seminar) {
            show_error('Data seminar tidak ditemukan.');
        }

        // ambil mahasiswa
        $mahasiswa = $this->Mahasiswa_model->getByUserId($seminar['id_mahasiswa']);
        if (!$mahasiswa) {
            show_error('Data mahasiswa tidak ditemukan.');
        }

        // daftar kaprodi per prodi
        $kaprodi = get_kaprodi_from_mahasiswa($mahasiswa['id_mahasiswa']);

        // ambil dosen penguji (bisa null jika tidak ada)
        $d1 = $this->Dosen_model->getById($seminar['id_pembimbing_utama']);
        $d2 = $this->Dosen_model->getById($seminar['id_pembimbing_pendamping']);
        $d3 = $this->Dosen_model->getById($seminar['id_penguji_utama']);
        $d4 = $this->Dosen_model->getById($seminar['id_penguji_pendamping']);

        // bangun roles yang view harapkan (pastikan key ada)
        $roles = [
            'ketua_penguji' => [
                'nama' => $d1['nama'] ?? ($seminar['pembimbing_utama'] ?? '-'),
                'nidn' => $d1['nidn'] ?? '-',
                'jabatan' => 'Ketua Penguji'
            ],
            'sekretaris' => [
                'nama' => $d2['nama'] ?? ($seminar['pembimbing_pendamping'] ?? '-'),
                'nidn' => $d2['nidn'] ?? '-',
                'jabatan' => 'Sekretaris'
            ],
            'penguji1' => [
                'nama' => $d3['nama'] ?? ($seminar['penguji_utama'] ?? '-'),
                'nidn' => $d3['nidn'] ?? '-',
                'jabatan' => 'Penguji I'
            ],
            'penguji2' => [
                'nama' => $d4['nama'] ?? ($seminar['penguji_pendamping'] ?? '-'),
                'nidn' => $d4['nidn'] ?? '-',
                'jabatan' => 'Penguji II'
            ]
        ];

        // load logo file dengan pengecekan — hindari warning bila file tidak ada
        $logo_file = FCPATH . 'assets/img/default.png';
        $logo_base64 = '';
        if (file_exists($logo_file) && is_readable($logo_file)) {
            $contents = @file_get_contents($logo_file);
            if ($contents !== false) {
                $logo_base64 = base64_encode($contents);
            }
        }
        // kalau kosong, view akan menampilkan kop tanpa gambar

        // kota default (bisa diubah)
        $kota = 'Pagar Alam';

        // siapkan data untuk view — gunakan key yang view butuhkan
        $data = [
            'seminar'      => $seminar,
            'mahasiswa'    => $mahasiswa,
            'kaprodi'      => $kaprodi,
            'roles'        => $roles,
            'kota'         => $kota,
            'logo_base64'  => $logo_base64
        ];

        // render HTML dari view ke string (tidak echo)
        $html = $this->load->view('admin/data/seminar/absen_pdf', $data, true);

        // bersihkan buffer output jika ada (mencegah corrupt PDF)
        if (ob_get_length()) {
            @ob_end_clean();
        }

        // render PDF
        $this->dompdf_gen->dompdf->setPaper('A4', 'portrait');
        $this->dompdf_gen->dompdf->loadHtml($html);
        $this->dompdf_gen->dompdf->render();

        // kirim ke browser inline
        $this->dompdf_gen->dompdf->stream("Absen_Seminar_{$mahasiswa['nim']}.pdf", ["Attachment" => false]);
        // jangan echo apapun setelah ini
    }

}