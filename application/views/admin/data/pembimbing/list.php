<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="order-last col-12 col-md-6 order-md-1">
                <h4>Kelola <?=$title;?></h4>
            </div>
            <div class="order-first col-12 col-md-6 order-md-2">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?=base_url('admin/dashboard');?>">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?=$title;?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<section class="section">
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h5 class="card-title">
                Daftar Data <?=$title;?>
            </h5>
        </div>
        <div class="card-body">
            <?php if (!empty($pembimbing)): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle table-bordered table-striped" id="table_pembimbing">
                    <thead>
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th style="width: 10%;">NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Pembimbing 1 (Utama)</th>
                            <th>Pembimbing 2 (Pendamping)</th>
                            <th style="width: 10%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($pembimbing as $p): ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td class="fw-bold text-primary"><?= $p['nim']; ?></td>
                            <td><?= $p['nama_mahasiswa']; ?></td>
                            <td>
                                <?php if ($p['pembimbing_utama']): ?>
                                <span class="badge bg-success-subtle text-success px-3 py-2">
                                    <i class="bi bi-person-badge"></i> <?= $p['pembimbing_utama']; ?>
                                </span>
                                <?php else: ?>
                                <span class="text-muted fst-italic">Belum ada</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($p['pembimbing_pendamping']): ?>
                                <span class="badge bg-info-subtle text-info px-3 py-2">
                                    <i class="bi bi-person-plus"></i> <?= $p['pembimbing_pendamping']; ?>
                                </span>
                                <?php else: ?>
                                <span class="text-muted fst-italic">Belum ada</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="<?= base_url('admin/pembimbing/detail/'.$p['id_user']); ?>"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="<?= base_url('admin/pembimbing/hapus/'.$p['id_user']); ?>"
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Yakin ingin menghapus data pembimbing ini?');">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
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
                <div>Belum ada data pembimbing yang disetujui.</div>
            </div>
            <?php endif; ?>
        </div>
    </div>
    </div>