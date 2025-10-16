<div class="page-heading">
    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between flex-wrap mb-4">
        <div class="mb-2">
            <h4 class="mb-1 fw-bold text-primary">
                <i class="bi bi-journal-text me-2"></i> Upload & Monitoring Skripsi
            </h4>
            <p class="text-muted mb-0 small">
                Unggah file skripsi dari proposal hingga bab akhir, dan pantau status revisi Anda di sini.
            </p>
        </div>
        <button type="button" class="btn btn-outline-primary btn-sm shadow-sm align-self-start"
            onclick="location.reload()">
            <i class="bi bi-arrow-clockwise me-1"></i> Refresh
        </button>
    </div>

    <?php 
    $files = [
        'proposal' => 'Proposal Penelitian',
        'bab1' => 'Pendahuluan (Bab I)',
        'bab2' => 'Tinjauan Pustaka (Bab II)',
        'bab3' => 'Metodologi Penelitian (Bab III)',
        'bab4' => 'Hasil & Pembahasan (Bab IV)',
        'bab5' => 'Kesimpulan & Saran (Bab V)',
        'skripsi_full' => 'Naskah Skripsi Lengkap',
        'jurnal' => 'Naskah Jurnal'
    ];
    ?>

    <!-- Status Dokumen -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
                <h6 class="fw-semibold text-primary mb-2 mb-md-0">
                    <i class="bi bi-folder2-open me-2"></i> Status Dokumen Skripsi
                </h6>
                <?php if ($skripsi): ?>
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 small">
                    Terakhir diperbarui:
                    <?= date('d M Y, H:i', strtotime($skripsi['updated_at'] ?? $skripsi['created_at'])); ?>
                </span>
                <?php endif; ?>
            </div>

            <?php if ($skripsi): ?>
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle mb-0">
                    <thead class="bg-light text-primary">
                        <tr class="text-center">
                            <th style="width:30%">Jenis Dokumen</th>
                            <th>Nama File</th>
                            <th style="width:20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($files as $key => $label): ?>
                        <tr>
                            <td class="fw-semibold"><?= $label; ?></td>
                            <td>
                                <?php if (!empty($skripsi[$key])): ?>
                                <span class="text-success small">
                                    <i class="bi bi-check-circle me-1"></i><?= $skripsi[$key]; ?>
                                </span>
                                <?php else: ?>
                                <span class="text-muted fst-italic small">Belum diupload</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if (!empty($skripsi[$key])): ?>
                                <a href="<?= base_url('uploads/skripsi/'.$skripsi[$key]); ?>" target="_blank"
                                    class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-sm">
                                    <i class="bi bi-eye me-1"></i> Lihat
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
            <?php else: ?>
            <div class="alert alert-info text-center rounded-3 shadow-sm mt-3 mb-0">
                <i class="bi bi-info-circle me-2"></i> Belum ada file skripsi yang diupload.
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Catatan Admin -->
    <?php if (!empty($skripsi['catatan_admin'])): ?>
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">
            <h6 class="fw-semibold text-danger mb-3">
                <i class="bi bi-exclamation-circle me-2"></i> Catatan dari Admin
            </h6>
            <div class="p-3 rounded bg-light border-start border-3 border-danger">
                <p class="mb-0 text-muted fst-italic"><?= nl2br($skripsi['catatan_admin']); ?></p>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Form Upload -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
            <h6 class="fw-semibold text-primary mb-0">
                <i class="bi bi-cloud-arrow-up me-2"></i> Upload / Perbarui Dokumen
            </h6>
            <button class="btn btn-sm btn-light border toggle-upload" type="button">
                <i class="bi bi-chevron-down"></i>
            </button>
        </div>
        <div class="card-body upload-section mt-3">
            <form action="<?= base_url('mahasiswa/skripsi/save'); ?>" method="POST" enctype="multipart/form-data"
                class="form form-vertical">
                <div class="row">
                    <?php foreach ($files as $key => $label): ?>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold"><?= $label; ?></label>
                        <input type="file" name="<?= $key; ?>" class="form-control form-control-sm"
                            accept=".pdf, .doc, .docx">
                        <?php if (!empty($skripsi[$key])): ?>
                        <small class="text-success d-block mt-1">
                            <i class="bi bi-check-circle"></i> Sudah ada file:
                            <a href="<?= base_url('uploads/skripsi/'.$skripsi[$key]); ?>" target="_blank"
                                class="text-decoration-underline"><?= $skripsi[$key]; ?></a>
                        </small>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="d-flex justify-content-end mt-3">
                    <button type="submit" class="btn btn-primary shadow-sm px-4 py-2">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Style -->
<style>
.table th,
.table td {
    vertical-align: middle;
}

.table thead th {
    position: sticky;
    top: 0;
    z-index: 1;
}

.upload-section {
    transition: max-height 0.4s ease-in-out, padding 0.4s;
    overflow: hidden;
}

/* Tampilan Mobile */
@media (max-width: 768px) {
    .page-heading h4 {
        font-size: 1.15rem;
    }

    .card {
        margin-bottom: 1rem;
    }

    .btn {
        font-size: 0.85rem;
    }

    table {
        font-size: 0.85rem;
    }

    .table th,
    .table td {
        padding: 0.5rem;
    }

    .toggle-upload {
        padding: 0.2rem 0.5rem;
    }

    .fw-semibold {
        font-size: 0.9rem;
    }
}
</style>

<!-- Script -->
<script>
const toggleBtn = document.querySelector('.toggle-upload');
const uploadSection = document.querySelector('.upload-section');
let open = true;

toggleBtn?.addEventListener('click', () => {
    open = !open;
    if (open) {
        uploadSection.style.maxHeight = '1000px';
        uploadSection.style.padding = '1.5rem';
        toggleBtn.innerHTML = '<i class="bi bi-chevron-down"></i>';
    } else {
        uploadSection.style.maxHeight = '0';
        uploadSection.style.padding = '0';
        toggleBtn.innerHTML = '<i class="bi bi-chevron-right"></i>';
    }
});
</script>