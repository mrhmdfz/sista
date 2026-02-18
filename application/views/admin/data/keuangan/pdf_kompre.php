<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Rekap Honor Seminar Komprehensif - <?= htmlspecialchars($keuangan->nama); ?></title>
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
        margin-top: 10px;
        margin-bottom: 10px;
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

    .ttd {
        width: 100%;
        margin-top: 40px;
    }

    .ttd td {
        border: none;
        text-align: center;
        vertical-align: top;
        padding-top: 40px;
    }
    </style>
</head>

<body>
    <?php
    $logo_path = FCPATH . 'assets/img/default.png';
    $logo_base64 = "data:image/png;base64," . base64_encode(file_get_contents($logo_path));

    function render_kop($logo_base64)
    {
        echo '
        <table class="kop-table">
            <tr>
                <td style="width:100px;text-align:center;">
                    <img src="' . $logo_base64 . '" alt="Logo">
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
    }
    ?>

    <div class="page">
        <?php render_kop($logo_base64); ?>

        <div class="judul-section">REKAPITULASI HONOR SEMINAR KOMPREHENSIF</div>

        <table style="border:none; width:100%; margin-bottom:15px;">
            <tr>
                <td style="border:none;">Nama Dosen</td>
                <td style="border:none;">:</td>
                <td style="border:none;"><?= htmlspecialchars($keuangan->nama); ?></td>
            </tr>
            <tr>
                <td style="border:none;">NIDN</td>
                <td style="border:none;">:</td>
                <td style="border:none;"><?= htmlspecialchars($keuangan->nidn); ?></td>
            </tr>
            <tr>
                <td style="border:none;">Tanggal Cetak</td>
                <td style="border:none;">:</td>
                <td style="border:none;"><?= tgl_indo(date('Y-m-d'));?></td>
            </tr>
        </table>

        <?php
        $total_all = 
            (($keuangan->honor_bimbing ?? 0)*($keuangan->total_bimbing ?? 0)) +
            (($keuangan->honor_uji_kompre ?? 0)*($keuangan->total_uji_kompre ?? 0));
        ?>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Jenis Honor</th>
                    <th>Jumlah</th>
                    <th>Nominal (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-center">1</td>
                    <td>Bimbingan Mahasiswa</td>
                    <td class="text-center"><?= $keuangan->total_bimbing ?? '-'; ?></td>
                    <td class="text-center"><?= number_format($keuangan->honor_bimbing ?? 0, 0, ',', '.'); ?></td>
                </tr>
                <tr>
                    <td class="text-center">2</td>
                    <td>Uji Seminar Komprehensif</td>
                    <td class="text-center"><?= $keuangan->total_uji_kompre ?? '-'; ?></td>
                    <td class="text-center"><?= number_format($keuangan->honor_uji_kompre ?? 0, 0, ',', '.'); ?></td>
                </tr>
                <tr>
                    <td colspan="3" style="text-align:right;"><b>Total Honor</b></td>
                    <td class="text-center"><b>Rp <?= number_format($total_all, 0, ',', '.'); ?></b></td>
                </tr>
            </tbody>
        </table>

        <div style="margin-top:30px; text-align:justify;">
            <p>Demikian rekapitulasi honor ini dibuat berdasarkan kegiatan bimbingan dan seminar komprehensif yang telah
                dilaksanakan. Data ini menjadi dasar pembayaran honorarium dosen yang bersangkutan.</p>
        </div>

        <table class="ttd">
            <tr>
                <td style="width:60%;"></td>
                <td style="width:40%;">
                    Pagar Alam, <?= tgl_indo(date('Y-m-d'));?><br>
                    Wakil Rektor I<br><br><br><br>
                    <b><u>Dr. Yadi, M.Kom</u></b><br>
                    NIDN: 0212128006
                </td>
            </tr>
        </table>
    </div>
</body>

</html>