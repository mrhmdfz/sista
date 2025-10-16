<div class="page-heading">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h4 class="fw-bold text-primary mb-1"><i class="bi bi-info-circle me-2"></i> Detail Jadwal Seminar</h4>
            <p class="text-muted small mb-0">Informasi lengkap mengenai jadwal dan dosen penguji.</p>
        </div>
        <a href="<?= base_url('admin/seminar'); ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            <div class="mb-4">
                <h5 class="fw-bold text-primary"><?= $seminar['nama_mahasiswa']; ?></h5>
                <p class="mb-1 text-muted small">NIM: <?= $seminar['nim']; ?></p>
                <p class="mb-0"><strong>Judul:</strong> <?= $seminar['judul']; ?></p>
            </div>

            <table class="table table-bordered align-middle">
                <tbody>
                    <tr>
                        <th style="width:30%">Tipe Seminar</th>
                        <td>Seminar <?= ucfirst($seminar['tipe']); ?></td>
                    </tr>
                    <tr>
                        <th style="width:30%">Pembimbing Utama</th>
                        <td><?= $seminar['pembimbing_utama']; ?></td>
                    </tr>
                    <tr>
                        <th>Pembimbing Pendamping</th>
                        <td><?= $seminar['pembimbing_pendamping']; ?></td>
                    </tr>
                    <tr>
                        <th>Penguji Utama</th>
                        <td><?= $seminar['penguji_utama']; ?></td>
                    </tr>
                    <tr>
                        <th>Penguji Pendamping</th>
                        <td><?= $seminar['penguji_pendamping']; ?></td>
                    </tr>
                    <tr>
                        <th>Tanggal Seminar</th>
                        <td><?= tgl_indo($seminar['tanggal']); ?></td>
                    </tr>
                    <tr>
                        <th>Waktu</th>
                        <td><?= $seminar['waktu']; ?></td>
                    </tr>
                    <tr>
                        <th>Ruang</th>
                        <td><?= $seminar['ruang']; ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.table th {
    background-color: #f8f9fa;
    width: 35%;
}
</style>