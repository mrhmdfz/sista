<div class="page-heading">
    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold text-primary mb-1">
                <i class="bi bi-chat-dots"></i> Detail Bimbingan
            </h4>
            <p class="text-muted small mb-0">Riwayat komunikasi lengkap antara mahasiswa dan dosen pembimbing.</p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-primary btn-sm" onclick="location.reload()">
                <i class="bi bi-arrow-clockwise"></i> Refresh
            </button>
            <a href="<?= base_url('admin/bimbingan'); ?>" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Informasi pasangan bimbingan -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body py-3 px-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <div class="avatar avatar-lg border border-3 border-primary-subtle rounded-circle d-flex align-items-center justify-content-center bg-light"
                            style="width:60px; height:60px;">
                            <div class="">
                                <i class="bi bi-mortarboard text-primary fs-4"></i>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">
                            <?= $nama_mahasiswa ?? 'Mahasiswa'; ?>
                        </h6>
                        <small class="text-muted">Mahasiswa Bimbingan</small>
                    </div>
                </div>
                <div class="text-center text-muted">
                    <i class="bi bi-arrow-left-right"></i>
                </div>
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <div class="avatar avatar-lg border border-3 border-success-subtle rounded-circle d-flex align-items-center justify-content-center bg-light"
                            style="width:60px; height:60px;">
                            <div class="">
                                <i class="bi bi-person-workspace text-success fs-4"></i>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">
                            <?= $nama_dosen ?? 'Dosen Pembimbing'; ?>
                        </h6>
                        <small class="text-muted">Dosen Pembimbing</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat chat -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header  border-bottom py-3">
            <h6 class="fw-semibold text-primary mb-0">
                <i class="bi bi-chat-square-text me-2"></i> Riwayat Chat
            </h6>
        </div>

        <div class="card-body p-4" style="height:65vh; overflow-y:auto;">
            <?php if (empty($chat)): ?>
            <div class="text-center text-muted mt-5">Belum ada percakapan.</div>
            <?php else: ?>
            <?php foreach ($chat as $c): ?>
            <?php
                    $isMahasiswa = ($c['pengirim'] == 'mahasiswa');
                    $bubbleColor = $isMahasiswa ? 'border' : 'bg-primary text-white';
                    $align = $isMahasiswa ? 'justify-content-start' : 'justify-content-end';
                    $name = $isMahasiswa ? ($chat[0]['nama_pengirim_mahasiswa'] ?? 'Mahasiswa') : ($chat[0]['nama_pengirim_dosen'] ?? 'Dosen');
                    $avatarColor = $isMahasiswa ? 'bg-light text-primary' : 'bg-light text-primary';
                ?>
            <div class="d-flex <?= $align; ?> mb-4">
                <?php if ($isMahasiswa): ?>
                <div class="me-2">
                    <div class="rounded-circle d-flex align-items-center justify-content-center <?= $avatarColor; ?>"
                        style="width:38px; height:38px;">
                        <div class="">
                            <i class="bi bi-mortarboard-fill"></i>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <div class="<?= $bubbleColor; ?> p-3 rounded-3 shadow-sm" style="max-width:70%;">
                    <div class="fw-semibold small mb-1 <?= $isMahasiswa ? 'text-primary' : 'text-white-50'; ?>">
                        <?= $name; ?>
                    </div>
                    <?php if (!empty($c['komentar'])): ?>
                    <p class="mb-2"><?= nl2br(htmlspecialchars($c['komentar'])); ?></p>
                    <?php endif; ?>

                    <?php if (!empty($c['attachment'])): ?>
                    <?php
                            $file_path = base_url('uploads/bimbingan/' . $c['attachment']);
                            $ext = pathinfo($c['attachment'], PATHINFO_EXTENSION);
                            $icon = 'bi-file-earmark';
                            if (in_array($ext, ['jpg','jpeg','png'])) $icon = 'bi-file-earmark-image';
                            elseif ($ext == 'pdf') $icon = 'bi-file-earmark-pdf';
                            elseif (in_array($ext, ['doc','docx'])) $icon = 'bi-file-earmark-word';
                        ?>
                    <a href="<?= $file_path; ?>" target="_blank"
                        class="d-inline-block mt-1 text-decoration-none <?= $isMahasiswa ? 'text-primary' : 'text-white'; ?>">
                        <i class="bi <?= $icon; ?> me-1"></i><?= $c['attachment']; ?>
                    </a>
                    <?php endif; ?>

                    <div class="small text-muted mt-2 text-end">
                        <i class="bi bi-clock me-1"></i> <?= date('d M Y H:i', strtotime($c['created_at'])); ?>
                    </div>
                </div>

                <?php if (!$isMahasiswa): ?>
                <div class="ms-2">
                    <div class="rounded-circle d-flex align-items-center justify-content-center <?= $avatarColor; ?>"
                        style="width:38px; height:38px;">
                        <div class="">
                            <i class="bi bi-person-workspace"></i>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>