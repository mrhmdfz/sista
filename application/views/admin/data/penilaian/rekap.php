<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6">
                <h4>Rekap Nilai Mahasiswa</h4>
            </div>
            <div class="col-12 col-md-6">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Rekap Nilai</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<section class="section">
    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Data Rekap Nilai Mahasiswa</h5>
            <div class="">
                <a href="<?= base_url('admin/penilaian'); ?>" class="btn btn-secondary btn-sm">
                    <i class="bi bi-arrow-left-circle"></i> Kembali
                </a>
                <a href="<?= base_url('admin/penilaian/export_excel'); ?>" class="btn btn-success btn-sm">
                    <i class="bi bi-file-earmark-excel"></i> Export Excel
                </a>
            </div>
        </div>

        <div class="card-body">
            <?php if (!empty($rekap_nilai)): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle small" id="table_rekap">
                    <thead class="table-light text-center">
                        <tr>
                            <th width="5%">No</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Program Studi</th>
                            <th>Tipe Penilaian</th>
                            <th>Rata-rata Nilai</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach($rekap_nilai as $r): ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td><?= $r['nim']; ?></td>
                            <td><?= $r['nama']; ?></td>
                            <td><?= $r['prodi']; ?></td>
                            <td><?= $r['nama_tipe']; ?></td>
                            <td class="text-center fw-semibold"><?= number_format($r['rata_rata'], 2); ?></td>
                            <td class="text-center">
                                <span class="badge bg-<?= ($r['rata_rata'] >= 75) ? 'success' : 'danger'; ?>">
                                    <?= $r['status']; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="alert alert-info d-flex align-items-center" role="alert">
                <div class="">
                    <i class="bi bi-info-circle me-2 fs-5"></i>
                </div>
                <div>Belum ada data nilai mahasiswa.</div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>