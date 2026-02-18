<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Persetujuan Pembimbing <?= htmlspecialchars($mahasiswa['nama']); ?></title>
    <style>
    body {
        font-family: "Times New Roman", Times, serif;
        font-size: 12pt;
        max-width: 700px;
        margin: 0 auto;
    }

    .page {
        page-break-after: always;
        padding: 25px 40px;
        position: relative;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    th,
    td {
        border: 1px solid #000;
        padding: 6px;
    }

    th {
        background: #f0f0f0;
    }

    .text-center {
        text-align: center;
    }

    .judul-section {
        text-align: center;
        font-weight: bold;
        text-transform: uppercase;
        margin: 10px 0;
        font-size: 14pt;
    }

    .kop-table {
        width: 100%;
        border: none;
        border-collapse: collapse;
        margin-bottom: 3px;
    }

    .kop-table td {
        border: none;
        vertical-align: middle;
    }

    .kop-table img {
        width: 80px;
        height: auto;
    }

    hr {
        border: 1px solid #000;
        margin: 5px 0 15px 0;
    }
    </style>
</head>

<body>
    <?php
function render_kop($logo_base64) {
    echo '<table class="kop-table">
        <tr>
            <td style="width:100px;text-align:center;"><img src="data:image/png;base64,'.$logo_base64.'" alt="Logo"></td>
            <td style="text-align:center;line-height:1;">
                <div style="font-size:13pt;font-weight:bold;">INSTITUT TEKNOLOGI PAGAR ALAM</div>
                <div style="font-size:13pt;font-weight:bold;">TERAKREDITASI</div>
                <div style="font-size:11pt;">No. 318/SK/BAN-PT/Ak-PNB/PT/VII/2022</div>
                <div style="font-size:11pt;">Jln. Masik Siagim No. 75 Simpang Mbacang Kec. Dempo Kota Pagar Alam</div>
                <div style="font-size:11pt;">Kode Pos 31521, Telp/Fax. (0730) 621916. Website: www.itpa.ac.id</div>
            </td>
        </tr>
    </table><hr>';
}
?>
    <div class="page">
        <?php render_kop($logo_base64); ?>
        <div class="judul-section">Persetujuan Pembimbing</div>
        <p>Pada hari ini tanggal ..... ................. ....... telah disetujui judul tugas akhir mahasiswa:</p>
        <table style="width:100%; border:0;">
            <tr>
                <td width="15%" style="border:0;">NIM</td>
                <td width="3%" style="border:0;">:</td>
                <td style="border:0;"><?= htmlspecialchars($mahasiswa['nim']); ?></td>
            </tr>
            <tr>
                <td width="15%" style="border:0;">Nama</td>
                <td width="3%" style="border:0;">:</td>
                <td style="border:0;"><?= htmlspecialchars($mahasiswa['nama']); ?></td>
            </tr>
            <tr>
                <td width="25%" style="border:0;">Program Studi</td>
                <td width="3%" style="border:0;">:</td>
                <td style="border:0;"><?= htmlspecialchars($mahasiswa['prodi']); ?></td>
            </tr>
            <tr>
                <td width="15%" style="border:0;">Judul</td>
                <td width="3%" style="border:0;">:</td>
                <td style="border:0; text-align:justify;"><?= htmlspecialchars($judul->judul); ?></td>
            </tr>
        </table>
        <p style="text-align:center; font-weight:bold;">Menyetujui:</p>

        <table style="width:100%; border-collapse:collapse; margin-top:20px;">
            <thead>
                <tr>
                    <th style="width:5%;">No</th>
                    <th style="width:45%;">Pembimbing</th>
                    <th style="width:25%;">Tanda Tangan</th>
                    <th style="width:25%;">Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($pembimbing as $i => $b): ?>
                <tr>
                    <td class="text-center"><?= $i+1; ?></td>
                    <td>
                        <br>
                        <div class="d-flex justify-content-center">
                            <?= htmlspecialchars($b['nama']); ?>
                        </div>
                        <br>
                    </td>
                    <td></td> <!-- ruang tanda tangan -->
                    <td></td> <!-- ruang tanda tangan -->
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- TTD Kaprodi di bawah kanan -->
        <div style="width:100%; margin-top:50px;">
            <div style="float:right; text-align:center;">
                Mengetahui,<br>
                Kaprodi <?= htmlspecialchars($mahasiswa['prodi']); ?><br><br><br><br><br>
                <u><?= htmlspecialchars($kaprodi['ketua_prodi'] ?? '-'); ?></u><br>
                NIDN: <?= htmlspecialchars($kaprodi['nidn_ketua_prodi'] ?? '-'); ?>
            </div>
        </div>


    </div>
</body>

</html>