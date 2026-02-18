<div class="page-heading">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h4 class="fw-bold text-primary mb-1">
                <i class="bi bi-calendar-check me-2"></i> Jadwal Seminar Saya
            </h4>
            <p class="text-muted small mb-0">Lihat jadwal seminar di mana Anda menjadi pembimbing atau penguji.</p>
        </div>
        <!-- Filter -->
        <form method="get" class="d-flex align-items-center gap-2">
            <label for="tipe">Filter: </label>
            <select name="tipe" class="form-select form-select-sm me-2" onchange="this.form.submit()">
                <option value="">Semua Tipe</option>
                <option value="proposal" <?= $filter == 'proposal' ? 'selected' : '' ?>>Seminar Proposal
                </option>
                <option value="hasil" <?= $filter == 'hasil' ? 'selected' : '' ?>>Seminar Hasil
                </option>
                <option value="komprehensif" <?= $filter == 'komprehensif' ? 'selected' : '' ?>>Ujian
                    Komprehensif
                </option>
            </select>
            <?php if ($filter): ?>
            <a href="<?= base_url('dosen/seminar'); ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            <?php if (!empty($seminar)): ?>
            <div class="table-responsive">
                <table class="table align-middle table-bordered table-striped" id="table_seminar">
                    <thead class="text-center">
                        <tr>
                            <th>No</th>
                            <th>Mahasiswa</th>
                            <th>Judul</th>
                            <th>Tipe</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Ruang</th>
                            <th>Tim Penguji</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach($seminar as $s): ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td><strong><?= $s['nama_mahasiswa']; ?></strong><br><small
                                    class="text-muted"><?= $s['nim']; ?></small></td>
                            <td><?= $s['judul']; ?></td>
                            <td class="text-center text-capitalize"><?= $s['tipe']; ?></td>
                            <td class="text-center"><?= tgl_indo($s['tanggal']); ?></td>
                            <td class="text-center"><?= $s['waktu']; ?></td>
                            <td class="text-center"><?= $s['ruang']; ?></td>
                            <td>
                                <ul class="list-unstyled mb-0 small">
                                    <li><span class="badge bg-success-subtle text-success">1.
                                            <?= $s['pembimbing_utama']; ?></span></li>
                                    <li><span class="badge bg-info-subtle text-info">2.
                                            <?= $s['pembimbing_pendamping']; ?></span></li>
                                    <li><span class="badge bg-primary-subtle text-primary">3.
                                            <?= $s['penguji_utama']; ?></span></li>
                                    <li><span class="badge bg-warning-subtle text-warning">4.
                                            <?= $s['penguji_pendamping']; ?></span></li>
                                </ul>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="alert alert-info text-center">
                <i class="bi bi-info-circle me-2"></i> Belum ada jadwal seminar yang melibatkan Anda.
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>