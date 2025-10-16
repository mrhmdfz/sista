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
            <h5 class="card-title">Daftar Jenis Penilaian</h5>
            <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahTipe">
                <i class="bi bi-plus-circle"></i> Tambah Tipe Penilaian
            </a>
        </div>

        <div class="card-body">
            <?php if (!empty($tipe_penilaian)): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle table-bordered table-striped" id="table_penilaian">
                    <thead>
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th>Nama Penilaian</th>
                            <th>Deskripsi</th>
                            <th style="width: 10%;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($tipe_penilaian as $t): ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td class="fw-bold"><?= $t['nama_tipe']; ?></td>
                            <td><?= $t['deskripsi'] ?: '<span class="text-muted fst-italic">Tidak ada deskripsi</span>'; ?>
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="<?= base_url('admin/penilaian/aspek/'.$t['id_tipe']); ?>"
                                        class="btn btn-sm btn-outline-success" title="Lihat Aspek">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= base_url('admin/penilaian/hapus_tipe/'.$t['id_tipe']); ?>"
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Yakin ingin menghapus tipe penilaian ini?');">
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
                <i class="bi bi-info-circle me-2 fs-5"></i>
                <div>Belum ada data tipe penilaian. Tambahkan data baru terlebih dahulu.</div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- MODAL TAMBAH TIPE PENILAIAN -->
<div class="modal fade" id="modalTambahTipe" tabindex="-1" aria-labelledby="modalTambahTipeLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="<?= base_url('admin/penilaian/add_tipe'); ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahTipeLabel">Tambah Tipe Penilaian</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama_tipe" class="form-label">Nama Penilaian</label>
                        <input type="text" class="form-control" id="nama_tipe" name="nama_tipe" required
                            placeholder="Misal: Seminar Proposal">
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"
                            placeholder="Tuliskan deskripsi singkat..."></textarea>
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