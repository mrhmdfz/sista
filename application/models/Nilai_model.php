<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Nilai_model extends CI_Model
{
    private $your_table = 'tbl_nilai';
    private $your_table_id = 'id_nilai';

    public function __construct()
    {
        parent::__construct();
    }

    public function getAll()
    {
        return $this->db->get($this->your_table)->result_array();
    }

    public function insert($data)
    {
        $this->db->insert($this->your_table, $data);
    }

    public function update($data, $id)
    {
        $this->db->update($this->your_table, $data, [$this->your_table_id => $id]);
    }

    public function delete($id)
    {
        $this->db->delete($this->your_table, [$this->your_table_id => $id]);
    }

    public function getById($id)
    {
        return $this->db->get_where($this->your_table, [$this->your_table_id => $id])->row_array();
    }

    public function getRekapNilai()
    {
        return $this->db->query("
            SELECT 
                m.nim,
                m.nama,
                m.prodi,

                ROUND(COALESCE(MAX(CASE WHEN t.nama_tipe = 'Seminar Proposal' THEN n.total_nilai END), 0), 2) AS proposal,
                ROUND(COALESCE(MAX(CASE WHEN t.nama_tipe = 'Seminar Hasil' THEN n.total_nilai END), 0), 2) AS hasil,
                ROUND(COALESCE(MAX(CASE WHEN t.nama_tipe = 'Seminar Komprehensif' THEN n.total_nilai END), 0), 2) AS komprehensif,

                ROUND((
                    COALESCE(MAX(CASE WHEN t.nama_tipe = 'Seminar Proposal' THEN n.total_nilai END), 0)
                    + COALESCE(MAX(CASE WHEN t.nama_tipe = 'Seminar Hasil' THEN n.total_nilai END), 0)
                    + COALESCE(MAX(CASE WHEN t.nama_tipe = 'Seminar Komprehensif' THEN n.total_nilai END), 0)
                ) / 3, 2) AS rata_rata,

                CASE 
                    WHEN (
                        COALESCE(MAX(CASE WHEN t.nama_tipe = 'Seminar Proposal' THEN n.total_nilai END), 0)
                        + COALESCE(MAX(CASE WHEN t.nama_tipe = 'Seminar Hasil' THEN n.total_nilai END), 0)
                        + COALESCE(MAX(CASE WHEN t.nama_tipe = 'Seminar Komprehensif' THEN n.total_nilai END), 0)
                    ) / 3 >= 75 THEN 'Lulus'
                    ELSE 'Tidak Lulus'
                END AS status,

                'Gabungan Nilai Seminar' AS nama_tipe

            FROM tbl_nilai n
            JOIN tbl_mahasiswa m ON m.id_mahasiswa = n.id_mahasiswa
            LEFT JOIN tbl_tipe_penilaian t ON t.id_tipe = n.id_tipe
            GROUP BY m.id_mahasiswa
            HAVING proposal > 0 OR hasil > 0 OR komprehensif > 0
            ORDER BY m.nama ASC
        ")->result_array();
    }
    
    public function getByMahasiswa($id_mahasiswa)
    {
        $this->db->select('n.*, t.nama_tipe, d.nama as nama_dosen, d.id_dosen');
        $this->db->from('tbl_nilai n');
        $this->db->join('tbl_tipe_penilaian t', 't.id_tipe = n.id_tipe', 'left');
        $this->db->join('tbl_dosen d', 'd.id_dosen = n.id_dosen', 'left');
        $this->db->where('n.id_mahasiswa', $id_mahasiswa);
        $this->db->order_by('t.id_tipe', 'ASC');
        $rows = $this->db->get()->result_array();

        $grouped = [];
        foreach ($rows as $r) {
            $grouped[$r['id_tipe']]['tipe'] = $r['nama_tipe'];
            $grouped[$r['id_tipe']]['evaluators'][] = $r;
        }
        return $grouped;
    }

   public function getByMahasiswaAndTipe($id_mahasiswa, $id_tipe)
    {
        $nilai = $this->db
            ->select('n.id_nilai, n.id_dosen, d.nama AS nama_dosen, d.nidn, n.total_nilai, n.nilai_huruf, n.visible_to_student')
            ->from('tbl_nilai n')
            ->join('tbl_dosen d', 'd.id_dosen = n.id_dosen')
            ->where('n.id_mahasiswa', $id_mahasiswa)
            ->where('n.id_tipe', $id_tipe)
            ->get()->result_array();

        foreach ($nilai as &$n) {
            $n['aspek'] = $this->db
                ->select('a.nama_aspek, a.persentase, nd.nilai')
                ->from('tbl_nilai_detail nd')
                ->join('tbl_aspek_penilaian a', 'a.id_aspek = nd.id_aspek')
                ->where('nd.id_nilai', $n['id_nilai'])
                ->get()->result_array();
        }

        return $nilai;
    }

}