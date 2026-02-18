<div class="page-heading">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h4 class="fw-bold text-primary mb-1">
                <i class="bi bi-calendar-event me-2"></i> Jadwal Seminar Saya
            </h4>
            <p class="text-muted small mb-0">
                Berikut jadwal seminar Anda, termasuk pembimbing dan penguji.
            </p>
        </div>
    </div>
    <!-- 🌟 Informasi Seminar Cards (Modern Style) -->
    <div class="row g-3 mb-4">

        <div class="col-12">
            <div class="alert alert-info border-0 shadow-sm rounded-4 d-flex align-items-center p-4 mb-3">
                <div class="">
                    <i class="bi bi-megaphone fs-2 me-3 text-dark"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1 text-dark">Persiapkan Dirimu Sebelum Seminar!</h5>
                    <p class="mb-0 small text-dark">
                        Baca dengan seksama panduan di bawah ini agar seminar kamu berjalan lancar tanpa kendala ✨
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="info-card text-center p-4 shadow-sm rounded-4 border-0 h-100"
                style="background: linear-gradient(135deg, #e3f2fd, #bbdefb);">
                <div
                    class="icon-circle bg-primary d-flex align-items-center justify-content-center text-white mx-auto mb-3">
                    <div class="">
                        <i class="bi bi-clipboard-check fs-3"></i>
                    </div>
                </div>
                <h6 class="fw-bold text-primary mb-2">Berkas & Perlengkapan</h6>
                <p class="text-secondary small mb-0">
                    Bawa draft skripsi, kartu bimbingan, dan flashdisk berisi file presentasi
                </p>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="info-card text-center p-4 shadow-sm rounded-4 border-0 h-100"
                style="background: linear-gradient(135deg, #e8f5e9, #c8e6c9);">
                <div
                    class="icon-circle bg-success text-white mx-auto mb-3 d-flex align-items-center justify-content-center">
                    <div class="">
                        <i class="bi bi-person-badge fs-3"></i>
                    </div>
                </div>
                <h6 class="fw-bold text-success mb-2">Penampilan</h6>
                <p class="text-secondary small mb-0">
                    Kenakan pakaian formal hitam putih, tampil rapi & percaya diri
                </p>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="info-card text-center p-4 shadow-sm rounded-4 border-0 h-100"
                style="background: linear-gradient(135deg, #fff8e1, #ffecb3);">
                <div
                    class="icon-circle bg-warning text-white mx-auto mb-3 d-flex align-items-center justify-content-center">
                    <div class="">
                        <i class="bi bi-lightbulb fs-3"></i>
                    </div>
                </div>
                <h6 class="fw-bold text-warning mb-2">Etika & Sikap</h6>
                <p class="text-secondary small mb-0">
                    Datang 30 menit lebih awal, tenang, dan tanggapi penguji dengan sopan
                </p>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="info-card text-center p-4 shadow-sm rounded-4 border-0 h-100"
                style="background: linear-gradient(135deg, #ffebee, #ffcdd2);">
                <div
                    class="icon-circle bg-danger text-white mx-auto mb-3 d-flex align-items-center justify-content-center">
                    <div class="">
                        <i class="bi bi-heart-fill fs-3"></i>
                    </div>
                </div>
                <h6 class="fw-bold text-danger mb-2">Semangat!</h6>
                <p class="text-secondary small mb-0">
                    Setiap langkah kecilmu menuju gelar sarjana adalah bukti kerja keras
                </p>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="d-flex align-items-center justify-content-between gap-2 px-4 mt-3">
            <div class="">
                <!-- Filter by tipe -->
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
                    <a href="<?= base_url('mahasiswa/seminar'); ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
        <div class="card-body">
            <?php if (!empty($seminar)): ?>
            <div class="table-responsive">
                <table class="table align-middle table-bordered table-striped" id="table_seminar">
                    <thead class="text-center">
                        <tr>
                            <th>Tipe</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Ruang</th>
                            <th>Pembimbing</th>
                            <th>Penguji</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach($seminar as $s): ?>
                        <tr>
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
                                </ul>
                            </td>
                            <td>
                                <ul class="list-unstyled mb-0 small">
                                    <li><span class="badge bg-primary-subtle text-primary">1.
                                            <?= $s['penguji_utama']; ?></span></li>
                                    <li><span class="badge bg-warning-subtle text-warning">2.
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
                <i class="bi bi-info-circle me-2"></i> Tidak ada jadwal seminar dengan tipe ini.
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.icon-circle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 3px 6px rgba(0, 0, 0, 0.15);
}

.info-card {
    transition: all 0.3s ease;
}

.info-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1) !important;
}
</style>