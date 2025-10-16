<div class="page-heading">
    <h4 class="mb-3 text-primary">
        <i class="bi bi-chat-dots"></i> Bimbingan Online
    </h4>
    <p class="text-muted mb-4">
        Komunikasikan proses bimbingan dengan dosen pembimbing utama dan pendamping kamu secara online
    </p>

    <?php if (!empty($pembimbing)): ?>
    <div class="row g-4">
        <?php 
        // pisahkan pembimbing utama & pendamping biar posisi fix
        $utama = array_filter($pembimbing, function($pb) {  return strtolower($pb['tipe']) == 'utama';});
        $pendamping = array_filter($pembimbing, function($pb) {  return strtolower($pb['tipe']) == 'pendamping';});
      ?>

        <!-- Pembimbing Utama -->
        <div class="col-lg-6">
            <?php if (!empty($utama)): ?>
            <?php foreach ($utama as $p): 
            $photo = $p['photo'] && file_exists(FCPATH.'uploads/photo/'.$p['photo'])
              ? base_url('uploads/photo/'.$p['photo'])
              : base_url('assets/img/default-profile.jpg');
          ?>
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden hover-scale h-100">
                <div class="card-header text-white fw-semibold py-3"
                    style="background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);">
                    <i class="bi bi-star-fill me-2"></i> Pembimbing Utama
                </div>
                <div class="card-body text-center p-4">
                    <img src="<?= $photo; ?>" alt="Foto Dosen" class="rounded-circle border border-light shadow-sm mb-3"
                        style="width:110px; height:110px; object-fit:cover;">
                    <h5 class="fw-bold text-primary mb-1"><?= $p['nama_dosen']; ?></h5>
                    <p class="text-muted small mb-1"><?= $p['jabatan']; ?></p>
                    <p class="text-secondary small fst-italic mb-3"><?= $p['bidang_keahlian']; ?></p>
                    <a href="<?= base_url('mahasiswa/bimbingan/chat/'.$p['id_dosen']); ?>"
                        class="btn btn-primary btn-sm px-4 rounded-pill shadow-sm">
                        <i class="bi bi-chat-dots-fill me-1"></i> Buka Chat
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
            <?php else: ?>
            <div class="alert alert-light text-center py-5 border-dashed">
                <i class="bi bi-person-dash fs-3 text-primary"></i>
                <div class="fw-semibold mt-2">Belum ada pembimbing utama</div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Pembimbing Pendamping -->
        <div class="col-lg-6">
            <?php if (!empty($pendamping)): ?>
            <?php foreach ($pendamping as $p): 
            $photo = $p['photo'] && file_exists(FCPATH.'uploads/photo/'.$p['photo'])
              ? base_url('uploads/photo/'.$p['photo'])
              : base_url('assets/img/default-profile.jpg');
          ?>
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden hover-scale h-100">
                <div class="card-header text-white fw-semibold py-3"
                    style="background: linear-gradient(135deg, #16a34a 0%, #22c55e 100%);">
                    <i class="bi bi-people-fill me-2"></i> Pembimbing Pendamping
                </div>
                <div class="card-body text-center p-4">
                    <img src="<?= $photo; ?>" alt="Foto Dosen" class="rounded-circle border border-light shadow-sm mb-3"
                        style="width:110px; height:110px; object-fit:cover;">
                    <h5 class="fw-bold text-success mb-1"><?= $p['nama_dosen']; ?></h5>
                    <p class="text-muted small mb-1"><?= $p['jabatan']; ?></p>
                    <p class="text-secondary small fst-italic mb-3"><?= $p['bidang_keahlian']; ?></p>
                    <a href="<?= base_url('mahasiswa/bimbingan/chat/'.$p['id_dosen']); ?>"
                        class="btn btn-success btn-sm px-4 rounded-pill shadow-sm">
                        <i class="bi bi-chat-dots-fill me-1"></i> Buka Chat
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
            <?php else: ?>
            <div class="alert alert-light text-center py-5 border-dashed">
                <i class="bi bi-person-dash fs-3 text-success"></i>
                <div class="fw-semibold mt-2">Belum ada pembimbing pendamping</div>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php else: ?>
    <div class="alert alert-info border-0 shadow-sm text-center py-4 mt-4">
        <i class="bi bi-info-circle me-2"></i>
        Belum ada dosen pembimbing yang disetujui. Silakan pilih pembimbing terlebih dahulu.
    </div>
    <?php endif; ?>
</div>