<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="order-last col-12 col-md-6 order-md-1">
                <h4>Detail Pengajuan Tugas Akhir</h4>
            </div>
            <div class="order-first col-12 col-md-6 order-md-2">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/pengajuan'); ?>">Pengajuan TA</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Detail</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<section class="section">
    <div class="border-0 shadow-sm card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Detail Pengajuan Mahasiswa</h5>
            <a href="<?= base_url('admin/pengajuan'); ?>" class="btn btn-light btn-sm">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="mt-3 card-body">
            <h6 class="pb-2 mb-3 fw-bold text-primary border-bottom">Data Mahasiswa</h6>
            <table class="table table-sm table-borderless table-striped">
                <tr>
                    <th width="30%">Nama</th>
                    <td><?= $pengajuan['nama']; ?></td>
                </tr>
                <tr>
                    <th>NIM</th>
                    <td><?= $pengajuan['nim']; ?></td>
                </tr>
                <tr>
                    <th>Program Studi</th>
                    <td><?= $pengajuan['prodi']; ?></td>
                </tr>
                <tr>
                    <th>Konsentrasi</th>
                    <td><?= $pengajuan['konsentrasi']; ?></td>
                </tr>
                <tr>
                    <th>Kontak</th>
                    <td><?= $pengajuan['kontak']; ?></td>
                </tr>
            </table>

            <hr>

            <h6 class="pb-2 mb-3 fw-bold text-primary border-bottom">Berkas Pengajuan</h6>
            <!-- tombol buka link elegan -->
            <?php if (!empty($pengajuan['link_berkas'])): ?>
            <?php if (strpos($pengajuan['link_berkas'], 'http') === false): ?>
                <?php $pengajuan['link_berkas'] = 'https://' . $pengajuan['link_berkas']; ?>
                <?php else : ?>
                <?php $pengajuan['link_berkas'] = $pengajuan['link_berkas']; ?>
            <?php endif; ?>
            <a href="<?= $pengajuan['link_berkas']; ?>" target="_blank" class="mb-3 btn btn-success">
                <i class="bi bi-folder2-open"></i> Periksa Berkas Mahasiswa
            </a>
            <?php else: ?>
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle-fill"></i> Belum ada link berkas yang diunggah oleh mahasiswa.
            </div>
            <?php endif; ?>

            <form action="<?= base_url('admin/pengajuan/update/'.$pengajuan['id_pengajuan']); ?>" method="post">
                <div class="mb-3">
                    <label for="link_berkas" class="form-label fw-semibold">Upload Link Berkas (Google Drive)</label>
                    <textarea name="link_berkas" id="link_berkas" rows="3" class="form-control"
                        placeholder="Masukkan link berkas di Google Drive"><?= $pengajuan['link_berkas']; ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="fw-semibold me-2">Status Pengajuan:<span class="text-danger">*</span></label>
                    <select name="status_pengajuan" class="w-auto form-select d-inline">
                        <option value="Menunggu" <?= ($pengajuan['status_pengajuan']=='Menunggu')?'selected':''; ?>>
                            Menunggu</option>
                        <option value="Disetujui" <?= ($pengajuan['status_pengajuan']=='Disetujui')?'selected':''; ?>>
                            Disetujui</option>
                        <option value="Ditolak" <?= ($pengajuan['status_pengajuan']=='Ditolak')?'selected':''; ?>>
                            Ditolak</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="note" class="form-label fw-semibold">Catatan / Instruksi untuk Mahasiswa
                        (opsional)</label>
                    <textarea name="note" id="note" rows="3" class="form-control"
                        placeholder="Tuliskan catatan/revisi, misal: kurang berkas bendahara."></textarea>
                </div>
                <div class="mt-3 text-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save2"></i> Simpan Semua Perubahan
                    </button>
                </div>
            </form>
            <hr class="my-4">
            <h6 class="pb-2 mb-3 fw-bold text-primary border-bottom">Riwayat Perubahan Pengajuan</h6>
            <?php if (!empty($history)): ?>
            <div class="table-responsive">
                <table class="table table-sm table-striped">
                    <thead>
                        <tr>
                            <th width="20%">Waktu</th>
                            <th width="10%">Aktor</th>
                            <th width="15%">Status</th>
                            <th>Link Berkas</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($history as $h): ?>
                        <tr>
                            <td><?= date('d/m/Y H:i', strtotime($h['created_at'])); ?></td>
                            <td>
                                <?php if ($h['actor'] == 'admin'): ?>
                                <span class="badge bg-primary">Admin</span>
                                <?php else: ?>
                                <span class="badge bg-secondary">Mahasiswa</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($h['status_pengajuan'] == 'Disetujui'): ?>
                                <span class="badge bg-success"><?= htmlspecialchars($h['status_pengajuan']); ?></span>
                                <?php elseif ($h['status_pengajuan'] == 'Ditolak'): ?>
                                <span class="badge bg-danger"><?= htmlspecialchars($h['status_pengajuan']); ?></span>
                                <?php else: ?>
                                <span
                                    class="badge bg-warning text-dark"><?= htmlspecialchars($h['status_pengajuan']); ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($h['link_berkas'])): ?>
                                <a href="<?= ucfirst($h['link_berkas']); ?>" target="_blank">Lihat</a>
                                <?php else: ?>
                                -
                                <?php endif; ?>
                            </td>
                            <td><?= nl2br(ucfirst($h['note'] ?? '-')); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="alert alert-info">Belum ada riwayat perubahan.</div>
            <?php endif; ?>
        </div>
    </div>
</section>