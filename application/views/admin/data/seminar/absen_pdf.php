<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Absen Pelaksanaan Ujian <?= ucfirst($seminar['tipe']); ?></title>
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
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #000; padding: 6px; }
    th { background: #f0f0f0; }
    .text-center { text-align: center; }
    .judul-section {
        text-align: center; font-weight: bold; text-transform: uppercase;
        margin-top: 10px; margin-bottom: 10px; font-size: 14pt;
    }
    .kop-table { width: 100%; border: none; border-collapse: collapse; margin-bottom: 3px; }
    .kop-table td { border: none; vertical-align: middle; }
    .kop-table img { width: 80px; height: auto; }
    hr { border: 1px solid #000; margin: 5px 0 15px 0; }
    </style>
</head>
<body>
<?php
// safe render kop: jika logo_base64 kosong, tampilkan tanpa img
function render_kop_safe($logo_base64 = '')
{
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
        // tanpa gambar: tampilkan teks kop saja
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

    <div class="judul-section">Absen Pelaksanaan Ujian <?= ucfirst($seminar['tipe']); ?></div>

    <table style="width: 100%; border-collapse: collapse; border: 0; margin: 0; padding: 0;">
        <tr>
            <td style="border: 0; padding: 0; width: 10%;">NIM</td>
            <td style="border: 0; padding: 0; width: 5%; text-align: center;">:</td>
            <td style="border: 0; padding: 0; width: 85%;"><?= htmlspecialchars($mahasiswa['nim']); ?></td>
        </tr>
        <tr>
            <td style="border: 0; padding: 0;">Nama</td>
            <td style="border: 0; padding: 0; text-align: center;">:</td>
            <td style="border: 0; padding: 0;"><?= htmlspecialchars($mahasiswa['nama']); ?></td>
        </tr>
        <tr>
            <td style="border: 0; padding: 0; vertical-align: top;">Judul</td>
            <td style="border: 0; padding: 0; text-align: center; vertical-align: top;">:</td>
            <td style="border: 0; padding: 0; text-align: justify;"><?= htmlspecialchars($seminar['judul'] ?? '-'); ?></td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Dosen Penguji</th>
                <th>Jabatan</th>
                <th>Tanda Tangan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            // gunakan $roles (dikirim controller)
            $order = ['ketua_penguji','sekretaris','penguji1','penguji2'];
            foreach ($order as $key):
                $d = $roles[$key] ?? ['nama' => '-', 'jabatan' => '-'];
            ?>
            <tr>
                <td class="text-center"><?= $no++; ?></td>
                <td><?= htmlspecialchars($d['nama']); ?></td>
                <td><?= htmlspecialchars($d['jabatan']); ?></td>
                <td>&nbsp;</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div style="width:100%; margin-top:40px;">
        <div style="float:right; text-align:left;">
            <div><?= htmlspecialchars($kota); ?>, ...... ............... <?= date('Y'); ?></div>
            <div style="margin-top:0.5rem;">Ketua Program Studi</div>
            <div><?= htmlspecialchars($mahasiswa['prodi']); ?></div>
            <div style="margin-top:4rem;"><b><u><?= htmlspecialchars($kaprodi['ketua_prodi']); ?></u></b></div>
            <div><b>NIDN: <?= htmlspecialchars($kaprodi['nidn_ketua_prodi']); ?></b></div>
        </div>
    </div>
</div>
</body>
</html>
