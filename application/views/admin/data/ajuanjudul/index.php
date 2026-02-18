<div class="border-0 shadow-sm card">
    <div class="text-white card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-clipboard-check"></i> Ajuan Judul Skripsi</h5>
    </div>

    <div class="card-body">
        <div class="mt-3 table-responsive">
            <table id="table_admin_judul" class="table align-middle table-striped table-hover table-bordered small">
                <thead class="text-center">
                    <tr>
                        <th>No</th>
                        <th>Mahasiswa</th>
                        <th>Judul</th>
                        <th>Prodi</th>
                        <th>Status Pembimbing</th>
                        <th>Status</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($pengajuan)): ?>
                    <?php $no = 1; foreach ($pengajuan as $p): ?>
                    <?php
                            $semua_dosen_setuju = (
                                $p['acc_utama'] == 'Diterima' &&
                                $p['acc_pendamping'] == 'Diterima'
                            );

                            $ada_yang_tolak = (
                                $p['acc_utama'] == 'Ditolak' ||
                                $p['acc_pendamping'] == 'Ditolak'
                            );

                            $belum_diproses_admin = (
                                $p['acc_admin'] == null || $p['acc_admin'] == 'Pending'
                            );
                        ?>
                    <tr
                        class="<?= ($p['status'] == 'Diterima') ? 'table-success' : (($p['status'] == 'Ditolak') ? 'table-danger' : ''); ?>">
                        <td class="text-center fw-semibold"><?= $no++; ?></td>

                        <!-- Mahasiswa -->
                        <td>
                            <strong><?= htmlspecialchars($p['nama_mahasiswa']); ?></strong><br>
                            <small class="text-muted"><?= $p['nim']; ?></small>
                        </td>

                        <!-- Judul -->
                        <td class="text-wrap"><?= htmlspecialchars($p['judul']); ?></td>
                        <td>
                            <strong><?= htmlspecialchars($p['prodi']); ?></strong><br>
                            <small class="text-muted"><?= $p['konsentrasi']; ?></small>
                        </td>

                        <!-- Status Pembimbing -->
                        <td class="text-center">
                            <div class="d-flex flex-column align-items-center">
                                <span class="badge rounded-pill bg-<?= 
                                        ($p['acc_utama'] == 'Diterima') ? 'success' : 
                                        (($p['acc_utama'] == 'Ditolak') ? 'danger' : 'warning text-dark') 
                                    ?> mb-1">P1: <?= ucfirst($p['acc_utama'] ?? 'Pending'); ?></span>

                                <span class="badge rounded-pill bg-<?= 
                                        ($p['acc_pendamping'] == 'Diterima') ? 'success' : 
                                        (($p['acc_pendamping'] == 'Ditolak') ? 'danger' : 'warning text-dark') 
                                    ?>">P2: <?= ucfirst($p['acc_pendamping'] ?? 'Pending'); ?></span>
                            </div>
                        </td>

                        <!-- Status Admin -->
                        <?php if ($ada_yang_tolak): ?>
                        <td class="text-center">
                            <span class="badge rounded-pill bg-danger">
                                Ditolak
                            </span>
                        </td>
                        <?php else: ?>
                        <td class="text-center">
                            <span class="badge rounded-pill bg-<?= 
                                    ($p['acc_admin'] == 'Diterima') ? 'success' :
                                    (($p['acc_admin'] == 'Ditolak') ? 'danger' : 'warning text-dark')
                                ?>">
                                <?= ucfirst($p['acc_admin'] ?? 'Pending'); ?>
                            </span>
                        </td>
                        <?php endif; ?>

                        <!-- Aksi -->
                        <td class="text-center">
                            <?php if ($ada_yang_tolak): ?>
                            <span class="text-danger small fw-bold">
                                <i class="bi bi-x-circle"></i> Salah satu dosen menolak
                            </span>

                            <?php elseif ($semua_dosen_setuju && $belum_diproses_admin): ?>
                            <a href="<?= base_url('admin/ajuanjudul/diterima/'.$p['id_judul']); ?>"
                                class="btn btn-sm btn-success me-1" title="Setujui Judul">
                                <i class="bi bi-check-circle"></i>
                            </a>
                            <a href="<?= base_url('admin/ajuanjudul/ditolak/'.$p['id_judul']); ?>"
                                class="btn btn-sm btn-danger" title="Tolak Judul">
                                <i class="bi bi-x-circle"></i>
                            </a>

                            <?php elseif ($p['acc_admin'] == 'Diterima'): ?>
                            <span class="badge bg-success"><i class="bi bi-check2-circle"></i> ACC</span>

                            <?php elseif ($p['acc_admin'] == 'Ditolak'): ?>
                            <span class="badge bg-danger"><i class="bi bi-x-octagon"></i> Ditolak</span>

                            <?php else: ?>
                            <span class="text-muted small fst-italic">
                                <i class="bi bi-hourglass-split"></i> Menunggu ACC Dosen
                            </span>
                            <?php endif; ?>

                            <!-- Tombol tambahan admin -->
                            <div class="mt-2 d-flex justify-content-center gap-2">
                                <button class="text-white btn btn-sm btn-warning" data-bs-toggle="modal"
                                    data-bs-target="#editJudul<?= $p['id_judul']; ?>" title="Ubah Judul">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <?php if ($p['acc_admin'] == 'Diterima'): ?>
                                <a href="<?= base_url('admin/ajuanjudul/acc_judul_pdf/'.$p['id_judul']); ?>"
                                    target="_blank" class="btn btn-sm btn-outline-success" title="Cetak PDF">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                </a>
                                <?php endif; ?>
                                <a href="<?= base_url('admin/ajuanjudul/detail/'.$p['id_judul']); ?>"
                                    class="btn btn-sm btn-outline-primary" title="Lihat Detail">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="<?= base_url('admin/ajuanjudul/delete/'.$p['id_judul']); ?>"
                                    class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Yakin ingin menghapus data ini?');" title="Hapus Judul">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </td>

                    </tr>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="8" class="py-4 text-center text-muted">
                            <i class="bi bi-inbox fs-4"></i><br>
                            Belum ada pengajuan judul skripsi.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php foreach ($pengajuan as $p): ?>
<div class="modal fade" id="editJudul<?= $p['id_judul']; ?>" tabindex="-1" aria-labelledby="editJudulLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="border-0 shadow modal-content">
            <div class="text-white modal-header bg-warning">
                <h5 class="modal-title" id="editJudulLabel"><i class="bi bi-pencil-square"></i> Ubah Judul Skripsi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/ajuanjudul/update_judul'); ?>" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id_judul" value="<?= $p['id_judul']; ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Mahasiswa</label>
                        <input type="text" class="form-control" value="<?= $p['nama_mahasiswa']; ?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul Skripsi</label>
                        <textarea name="judul" class="form-control" rows="3"
                            required><?= htmlspecialchars($p['judul']); ?></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="text-white btn btn-warning">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>