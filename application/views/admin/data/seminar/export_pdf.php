<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title><?= $title; ?></title>
    <style>
    body {
        font-family: 'Times New Roman', Times, serif;
        font-size: 12pt;
        margin: 30px;
    }

    .kop {
        text-align: center;
        border-bottom: 3px solid #000;
        margin-bottom: 15px;
        padding-bottom: 10px;
    }

    .kop img {
        float: left;
        width: 80px;
        margin-right: 15px;
    }

    .kop h2,
    .kop h3,
    .kop p {
        margin: 0;
        padding: 0;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    table th,
    table td {
        border: 1px solid #000;
        padding: 6px;
        text-align: center;
        font-size: 11pt;
    }

    table th {
        background-color: #f2f2f2;
    }

    .ttd {
        margin-top: 10px;
        width: 100%;
        text-align: right;
    }

    .ttd p {
        margin: 0;
    }
    </style>
</head>

<?php
$logo_path = FCPATH . 'assets/img/default.png';
$logo_base64 = '';
if (file_exists($logo_path)) {
    $logo_base64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logo_path));
}
?>

<body>

    <?php if (!empty($proposal)): ?>
    <!-- Kop Surat -->
    <div class="kop" style="text-align:center; margin-bottom:20px;">
        <img src="<?= $logo_base64; ?>" alt="Logo ITPA" style="width:80px;">
        <h2>Institut Teknologi Pagar Alam</h2>
        <h3>TEKNIK INFORMATIKA</h3>
        <p>Jl. Masik Siagim No. 75, Pagar Alam | Telp: (021) 123-1234 | Email: itpa@itpa.ac.id</p>
    </div>
    <h4 style="text-align:center; margin-bottom:10px; text-decoration: underline;">JADWAL SEMINAR PROPOSAL</h4>
    <?php $data = $proposal; include(APPPATH . 'views/admin/data/seminar/_pdf_table.php'); ?>
    <!-- Tanda Tangan -->
    <div class="ttd">
        <p>Pagar Alam, <?= tgl_indo(date('Y-m-d')); ?></p>
        <p>Ketua Program Studi <?= htmlspecialchars($prodi ?? ''); ?></p>
        <img src="<?= $logo_base64; ?>" alt="Logo ITPA" style="margin-top:10px; width:125px;">
        <p style="margin-top:20px; font-weight:bold; text-decoration:underline;">
            <?= htmlspecialchars($kaprodi['ketua_prodi']); ?>
        </p>
        <p style="font-weight:bold; text-decoration:underline;">
            NIDN: <?= htmlspecialchars($kaprodi['nidn_ketua_prodi']); ?>
        </p>
    </div>
    <?php endif; ?>

    <?php if (!empty($hasil)): ?>
    <div style="page-break-before: always;"></div> <!-- ⬅️ buat lembar baru -->
    <!-- Kop Surat -->
    <div class="kop" style="text-align:center; margin-bottom:20px;">
        <img src="<?= $logo_base64; ?>" alt="Logo ITPA" style="width:80px;">
        <h2>Institut Teknologi Pagar Alam</h2>
        <h3>TEKNIK INFORMATIKA</h3>
        <p>Jl. Masik Siagim No. 75, Pagar Alam | Telp: (021) 123-1234 | Email: itpa@itpa.ac.id</p>
    </div>
    <h4 style="text-align:center; margin-bottom:10px; text-decoration: underline;">JADWAL SEMINAR HASIL</h4>
    <?php $data = $hasil; include(APPPATH . 'views/admin/data/seminar/_pdf_table.php'); ?>
    <!-- Tanda Tangan -->
    <div class="ttd">
        <p>Pagar Alam, <?= tgl_indo(date('Y-m-d')); ?></p>
        <p>Ketua Program Studi <?= htmlspecialchars($prodi ?? ''); ?></p>
        <img src="<?= $logo_base64; ?>" alt="Logo ITPA" style="margin-top:10px; width:125px;">
        <p style="margin-top:20px; font-weight:bold; text-decoration:underline;">
            <?= htmlspecialchars($kaprodi['ketua_prodi']); ?>
        </p>
        <p style="font-weight:bold; text-decoration:underline;">
            NIDN: <?= htmlspecialchars($kaprodi['nidn_ketua_prodi']); ?>
        </p>
    </div>
    <?php endif; ?>
    <?php if (!empty($komprehensif)): ?>
    <div style="page-break-before: always;"></div> <!-- ⬅️ buat lembar baru -->
    <!-- Kop Surat -->
    <div class="kop" style="text-align:center; margin-bottom:20px;">
        <img src="<?= $logo_base64; ?>" alt="Logo ITPA" style="width:80px;">
        <h2>Institut Teknologi Pagar Alam</h2>
        <h3>TEKNIK INFORMATIKA</h3>
        <p>Jl. Masik Siagim No. 75, Pagar Alam | Telp: (021) 123-1234 | Email: itpa@itpa.ac.id</p>
    </div>
    <h4 style="text-align:center; margin-bottom:10px; text-decoration: underline;">JADWAL SEMINAR KOMPREHENSIF</h4>
    <?php $data = $komprehensif; include(APPPATH . 'views/admin/data/seminar/_pdf_table.php'); ?>
    <!-- Tanda Tangan -->
    <div class="ttd">
        <p>Pagar Alam, <?= tgl_indo(date('Y-m-d')); ?></p>
        <p>Ketua Program Studi <?= htmlspecialchars($prodi ?? ''); ?></p>
        <img src="<?= $logo_base64; ?>" alt="Logo ITPA" style="margin-top:10px; width:125px;">
        <p style="margin-top:20px; font-weight:bold; text-decoration:underline;">
            <?= htmlspecialchars($kaprodi['ketua_prodi']); ?>
        </p>
        <p style="font-weight:bold; text-decoration:underline;">
            NIDN: <?= htmlspecialchars($kaprodi['nidn_ketua_prodi']); ?>
        </p>
    </div>
    <?php endif; ?>
</body>

</html>