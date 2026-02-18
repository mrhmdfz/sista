<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6">
                <h4>Entry Nilai - <?= ucfirst($seminar['tipe']); ?></h4>
            </div>
            <div class="col-12 col-md-6">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('dosen/penilaian'); ?>">Penilaian</a></li>
                        <li class="breadcrumb-item active"><?= $mahasiswa['nama']; ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<section class="section">
    <div class="card">
        <div class="card-header">
            <h5>Mahasiswa: <strong><?= $mahasiswa['nama']; ?> (<?= $mahasiswa['nim']; ?>)</strong></h5>
            <small class="text-muted">
                Tipe Seminar: <?= ucfirst($seminar['tipe']); ?> |
                Ruang: <?= $seminar['ruang']; ?> |
                Tanggal: <?= tgl_indo($seminar['tanggal']); ?>
            </small>
        </div>
        <div class="card-body">
            <form action="<?= base_url('dosen/penilaian/simpan'); ?>" method="post">
                <input type="hidden" name="id_mahasiswa" value="<?= $mahasiswa['id_mahasiswa']; ?>">
                <input type="hidden" name="id_tipe" value="<?= $tipe['id_tipe']; ?>">
                <div class="table-responsive">
                    <table class="table align-middle table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Aspek Penilaian</th>
                                <th>Bobot (%)</th>
                                <th>Nilai (0-100)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach ($aspek as $a): 
                                $nilai = 0;
                                if (!empty($detail)) {
                                    foreach ($detail as $d) {
                                        if ($d['id_aspek'] == $a['id_aspek']) {
                                            $nilai = $d['nilai'];
                                            break;
                                        }
                                    }
                                }
                            ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $a['nama_aspek']; ?></td>
                                <td class="text-center"><?= $a['persentase']; ?>%</td>
                                <td>
                                    <input type="number" name="aspek[<?= $a['id_aspek']; ?>]" class="form-control"
                                        min="0" max="<?= $a['persentase']; ?>" value="<?= $nilai; ?>" step="0.01"
                                        required>
                                    <small class="text-muted">maks: <?= $a['persentase']; ?></small>
                                </td>

                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    <label for="catatan" class="form-label fw-bold">Masukan / Revisi untuk Mahasiswa:</label>
                    <textarea name="catatan" id="catatan" class="form-control" rows="4"
                        placeholder="Tuliskan masukan atau revisi di sini..."><?= htmlspecialchars(trim($catatan ?? '')); ?></textarea>
                    <small class="text-muted">Masukan ini akan terlihat oleh mahasiswa setelah nilai dibuka oleh admin.</small>
                </div>
                <div class="mt-3 text-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Nilai
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>