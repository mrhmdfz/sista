<?php
defined('BASEPATH') or exit('No direct script access allowed');

class JudulGenerator extends CI_Controller
{
    private $api_key = 'AIzaSyCclQuTJEQE2ec0rUE3-ij6fi-6bb6Qr1E';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Mahasiswa_model');
        $this->load->library('session');
    }

    public function generate()
    {
        header('Content-Type: application/json');

        $user_id = $this->session->userdata('id');
        if (!$user_id) {
            echo json_encode(['error' => 'Sesi mahasiswa tidak ditemukan. Silakan login ulang.']);
            return;
        }

        $mahasiswa = $this->Mahasiswa_model->getByUserId($user_id);
        if (!$mahasiswa) {
            echo json_encode(['error' => 'Data mahasiswa tidak ditemukan.']);
            return;
        }

        $prompt = "Berikut adalah inspirasi untuk ide judul skripsi kamu:

        Buatkan 10 ide judul skripsi dengan gaya penulisan akademik khas Indonesia.
        Judul harus relevan dengan bidang Program Studi {$mahasiswa['prodi']} dan konsentrasi {$mahasiswa['konsentrasi']}.
        Gunakan bahasa Indonesia formal, dan setiap judul maksimal 15 kata.

        Gunakan pola penulisan sesuai bidangnya:
        - Untuk Teknik Informatika → fokus pada implementasi algoritma, AI, sistem informasi, analisis data, atau teknologi digital.
        - Untuk Teknik Sipil → fokus pada perencanaan struktur, manajemen proyek, material bangunan, atau analisis lingkungan konstruksi.
        - Untuk Teknologi Hasil Pertanian → fokus pada pengolahan hasil pertanian, inovasi teknologi pangan, efisiensi produksi, atau keberlanjutan agrikultur.
        - Untuk Kesejahteraan Sosial → fokus pada peningkatan layanan sosial, pemberdayaan masyarakat, kebijakan sosial, atau kesejahteraan keluarga.

        Contoh gaya penulisan judul:
        - Implementasi [metode/teknologi] untuk [tujuan penelitian]
        - Analisis [fenomena/sistem] menggunakan [pendekatan/metode]
        - Perancangan dan Implementasi [sistem/aplikasi/model] untuk [kasus tertentu]
        - Studi Pengaruh [variabel] terhadap [hasil/objek penelitian]
        - Strategi [topik] dalam [bidang/proses tertentu]

        Tampilkan hasilnya dalam format daftar bernomor tanpa penjelasan tambahan.";

        $result = $this->call_gemini($prompt);

        if (!$result) {
            echo json_encode(['error' => 'Tidak ada respons dari API']);
            return;
        }

        if (isset($result['error'])) {
            $msg = $result['error']['message'] ?? 'Terjadi kesalahan tidak diketahui.';
            echo json_encode(['error' => 'Gagal memproses permintaan ke AI: ' . $msg]);
            return;
        }

        $text = $result['candidates'][0]['content']['parts'][0]['text'] ?? '';
        if (trim($text) === '') {
            echo json_encode(['error' => 'AI tidak mengembalikan hasil.']);
            return;
        }

        echo json_encode(['result' => $text]);
    }

    private function call_gemini($prompt)
    {
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=' . $this->api_key;
        $data = ['contents' => [['parts' => [['text' => $prompt]]]]];

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_TIMEOUT => 20,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            curl_close($ch);
            return ['error' => ['message' => 'Koneksi gagal: ' . $error]];
        }

        curl_close($ch);

        // Tangani HTTP error code
        if ($httpCode >= 400) {
            return ['error' => ['message' => "HTTP Error {$httpCode} dari API Gemini."]];
        }

        return json_decode($response, true);
    }
}