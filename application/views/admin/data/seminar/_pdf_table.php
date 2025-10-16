<?php
// $data dikirim langsung dari parent (bisa proposal atau komprehensif)

// grupkan data berdasarkan tanggal
$grouped = [];
foreach ($data as $s) {
    $grouped[$s['tanggal']][] = $s;
}
ksort($grouped);
?>

<?php foreach ($grouped as $tanggal => $items): ?>
<table>
    <thead>
        <tr>
            <th style="text-align:left" colspan="5">
                HARI/TANGGAL: <span><?= tgl_indo($tanggal); ?></span>
            </th>
        </tr>
        <tr>
            <th width="5%">WAKTU</th>
            <th width="15%">NIM/NAMA</th>
            <th>JUDUL</th>
            <th width="35%">PENGUJI</th>
            <th width="5%">RUANG</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($items as $s): ?>
        <tr>
            <td><?= $s['waktu']; ?> WIB</td>
            <td><?= $s['nim']; ?><br>/<?= $s['nama_mahasiswa']; ?></td>
            <td style="text-align:left"><?= $s['judul']; ?></td>
            <td style="text-align:left">
                1. <?= $s['pembimbing_utama']; ?><br>
                2. <?= $s['pembimbing_pendamping']; ?><br>
                3. <?= $s['penguji_utama']; ?><br>
                4. <?= $s['penguji_pendamping']; ?>
            </td>
            <td><?= $s['ruang']; ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<br>
<?php endforeach; ?>