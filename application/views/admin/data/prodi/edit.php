<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="order-last col-12 col-md-6 order-md-1">
                <h4>Edit <?=$title;?></h4>
            </div>
            <div class="order-first col-12 col-md-6 order-md-2">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?=base_url('admin/dashboard');?>">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?=$title;?></li>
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
                    <h4 class="card-title">Silakan isi form di bawah ini!</h4>
                </div>
                <div class="card-body">
                    <form action="<?=base_url('admin/prodi/update');?>" method="POST" class="form form-vertical">
                        <div class="form-body">
                            <div class="form-group">
                                <label for="kode_prodi">Kode Program Studi</label>
                                <input type="hidden" name="id_prodi" id="id_prodi" value="<?=$prodi['id_prodi'];?>">
                                <input type="text" class="form-control" id="kode_prodi" name="kode_prodi"
                                    placeholder="Masukkan Kode Program Studi"
                                    value="<?=set_value('kode_prodi', $prodi['kode_prodi'])?>">
                                <div class="text-danger">
                                    <?=form_error('kode_prodi');?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="nama_prodi">Nama Program Studi</label>
                                <input type="text" class="form-control" id="nama_prodi" name="nama_prodi"
                                    placeholder="Masukkan Nama Program Studi"
                                    value="<?=set_value('nama_prodi', $prodi['nama_prodi'])?>">
                                <div class="text-danger">
                                    <?=form_error('nama_prodi');?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="deskripsi">Deskripsi</label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"
                                    placeholder="Masukkan Deskripsi"><?=set_value('deskripsi', $prodi['deskripsi'])?></textarea>
                                <div class="text-danger">
                                    <?=form_error('deskripsi');?>
                                </div>
                            </div>
                            <div class="col-12 d-flex justify-content-end">
                                <button type="submit" class="mb-1 btn btn-primary me-1">Simpan</button>
                                <a href="<?=base_url('admin/prodi');?>"
                                    class="mb-1 btn btn-light-secondary me-1">Batal</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>