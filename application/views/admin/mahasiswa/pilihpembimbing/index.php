<div class="page-heading">
    <h4 class="mb-3 text-primary"><i class="bi bi-person-plus"></i> Pilih Pembimbing Skripsi</h4>
    <p class="text-muted mb-4">Kamu dapat memilih 1 pembimbing <strong>utama</strong> dan 1 pembimbing
        <strong>pendamping</strong>.
    </p>
    <div class="alert border-0 shadow-sm d-flex align-items-center fade show" role="alert"
        style="border-left: 5px solid #3b82f6;">
        <div>
            <strong class="text-primary">Info:</strong> Menampilkan dosen yang sesuai dengan program studi
            <strong><?= $mahasiswa['prodi']; ?></strong> dan konsentrasi
            <strong><?= $mahasiswa['konsentrasi']; ?></strong>.
        </div>
    </div>
    <?php if (!empty($pembimbing)): ?>
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header border-bottom">
            <h5 class="mb-0 text-primary fw-bold">
                <i class="bi bi-person-lines-fill me-2"></i> Status Pembimbing
            </h5>
        </div>
        <div class="card-body px-4 py-3">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr style="">
                            <th class="text-center text-muted" style="width:60px;">No</th>
                            <th class="text-start text-muted">Nama Dosen</th>
                            <th class="text-center text-muted">Tipe</th>
                            <th class="text-center text-muted">Status</th>
                            <th class="text-center text-muted">Tanggal Pengajuan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach ($pembimbing as $p): ?>
                        <?php 
                        $statusClass = [
                            'Disetujui' => 'bg-success text-white',
                            'Ditolak' => 'bg-danger text-white',
                            'Pending' => 'bg-warning '
                        ];
                        $statusText = $p['status'] ?? 'Pending';
                        $badge = $statusClass[$statusText] ?? 'bg-secondary text-white';
                    ?>
                        <tr class="border-bottom">
                            <td class="text-center text-muted"><?= $no++; ?></td>
                            <td class="text-start">
                                <div class="fw-semibold "><?= $p['nama_dosen']; ?></div>
                                <small class="text-muted"><?= $p['bidang_keahlian']; ?></small>
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-pill bg-light  text-capitalize px-3 py-2">
                                    <?= $p['tipe']; ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-pill <?= $badge; ?> px-3 py-2">
                                    <?= $statusText; ?>
                                </span>
                            </td>
                            <td class="text-center text-muted">
                                <?= date('d M Y', strtotime($p['assigned_at'])); ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="alert border shadow-sm text-center py-4">
        <span class="fw-semibold text-secondary">Belum ada pembimbing yang kamu ajukan.</span>
        <br>
        <small class="text-muted">Silakan pilih pembimbing utama dan pendamping terlebih dahulu.</small>
    </div>
    <?php endif; ?>
    <div class="page-heading">
        <h4 class="text-primary mb-3"><i class="bi bi-person-plus"></i> Pilih Pembimbing Skripsi</h4>
        <div class="alert border">
            <i class="bi bi-info-circle-fill me-2"></i>
            Pilih <strong>1 Pembimbing Utama</strong> dan <strong>1 Pembimbing Pendamping</strong> sesuai dengan program
            studimu.
        </div>
        <h5 class="fw-bold mt-4 mb-3">
            <i class="bi bi-star-fill text-warning"></i> Pembimbing Utama
        </h5>
        <div class="row">
            <?php if (empty($dosen_utama)): ?>
            <!-- buat pemberitahuan kalo belum ada pembimbing -->
            <div class="card">
                <div class="card-body text-center">
                    <i class="bi bi-exclamation-triangle-fill text-warning" style="font-size: 2rem;"></i>
                    <h5 class="mt-2">Belum ada dosen utama yang tersedia.</h5>
                    <p class="text-muted">Silakan hubungi admin untuk menambahkan dosen utama.</p>
                </div>
            </div>
            <?php endif; ?>
            <?php foreach ($dosen_utama as $d): ?>
            <?php
            // ambil foto dari users (kolom photo)
            $photo = $d['photo'] ?? null;
            $photo_url = $photo && file_exists(FCPATH . 'uploads/photo/' . $photo)
                ? base_url('uploads/photo/' . $photo)
                : base_url('assets/img/default-profile.jpg');
        ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <img src="<?= $photo_url; ?>" alt="Foto Dosen"
                                class="rounded-circle border border-3 border-primary-subtle"
                                style="width: 100px; height: 100px; object-fit: cover;">
                        </div>
                        <h5 class="fw-bold text-primary mb-1"><?= $d['nama']; ?></h5>
                        <p class="text-muted small mb-1"><?= $d['jabatan']; ?></p>
                        <p class="text-secondary small fst-italic"><?= $d['bidang_keahlian']; ?></p>
                        <div class="badge bg-light mb-3">
                            Kuota tersisa: <strong><?= $d['kuota_sisa'] ?? '0'; ?></strong>
                        </div>

                        <?php if (($d['kuota_sisa'] ?? 0) > 0): ?>
                        <a href="<?= base_url('mahasiswa/pilihpembimbing/pilih/'.$d['id_dosen'].'/utama'); ?>"
                            class="btn btn-sm btn-outline-primary w-100 shadow-sm">
                            <i class="bi bi-check-circle"></i> Pilih Pembimbing Utama
                        </a>
                        <?php else: ?>
                        <div class="badge bg-danger text-white">Kuota Penuh</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <h5 class="fw-bold  mt-4 mb-3">
            <i class="bi bi-person-plus-fill text-success"></i> Pembimbing Pendamping
        </h5>
        <div class="row">
            <?php if (empty($dosen_pendamping)): ?>
            <!-- buat pemberitahuan kalo belum ada pembimbing -->
            <div class="card">
                <div class="card-body text-center">
                    <i class="bi bi-exclamation-triangle-fill text-warning" style="font-size: 2rem;"></i>
                    <h5 class="mt-2">Belum ada dosen pendamping yang tersedia.</h5>
                    <p class="text-muted">Silakan hubungi admin untuk menambahkan dosen pendamping.</p>
                </div>
            </div>
            <?php endif; ?>
            <?php foreach ($dosen_pendamping as $d): ?>
            <?php
            $photo = $d['photo'] ?? null;
            $photo_url = $photo && file_exists(FCPATH . 'uploads/photo/' . $photo)
                ? base_url('uploads/photo/' . $photo)
                : base_url('assets/img/default-profile.jpg');
        ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <img src="<?= $photo_url; ?>" alt="Foto Dosen"
                                class="rounded-circle border border-3 border-success-subtle"
                                style="width: 100px; height: 100px; object-fit: cover;">
                        </div>
                        <h5 class="fw-bold text-success mb-1"><?= $d['nama']; ?></h5>
                        <p class="text-muted small mb-1"><?= $d['jabatan']; ?></p>
                        <p class="text-secondary small fst-italic"><?= $d['bidang_keahlian']; ?></p>
                        <div class="badge bg-light  mb-3">
                            Kuota tersisa: <strong><?= $d['kuota_sisa'] ?? '0'; ?></strong>
                        </div>

                        <?php if (($d['kuota_sisa'] ?? 0) > 0): ?>
                        <a href="<?= base_url('mahasiswa/pilihpembimbing/pilih/'.$d['id_dosen'].'/pendamping'); ?>"
                            class="btn btn-sm btn-outline-success w-100 shadow-sm">
                            <i class="bi bi-person-check"></i> Pilih Pembimbing Pendamping
                        </a>
                        <?php else: ?>
                        <div class="badge bg-danger text-white">Kuota Penuh</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

</div>