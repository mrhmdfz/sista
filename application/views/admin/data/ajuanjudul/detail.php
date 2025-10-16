<div class="page-content">
    <section class="row">
        <div class="col-12">
            <div class="border-0 shadow-sm card">
                <div class="text-white card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-journal-text"></i> Detail Pengajuan Judul</h5>
                    <a href="<?= base_url('admin/ajuanjudul'); ?>" class="btn btn-primary btn-sm">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>

                <div class="p-4 card-body">

                    <!-- Info Mahasiswa -->
                    <div class="alert alert-light-primary border-start border-3 border-primary">
                        <strong><?= $judul['nama_mahasiswa']; ?></strong> (<?= $judul['nim']; ?>)<br>
                        <span><?= $judul['prodi']; ?> - <?= $judul['konsentrasi']; ?></span>
                    </div>

                    <div class="mb-4 border card-body">
                        <h6 class="fw-bold text-primary"><i class="bi bi-bookmark-check"></i> Judul Skripsi</h6>
                        <p class="mb-2"><?= htmlspecialchars($judul['judul']); ?></p>
                        <span class="badge bg-<?= 
                            ($judul['status'] == 'Sedang Diajukan') ? 'warning text-dark' :
                            (($judul['status'] == 'Diterima') ? 'success' : 'danger') 
                        ?>">
                            <?= ucfirst($judul['status']); ?>
                        </span>
                    </div>

                    <hr>
                    <!-- Info Pembimbing -->
                    <div class="mb-4 row">
                        <div class="col-md-6">
                            <div class="border-0 shadow-sm card">
                                <div class="card-header bg-light">
                                    <strong> Pembimbing Utama</strong>
                                </div>
                                <div class="card-body small">
                                    <div class="mt-3">
                                        <?= $judul['pembimbing_utama'] ?: '<span class="text-muted">Belum ada</span>'; ?><br>
                                        <small class="text-muted"><?= $judul['bidang_utama']; ?></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border-0 shadow-sm card">
                                <div class="card-header bg-light">
                                    <strong>Pembimbing Pendamping</strong>
                                </div>
                                <div class="card-body small">
                                    <div class="mt-3">
                                        <?= $judul['pembimbing_pendamping'] ?: '<span class="text-muted">Belum ada</span>'; ?><br>
                                        <small class="text-muted"><?= $judul['bidang_pendamping']; ?></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Status ACC -->
                    <div class="mb-3 table-responsive">
                        <table class="table text-center table-bordered small">
                            <thead>
                                <tr>
                                    <th>Pembimbing Utama</th>
                                    <th>Pembimbing Pendamping</th>
                                    <th>Admin / Kaprodi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <span class="badge bg-<?= 
                                            ($judul['acc_utama'] == 'Diterima') ? 'success' :
                                            (($judul['acc_utama'] == 'Ditolak') ? 'danger' : 'warning text-dark'); ?>">
                                            <?= $judul['acc_utama'] ?? 'Pending'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= 
                                            ($judul['acc_pendamping'] == 'Diterima') ? 'success' :
                                            (($judul['acc_pendamping'] == 'Ditolak') ? 'danger' : 'warning text-dark'); ?>">
                                            <?= $judul['acc_pendamping'] ?? 'Pending'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= 
                                            ($judul['acc_admin'] == 'Diterima') ? 'success' :
                                            (($judul['acc_admin'] == 'Ditolak') ? 'danger' : 'warning text-dark'); ?>">
                                            <?= $judul['acc_admin'] ?? 'Pending'; ?>
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Tombol Aksi -->
                    <?php
                        $semua_dosen_setuju = (
                            $judul['acc_utama'] == 'Diterima' &&
                            $judul['acc_pendamping'] == 'Diterima'
                        );

                        $ada_yang_tolak = (
                            $judul['acc_utama'] == 'Ditolak' ||
                            $judul['acc_pendamping'] == 'Ditolak'
                        );

                        $belum_diproses_admin = (
                            $judul['acc_admin'] == null || $judul['acc_admin'] == 'Pending'
                        );
                    ?>

                    <?php if ($ada_yang_tolak): ?>
                        <div class="mt-4 text-center alert alert-danger">
                            <i class="bi bi-x-circle"></i> Salah satu pihak menolak judul ini.
                        </div>

                    <?php elseif ($semua_dosen_setuju && $belum_diproses_admin): ?>
                        <div class="mt-4 text-center">
                            <a href="<?= base_url('admin/ajuanjudul/diterima/'.$judul['id_judul']); ?>" class="btn btn-success">
                                <i class="bi bi-check-circle"></i> Setujui
                            </a>
                            <a href="<?= base_url('admin/ajuanjudul/ditolak/'.$judul['id_judul']); ?>" class="btn btn-danger">
                                <i class="bi bi-x-circle"></i> Tolak
                            </a>
                        </div>

                    <?php elseif ($judul['acc_admin'] == 'Diterima'): ?>
                        <div class="mt-4 text-center alert alert-success">
                            <i class="bi bi-check2-circle"></i> Judul ini telah disetujui oleh Admin / Kaprodi.
                        </div>

                    <?php elseif ($judul['acc_admin'] == 'Ditolak'): ?>
                        <div class="mt-4 text-center alert alert-danger">
                            <i class="bi bi-x-octagon"></i> Judul ini telah ditolak oleh Admin / Kaprodi.
                        </div>

                    <?php else: ?>
                        <div class="mt-4 text-center alert alert-warning">
                            <i class="bi bi-hourglass-split"></i> Menunggu hasil persetujuan pembimbing.
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </section>
</div>
