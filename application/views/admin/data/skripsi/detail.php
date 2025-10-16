<div class="page-heading">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h4 class="fw-bold text-primary mb-1">
                <i class="bi bi-journal-text me-2"></i> Detail Skripsi & Jurnal Mahasiswa
            </h4>
            <p class="text-muted small mb-0">Periksa, kelola file, dan tambahkan catatan untuk mahasiswa.</p>
        </div>
        <a href="<?= base_url('admin/skripsi'); ?>" class="btn btn-outline-secondary btn-sm shadow-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            <!-- Info Mahasiswa -->
            <div class="mb-4 pb-3 border-bottom">
                <h6 class="fw-semibold text-primary mb-1"><?= $mahasiswa['nama']; ?></h6>
                <small class="text-muted d-block">NIM: <?= $mahasiswa['nim']; ?></small>
                <small class="text-muted">Program Studi: <?= $mahasiswa['prodi']; ?></small>
            </div>

            <!-- Dokumen -->
            <?php 
            $files = [
                'proposal' => 'Proposal Penelitian',
                'bab1' => 'Pendahuluan (Bab I)',
                'bab2' => 'Tinjauan Pustaka (Bab II)',
                'bab3' => 'Metodologi (Bab III)',
                'bab4' => 'Hasil & Pembahasan (Bab IV)',
                'bab5' => 'Kesimpulan & Saran (Bab V)',
                'skripsi_full' => 'Skripsi Lengkap',
                'jurnal' => 'Jurnal Penelitian'
            ];
            ?>

            <div class="table-responsive mb-4">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th style="width:25%">Jenis Dokumen</th>
                            <th>Nama File</th>
                            <th style="width:25%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($files as $key => $label): ?>
                        <tr>
                            <td class="fw-semibold"><?= $label; ?></td>
                            <td>
                                <?php if (!empty($skripsi[$key])): ?>
                                <span class="text-success small">
                                    <i class="bi bi-file-earmark-check me-1"></i> <?= $skripsi[$key]; ?>
                                </span>
                                <?php else: ?>
                                <span class="text-muted small fst-italic">Belum diupload</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if (!empty($skripsi[$key])): ?>
                                <a href="<?= base_url('uploads/skripsi/'.$skripsi[$key]); ?>" target="_blank"
                                    class="btn btn-sm btn-outline-primary rounded-pill px-3 me-1">
                                    <i class="bi bi-eye"></i> Lihat
                                </a>
                                <a href="<?= base_url('admin/skripsi/delete_file/'.$mahasiswa['id_user'].'/'.$key); ?>"
                                    onclick="return confirm('Yakin ingin menghapus file ini?');"
                                    class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                    <i class="bi bi-trash"></i> Hapus
                                </a>
                                <?php else: ?>
                                <span class="text-secondary small">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Upload File Pengganti -->
            <div class="card border-0 rounded-4 shadow-sm mb-4 bg-light-subtle">
                <div class="card-body">
                    <h6 class="fw-semibold text-primary mb-3">
                        <i class="bi bi-upload me-2"></i> Upload / Ganti File Dokumen
                    </h6>
                    <form action="<?= base_url('admin/skripsi/update_file/'.$mahasiswa['id_user']); ?>" method="POST"
                        enctype="multipart/form-data">
                        <div class="row g-3">
                            <?php foreach ($files as $key => $label): ?>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small"><?= $label; ?></label>
                                <input type="file" name="<?= $key; ?>" class="form-control form-control-sm">
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="d-flex justify-content-end mt-3">
                            <button type="submit" class="btn btn-primary shadow-sm px-4">
                                <i class="bi bi-save me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Catatan Admin -->
            <form action="<?= base_url('admin/skripsi/update_catatan/'.$mahasiswa['id_user']); ?>" method="POST">
                <div class="form-group">
                    <label class="fw-semibold text-primary mb-2">
                        <i class="bi bi-chat-square-text me-2"></i> Catatan Admin untuk Mahasiswa
                    </label>
                    <textarea name="catatan_admin" rows="4" class="form-control rounded-3"
                        placeholder="Tulis catatan, komentar, atau instruksi revisi di sini..."><?= $skripsi['catatan_admin']; ?></textarea>
                </div>
                <div class="d-flex justify-content-end mt-3">
                    <button type="submit" class="btn btn-success shadow-sm px-4">
                        <i class="bi bi-save me-1"></i> Simpan Catatan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.table th,
.table td {
    vertical-align: middle;
}

.card h6 i {
    vertical-align: middle;
}

@media (max-width: 768px) {
    .page-heading h4 {
        font-size: 1.2rem;
    }

    .btn {
        font-size: 0.8rem;
    }

    table {
        font-size: 0.85rem;
    }
}
</style>