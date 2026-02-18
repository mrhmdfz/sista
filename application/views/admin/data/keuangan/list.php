<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <div>
                    <h4>Data Keuangan Honor Dosen</h4>
                    <p class="text-subtitle text-muted">Rekap honor pembimbing & penguji berdasarkan tipe seminar.</p>
                </div>
                <div>
                    <button id="btnSync" class="btn btn-outline-success btn-sm">
                        <i class="bi bi-arrow-repeat"></i> Sinkron Data
                    </button>
                    <a href="<?= base_url('admin/keuangan/add') ?>" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-plus"></i> Tambah Data
                    </a>
                </div>
            </div>

        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-body">
                <div id="alertSync" class="alert alert-info d-none" role="alert">
                    <i class="bi bi-hourglass-split"></i> Sedang menghitung dan memperbarui data keuangan...
                </div>
                <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="proposal-tab" data-bs-toggle="tab"
                            data-bs-target="#proposal" type="button" role="tab">Seminar Proposal</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="kompre-tab" data-bs-toggle="tab" data-bs-target="#kompre"
                            type="button" role="tab">Seminar Komprehensif</button>
                    </li>
                </ul>

                <div class="tab-content" id="myTabContent">
                    <!-- TAB PROPOSAL -->
                    <div class="tab-pane fade show active" id="proposal" role="tabpanel">
                        <table class="table table-bordered table-striped" id="table_proposal">
                            <thead>
                                <tr class="text-center">
                                    <th>No</th>
                                    <th>Nama Dosen</th>
                                    <th>Total Bimbing</th>
                                    <th>Total Uji Proposal</th>
                                    <th>Total (Rp)</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no=1; foreach ($keuangan as $k): ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td>
                                        <strong><?= $k->nama ?></strong><br>
                                        <span class="badge bg-light text-dark"><?= $k->jabatan ?></span>
                                    </td>
                                    <td class="text-center"><?= $k->total_bimbing ?></td>
                                    <td class="text-center"><?= $k->total_uji_proposal ?></td>
                                    <td class="text-end fw-bold text-success">
                                        Rp <?= number_format(
                                            ($k->total_bimbing * $k->honor_bimbing)
                                            + ($k->total_uji_proposal * $k->honor_uji_proposal),
                                            0, ',', '.'
                                        ) ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="<?= base_url('admin/keuangan/detail/'.$k->id_keuangan) ?>"
                                            class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="<?= base_url('admin/keuangan/edit/'.$k->id_keuangan) ?>"
                                            class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="<?= base_url('admin/keuangan/delete/'.$k->id_keuangan) ?>"
                                            class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Yakin hapus data keuangan <?= $k->nama ?>?');">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- TAB KOMPREHENSIF -->
                    <div class="tab-pane fade" id="kompre" role="tabpanel">
                        <table class="table table-bordered table-striped" id="table_kompre">
                            <thead>
                                <tr class="text-center">
                                    <th>No</th>
                                    <th>Nama Dosen</th>
                                    <th>Total Bimbing</th>
                                    <th>Total Uji Komprehensif</th>
                                    <th>Total (Rp)</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no=1; foreach ($keuangan as $k): ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td>
                                        <strong><?= $k->nama ?></strong><br>
                                        <span class="badge bg-light text-dark"><?= $k->jabatan ?></span>
                                    </td>
                                    <td class="text-center"><?= $k->total_bimbing ?></td>
                                    <td class="text-center"><?= $k->total_uji_kompre ?></td>
                                    <td class="text-end fw-bold text-success">
                                        Rp <?= number_format(
                                            ($k->total_bimbing * $k->honor_bimbing)
                                            + ($k->total_uji_kompre * $k->honor_uji_kompre),
                                            0, ',', '.'
                                        ) ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="<?= base_url('admin/keuangan/detail/'.$k->id_keuangan) ?>"
                                            class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="<?= base_url('admin/keuangan/edit/'.$k->id_keuangan) ?>"
                                            class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <hr>
                <p class="text-end mt-3">
                    <small class="text-muted">
                        Update terakhir:
                        <?= !empty($keuangan)
                            ? date('d-m-Y H:i', strtotime(max(array_column($keuangan, 'updated_at'))))
                            : '-' ?>
                    </small>
                </p>
            </div>
        </div>
    </section>
</div>
<style>
.spin {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from {
        transform: rotate(0deg);
    }

    to {
        transform: rotate(360deg);
    }
}
</style>
<script>
document.getElementById('btnSync').addEventListener('click', function() {
    const alertBox = document.getElementById('alertSync');
    const btn = this;

    // nonaktifkan tombol selama proses
    btn.disabled = true;
    btn.innerHTML = '<i class="bi bi-arrow-repeat spin"></i> Sedang Sinkron...';
    alertBox.classList.remove('d-none');
    alertBox.classList.replace('alert-success', 'alert-info');
    alertBox.innerHTML =
        '<i class="bi bi-hourglass-split"></i> Sedang menghitung dan memperbarui data keuangan...';

    // jalankan fetch
    fetch('<?= base_url('admin/keuangan/sync') ?>', {
            method: 'POST'
        })
        .then(response => response.json())
        .then(data => {
            // kasih jeda 2 detik biar terasa natural
            setTimeout(() => {
                if (data.status === 'success') {
                    alertBox.classList.replace('alert-info', 'alert-success');
                    alertBox.innerHTML =
                        '<i class="bi bi-check-circle"></i> Data keuangan berhasil disinkronkan!';
                } else {
                    alertBox.classList.replace('alert-info', 'alert-danger');
                    alertBox.innerHTML =
                        '<i class="bi bi-exclamation-triangle"></i> Terjadi kesalahan saat sinkronisasi!';
                }

                // tombol balik normal
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-arrow-repeat"></i> Sinkron Data';

                // reload halaman setelah 1.5 detik
                setTimeout(() => location.reload(), 500);
            }, 500);
        })
        .catch(err => {
            setTimeout(() => {
                alertBox.classList.replace('alert-info', 'alert-danger');
                alertBox.innerHTML =
                    '<i class="bi bi-exclamation-triangle"></i> Gagal menghubungi server!';
                console.error('Response:', data);
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-arrow-repeat"></i> Sinkron Data';
            }, 500);
        });
});
</script>