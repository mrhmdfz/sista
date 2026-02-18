<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Rekap Nilai <?= htmlspecialchars($mahasiswa['nama']); ?></title>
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

    .tembusan {
        position: absolute;
        bottom: 0;
        left: 40px;
        font-size: 10pt;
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
$kota = "Pagar Alam";
$tanggal = date('d F Y');
$seminar = $seminar ?? ['tipe' => 'Proposal'];
$roles = [
    'ketua_penguji' => [
        'nama' => $seminar['pembimbing_utama'] ?? '-',
        'nidn' => $this->Dosen_model->getById($seminar['id_pembimbing_utama'])['nidn'] ?? '-',
        'jabatan' => 'Ketua Penguji'
    ],
    'sekretaris' => [
        'nama' => $seminar['pembimbing_pendamping'] ?? '-',
        'nidn' => $this->Dosen_model->getById($seminar['id_pembimbing_pendamping'])['nidn'] ?? '-',
        'jabatan' => 'Sekretaris'
    ],
    'penguji1' => [
        'nama' => $seminar['penguji_utama'] ?? '-',
        'nidn' => $this->Dosen_model->getById($seminar['id_penguji_utama'])['nidn'] ?? '-',
        'jabatan' => 'Penguji I'
    ],
    'penguji2' => [
        'nama' => $seminar['penguji_pendamping'] ?? '-',
        'nidn' => $this->Dosen_model->getById($seminar['id_penguji_pendamping'])['nidn'] ?? '-',
        'jabatan' => 'Penguji II'
    ],
    'kaprodi' => [
        'nama' => $kaprodi['ketua_prodi'] ?? '-',
        'nidn' => $kaprodi['nidn_ketua_prodi'] ?? '-',
        'jabatan' => 'Ketua Program Studi'
    ],
    'wakil_rektor' => [
        'nama' => 'Dr. Yadi, M.Kom',
        'nidn' => '9876543210',
        'jabatan' => 'Wakil Rektor 1'
    ]
];
?>
    <!-- ================= HALAMAN 1 ================= -->
    <div class="page">
        <?php render_kop($logo_base64); ?>
        <div class="judul-section">
            Berita Acara Pelaksanaan Seminar <?= ucfirst($seminar['tipe']); ?>
        </div>
        <p style="text-align: justify;">
            Pada hari ini ................... Tanggal ................... Bulan ................... Tahun
            ...................
            telah berlangsung Seminar <?= ucfirst($seminar['tipe']); ?> Mahasiswa:
        </p>
        <table style="width: 50%; border: 0; border-collapse: collapse;">
            <tr>
                <td style="border: 0; padding: 0;">NIM</td>
                <td style="border: 0; padding: 0;">:</td>
                <td style="border: 0; padding: 0;"><?= htmlspecialchars($mahasiswa['nim']); ?></td>
            </tr>
            <tr>
                <td style="border: 0; padding: 0;">Nama</td>
                <td style="border: 0; padding: 0;">:</td>
                <td style="border: 0; padding: 0;"><?= htmlspecialchars($mahasiswa['nama']); ?></td>
            </tr>
            <tr>
                <td style="border: 0; padding: 0;">Program Studi</td>
                <td style="border: 0; padding: 0;">:</td>
                <td style="border: 0; padding: 0;"><?= htmlspecialchars($mahasiswa['prodi']); ?></td>
            </tr>
        </table>
        <p>Ujian berlangsung pada pukul <?= $seminar['waktu'] ?? '-'; ?>, dengan dosen penguji sebagai berikut:</p>
        <!-- tabel nilai -->
        <table>
            <thead>
                <tr>
                    <th>Tim Penguji</th>
                    <th>Nama Penguji</th>
                    <th width="25%">Nilai</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total = 0; 
                $jumlah = 0;

                // mapping jabatan ke id_dosen di penilaian
                $jabatan_keys = ['ketua_penguji','sekretaris','penguji1','penguji2'];
                $jabatan_labels = ['Ketua Penguji','Sekretaris','Penguji I','Penguji II'];

                foreach ($jabatan_keys as $i => $key):
                    $nama = $roles[$key]['nama'];
                    
                    // ambil nilai dari penilaian berdasarkan nidn/dosen
                    $nilai_dosen = 0;
                    foreach ($penilaian as $p) {
                        if ($p['id_dosen'] == ($roles[$key]['nidn'] ?? 0) || $p['nama_dosen'] == $nama) {
                            $nilai_dosen = $p['total_nilai'];
                            break;
                        }
                    }

                    $total += $nilai_dosen; 
                    $jumlah++;
                ?>
                <tr>
                    <td><?= $jabatan_labels[$i]; ?></td>
                    <td><?= $nama; ?></td>
                    <td class="text-center"><?= number_format($nilai_dosen, 2); ?></td>
                </tr>
                <?php endforeach; ?>

                <?php
                $rata = $jumlah ? $total/$jumlah : 0;
                $huruf = $rata >= 85 ? 'A' : ($rata >= 80 ? 'B+' : 'B');
                ?>
                <tr>
                    <td colspan="2" style="text-align:right;"><b>TOTAL NILAI</b></td>
                    <td class="text-center"><?= number_format($total, 2); ?></td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align:right;"><b>RATA-RATA</b></td>
                    <td class="text-center"><?= number_format($rata, 2); ?></td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align:right;"><b>NILAI HURUF</b></td>
                    <td class="text-center"><?= $huruf; ?></td>
                </tr>
            </tbody>
        </table>
        <p style="text-align:center; margin-top:5px;">
            <b>DINYATAKAN:</b><br>
            *) DAPAT DILANJUTKAN / DILANJUTKAN BERSYARAT / PERUBAHAN JUDUL
        </p>
        <p style="text-align: justify; margin-top:7px;">
            Dengan demikian berita acara ini dibuat sebagai bukti dari hasil Seminar Proposal Skripsi.
        </p>
        <!-- tanda tangan zig-zag -->
        <div style="line-height:0.5;">
            <p><b>Ketua Penguji</b><span style="margin-left: 11rem;">( ................................... )</span></p>
            <p><b>Sekretaris</b><span style="margin-left:50%; float:right;">( ......................................
                    )</span></p>
            <p><b>Penguji I</b><span style="margin-left: 13rem;">( ................................... )</span></p>
            <p><b>Penguji II</b><span style="margin-left:50%; float:right;">( ......................................
                    )</span></p>
        </div>
        <!-- wakil rektor -->
        <div style="width:100%; margin-top:40px;">
            <div style="float:right; text-align:left;">
                <div><?= $kota; ?>, ...... ............... <?= date('Y'); ?></div>
                <div style="margin-top:0.5rem;">Wakil Rektor I,</div>
                <div style="margin-top:4rem;"><b><u><?= $roles['wakil_rektor']['nama']; ?></u></b></div>
                <div><b><u>NIDN: <?= $roles['wakil_rektor']['nidn']; ?></u></b></div>
            </div>
        </div>
        <!-- <div class="tembusan">
            <b>Tembusan:</b><br>
            - Arsip Fakultas<br>
            - BAAK Universitas<br>
        </div> -->
    </div>
    <!-- ================= HALAMAN 2 ================= -->
    <!-- <div class="page">
        <?php render_kop($logo_base64); ?>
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
                <td style="border: 0; padding: 0; text-align: justify;">
                    <?= htmlspecialchars($seminar['judul'] ?? '-'); ?>
                </td>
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
                <?php $no=1; foreach (['Ketua Penguji','Sekretaris','Penguji I','Penguji II'] as $i => $jab): 
                    $d = array_values($roles)[$i];
                ?>
                <tr>
                    <td class="text-center"><?= $no++; ?></td>
                    <td><?= $d['nama']; ?></td>
                    <td><?= $jab; ?></td>
                    <td>&nbsp;</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div style="width:100%; margin-top:40px;">
            <div style="float:right; text-align:left;">
                <div><?= $kota; ?>, ...... ............... <?= date('Y'); ?></div>
                <div style="margin-top:0.5rem;">Ketua Program Studi</div>
                <div>Teknik Informatika</div>
                <div style="margin-top:4rem;"><b><u><?= $roles['kaprodi']['nama']; ?></u></b></div>
                <div><b><u>NIDN: <?= $roles['kaprodi']['nidn']; ?></u></b></div>
            </div>
        </div>
    </div> -->
    <!-- ================= HALAMAN 3–6: PENILAIAN ================= -->
    <?php
        foreach ($penilaian as $p):
            $d = [
                'nama' => $p['nama_dosen'] ?? '-',
                'nidn' => $p['nidn'] ?? '-',
                // ambil jabatan dari roles
                'jabatan' => array_reduce($roles, function($carry, $item) use ($p) {
                    if ($item['nama'] === $p['nama_dosen']) {
                        return $item['jabatan'];
                    }
                    return $carry;
                }, '-')
            ];
            $nilai_dosen = $p['aspek'] ?? [];
            
            // Hitung total, rata-rata, huruf
            $total = 0;
            $jumlah_bobot = 0;
            foreach($nilai_dosen as $nd) {
                $total += $nd['nilai'];
                $jumlah_bobot++;
            }
            // Tentukan huruf dan keterangan
            if ($total >= 85 && $total <= 100) {
                $huruf = 'A';
            } elseif ($total >= 70 && $total < 85) {
                $huruf = 'B';
            } elseif ($total >= 60 && $total < 70) {
                $huruf = 'C';
            } elseif ($total >= 50 && $total < 60) {
                $huruf = 'D';
            } else {
                $huruf = 'E';
            }
    ?>
    <?php
        if ($mahasiswa['prodi'] == 'Teknik Informatika') {
            $singkatan_prodi = 'TI';
        } elseif ($mahasiswa['prodi'] == 'Teknik Sipil') {
            $singkatan_prodi = 'TS';
        } elseif ($mahasiswa['prodi'] == 'Teknologi Hasil Pertanian') {
            $singkatan_prodi = 'THP';
        } elseif ($mahasiswa['prodi'] == 'Kesejahteraan Sosial') {
            $singkatan_prodi = 'KS';
        }
    ?>
    <div class="page">
        <?php render_kop($logo_base64); ?>
        <div style="text-align:center; font-size:12pt; line-height:1.3;">
            <b><u>PENILAIAN UJIAN <?= htmlspecialchars(strtoupper($seminar['tipe'])); ?></u></b>
            <br>
            <b>No. ..... /<?= htmlspecialchars($singkatan_prodi); ?>/ITPA/VI/<?= date('Y'); ?></b>
        </div>
        <!-- IDENTITAS MAHASISWA TANPA BORDER -->
        <table style="width:100%; border-collapse:collapse; margin-bottom:15px;">
            <tr>
                <td style="width:30%; border:none; padding:0;">Tanggal</td>
                <td style="width:3%; text-align:center; border:none; padding:0;">:</td>
                <td style="width:67%; border:none; padding:0;"><?= tgl_indo(htmlspecialchars($seminar['tanggal'])); ?>
                </td>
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
                <td style="border:none; padding:0; text-align:justify;">
                    <?= htmlspecialchars($seminar['judul'] ?? '-'); ?></td>
            </tr>
            <tr>
                <td style="border:none; padding:0;"><?= htmlspecialchars($d['jabatan']); ?></td>
                <td style="text-align:center; border:none; padding:0;">:</td>
                <td style="border:none; padding:0;"><?= htmlspecialchars($d['nama']); ?></td>
            </tr>
        </table>
        <!-- TABEL NILAI -->
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr>
                    <th style="border:1px solid #000; padding:5px;">NO</th>
                    <th style="border:1px solid #000; padding:5px;">PENILAIAN</th>
                    <th style="border:1px solid #000; padding:5px;">PERSENTASE</th>
                    <th style="border:1px solid #000; padding:5px;">NILAI</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($nilai_dosen)): ?>
                <?php foreach($nilai_dosen as $x => $nd): ?>
                <tr>
                    <td class="text-center" style="border:1px solid #000;"><?= $x+1; ?></td>
                    <td style="border:1px solid #000;"><?= htmlspecialchars($nd['nama_aspek']); ?></td>
                    <td class="text-center" style="border:1px solid #000;"><?= $nd['persentase']; ?></td>
                    <td class="text-center" style="border:1px solid #000;"><?= $nd['nilai']; ?></td>
                </tr>
                <?php endforeach; ?>
                <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center" style="border:1px solid #000;">Belum ada nilai</td>
                </tr>
                <?php endif; ?>
                <!-- TOTAL, RATA-RATA, HURUF -->
                <tr>
                    <td colspan="3" style="border:1px solid #000; text-align:center;"><b>TOTAL NILAI</b></td>
                    <td class="text-center" style="border:1px solid #000;"><?= number_format($total,2); ?></td>
                </tr>
                <tr>
                    <td colspan="3" style="border:1px solid #000; text-align:center;"><b>NILAI HURUF</b></td>
                    <td class="text-center" style="border:1px solid #000;"><?= $huruf; ?></td>
                </tr>
            </tbody>
        </table>
        <!-- TTD SEJAJAR KIRI-KANAN -->
        <table style="width:100%; margin-top:50px; border-collapse:collapse; border:none;">
            <tr>
                <!-- Kiri: Kaprodi -->
                <td style="width:50%; text-align:center; border:none;">
                    Mengetahui,<br>Kaprodi
                    <div style="height:80px;"></div> <!-- ruang tanda tangan -->
                    <u><?= htmlspecialchars($kaprodi['ketua_prodi'] ?? '-'); ?></u><br>
                    NIDN: <?= htmlspecialchars($kaprodi['nidn_ketua_prodi'] ?? '-'); ?>
                </td>
                <!-- Kanan: Ketua Penguji / Jabatan -->
                <td style="width:50%; text-align:center; border:none;">
                    <?= htmlspecialchars($d['jabatan']); ?>
                    <div style="height:80px;"></div> <!-- ruang tanda tangan -->
                    <u><?= $d['nama']; ?></u><br>
                    NIDN: <?= $d['nidn']; ?>
                </td>
            </tr>
        </table>
        <div class="tembusan" style="margin-top:20px;">Tembusan: Wakil Rektor I / BAAK / Arsip</div>
    </div>
    <?php endforeach; ?>
    <!-- ================= HALAMAN 7–10: LEMBAR PERBAIKAN ================= -->
    <?php
    if(!empty($penilaian)):
        foreach($penilaian as $p):
            $d = [
                'nama' => $p['nama_dosen'] ?? '-',
                'nidn' => $p['nidn'] ?? '-',
                // ambil jabatan dari roles
                'jabatan' => array_reduce($roles, function($carry, $item) use ($p) {
                    if ($item['nama'] === $p['nama_dosen']) {
                        return $item['jabatan'];
                    }
                    return $carry;
                }, '-')
            ];
    ?>
    <div class="page">
        <?php render_kop($logo_base64); ?>
        <div class="judul-section">Lembar Perbaikan <?= $seminar['tipe'];?></div>
        <!-- IDENTITAS MAHASISWA TANPA BORDER -->
        <table style="width:100%; border-collapse:collapse; margin-bottom:15px;">
            <tr>
                <td style="width:30%; border:none; padding:0;">Tanggal</td>
                <td style="width:3%; text-align:center; border:none; padding:0;">:</td>
                <td style="width:67%; border:none; padding:0;"><?= tgl_indo(htmlspecialchars($seminar['tanggal'])); ?>
                </td>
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
                <td style="border:none; padding:0; text-align:justify;">
                    <?= htmlspecialchars($seminar['judul'] ?? '-'); ?></td>
            </tr>
            <tr>
                <td style="border:none; padding:0;"><?= htmlspecialchars($d['jabatan']); ?></td>
                <td style="text-align:center; border:none; padding:0;">:</td>
                <td style="border:none; padding:0;"><?= htmlspecialchars($d['nama']); ?></td>
            </tr>
        </table>
        <div style="min-height:400px; border:1px solid #000; padding:10px;">&nbsp;</div>

        <div style="width:100%; display:flex; justify-content:flex-end; margin-top:40px;">
            <div style="display:flex; flex-direction: column; text-align:right;">
                <div><?= $kota; ?>, <?= $tanggal; ?></div>
                <div style="margin-top:0.5rem;"><?= $d['jabatan']; ?></div>
                <div style="margin-top:0.2rem;"><?= htmlspecialchars($mahasiswa['prodi']); ?></div>
                <div style="margin-top:4rem;">
                    <b><u><?= $d['nama']; ?></u></b>
                </div>
            </div>
        </div>
    </div>
    <?php
        endforeach;
    endif;
    ?>
</body>

</html>