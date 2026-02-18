<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h4>Form Pengajuan Tugas Akhir</h4>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('mahasiswa/dashboard'); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Pengajuan TA</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<section id="pengajuan-ta">
    <div class="row d-flex justify-content-center">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header border-bottom">
                    <h5 class="fw-bold mb-0"><i class="bi bi-file-earmark-text me-2"></i> Pengajuan Tugas Akhir</h5>
                </div>
                <?= validation_errors();?>
                <div class="card-body mt-3">
                    <!-- informasi menunggu disetujui admin -->
                    <?php if ($pengajuan && $pengajuan['status_pengajuan'] == 'Menunggu'): ?>
                    <div class="alert alert-warning d-flex align-items-center" role="alert">
                        <div class="">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        </div>
                        <div>
                            Pengajuan Anda sedang menunggu persetujuan dari admin.
                        </div>
                    </div>
                    <?php elseif ($pengajuan && $pengajuan['status_pengajuan'] == 'Disetujui'): ?>
                    <div class="alert alert-success d-flex align-items-center" role="alert">
                        <div class="">
                            <i class="bi bi-check-circle-fill me-2"></i>
                        </div>
                        <div>
                            Pengajuan Anda telah disetujui oleh admin
                        </div>
                    </div>
                    <?php elseif ($pengajuan && $pengajuan['status_pengajuan'] == 'Ditolak'): ?>
                    <div class="alert alert-danger d-flex align-items-center" role="alert">
                        <div class="">
                            <i class="bi bi-x-circle-fill me-2"></i>
                        </div>
                        <div>
                            Pengajuan ditolak. Silakan periksa kembali berkas yang
                            diunggah dan ajukan ulang.
                        </div>
                    </div>
                    <?php endif; ?>
                    <form action="<?= base_url('mahasiswa/pengajuan/submit'); ?>" method="post"
                        enctype="multipart/form-data" class="form form-vertical">
                        <div class="form-body">

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="fw-semibold">NIM</label>
                                    <input type="text" name="nim" class="form-control"
                                        value="<?= $mahasiswa['nim']; ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="fw-semibold">Nama Lengkap</label>
                                    <input type="text" name="nama" class="form-control"
                                        value="<?= $mahasiswa['nama']; ?>">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="prodi" class="fw-semibold">Program Studi</label>
                                    <select name="prodi" id="prodi" class="form-control">
                                        <option value="">- Pilih Program Studi -</option>
                                        <?php foreach ($prodi as $p): ?>
                                        <option value="<?= $p['nama_prodi']; ?>"
                                            <?= ($mahasiswa['prodi'] == $p['nama_prodi']) ? 'selected' : ''; ?>>
                                            <?= $p['kode_prodi']; ?> - <?= $p['nama_prodi']; ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="konsentrasi" class="fw-semibold">Konsentrasi</label>
                                    <select name="konsentrasi" id="konsentrasi" class="form-control">
                                        <option value="">- Pilih Konsentrasi -</option>
                                        <?php foreach ($konsentrasi as $k): ?>
                                        <option value="<?= $k['konsentrasi']; ?>"
                                            <?= ($mahasiswa['konsentrasi'] == $k['konsentrasi']) ? 'selected' : ''; ?>>
                                            <?= $k['konsentrasi']; ?> - <?= $k['prodi']; ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="fw-semibold">Tempat Lahir</label>
                                    <input type="text" name="tempat_lahir" class="form-control"
                                        value="<?= $mahasiswa['tempat_lahir']; ?>">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="fw-semibold">Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir" class="form-control"
                                        value="<?= $mahasiswa['tanggal_lahir']; ?>">
                                </div>

                                <div class="col-12 mb-3">
                                    <label class="fw-semibold">Alamat</label>
                                    <textarea name="alamat" class="form-control"
                                        rows="3"><?= $mahasiswa['alamat']; ?></textarea>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="fw-semibold">Kontak (HP / WA)</label>
                                    <input type="text" name="kontak" class="form-control"
                                        value="<?= $mahasiswa['kontak']; ?>">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="fw-semibold">Pekerjaan</label>
                                    <input type="text" name="pekerjaan" class="form-control"
                                        value="<?= $pengajuan['pekerjaan'] ?? ''; ?>">
                                </div>
                            </div>

                            <hr class="my-4">

                            <h6 class="fw-bold text-primary mb-3">
                                <i class="bi bi-folder-fill me-2"></i>
                                Link Dokumen Berkas Wajib
                            </h6>
                            <div class="row">
                                <div class="col-md-12 mb-4">
                                    <textarea name="link_berkas" class="form-control" rows="4"
                                        placeholder="Masukkan link berkas di Google Drive"><?= $pengajuan['link_berkas'] ?? ''; ?></textarea>
                                </div>
                            </div>
                            <!-- informasi catatan -->
                            <?php if (!empty($pengajuan['note'])): ?>
                            <div class="alert alert-info">
                                Pesan dari Admin: <?= nl2br(htmlspecialchars($pengajuan['note'])); ?>
                            </div>
                            <?php endif; ?>
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-send-check me-1"></i> Simpan / Kirim Pengajuan
                                </button>
                            </div>
                    </form>
                    <hr class="my-4">
                    <form action="<?= base_url('mahasiswa/pengajuan/add_note'); ?>" method="post">
                        <div class="mb-3">
                            <label for="note" class="form-label fw-semibold text-primary">Kirim
                                Catatan/Pertanyaan ke Admin</label>
                            <textarea name="note" id="note" rows="3" class="form-control"
                                placeholder="Tuliskan catatan, revisi, atau pertanyaan untuk admin..."></textarea>
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send"></i> Kirim Catatan
                            </button>
                        </div>
                    </form>
                    <?php if (!empty($history)): ?>
                    <hr class="my-4">
                    <h6 class="fw-bold text-primary mb-3"><i class="bi bi-clock-history me-2"></i> Riwayat
                        Pengajuan</h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-striped">
                            <thead>
                                <tr>
                                    <th width="25%">Waktu</th>
                                    <th width="14%">Aktor</th>
                                    <th width="14%">Status</th>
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
                                        <span
                                            class="badge bg-success"><?= htmlspecialchars($h['status_pengajuan']); ?></span>
                                        <?php elseif ($h['status_pengajuan'] == 'Ditolak'): ?>
                                        <span
                                            class="badge bg-danger"><?= htmlspecialchars($h['status_pengajuan']); ?></span>
                                        <?php else: ?>
                                        <span
                                            class="badge bg-warning text-dark"><?= htmlspecialchars($h['status_pengajuan']); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= nl2br(htmlspecialchars($h['note'] ?? '-')); ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card-footer bg-light">
                <small class="text-muted">
                    <i class="bi bi-info-circle me-1"></i>
                    Anda dapat mengupload berkas satu per satu. File yang sudah diunggah akan muncul dengan tanda
                    hijau.
                </small>
            </div>
        </div>
    </div>
    </div>
</section>