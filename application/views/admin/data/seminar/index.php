<div class="page-heading">
    <div class="flex-wrap mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="mb-1 fw-bold text-primary"><i class="bi bi-calendar-event me-2"></i> Atur Jadwal
                Seminar</h4>
            <p class="mb-0 text-muted small">Tentukan dosen penguji dan jadwal seminar mahasiswa.</p>
        </div>
        <div class="">
            <button class="shadow-sm btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalExport">
                <i class="bi bi-filetype-pdf me-1"></i> Cetak Jadwal
            </button>
            <!-- <a href="<?= base_url('admin/seminar/export_pdf_rekap'); ?>" class="btn btn-outline-danger btn-sm" target="_blank">
                <i class="fa fa-file-pdf"></i> Rekap Dosen
            </a> -->
            <button class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalRekap">
                <i class="bi bi-file-earmark-pdf"></i> Rekap Dosen
            </button>
            <button class="shadow-sm btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalSeminar">
                <i class="bi bi-plus-lg me-1"></i> Tambah Jadwal
            </button>
        </div>
    </div>
    <div class="border-0 shadow-sm card rounded-4">
        <div class="card-body">
            <?php if (!empty($proposal) || !empty($hasil) || !empty($komprehensif)): ?>
            <!-- SEMINAR PROPOSAL -->
            <h5 class="mb-3 fw-bold text-primary"><i class="bi bi-journal-text me-2"></i> Seminar Proposal</h5>
            <div class="mb-3 table-responsive">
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
                                <a href="<?= base_url('admin/seminar/absen_pdf/'.$s['id_seminar']); ?>" 
                                    target="_blank"
                                    class="btn btn-sm btn-outline-secondary rounded-pill">
                                    <i class="bi bi-printer"></i>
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
                <div class="text-center alert alert-warning fw-bold">Belum ada jadwal Seminar Proposal.</div>
                <?php endif; ?>
            </div>
            <!-- SEMINAR HASIL -->
            <h5 class="mb-3 fw-bold text-primary"><i class="bi bi-journal-text me-2"></i> Seminar Hasil</h5>
            <div class="mb-3 table-responsive">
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
                                <a href="<?= base_url('admin/seminar/absen_pdf/'.$s['id_seminar']); ?>" 
                                    target="_blank"
                                    class="btn btn-sm btn-outline-secondary rounded-pill">
                                    <i class="bi bi-printer"></i>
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
                <div class="text-center alert alert-warning fw-bold">Belum ada jadwal Seminar Hasil.</div>
                <?php endif; ?>
            </div>
            <!-- SEMINAR KOMPREHENSIF -->
            <h5 class="mb-3 fw-bold text-success"><i class="bi bi-journal-check me-2"></i> Seminar Komprehensif</h5>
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
                                <a href="<?= base_url('admin/seminar/absen_pdf/'.$s['id_seminar']); ?>" 
                                    target="_blank"
                                    class="btn btn-sm btn-outline-secondary rounded-pill">
                                    <i class="bi bi-printer"></i>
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
                <div class="text-center alert alert-warning fw-bold">Belum ada jadwal Seminar Komprehensif.</div>
                <?php endif; ?>
            </div>
            <?php else: ?>
            <div class="text-center alert alert-warning fw-bold">
                <i class="bi bi-info-circle me-2"></i> Belum ada jadwal seminar yang dibuat.
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal Tambah Jadwal -->
<div class="modal fade" id="modalSeminar" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="border-0 shadow modal-content rounded-4">
            <form action="<?= base_url('admin/seminar/save'); ?>" method="POST">
                <div class="modal-header rounded-top-4">
                    <h5 class="modal-title"><i class="bi bi-calendar-plus me-2"></i> Tambah Jadwal Seminar</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="mb-3 col-md-6">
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
                <div class="border-0 modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Modal Pilih Tipe Seminar -->
<div class="modal fade" id="modalRekap" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="border-0 shadow modal-content rounded-4">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="bi bi-people-fill me-2"></i> Rekap Dosen Penguji
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <form id="formRekap" action="<?= base_url('admin/seminar/export_rekap_pdf'); ?>" method="get" target="_blank">
          <label class="form-label fw-semibold">Pilih Tipe Seminar</label>
          <select name="tipe" class="form-select" required>
            <option value="" selected disabled>-- Pilih Tipe Seminar --</option>
            <option value="proposal">Seminar Proposal</option>
            <option value="hasil">Seminar Hasil</option>
            <option value="komprehensif">Ujian Komprehensif</option>
          </select>
        </form>
      </div>

      <div class="border-0 modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
        <button type="submit" form="formRekap" class="btn btn-danger">
          <i class="bi bi-file-earmark-pdf me-1"></i> Export
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Export PDF -->
<div class="modal fade" id="modalExport" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="border-0 shadow modal-content rounded-4">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-file-earmark-pdf me-2"></i> Export PDF per Tanggal</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="formExportPdf">
          <label class="form-label fw-semibold">Pilih Tanggal Seminar</label>
          <input placeholder="dd/mm/yyyy" type="date" id="exportTanggal" name="tanggal" class="form-control" required>
        </form>
      </div>
      <div class="border-0 modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
        <button type="button" id="btnExportPdf" class="btn btn-danger">
          <i class="bi bi-printer me-1"></i> Export
        </button>
      </div>
    </div>
  </div>
</div>
<script>
document.getElementById('btnExportPdf').addEventListener('click', function() {
    const tanggal = document.getElementById('exportTanggal').value;
    if (!tanggal) {
        alert('Pilih tanggal terlebih dahulu!');
        return;
    }

    // Buka PDF berdasarkan tanggal
    window.open(`<?= base_url('admin/seminar/export_pdf?tanggal='); ?>${tanggal}`, '_blank');
    const modal = bootstrap.Modal.getInstance(document.getElementById('modalExport'));
    modal.hide();
});
</script>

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
                // pisahkan per tipe_pembimbing dosen
                if (d.tipe_pembimbing === '1') {
                    const optionU = document.createElement('option');
                    optionU.value = d.id_dosen;
                    optionU.textContent = d.nama + " (P1)";
                    u.appendChild(optionU);
                    const optionP = document.createElement('option');
                    optionP.value = d.id_dosen;
                    optionP.textContent = d.nama + " (P1)";
                    p.appendChild(optionP);
                } else if (d.tipe_pembimbing === '2') {
                    const optionU = document.createElement('option');
                    optionU.value = d.id_dosen;
                    optionU.textContent = d.nama + " (P2)";
                    u.appendChild(optionU);
                    const optionP = document.createElement('option');
                    optionP.value = d.id_dosen;
                    optionP.textContent = d.nama +" (P2)";
                    p.appendChild(optionP);
                }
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