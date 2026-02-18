<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="order-last col-12 col-md-6 order-md-first">
                <h4>Daftar Penilaian Seminar Mahasiswa</h4>
                <p class="mb-0 text-muted">Kelola dan nilai seminar mahasiswa sesuai peran Anda.</p>
            </div>
            <div class="order-first col-12 col-md-6 order-md-last">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('dosen/dashboard'); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Penilaian</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<section class="section">
    <div class="shadow-sm card">
        <div class="flex-wrap gap-2 card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 card-title">Daftar Seminar yang Melibatkan Anda</h5>

            <!-- FILTER TIPE SEMINAR -->
            <form method="get" action="<?= base_url('dosen/penilaian'); ?>" class="gap-2 d-flex align-items-center">
                <select name="tipe" id="filterTipe" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Tipe Seminar</option>
                    <option value="proposal" <?= ($this->input->get('tipe')=='proposal')?'selected':''; ?>>Proposal
                    </option>
                    <option value="hasil" <?= ($this->input->get('tipe')=='hasil')?'selected':''; ?>>Hasil</option>
                    <option value="komprehensif" <?= ($this->input->get('tipe')=='komprehensif')?'selected':''; ?>>
                        Komprehensif</option>
                </select>
            </form>
        </div>

        <div class="card-body">
            <?php if (!empty($seminar)): ?>
            <div class="table-responsive">
                <table class="table align-middle table-hover table-striped text-nowrap" id="table_penilaian">
                    <thead class="table-light">
                        <tr>
                            <th style="width:5%;" class="text-center">No</th>
                            <th>Nama Mahasiswa</th>
                            <th>NIM</th>
                            <th>Tipe Seminar</th>
                            <th>Tanggal</th>
                            <th>Ruang</th>
                            <th style="width:18%;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach ($seminar as $s): ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td class="fw-semibold"><?= $s['nama_mahasiswa']; ?></td>
                            <td><?= $s['nim']; ?></td>
                            <td><span class="badge bg-info"><?= ucfirst($s['tipe']); ?></span></td>
                            <td><?= date('d M Y', strtotime($s['tanggal'])); ?></td>
                            <td><?= $s['ruang']; ?></td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="<?= base_url('dosen/penilaian/form/'.$s['id_seminar']); ?>"
                                        class="btn btn-sm btn-outline-primary" title="Entry Nilai">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="<?= base_url('dosen/penilaian/detail/'.$s['id_seminar']); ?>"
                                        class="btn btn-sm btn-outline-success" title="Lihat Detail Nilai">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= base_url('dosen/penilaian/cetak_pdf/'.$s['id_seminar']); ?>"
                                        target="_blank" class="btn btn-sm btn-outline-danger" title="Cetak PDF">
                                        <i class="bi bi-file-earmark-pdf"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="alert alert-info d-flex align-items-center" role="alert">
                <div><i class="bi bi-info-circle me-2 fs-5"></i></div>
                <div>Tidak ada seminar yang melibatkan Anda pada tipe ini.</div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>