<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6">
                <h4>Hasil Penilaian Tugas Akhir</h4>
            </div>
            <div class="col-12 col-md-6">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('mahasiswa/dashboard'); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Penilaian</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<section class="section">
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h5 class="mb-3">
                <i class="bi bi-person-lines-fill"></i>
                Mahasiswa: <strong><?= $mahasiswa['nama']; ?></strong> (<?= $mahasiswa['nim']; ?>)
            </h5>
            <hr>

            <?php if (empty($nilai)): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Belum ada hasil penilaian dari dosen.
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
                <h5 class="fw-bold mb-3 text-primary">
                    <i class="bi bi-journal-check"></i> Seminar <?= ucfirst($tipe); ?>
                </h5>

                <div class="row g-3">
                    <?php 
              $sumTotal = 0; $count = 0;
              foreach ($list as $n): 
                $sumTotal += $n['total_nilai'];
                $count++;
            ?>
                    <div class="col-lg-6 col-md-12">
                        <div class="card border border-light shadow-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="fw-bold mb-1">
                                        <i class="bi bi-person-badge"></i> <?= $n['nama_dosen']; ?>
                                    </h6>
                                    <span
                                        class="badge bg-success fs-6"><?= number_format($n['total_nilai'], 2); ?></span>
                                </div>
                                <p class="text-muted small mb-2">Penilai: <?= $n['nama_dosen']; ?></p>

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