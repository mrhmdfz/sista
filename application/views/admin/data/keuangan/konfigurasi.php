<div class="page-heading">
    <h4 class="fw-bold text-primary">
        <i class="bi bi-gear"></i> Konfigurasi Honor Dosen
    </h4>
</div>

<section class="section">
    <div class="card shadow-sm border-0">
        <div class="card-body">

            <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
            <?php endif; ?>

            <form action="<?= base_url('admin/konfigurasi/update') ?>" method="post">

                <!-- Global -->
                <!-- <h6 class="text-success"><i class="bi bi-wallet2"></i> Honor Global (Default)</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label>Bimbingan (Rp)</label>
                        <input type="number" name="honor_bimbing" class="form-control"
                            value="<?= $konfigurasi['global']->honor_bimbing ?>">
                    </div>
                    <div class="col-md-4">
                        <label>Uji Proposal (Rp)</label>
                        <input type="number" name="honor_uji_proposal" class="form-control"
                            value="<?= $konfigurasi['global']->honor_uji_proposal ?>">
                    </div>
                    <div class="col-md-4">
                        <label>Uji Kompre (Rp)</label>
                        <input type="number" name="honor_uji_kompre" class="form-control"
                            value="<?= $konfigurasi['global']->honor_uji_kompre ?>">
                    </div>
                </div> -->

                <h5 class="text-warning mb-4"><i class="bi bi-person-badge"></i> Pengaturan Honor</h5>
                <div class="table-responsive mb-3">
                    <table class="table table-bordered align-middle table-striped" id="table_honorjabatan">
                        <thead>
                            <tr>
                                <th>Jabatan</th>
                                <th>Pembimbing (Rp)</th>
                                <th>Uji Proposal (Rp)</th>
                                <th>Uji Kompre (Rp)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($konfigurasi['peran'] as $p): ?>
                            <tr>
                                <td><?= $p->jabatan ?></td>
                                <td><input type="number" class="form-control" name="peran[<?= $p->id ?>][honor_bimbing]"
                                        value="<?= $p->honor_bimbing ?>"></td>
                                <td><input type="number" class="form-control"
                                        name="peran[<?= $p->id ?>][honor_uji_proposal]"
                                        value="<?= $p->honor_uji_proposal ?>"></td>
                                <td><input type="number" class="form-control"
                                        name="peran[<?= $p->id ?>][honor_uji_kompre]"
                                        value="<?= $p->honor_uji_kompre ?>"></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>
</section>