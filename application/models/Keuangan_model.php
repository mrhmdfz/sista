<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Keuangan_model extends CI_Model
{
    private $table = 'tbl_keuangan';
    private $config_table = 'tbl_konfigurasi_honor'; // tabel baru konfigurasi honor per jabatan

    public function getAll()
    {
        return $this->db->select('k.*, d.nama, d.nidn, d.jabatan')
                        ->from($this->table . ' k')
                        ->join('tbl_dosen d', 'd.id_dosen = k.id_dosen', 'left')
                        ->get()->result();
    }

    public function getById($id)
    {
        return $this->db->select('k.*, d.nama, d.nidn, d.jabatan')
                        ->from($this->table . ' k')
                        ->join('tbl_dosen d', 'd.id_dosen = k.id_dosen', 'left')
                        ->where('k.id_keuangan', $id)
                        ->get()->row();
    }

    // public function recalculate($id_keuangan, $total_bimbing, $total_uji_proposal, $total_uji_kompre)
    // {
    //     $keuangan = $this->getById($id_keuangan);
    //     $config = $this->db->get($this->config_table)->row_array();

    //     $jabatan_map = [
    //         'Profesor'       => $config['honor_profesor'] ?? 0,
    //         'Lektor Kepala'  => $config['honor_lektor_kepala'] ?? 0,
    //         'Lektor'         => $config['honor_lektor'] ?? 0,
    //         'Asisten Ahli'   => $config['honor_asisten_ahli'] ?? 0,
    //     ];

    //     $honor_bimbing      = $config['honor_bimbing'] ?? 0;
    //     $honor_uji_proposal = $config['honor_uji_proposal'] ?? 0;
    //     $honor_uji_kompre   = $config['honor_uji_kompre'] ?? 0;
    //     $honor_jabatan      = $jabatan_map[$keuangan->jabatan] ?? 0;

    //     $total_honor = ($total_bimbing * $honor_bimbing)
    //                 + ($total_uji_proposal * $honor_uji_proposal)
    //                 + ($total_uji_kompre * $honor_uji_kompre)
    //                 + $honor_jabatan;

    //     $this->db->where('id_keuangan', $id_keuangan)->update($this->table, [
    //         'total_bimbing' => $total_bimbing,
    //         'total_uji_proposal' => $total_uji_proposal,
    //         'total_uji_kompre' => $total_uji_kompre,
    //         'honor_bimbing' => $honor_bimbing,
    //         'honor_uji_proposal' => $honor_uji_proposal,
    //         'honor_uji_kompre' => $honor_uji_kompre,
    //         'honor_jabatan' => $honor_jabatan,
    //         'total_honor' => $total_honor,
    //         'updated_at' => date('Y-m-d H:i:s')
    //     ]);
    // }
    
    public function recalculate($id_keuangan, $total_bimbing, $total_uji_proposal, $total_uji_kompre)
    {
        $keuangan = $this->getById($id_keuangan);
        if (!$keuangan) return;

        // Ambil honor dari tabel per jabatan
        $honor = $this->db->get_where('tbl_honor_jabatan_peran', ['jabatan' => $keuangan->jabatan])->row();

        $honor_bimbing      = $honor->honor_bimbing ?? 0;
        $honor_uji_proposal = $honor->honor_uji_proposal ?? 0;
        $honor_uji_kompre   = $honor->honor_uji_kompre ?? 0;

        $total_honor = ($total_bimbing * $honor_bimbing)
                     + ($total_uji_proposal * $honor_uji_proposal)
                     + ($total_uji_kompre * $honor_uji_kompre);

        $this->db->where('id_keuangan', $id_keuangan)->update($this->table, [
            'total_bimbing'      => $total_bimbing,
            'total_uji_proposal' => $total_uji_proposal,
            'total_uji_kompre'   => $total_uji_kompre,
            'honor_bimbing'      => $honor_bimbing,
            'honor_uji_proposal' => $honor_uji_proposal,
            'honor_uji_kompre'   => $honor_uji_kompre,
            'total_honor'        => $total_honor,
            'updated_at'         => date('Y-m-d H:i:s')
        ]);
    }

    public function sync_dosen_keuangan()
    {
        // Ambil semua dosen yang aktif di kegiatan
        $dosen_list = $this->db->query("
            SELECT DISTINCT id_dosen FROM (
                SELECT id_dosen FROM tbl_pembimbing
                UNION
                SELECT id_pembimbing_utama AS id_dosen FROM tbl_seminar WHERE id_pembimbing_utama IS NOT NULL
                UNION
                SELECT id_pembimbing_pendamping AS id_dosen FROM tbl_seminar WHERE id_pembimbing_pendamping IS NOT NULL
                UNION
                SELECT id_penguji_utama AS id_dosen FROM tbl_seminar WHERE id_penguji_utama IS NOT NULL
                UNION
                SELECT id_penguji_pendamping AS id_dosen FROM tbl_seminar WHERE id_penguji_pendamping IS NOT NULL
            ) AS semua
        ")->result();

        foreach ($dosen_list as $d) {
            $id_dosen = $d->id_dosen;
            $dosen = $this->db->get_where('tbl_dosen', ['id_dosen' => $id_dosen])->row();
            if (!$dosen) continue;

            $honor = $this->db->get_where('tbl_honor_jabatan_peran', ['jabatan' => $dosen->jabatan])->row();

            $honor_bimbing      = $honor->honor_bimbing ?? 0;
            $honor_uji_proposal = $honor->honor_uji_proposal ?? 0;
            $honor_uji_kompre   = $honor->honor_uji_kompre ?? 0;

            // Hitung total kegiatan
            $total_bimbing = $this->db->where('id_dosen', $id_dosen)->count_all_results('tbl_pembimbing');

            $total_uji_proposal = $this->db->from('tbl_seminar')
                ->group_start()
                    ->where('id_pembimbing_utama', $id_dosen)
                    ->or_where('id_pembimbing_pendamping', $id_dosen)
                    ->or_where('id_penguji_utama', $id_dosen)
                    ->or_where('id_penguji_pendamping', $id_dosen)
                ->group_end()
                ->where('tipe', 'proposal')
                ->count_all_results();

            $total_uji_kompre = $this->db->from('tbl_seminar')
                ->group_start()
                    ->where('id_pembimbing_utama', $id_dosen)
                    ->or_where('id_pembimbing_pendamping', $id_dosen)
                    ->or_where('id_penguji_utama', $id_dosen)
                    ->or_where('id_penguji_pendamping', $id_dosen)
                ->group_end()
                ->where('tipe', 'komprehensif')
                ->count_all_results();

            $total_honor = ($total_bimbing * $honor_bimbing)
                        + ($total_uji_proposal * $honor_uji_proposal)
                        + ($total_uji_kompre * $honor_uji_kompre);

            $data = [
                'id_dosen'            => $id_dosen,
                'id_honor_jabatan_peran' => $honor->id ?? null,
                'total_bimbing'       => $total_bimbing,
                'total_uji_proposal'  => $total_uji_proposal,
                'total_uji_kompre'    => $total_uji_kompre,
                'honor_bimbing'       => $honor_bimbing,
                'honor_uji_proposal'  => $honor_uji_proposal,
                'honor_uji_kompre'    => $honor_uji_kompre,
                'total_honor'         => $total_honor,
                'updated_at'          => date('Y-m-d H:i:s')
            ];

            $exist = $this->db->get_where($this->table, ['id_dosen' => $id_dosen])->row();
            if ($exist) {
                $this->db->where('id_dosen', $id_dosen)->update($this->table, $data);
            } else {
                $this->db->insert($this->table, $data);
            }
        }
    }
    
    public function update($id, $data)
    {
        $this->db->where('id_keuangan', $id);
        return $this->db->update($this->table, $data);
    }

    // public function sync_dosen_keuangan()
    // {
    //     // Ambil semua dosen yang pernah jadi pembimbing atau penguji
    //     $dosen_list = $this->db->query("
    //         SELECT DISTINCT id_dosen FROM (
    //             SELECT id_dosen FROM tbl_pembimbing
    //             UNION
    //             SELECT id_pembimbing_utama AS id_dosen FROM tbl_seminar WHERE id_pembimbing_utama IS NOT NULL
    //             UNION
    //             SELECT id_pembimbing_pendamping AS id_dosen FROM tbl_seminar WHERE id_pembimbing_pendamping IS NOT NULL
    //             UNION
    //             SELECT id_penguji_utama AS id_dosen FROM tbl_seminar WHERE id_penguji_utama IS NOT NULL
    //             UNION
    //             SELECT id_penguji_pendamping AS id_dosen FROM tbl_seminar WHERE id_penguji_pendamping IS NOT NULL
    //         ) AS semua
    //     ")->result();

    //     // Ambil semua konfigurasi honor per jabatan
    //     $konfigurasi = $this->db->get('tbl_honor_jabatan_peran')->result_array();
    //     $honor_map = [];
    //     foreach ($konfigurasi as $row) {
    //         $honor_map[$row['jabatan']] = [
    //             'bimbing' => $row['honor_bimbing'],
    //             'proposal' => $row['honor_uji_proposal'],
    //             'kompre' => $row['honor_uji_kompre']
    //         ];
    //     }

    //     foreach ($dosen_list as $d) {
    //         $id_dosen = $d->id_dosen;

    //         // Ambil data dosen dan jabatannya
    //         $dosen = $this->db->get_where('tbl_dosen', ['id_dosen' => $id_dosen])->row();
    //         if (!$dosen) continue;

    //         $jabatan = $dosen->jabatan ?? 'Lektor';
    //         $honor_bimbing      = $honor_map[$jabatan]['bimbing'] ?? 0;
    //         $honor_uji_proposal = $honor_map[$jabatan]['proposal'] ?? 0;
    //         $honor_uji_kompre   = $honor_map[$jabatan]['kompre'] ?? 0;

    //         // Hitung total kegiatan dosen
    //         $total_bimbing = $this->db->where('id_dosen', $id_dosen)->count_all_results('tbl_pembimbing');

    //         $total_uji_proposal = $this->db->from('tbl_seminar')
    //             ->group_start()
    //                 ->where('id_pembimbing_utama', $id_dosen)
    //                 ->or_where('id_pembimbing_pendamping', $id_dosen)
    //                 ->or_where('id_penguji_utama', $id_dosen)
    //                 ->or_where('id_penguji_pendamping', $id_dosen)
    //             ->group_end()
    //             ->where('tipe', 'proposal')
    //             ->count_all_results();

    //         $total_uji_kompre = $this->db->from('tbl_seminar')
    //             ->group_start()
    //                 ->where('id_pembimbing_utama', $id_dosen)
    //                 ->or_where('id_pembimbing_pendamping', $id_dosen)
    //                 ->or_where('id_penguji_utama', $id_dosen)
    //                 ->or_where('id_penguji_pendamping', $id_dosen)
    //             ->group_end()
    //             ->where('tipe', 'komprehensif')
    //             ->count_all_results();

    //         // Hitung total honor
    //         $total_honor = ($total_bimbing * $honor_bimbing)
    //                     + ($total_uji_proposal * $honor_uji_proposal)
    //                     + ($total_uji_kompre * $honor_uji_kompre);

    //         // Simpan/update ke tbl_keuangan
    //         $data = [
    //             'id_dosen' => $id_dosen,
    //             'total_bimbing' => $total_bimbing,
    //             'total_uji_proposal' => $total_uji_proposal,
    //             'total_uji_kompre' => $total_uji_kompre,
    //             'honor_bimbing' => $honor_bimbing,
    //             'honor_uji_proposal' => $honor_uji_proposal,
    //             'honor_uji_kompre' => $honor_uji_kompre,
    //             'total_honor' => $total_honor,
    //             'updated_at' => date('Y-m-d H:i:s')
    //         ];

    //         $exist = $this->db->get_where($this->table, ['id_dosen' => $id_dosen])->row();
    //         if ($exist) {
    //             $this->db->where('id_dosen', $id_dosen)->update($this->table, $data);
    //         } else {
    //             $this->db->insert($this->table, $data);
    //         }
    //     }
    // }

    public function getByDosenProposal($id_dosen)
    {
        return $this->db->select('k.*, d.nama, d.nidn, d.jabatan, k.total_uji_proposal as total_uji, k.honor_uji_proposal as honor_uji')
                        ->from($this->table . ' k')
                        ->join('tbl_dosen d', 'd.id_dosen = k.id_dosen', 'left')
                        ->where('k.id_dosen', $id_dosen)
                        ->get()->row();
    }

    public function getByDosenKompre($id_dosen)
    {
        return $this->db->select('k.*, d.nama, d.nidn, d.jabatan, k.total_uji_kompre as total_uji, k.honor_uji_kompre as honor_uji')
                        ->from($this->table . ' k')
                        ->join('tbl_dosen d', 'd.id_dosen = k.id_dosen', 'left')
                        ->where('k.id_dosen', $id_dosen)
                        ->get()->row();
    }
}