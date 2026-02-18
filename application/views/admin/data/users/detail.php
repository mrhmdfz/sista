<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="order-last col-12 col-md-6 order-md-1">
                <h4>Detail <?=$title;?></h4>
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
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex flex-column align-items-center justify-content-center">
                    <h4 class="card-title">Detail <?=$title;?></h4>
                    <?php if ($users['photo'] == null) : ?>
                    <img style="
                            width: 250px;
                            height: 250px;
                            object-fit: cover;
                            object-position: center;
                            border-radius: 10px;
                            padding: 5px;
                            border: 2px solid #ddd;
                        " src="<?=base_url('assets/img/default-profile.jpg');?>" alt="Foto">
                    <?php else : ?>
                    <img style="
                            width: 250px;
                            height: 250px;
                            object-fit: cover;
                            object-position: center;
                            border-radius: 10px;
                            padding: 5px;
                            border: 2px solid #ddd;
                        " src="<?=base_url('uploads/photo/');?><?=$users['photo'];?>" alt="Foto">
                    <?php endif;?>
                </div>
                <div class="card-body">
                    <div class="form-body">
                        <div class="form-group">
                            <label for="fullname">Nama Lengkap</label>
                            <input type="text" class="form-control" id="fullname" name="fullname"
                                value="<?=set_value('fullname', $users['fullname'])?>" readonly>
                            <div class="text-danger">
                                <?=form_error('fullname');?>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" class="form-control" id="username" name="username"
                                value="<?=$users['username']?>" readonly>
                        </div>
                        <div class="form-group">
                            <label for="role">Role</label>
                            <select name="role" id="role" class="form-control" disabled>
                                <option value="1" <?php if ($users['role'] == '1') {echo 'selected';}?>>
                                    Admin
                                </option>
                                <option value="2" <?php if ($users['role'] == '2') {echo 'selected';}?>>
                                    Dosen
                                </option>
                                <option value="3" <?php if ($users['role'] == '3') {echo 'selected';}?>>
                                    Mahasiswa
                                </option>
                            </select>
                            <div class="text-danger">
                                <?=form_error('level');?>
                            </div>
                        </div>
                        <?php if ($users['role'] == "1") : ?>
                        <div class="form-group">
                            <label for="prodi">Program Studi</label>
                            <?php if (empty($users['prodi'])): ?>
                            <input type="text" class="form-control" id="prodi" name="prodi" value="Tidak ada prodi"
                                readonly>
                            <?php else : ?>
                            <input type="text" class="form-control" id="prodi" name="prodi"
                                value="<?=$users['prodi'];?>" readonly>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select name="status" id="status" class="form-control" disabled>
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
                    </div>
                    <div class="col-12 d-flex justify-content-center">
                        <a href="<?=base_url('admin/users/edit/' . $users['id_user']);?>"
                            class="mb-1 btn btn-primary me-1">Ubah</a>
                        <a href="<?=base_url('admin/dashboard');?>"
                            class="mb-1 btn btn-outline-primary me-1">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</section>
<!-- // Basic Vertical form layout section end -->