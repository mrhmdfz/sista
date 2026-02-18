<div class="page-heading">
    <h4 class="fw-bold text-primary">
        <i class="bi bi-plus-circle"></i> Tambah Data Keuangan Dosen
    </h4>
</div>

<section class="section">
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="<?= base_url('admin/keuangan/store') ?>" method="post">

                <!-- Pilih Dosen -->
                <div class="mb-4 p-3 rounded">
                    <label for="id_dosen" class="form-label fw-semibold">
                        <i class="bi bi-person-badge"></i> Pilih Dosen
                    </label>
                    <select name="id_dosen" id="id_dosen" class="form-select" required>
                        <option value="">-- Pilih Dosen --</option>
                        <?php foreach ($dosen as $d): ?>
                        <?php $tipe = ($d->tipe_pembimbing == 1) ? 'P1' : (($d->tipe_pembimbing == 2) ? 'P2' : '-'); ?>
                        <option value="<?= $d->id_dosen ?>"><?= $d->nama ?> - <?= $tipe ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <hr>
                <div class="text-end">
                    <a href="<?= base_url('admin/keuangan') ?>" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>