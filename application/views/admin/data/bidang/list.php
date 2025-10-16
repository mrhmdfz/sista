<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="order-last col-12 col-md-6 order-md-1">
                <h4>Kelola <?= $title; ?></h4>
            </div>
            <div class="order-first col-12 col-md-6 order-md-2">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?= $title; ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<section class="section">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Daftar Data <?= $title; ?></h5>
            <a class="btn btn-outline-primary btn-sm" href="<?= base_url('admin/bidang/add'); ?>">
                <i class="fas fa-plus"></i> Tambah Data
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover" id="table_bidang">
                    <thead class="text-center align-middle">
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Bidang Keahlian</th>
                            <th style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($bidang as $b): ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td><?= $b['bidang_keahlian']; ?></td>
                            <td class="text-center">
                                <a href="<?= base_url('admin/bidang/edit/' . $b['id_bidang']); ?>"
                                    class="btn btn-outline-warning btn-sm" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-outline-danger btn-sm" title="Hapus"
                                    data-bs-toggle="modal" data-bs-target="#hapus<?= $b['id_bidang']; ?>">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- Modal Konfirmasi Hapus -->
<?php foreach ($bidang as $b): ?>
<div class="modal fade" id="hapus<?= $b['id_bidang']; ?>" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hapus Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <h6>Apakah Anda yakin ingin menghapus bidang keahlian <strong><?= $b['bidang_keahlian']; ?></strong>?
                </h6>
            </div>
            <div class="modal-footer justify-content-center">
                <a href="<?= base_url('admin/bidang/delete/' . $b['id_bidang']); ?>" class="btn btn-danger">
                    <i class="fas fa-trash-alt me-1"></i> Hapus
                </a>
                <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">Batal</button>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>