<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="order-last col-12 col-md-6 order-md-1">
                <h4>Tambah <?=$title;?></h4>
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
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Silahkan isi form dibawah ini!</h4>
                </div>
                <div class="card-body">
                    <form action="<?=base_url('admin/users/add');?>" method="POST" class="form form-vertical"
                        enctype="multipart/form-data">
                        <div class="form-body">
                            <div class="form-group">
                                <label for="fullname">Nama Lengkap</label>
                                <input type="text" class="form-control" id="fullname" name="fullname"
                                    placeholder="Nama Lengkap" value="<?=set_value('fullname')?>">
                                <div class="text-danger">
                                    <?=form_error('fullname');?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="username">Username</label>
                                <input type="text" class="form-control" id="username" name="username"
                                    placeholder="Username" value="<?=set_value('username')?>">
                                <div class="text-danger">
                                    <?=form_error('username');?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="password">Password</label>
                                <input type="password" class="form-control" id="password" name="password"
                                    placeholder="Password" value="<?=set_value('password')?>">
                                <div class="text-danger">
                                    <?=form_error('password');?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="role">Role</label>
                                <select name="role" id="role" class="form-control">
                                    <option value="1">Admin</option>
                                </select>
                                <div class="text-danger">
                                    <?=form_error('role');?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="prodi">Program Studi</label>
                                <select name="prodi" id="prodi" class="form-control">
                                    <option value="" disabled selected>- Pilih Program Studi -</option>
                                    <option value="">Tidak ada prodi</option>
                                    <?php foreach ($prodi as $p): ?>
                                    <option value="<?=$p['nama_prodi']?>" <?=set_select('prodi', $p['nama_prodi'])?>>
                                        <?=$p['kode_prodi']?> - <?=$p['nama_prodi']?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="text-danger"><?=form_error('prodi');?></div>
                            </div>
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select name="status" id="status" class="form-control">
                                    <option value="" selected disabled>- Pilih Status -</option>
                                    <option value="1">Aktif</option>
                                    <option value="0">Non-Aktif</option>
                                </select>
                                <div class="text-danger">
                                    <?=form_error('status');?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="photo">Upload Foto Profil</label>
                                <input accept=".jpg,.png,.jpeg" type="file" class="form-control" id="photo"
                                    name="photo">
                                <div class="text-danger">
                                    <?=form_error('photo');?>
                                </div>
                            </div>
                            <div class="col-12 d-flex justify-content-end">
                                <button type="submit" class="mb-1 btn btn-primary me-1">Tambah</button>
                                <a href="<?=base_url('admin/users');?>"
                                    class="mb-1 btn btn-light-secondary me-1">Batal</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- // Basic Vertical form layout section end -->