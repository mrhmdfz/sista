<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title><?= $title ?? 'Rekap Dosen Pembimbing & Penguji'; ?></title>
<style>
body {
    font-family: "Times New Roman", Times, serif;
    font-size: 12pt;
    max-width: 700px;
    margin: 0 auto;
}
.page {
    padding: 25px 40px;
}
table { width: 100%; border-collapse: collapse; margin-top: 10px; }
th, td { border: 1px solid #000; padding: 6px; font-size: 11pt; }
th { background: #f0f0f0; text-align: center; }
.text-center { text-align: center; }
.judul-section {
    text-align: center;
    font-weight: bold;
    text-transform: uppercase;
    margin-top: 10px;
    margin-bottom: 10px;
    font-size: 14pt;
}
.kop-table { width: 100%; border: none; border-collapse: collapse; margin-bottom: 3px; }
.kop-table td { border: none; vertical-align: middle; }
.kop-table img { width: 80px; height: auto; }
hr { border: 1px solid #000; margin: 5px 0 15px 0; }
.ttd { width: 100%; margin-top: 50px; }
.ttd-right { float: right; text-align: left; }
.ttd-right p { margin: 2px 0; }
</style>
</head>
<body>
    <?php
$logo_path = FCPATH . 'assets/img/default.png';
$logo_base64 = '';
if (file_exists($logo_path)) {
    $logo_base64 = base64_encode(file_get_contents($logo_path));
}
?>

<?php
function render_kop_safe($logo_base64 = '') {
    if (!empty($logo_base64)) {
        echo '
        <table class="kop-table">
            <tr>
                <td style="width:100px;text-align:center;">
                    <img src="data:image/png;base64,' . $logo_base64 . '" alt="Logo">
                </td>
                <td style="text-align:center;line-height:1;">
                    <div style="font-size:13pt;font-weight:bold;">INSTITUT TEKNOLOGI PAGAR ALAM</div>
                    <div style="font-size:13pt;font-weight:bold;">TERAKREDITASI</div>
                    <div style="font-size:11pt;">No. 318/SK/BAN-PT/Ak-PNB/PT/VII/2022</div>
                    <div style="font-size:11pt;">Jln. Masik Siagim No. 75 Simpang Mbacang Kec. Dempo Kota Pagar Alam</div>
                    <div style="font-size:11pt;">Kode Pos 31521, Telp/Fax. (0730) 621916. Website: www.itpa.ac.id</div>
                </td>
            </tr>
        </table>
        <hr>';
    } else {
        echo '
        <div style="text-align:center; line-height:1;">
            <div style="font-size:13pt;font-weight:bold;">INSTITUT TEKNOLOGI PAGAR ALAM</div>
            <div style="font-size:13pt;font-weight:bold;">TERAKREDITASI</div>
            <div style="font-size:11pt;">No. 318/SK/BAN-PT/Ak-PNB/PT/VII/2022</div>
            <div style="font-size:11pt;">Jln. Masik Siagim No. 75 Simpang Mbacang Kec. Dempo Kota Pagar Alam</div>
            <div style="font-size:11pt;">Kode Pos 31521, Telp/Fax. (0730) 621916. Website: www.itpa.ac.id</div>
        </div>
        <hr>';
    }
}
?>

<div class="page">
    <?php render_kop_safe($logo_base64); ?>
    <div class="judul-section">Rekap Dosen Penguji <?= ucfirst($tipe); ?></div>
    <table>
        <thead>
            <tr>
                <th style="width:5%;">No</th>
                <th style="width:15%;">Nama</th>
                <th style="width:30%;">Dosen Pembimbing</th>
                <th style="width:30%;">Dosen Penguji</th>
                <th style="width:15%;">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($rekap)): ?>
                <?php $no = 1; foreach ($rekap as $r): ?>
                    <tr>
                        <td class="text-center"><?= $no++; ?></td>
                        <td class="text-center"><?= $r['nim']; ?><br><?= htmlspecialchars($r['nama_mahasiswa']); ?></td>
                        <td>
                            1. <?= !empty($r['pembimbing_utama']) ? $r['pembimbing_utama'] : '-'; ?><br>
                            2. <?= !empty($r['pembimbing_pendamping']) ? $r['pembimbing_pendamping'] : ''; ?>
                        </td>
                        <td>
                            1. <?= !empty($r['penguji_utama']) ? $r['penguji_utama'] : '-'; ?><br>
                            2. <?= !empty($r['penguji_pendamping']) ? $r['penguji_pendamping'] : ''; ?>
                        </td>
                        <td class="text-center"><?= isset($r['tanggal']) ? tgl_indo($r['tanggal']) : '-'; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5" class="text-center">Tidak ada data seminar ditemukan.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="ttd">
        <div class="ttd-right">
            <p>Pagar Alam, <?= tgl_indo(date('Y-m-d')); ?></p>
            <p>Ketua Program Studi <?= htmlspecialchars($prodi ?? 'Teknik Informatika'); ?></p>
            <br><br><br>
            <p><b><u><?= $kaprodi['ketua_prodi'] ?? '-'; ?></u></b></p>
            <p>NIDN: <?= $kaprodi['nidn_ketua_prodi'] ?? '-'; ?></p>
        </div>
    </div>
</div>
</body>
</html>
