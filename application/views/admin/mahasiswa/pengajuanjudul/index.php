<div class="page-content">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h4 class="fw-bold text-primary mb-1">
                <i class="bi bi-journal-text"></i></i> Pengajuan Judul Skripsi
            </h4>
            <p class="text-muted small mb-0">Silahkan ajukan judul skripsi sesuai dengan konsentrasi kamu.</p>
        </div>
    </div>
    <section class="row">
        <div class="col-12">
            <div class="border-0 shadow-sm card">
                <div class="text-white card-header bg-primary">
                    <h5 class="mb-0 text-white">
                        <i class="bi bi-journal-plus"></i> Ajukan Judul Skripsi
                    </h5>
                </div>

                <div class="p-4 card-body">
                    <div class="mb-4 shadow-sm alert alert-light-primary d-flex align-items-center" role="alert">
                        <div class="">
                            <i class="bi bi-person-badge-fill me-3 fs-4"></i>
                        </div>
                        <div>
                            <strong><?= $mahasiswa['nama']; ?></strong><br>
                            <?= $mahasiswa['prodi']; ?> - <?= $mahasiswa['konsentrasi']; ?>
                        </div>
                    </div>
                    <!-- Pembimbing -->
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <div class="border-0 shadow-sm card h-100">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0 fw-bold text-primary">
                                        Pembimbing Utama
                                    </h6>
                                </div>
                                <div class="card-body small">
                                    <?php 
                                        $utama = array_filter($pembimbing, function($pb) {
                                            return strtolower($pb['tipe']) == 'utama';
                                        });
                                        $utama = reset($utama);
                                    ?>
                                    <?php if ($utama): ?>
                                    <div class="mt-3">
                                        <p class="mb-0 fw-semibold"><?= $utama['nama']; ?></p>
                                        <small class="text-muted"><?= $utama['bidang_keahlian']; ?></small>
                                    </div>
                                    <?php else: ?>
                                    <span class="text-muted fst-italic">Belum ada pembimbing utama.</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border-0 shadow-sm card h-100">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0 fw-bold text-success">
                                        Pembimbing Pendamping
                                    </h6>
                                </div>
                                <div class="card-body small">
                                    <?php 
                                        $pendamping = array_filter($pembimbing, function($pb) {
                                            return strtolower($pb['tipe']) == 'pendamping';
                                        });
                                        $pendamping = reset($pendamping);
                                    ?>
                                    <?php if ($pendamping): ?>
                                    <div class="mt-3">
                                        <p class="mb-0 fw-semibold"><?= $pendamping['nama']; ?></p>
                                        <small class="text-muted"><?= $pendamping['bidang_keahlian']; ?></small>
                                    </div>
                                    <?php else: ?>
                                    <span class="text-muted fst-italic">Belum ada pembimbing pendamping.</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php
                    $last_judul = $last_judul ?? null;

                    $semua_acc = (
                        $last_judul &&
                        ($last_judul['status'] == 'Diterima' ||
                        ($last_judul['acc_utama'] == 'Diterima' &&
                        $last_judul['acc_pendamping'] == 'Diterima' &&
                        $last_judul['acc_admin'] == 'Diterima'))
                    );

                    $ada_ditolak = (
                        $last_judul &&
                        ($last_judul['status'] == 'Ditolak' ||
                        $last_judul['acc_utama'] == 'Ditolak' ||
                        $last_judul['acc_pendamping'] == 'Ditolak' ||
                        $last_judul['acc_admin'] == 'Ditolak')
                    );

                    $masih_proses = (
                        $last_judul &&
                        in_array($last_judul['status'], ['Sedang Diajukan'])
                    );
                    ?>
                    <?php if ($semua_acc): ?>
                    <!-- ✅ Semua pihak ACC -->
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-body border-3">
                            <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center">
                                <div class="mb-2 mb-sm-0 me-sm-3 text-success">
                                    <i class="bi bi-mortarboard-fill fs-2"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold text-success mb-1">Selamat! Judul Skripsimu Telah Disetujui 🎉
                                    </h6>
                                    <p class="text-secondary small mb-2">
                                        Semua pembimbing dan kaprodi telah menyetujui judul skripsimu.
                                        Kamu sudah dapat melanjutkan ke tahap <strong>penyusunan proposal dan
                                            pelaksanaan
                                            penelitian</strong>.
                                    </p>
                                    <div
                                        class="bg-success-subtle text-success fw-semibold px-3 py-2 rounded small text-break">
                                        <i class="bi bi-journal-text me-1"></i> <?= $last_judul['judul']; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php elseif ($masih_proses): ?>
                    <!-- ⏳ Masih dalam proses -->
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-body border-3">
                            <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center">
                                <div class="mb-2 mb-sm-0 me-sm-3 text-warning">
                                    <i class="bi bi-hourglass-split fs-2"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold text-warning mb-1">Judul Masih Dalam Proses Persetujuan</h6>
                                    <p class="text-secondary small mb-0">
                                        Tunggu keputusan pembimbing dan kaprodi sebelum mengajukan judul baru.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php elseif ($ada_ditolak): ?>
                    <!-- ❌ Ditolak -->
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-body border-3">
                            <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center">
                                <div class="mb-2 mb-sm-0 me-sm-3 text-danger">
                                    <i class="bi bi-x-octagon fs-2"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold text-danger mb-1">Judul Skripsimu Ditolak</h6>
                                    <p class="text-secondary small mb-2">
                                        Salah satu atau beberapa pihak menolak judulmu. Silakan ajukan judul baru.
                                    </p>
                                    <a href="<?= base_url('mahasiswa/pengajuanjudul') ?>"
                                        class="btn btn-sm btn-outline-danger mt-1">
                                        <i class="bi bi-plus-circle"></i> Ajukan Judul Baru
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form baru -->
                    <form action="<?= base_url('mahasiswa/pengajuanjudul/submit') ?>" method="post" class="mb-4">
                        <div class="mb-3">
                            <label for="judul" class="form-label fw-semibold">Judul Skripsi Baru</label>
                            <textarea name="judul" id="judul" class="form-control" rows="3"
                                placeholder="Masukkan judul skripsi baru..."
                                required><?= set_value('judul'); ?></textarea>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send"></i> Kirim Pengajuan
                            </button>
                        </div>
                    </form>
                    <?php else: ?>
                    <!-- 🆕 Belum pernah ajukan -->
                    <form action="<?= base_url('mahasiswa/pengajuanjudul/submit') ?>" method="post" class="mb-4">
                        <div class="mb-3">
                            <label for="judul" class="form-label fw-semibold">Judul Skripsi</label>
                            <textarea name="judul" id="judul" class="form-control" rows="3"
                                placeholder="Masukkan judul skripsi kamu..."
                                required><?= set_value('judul'); ?></textarea>
                            <small class="text-muted fst-italic">
                                Judul harus relevan dengan bidang keahlian pembimbing.
                            </small>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send"></i> Kirim Pengajuan
                            </button>
                        </div>
                    </form>
                    <?php endif; ?>
                </div>
                <!-- Riwayat Pengajuan Judul -->
                <hr class="my-4">
                <section id="riwayat_judul" class="p-4">
                    <h6 class="mb-3 fw-bold text-primary">
                        <i class="bi bi-clipboard-data"></i> Riwayat Pengajuan Judul
                    </h6>
                    <div class="shadow-sm table-responsive rounded-3">
                        <table id="table_judul" class="table align-middle small table-bordered">
                            <thead class="text-center">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Judul Skripsi</th>
                                    <th>Program Studi</th>
                                    <th>Konsentrasi</th>
                                    <th>Status</th>
                                    <th>Persetujuan</th>
                                    <th>Tanggal Diajukan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($riwayat_judul)): ?>
                                <?php $no = 1; foreach ($riwayat_judul as $r): ?>
                                <tr>
                                    <td class="text-center fw-semibold"><?= $no++; ?></td>
                                    <td>
                                        <span class="fw-semibold"><?= htmlspecialchars($r['judul']); ?></span>
                                    </td>
                                    <td><?= $r['prodi']; ?></td>
                                    <td><?= $r['konsentrasi']; ?></td>

                                    <!-- Status Utama -->
                                    <td class="text-center">
                                        <span class="badge rounded-pill bg-<?= 
                                                        ($r['status'] == 'Sedang Diajukan') ? 'warning text-dark' :
                                                        (($r['status'] == 'Diterima') ? 'success' : 'danger') 
                                                    ?>">
                                            <?= ucfirst($r['status']); ?>
                                        </span>
                                    </td>

                                    <!-- Persetujuan -->
                                    <td class="text-center">
                                        <?php if ($r['status'] == 'Diterima'): ?>
                                        <div class="text-success fw-semibold">
                                            <i class="bi bi-check-circle-fill me-1"></i> Semua Disetujui
                                        </div>
                                        <?php else: ?>
                                        <div class="flex-wrap gap-2 d-flex justify-content-center">

                                            <div class="px-2 py-1 border shadow-sm rounded-3 text-start bg-light">
                                                <span class="small text-secondary d-block">P1</span>
                                                <span class="badge rounded-pill bg-<?= 
                                                                    ($r['acc_utama'] == 'Diterima') ? 'success' :
                                                                    (($r['acc_utama'] == 'Ditolak') ? 'danger' : 'warning text-dark')
                                                                ?>">
                                                    <?= $r['acc_utama'] ?? 'Pending'; ?>
                                                </span>
                                            </div>

                                            <div class="px-2 py-1 border shadow-sm rounded-3 text-start bg-light">
                                                <span class="small text-secondary d-block">P2</span>
                                                <span class="badge rounded-pill bg-<?= 
                                                                    ($r['acc_pendamping'] == 'Diterima') ? 'success' :
                                                                    (($r['acc_pendamping'] == 'Ditolak') ? 'danger' : 'warning text-dark')
                                                                ?>">
                                                    <?= $r['acc_pendamping'] ?? 'Pending'; ?>
                                                </span>
                                            </div>

                                            <div class="px-2 py-1 border shadow-sm rounded-3 text-start bg-light">
                                                <span class="small text-secondary d-block">Admin</span>
                                                <span class="badge rounded-pill bg-<?= 
                                                                    ($r['acc_admin'] == 'Diterima') ? 'success' :
                                                                    (($r['acc_admin'] == 'Ditolak') ? 'danger' : 'warning text-dark')
                                                                ?>">
                                                    <?= $r['acc_admin'] ?? 'Pending'; ?>
                                                </span>
                                            </div>

                                        </div>
                                        <?php endif; ?>
                                    </td>

                                    <!-- Tanggal -->
                                    <td class="text-center text-muted">
                                        <i class="bi bi-calendar-event"></i> <?= tgl_indo($r['created_at']); ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php else: ?>
                                <tr>
                                    <td colspan="7" class="py-4 text-center text-muted">
                                        <i class="mb-1 bi bi-inbox fs-4 d-block"></i>
                                        Belum ada pengajuan judul.
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </div>
</div>
</section>
</div>