<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Penilaian Dosen</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 12pt;
            max-width: 700px;
            margin: 0 auto;
        }
        .kop-table {
            width: 100%;
            border: none;
            border-collapse: collapse;
        }
        .kop-table td {
            border: none;
            vertical-align: middle;
        }
        .kop-table img {
            width: 80px;
            height: auto;
        }
        .judul-section {
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 14pt;
            margin: 10px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 5px;
        }
        .text-center { text-align: center; }
        .signature { margin-top: 50px; text-align: center; }
        .page-break { page-break-after: always; }
    </style>
</head>
<body>

<?php
$logo_path = FCPATH . 'assets/img/default.png';
$logo_base64 = "data:image/png;base64," . base64_encode(file_get_contents($logo_path));
function render_kop($logo_base64) {
    echo '
    <table class="kop-table">
        <tr>
            <td style="width:100px; text-align:center;">
                <img src="'.$logo_base64.'" alt="Logo">
            </td>
            <td style="text-align:center; line-height:1;">
                <div style="font-size:13pt; font-weight:bold;">INSTITUT TEKNOLOGI PAGAR ALAM</div>
                <div style="font-size:13pt; font-weight:bold;">TERAKREDITASI</div>
                <div style="font-size:11pt;">No. 318/SK/BAN-PT/Ak-PNB/PT/VII/2022</div>
                <div style="font-size:11pt;">Jln. Masik Siagim No. 75 Simpang Mbacang Kec. Dempo Kota Pagar Alam</div>
                <div style="font-size:11pt;">Kode Pos 31521, Telp/Fax. (0730) 621916. Website: www.itpa.ac.id</div>
            </td>
        </tr>
    </table><hr>';
}
$kota = "Pagar Alam";
$tanggal = date('d F Y');
?>

<!-- ================= HALAMAN 1 ================= -->
<div>
    <?php render_kop($logo_base64); ?>
    <?php
        if ($mahasiswa['prodi'] == 'Teknik Informatika') {
            $mahasiswa['prodi'] = 'TI';
        } elseif ($mahasiswa['prodi'] == 'Teknik Sipil') {
            $mahasiswa['prodi'] = 'TS';
        } elseif ($mahasiswa['prodi'] == 'Teknologi Hasil Pertanian') {
            $mahasiswa['prodi'] = 'THP';
        } elseif ($mahasiswa['prodi'] == 'Kesejahteraan Sosial') {
            $mahasiswa['prodi'] = 'KS';
        }
    ?>
    <div style="text-align:center; font-size:12pt; text-transform:uppercase; line-height:1.3;">
        <b><u>PENILAIAN UJIAN <?= htmlspecialchars($seminar['tipe']); ?></u></b>
        <br>
        <b>No. ..... /<?= htmlspecialchars($mahasiswa['prodi']); ?>/ITPA/VI/<?= date('Y'); ?></b>
    </div>
    <!-- IDENTITAS MAHASISWA -->
    <table style="border:none; margin-bottom:15px;">
        <tr><td style="border:none; width:30%;">Tanggal</td><td style="border:none; width:3%;">:</td><td style="border:none; width:67%;"><?= date('d M Y', strtotime($seminar['tanggal'])); ?></td></tr>
        <tr><td style="border:none;">Nama Mahasiswa</td><td style="border:none; text-align:center;">:</td><td style="border:none;"><?= htmlspecialchars($mahasiswa['nama']); ?></td></tr>
        <tr><td style="border:none;">NIM</td><td style="border:none; text-align:center;">:</td><td style="border:none;"><?= htmlspecialchars($mahasiswa['nim']); ?></td></tr>
        <tr><td style="border:none;">Program Studi</td><td style="border:none; text-align:center;">:</td><td style="border:none;"><?= htmlspecialchars($mahasiswa['prodi']); ?></td></tr>
        <tr><td style="border:none;">Judul</td><td style="border:none; text-align:center;">:</td><td style="border:none; text-align:justify;"><?= isset($seminar['judul']) ? htmlspecialchars($seminar['judul']) : '-'; ?></td></tr>
        <tr><td style="border:none;"><?= $peran; ?></td><td style="border:none; text-align:center;">:</td><td style="border:none;"><?= htmlspecialchars($dosen['nama']); ?></td></tr>
    </table>

    <!-- TABEL NILAI -->
    <table>
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>Aspek Penilaian</th>
                <th class="text-center">Persentase</th>
                <th class="text-center">Nilai</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($detail_nilai)): $no=1; foreach($detail_nilai as $d): ?>
            <tr>
                <td class="text-center"><?= $no++; ?></td>
                <td><?= htmlspecialchars($d['nama_aspek']); ?></td>
                <td class="text-center"><?= $d['persentase']; ?>%</td>
                <td class="text-center"><?= number_format($d['nilai'],2); ?></td>
            </tr>
            <?php endforeach; endif; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" class="text-center">Total Nilai</th>
                <th class="text-center"><?= number_format($total,2); ?></th>
            </tr>
            <tr>
                <th colspan="3" class="text-center">Nilai Huruf</th>
                <th class="text-center"><?= $huruf; ?></th>
            </tr>
        </tfoot>
    </table>

    <!-- TTD SEJAJAR KIRI-KANAN -->
    <table style="width:100%; margin-top:50px; border:none;">
        <tr>
            <td style="width:50%; text-align:center; border:none;">
                Mengetahui,<br>Kaprodi
                <div style="height:80px;"></div>
                <u><?= htmlspecialchars($kaprodi['ketua_prodi'] ?? '-'); ?></u><br>
                NIDN: <?= htmlspecialchars($kaprodi['nidn_ketua_prodi'] ?? '-'); ?>
            </td>
            <td style="width:50%; text-align:center; border:none;">
                <?= $peran; ?>
                <div style="height:80px;"></div>
                <u><?= $dosen['nama']; ?></u><br>
                NIDN: <?= $dosen['nidn']; ?>
            </td>
        </tr>
    </table>
