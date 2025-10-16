<div class="page-heading">
    <div class="page-title mb-4">
        <div class="row">
            <div class="col-md-6">
                <h4><i class="bi bi-journal-text me-2 text-primary"></i>Kelola <?= $title; ?></h4>
                <p class="text-muted small mb-0">Pantau dan kelola seluruh dokumen skripsi serta jurnal mahasiswa.</p>
            </div>
            <div class="col-md-6">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active"><?= $title; ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header border-bottom d-flex justify-content-between align-items-center flex-wrap">
                <h6 class="fw-semibold text-primary mb-0">
                    <i class="bi bi-folder2-open me-2"></i> Daftar Skripsi
                </h6>
                <button class="btn btn-outline-primary btn-sm shadow-sm" onclick="location.reload()">
                    <i class="bi bi-arrow-clockwise me-1"></i> Refresh
                </button>
            </div>

            <div class="card-body">
                <?php if (!empty($skripsi)): ?>
                <div class="mt-4 table-responsive">
                    <table class="table align-middle table-bordered table-striped mb-0" id="table_skripsi">
                        <thead>
                            <tr class="text-center">
                                <th style="width:5%">No</th>
                                <th style="width:10%">NIM</th>
                                <th>Nama Mahasiswa</th>
                                <th>Proposal</th>
                                <th>BAB I-V</th>
                                <th>Skripsi Full</th>
                                <th>Jurnal</th>
                                <th>Terakhir Update</th>
                                <th style="width:10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach ($skripsi as $s): ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td class="fw-bold text-primary"><?= $s['nim']; ?></td>
                                <td><?= $s['nama']; ?></td>

                                <!-- Proposal -->
                                <td class="text-center">
                                    <?php if ($s['proposal']): ?>
                                    <span class="badge bg-success-subtle text-success px-3 py-2">
                                        <i class="bi bi-journal-richtext"></i> Ada
                                    </span>
                                    <?php else: ?>
                                    <span class="text-muted small fst-italic">Kosong</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Bab 1-5 -->
                                <td class="text-center">
                                    <?php if ($s['bab1'] || $s['bab2'] || $s['bab3'] || $s['bab4'] || $s['bab5']): ?>
                                    <span class="badge bg-success-subtle text-success px-3 py-2">
                                        <i class="bi bi-journal-richtext"></i> Ada
                                    </span>
                                    <?php else: ?>
                                    <span class="text-muted small fst-italic">Kosong</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Skripsi Lengkap -->
                                <td class="text-center">
                                    <?php if ($s['skripsi_full']): ?>
                                    <span class="badge bg-success-subtle text-success px-3 py-2">
                                        <i class="bi bi-journal-richtext"></i> Ada
                                    </span>
                                    <?php else: ?>
                                    <span class="text-muted small fst-italic">Kosong</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Jurnal -->
                                <td class="text-center">
                                    <?php if ($s['jurnal']): ?>
                                    <span class="badge bg-success-subtle text-success px-3 py-2">
                                        <i class="bi bi-journal-richtext"></i> Ada
                                    </span>
                                    <?php else: ?>
                                    <span class="text-muted small fst-italic">Kosong</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Update -->
                                <td class="small text-muted text-center">
                                    <?= date('d M Y, H:i', strtotime($s['updated_at'])); ?>
                                </td>

                                <!-- Aksi -->
                                <td class="text-center">
                                    <a href="<?= base_url('admin/skripsi/detail/'.$s['id_mahasiswa']); ?>"
                                        class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-sm">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="alert alert-info text-center mb-0 rounded-3 shadow-sm mt-3">
                    <i class="bi bi-info-circle me-2"></i> Belum ada data skripsi atau jurnal mahasiswa yang diupload.
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>

<style>
.table td,
.table th {
    vertical-align: middle;
}

.text-truncate {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

@media (max-width: 768px) {
    table {
        font-size: 0.85rem;
    }

    .btn {
        font-size: 0.8rem;
    }
}
</style>