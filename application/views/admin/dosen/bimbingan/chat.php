<div class="border-0 shadow-sm card">

    <!-- ===== DESKTOP VIEW ===== -->
    <div class="d-none d-md-block">
        <!-- Header Mahasiswa -->
        <div class="py-3 card-header border-bottom">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <?php
                    $photo = !empty($mahasiswa['photo']) && file_exists(FCPATH . 'uploads/photo/' . $mahasiswa['photo'])
                        ? base_url('uploads/photo/' . $mahasiswa['photo'])
                        : base_url('assets/img/default-profile.jpg');
                    ?>
                    <img src="<?= $photo; ?>" alt="Foto Mahasiswa" class="border rounded-circle me-3"
                        style="width:60px;height:60px;object-fit:cover;">
                    <div>
                        <h6 class="mb-1 fw-bold text-primary"><?= $mahasiswa['nama']; ?></h6>
                        <div class="small text-muted">NIM: <?= $mahasiswa['nim']; ?></div>
                        <div class="small text-muted fst-italic"><?= $mahasiswa['prodi']; ?> -
                            <?= $mahasiswa['konsentrasi']; ?></div>
                    </div>
                </div>
                <div class="gap-2 d-flex">
                    <a href="<?= base_url('admin/dosen/bimbingan'); ?>"
                        class="px-3 btn btn-outline-secondary btn-sm rounded-pill">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button type="button" class="px-3 btn btn-outline-primary btn-sm rounded-pill"
                        onclick="location.reload()">
                        <i class="bi bi-arrow-clockwise"></i> Refresh
                    </button>
                </div>
            </div>
        </div>

        <!-- Area Chat -->
        <div class="p-4 card-body" style="height:65vh;overflow-y:auto;">
            <?php if (empty($chat)): ?>
            <div class="mt-5 text-center text-muted">Belum ada percakapan.</div>
            <?php else: ?>
            <?php foreach ($chat as $c): ?>
            <?php
            $isDosen = ($c['role'] == 2);
            $align = $isDosen ? 'justify-content-end' : 'justify-content-start';
            $bubble = $isDosen ? 'bg-primary text-white' : 'bg-light border';
            $photoUser = $isDosen
                ? (!empty($this->session->userdata('photo')) ? base_url('uploads/photo/' . $this->session->userdata('photo')) : base_url('assets/img/default-profile.jpg'))
                : $photo;
            ?>
            <div class="d-flex <?= $align; ?> mb-3">
                <?php if (!$isDosen): ?>
                <img src="<?= $photoUser; ?>" class="border rounded-circle me-2"
                    style="width:35px;height:35px;object-fit:cover;">
                <?php endif; ?>

                <div class="<?= $bubble; ?> p-3 rounded-3 shadow-sm" style="max-width:70%;word-wrap:break-word;">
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
                    else $icon = 'bi-file-earmark';
                    ?>
                    <a href="<?= $file_path; ?>" target="_blank"
                        class="d-inline-block mt-1 text-decoration-none <?= $isDosen ? 'text-white' : 'text-primary'; ?>">
                        <i
                            class="bi <?= $icon; ?> me-1"></i><?= strlen($c['attachment']) > 25 ? substr($c['attachment'],0,25).'...' : $c['attachment']; ?>
                    </a>
                    <?php endif; ?>

                    <div class="mt-1 opacity-75 small text-end"><?= date('d M Y H:i', strtotime($c['created_at'])); ?>
                    </div>
                </div>

                <?php if ($isDosen): ?>
                <img src="<?= $photoUser; ?>" class="border rounded-circle ms-2"
                    style="width:35px;height:35px;object-fit:cover;">
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Form -->
        <div class="p-3 card-footer border-top">
            <form action="<?= base_url('dosen/bimbingan/send_message'); ?>" method="POST" enctype="multipart/form-data"
                id="chatFormDesktop">
                <input type="hidden" name="id_mahasiswa" value="<?= $id_mahasiswa; ?>">
                <input type="hidden" name="id_dosen" value="<?= $id_dosen; ?>">

                <div class="gap-2 mb-2 d-flex align-items-center">
                    <label class="mb-0 btn btn-outline-secondary rounded-pill" title="Lampirkan file">
                        <i class="bi bi-paperclip"></i> Lampirkan
                        <input type="file" name="attachment" id="attachmentDesktop" class="d-none"
                            accept=".jpg,.png,.jpeg,.pdf,.docx,.doc">
                    </label>
                    <div id="fileNameDesktop" class="small text-muted fst-italic flex-grow-1 text-truncate"></div>
                </div>

                <div class="gap-2 d-flex align-items-center">
                    <textarea name="komentar" id="komentarDesktop" class="p-3 shadow-sm form-control rounded-3" rows="2"
                        placeholder="Ketik pesan..." maxlength="250" style="resize:none;"></textarea>
                    <button type="submit" id="btnSendDesktop" class="px-4 btn btn-primary rounded-pill">
                        <i class="bi bi-send-fill"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ===== MOBILE VIEW ===== -->
    <div class="d-block d-md-none">
        <div class="py-3 text-center text-white card-header bg-primary">
            <h6 class="mb-0 fw-bold"><i class="bi bi-person-fill"></i> <?= $mahasiswa['nama']; ?></h6>
            <small class="d-block">NIM: <?= $mahasiswa['nim']; ?> | <?= $mahasiswa['prodi']; ?></small>
        </div>

        <div class="p-3 card-body" style="height:60vh;overflow-y:auto;">
            <?php if (empty($chat)): ?>
            <div class="mt-4 text-center text-muted">Belum ada percakapan.</div>
            <?php else: ?>
            <?php foreach ($chat as $c): ?>
            <?php
            $isDosen = ($c['role'] == 2);
            $bubbleColor = $isDosen ? 'bg-info text-white' : 'bg-light border';
            ?>
            <div class="d-flex flex-column mb-3 <?= $isDosen ? 'align-items-end' : 'align-items-start'; ?>">
                <div class="<?= $bubbleColor; ?> p-3 rounded-3 shadow-sm" style="max-width:90%;word-wrap:break-word;">
                    <?php if (!empty($c['komentar'])): ?>
                    <p class="mb-2"><?= nl2br(htmlspecialchars($c['komentar'])); ?></p>
                    <?php endif; ?>

                    <?php if (!empty($c['attachment'])): ?>
                    <a href="<?= base_url('uploads/bimbingan/' . $c['attachment']); ?>" target="_blank"
                        class="small d-inline-block text-decoration-none <?= $isDosen ? 'text-white' : 'text-primary'; ?>">
                        <i
                            class="bi bi-paperclip me-1"></i><?= strlen($c['attachment']) > 10 ? substr($c['attachment'],0,10).'...' : $c['attachment']; ?>
                    </a>
                    <?php endif; ?>

                    <div class="mt-1 opacity-75 small text-end"><?= date('d M Y H:i', strtotime($c['created_at'])); ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="p-2 card-footer border-top">
            <form action="<?= base_url('dosen/bimbingan/send_message'); ?>" method="POST" enctype="multipart/form-data"
                id="chatFormMobile" class="gap-2 d-flex flex-column">
                <input type="hidden" name="id_mahasiswa" value="<?= $id_mahasiswa; ?>">
                <input type="hidden" name="id_dosen" value="<?= $id_dosen; ?>">

                <label class="mb-0 btn btn-outline-secondary w-100 rounded-pill" title="Lampirkan file">
                    <i class="bi bi-paperclip"></i> Pilih File
                    <input type="file" name="attachment" id="attachmentMobile" class="d-none"
                        accept=".jpg,.png,.jpeg,.pdf,.docx,.doc">
                </label>
                <div id="fileNameMobile" class="text-center small text-muted fst-italic"></div>

                <textarea name="komentar" id="komentarMobile" class="shadow-sm form-control rounded-3" rows="2"
                    placeholder="Ketik pesan..." maxlength="250"></textarea>

                <button type="submit" id="btnSendMobile" class="btn btn-primary rounded-pill">
                    <i class="bi bi-send-fill"></i> Kirim
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function handleFileInput(fileInputId, previewId, sendBtnId, textAreaId) {
    const fileInput = document.getElementById(fileInputId);
    const fileNamePreview = document.getElementById(previewId);
    const textArea = document.getElementById(textAreaId);
    const sendBtn = document.getElementById(sendBtnId);

    function toggleSendButton() {
        const hasText = textArea.value.trim().length > 0;
        const hasFile = fileInput.files.length > 0;
        sendBtn.disabled = !(hasText || hasFile);
    }

    fileInput.addEventListener('change', () => {
        fileNamePreview.textContent = fileInput.files.length ? fileInput.files[0].name : '';
        toggleSendButton();
    });
    textArea.addEventListener('input', toggleSendButton);
    toggleSendButton();
}

handleFileInput('attachmentDesktop', 'fileNameDesktop', 'btnSendDesktop', 'komentarDesktop');
handleFileInput('attachmentMobile', 'fileNameMobile', 'btnSendMobile', 'komentarMobile');
</script>