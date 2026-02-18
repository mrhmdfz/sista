<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h4>Daftar Pengajuan Tugas Akhir</h4>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Pengajuan TA</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<section class="section">
    <div class="card shadow-sm border-0">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0"><i class="bi bi-folder-check me-2"></i> Pengajuan Mahasiswa</h5>
        </div>
        <div class="card-body">
            <?php if (!empty($pengajuan)): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle" id="table_pengajuanta">
                    <thead class="text-center">
                        <tr>
                            <th width="5%">No</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Program Studi</th>
                            <th>Konsentrasi</th>
                            <th>Status</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach($pengajuan as $p): ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td><?= $p['nim']; ?></td>
                            <td><?= $p['nama']; ?></td>
                            <td><?= $p['prodi']; ?></td>
                            <td><?= $p['konsentrasi']; ?></td>
                            <td class="text-center">
                                <?php if($p['status_pengajuan']=='Disetujui'): ?>
                                <span class="badge bg-success">Disetujui</span>
                                <?php elseif($p['status_pengajuan']=='Ditolak'): ?>
                                <span class="badge bg-danger">Ditolak</span>
                                <?php else: ?>
                                <span class="badge bg-secondary">Menunggu</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="<?= base_url('admin/pengajuan/detail/'.$p['id_pengajuan']); ?>"
                                    class="btn btn-sm btn-primary">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="alert alert-info"><i class="bi bi-info-circle me-2"></i> Belum ada data pengajuan.</div>
            <?php endif; ?>
        </div>
    </div>
</section>