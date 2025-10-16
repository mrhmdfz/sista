<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6">
                <h4>Daftar Entry Nilai Mahasiswa</h4>
                <p class="text-subtitle text-muted"> Silakan klik tombol "Entry Nilai" untuk memasukkan nilai mahasiswa.
                </p>
            </div>
            <div class="col-12 col-md-6">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Entry Nilai</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<section class="section">
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Daftar Seminar yang Melibatkan Anda</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped align-middle table-bordered" id="table_penilaian">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Mahasiswa</th>
                            <th>NIM</th>
                            <th>Tipe Seminar</th>
                            <th>Tanggal</th>
                            <th>Ruang</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach ($seminar as $s): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $s['nama_mahasiswa']; ?></td>
                            <td><?= $s['nim']; ?></td>
                            <td><span class="badge bg-info"><?= ucfirst($s['tipe']); ?></span></td>
                            <td><?= date('d M Y', strtotime($s['tanggal'])); ?></td>
                            <td><?= $s['ruang']; ?></td>
                            <td>
                                <a href="<?= base_url('dosen/penilaian/form/'.$s['id_seminar']); ?>"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil-square"></i> Entry Nilai
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>