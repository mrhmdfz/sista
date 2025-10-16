    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h4 class="fw-bold text-primary mb-1">
                <i class="bi bi-journal-text"></i></i> Pengajuan Judul Skripsi
            </h4>
            <p class="text-muted small mb-0">Silahkan konfirmasi judul mahasiswa disini.</p>
        </div>
    </div>
    <div class="border-0 shadow-sm card">
        <div class="text-white card-header">
            <h5 class="mb-0"><i class="bi bi-journal-text"></i> Daftar Pengajuan Judul</h5>
        </div>
        <div class="card-body">
            <div class="mt-4 table-responsive">
                <table id="table_ajuanjudul" class="table align-middle table-bordered table-hover table-striped">
                    <thead class="">
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Judul</th>
                            <th>Status</th>
                            <th>Diajukan</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($ajuan_judul)): ?>
                        <?php $no = 1; foreach ($ajuan_judul as $aj): ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td><?= $aj['nim']; ?></td>
                            <td><?= $aj['nama']; ?></td>
                            <td><?= $aj['judul']; ?></td>
                            <td>
                                <span class="badge 
                                        <?php 
                                            if ($aj['status'] == 'Sedang Diajukan') {
                                                echo 'bg-warning text-dark';
                                            } elseif ($aj['status'] == 'Diterima') {
                                                echo 'bg-success';
                                            } elseif ($aj['status'] == 'Ditolak') {
                                                echo 'bg-danger';
                                            } else {
                                                echo 'bg-secondary';
                                            }
                                        ?>">
                                    <?= $aj['status']; ?>
                                </span>
                            </td>
                            <td><?= tgl_indo($aj['created_at']); ?></td>
                            <td>
                                <a href="<?= base_url('dosen/ajuanjudul/detail/'.$aj['id_judul']); ?>"
                                    class="btn btn-primary btn-sm">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="7" class="py-4 text-center text-muted">
                                <i class="bi bi-inbox"></i> Belum ada pengajuan judul.
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>