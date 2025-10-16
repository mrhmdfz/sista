<div class="page-content">
    <section class="row">
        <div class="col-12">
            <div class="border-0 shadow-sm card">
                <div class="text-white card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-journal-text"></i> Detail Ajuan Judul</h5>
                    <a href="<?= base_url('dosen/ajuanjudul') ?>" class="btn btn-primary btn-sm">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
                <div class="p-3 card-body">
                    <div class="shadow-sm alert alert-light-primary">
                        <strong><?= $judul['nama_mahasiswa']; ?></strong> (<?= $judul['nim']; ?>)<br>
                        <span><?= $judul['prodi']; ?> - <?= $judul['konsentrasi']; ?></span>
                    </div>
                    <div class="mb-4 border card-body">
                        <h6 class="fw-bold text-primary"><i class="bi bi-bookmark-check"></i> Judul Skripsi</h6>
                        <p class="mb-2 fw-semibold"><?= $judul['judul']; ?></p>
                        <span class="badge bg-<?= 
                            ($judul['status'] == 'Sedang Diajukan') ? 'warning' :
                            (($judul['status'] == 'Diterima') ? 'success' : 'danger') 
                        ?>">
                            <?= ucfirst($judul['status']); ?>
                        </span>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="border-0 shadow-sm card">
                                <div class="card-header">
                                    <h6 class="mb-0 fw-bold">Pembimbing Utama</h6>
                                </div>
                                <div class="card-body small">
                                    <?php if ($judul['pembimbing_utama']): ?>
                                        <div class="mt-3">
                                            <p class="mb-1 fw-semibold"><?= $judul['pembimbing_utama']; ?></p>
                                            <small class="text-muted"><?= $judul['bidang_utama']; ?></small>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted">Belum ada pembimbing utama aktif.</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border-0 shadow-sm card">
                                <div class="card-header">
                                    <h6 class="mb-0 fw-bold"> Pembimbing Pendamping</h6>
                                </div>
                                <div class="card-body small">
                                    <?php if ($judul['pembimbing_pendamping']): ?>
                                        <div class="mt-3">
                                            <p class="mb-1 fw-semibold"><?= $judul['pembimbing_pendamping']; ?></p>
                                            <small class="text-muted"><?= $judul['bidang_pendamping']; ?></small>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted">Belum ada pembimbing pendamping aktif.</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered small">
                            <thead>
                                <tr class="text-center">
                                    <th>Pembimbing Utama</th>
                                    <th>Pembimbing Pendamping</th>
                                    <th>Admin / Kaprodi</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                <tr>
                                    <td>
                                        <span class="badge bg-<?= ($judul['acc_utama'] == 'Diterima') ? 'success' : (($judul['acc_utama'] == 'Ditolak') ? 'danger' : 'warning'); ?>">
                                            <?= $judul['acc_utama'] ?? 'Pending'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= ($judul['acc_pendamping'] == 'Diterima') ? 'success' : (($judul['acc_pendamping'] == 'Ditolak') ? 'danger' : 'warning'); ?>">
                                            <?= $judul['acc_pendamping'] ?? 'Pending'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= ($judul['acc_admin'] == 'Diterima') ? 'success' : (($judul['acc_admin'] == 'Ditolak') ? 'danger' : 'warning'); ?>">
                                            <?= $judul['acc_admin'] ?? 'Pending'; ?>
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Tombol Aksi -->
                    <?php
                    // Konversi tipe numerik dari dosen menjadi teks
                    $tipe_dosen = ($dosen['tipe_pembimbing'] == 1) ? 'utama' : 'pendamping';

                    // Tentukan apakah tombol boleh tampil
                    $isUtama = (
                        ($judul['acc_utama'] != 'Diterima' && $judul['acc_utama'] != 'Ditolak')
                        && $tipe_dosen == 'utama'
                    );

                    $isPendamping = (
                        ($judul['acc_pendamping'] != 'Diterima' && $judul['acc_pendamping'] != 'Ditolak')
                        && $tipe_dosen == 'pendamping'
                    );
                    ?>
                    <?php if ($isUtama || $isPendamping): ?>
                        <div class="mt-3 text-center">
                            <a href="<?= base_url('dosen/ajuanjudul/diterima/'.$judul['id_judul']); ?>" class="btn btn-success btn-sm">
                                <i class="bi bi-check-circle"></i> Setujui Judul
                            </a>
                            <a href="<?= base_url('dosen/ajuanjudul/ditolak/'.$judul['id_judul']); ?>" class="btn btn-danger btn-sm">
                                <i class="bi bi-x-circle"></i> Tolak Judul
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="mt-3 text-center alert alert-success">
                            <i class="bi bi-check2-circle"></i> Judul ini sudah disetujui.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</div>
