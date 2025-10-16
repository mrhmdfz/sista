<div class="page-heading">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h4 class="fw-bold text-primary mb-1"><i class="bi bi-calendar-event me-2"></i> Atur Jadwal
                Seminar</h4>
            <p class="text-muted small mb-0">Tentukan dosen penguji dan jadwal seminar mahasiswa.</p>
        </div>
        <div class="">
            <a href="<?= base_url('admin/seminar/export_pdf'); ?>" target="_blank"
                class="btn btn-outline-danger btn-sm shadow-sm">
                <i class="bi bi-filetype-pdf me-1"></i> Export PDF
            </a>
            <button class="btn btn-primary btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#modalSeminar">
                <i class="bi bi-plus-lg me-1"></i> Tambah Jadwal
            </button>
        </div>
    </div>
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            <?php if (!empty($proposal) || !empty($komprehensif || !empty($hasil))): ?>
            <!-- SEMINAR PROPOSAL -->
            <h5 class="fw-bold text-primary mb-3"><i class="bi bi-journal-text me-2"></i> Seminar Proposal</h5>
            <div class="table-responsive mb-3">
                <?php if ($proposal): ?>
                <table class="table align-middle table-bordered">
                    <thead class="text-center">
                        <tr>
                            <th>No</th>
                            <th>Mahasiswa</th>
                            <th>Penguji</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Ruang</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach($proposal as $s): ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td><strong><?= $s['nama_mahasiswa']; ?></strong><br><small
                                    class="text-muted"><?= $s['nim']; ?></small></td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="badge bg-info-subtle text-info">1:
                                        <?= $s['pembimbing_utama']; ?></span>
                                    <span class="badge bg-info-subtle text-info">2:
                                        <?= $s['pembimbing_pendamping']; ?></span>
                                    <span class="badge bg-primary-subtle text-primary">3:
                                        <?= $s['penguji_utama']; ?></span>
                                    <span class="badge bg-primary-subtle text-primary">4:
                                        <?= $s['penguji_pendamping']; ?></span>
                                </div>
                            </td>
                            <td class="text-center"><?= tgl_indo($s['tanggal']); ?></td>
                            <td class="text-center"><?= $s['waktu']; ?></td>
                            <td class="text-center"><?= $s['ruang']; ?></td>
                            <td class="text-center">
                                <a href="<?= base_url('admin/seminar/detail/'.$s['id_seminar']); ?>"
                                    class="btn btn-sm btn-outline-primary rounded-pill">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="<?= base_url('admin/seminar/delete/'.$s['id_seminar']); ?>"
                                    class="btn btn-sm btn-outline-danger rounded-pill"
                                    onclick="return confirm('Hapus jadwal ini?');">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <div class="alert alert-warning text-center fw-bold">Belum ada jadwal Seminar Proposal.</div>
                <?php endif; ?>
            </div>
            <!-- SEMINAR HASIL -->
            <h5 class="fw-bold text-primary mb-3"><i class="bi bi-journal-text me-2"></i> Seminar Hasil</h5>
            <div class="table-responsive mb-3">
                <?php if ($hasil): ?>
                <table class="table align-middle table-bordered">
                    <thead class="text-center">
                        <tr>
                            <th>No</th>
                            <th>Mahasiswa</th>
                            <th>Penguji</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Ruang</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach($hasil as $s): ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td><strong><?= $s['nama_mahasiswa']; ?></strong><br><small
                                    class="text-muted"><?= $s['nim']; ?></small></td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="badge bg-info-subtle text-info">1:
                                        <?= $s['pembimbing_utama']; ?></span>
                                    <span class="badge bg-info-subtle text-info">2:
                                        <?= $s['pembimbing_pendamping']; ?></span>
                                    <span class="badge bg-primary-subtle text-primary">3:
                                        <?= $s['penguji_utama']; ?></span>
                                    <span class="badge bg-primary-subtle text-primary">4:
                                        <?= $s['penguji_pendamping']; ?></span>
                                </div>
                            </td>
                            <td class="text-center"><?= tgl_indo($s['tanggal']); ?></td>
                            <td class="text-center"><?= $s['waktu']; ?></td>
                            <td class="text-center"><?= $s['ruang']; ?></td>
                            <td class="text-center">
                                <a href="<?= base_url('admin/seminar/detail/'.$s['id_seminar']); ?>"
                                    class="btn btn-sm btn-outline-primary rounded-pill">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="<?= base_url('admin/seminar/delete/'.$s['id_seminar']); ?>"
                                    class="btn btn-sm btn-outline-danger rounded-pill"
                                    onclick="return confirm('Hapus jadwal ini?');">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <div class="alert alert-warning text-center fw-bold">Belum ada jadwal Seminar Hasil.</div>
                <?php endif; ?>
            </div>
            <!-- SEMINAR KOMPREHENSIF -->
            <h5 class="fw-bold text-success mb-3"><i class="bi bi-journal-check me-2"></i> Seminar Komprehensif</h5>
            <div class="table-responsive">
                <?php if ($komprehensif): ?>
                <table class="table align-middle table-bordered">
                    <thead class="text-center">
                        <tr>
                            <th>No</th>
                            <th>Mahasiswa</th>
                            <th>Penguji</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Ruang</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach($komprehensif as $s): ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td><strong><?= $s['nama_mahasiswa']; ?></strong><br><small
                                    class="text-muted"><?= $s['nim']; ?></small></td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="badge bg-info-subtle text-info">1:
                                        <?= $s['pembimbing_utama']; ?></span>
                                    <span class="badge bg-info-subtle text-info">2:
                                        <?= $s['pembimbing_pendamping']; ?></span>
                                    <span class="badge bg-primary-subtle text-primary">3:
                                        <?= $s['penguji_utama']; ?></span>
                                    <span class="badge bg-primary-subtle text-primary">4:
                                        <?= $s['penguji_pendamping']; ?></span>
                                </div>
                            </td>
                            <td class="text-center"><?= tgl_indo($s['tanggal']); ?></td>
                            <td class="text-center"><?= $s['waktu']; ?></td>
                            <td class="text-center"><?= $s['ruang']; ?></td>
                            <td class="text-center">
                                <a href="<?= base_url('admin/seminar/detail/'.$s['id_seminar']); ?>"
                                    class="btn btn-sm btn-outline-primary rounded-pill">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="<?= base_url('admin/seminar/delete/'.$s['id_seminar']); ?>"
                                    class="btn btn-sm btn-outline-danger rounded-pill"
                                    onclick="return confirm('Hapus jadwal ini?');">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <div class="alert alert-warning text-center fw-bold">Belum ada jadwal Seminar Komprehensif.</div>
                <?php endif; ?>
            </div>
            <?php else: ?>
            <div class="alert alert-warning text-center fw-bold">
                <i class="bi bi-info-circle me-2"></i> Belum ada jadwal seminar yang dibuat.
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal Tambah Jadwal -->
<div class="modal fade" id="modalSeminar" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form action="<?= base_url('admin/seminar/save'); ?>" method="POST">
                <div class="modal-header rounded-top-4">
                    <h5 class="modal-title"><i class="bi bi-calendar-plus me-2"></i> Tambah Jadwal Seminar</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tipe Seminar</label>
                            <select name="tipe" class="form-select" required>
                                <option value="proposal">Seminar Proposal</option>
                                <option value="hasil">Seminar Hasil</option>
                                <option value="komprehensif">Seminar Komprehensif</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Pilih Mahasiswa</label>
                            <select name="id_mahasiswa" id="selectMahasiswa" class="form-select" required>
                                <option value="">-- Pilih Mahasiswa --</option>
                                <?php foreach ($mahasiswa as $m): ?>
                                <option value="<?= $m['id_mahasiswa']; ?>">
                                    <?= $m['nama']; ?> (<?= $m['nim']; ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Pembimbing Utama</label>
                            <input type="text" name="pembimbing_utama_nama" id="pembimbingUtama"
                                class="form-control select-dosen" readonly>
                            <input type="hidden" name="id_pembimbing_utama" id="idPembimbingUtama">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Pembimbing Pendamping</label>
                            <input type="text" name="pembimbing_pendamping_nama" id="pembimbingPendamping"
                                class="form-control select-dosen" readonly>
                            <input type="hidden" name="id_pembimbing_pendamping" id="idPembimbingPendamping">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Penguji Utama</label>
                            <select name="id_penguji_utama" class="form-select select-dosen" required>
                                <option value="">-- Pilih Dosen --</option>
                                <?php foreach($dosen as $d): ?>
                                <option value="<?= $d['id_dosen']; ?>"><?= $d['nama']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Penguji Pendamping</label>
                            <select name="id_penguji_pendamping" class="form-select select-dosen" required>
                                <option value="">-- Pilih Dosen --</option>
                                <?php foreach($dosen as $d): ?>
                                <option value="<?= $d['id_dosen']; ?>"><?= $d['nama']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tanggal Seminar</label>
                            <input type="date" name="tanggal" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Waktu</label>
                            <select name="waktu" class="form-select" required>
                                <option value="08.00 - 10.00">08.00 - 10.00</option>
                                <option value="10.00 - 12.00">10.00 - 12.00</option>
                                <option value="13.00 - 15.00">13.00 - 15.00</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Ruang Seminar</label>
                            <select name="ruang" class="form-select" required>
                                <option value="Seminar 1">Seminar 1</option>
                                <option value="Seminar 2">Seminar 2</option>
                                <option value="Seminar 3">Seminar 3</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('selectMahasiswa').addEventListener('change', function() {
    const id = this.value;
    if (!id) return;

    // ambil pembimbing
    fetch(`<?= base_url('admin/seminar/getPembimbing/'); ?>${id}`)
        .then(res => res.json())
        .then(data => {
            document.getElementById('pembimbingUtama').value = data.utama;
            document.getElementById('idPembimbingUtama').value = data.id_utama;
            document.getElementById('pembimbingPendamping').value = data.pendamping;
            document.getElementById('idPembimbingPendamping').value = data.id_pendamping;
        });

    // ambil penguji (kecuali pembimbing)
    fetch(`<?= base_url('admin/seminar/getDosenPenguji/'); ?>${id}`)
        .then(res => res.json())
        .then(data => {
            const u = document.querySelector('select[name="id_penguji_utama"]');
            const p = document.querySelector('select[name="id_penguji_pendamping"]');
            u.innerHTML = '<option value="">-- Pilih Dosen --</option>';
            p.innerHTML = '<option value="">-- Pilih Dosen --</option>';
            data.forEach(d => {
                u.innerHTML += `<option value="${d.id_dosen}">${d.nama} (${d.nidn})</option>`;
                p.innerHTML += `<option value="${d.id_dosen}">${d.nama} (${d.nidn})</option>`;
            });
        });
});
</script>

<script>
document.querySelectorAll('.select-dosen').forEach(select => {
    select.addEventListener('change', () => {
        const selected = [];
        document.querySelectorAll('.select-dosen').forEach(s => {
            if (s.value) selected.push(s.value);
        });

        document.querySelectorAll('.select-dosen option').forEach(opt => {
            if (opt.value && selected.includes(opt.value)) {
                // disable all other options that already chosen
                opt.disabled = true;
            } else {
                opt.disabled = false;
            }
        });

        // keep selected options active (not disabled)
        document.querySelectorAll('.select-dosen').forEach(s => {
            if (s.value) {
                const selectedOption = s.querySelector(`option[value="${s.value}"]`);
                if (selectedOption) selectedOption.disabled = false;
            }
        });
    });
});
</script>