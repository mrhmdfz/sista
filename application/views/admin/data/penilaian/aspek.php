<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="order-last col-12 col-md-6 order-md-1">
                <h4><?= $title; ?></h4>
            </div>
            <div class="order-first col-12 col-md-6 order-md-2">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/penilaian'); ?>">Penilaian</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?= $tipe['nama_tipe']; ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<section class="section">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title">Aspek Penilaian untuk <span class="text-primary"><?= $tipe['nama_tipe']; ?></span>
            </h5>
            <div class="">
                <a href="<?= base_url('admin/penilaian'); ?>" class="btn btn-secondary btn-sm">
                    <i class="bi bi-arrow-left-circle"></i> Kembali
                </a>
                <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahAspek">
                    <i class="bi bi-plus-circle"></i> Tambah Aspek
                </a>
            </div>
        </div>

        <div class="card-body">
            <?php if (!empty($aspek)): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle table-bordered table-striped">
                    <thead>
                        <tr>
                            <th style="width:5%">No</th>
                            <th>Nama Aspek</th>
                            <th style="width:10%">Bobot (%)</th>
                            <th style="width:10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1; 
                        $total_bobot = 0;
                        foreach ($aspek as $a): 
                            $total_bobot += $a['persentase'];
                        ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td><?= $a['nama_aspek']; ?></td>
                            <td class="text-center fw-bold"><?= $a['persentase']; ?>%</td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="<?= base_url('admin/penilaian/hapus_aspek/'.$a['id_aspek'].'/'.$tipe['id_tipe']); ?>"
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Yakin ingin menghapus aspek ini?');">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <tr class="<?= $total_bobot != 100 ? 'table-warning' : 'table-success'; ?>">
                            <td colspan="2" class="text-end fw-bold">Total Bobot</td>
                            <td class="text-center fw-bold"><?= $total_bobot; ?>%</td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="alert alert-info d-flex align-items-center" role="alert">
                <div class="">
                    <i class="bi bi-info-circle me-2 fs-5"></i>
                </div>
                <div>Belum ada aspek penilaian yang ditambahkan untuk tipe ini.</div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- MODAL TAMBAH ASPEK -->
<div class="modal fade" id="modalTambahAspek" tabindex="-1" aria-labelledby="modalTambahAspekLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="<?= base_url('admin/penilaian/add_aspek/'.$tipe['id_tipe']); ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahAspekLabel">Tambah Aspek Penilaian</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama_aspek" class="form-label">Nama Aspek</label>
                        <input type="text" class="form-control" id="nama_aspek" name="nama_aspek" required>
                    </div>
                    <div class="mb-3">
                        <label for="persentase" class="form-label">Bobot (%)</label>
                        <input type="number" class="form-control" id="persentase" name="persentase" min="1" max="100"
                            required>
                        <small class="text-muted">Pastikan total seluruh bobot adalah 100%</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>