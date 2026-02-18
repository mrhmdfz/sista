<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="order-last col-12 col-md-6 order-md-1">
                <h4>Ubah <?=$title;?></h4>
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
                    <p><?= validation_errors();?></p>
                </div>
                <div class="card-body">
                    <form action="<?=base_url('admin/users/update');?>" method="POST" class="form form-vertical"
                        enctype="multipart/form-data">
                        <div class="form-body">
                            <div class="form-group">
                                <label for="fullname">Nama Lengkap</label>
                                <input type="hidden" name="id_user" value="<?=$users['id_user'];?>">
                                <input type="hidden" name="role" value="<?=$users['role'];?>">
                                <input type="text" class="form-control" id="fullname" name="fullname"
                                    value="<?=set_value('fullname', $users['fullname'])?>">
                                <div class="text-danger">
                                    <?=form_error('fullname');?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="username">Username</label>
                                <input type="text" class="form-control" id="username" name="username"
                                    value="<?=$users['username']?>">
                            </div>
                            <div class="form-group">
                                <label for="password_old">Password Lama</label>
                                <input type="hidden" id="password" name="password" value="<?=$users['password']?>">
                                <input type="password" class="form-control" id="password_old" name="password_old"
                                    value="">
                            </div>
                            <div class="form-group">
                                <label for="password_new">Password Baru</label>
                                <input type="password" class="form-control" id="password_new" name="password_new"
                                    value="">
                            </div>
                            <?php if ($this->session->userdata('role') == '1'): ?>
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select name="status" id="status" class="form-control">
                                    <option value="1" <?php if ($users['status'] == '1') {echo 'selected';}?>>
                                        Aktif
                                    </option>
                                    <option value="0" <?php if ($users['status'] == '0') {echo 'selected';}?>>
                                        Non-Aktif
                                    </option>
                                </select>
                                <div class="text-danger">
                                    <?=form_error('status');?>
                                </div>
                            </div>
                            <?php else: ?>
                            <input type="hidden" name="status" value="<?=$users['status'];?>">
                            <?php endif; ?>
                            <?php if ($this->session->userdata('role') == '1'): ?>
                            <div class="form-group">
                                <label for="prodi">Program Studi</label>
                                <select name="prodi" id="prodi" class="form-control">
                                    <option value="" <?= (empty($users['prodi'])) ? 'selected' : ''; ?>>
                                        Tidak ada prodi</option>
                                    <?php foreach ($prodi as $p): ?>
                                    <option value="<?= $p['nama_prodi']; ?>"
                                        <?= ($users['prodi'] == $p['nama_prodi']) ? 'selected' : ''; ?>>
                                        <?= $p['kode_prodi']; ?> - <?= $p['nama_prodi']; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="text-danger"><?=form_error('prodi');?></div>
                            </div>
                            <?php endif; ?>
                            <div class="form-group">
                                <label for="photo">Ubah Foto Profil</label>
                                <input accept=".jpg, .png, .jpeg" type="file" class="form-control" id="photo"
                                    name="photo">
                                <input type="hidden" value="<?=$users['photo'];?>" name="photo_lama">
                                <div class="text-danger">
                                    <?=form_error('photo');?>
                                </div>
                            </div>
                            <div class="col-12 d-flex justify-content-end">
                                <button type="submit" class="mb-1 btn btn-primary me-1">Simpan</button>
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