-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 16, 2025 at 03:11 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_sista`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_aspek_penilaian`
--

CREATE TABLE `tbl_aspek_penilaian` (
  `id_aspek` int(11) NOT NULL,
  `id_tipe` int(11) NOT NULL,
  `nama_aspek` varchar(100) NOT NULL,
  `persentase` decimal(5,2) NOT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_aspek_penilaian`
--

INSERT INTO `tbl_aspek_penilaian` (`id_aspek`, `id_tipe`, `nama_aspek`, `persentase`, `keterangan`) VALUES
(2, 1, 'Etika', '5.00', NULL),
(3, 1, 'Penggunaan Bahasa', '5.00', NULL),
(4, 1, 'Sistematika Penulisan', '10.00', NULL),
(5, 1, 'Powerpoint', '5.00', NULL),
(6, 1, 'Kemampuan penyajian materi dan menjawab pertanyaan', '35.00', NULL),
(7, 1, 'Metodologi Penelitian', '30.00', NULL),
(8, 1, 'Daftar Pustaka', '10.00', NULL),
(9, 2, 'Etika', '5.00', NULL),
(10, 2, 'Penggunaan Bahasa', '5.00', NULL),
(11, 2, 'Sistematika Penulisan', '10.00', NULL),
(12, 2, 'Powerpoint', '5.00', NULL),
(13, 2, 'Kemampuan penyajian materi dan menjawab pertanyaan', '35.00', NULL),
(14, 2, 'Metodologi Penelitian', '30.00', NULL),
(15, 2, 'Daftar Pustaka', '10.00', NULL),
(16, 4, 'Etika', '5.00', NULL),
(17, 4, 'Penggunaan Bahasa', '5.00', NULL),
(18, 4, 'Sistematika Penulisan', '5.00', NULL),
(19, 4, 'Materi Presentasi', '5.00', NULL),
(20, 4, 'Kemampuan Penyajian Materi', '5.00', NULL),
(21, 4, 'Menjawab Pertanyaan', '5.00', NULL),
(22, 4, 'Penguasaan Alat/Software', '20.00', NULL),
(23, 4, 'Kesesuaian Hasil Penelitian dan Rancangan', '30.00', NULL),
(24, 4, 'Luaran Penelitian Jurnal', '15.00', NULL),
(25, 4, 'Daftar Pustaka', '5.00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_bidang`
--

CREATE TABLE `tbl_bidang` (
  `id_bidang` int(11) NOT NULL,
  `bidang_keahlian` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_bidang`
--

INSERT INTO `tbl_bidang` (`id_bidang`, `bidang_keahlian`) VALUES
(1, 'Data Sains'),
(2, 'Deep Learning'),
(3, 'Networking'),
(4, 'IOT'),
(5, 'Multimedia'),
(6, 'Pemrograman Android'),
(7, 'Pemrograman Web'),
(8, 'Robotika'),
(9, 'Machine Learning'),
(10, 'SPK'),
(11, 'Sistem Pakar'),
(12, 'Air'),
(13, 'Tanah'),
(14, 'Teknologi Hasil Pertanian'),
(15, 'Kesejahteraan Sosial');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_bimbingan`
--

CREATE TABLE `tbl_bimbingan` (
  `id_bimbingan` int(11) NOT NULL,
  `id_dosen` int(11) NOT NULL,
  `id_mahasiswa` int(11) NOT NULL,
  `pengirim` varchar(25) NOT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `komentar` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_dosen`
--

CREATE TABLE `tbl_dosen` (
  `id_dosen` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `nama` varchar(50) NOT NULL,
  `nidn` varchar(20) NOT NULL,
  `jenis_kelamin` varchar(25) NOT NULL,
  `prodi` varchar(50) NOT NULL,
  `tipe_pembimbing` int(11) NOT NULL,
  `bidang_keahlian` text NOT NULL,
  `jabatan` varchar(50) NOT NULL,
  `alamat` text NOT NULL,
  `kontak` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_dosen`
--

INSERT INTO `tbl_dosen` (`id_dosen`, `id_user`, `nama`, `nidn`, `jenis_kelamin`, `prodi`, `tipe_pembimbing`, `bidang_keahlian`, `jabatan`, `alamat`, `kontak`) VALUES
(1, 2, 'Asminah, M.M, M.Kom', '1111111111', 'Perempuan', 'Teknik Informatika', 1, 'Data Sains, Pemrograman Web, Multimedia', 'Lektor', 'Pagar Alam', '081111111111'),
(2, 3, 'Ferry Putrawansyah, M.Pd', '2222222222', 'Laki-laki', 'Teknik Informatika', 1, 'Data Sains, Deep Learning, Multimedia, Pemrograman Web, Sistem Pakar, Machine Learning', 'Lektor', 'Pagar Alam', '082222222222'),
(3, 4, 'Desi Puspita, M. Kom', '3333333333', 'Laki-laki', 'Teknik Informatika', 1, 'Data Sains, Deep Learning, Machine Learning, Pemrograman Web', 'Lektor', 'Pagar Alam', '083333333333'),
(4, 5, 'Yogi Isro\' Mukti, M.Kom', '4444444444', 'Laki-laki', 'Teknik Informatika', 1, 'Deep Learning, Data Sains, Machine Learning, Pemrograman Web', 'Lektor', 'Pagar Alam', '084444444444'),
(5, 6, 'Dr. Yadi, M. Kom', '5555555555', 'Laki-laki', 'Teknik Informatika', 1, 'Deep Learning, Data Sains, Pemrograman Web, Sistem Pakar', 'Lektor', 'Pagar Alam', '085555555555'),
(6, 7, 'Siti Aminah, S.T, M.Kom', '6666666666', 'Perempuan', 'Teknik Informatika', 1, 'Data Sains, Networking, Deep Learning', 'Lektor', 'Pagar Alam', '086666666666'),
(7, 8, 'Dr. Efan, M.Kom', '7777777777', 'Laki-laki', 'Teknik Informatika', 1, 'Data Sains, Deep Learning, Pemrograman Web', 'Lektor', 'Pagar Alam', '087777777777'),
(8, 9, 'Dr. Efan, M.Kom', '7777777777', 'Laki-laki', 'Teknik Informatika', 2, 'Data Sains, Deep Learning, Machine Learning', 'Lektor', 'Pagar Alam', '087777777777'),
(9, 10, 'Dr. Idi Jangcik, M.Kom', '9999999999', 'Laki-laki', 'Teknik Informatika', 1, 'Data Sains', 'Lektor', 'Pagar Alam', '089999999999'),
(10, 11, 'Dr. Idi Jangcik, M.Kom', '9999999999', 'Laki-laki', 'Teknik Informatika', 2, 'Data Sains', 'Lektor', 'Pagar Alam', '089999999999'),
(11, 12, 'Alfis Arif, M.Kom', '1010101010', 'Laki-laki', 'Teknik Informatika', 1, 'Data Sains, Deep Learning, Pemrograman Web, Networking', 'Lektor', 'Pagar Alam', '081010101010'),
(12, 13, 'Alfis Arif, M.Kom', '1010101010', 'Laki-laki', 'Teknik Informatika', 2, 'Data Sains, Deep Learning, Pemrograman Web, Networking', 'Lektor', 'Pagar Alam', '081010101010'),
(13, 14, 'Dr. Sigit Candra Setya, S.T, M.Kom', '1212121212', 'Laki-laki', 'Teknik Informatika', 1, 'Data Sains, Deep Learning', 'Asisten Ahli', 'Pagar Alam', '081212121212'),
(14, 15, 'Dr. Sigit Candra Setya, S.T, M.Kom', '1212121212', 'Laki-laki', 'Teknik Informatika', 2, 'Data Sains, Deep Learning', 'Asisten Ahli', 'Pagar Alam', '081212121212'),
(15, 16, 'Asep Syaputra, M.Kom', '1313131313', 'Laki-laki', 'Teknik Informatika', 1, 'Data Sains, Multimedia, Networking, Sistem Pakar', 'Lektor', 'Pagar Alam', '081313131313'),
(16, 17, 'Asep Syaputra, M.Kom', '1313131313', 'Laki-laki', 'Teknik Informatika', 2, 'Data Sains, Multimedia, Networking, Sistem Pakar', 'Lektor', 'Pagar Alam', '081313131313'),
(17, 18, 'Sasmita, M.Kom', '1414141414', 'Perempuan', 'Teknik Informatika', 1, 'Data Sains, Pemrograman Web', 'Lektor', 'Pagar Alam', '081414141414'),
(18, 19, 'Sasmita, M.Kom', '1414141414', 'Perempuan', 'Teknik Informatika', 2, 'Data Sains, Pemrograman Web', 'Lektor', 'Pagar Alam', '081414141414'),
(19, 20, 'Iskandar Sulaini, M.M, S.Kom', '1515151515', 'Laki-laki', 'Teknik Informatika', 2, 'Pemrograman Web', 'Lektor', 'Pagar Alam', '081515151515'),
(20, 21, 'Fitria Rahmadayanti, M.Kom', '1616161616', 'Perempuan', 'Teknik Informatika', 2, 'Deep Learning, Data Sains, Pemrograman Web, Sistem Pakar, SPK', 'Lektor', 'Pagar Alam', '081616161616'),
(21, 22, 'Siti Muntari, M. Kom', '1717171717', 'Perempuan', 'Teknik Informatika', 2, 'Data Sains', 'Lektor', 'Pagar Alam', '081717171717'),
(22, 23, 'Debi Gusmaliza, M.Kom', '1818181818', 'Perempuan', 'Teknik Informatika', 2, 'Data Sains', 'Lektor', 'Pagar Alam', '081818181818'),
(23, 24, 'Inda Anggraini, M.Kom', '1919191919', 'Perempuan', 'Teknik Informatika', 2, 'Data Sains, Deep Learning, Pemrograman Web, Networking, Multimedia', 'Lektor', 'Pagar Alam', '081919191919'),
(24, 25, 'Febriansyah, M.Kom', '2020202020', 'Laki-laki', 'Teknik Informatika', 2, 'Data Sains, Deep Learning, Pemrograman Web, Machine Learning, Sistem Pakar', 'Lektor', 'Pagar Alam', '082020202020'),
(25, 26, 'Risnaini Masdalipa, M.M, M.Kom', '2121212121', 'Perempuan', 'Teknik Informatika', 2, 'Data Sains', 'Asisten Ahli', 'Pagar Alam', '082121212121'),
(26, 27, 'Riduan Syahri, M.Kom', '2323232323', 'Laki-laki', 'Teknik Informatika', 2, 'Pemrograman Web, Data Sains, Deep Learning, Machine Learning, Sistem Pakar, SPK', 'Asisten Ahli', 'Pagar Alam', '082323232323'),
(27, 28, 'Dedi Setiadi, M.Kom', '2424242424', 'Laki-laki', 'Teknik Informatika', 2, 'Data Sains, Networking, Deep Learning, Pemrograman Web', 'Asisten Ahli', 'Pagar Alam', '082424242424'),
(28, 29, 'Tri Susanti, M.Kom', '2525252525', 'Perempuan', 'Teknik Informatika', 2, 'Data Sains, Multimedia, Pemrograman Android', 'Asisten Ahli', 'Pagar Alam', '082525252525'),
(29, 30, 'Nurmaleni, M.Kom', '2626262626', 'Perempuan', 'Teknik Informatika', 2, 'Data Sains, Deep Learning', 'Asisten Ahli', 'Pagar Alam', '082626262626'),
(30, 31, 'Nanda S. Prawira, M.Kom', '2727272727', 'Laki-laki', 'Teknik Informatika', 2, 'Data Sains, Pemrograman Android, Multimedia, Pemrograman Web, Machine Learning', 'Asisten Ahli', 'Pagar Alam', '082727272727'),
(31, 32, 'Donny Oktavianus, M.Kom', '2828282828', 'Laki-laki', 'Teknik Informatika', 2, 'Data Sains', 'Asisten Ahli', 'Pagar Alam', '082828282828');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_judul`
--

CREATE TABLE `tbl_judul` (
  `id_judul` int(11) NOT NULL,
  `id_mahasiswa` int(11) NOT NULL,
  `judul` varchar(150) DEFAULT NULL,
  `prodi` varchar(25) NOT NULL,
  `konsentrasi` varchar(25) NOT NULL,
  `status` varchar(25) DEFAULT NULL,
  `acc_utama` varchar(25) DEFAULT NULL,
  `acc_pendamping` varchar(25) DEFAULT NULL,
  `acc_admin` varchar(25) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_judul`
--

INSERT INTO `tbl_judul` (`id_judul`, `id_mahasiswa`, `judul`, `prodi`, `konsentrasi`, `status`, `acc_utama`, `acc_pendamping`, `acc_admin`, `created_at`, `updated_at`) VALUES
(1, 33, 'Implementasi Algoritma CNN Untuk Prediksi Tingkat Kematangan Biji Kopi', 'Teknik Informatika', 'Data Sains', 'Diterima', 'Diterima', 'Diterima', 'Diterima', '2025-10-16 09:24:30', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_jurnal`
--

CREATE TABLE `tbl_jurnal` (
  `id_jurnal` int(11) NOT NULL,
  `id_mahasiswa` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `dokumen` varchar(255) NOT NULL,
  `catatan` text NOT NULL,
  `uploaded_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_kuota`
--

CREATE TABLE `tbl_kuota` (
  `id_kuota` int(11) NOT NULL,
  `id_dosen` int(11) NOT NULL,
  `kuota_total` int(11) NOT NULL,
  `kuota_terpakai` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_kuota`
--

INSERT INTO `tbl_kuota` (`id_kuota`, `id_dosen`, `kuota_total`, `kuota_terpakai`) VALUES
(1, 1, 7, 1),
(2, 2, 5, 0),
(3, 3, 9, 0),
(4, 4, 9, 0),
(5, 5, 9, 0),
(6, 6, 9, 0),
(7, 7, 4, 0),
(8, 8, 1, 1),
(9, 9, 2, 0),
(10, 10, 2, 0),
(11, 11, 3, 0),
(12, 12, 5, 0),
(13, 13, 4, 0),
(14, 14, 1, 0),
(15, 15, 2, 0),
(16, 16, 3, 0),
(17, 17, 4, 0),
(18, 18, 3, 0),
(19, 19, 4, 0),
(20, 20, 5, 0),
(21, 21, 6, 0),
(22, 22, 5, 0),
(23, 23, 5, 0),
(24, 24, 6, 0),
(25, 25, 4, 0),
(26, 26, 4, 0),
(27, 27, 4, 0),
(28, 28, 4, 0),
(29, 29, 2, 0),
(30, 30, 2, 0),
(31, 31, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_mahasiswa`
--

CREATE TABLE `tbl_mahasiswa` (
  `id_mahasiswa` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `nim` varchar(25) NOT NULL,
  `tempat_lahir` varchar(50) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` varchar(25) NOT NULL,
  `prodi` varchar(50) NOT NULL,
  `konsentrasi` varchar(25) NOT NULL,
  `alamat` text NOT NULL,
  `kontak` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_mahasiswa`
--

INSERT INTO `tbl_mahasiswa` (`id_mahasiswa`, `id_user`, `nama`, `nim`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `prodi`, `konsentrasi`, `alamat`, `kontak`) VALUES
(1, 33, 'Febi Riski Andriani', '21420061', 'Beringin Sakti', '2003-07-16', 'Perempuan', 'Teknik Informatika', 'Data Sains', 'Cawang Baru, RT.002, RW.001, Rebah Tinggi, Dempo Utara', '082375782250'),
(2, 34, 'Alse Munika', '2255202079', 'Pagar Alam', '2004-07-18', 'Perempuan', 'Teknik Informatika', 'Data Sains', 'Jl.Kolonel Nordien Pandji', '081278077352'),
(3, 35, 'Nopia Hendi Pranoto', '2255202060', 'Lawang Agung', '2002-10-06', 'Perempuan', 'Teknik Informatika', 'Data Sains', 'Desa Lawang Agung, Kecamatan Pasemah Air Keruh', '082234041932'),
(4, 36, 'Putri Aggriani', '2255202062', 'Gunung Megang', '2002-03-31', 'Perempuan', 'Teknik Informatika', 'Data Sains', 'Gunung Megang', '082278318658'),
(5, 37, 'Tespa Sari', '2255202033', 'Tinggi Hari', '2025-10-15', 'Perempuan', 'Teknik Informatika', 'Data Sains', 'Tinggi Hari No.16', '082177877728'),
(6, 38, 'Reza Oktavia Ramadhani', '2255202057', 'Lahat', '2004-10-23', 'Perempuan', 'Teknik Informatika', 'Data Sains', 'Tanjung Payang', '085809309949'),
(7, 39, 'Fitri Kurnia', '2255202076', 'Pagar Alam', '2003-12-02', 'Perempuan', 'Teknik Informatika', 'Data Sains', 'Sumber Jaya, RT/001 RW/001, Kelurahan/Candi Jaya, Kecamatan/Dempo Tengah', '085182921166'),
(8, 40, 'Nadya Syafitri', '2255202081', 'Pagar Alam', '2003-11-29', 'Perempuan', 'Teknik Informatika', 'Data Sains', 'Simpang Bacang', '082214286620'),
(9, 41, 'M Supran', '2255202065', 'Tebat Payang', '2025-10-15', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'Tebat Payang', '082282035779'),
(10, 42, 'Lizky Suprianto', '2255202053', 'Talang Tinggi', '2004-07-29', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'Talang Tinggi', '082376787487'),
(11, 43, 'Rendi Yustio', '2255202077', 'Pagar Alam', '2004-09-19', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'Tebat Baru Ilir RT04/RW03', '089526691041'),
(12, 44, 'Abdul Azis', '2255202080', 'Pengentaan', '2004-06-12', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'Pengentaan, Mulak Ulu', '083833385092'),
(13, 45, 'Lodi Agusta', '2255202078', 'Sukananti', '2001-08-28', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'Sukananti, Mulak Ulu', '088286598784'),
(14, 46, 'Raden Rahmat Arif Permana', '2255202085', 'Pagar Alam', '2002-09-19', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'Desa Aceh Kecamatan Pajar Bulan', '083854070242'),
(15, 47, 'Ahmad Karef Sholihin', '2255202082', 'Ds Tanjung Alam', '2001-06-21', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'DS.Tanjung Alam,  KEC.Tanjung Sakti Pumu', '082376003923'),
(16, 48, 'Bobi Agung Saputra', '2255202072', 'Gunung Karto', '2003-07-25', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'Gunung Karto', '082375828597'),
(17, 49, 'Vladitio', '2255202075', 'Lawang Agung Baru', '2002-08-05', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'Lawang Agung Baru', '083171422236'),
(18, 50, 'Rozi Ariadi', '2255202024', 'Sukananti', '2025-10-15', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'Sukananti', '82285645369'),
(19, 51, 'Ikbal Triwiranata', '2255202013', 'Gunung Raya', '2025-10-15', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'Gunung Raya', '85769018946'),
(20, 52, 'Syahdu Andres Pirnandes', '2255202025', 'Pagar Alam', '2025-10-15', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'Pagar Alam', '82180266276'),
(21, 53, 'M Bayu Pasora', '2255202007', 'Pagar Alam', '2025-10-15', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'Pagar Alam', '82285645334'),
(22, 54, 'Aljufri Revaldi', '2255202023', 'Lahat', '2025-10-15', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'Lahat', '85249520334'),
(23, 55, 'Yanda Kristiawan', '2255202003', 'Gedung Agung', '2025-10-15', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'Gedung Agung', '83164845640'),
(24, 56, 'Repaldo', '2255202008', 'Sukananti', '2025-10-15', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'Sukananti', '85382059471'),
(25, 57, 'Oba Rezki Ramadan', '2255202016', 'Batam', '2025-10-15', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'Batam', '85624127860'),
(26, 58, 'Jefry Prayoga', '2255202067', 'Pagar Alam', '2025-10-15', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'Pagar Alam', '895630804212'),
(27, 59, 'Dean Palika', '2255202063', 'Pagar Alam', '2025-10-15', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'Pagar Alam', '89520242866'),
(28, 60, 'Yohanes Riski Ramadhan', '2255202006', 'Tanjung Tebat', '2025-10-15', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'Tanjung Tebat', '82281486628'),
(29, 61, 'Arya Ramadhan', '2255202009', 'Lahat', '2025-10-15', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'Lahat', '83857803520'),
(30, 62, 'Abdul Rahman', '2255202026', 'Benua Raja', '2025-10-15', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'Benua Raja', '81272462307'),
(31, 63, 'Ayi Sania', '2255202035', 'Pagar Alam', '2025-10-15', 'Perempuan', 'Teknik Informatika', 'Data Sains', 'Pagar Alam', '85247765008'),
(32, 64, 'Lesi Adelia Zahwa', '2255202001', 'Pagar Alam', '2025-10-15', 'Perempuan', 'Teknik Informatika', 'Data Sains', 'Pagar Alam', '83899185661'),
(33, 65, 'Siska Dismita', '2255202004', 'Talang Mengkenang', '2025-10-15', 'Perempuan', 'Teknik Informatika', 'Data Sains', 'Talang Mengkenang', '83138931161'),
(34, 66, 'Jhovita Sari', '2255202020', 'Pagar Alam', '2025-10-15', 'Perempuan', 'Teknik Informatika', 'Data Sains', 'Pagar Alam', '85783273955'),
(35, 67, 'Nepha Maroda', '2255202021', 'Pagar Alam', '2025-10-15', 'Perempuan', 'Teknik Informatika', 'Data Sains', 'Pagar Alam', '85378256547'),
(36, 68, 'Melawati', '2255202012', 'Pagar Alam', '2025-10-15', 'Perempuan', 'Teknik Informatika', 'Data Sains', 'Pagar Alam', '85367574647'),
(37, 69, 'Tenia Destriani', '2255202014', 'Pagar Alam', '2025-10-15', 'Perempuan', 'Teknik Informatika', 'Data Sains', 'Pagar Alam', '83803791454'),
(38, 70, 'Letisya Renita', '2255202011', 'Nendagung', '2025-10-15', 'Perempuan', 'Teknik Informatika', 'Data Sains', 'Nendagung', '82389136948'),
(39, 71, 'Isabella Anjani', '2255202005', 'Pagar Alam', '2025-10-15', 'Perempuan', 'Teknik Informatika', 'Data Sains', 'Pagar Alam', '85378679223'),
(40, 72, 'Amytha Dwi Anggreani', '2255202018', 'Masan Bulau', '2025-10-15', 'Perempuan', 'Teknik Informatika', 'Data Sains', 'Masan Bulau', '82376236982'),
(41, 73, 'Restu Tiasih', '2255202017', 'Gunung Karto', '2025-10-15', 'Perempuan', 'Teknik Informatika', 'Data Sains', 'Gunung Karto', '85809575164'),
(42, 74, 'Rofiq Abdurrahman', '2255202086', 'Pagar Alam', '2025-10-15', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'Pagar Alam', '81369018621'),
(43, 75, 'Kalfin Helvandu', '2255202039', 'Tanjung Raya', '2025-10-15', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'Tanjung Raya', '81278325639'),
(44, 76, 'Irham Al-Fadhi', '2255202037', 'Pagar Alam', '2025-10-15', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'Pagar Alam', '81271266257'),
(45, 77, 'Ade Sudrajat', '2255202034', 'Aromantai', '2025-10-15', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'Aromantai', '82176017033'),
(46, 78, 'Atihko Dzulfikri', '2255202047', 'Pagar Alam', '2025-10-15', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'Pagar Alam', '895621844107'),
(47, 79, 'Bietran Ripo Firnando', '2255202041', 'Pagar Alam', '2025-10-15', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'Pagar Alam', '83146081804'),
(48, 80, 'Muhammad Hanif', '2255202045', 'Pagar Alam', '2025-10-15', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'Pagar Alam', '85159007182'),
(49, 81, 'Bintang Adrean', '2255202038', 'Lahat', '2025-10-15', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'Lahat', '83168690262'),
(50, 82, 'Salsabilla Rizqi', '2255202036', 'Jakarta', '2025-10-15', 'Perempuan', 'Teknik Informatika', 'Data Sains', 'Jakarta', '895604119282'),
(51, 83, 'Rintan Renata', '2255202031', 'Pagar Alam', '2025-10-15', 'Perempuan', 'Teknik Informatika', 'Data Sains', 'Pagar Alam', '89674350904'),
(52, 84, 'Merly Lestari', '2255202019', 'Pagar Alam', '2025-10-15', 'Perempuan', 'Teknik Informatika', 'Data Sains', 'Pagar Alam', '83840336085'),
(53, 85, 'Mella Andriani', '2255202049', 'Desa Jentian', '2025-10-15', 'Perempuan', 'Teknik Informatika', 'Data Sains', 'Desa Jentian', '82280912390'),
(54, 86, 'Indah Wahyuni', '2255202050', 'Pagar Alam', '2025-10-15', 'Perempuan', 'Teknik Informatika', 'Data Sains', 'Pagar Alam', '82376951077'),
(55, 87, 'Putri Adhe Amanda', '2255202044', 'Pagar Alam', '2025-10-15', 'Perempuan', 'Teknik Informatika', 'Data Sains', 'Pagar Alam', '81539383258'),
(56, 88, 'Yolanda Septiani', '2255202030', 'Pagar Alam', '2025-10-15', 'Perempuan', 'Teknik Informatika', 'Data Sains', 'Pagar Alam', '83163753278'),
(57, 89, 'Endah Purwani', '2255202027', 'Pagar Alam', '2025-10-15', 'Perempuan', 'Teknik Informatika', 'Data Sains', 'Pagar Alam', '83177022805'),
(58, 90, 'Marselita', '2255202032', 'Pagar Alam', '2025-10-15', 'Perempuan', 'Teknik Informatika', 'Data Sains', 'Pagar Alam', '85267270490'),
(59, 91, 'Marsela Nur Arifah', '2255202028', 'Pagar Alam', '2025-10-15', 'Perempuan', 'Teknik Informatika', 'Data Sains', 'Pagar Alam', '85841263488'),
(60, 92, 'Duwi Pironika', '2255202015', 'Pagar Alam', '2025-10-15', 'Perempuan', 'Teknik Informatika', 'Data Sains', 'Pagar Alam', '85273392354'),
(61, 93, 'Muhamad Haikal Alvareza', '22552020266', 'Gunung Agung Pauh', '2004-08-04', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'Gunung Agung Pauh', '082178918349'),
(62, 94, 'Akbar Pirnanda', '2255202054', 'Pagar Alam', '2004-04-11', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'Pagar Agung', '083177955541'),
(63, 95, 'Rizky Aldi Wardana', '2255202068', 'Palembang', '2004-05-18', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'GRIYA BANGUN SEJATERA RT/RW 013/005', '082279930265'),
(64, 96, 'Syamfauzan Robinson', '2255202055', 'Pagar Alam', '2004-11-08', 'Laki-laki', 'Teknik Informatika', 'Data Sains', 'Simpang Bacang', '085357021786');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_nilai`
--

CREATE TABLE `tbl_nilai` (
  `id_nilai` int(11) NOT NULL,
  `id_seminar` int(11) NOT NULL,
  `id_dosen` int(11) NOT NULL,
  `id_mahasiswa` int(11) NOT NULL,
  `id_tipe` int(11) NOT NULL,
  `total_nilai` decimal(5,2) DEFAULT 0.00,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_nilai`
--

INSERT INTO `tbl_nilai` (`id_nilai`, `id_seminar`, `id_dosen`, `id_mahasiswa`, `id_tipe`, `total_nilai`, `created_at`, `updated_at`) VALUES
(1, 0, 28, 1, 1, '70.00', '2025-10-16 19:35:57', '2025-10-16 19:35:57'),
(2, 0, 28, 1, 4, '75.00', '2025-10-16 19:39:00', '2025-10-16 19:39:00'),
(3, 0, 1, 1, 1, '70.00', '2025-10-16 19:43:43', '2025-10-16 19:43:43'),
(4, 0, 1, 1, 4, '90.00', '2025-10-16 19:44:10', '2025-10-16 19:44:10'),
(5, 0, 8, 1, 1, '65.00', '2025-10-16 19:46:04', '2025-10-16 19:46:04'),
(6, 0, 8, 1, 4, '80.00', '2025-10-16 19:46:15', '2025-10-16 19:46:15'),
(7, 0, 11, 1, 1, '90.00', '2025-10-16 19:47:07', '2025-10-16 19:47:07'),
(8, 0, 11, 1, 4, '80.00', '2025-10-16 19:47:59', '2025-10-16 19:47:59'),
(9, 0, 28, 1, 2, '65.00', '2025-10-16 20:00:19', '2025-10-16 20:00:19'),
(10, 0, 11, 1, 2, '70.00', '2025-10-16 20:00:35', '2025-10-16 20:00:35'),
(11, 0, 8, 1, 2, '75.00', '2025-10-16 20:00:53', '2025-10-16 20:00:53'),
(12, 0, 1, 1, 2, '85.00', '2025-10-16 20:01:10', '2025-10-16 20:01:10');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_nilai_detail`
--

CREATE TABLE `tbl_nilai_detail` (
  `id_detail` int(11) NOT NULL,
  `id_nilai` int(11) NOT NULL,
  `id_aspek` int(11) NOT NULL,
  `nilai` decimal(5,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_nilai_detail`
--

INSERT INTO `tbl_nilai_detail` (`id_detail`, `id_nilai`, `id_aspek`, `nilai`) VALUES
(1, 1, 2, '5.00'),
(2, 1, 3, '5.00'),
(3, 1, 4, '5.00'),
(4, 1, 5, '5.00'),
(5, 1, 6, '25.00'),
(6, 1, 7, '20.00'),
(7, 1, 8, '5.00'),
(8, 2, 16, '5.00'),
(9, 2, 17, '5.00'),
(10, 2, 18, '5.00'),
(11, 2, 19, '5.00'),
(12, 2, 20, '5.00'),
(13, 2, 21, '5.00'),
(14, 2, 22, '15.00'),
(15, 2, 23, '15.00'),
(16, 2, 24, '10.00'),
(17, 2, 25, '5.00'),
(18, 3, 2, '5.00'),
(19, 3, 3, '5.00'),
(20, 3, 4, '10.00'),
(21, 3, 5, '5.00'),
(22, 3, 6, '30.00'),
(23, 3, 7, '5.00'),
(24, 3, 8, '10.00'),
(25, 4, 16, '5.00'),
(26, 4, 17, '5.00'),
(27, 4, 18, '5.00'),
(28, 4, 19, '5.00'),
(29, 4, 20, '5.00'),
(30, 4, 21, '5.00'),
(31, 4, 22, '15.00'),
(32, 4, 23, '30.00'),
(33, 4, 24, '10.00'),
(34, 4, 25, '5.00'),
(35, 5, 2, '5.00'),
(36, 5, 3, '5.00'),
(37, 5, 4, '5.00'),
(38, 5, 5, '5.00'),
(39, 5, 6, '25.00'),
(40, 5, 7, '15.00'),
(41, 5, 8, '5.00'),
(42, 6, 16, '5.00'),
(43, 6, 17, '5.00'),
(44, 6, 18, '5.00'),
(45, 6, 19, '5.00'),
(46, 6, 20, '5.00'),
(47, 6, 21, '5.00'),
(48, 6, 22, '10.00'),
(49, 6, 23, '25.00'),
(50, 6, 24, '10.00'),
(51, 6, 25, '5.00'),
(52, 7, 2, '5.00'),
(53, 7, 3, '5.00'),
(54, 7, 4, '10.00'),
(55, 7, 5, '5.00'),
(56, 7, 6, '30.00'),
(57, 7, 7, '25.00'),
(58, 7, 8, '10.00'),
(59, 8, 16, '5.00'),
(60, 8, 17, '5.00'),
(61, 8, 18, '5.00'),
(62, 8, 19, '5.00'),
(63, 8, 20, '5.00'),
(64, 8, 21, '5.00'),
(65, 8, 22, '15.00'),
(66, 8, 23, '20.00'),
(67, 8, 24, '10.00'),
(68, 8, 25, '5.00'),
(69, 9, 9, '5.00'),
(70, 9, 10, '5.00'),
(71, 9, 11, '5.00'),
(72, 9, 12, '5.00'),
(73, 9, 13, '15.00'),
(74, 9, 14, '25.00'),
(75, 9, 15, '5.00'),
(76, 10, 9, '5.00'),
(77, 10, 10, '5.00'),
(78, 10, 11, '5.00'),
(79, 10, 12, '5.00'),
(80, 10, 13, '25.00'),
(81, 10, 14, '20.00'),
(82, 10, 15, '5.00'),
(83, 11, 9, '5.00'),
(84, 11, 10, '5.00'),
(85, 11, 11, '5.00'),
(86, 11, 12, '5.00'),
(87, 11, 13, '20.00'),
(88, 11, 14, '30.00'),
(89, 11, 15, '5.00'),
(90, 12, 9, '5.00'),
(91, 12, 10, '5.00'),
(92, 12, 11, '5.00'),
(93, 12, 12, '5.00'),
(94, 12, 13, '30.00'),
(95, 12, 14, '25.00'),
(96, 12, 15, '10.00');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pembimbing`
--

CREATE TABLE `tbl_pembimbing` (
  `id_pembimbing` int(11) NOT NULL,
  `id_dosen` int(11) NOT NULL,
  `id_mahasiswa` int(11) NOT NULL,
  `tipe` varchar(25) NOT NULL,
  `status` varchar(25) NOT NULL,
  `assigned_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_pembimbing`
--

INSERT INTO `tbl_pembimbing` (`id_pembimbing`, `id_dosen`, `id_mahasiswa`, `tipe`, `status`, `assigned_at`) VALUES
(1, 1, 33, 'utama', 'Disetujui', '2025-10-16 09:23:24'),
(2, 8, 33, 'pendamping', 'Disetujui', '2025-10-16 09:23:27');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_prodi`
--

CREATE TABLE `tbl_prodi` (
  `id_prodi` int(11) NOT NULL,
  `kode_prodi` varchar(5) NOT NULL,
  `nama_prodi` varchar(50) NOT NULL,
  `deskripsi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_prodi`
--

INSERT INTO `tbl_prodi` (`id_prodi`, `kode_prodi`, `nama_prodi`, `deskripsi`) VALUES
(2, 'TS', 'Teknik Sipil', 'Mempelajari perancangan, pembangunan, dan pemeliharaan infrastruktur untuk mendukung kehidupan masyarakat.'),
(3, 'TI', 'Teknik Informatika', 'Fokus pada pengembangan perangkat lunak, kecerdasan buatan, dan sistem teknologi informasi modern.'),
(4, 'THP', 'Teknologi Hasil Pertanian', 'Mempelajari pengolahan hasil pertanian menjadi produk bernilai tambah dengan teknologi inovatif.'),
(5, 'KESOS', 'Kesejahteraan Sosial', 'Mengkaji upaya peningkatan kualitas hidup masyarakat melalui pelayanan sosial dan pemberdayaan.');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_seminar`
--

CREATE TABLE `tbl_seminar` (
  `id_seminar` int(11) NOT NULL,
  `id_mahasiswa` int(11) NOT NULL,
  `tipe` enum('proposal','komprehensif','hasil') DEFAULT 'proposal',
  `id_pembimbing_utama` int(11) DEFAULT NULL,
  `id_pembimbing_pendamping` int(11) DEFAULT NULL,
  `id_penguji_utama` int(11) DEFAULT NULL,
  `id_penguji_pendamping` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `waktu` enum('08.00 - 10.00','10.00 - 12.00','13.00 - 15.00') DEFAULT NULL,
  `ruang` enum('Seminar 1','Seminar 2','Seminar 3') DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_seminar`
--

INSERT INTO `tbl_seminar` (`id_seminar`, `id_mahasiswa`, `tipe`, `id_pembimbing_utama`, `id_pembimbing_pendamping`, `id_penguji_utama`, `id_penguji_pendamping`, `tanggal`, `waktu`, `ruang`, `created_at`, `updated_at`) VALUES
(9, 33, 'proposal', 1, 8, 11, 28, '2025-10-20', '08.00 - 10.00', 'Seminar 1', '2025-10-16 17:50:13', NULL),
(10, 33, 'komprehensif', 1, 8, 11, 28, '2025-10-25', '10.00 - 12.00', 'Seminar 2', '2025-10-16 17:54:05', NULL),
(13, 33, 'hasil', 1, 8, 11, 28, '2025-10-17', '08.00 - 10.00', 'Seminar 1', '2025-10-16 19:59:05', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_skripsi`
--

CREATE TABLE `tbl_skripsi` (
  `id_skripsi` int(11) NOT NULL,
  `id_mahasiswa` int(11) NOT NULL,
  `proposal` varchar(255) DEFAULT NULL,
  `bab1` varchar(255) DEFAULT NULL,
  `bab2` varchar(255) DEFAULT NULL,
  `bab3` varchar(255) DEFAULT NULL,
  `bab4` varchar(255) DEFAULT NULL,
  `bab5` varchar(255) DEFAULT NULL,
  `skripsi_full` varchar(255) DEFAULT NULL,
  `jurnal` varchar(255) DEFAULT NULL,
  `catatan_admin` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_tipe_penilaian`
--

CREATE TABLE `tbl_tipe_penilaian` (
  `id_tipe` int(11) NOT NULL,
  `nama_tipe` varchar(50) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_tipe_penilaian`
--

INSERT INTO `tbl_tipe_penilaian` (`id_tipe`, `nama_tipe`, `deskripsi`) VALUES
(1, 'Seminar Proposal', NULL),
(2, 'Seminar Hasil', NULL),
(4, 'Seminar Komprehensif', '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_users`
--

CREATE TABLE `tbl_users` (
  `id_user` int(11) NOT NULL,
  `fullname` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` int(11) NOT NULL COMMENT '1: Admin\r\n2: Dosen\r\n3: Mahasiswa',
  `status` int(11) NOT NULL COMMENT '1: Aktif\r\n2: Non-aktif',
  `photo` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `tbl_users`
--

INSERT INTO `tbl_users` (`id_user`, `fullname`, `username`, `password`, `role`, `status`, `photo`, `created_at`, `updated_at`) VALUES
(1, 'Ferry Putrawansyah, M.Pd', 'admin', '$2y$10$uTun8vXwhOeN1yyN96c9nOtCOnkCVf.RVH9wDsYO3d0vnXv/BFh3m', 1, 1, NULL, '2025-10-15 12:02:45', '2025-10-15 19:01:29'),
(2, 'Asminah, M.M, M.Kom', 'asminah', '$2y$10$UKCWkG4A446fnQNLTQGIEevmAI/b62lwiVPimgsr3DRKklVqmSvYW', 2, 1, NULL, '2025-10-15 05:30:53', '2025-10-15 05:30:53'),
(3, 'Ferry Putrawansyah, M.Pd', 'ferry', '$2y$10$xX/SLh3QjvHrUWo4iYQv1ua9XbPzXcu1mIiyX5.T3.KXI8dVv9wxa', 2, 1, NULL, '2025-10-15 05:31:35', '2025-10-15 05:31:35'),
(4, 'Desi Puspita, M. Kom', 'desipuspita', '$2y$10$f0mbUyZ7cXpdrCm8C5RK..RJtkK8auDujoke0xOsygneSnrZrrGD6', 2, 1, NULL, '2025-10-15 05:32:44', '2025-10-15 05:32:44'),
(5, 'Yogi Isro\' Mukti, M.Kom', 'yogi_isro', '$2y$10$4OzZ0pL7QJ7N9S/8TryDvOgPnj4fw5N8n6sBjwNDhTcwh2zMHZAiu', 2, 1, NULL, '2025-10-15 05:33:32', '2025-10-15 05:33:32'),
(6, 'Dr. Yadi, M. Kom', 'dryadi', '$2y$10$.P9RsRYWhke7/n/vVe1NIudWoUe3reKLju3UzpR4M21IR07JOf45.', 2, 1, NULL, '2025-10-15 05:34:25', '2025-10-15 05:34:25'),
(7, 'Siti Aminah, S.T, M.Kom', 'sitiaminah', '$2y$10$d5HnjfEcyc0uPvwK9TpwouC4plwlxkGCoVaDsmEhuT.QtOl6e3dcS', 2, 1, NULL, '2025-10-15 05:35:28', '2025-10-15 05:35:28'),
(8, 'Dr. Efan, M.Kom', 'efan_p1', '$2y$10$FYxjiLZ9EOIvFyULVtRvzuUWOBuutLzANdgfzI0c7j.gcd/kcnBqG', 2, 1, NULL, '2025-10-15 05:36:35', '2025-10-15 05:36:35'),
(9, 'Dr. Efan, M.Kom', 'efan_p2', '$2y$10$TpuN8jHhPa.9ZSeTgk7SBum9zsWzJUgzMFU6WtoNKKQk4HJCpFbhi', 2, 1, NULL, '2025-10-15 05:37:49', '2025-10-15 05:37:49'),
(10, 'Dr. Idi Jangcik, M.Kom', 'jangcik_p1', '$2y$10$NCvJ63.Q6gl8igrf6ewMceCaML90wRl0fsmbv/bfN8Z.jHa8zGuQG', 2, 1, NULL, '2025-10-15 05:39:12', '2025-10-15 05:39:12'),
(11, 'Dr. Idi Jangcik, M.Kom', 'jangcik_p2', '$2y$10$wjBjd501OAj7ltSyauPVUOk5VFVWEV.MkyRQx5TClgJu9ObaN55ri', 2, 1, NULL, '2025-10-15 05:39:56', '2025-10-15 05:51:10'),
(12, 'Alfis Arif, M.Kom', 'alfis_p1', '$2y$10$K0ZfgOPMFNrZ1.yz7QjdJ.IKrW4PCtCGB5eqz7PIHJUFIN4B5cozK', 2, 1, NULL, '2025-10-15 05:52:53', '2025-10-15 05:52:53'),
(13, 'Alfis Arif, M.Kom', 'alfis_p2', '$2y$10$vD.OI.Du8m1gvyxBIbGYyOh2I.xZqJWyMbWZcgRDZKuddqELlAJZW', 2, 1, NULL, '2025-10-15 05:53:38', '2025-10-15 05:53:38'),
(14, 'Dr. Sigit Candra Setya, S.T, M.Kom', 'sigit_p1', '$2y$10$.UKiM9q/8csnja1XDGhqAuz1C.EvSmmHJvJekk0obGTNKbJTabGB.', 2, 1, NULL, '2025-10-15 05:56:24', '2025-10-15 05:56:24'),
(15, 'Dr. Sigit Candra Setya, S.T, M.Kom', 'sigit_p2', '$2y$10$TviszrzYtEnz/xWEJ7mJL.d1/7YG0pAhn/1YyIhIiK9WoFq26NpEm', 2, 1, NULL, '2025-10-15 05:57:31', '2025-10-15 05:59:49'),
(16, 'Asep Syaputra, M.Kom', 'asep_p1', '$2y$10$DQRbCjR3K..nXl0nEgFuWuqeR6zX0BjivcEzTZZ9AQGNG.G6yEUIC', 2, 1, NULL, '2025-10-15 05:58:32', '2025-10-15 05:59:25'),
(17, 'Asep Syaputra, M.Kom', 'asep_p2', '$2y$10$l2VyvMFvSQh5BjCvTqfDX../lccPX1agjpD.rNL4DsVr0HkmY3jvy', 2, 1, NULL, '2025-10-15 05:59:14', '2025-10-15 05:59:14'),
(18, 'Sasmita, M.Kom', 'sasmita_p1', '$2y$10$Kh70mnQr52nGAA7kmt/1/.9hZ8csIMgIQwO7zORAjkkX0TWIQcFtG', 2, 1, NULL, '2025-10-15 06:00:51', '2025-10-15 06:00:51'),
(19, 'Sasmita, M.Kom', 'sasmita_p2', '$2y$10$UmUqgVeYxvDR8H5LfJeV.uwA/8.P5/zGriUexmJTmOdo7PD6NOR3S', 2, 1, NULL, '2025-10-15 06:01:19', '2025-10-15 06:01:19'),
(20, 'Iskandar Sulaini, M.M, S.Kom', 'iskandar', '$2y$10$VqHFyfxbNyPz6myLTuCfm.mc/sx70R7B6ldOu0H43V7o/j0NqflSm', 2, 1, NULL, '2025-10-15 06:03:33', '2025-10-15 06:03:33'),
(21, 'Fitria Rahmadayanti, M.Kom', 'fitria', '$2y$10$wkr9rrJ4JW0ghYPCgVR6Hujn063ds4.3q2tcI/gaRig7gp70SNMva', 2, 1, NULL, '2025-10-15 06:04:59', '2025-10-15 06:04:59'),
(22, 'Siti Muntari, M. Kom', 'muntari', '$2y$10$WJ3f2oLHORvP8OG0pDJ0N.Rk9p82UZgqp53jNqoiwK.AZHLjhk/AW', 2, 1, NULL, '2025-10-15 06:06:03', '2025-10-15 06:06:26'),
(23, 'Debi Gusmaliza, M.Kom', 'debigusmaliza', '$2y$10$uIHufdmv7u9/XHSuv9.PhOCFmBzgBg5TrxeeYsTk7n7k1Tzr7swB2', 2, 1, NULL, '2025-10-15 06:07:35', '2025-10-15 06:07:35'),
(24, 'Inda Anggraini, M.Kom', 'indaanggraini', '$2y$10$rfOQ2zHHk7gUS61.iLhvY.TQrEzteNx4OzorFQx84r8SjlVJgkZbe', 2, 1, NULL, '2025-10-15 06:09:08', '2025-10-15 06:09:08'),
(25, 'Febriansyah, M.Kom', 'febriansyah', '$2y$10$nYYxqdvCbrlchBfzdHeGoObWx6sDfoJNeIXvnJ4CDA8zWb359SUAu', 2, 1, NULL, '2025-10-15 06:09:51', '2025-10-15 06:09:51'),
(26, 'Risnaini Masdalipa, M.M, M.Kom', 'risnaini', '$2y$10$11uIAZ5wXK8bjMLAPJ8I.equ1vSFdiOveA38NQnCwt4GWlIYP6zlu', 2, 1, NULL, '2025-10-15 06:10:40', '2025-10-15 06:10:40'),
(27, 'Riduan Syahri, M.Kom', 'riduan', '$2y$10$O.md2Ieh.WnRZm7Fv2y4WuIWL4ME0COZvMg3ZbJjo7zL.cROiBwD6', 2, 1, NULL, '2025-10-15 06:11:43', '2025-10-15 06:11:43'),
(28, 'Dedi Setiadi, M.Kom', 'setiadi', '$2y$10$R0uFO1NSzJLt3YUozI7WX.JYUXnpXWaxBvWk.HnGhuMmSTpmYO02G', 2, 1, NULL, '2025-10-15 06:13:01', '2025-10-15 06:13:01'),
(29, 'Tri Susanti, M.Kom', 'susanti', '$2y$10$9dy/ZkkS84DCM1/sbI4iwOjQLstbeFuVjiI9qbn2wgRnJ8kSHdWI2', 2, 1, NULL, '2025-10-15 06:14:36', '2025-10-15 06:14:36'),
(30, 'Nurmaleni, M.Kom', 'nurmaleni', '$2y$10$oULrorAcwrLRQhsCEQq4YOn12BkOjZkZN0LlNVJdLEZdX2WVwxUnm', 2, 1, NULL, '2025-10-15 06:15:06', '2025-10-15 06:15:06'),
(31, 'Nanda S. Prawira, M.Kom', 'nandaprawira', '$2y$10$GOSoHylpDPNKFNa8TsBtN.qDUajGbRJYszEpR0T8emdMXJJwAfhaS', 2, 1, NULL, '2025-10-15 06:15:57', '2025-10-15 06:17:35'),
(32, 'Donny Oktavianus, M.Kom', 'donny', '$2y$10$xr5/Sh.KOkMvG/0G/tWq3.UMhpNN4tkFv.ZVUIKhp9tozheXdHV26', 2, 1, NULL, '2025-10-15 06:17:23', '2025-10-15 06:17:23'),
(33, 'Febi Riski Andriani', '21420061', '$2y$10$59IyBf1q6AX1qtwO6hYLhuCN8yWxl28vkuATGLa0rmp9E1OKb5pgW', 3, 1, NULL, '2025-10-15 14:07:44', '2025-10-15 14:07:44'),
(34, 'Alse Munika', '2255202079', '$2y$10$3kr8.0GTLtpL2bIg0HdxQOliGoDMRFmnVS/nub5cARpg.3LQfDgIK', 3, 1, NULL, '2025-10-15 14:10:00', '2025-10-15 14:10:00'),
(35, 'Nopia Hendi Pranoto', '2255202060', '$2y$10$V7cMjAzKyh.qyQQ/uc0XjO5OtfNAK7itQTtZqa8myxnc4MENmFxLa', 3, 1, NULL, '2025-10-15 14:11:52', '2025-10-15 14:11:52'),
(36, 'Putri Aggriani', '2255202062', '$2y$10$xQcASep30PjxnOU/1l5avORkPmVOVUwvuDRGI6JXKLAEEPhawaOV6', 3, 1, NULL, '2025-10-15 14:13:35', '2025-10-15 14:13:35'),
(37, 'Tespa Sari', '2255202033', '$2y$10$QuuXrlAp.L3RVQAaAZpwreFToc7dOp0akr/UB9sjUaED9fuYM/9Ei', 3, 1, NULL, '2025-10-15 14:22:23', '2025-10-15 14:22:23'),
(38, 'Reza Oktavia Ramadhani', '2255202057', '$2y$10$ihldocuk6pp9GRbAMaBoauzY7XA7UXkUKZZXkb.ErRI3a43rX610e', 3, 1, NULL, '2025-10-15 14:24:33', '2025-10-15 14:24:33'),
(39, 'Fitri Kurnia', '2255202076', '$2y$10$B5lctVkxcnXXb.8jKALymeobWn9RKQdIMCs8i1YduOmu4atnEpANO', 3, 1, NULL, '2025-10-15 14:26:41', '2025-10-15 14:26:41'),
(40, 'Nadya Syafitri', '2255202081', '$2y$10$I.W1m2NSPpEG2MZmVOOaSufVXOgaU3JwevDwEtpLs5ht8VYkqvhh.', 3, 1, NULL, '2025-10-15 14:30:24', '2025-10-15 14:30:24'),
(41, 'M Supran', '2255202065', '$2y$10$4/KXuM3WL2L9ohuiK96OHOROK/1ufE5QnXdy00WME0Zh2kSWFOJfO', 3, 1, NULL, '2025-10-15 14:31:46', '2025-10-15 14:31:46'),
(42, 'Lizky Suprianto', '2255202053', '$2y$10$IiWa8PEBGwBD2J0TKfkfze2PrDMA.tNbPl1XSW5Yj5c16N5migV4m', 3, 1, NULL, '2025-10-15 14:33:08', '2025-10-15 14:33:08'),
(43, 'Rendi Yustio', '2255202077', '$2y$10$i7niUdtXcscg5g/FM8SA2.jHhgl4RV5nKGiZTg5h5T1fG1k8wiYfO', 3, 1, NULL, '2025-10-15 14:35:23', '2025-10-15 14:35:23'),
(44, 'Abdul Azis', '2255202080', '$2y$10$qQaQDI5apoI6u2Zgtl952OMRSrSffPVlUldYZGvH6fMby/rHE0.sy', 3, 1, NULL, '2025-10-15 14:37:29', '2025-10-15 14:37:29'),
(45, 'Lodi Agusta', '2255202078', '$2y$10$p0X3XciDXiIDL0B5.aPc6OUfoQxXCer5HVM.gudNaaly3jv7OXkQK', 3, 1, NULL, '2025-10-15 14:39:10', '2025-10-15 14:39:10'),
(46, 'Raden Rahmat Arif Permana', '2255202085', '$2y$10$xoqwtm9acub0l1hiPN.P2OIj7yXcSh0MxRILiqVNkX.l4Pa6rPbqi', 3, 1, NULL, '2025-10-15 14:41:26', '2025-10-15 14:41:26'),
(47, 'Ahmad Karef Sholihin', '2255202082', '$2y$10$Aa8oJf5RC.hvjOBenmyTBON3psiEBej.FkciqTnX/85q9RVFf66aC', 3, 1, NULL, '2025-10-15 14:42:52', '2025-10-15 14:42:52'),
(48, 'Bobi Agung Saputra', '2255202072', '$2y$10$9baqf0RSUI8KDD860uBuGeM6SwhLOfpdNT3pcl.i.GkCQKIYefk/.', 3, 1, NULL, '2025-10-15 14:44:23', '2025-10-15 14:44:23'),
(49, 'Vladitio', '2255202075', '$2y$10$SmkslV0Wi..4hn3oSzuz/.Sw8KczSqmDjvwDxiu5nB43mUwVAC4nC', 3, 1, NULL, '2025-10-15 14:46:06', '2025-10-15 14:46:06'),
(50, 'Rozi Ariadi', '2255202024', '$2y$12$uTzVhcvLtnrgNmkFN4kDAeBzsAgTBKTkcUbFSsh1Y4odDkXFkf9T6', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(51, 'Ikbal Triwiranata', '2255202013', '$2y$12$w8czhB4DTgSFBjSxeXU1yOfMnO9CJXIGPk/RzUYletKlWBqRqKq/e', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(52, 'Syahdu Andres Pirnandes', '2255202025', '$2y$12$GKn8aDUph7roYhBJUmwrkOCyLrZfUDia83cEK9ftERZDzf9s0zG3a', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(53, 'M Bayu Pasora', '2255202007', '$2y$12$/mrNpE6Y5PaRfou1T5zNf.Bnrr21yB4Q8RLKQvvHmgAPRLZ42/ML6', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(54, 'Aljufri Revaldi', '2255202023', '$2y$12$s4ba1R1q5LJh7ptDC11In.PqhnsSXC6EMhejhvFX6qAfz4cWAV1Ku', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(55, 'Yanda Kristiawan', '2255202003', '$2y$12$btsfWYT/zGWdX5xhoBovh.AadMZ4CK4unYC9Xy.zNXpuwfZJ/WVkG', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(56, 'Repaldo', '2255202008', '$2y$12$KhUxRqJsS64WAItuDI/Il.y138hlFNlBsUY6CaW6GHnWjPcCegfK2', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(57, 'Oba Rezki Ramadan', '2255202016', '$2y$12$U7G39nhbYAQ48BkR9Y9upuxBEL6Y1Ip1OgvX0.qCdNtz4nLrvASqS', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(58, 'Jefry Prayoga', '2255202067', '$2y$12$YC0kfx/Reo3YOUCecElidutHKMqqV4kuZjbdOIW94ndhqHykD4.2W', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(59, 'Dean Palika', '2255202063', '$2y$12$77w1hnxT4KXdRFvd5Ks0ou/0pXDHJfjQCc/Zxv/GtlHkK0qMvIZpO', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(60, 'Yohanes Riski Ramadhan', '2255202006', '$2y$12$XrTJSx.PWPgttDXZW/8okeaPsEOifWrgJ4a1eOuMgQuTaYZhcX0EW', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(61, 'Arya Ramadhan', '2255202009', '$2y$12$GA05XTQ9gs.POv17yJxAQuSO0ib1Hg.IFHN26EWprxH/xd8ZSp9ji', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(62, 'Abdul Rahman', '2255202026', '$2y$12$gW3ioVBDxul60BYI.7r.QONr/GkhmnqPudI9gwWZ8JkOqW9v0Hdi2', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(63, 'Ayi Sania', '2255202035', '$2y$12$G3rBG8IxDjRg7gHr.q4Ceen.vl4g2WwxnHt1QxkQYROMDuhP5FIYG', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(64, 'Lesi Adelia Zahwa', '2255202001', '$2y$12$NarN/Hu1c7k4IFI3772bSOgeE3Ixz52SKbdtgDvmnX.WZM8gpD2ly', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(65, 'Siska Dismita', '2255202004', '$2y$12$9i.Ig5Bg0s8clawEyccGc.bZxErftruzi0/pfgrBCq75KHNVL7XNy', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(66, 'Jhovita Sari', '2255202020', '$2y$12$v0Wq2SxKLU1BI4SeY9913.4AhWWx0c2pGVmsreauOrSGaaKLJNPHy', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(67, 'Nepha Maroda', '2255202021', '$2y$12$ZcY6eThBoADrJi2B3v90juZsCBw/mb71tGJK0twHz/kNMCvz7Bviq', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(68, 'Melawati', '2255202012', '$2y$12$TDuVM8O.4VNG0dsVFImtyOXd.PBFUqUbsdICAi1T9A5EAknrm0wQK', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(69, 'Tenia Destriani', '2255202014', '$2y$12$/Q9no2lrfCyANilzO2UrFu96SCgJFeSHmkkHeP6QheHWnDVYd.rYO', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(70, 'Letisya Renita', '2255202011', '$2y$12$/tNe3ARGlOo2/jLj1wQp9uJfLKXGYzWk9QjCt32kusacD688jOzci', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(71, 'Isabella Anjani', '2255202005', '$2y$12$xSeoDenU48MacWvoFDZBu.DZzriWgfzXbVIUgggsZLcZJwMDoGUGK', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(72, 'Amytha Dwi Anggreani', '2255202018', '$2y$12$LI0NoqwrnMLdpne9o5tgsOdJ/R8vcfxl98qDWiokrSxl782SFohrq', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(73, 'Restu Tiasih', '2255202017', '$2y$12$9j.GX5Vzl1wdKOibJ7eZ/umo2u99dgasLF8GQcrg/Q9fcWzm.IqzW', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(74, 'Rofiq Abdurrahman', '2255202086', '$2y$12$PqywoAMXK/9nUI1GbVWlo.bgSJr7cB4QnrPf/YZh9184EaWjm3YV2', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(75, 'Kalfin Helvandu', '2255202039', '$2y$12$tA70MctcjJ9RTADUK57/6.98M.jlU0jGY8MLvndo0OgFngGP2wTtq', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(76, 'Irham Al-Fadhi', '2255202037', '$2y$12$ZvGzMtrz2Xt3psDX5jtLb.KBnDZ878rGXmZHV7moPbWxBSJyaeBVa', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(77, 'Ade Sudrajat', '2255202034', '$2y$12$4lEZRF4uRM6rNK3i9bZvuurPIV9BQ7D8hewD33Q9FR0hCYs8mvztO', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(78, 'Atihko Dzulfikri', '2255202047', '$2y$12$C76yWYGGCuq867iYvC3zJ.J20u5nWZ/LIGf7N3seRFTDuYeTn8Klq', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(79, 'Bietran Ripo Firnando', '2255202041', '$2y$12$tJqTlzMM8qcHUVL3QojOc.U1C4zTtuoUXRLT7SfkJRMKruQGTnIJW', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(80, 'Muhammad Hanif', '2255202045', '$2y$12$4efMY4EEZFVFUJWYI2JtguJS4Mb8hqtJIJswymwLGc7U5/w47uroq', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(81, 'Bintang Adrean', '2255202038', '$2y$12$sU4PU3gJkPgY.KcvMuKAHOC6O5nz9KkWbD/l50lO6GWiaCT8zsXve', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(82, 'Salsabilla Rizqi', '2255202036', '$2y$12$Xd6vHUPu2YUTU5sLEWdcsOw45ejW8oAYRCKYm1Qj7CKHVRjAW1YU.', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(83, 'Rintan Renata', '2255202031', '$2y$12$EoEGMFAAE1UyXK8.JmohkeRadZWecyu5Ry9sqMN6EB9X.m4zVrMnq', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(84, 'Merly Lestari', '2255202019', '$2y$12$BGAL/ycQaboPLwqirc8tJ.uXev.xZJFNM/sG.igueT6.Sc8W6CBTi', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(85, 'Mella Andriani', '2255202049', '$2y$12$kKByYGoN3wo0p0zjPu/mHuLqSYvH60t/uNzUxcq2jxrAYrW8MLxdS', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(86, 'Indah Wahyuni', '2255202050', '$2y$12$8RRGWZSreLXRS0RD8IvkLOPRY7Z2fs1ONnJ1TXkQHi70hwMBPiF/e', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(87, 'Putri Adhe Amanda', '2255202044', '$2y$12$YlfiRZ97dljJezll7gyZbea0ENAUff4LV1WCpDintZtcGz1z0Ip1i', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(88, 'Yolanda Septiani', '2255202030', '$2y$12$.0BYFw.sNebt9zki9kV4j.fN8pz7YSDfsRNohcHrhqr7jpXRi87XS', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(89, 'Endah Purwani', '2255202027', '$2y$12$MOOw9mDu4H5Zy3lQCd3Ja.hzeJGQu2z4IgU9gTKBV4y0StwGc8xle', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(90, 'Marselita', '2255202032', '$2y$12$eJQOeTBI3bPEO9h..9mYh.w7IY/02/Eo9YAbTntl2KFq0IQiI6N7a', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(91, 'Marsela Nur Arifah', '2255202028', '$2y$12$FLzYyVKs7hcZD1DVhLtfduZhNctUnZohI.XPoHF1roaBxyfm712zu', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(92, 'Duwi Pironika', '2255202015', '$2y$12$YpvtInXGvX/Lmuj18AoZuuJQsRzWjF9uBD98i/4WaVdwNUoI9ITqW', 3, 1, NULL, '2025-10-15 19:48:01', '2025-10-15 19:48:01'),
(93, 'Muhamad Haikal Alvareza', '22552020266', '$2y$10$TlmhHfYVLqT5sD2MRVQ3X.4TTnmPwdUvh2gWdrzZDf0KQpfY5m5xa', 3, 1, NULL, '2025-10-15 14:48:06', '2025-10-15 14:48:06'),
(94, 'Akbar Pirnanda', '2255202054', '$2y$10$uWIm.vMvg0Y1EKXWo/ZKA.Ub.nv3ewZYKGzs8bUdq1PE/QmioiznW', 3, 1, NULL, '2025-10-15 14:49:41', '2025-10-15 14:49:41'),
(95, 'Rizky Aldi Wardana', '2255202068', '$2y$10$IjTKYbPh9jhUglAQtlAqGOcMlNM5hJK6sMCdT7EydBAvKYNqrTWEC', 3, 1, NULL, '2025-10-15 14:51:02', '2025-10-15 14:51:02'),
(96, 'Syamfauzan Robinson', '2255202055', '$2y$10$PEVqoPIaVatUpBtg.JcI9Olp6scb1t0YepMfSzyB9CQS.utjt0Da2', 3, 1, NULL, '2025-10-15 14:52:23', '2025-10-15 14:52:23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_aspek_penilaian`
--
ALTER TABLE `tbl_aspek_penilaian`
  ADD PRIMARY KEY (`id_aspek`),
  ADD KEY `id_tipe` (`id_tipe`);

--
-- Indexes for table `tbl_bidang`
--
ALTER TABLE `tbl_bidang`
  ADD PRIMARY KEY (`id_bidang`);

--
-- Indexes for table `tbl_bimbingan`
--
ALTER TABLE `tbl_bimbingan`
  ADD PRIMARY KEY (`id_bimbingan`);

--
-- Indexes for table `tbl_dosen`
--
ALTER TABLE `tbl_dosen`
  ADD PRIMARY KEY (`id_dosen`);

--
-- Indexes for table `tbl_judul`
--
ALTER TABLE `tbl_judul`
  ADD PRIMARY KEY (`id_judul`);

--
-- Indexes for table `tbl_jurnal`
--
ALTER TABLE `tbl_jurnal`
  ADD PRIMARY KEY (`id_jurnal`);

--
-- Indexes for table `tbl_kuota`
--
ALTER TABLE `tbl_kuota`
  ADD PRIMARY KEY (`id_kuota`);

--
-- Indexes for table `tbl_mahasiswa`
--
ALTER TABLE `tbl_mahasiswa`
  ADD PRIMARY KEY (`id_mahasiswa`);

--
-- Indexes for table `tbl_nilai`
--
ALTER TABLE `tbl_nilai`
  ADD PRIMARY KEY (`id_nilai`);

--
-- Indexes for table `tbl_nilai_detail`
--
ALTER TABLE `tbl_nilai_detail`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_nilai` (`id_nilai`),
  ADD KEY `id_aspek` (`id_aspek`);

--
-- Indexes for table `tbl_pembimbing`
--
ALTER TABLE `tbl_pembimbing`
  ADD PRIMARY KEY (`id_pembimbing`);

--
-- Indexes for table `tbl_prodi`
--
ALTER TABLE `tbl_prodi`
  ADD PRIMARY KEY (`id_prodi`);

--
-- Indexes for table `tbl_seminar`
--
ALTER TABLE `tbl_seminar`
  ADD PRIMARY KEY (`id_seminar`);

--
-- Indexes for table `tbl_skripsi`
--
ALTER TABLE `tbl_skripsi`
  ADD PRIMARY KEY (`id_skripsi`);

--
-- Indexes for table `tbl_tipe_penilaian`
--
ALTER TABLE `tbl_tipe_penilaian`
  ADD PRIMARY KEY (`id_tipe`);

--
-- Indexes for table `tbl_users`
--
ALTER TABLE `tbl_users`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_aspek_penilaian`
--
ALTER TABLE `tbl_aspek_penilaian`
  MODIFY `id_aspek` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `tbl_bidang`
--
ALTER TABLE `tbl_bidang`
  MODIFY `id_bidang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tbl_bimbingan`
--
ALTER TABLE `tbl_bimbingan`
  MODIFY `id_bimbingan` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_dosen`
--
ALTER TABLE `tbl_dosen`
  MODIFY `id_dosen` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `tbl_judul`
--
ALTER TABLE `tbl_judul`
  MODIFY `id_judul` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_jurnal`
--
ALTER TABLE `tbl_jurnal`
  MODIFY `id_jurnal` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_kuota`
--
ALTER TABLE `tbl_kuota`
  MODIFY `id_kuota` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `tbl_mahasiswa`
--
ALTER TABLE `tbl_mahasiswa`
  MODIFY `id_mahasiswa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `tbl_nilai`
--
ALTER TABLE `tbl_nilai`
  MODIFY `id_nilai` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tbl_nilai_detail`
--
ALTER TABLE `tbl_nilai_detail`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=97;

--
-- AUTO_INCREMENT for table `tbl_pembimbing`
--
ALTER TABLE `tbl_pembimbing`
  MODIFY `id_pembimbing` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_prodi`
--
ALTER TABLE `tbl_prodi`
  MODIFY `id_prodi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_seminar`
--
ALTER TABLE `tbl_seminar`
  MODIFY `id_seminar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_skripsi`
--
ALTER TABLE `tbl_skripsi`
  MODIFY `id_skripsi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_tipe_penilaian`
--
ALTER TABLE `tbl_tipe_penilaian`
  MODIFY `id_tipe` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_users`
--
ALTER TABLE `tbl_users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=98;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbl_aspek_penilaian`
--
ALTER TABLE `tbl_aspek_penilaian`
  ADD CONSTRAINT `tbl_aspek_penilaian_ibfk_1` FOREIGN KEY (`id_tipe`) REFERENCES `tbl_tipe_penilaian` (`id_tipe`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_nilai_detail`
--
ALTER TABLE `tbl_nilai_detail`
  ADD CONSTRAINT `tbl_nilai_detail_ibfk_1` FOREIGN KEY (`id_nilai`) REFERENCES `tbl_nilai` (`id_nilai`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_nilai_detail_ibfk_2` FOREIGN KEY (`id_aspek`) REFERENCES `tbl_aspek_penilaian` (`id_aspek`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
