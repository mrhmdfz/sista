<div class="page-heading">
    <div class="page-title">
        <div class="row align-items-center">
            <div class="order-last col-12 col-md-6 order-md-first">
                <h4>Detail Nilai Mahasiswa</h4>
                <p class="mb-0 text-muted">
                    Lihat hasil penilaian berdasarkan aspek pada seminar
                    <strong><?= ucfirst($seminar['tipe']); ?></strong>.
                </p>
            </div>
            <div class="order-first col-12 col-md-6 order-md-last">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('dosen/penilaian'); ?>">Entry Nilai</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Detail Nilai</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<section class="section">
    <div class="shadow-sm card">
        <div class="flex-wrap card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 card-title">Informasi Seminar</h5>
            <?php if (!empty($nilai_row)): ?>
            <a href="<?= base_url('dosen/penilaian/cetak_pdf/'.$seminar['id_seminar']); ?>" target="_blank"
                class="btn btn-outline-danger btn-sm">
                <i class="bi bi-filetype-pdf"></i> Cetak Penilaian (PDF)
            </a>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <div class="mb-3 row">
                <div class="col-md-6">
                    <table class="table table-borderless table-sm">
                        <tr>
                            <th width="35%">Nama</th>
                            <td><?= $mahasiswa['nama']; ?></td>
                        </tr>
                        <tr>
                            <th>NIM</th>
                            <td><?= $mahasiswa['nim']; ?></td>
                        </tr>
                        <tr>
                            <th>Tipe Seminar</th>
                            <td><span class="badge bg-info"><?= ucfirst($seminar['tipe']); ?></span></td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-borderless table-sm">
                        <tr>
                            <th>Tanggal</th>
                            <td><?= date('d M Y', strtotime($seminar['tanggal'])); ?></td>
                        </tr>
                        <tr>
                            <th>Ruang</th>
                            <td><?= $seminar['ruang']; ?></td>
                        </tr>
                        <tr>
                            <th>Dosen Penilai</th>
                            <td><?= $dosen['nama']; ?></td>
                        </tr>
                    </table>
                </div>
            </div>

            <hr>

            <h6 class="mb-3 fw-bold">Aspek Penilaian</h6>

            <div class="table-responsive">
                <table class="table align-middle table-striped table-bordered text-nowrap">
                    <thead class="table-light">
                        <tr class="text-center">
                            <th style="width:5%">No</th>
                            <th>Aspek</th>
                            <th style="width:15%">Persentase</th>
                            <th style="width:15%">Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($detail_nilai)): $no=1; ?>
                        <?php foreach ($detail_nilai as $d): ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td><?= $d['nama_aspek']; ?></td>
                            <td class="text-center"><?= $d['persentase']; ?>%</td>
                            <td class="text-center"><?= number_format($d['nilai'], 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted fst-italic">Belum ada data penilaian untuk
                                dosen ini.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                    <?php if (!empty($detail_nilai)): ?>
                    <tfoot>
                        <tr class="table-secondary">
                            <th colspan="3" class="text-end">Total Akhir</th>
                            <th class="text-center"><?= number_format($total, 2); ?></th>
                        </tr>
                    </tfoot>
                    <?php endif; ?>
                </table>
            </div>
            <div>
                <label for="catatan" class="form-label fw-bold">Masukan / Revisi untuk Mahasiswa:</label>
                <textarea name="catatan" id="catatan" class="form-control" rows="4"
                    readonly><?= htmlspecialchars(trim($catatan ?? '')); ?></textarea>
            </div>           
            <?php if (!empty($nilai_row)): ?>
            <div class="mt-3 alert alert-info">
                <i class="bi bi-info-circle"></i>
                Nilai ini adalah hasil penilaian dari Anda sebagai
                <strong>
                    <?php
                        if ($seminar['id_pembimbing_utama'] == $dosen['id_dosen']) echo "Pembimbing Utama";
                        elseif ($seminar['id_pembimbing_pendamping'] == $dosen['id_dosen']) echo "Pembimbing Pendamping";
                        elseif ($seminar['id_penguji_utama'] == $dosen['id_dosen']) echo "Penguji 1";
                        elseif ($seminar['id_penguji_pendamping'] == $dosen['id_dosen']) echo "Penguji 2";
                        else echo "Dosen Penilai";
                    ?>
                </strong>.
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>