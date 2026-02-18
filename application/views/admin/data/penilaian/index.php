<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="order-last col-12 col-md-6 order-md-first">
                <h4>Kelola <?= $title; ?></h4>
                <p class="mb-0 text-muted">Manajemen tipe dan hasil penilaian seminar mahasiswa</p>
            </div>
            <div class="order-first col-12 col-md-6 order-md-last">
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
    <div class="shadow-sm card">
        <div class="flex-wrap card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 card-title">Daftar Jenis Penilaian</h5>
            <div class="mt-2 mt-md-0">
                <!-- <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahTipe">
                    <i class="bi bi-plus-circle"></i> Tambah Tipe
                </a> -->
                <!-- <a href="<?= base_url('admin/penilaian/rekap'); ?>" class="btn btn-success btn-sm">
                    <i class="bi bi-clipboard-data"></i> Rekap Nilai
                </a> -->
                <a href="<?= base_url('admin/penilaian/daftar_nilai'); ?>" class="text-white btn btn-info btn-sm">
                    <i class="bi bi-list-stars"></i> Daftar Nilai Mahasiswa
                </a>
            </div>
        </div>

        <div class="card-body">
            <?php if (!empty($tipe_penilaian)): ?>
            <div class="table-responsive">
                <table class="table align-middle table-hover table-striped text-nowrap" id="table_penilaian">
                    <thead>
                        <tr>
                            <th style="width: 5%;" class="text-center">No</th>
                            <th>Nama Penilaian</th>
                            <th>Deskripsi</th>
                            <th style="width: 10%;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($tipe_penilaian as $t): ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td class="fw-semibold"><?= ucfirst($t['nama_tipe']); ?></td>
                            <td><?= $t['deskripsi'] ?: '<span class="text-muted fst-italic">Tidak ada deskripsi</span>'; ?>
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="<?= base_url('admin/penilaian/aspek/'.$t['id_tipe']); ?>"
                                        class="btn btn-sm btn-outline-success" title="Lihat Aspek">
                                        <i class="bi bi-eye"></i> Edit Aspek
                                    </a>
                                    <!-- <a href="<?= base_url('admin/penilaian/hapus_tipe/'.$t['id_tipe']); ?>"
                                        onclick="return confirm('Yakin ingin menghapus tipe penilaian ini?');"
                                        class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i> Hapus
                                    </a> -->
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
        <div class="shadow-lg modal-content rounded-3">
            <form action="<?= base_url('admin/penilaian/add_tipe'); ?>" method="post">
                <div class="text-white modal-header bg-primary">
                    <h5 class="modal-title" id="modalTambahTipeLabel">Tambah Tipe Penilaian</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- alert peringatan perubahan tipe seminar -->
                    <div class="alert alert-warning d-flex align-items-center" role="alert">
                        <div class="">
                            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                        </div>
                        <div>
                            Pastikan tipe seminar sesuai dengan kampus.
                        </div>
                    </div>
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
                    <button type="button" class="border btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>