# 🎓 Sistem Informasi Manajemen Tugas Akhir (SISTA)

Aplikasi berbasis web untuk mengelola seluruh proses Tugas Akhir (Skripsi) mahasiswa secara terintegrasi.  
Dibangun menggunakan **CodeIgniter 3**, **TailwindCSS**, dan **MySQL**.

---

## 🧩 Teknologi Utama

- **Backend** : PHP 7.4 (CodeIgniter 3)
- **Frontend** : TailwindCSS
- **Database** : MySQL / MariaDB
- **UI Components** : Bootstrap Icons, FontAwesome, Chart.js
- **Server Requirement** : Apache / Nginx, PHP ≥ 7.2, MySQL ≥ 5.7

---

## 👥 Role Pengguna

### 🛠️ 1. Admin

Kelola seluruh data dan konfigurasi sistem:

- Data Dosen
- Data Mahasiswa
- Data Pembimbing
- Penjadwalan Seminar
- Pengaturan Penguji
- Penilaian (Proposal, Hasil, Skripsi)
- Lihat Skripsi per Bab & Jurnal
- Bimbingan Online
- Kuota Pembimbing
- Daftar Judul Skripsi
- Statistik Dashboard & Grafik Nilai

---

### 👨‍🏫 2. Dosen

Fungsi untuk dosen pembimbing dan penguji:

- Login dan Kelola Biodata
- Menerima / Menolak Mahasiswa Bimbingan
- Bimbingan Online dengan Mahasiswa
- Melihat Jadwal Seminar
- Entry Nilai Seminar Proposal, Hasil, dan Komprehensif
- Melihat Daftar Mahasiswa Bimbingan

---

### 🎓 3. Mahasiswa

Fungsi untuk mahasiswa peserta skripsi:

- Login dan Lengkapi Biodata
- Mengajukan Judul Skripsi
- Memilih Pembimbing
- Melakukan Bimbingan Online
- Upload Skripsi per Bab
- Upload dan Lihat Jurnal
- Melihat Jadwal Seminar
- Melihat Nilai Akhir

---

## 🗂️ Struktur Database (Tabel Utama)

| Tabel                | Deskripsi                                             |
| -------------------- | ----------------------------------------------------- |
| `tbl_users`          | Data user sistem (admin, dosen, mahasiswa)            |
| `tbl_dosen`          | Data detail dosen                                     |
| `tbl_mahasiswa`      | Data detail mahasiswa                                 |
| `tbl_prodi`          | Daftar program studi                                  |
| `tbl_bidang`         | Bidang keahlian dosen                                 |
| `tbl_judul`          | Ajuan judul skripsi mahasiswa                         |
| `tbl_pembimbing`     | Relasi mahasiswa-dosen pembimbing                     |
| `tbl_seminar`        | Jadwal seminar proposal / hasil / komprehensif        |
| `tbl_nilai`          | Nilai per mahasiswa per dosen                         |
| `tbl_nilaidetail`    | Aspek penilaian detail (nilai per aspek)              |
| `tbl_tipe_penilaian` | Jenis penilaian (proposal, hasil, komprehensif)       |
| `tbl_jurnal`         | Upload jurnal mahasiswa                               |
| `tbl_skripsi`        | Upload file skripsi per bab                           |
| `tbl_bimbingan`      | Aktivitas bimbingan online antara mahasiswa dan dosen |
| `tbl_kuota`          | Kuota pembimbing tiap dosen                           |

---

## 🧮 Struktur Penilaian

### 📘 Seminar Proposal

| Aspek                      | Bobot | Rentang Nilai |
| -------------------------- | ----- | ------------- |
| Etika                      | 5%    | 0–100         |
| Penggunaan Bahasa          | 5%    | 0–100         |
| Sistematika Penulisan      | 10%   | 0–100         |
| Power Point                | 5%    | 0–100         |
| Kemampuan Penyajian Materi | 35%   | 0–100         |
| Metodologi Penelitian      | 30%   | 0–100         |
| Daftar Pustaka             | 5%    | 0–100         |

---

### 📗 Seminar Komprehensif

| Aspek                      | Bobot | Rentang Nilai                         |
| -------------------------- | ----- | ------------------------------------- |
| Etika                      | 5%    | 0–100                                 |
| Penggunaan Bahasa          | 5%    | 0–100                                 |
| Sistematika Penulisan      | 5%    | 0–100                                 |
| Materi Presentasi          | 5%    | 0–100                                 |
| Kemampuan Penyajian Materi | 5%    | 0–100                                 |
| Menjawab Pertanyaan        | 5%    | 0–100                                 |
| Penguasaan Hasil           | 20%   | 0–100                                 |
| Kesesuaian Hasil           | 30%   | 0–100                                 |
| Luaran Penelitian / Jurnal | 15%   | Submit (5), Review (10), Publish (15) |
| Daftar Pustaka             | 5%    | 0–100                                 |

---

## ⚙️ Fitur-Fitur Utama

### 🔐 Autentikasi

- Login multi-role (Admin, Dosen, Mahasiswa)
- Session management
- Middleware keamanan (cek role otomatis di setiap controller)

### 🧾 Penilaian

- Admin dapat **mengatur bobot & aspek penilaian** secara fleksibel (disimpan sebagai JSON)
- Dosen melakukan **entry nilai langsung** untuk setiap mahasiswa
- Mahasiswa hanya **melihat hasil akhir** dalam tampilan rapi & responsif
- Nilai otomatis dihitung berdasarkan bobot aspek

### 📊 Dashboard Admin

- Statistik jumlah pengguna
- Statistik rata-rata nilai seminar (Proposal, Hasil, Komprehensif)
- Motivasi harian acak
- Grafik interaktif menggunakan Chart.js

---

## 🧰 Instalasi dan Setup

1. **Clone Repository**
   ```bash
   git clone https://github.com/username/sista-ci3.git
   cd sista-ci3
   ```
