<div class="page-heading">
    <h4 class="mb-3 text-primary">
        <i class="bi bi-people-fill"></i> Daftar Bimbingan
    </h4>
    <p class="text-muted mb-4">
        Lihat dan kelola bimbingan mahasiswa yang dibimbing oleh Anda.
    </p>
    <?php if (!empty($mahasiswa_bimbingan)): ?>
    <div class="card border-0 shadow-sm">
        <div class="card-header border-bottom">
            <h5 class="mb-0 fw-bold text-primary">
                <i class="bi bi-list-check me-2"></i> Bimbingan Aktif
            </h5>
        </div>
        <div class="card-body px-4 py-3">
            <div class="table-responsive">
                <table class="table align-middle" id="table_bimbingan_dosen">
                    <thead>
                        <tr>
                            <th class="text-center text-muted" style="width:60px;">No</th>
                            <th class="text-start text-muted">Nama Mahasiswa</th>
                            <th class="text-center text-muted">NIM</th>
                            <th class="text-center text-muted">Program Studi</th>
                            <th class="text-center text-muted">Konsentrasi</th>
                            <th class="text-center text-muted">Tipe</th>
                            <th class="text-center text-muted">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach ($mahasiswa_bimbingan as $m): ?>
                        <?php
                $photo = $m['photo'] && file_exists(FCPATH.'uploads/photo/'.$m['photo'])
                  ? base_url('uploads/photo/'.$m['photo'])
                  : base_url('assets/img/default-profile.jpg');
                $badge = ($m['tipe'] == 'utama') 
                  ? 'bg-primary text-white' 
                  : 'bg-success text-white';
              ?>
                        <tr>
                            <td class="text-center text-muted"><?= $no++; ?></td>
                            <td class="text-start">
                                <div class="d-flex align-items-center">
                                    <img src="<?= $photo; ?>" alt="Foto Mahasiswa" class="rounded-circle me-3 border"
                                        style="width:45px; height:45px; object-fit:cover;">
                                    <div>
                                        <div class="fw-semibold text-dark"><?= $m['nama_mahasiswa']; ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center"><?= $m['nim']; ?></td>
                            <td class="text-center"><?= $m['prodi']; ?></td>
                            <td class="text-center"><?= $m['konsentrasi']; ?></td>
                            <td class="text-center">
                                <span class="badge rounded-pill <?= $badge; ?> px-3 py-2 text-capitalize">
                                    <?= $m['tipe']; ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="<?= base_url('dosen/bimbingan/chat/'.$m['id_mahasiswa']); ?>"
                                    class="btn btn-sm btn-outline-primary shadow-sm">
                                    <i class="bi bi-chat-dots-fill me-1"></i> Buka Chat
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="alert alert-info border-0 shadow-sm text-center py-4 mt-4">
        <i class="bi bi-info-circle me-2"></i>
        Belum ada mahasiswa yang dibimbing saat ini.
    </div>
    <?php endif; ?>
</div>