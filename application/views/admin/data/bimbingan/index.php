<div class="page-heading">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-1 fw-bold text-primary">
                Monitoring Bimbingan
            </h4>
            <p class="text-muted mb-0">Pantau seluruh aktivitas bimbingan antara mahasiswa dan dosen secara real-time.
            </p>
        </div>
        <button type="button" class="btn btn-outline-primary btn-sm px-3 shadow-sm" onclick="location.reload()">
            <i class="bi bi-arrow-clockwise me-1"></i> Refresh
        </button>
    </div>
    <?php
    $cards = [
        [
            'icon' => 'bi-person-workspace',
            'color' => 'primary',
            'bg'    => 'primary-subtle',
            'label' => 'Total Dosen Aktif',
            'value' => count(array_unique(array_column($bimbingan, 'nama_dosen')))
        ],
        [
            'icon' => 'bi-mortarboard',
            'color' => 'success',
            'bg'    => 'success-subtle',
            'label' => 'Total Mahasiswa Bimbingan',
            'value' => count(array_unique(array_column($bimbingan, 'nama_mahasiswa')))
        ],
        [
            'icon' => 'bi-chat-dots',
            'color' => 'info',
            'bg'    => 'info-subtle',
            'label' => 'Total Pesan Terkirim',
            'value' => array_sum(array_column($bimbingan, 'total_chat'))
        ],
    ];
    ?>
    <!-- Ringkasan Cepat -->
    <div class="row g-4 mb-4">
        <?php foreach ($cards as $c): ?>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 py-4 px-3 hover-scale transition text-center">
                <div class="mb-3">
                    <i class="bi <?= $c['icon']; ?> fs-1 text-<?= $c['color']; ?>"></i>
                </div>
                <h6 class="text-muted small mb-1"><?= $c['label']; ?></h6>
                <h3 class="fw-bold text-<?= $c['color']; ?> mb-0"><?= $c['value']; ?></h3>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <!-- Widget tambahan -->
    <div class="row g-4 mb-4">
        <!-- Aktivitas Terakhir -->
        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h6 class="fw-semibold text-primary mb-0">
                            <i class="bi bi-clock-history me-2"></i> Aktivitas Terbaru
                        </h6>
                    </div>
                    <?php if (!empty($bimbingan)): ?>
                    <?php $latest = array_slice($bimbingan, 0, 3); ?>
                    <ul class="list-unstyled mb-0">
                        <?php foreach ($latest as $l): ?>
                        <li class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 mt-1">
                                <i class="bi bi-chat-left-text text-info"></i>
                            </div>
                            <div class="ms-2">
                                <div class="fw-semibold small">
                                    <?= $l['nama_mahasiswa']; ?> <span class="text-muted">→</span>
                                    <?= $l['nama_dosen']; ?>
                                </div>
                                <small class="text-muted">
                                    <?= date('d M H:i', strtotime($l['last_chat'])); ?>
                                </small>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php else: ?>
                    <p class="text-muted small mb-0">Belum ada aktivitas terbaru.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Statistik Aktivitas -->
        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body text-center">
                    <h6 class="fw-semibold text-success mb-3">
                        <i class="bi bi-bar-chart-line me-2"></i> Aktivitas Bimbingan
                    </h6>
                    <div class="d-flex justify-content-center gap-4">
                        <div>
                            <h3 class="fw-bold text-success mb-0">
                                <?= array_sum(array_column($bimbingan, 'total_chat')); ?>
                            </h3>
                            <small class="text-muted">Total Pesan</small>
                        </div>
                        <div>
                            <h3 class="fw-bold text-primary mb-0">
                                <?= count(array_unique(array_column($bimbingan, 'nama_mahasiswa'))); ?>
                            </h3>
                            <small class="text-muted">Mahasiswa Aktif</small>
                        </div>
                    </div>
                    <hr>
                    <p class="text-muted small mb-0 fst-italic">Data otomatis diperbarui dari aktivitas chat</p>
                </div>
            </div>
        </div>
        <!-- Info System -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-primary-subtle">
                <div class="card-body text-center py-4">
                    <h6 class="fw-semibold text-primary mb-2">
                        <i class="bi bi-info-circle me-1"></i> Informasi Sistem
                    </h6>
                    <p class="text-muted small mb-3">
                        Sistem ini digunakan untuk memantau aktivitas bimbingan skripsi secara daring antara mahasiswa
                        dan dosen pembimbing.
                        Semua pesan, lampiran, dan catatan bimbingan tercatat otomatis sebagai bagian dari proses
                        pembinaan akademik.
                    </p>

                </div>
            </div>
        </div>
    </div>

    <!-- Data Tabel -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            <h6 class="fw-semibold text-primary mb-4">
                <i class="bi bi-table me-2"></i> Daftar Bimbingan Mahasiswa
            </h6>
            <?php if (!empty($bimbingan)): ?>
            <div class="table-responsive" style="max-height: 65vh;">
                <table class="table table-striped table-bordered align-middler mb-0" id="table_monitoringbimbingan">
                    <thead class="position-sticky top-0 z-1 shadow-sm">
                        <tr>
                            <th class="ps-3">No</th>
                            <th>Mahasiswa</th>
                            <th>Dosen Pembimbing</th>
                            <th>Total Pesan</th>
                            <th>Terakhir Chat</th>
                            <th class="pe-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($bimbingan as $b): ?>
                        <?php
                            $badgeColor = $b['total_chat'] > 20 ? 'bg-success-subtle text-success' 
                                : ($b['total_chat'] > 5 ? 'bg-warning-subtle text-warning' 
                                : 'bg-secondary-subtle text-secondary');
                        ?>
                        <tr class="align-middle">
                            <td class="ps-3 fw-semibold"><?= $no++; ?></td>
                            <td>
                                <div class="fw-semibold"><?= $b['nama_mahasiswa']; ?></div>
                                <small class="">Mahasiswa</small>
                            </td>
                            <td>
                                <div class="fw-semibold"><?= $b['nama_dosen']; ?></div>
                                <small class="">Dosen</small>
                            </td>
                            <td>
                                <span class="badge rounded-pill px-3 py-2 <?= $badgeColor; ?>">
                                    <?= $b['total_chat']; ?> Pesan
                                </span>
                            </td>
                            <td class="text-muted"><?= date('d M Y H:i', strtotime($b['last_chat'])); ?></td>
                            <td class="text-center pe-3">
                                <a href="<?= base_url('admin/bimbingan/detail/'.$b['id_mahasiswa'].'/'.$b['id_dosen']); ?>"
                                    class="btn btn-sm btn-outline-primary rounded-pill shadow-sm px-3">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="alert alert-info text-center py-4 mb-0 rounded-3 shadow-sm">
                <i class="bi bi-info-circle me-2"></i> Belum ada aktivitas bimbingan.
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.hover-scale {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}

.hover-scale:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
}

.table-hover tbody tr:hover {
    background-color: #f8f9fa !important;
}

.card h6 i {
    vertical-align: middle;
}
</style>