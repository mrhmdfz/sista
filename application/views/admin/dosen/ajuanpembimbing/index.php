<div class="page-heading">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h4 class="fw-bold text-primary mb-1">
                <i class="bi bi-person-plus"></i> Pengajuan Pembimbing
            </h4>
            <p class="text-muted small mb-0">Berikut daftar mahasiswa yang mengajukan Anda sebagai pembimbing skripsi.
                Silakan tinjau dan tentukan keputusan Anda.</p>
        </div>
    </div>

    <!-- Info Kuota -->
    <div class="alert alert-secondary shadow-sm border-0 d-flex align-items-center">
        <div>
            <strong>Kuota Pembimbing Anda:</strong><br>
            Total: <?= $kuota['kuota_total'] ?? 0; ?> | Terpakai: <?= $kuota['kuota_terpakai'] ?? 0; ?> |
            Sisa: <span class="fw-bold">
                <?= ($kuota['kuota_total'] ?? 0) - ($kuota['kuota_terpakai'] ?? 0); ?>
            </span>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header  d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-person-lines-fill"></i> Daftar Ajuan</h5>
        </div>

        <div class="card-body my-3">
            <?php if (!empty($ajuan)): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped align-middle text-center"
                    id="table_ajuanpembimbing">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>NIM</th>
                            <th>Prodi</th>
                            <th>Konsentrasi</th>
                            <th>Tipe</th>
                            <th>Status</th>
                            <th>Tanggal Ajuan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach ($ajuan as $a): ?>
                        <?php 
                            $status = strtolower($a['status']);
                            if ($status == 'disetujui') {
                                $badgeClass = 'success';
                            } elseif ($status == 'ditolak') {
                                $badgeClass = 'danger';
                            } else {
                                $badgeClass = 'warning';
                            }
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td class="text-start fw-semibold"><?= $a['nama_mahasiswa']; ?></td>
                            <td><?= $a['nim']; ?></td>
                            <td><?= $a['prodi']; ?></td>
                            <td><?= $a['konsentrasi']; ?></td>
                            <td><span class="badge bg-light text-dark"><?= ucfirst($a['tipe']); ?></span></td>
                            <td><span class="badge bg-<?= $badgeClass; ?>"><?= ucfirst($a['status']); ?></span></td>
                            <td><?= date('d M Y', strtotime($a['assigned_at'])); ?></td>
                            <td>
                                <?php if ($a['status'] == 'Pending'): ?>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="<?= base_url('dosen/ajuanpembimbing/setujui/'.$a['id_pembimbing']); ?>"
                                        class="btn btn-sm btn-success shadow-sm">
                                        <i class="bi bi-check-circle"></i> Setujui
                                    </a>
                                    <a href="<?= base_url('dosen/ajuanpembimbing/tolak/'.$a['id_pembimbing']); ?>"
                                        class="btn btn-sm btn-outline-danger shadow-sm">
                                        <i class="bi bi-x-circle"></i> Tolak
                                    </a>
                                </div>
                                <?php else: ?>
                                <span class="text-muted fst-italic">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size:3rem;"></i>
                <p class="text-muted mt-3">Belum ada ajuan pembimbing saat ini.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>