</div>

<div class="page-break"></div>

<!-- ================= HALAMAN 2: LEMBAR PERBAIKAN ================= -->
<div>
    <?php render_kop($logo_base64); ?>
    <div class="judul-section">Lembar Perbaikan <?= strtoupper($seminar['tipe']); ?></div>
    <!-- IDENTITAS MAHASISWA TANPA BORDER -->
    <table style="width:100%; border-collapse:collapse; margin-bottom:15px;">
        <tr>
            <td style="width:30%; border:none; padding:0;">Tanggal</td>
            <td style="width:3%; text-align:center; border:none; padding:0;">:</td>
            <td style="width:67%; border:none; padding:0;"><?= tgl_indo(htmlspecialchars($seminar['tanggal'])); ?></td>
        </tr>
        <tr>
            <td style="border:none; padding:0;">Nama Mahasiswa</td>
            <td style="text-align:center; border:none; padding:0;">:</td>
            <td style="border:none; padding:0;"><?= htmlspecialchars($mahasiswa['nama']); ?></td>
        </tr>
        <tr>
            <td style="border:none; padding:0;">NIM</td>
            <td style="text-align:center; border:none; padding:0;">:</td>
            <td style="border:none; padding:0;"><?= htmlspecialchars($mahasiswa['nim']); ?></td>
        </tr>
        <tr>
            <td style="border:none; padding:0;">Program Studi</td>
            <td style="text-align:center; border:none; padding:0;">:</td>
            <td style="border:none; padding:0;"><?= htmlspecialchars($mahasiswa['prodi']); ?></td>
        </tr>
        <tr>
            <td style="border:none; padding:0;">Judul</td>
            <td style="text-align:center; border:none; padding:0;">:</td>
            <td style="border:none; padding:0; text-align:justify;"><?= htmlspecialchars($seminar['judul'] ?? '-'); ?></td>
        </tr>
        <tr>
            <td style="border:none; padding:0;"><?= htmlspecialchars($peran); ?></td>
            <td style="text-align:center; border:none; padding:0;">:</td>
            <td style="border:none; padding:0;"><?= htmlspecialchars($dosen['nama']); ?></td>
        </tr>
    </table>
    <div style="border:1px solid #000; height:400px; padding:10px;">
    </div>
    <div style="width:100%; display:flex; justify-content:flex-end; margin-top:40px;">
        <div style="text-align:right;">
            <div><?= $kota; ?>, <?= $tanggal; ?></div>
            <div style="margin-top:0.5rem;"><?= $peran; ?></div>
            <div style="margin-top:4rem;"><b><u><?= $dosen['nama']; ?></u></b></div>
        </div>
    </div>
</div>

</body>
</html>
