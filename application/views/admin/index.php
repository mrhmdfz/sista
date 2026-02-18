<?php if ($this->session->userdata('role') == 1): ?>
<div class="page-content">
    <div class="mb-4 text-center">
        <h3 class="mb-1 fw-bold text-primary">
            Selamat Datang, <?= $this->session->userdata('fullname'); ?> 👋
        </h3>
        <p class="text-secondary small">
            Kelola sistem informasi tugas akhir dengan efisien dan mudah.
        </p>
    </div>

    <!-- Statistik -->
    <section class="row g-4">
        <?php 
            $prodi_admin = $this->session->userdata('prodi'); // ambil nama prodi dari session
            $is_super_admin = empty($prodi_admin);

            // Buat daftar statistik dinamis
            $stats = [];

            if ($is_super_admin) {
                // Super Admin: tampil semua
                $stats = [
                    ['title'=>'Pengguna', 'count'=>$total_pengguna, 'icon'=>'fa-user', 'color'=>'#3b82f6'],
                    ['title'=>'Dosen', 'count'=>$total_dosen, 'icon'=>'fa-chalkboard-teacher', 'color'=>'#10b981'],
                    ['title'=>'Mahasiswa', 'count'=>$total_mahasiswa, 'icon'=>'fa-users', 'color'=>'#6366f1'],
                    ['title'=>'Program Studi', 'count'=>$total_prodi, 'icon'=>'fa-graduation-cap', 'color'=>'#8b5cf6'],
                ];
            } else {
                // Admin Prodi: tampil sebagian aja
                $stats = [
                    ['title'=>'Dosen', 'count'=>$total_dosen, 'icon'=>'fa-chalkboard-teacher', 'color'=>'#10b981'],
                    ['title'=>'Mahasiswa', 'count'=>$total_mahasiswa, 'icon'=>'fa-users', 'color'=>'#6366f1'],
                ];
            }
        foreach($stats as $s):
        ?>
        <div class="col-6 col-lg-3 col-md-6">
            <div class="border-0 shadow-sm card h-100" style="border-radius:1rem;">
                <div class="py-4 text-center card-body">
                    <div class="mb-3">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center"
                            style="width:60px; height:60px; background-color:<?= $s['color']; ?>;">
                            <i class="fas <?= $s['icon']; ?> text-white fs-4"></i>
                        </div>
                    </div>
                    <h6 class="my-3 fw-semibold text-secondary"><?= $s['title']; ?></h6>
                    <h3 class="mt-1 fw-bold"><?= $s['count']; ?></h3>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </section>

    <!-- Profil dan informasi sistem -->
    <section class="mt-2 row g-4">
        <div class="col-12 col-lg-4">
            <div class="border-0 shadow-sm card h-100" style="border-radius:1rem;">
                <div class="p-4 text-center card-body">
                    <?php 
                        $photo = $this->session->userdata('photo');
                        $photo_url = $photo ? base_url('uploads/photo/'.$photo) : base_url('assets/img/default-profile.jpg');
                    ?>
                    <img src="<?= $photo_url ?>" alt="Foto Profil" class="mb-3 shadow-sm rounded-circle"
                        style="width:100px; height:100px; object-fit:cover;">
                    <h5 class="mb-1 fw-bold text-primary"><?= $this->session->userdata('fullname'); ?></h5>
                    <p class="mb-2 text-muted small">@<?= $this->session->userdata('username'); ?></p>
                    <?php if ($is_super_admin): ?>
                    <span class="px-3 py-2 shadow-sm badge bg-light text-dark">Super Admin</span>
                    <?php else: ?>
                    <span class="px-3 py-2 shadow-sm badge bg-light text-dark">Admin Prodi: <?= $prodi_admin; ?></span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-8">
            <div class="border-0 shadow-sm card h-100" style="border-radius:1rem;">
                <div class="p-5 text-center card-body">
                    <img src="<?= base_url('assets/img/default.png'); ?>" alt="Logo"
                        style="width:100px; height:100px; object-fit:cover; border-radius:16px; margin-bottom:15px;">
                    <h5 class="mb-2 fw-bold text-primary"><?= $website_name; ?></h5>
                    <p class="px-3 text-secondary small">
                        Sistem ini dirancang untuk mempermudah pengelolaan tugas akhir mahasiswa —
                        mulai dari pendaftaran judul, pemilihan pembimbing, bimbingan online,
                        penilaian, hingga seminar dan ujian skripsi.
                    </p>
                </div>
            </div>
        </div>
    </section>
    <!-- Motivasi -->
    <div class="mt-4 border-0 shadow-sm card" style="border-radius:1rem;">
        <div class="card-body d-flex align-items-start">
            <i class="bi bi-lightbulb text-primary fs-3 me-3"></i>
            <div>
                <h6 class="mb-1 fw-bold text-primary">Motivasi Hari Ini</h6>
                <?php 
          $quotes = [
            "Setiap revisi membawa kamu selangkah lebih dekat ke wisuda.",
            "Skripsi bukan soal cepat, tapi soal konsisten ngerjainnya.",
            "Dosen pembimbing bukan musuh, tapi GPS menuju kelulusanmu.",
            "Bab 1 memang berat, tapi Bab 5 adalah bukti perjuanganmu.",
            "Nikmati prosesnya, karena skripsi cuma sekali — tapi gelar selamanya.",
            "Yang lulus duluan bukan yang paling jenius, tapi yang paling tekun.",
            "Kopi boleh dingin, tapi semangat bimbingan harus tetap panas.",
            "Jangan takut revisi, takutlah kalau nggak ada kemajuan sama sekali.",
            "Skripsi bukan akhir segalanya, tapi awal kariermu yang sesungguhnya.",
            "Ketik aja terus, nanti halaman 100 juga lewat sendiri."
          ];
          $quote = $quotes[array_rand($quotes)];
        ?>
                <p class="mb-0 text-secondary fst-italic small">“<?= $quote; ?>”</p>
            </div>
        </div>
    </div>
    <!-- Grafik Nilai Seminar -->
    <div class="mt-4 border-0 shadow-sm card" style="border-radius:1rem;">
        <div class="card-body">
            <h6 class="mb-3 fw-bold text-primary">
                <i class="bi bi-bar-chart-fill me-2"></i> Statistik Rata-Rata Nilai Seminar
            </h6>
            <canvas id="chartNilai" height="120"></canvas>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('chartNilai').getContext('2d');
    const chartNilai = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Proposal', 'Hasil', 'Komprehensif'],
            datasets: [{
                label: 'Rata-rata Nilai',
                data: [
                    <?= $avg_proposal; ?>,
                    <?= $avg_hasil; ?>,
                    <?= $avg_kompre; ?>
                ],
                backgroundColor: ['#3b82f6', '#10b981', '#6366f1'],
                borderRadius: 10
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: '#2563eb',
                    callbacks: {
                        label: function(context) {
                            return ' ' + context.parsed.y + ' poin';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        stepSize: 10,
                        color: '#6b7280'
                    },
                    grid: {
                        color: '#e5e7eb'
                    }
                },
                x: {
                    ticks: {
                        color: '#374151'
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
});
</script>
<?php elseif ($this->session->userdata('role') == 2): ?>
<div class="page-content">
    <section class="row">
        <div class="col-12">
            <div class="mb-4 border-0 shadow-sm card">
                <div class="px-5 py-4 card-body">
                    <div class="d-flex flex-column flex-md-row align-items-center justify-content-between">
                        <div class="d-flex flex-column flex-md-row align-items-center">
                            <?php 
                                $photo = $this->session->userdata('photo');
                                $photo_url = $photo ? base_url('uploads/photo/'.$photo) : base_url('assets/img/default-profile.jpg');
                            ?>
                            <img src="<?= $photo_url ?>" alt="Foto Dosen" class="mb-3 rounded-circle mb-md-0"
                                style="width:120px; height:120px; object-fit:cover; border:4px solid #c7d2fe;">

                            <div class="text-center ms-md-4 text-md-start">
                                <h4 class="mb-1 fw-bold text-primary">Halo, <?= $this->session->userdata('fullname'); ?>
                                    👋</h4>
                                <p class="mb-2 text-muted">@<?= $this->session->userdata('username'); ?></p>
                                <div class="px-3 py-2 shadow-sm badge bg-light text-dark">Dosen Pembimbing</div>
                            </div>
                        </div>

                        <div class="mt-3 text-md-end mt-md-0">
                            <button type="button" class="mb-2 shadow-sm btn btn-outline-primary btn-sm"
                                data-bs-toggle="modal" data-bs-target="#editProfilDosen">
                                <i class="bi bi-pencil-square"></i> Ubah Profil
                            </button>
                            <a href="<?=base_url('admin/users/detail/' . $this->session->userdata('id'));?>"
                                class="mb-2 shadow-sm btn btn-outline-secondary btn-sm">
                                <i class="bi bi-person me-2"></i> Ubah Pengguna
                            </a>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="row g-3 small">
                        <div class="col-md-6 col-lg-4">
                            <strong>NIDN:</strong> <br>
                            <span><?= $dosen['nidn'] ?? '-'; ?></span>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <strong>Program Studi:</strong> <br>
                            <span><?= $dosen['prodi'] ?? '-'; ?></span>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <strong>Bidang Keahlian:</strong> <br>
                            <span><?= $dosen['bidang_keahlian'] ?? '-'; ?></span>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <strong>Jabatan:</strong> <br>
                            <span><?= $dosen['jabatan'] ?? '-'; ?></span>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <strong>Kontak:</strong> <br>
                            <span><?= $dosen['kontak'] ?? '-'; ?></span>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <strong>Alamat:</strong> <br>
                            <span><?= $dosen['alamat'] ?? '-'; ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="mb-4 col-lg-4 col-md-6">
                <div class="border-0 shadow-sm card h-100">
                    <div class="text-center card-body">
                        <i class="mb-3 bi bi-person-badge fs-1 text-primary"></i>
                        <h6 class="mb-1 fw-bold">Kuota Bimbingan</h6>
                        <p class="mb-2 text-muted small">Jumlah mahasiswa yang dapat dibimbing</p>
                        <h3 class="fw-bold text-primary">
                            <?= $kuota['kuota_terpakai'] ?? 0; ?>/<?= $kuota['kuota_total'] ?? 0; ?></h3>
                        <div class="progress" style="height:6px;">
                            <?php 
                                $persen = 0;
                                if (!empty($kuota['kuota_total'])) {
                                    $persen = ($kuota['kuota_terpakai'] / $kuota['kuota_total']) * 100;
                                }
                            ?>
                            <div class="progress-bar bg-primary" style="width:<?= $persen; ?>%;"></div>
                        </div>
                        <small class="text-muted"><?= round($persen, 1); ?>% Terpakai</small>
                    </div>
                </div>
            </div>
            <div class="mb-4 col-lg-4 col-md-6">
                <div class="border-0 shadow-sm card h-100">
                    <div class="text-center card-body">
                        <i class="mb-3 bi bi-people fs-1 text-success"></i>
                        <h6 class="mb-1 fw-bold">Mahasiswa Bimbingan</h6>
                        <p class="mb-2 text-muted small">Mahasiswa aktif di bawah bimbingan Anda</p>
                        <h3 class="fw-bold text-success"><?= $total_mahasiswa ?? 0; ?></h3>
                    </div>
                </div>
            </div>
            <div class="mb-4 col-lg-4 col-md-6">
                <div class="border-0 shadow-sm card h-100">
                    <div class="text-center card-body">
                        <i class="mb-3 bi bi-calendar-event fs-1 text-warning"></i>
                        <h6 class="mb-1 fw-bold">Jadwal Seminar</h6>
                        <p class="mb-2 text-muted small">Jumlah seminar yang akan datang</p>
                        <h3 class="fw-bold text-warning"><?= $total_seminar ?? 0; ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<div class="modal fade" id="editProfilDosen" tabindex="-1" aria-labelledby="editProfilDosenLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="border-0 shadow-lg modal-content">
            <div class="text-white modal-header">
                <h5 class="modal-title" id="editProfilDosenLabel">
                    Edit Profil Dosen
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="<?= base_url('admin/dashboard/update_profil_dosen') ?>" method="post"
                enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="row g-3">
                        <input type="hidden" name="id_user" value="<?= $this->session->userdata('id'); ?>">
                        <input type="hidden" name="photo_lama" value="<?= $this->session->userdata('photo'); ?>">

                        <div class="col-md-6">
                            <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" name="nama" id="nama" class="form-control"
                                value="<?= $dosen['nama'] ?? ''; ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="nidn" class="form-label fw-semibold">NIDN</label>
                            <input hidden name="nidn_lama" value="<?= $dosen['nidn'] ?? ''; ?>">
                            <input type="text" name="nidn" id="nidn" class="form-control"
                                value="<?= $dosen['nidn'] ?? ''; ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="prodi" class="form-label fw-semibold">Program Studi</label>
                            <select name="prodi" id="prodi" class="form-select" required>
                                <option value="">- Pilih Program Studi -</option>
                                <?php foreach ($prodi as $p): ?>
                                <option value="<?= $p['nama_prodi']; ?>"
                                    <?= isset($dosen['prodi']) && $dosen['prodi'] == $p['nama_prodi'] ? 'selected' : ''; ?>>
                                    <?= $p['kode_prodi']; ?> - <?= $p['nama_prodi']; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="bidang_keahlian" class="form-label fw-semibold">Bidang Keahlian</label>
                            <input type="text" name="bidang_keahlian" id="bidang_keahlian" class="form-control"
                                value="<?= $dosen['bidang_keahlian'] ?? ''; ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="jabatan" class="form-label fw-semibold">Jabatan</label>
                            <select name="jabatan" id="jabatan" class="form-select">
                                <option value="Lektor"
                                    <?= isset($Lektor['jabatan']) && $Lektor['jabatan'] == 'Lektor' ? 'selected' : ''; ?>>
                                    Lektor
                                </option>
                                <option value="Asisten Ahli"
                                    <?= isset($dosen['jabatan']) && $dosen['jabatan'] == 'Asisten Ahli' ? 'selected' : ''; ?>>
                                    Asisten Ahli
                                </option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="kontak" class="form-label fw-semibold">Kontak</label>
                            <input type="text" name="kontak" id="kontak" class="form-control"
                                value="<?= $dosen['kontak'] ?? ''; ?>">
                        </div>
                        <div class="col-12">
                            <label for="alamat" class="form-label fw-semibold">Alamat</label>
                            <textarea name="alamat" id="alamat" class="form-control"
                                rows="3"><?= $dosen['alamat'] ?? ''; ?></textarea>
                        </div>
                        <div class="col-12">
                            <label for="photo" class="form-label fw-semibold">Foto Profil (opsional)</label>
                            <input type="file" name="photo" id="photo" class="form-control" accept="image/*">
                            <small class="text-muted fst-italic">Kosongkan jika tidak ingin mengubah foto.</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php elseif ($this->session->userdata('role') == 3): ?>
<div class="page-content">
    <section class="row">
        <div class="col-12">
            <div class="border-0 shadow-sm card">
                <div class="px-5 py-4 card-body">
                    <div class="d-flex flex-column flex-md-row align-items-center justify-content-between">
                        <div class="d-flex flex-column flex-md-row align-items-center">
                            <?php 
                                $photo = $this->session->userdata('photo');
                                $photo_url = $photo ? base_url('uploads/photo/'.$photo) : base_url('assets/img/default-profile.jpg');
                            ?>
                            <img src="<?= $photo_url ?>" alt="Foto Mahasiswa" class="mb-3 rounded-circle mb-md-0"
                                style="width:120px; height:120px; object-fit:cover; border:4px solid #c7d2fe;">

                            <div class="text-center ms-md-4 text-md-start">
                                <h4 class="mb-1 fw-bold text-primary">Halo, <?= $this->session->userdata('fullname'); ?>
                                </h4>
                                <p class="mb-3 text-muted">@<?= $this->session->userdata('username'); ?></p>
                                <div class="px-3 py-2 shadow-sm badge bg-light text-dark">
                                    Mahasiswa
                                </div>
                            </div>
                        </div>
                        <div class="mt-3 text-md-end mt-md-0">
                            <button type="button" class="mb-2 shadow-sm btn btn-outline-primary btn-sm"
                                data-bs-toggle="modal" data-bs-target="#editProfilModal">
                                <i class="bi bi-pencil-square"></i> Edit Profil
                            </button>
                            <a href="<?=base_url('admin/users/detail/' . $this->session->userdata('id'));?>"
                                class="mb-2 shadow-sm btn btn-outline-secondary btn-sm">
                                <i class="bi bi-person me-2"></i> Ubah Pengguna
                            </a>
                        </div>
                    </div>
                    <hr class="my-4">
                    <div class="row g-3 small">
                        <div class="col-md-6 col-lg-4">
                            <strong>NIM:</strong> <br>
                            <span><?= $mahasiswa['nim'] ?? '-' ?></span>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <strong>Program Studi:</strong> <br>
                            <span><?= $mahasiswa['prodi'] ?? '-' ?></span>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <strong>Konsentrasi:</strong> <br>
                            <span><?= $mahasiswa['konsentrasi'] ?? '-' ?></span>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <strong>Kontak:</strong> <br>
                            <span><?= $mahasiswa['kontak'] ?? '-' ?></span>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <strong>Alamat:</strong> <br>
                            <span><?= $mahasiswa['alamat'] ?? '-' ?></span>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <strong>Tanggal Lahir:</strong> <br>
                            <span><?= $mahasiswa['tanggal_lahir'] ?? '-' ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php if ($status_pengajuan != 'Disetujui'): ?>
        <div class="col-12">
            <div class="alert alert-warning d-flex align-items-center">
                <div class="">
                    <i class="bi bi-exclamation-triangle me-2 fs-5"></i>
                </div>
                <div>
                    Kamu belum dapat memilih pembimbing. Silahkan lengkapi pengajuan berkas terlebih dahulu.
                </div>
            </div>
        </div>
        <?php endif; ?>
        <?php if (!empty($judul) && $judul['status'] == 'Diterima'): ?>
        <div class="col-12">
            <div class="mb-3 border-0 shadow-sm card">
                <div class="card-body border-3">
                    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center">
                        <div class="mb-2 mb-sm-0 me-sm-3 text-success">
                            <i class="bi bi-mortarboard-fill fs-2"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1 fw-bold text-success">Selamat! Judul Skripsimu Telah Disetujui 🎉</h6>
                            <p class="mb-2 text-secondary small">
                                Semua pembimbing dan kaprodi telah menyetujui judul skripsimu.
                                Kamu sudah dapat melanjutkan ke tahap <strong>penyusunan proposal dan pelaksanaan
                                    penelitian</strong>.
                            </p>
                            <div class="px-3 py-2 rounded bg-success-subtle text-success fw-semibold small text-break">
                                <i class="bi bi-journal-text me-1"></i> <?= $judul['judul']; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($judul) && $judul['status'] == 'Ditolak'): ?>
        <div class="col-12">
            <div class="mb-3 border-0 shadow-sm card">
                <div class="card-body border-3">
                    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center">
                        <div class="mb-2 mb-sm-0 me-sm-3 text-danger">
                            <i class="bi bi-x-octagon fs-2"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1 fw-bold text-danger">Judul Skripsimu Ditolak</h6>
                            <p class="mb-2 text-secondary small">
                                Salah satu atau beberapa pihak menolak judulmu. Silakan ajukan judul baru.
                            </p>
                            <a href="<?= base_url('mahasiswa/pengajuanjudul') ?>"
                                class="mt-1 btn btn-sm btn-outline-danger">
                                <i class="bi bi-plus-circle"></i> Ajukan Judul Baru
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="mb-4 col-12 col-lg-6">
            <div class="border-0 shadow-sm card">
                <div class="text-white card-header bg-success">
                    <h5 class="mb-0 text-white"><i class="bi bi-person-lines-fill"></i> Pembimbing</h5>
                </div>
                <div class="card-body">
                    <?php if ($pembimbing && count($pembimbing) == 0): ?>
                    <h5 class="my-3 text-muted">Belum ada pembimbing.</h5>
                    <a href="<?= base_url('mahasiswa/pilihpembimbing') ?>" class="shadow-sm btn btn-sm btn-success">
                        <i class="bi bi-search"></i> Pilih Pembimbing
                    </a>
                    <?php endif; ?>
                    <?php if (!empty($pembimbing)): ?>
                    <div class="row">
                        <?php foreach ($pembimbing as $pb): ?>
                        <?php if ($pb['status'] == 'Disetujui'): ?>
                        <div class="col-md-12">
                            <div class="p-3 mt-3">
                                <div class="d-flex flex-column">
                                    <div>
                                        <h6 class="mb-1 fw-bold text-primary"><?= $pb['nama']; ?></h6>
                                        <p class="mb-1 small text-muted"><?= $pb['bidang_keahlian']; ?></p>
                                    </div>
                                    <div>
                                        <span class="badge bg-<?= ($pb['tipe'] == 'utama') ? 'primary' : 'success'; ?>">
                                            <?= ucfirst($pb['tipe']); ?>
                                        </span>
                                        <span class="badge bg-<?= 
                                            ($pb['status'] == 'Pending') ? 'warning' : 
                                            (($pb['status'] == 'Disetujui') ? 'success' : 'danger'); 
                                        ?>">
                                            <?= ucfirst($pb['status']); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <h5 class="my-3 text-muted">Belum ada pembimbing.</h5>
                    <a href="<?= base_url('mahasiswa/pilihpembimbing') ?>" class="shadow-sm btn btn-sm btn-success">
                        <i class="bi bi-search"></i> Pilih Pembimbing
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="mb-4 col-12 col-lg-6">
            <div class="border-0 shadow-sm card">
                <div class="text-white card-header bg-primary d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-white"><i class="bi bi-journal-text"></i> Judul Skripsi</h5>
                </div>
                <div class="card-body">
                    <?php 
                    $approvedCount = 0;
                    if (!empty($pembimbing)) {
                        foreach ($pembimbing as $pb) {
                            if ($pb['status'] == 'Disetujui') {
                                $approvedCount++;
                            }
                        }
                    }
                    ?>
                    <?php if (!empty($judul['judul'])): ?>
                    <!-- Jika sudah punya judul -->
                    <h6 class="my-3 fw-bold"><?= $judul['judul'] ?? 'Belum ada judul skripsi' ?></h6>
                    <p class="mb-2 text-muted"><?= $judul['prodi'] ?? '-' ?> - <?= $judul['konsentrasi'] ?? '-' ?></p>

                    <div class="mt-3">
                        <span class="badge bg-<?= 
                                ($judul['status'] == 'Sedang Diajukan') ? 'warning' :
                                (($judul['status'] == 'Diterima') ? 'success' : 'danger')
                            ?>">
                            <?= ucfirst($judul['status'] ?? 'Sedang Diajukan') ?>
                        </span>
                    </div>
                    <?php else: ?>
                    <!-- Jika belum ada judul -->
                    <?php if ($approvedCount == 2): ?>
                    <div class="mt-3 shadow-sm alert alert-success d-flex align-items-center" role="alert">
                        <div>
                            Kamu sudah memiliki dua pembimbing. Silakan ajukan judul skripsi!
                        </div>
                    </div>
                    <a href="<?= base_url('mahasiswa/pengajuanjudul') ?>" class="shadow-sm btn btn-sm btn-primary">
                        <i class="bi bi-plus-circle"></i> Ajukan Judul Skripsi
                    </a>
                    <?php else: ?>
                    <div class="mt-3 shadow-sm alert alert-warning d-flex align-items-center" role="alert">
                        <div>
                            Kamu belum memiliki kedua pembimbing aktif.
                        </div>
                    </div>
                    <script>
                    document.addEventListener("DOMContentLoaded", function() {
                        const btn = document.getElementById("btnAjukanJudul");
                        if (btn) {
                            btn.addEventListener("click", function() {
                                Toastify({
                                    text: "Lengkapi pembimbing utama dan pendamping terlebih dahulu",
                                    duration: 4000,
                                    close: true,
                                    gravity: "top",
                                    position: "right",
                                    backgroundColor: "#dc3545",
                                }).showToast();
                            });
                        }
                    });
                    </script>
                    <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="modal fade" id="editProfilModal" tabindex="-1" aria-labelledby="editProfilModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="border-0 shadow-lg modal-content">
                    <div class="text-white modal-header">
                        <h5 class="modal-title" id="editProfilModalLabel">Edit
                            Profil
                            Mahasiswa</h5>
                        <button type="button" class="btn-close btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <form action="<?= base_url('admin/dashboard/update_profil_mahasiswa') ?>" method="post"
                        enctype="multipart/form-data">
                        <div class="modal-body">
                            <div class="row g-3">

                                <input type="hidden" name="id_user" value="<?= $this->session->userdata('id'); ?>">
                                <input type="hidden" name="photo_lama"
                                    value="<?= $this->session->userdata('photo'); ?>">

                                <div class="col-md-6">
                                    <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
                                    <input type="text" name="nama" id="nama" class="form-control"
                                        value="<?= $mahasiswa['nama'] ?? '' ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="nim" class="form-label fw-semibold">NIM</label>
                                    <input hidden name="nim_lama" value="<?= $mahasiswa['nim'] ?? '' ?>">
                                    <input type="text" name="nim" id="nim" class="form-control"
                                        value="<?= $mahasiswa['nim'] ?? '' ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="jenis_kelamin" class="form-label fw-semibold">Jenis Kelamin</label>
                                    <label for="jenis_kelamin">Jenis Kelamin</label>
                                    <select name="jenis_kelamin" id="jenis_kelamin" class="form-control">
                                        <option value="">- Pilih Jenis Kelamin -</option>
                                        <option value="Laki-laki"
                                            <?=set_select('jenis_kelamin', 'Laki-laki', ($mahasiswa['jenis_kelamin']=='Laki-laki'))?>>
                                            Laki-laki</option>
                                        <option value="Perempuan"
                                            <?=set_select('jenis_kelamin', 'Perempuan', ($mahasiswa['jenis_kelamin']=='Perempuan'))?>>
                                            Perempuan</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="prodi" class="form-label fw-semibold">Program Studi</label>
                                    <select name="prodi" id="prodi" class="form-select" required>
                                        <option value="">- Pilih Program Studi -</option>
                                        <?php foreach ($prodi as $p): ?>
                                        <option value="<?= $p['nama_prodi']; ?>"
                                            <?= isset($mahasiswa['prodi']) && $mahasiswa['prodi'] == $p['nama_prodi'] ? 'selected' : ''; ?>>
                                            <?= $p['kode_prodi']; ?> - <?= $p['nama_prodi']; ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="konsentrasi">Konsentrasi</label>
                                    <select name="konsentrasi" id="konsentrasi" class="form-control">
                                        <option value="">- Pilih Konsentrasi -</option>
                                        <?php foreach ($konsentrasi as $k): ?>
                                        <option value="<?= $k['konsentrasi']; ?>"
                                            <?= isset($mahasiswa['konsentrasi']) && $mahasiswa['konsentrasi'] == $k['konsentrasi'] ? 'selected' : ''; ?>>
                                            <?= $k['konsentrasi']; ?> - <?= $k['prodi']; ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="tempat_lahir" class="form-label fw-semibold">Tempat Lahir</label>
                                    <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control"
                                        value="<?= $mahasiswa['tempat_lahir'] ?? '' ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="tanggal_lahir" class="form-label fw-semibold">Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control"
                                        value="<?= $mahasiswa['tanggal_lahir'] ?? '' ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="kontak" class="form-label fw-semibold">Kontak</label>
                                    <input type="text" name="kontak" id="kontak" class="form-control"
                                        value="<?= $mahasiswa['kontak'] ?? '' ?>">
                                </div>

                                <div class="col-12">
                                    <label for="alamat" class="form-label fw-semibold">Alamat</label>
                                    <textarea name="alamat" id="alamat" class="form-control"
                                        rows="3"><?= $mahasiswa['alamat'] ?? '' ?></textarea>
                                </div>

                                <div class="col-12">
                                    <label for="photo" class="form-label fw-semibold">Foto Profil (opsional)</label>
                                    <input type="file" name="photo" id="photo" class="form-control" accept="image/*">
                                    <small class="text-muted fst-italic">Kosongkan jika tidak ingin mengubah
                                        foto.</small>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </section>
</div>