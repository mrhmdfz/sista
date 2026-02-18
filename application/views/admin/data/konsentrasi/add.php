<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="order-last col-12 col-md-6 order-md-1">
                <h4>Tambah <?= $title; ?></h4>
            </div>
            <div class="order-first col-12 col-md-6 order-md-2">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/konsentrasi'); ?>">Konsentrasi</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Tambah</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<section id="basic-vertical-layouts">
    <div class="row match-height d-flex justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Silahkan isi form di bawah ini!</h4>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('admin/konsentrasi/add'); ?>" method="POST" class="form form-vertical">
                        <div class="form-body">
                            <div class="form-group mb-3">
                                <label for="konsentrasi" class="form-label">Konsentrasi</label>
                                <input type="text" class="form-control" id="konsentrasi" name="konsentrasi"
                                    placeholder="Masukkan nama konsentrasi" value="<?= set_value('konsentrasi') ?>">
                                <div class="text-danger small">
                                    <?= form_error('konsentrasi'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="prodi">Program Studi</label>
                                <select name="prodi" id="prodi" class="form-control">
                                    <option value="">- Pilih Program Studi -</option>
                                    <?php foreach ($prodi as $p): ?>
                                    <option value="<?=$p['nama_prodi']?>" <?=set_select('prodi', $p['nama_prodi'])?>>
                                        <?=$p['kode_prodi']?> - <?=$p['nama_prodi']?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="text-danger"><?=form_error('prodi');?></div>
                            </div>
                            <div class="col-12 d-flex justify-content-end">
                                <button type="submit" class="mb-1 btn btn-primary me-1">Tambah</button>
                                <a href="<?= base_url('admin/konsentrasi'); ?>"
                                    class="mb-1 btn btn-light-secondary">Batal</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>