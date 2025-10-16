<div class="page-heading">
    <h4 class="fw-bold">
        <i class="bi bi-person-lines-fill"></i> Detail Pembimbing Mahasiswa
    </h4>
</div>
<section class="section">
    <div class="card border-0 shadow-lg rounded-3 overflow-hidden">
        <div class="card-body p-3">
            <!-- Header Mahasiswa -->
            <div class="d-flex flex-column flex-md-row align-items-center mb-4 pb-3 border-bottom">
                <?php 
                    $photo = $user['photo'] ?? null;
                    $photo_url = (!empty($photo) && file_exists(FCPATH.'uploads/photo/'.$photo))
                        ? base_url('uploads/photo/'.$photo)
                        : base_url('assets/img/default-profile.jpg');
                ?>
                <div class="flex-shrink-0 mb-3 mb-md-0">
                    <img src="<?= $photo_url; ?>" alt="Foto Mahasiswa"
                        class="rounded-circle shadow-sm border border-3 border-primary-subtle" width="110" height="110"
                        style="object-fit:cover;">
                </div>
                <div class="ms-md-4 text-center text-md-start">
                    <h4 class="fw-bold mb-1"><?= $detail['nama_mahasiswa']; ?></h4>
                    <p class="text-muted mb-2"><?= $detail['nim']; ?> • <?= $detail['prodi']; ?></p>
                    <span class="badge bg-light text-primary px-3 py-2 shadow-sm">
                        Konsentrasi: <strong><?= $detail['konsentrasi'] ?? '-'; ?></strong>
                    </span>
                </div>
            </div>

            <!-- Informasi Mahasiswa -->
            <div class="row g-3 mb-4">
                <div class="col-md-6 col-lg-4">
                    <div class="info-box p-3 border rounded-3 shadow-sm h-100">
                        <strong class="text-secondary small d-block">Kontak</strong>
                        <span class="fw-semibold"><?= $detail['kontak'] ?? '-'; ?></span>
                    </div>
                </div>
                <div class="col-md-6 col-lg-8">
                    <div class="info-box p-3 border rounded-3 shadow-sm h-100">
                        <strong class="text-secondary small d-block">Alamat</strong>
                        <span class="fw-semibold"><?= $detail['alamat'] ?? '-'; ?></span>
                    </div>
                </div>
            </div>

            <!-- Pembimbing -->
            <div class="row g-4">
                <!-- Pembimbing Utama -->
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100 rounded-3">
                        <div class="card-header bg-gradient-primary text-white d-flex align-items-center">
                            <h6 class="mb-0">Pembimbing Utama</h6>
                        </div>
                        <div class="card-body text-center p-4">
                            <?php if (!empty($detail['pembimbing_utama'])): ?>
                            <h5 class="fw-bold mb-1 text-success"><?= $detail['pembimbing_utama']; ?></h5>
                            <p class="text-muted small mb-2">Bidang Keahlian</p>
                            <p class="small text-secondary fst-italic mb-0">
                                <?= $detail['bidang_utama'] ?? '-'; ?>
                            </p>
                            <?php else: ?>
                            <div class="alert alert-light border-start border-3 border-primary mt-2 mb-0">
                                <i class="bi bi-info-circle"></i>
                                Belum ada pembimbing utama yang disetujui.
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Pembimbing Pendamping -->
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100 rounded-3">
                        <div class="card-header bg-gradient-success text-white d-flex align-items-center">
                            <h6 class="mb-0">Pembimbing Pendamping</h6>
                        </div>
                        <div class="card-body text-center p-4">
                            <?php if (!empty($detail['pembimbing_pendamping'])): ?>
                            <h5 class="fw-bold mb-1 text-primary"><?= $detail['pembimbing_pendamping']; ?></h5>
                            <p class="text-muted small mb-2">Bidang Keahlian</p>
                            <p class="small text-secondary fst-italic mb-0">
                                <?= $detail['bidang_pendamping'] ?? '-'; ?>
                            </p>
                            <?php else: ?>
                            <div class="alert alert-light border-start border-3 border-success mt-2 mb-0">
                                <i class="bi bi-info-circle"></i>
                                Belum ada pembimbing pendamping yang disetujui.
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tombol -->
            <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                <a href="<?= base_url('admin/pembimbing'); ?>" class="btn btn-outline-secondary px-4">
                    <i class="bi bi-arrow-left"></i> Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>
</section>