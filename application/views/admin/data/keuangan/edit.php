<div class="page-heading">
    <h4 class="fw-bold text-primary">
        <i class="bi bi-pencil-square"></i> Edit Keuangan Dosen
    </h4>
</div>

<section class="section">
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="<?= base_url('admin/keuangan/update/'.$row->id_keuangan) ?>" method="post">

                <!-- Data Dosen -->
                <div class="p-3 rounded mb-4">
                    <h6 class="mb-1"><i class="bi bi-person-badge"></i> Data Dosen</h6>
                    <input type="text" class="form-control mt-1" value="<?= $row->nama ?>" readonly>
                </div>

                <!-- Bimbingan -->
                <div class="border-start border-4 border-success p-3 mb-3 bg-light-subtle rounded">
                    <h6 class="text-success mb-3"><i class="bi bi-journal-text"></i> Bimbingan Mahasiswa</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Total Bimbing</label>
                            <input type="number" class="form-control" name="total_bimbing"
                                value="<?= $row->total_bimbing ?>">
                        </div>
                    </div>
                </div>

                <!-- Uji Proposal -->
                <div class="border-start border-4 border-info p-3 mb-3 bg-light-subtle rounded">
                    <h6 class="text-info mb-3"><i class="bi bi-book"></i> Uji Proposal</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Total Uji Proposal</label>
                            <input type="number" class="form-control" name="total_uji_proposal"
                                value="<?= $row->total_uji_proposal ?>">
                        </div>
                    </div>
                </div>

                <!-- Uji Komprehensif -->
                <div class="border-start border-4 border-primary p-3 mb-3 bg-light-subtle rounded">
                    <h6 class="text-primary mb-3"><i class="bi bi-bookmark-check"></i> Uji Komprehensif</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Total Uji Komprehensif</label>
                            <input type="number" class="form-control" name="total_uji_kompre"
                                value="<?= $row->total_uji_kompre ?>">
                        </div>
                    </div>
                </div>

                <hr>
                <div class="mt-3 d-flex justify-content-end gap-2">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                    <a href="<?= base_url('admin/keuangan') ?>" class="btn btn-secondary"><i
                            class="bi bi-arrow-left"></i> Kembali</a>
                </div>
            </form>
        </div>
    </div>
</section>