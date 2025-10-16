<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="order-last col-12 col-md-6 order-md-1">
                <h4>Edit <?= $title; ?></h4>
            </div>
            <div class="order-first col-12 col-md-6 order-md-2">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/bidang'); ?>">Bidang Keahlian</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<section id="basic-vertical-layouts">
    <div class="row match-height d-flex justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Silakan ubah data bidang keahlian di bawah ini!</h4>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('admin/bidang/update'); ?>" method="POST" class="form form-vertical">
                        <div class="form-body">
                            <div class="form-group mb-3">
                                <label for="bidang_keahlian">Bidang Keahlian</label>
                                <input type="hidden" name="id_bidang" id="id_bidang"
                                    value="<?= $bidang['id_bidang']; ?>">
                                <input type="text" class="form-control" id="bidang_keahlian" name="bidang_keahlian"
                                    placeholder="Masukkan bidang keahlian"
                                    value="<?= set_value('bidang_keahlian', $bidang['bidang_keahlian']); ?>">
                                <div class="text-danger small">
                                    <?= form_error('bidang_keahlian'); ?>
                                </div>
                            </div>
                            <div class="col-12 d-flex justify-content-end">
                                <button type="submit" class="mb-1 btn btn-primary me-1">Simpan Perubahan</button>
                                <a href="<?= base_url('admin/bidang'); ?>"
                                    class="mb-1 btn btn-light-secondary">Batal</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>