<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6">
                <h4>Hasil Penilaian Tugas Akhir</h4>
            </div>
            <div class="col-12 col-md-6">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Penilaian</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<section class="section">
    <div class="border-0 shadow-sm card">
        <div class="card-body">
            <h5 class="mb-3">
                <i class="bi bi-person-lines-fill"></i>
                Mahasiswa: <strong><?= $mahasiswa['nama']; ?></strong> (<?= $mahasiswa['nim']; ?>)
            </h5>
            <hr>

            <?php if (empty($nilai)): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Belum ada hasil penilaian dari dosen atau kamu masih proses revisi.
            </div>
            <?php else: ?>

            <?php 
                $grouped = [];
                foreach ($nilai as $n) {
                    $grouped[$n['nama_tipe']][] = $n;
                }
            ?>
            <?php foreach ($grouped as $tipe => $list): ?>
            <div class="mb-4">
                <div class="mb-2 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-primary">
                        <i class="bi bi-journal-check"></i> Seminar <?= ucfirst($tipe); ?>
                    </h5>
                    <!-- Tombol cetak PDF per tipe -->
                    <?php 
                        // Ambil id_tipe dari salah satu nilai di list
                        $tipe_id = $list[0]['id_tipe']; 
                    ?>
                    <a target="_blank" href="<?= base_url('mahasiswa/penilaian/export_pdf/'.$tipe_id); ?>" class="mb-3 btn btn-sm btn-primary">
                        <i class="bi bi-printer"></i> Cetak PDF
                    </a>
                </div>
                <div class="row g-3">
                    <?php 
                    $sumTotal = 0; $count = 0;
                    foreach ($list as $n): 
                        $sumTotal += $n['total_nilai'];
                        $count++;
                    ?>
                    <div class="col-lg-6 col-md-12">
                        <div class="border shadow-sm card border-light">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-1 fw-bold">
                                        <i class="bi bi-person-badge"></i> <?= $n['nama_dosen']; ?>
                                    </h6>
                                    <span
                                        class="badge bg-success fs-6"><?= number_format($n['total_nilai'], 2); ?></span>
                                </div>
                                <p class="mb-2 text-muted small">Penilai: <?= $n['nama_dosen']; ?></p>

                                <button class="btn btn-sm btn-outline-primary w-100 toggle-detail"
                                    data-target="#detail-<?= $n['id_nilai']; ?>">
                                    <i class="bi bi-eye"></i> Lihat Rincian Aspek
                                </button>

                                <div id="detail-<?= $n['id_nilai']; ?>" class="mt-3 collapse">
                                    <table class="table table-sm table-bordered">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Aspek</th>
                                                <th class="text-center">Nilai</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($n['detail'] as $d): ?>
                                            <tr>
                                                <td><?= $d['nama_aspek']; ?></td>
                                                <td class="text-center"><?= $d['nilai']; ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <?php if (!empty($n['catatan'])): ?>
                                <div class="mt-3 alert alert-info">
                                    <strong>Masukan dari <?= $n['nama_dosen']; ?>:</strong><br>
                                    <?= nl2br(htmlspecialchars($n['catatan'])); ?>
                                </div>
                                <?php else: ?>
                                <div class="mt-3 alert alert-secondary">
                                    <em>Tidak ada masukan dari <?= $n['nama_dosen']; ?>.</em>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="mt-3">
                    <div class="alert alert-secondary d-flex justify-content-between align-items-center">
                        <span><strong>Rata-rata Nilai:</strong></span>
                        <span class="fw-bold text-primary fs-5"><?= number_format($sumTotal / $count, 2); ?></span>
                    </div>
                </div>
            </div>
            <hr>
            <?php endforeach; ?>

            <?php endif; ?>
        </div>
    </div>
</section>

<script>
document.querySelectorAll('.toggle-detail').forEach(btn => {
    btn.addEventListener('click', () => {
        const target = document.querySelector(btn.dataset.target);
        target.classList.toggle('show');
    });
});
</script>