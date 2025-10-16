<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h4>Kelola <?= $title; ?></h4>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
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
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Daftar Kuota Pembimbing</h5>
            <a href="<?= base_url('admin/kuotapembimbing/sync'); ?>" class="btn btn-outline-success btn-sm">
                <i class="bi bi-arrow-repeat"></i> Sinkron Kuota Terpakai
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" id="table_kuota">
                    <thead class="text-center align-middle">
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Nama Dosen</th>
                            <th>Tipe Pembimbing</th>
                            <th>Kuota Terpakai</th>
                            <th>Kuota Total</th>
                            <th>Sisa Kuota</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($dosen as $d): ?>
                        <?php 
                            $sisa = $d['sisa_kuota'];
                            $badge = $sisa > 0 ? 'success' : 'danger';
                            $tipe = ($d['tipe_pembimbing'] == 1) ? 'Utama' : 'Pendamping';
                        ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td><?= $d['nama']; ?></td>
                            <td class="text-center">
                                <span class="badge bg-<?= ($d['tipe_pembimbing'] == 1) ? 'primary' : 'info'; ?>">
                                    <?= $tipe; ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-<?= $badge; ?>"><?= $d['kuota_terpakai']; ?></span>
                            </td>
                            <td class="text-center"><?= $d['kuota_total']; ?></td>
                            <td class="text-center">
                                <span class="badge bg-<?= $badge; ?>">
                                    <?= $sisa > 0 ? $sisa.' tersedia' : 'Penuh'; ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#editKuota<?= $d['id_dosen']; ?>">
                                    <i class="bi bi-pencil"></i>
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

<!-- Modal Edit Kuota -->
<?php foreach ($dosen as $d): ?>
<div class="modal fade" id="editKuota<?= $d['id_dosen']; ?>" tabindex="-1" aria-labelledby="editKuotaLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="editKuotaLabel"><i class="bi bi-pencil-square"></i> Ubah Kuota Pembimbing
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/kuotapembimbing/update'); ?>" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id_dosen" value="<?= $d['id_dosen']; ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Dosen</label>
                        <input type="text" class="form-control" value="<?= $d['nama']; ?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tipe Pembimbing</label>
                        <input type="text" class="form-control"
                            value="<?= ($d['tipe_pembimbing'] == 1) ? 'Utama' : 'Pendamping'; ?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kuota Total</label>
                        <input type="number" class="form-control" name="kuota_total" min="1" max="30"
                            value="<?= $d['kuota_total']; ?>" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>