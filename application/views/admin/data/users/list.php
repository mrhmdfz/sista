<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="order-last col-12 col-md-6 order-md-1">
                <h4>Kelola <?=$title;?></h4>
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
<section class="section">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 card-title">Daftar Data <?=$title;?></h5>
            <a class="btn btn-outline-primary" href="<?=base_url('admin/users/add');?>">Tambah Admin</a>
        </div>
        <div class="card-body">
            <ul class="nav nav-tabs" id="usersRoleTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="tab-admin" data-bs-toggle="tab" data-bs-target="#pane-admin" type="button" role="tab" aria-controls="pane-admin" aria-selected="true">
                        Admin
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-dosen" data-bs-toggle="tab" data-bs-target="#pane-dosen" type="button" role="tab" aria-controls="pane-dosen" aria-selected="false">
                        Dosen
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-mhs" data-bs-toggle="tab" data-bs-target="#pane-mhs" type="button" role="tab" aria-controls="pane-mhs" aria-selected="false">
                        Mahasiswa
                    </button>
                </li>
            </ul>
            <!-- Admin -->
            <div class="mt-3 tab-content" id="usersRoleTabsContent">
                <div class="tab-pane fade show active" id="pane-admin" role="tabpanel" aria-labelledby="tab-admin">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover" id="table_admin">
                            <thead>
                                <tr>
                                    <th class="text-center">No</th>
                                    <th>Nama</th>
                                    <!-- <th>Username</th> -->
                                    <th>Role</th>
                                    <th>Program Studi</th>
                                    <th>Foto</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php $no=1; foreach ($users as $u): if ((int)$u['role'] !== 1) continue; ?>
                                <tr>
                                    <td class="text-center"><?=$no++;?></td>
                                    <td class="fw-bold"><?=$u['fullname'];?></td>
                                    <!-- <td><?=$u['username'];?></td> -->
                                    <td><div class="badge bg-success">Admin</div></td>
                                    <td>
                                        <?php if ($u['prodi'] == null): ?>
                                            <div class="text-white badge bg-secondary">Tidak ada</div>
                                        <?php else: ?>
                                            <div class="text-white badge bg-info"><?=$u['prodi'];?></div>
                                        <?php endif;?>
                                    </td>
                                    <td class="text-center align-middle">
                                        <button type="button" class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#gambar<?=$u['id_user'];?>">
                                            <i class="fas fa-image"></i>
                                        </button>
                                    </td>
                                    <td class="text-center align-middle">
                                        <?php if ($this->session->userdata('id') != $u['id_user']) : ?>
                                            <a href="<?=base_url('admin/users/detail/' . $u['id_user']);?>" class="btn btn-outline-info btn-sm"><i class="fas fa-eye"></i></a>
                                            <a href="<?=base_url('admin/users/edit/' . $u['id_user']);?>" class="btn btn-outline-warning btn-sm"><i class="fas fa-edit"></i></a>
                                            <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#hapus<?=$u['id_user'];?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        <?php else: ?>
                                            <a href="<?=base_url('admin/users/detail/' . $u['id_user']);?>" class="btn btn-outline-info btn-sm"><i class="fas fa-eye"></i></a>
                                            <a href="<?=base_url('admin/users/edit/' . $u['id_user']);?>" class="btn btn-outline-warning btn-sm"><i class="fas fa-edit"></i></a>
                                        <?php endif;?>
                                    </td>
                                </tr>
                            <?php endforeach;?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- Dosen -->
                <div class="tab-pane fade" id="pane-dosen" role="tabpanel" aria-labelledby="tab-dosen">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover" id="table_dosen">
                            <thead>
                                <tr>
                                    <th class="text-center">No</th>
                                    <th>Nama</th>
                                    <!-- <th>Username</th> -->
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Foto</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php $no=1; foreach ($users as $u): if ((int)$u['role'] !== 2) continue; ?>
                                <tr>
                                    <td class="text-center"><?=$no++;?></td>
                                    <td class="fw-bold"><?=$u['fullname'];?></td>
                                    <!-- <td><?=$u['username'];?></td> -->
                                    <td><div class="badge bg-warning text-dark">Dosen</div></td>
                                    <td>
                                        <?php if ((int)$u['status'] === 1): ?>
                                            <div class="badge bg-success">Aktif</div>
                                        <?php else: ?>
                                            <div class="badge bg-danger">Non-Aktif</div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center align-middle">
                                        <button type="button" class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#gambar<?=$u['id_user'];?>">
                                            <i class="fas fa-image"></i>
                                        </button>
                                    </td>
                                    <td class="text-center align-middle">
                                        <?php if ($this->session->userdata('id') != $u['id_user']) : ?>
                                            <a href="<?=base_url('admin/users/detail/' . $u['id_user']);?>" class="btn btn-outline-info btn-sm"><i class="fas fa-eye"></i></a>
                                            <a href="<?=base_url('admin/users/edit/' . $u['id_user']);?>" class="btn btn-outline-warning btn-sm"><i class="fas fa-edit"></i></a>
                                            <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#hapus<?=$u['id_user'];?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        <?php else: ?>
                                            <a href="<?=base_url('admin/users/detail/' . $u['id_user']);?>" class="btn btn-outline-info btn-sm"><i class="fas fa-eye"></i></a>
                                            <a href="<?=base_url('admin/users/edit/' . $u['id_user']);?>" class="btn btn-outline-warning btn-sm"><i class="fas fa-edit"></i></a>
                                        <?php endif;?>
                                    </td>
                                </tr>
                            <?php endforeach;?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- Mahasiswa -->
                <div class="tab-pane fade" id="pane-mhs" role="tabpanel" aria-labelledby="tab-mhs">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover" id="table_mhs">
                            <thead>
                                <tr>
                                    <th class="text-center">No</th>
                                    <th>Nama</th>
                                    <!-- <th>Username</th> -->
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Foto</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php $no=1; foreach ($users as $u): if ((int)$u['role'] === 1 || (int)$u['role'] === 2) continue; ?>
                                <tr>
                                    <td class="text-center"><?=$no++;?></td>
                                    <td class="fw-bold"><?=$u['fullname'];?></td>
                                    <!-- <td><?=$u['username'];?></td> -->
                                    <td><div class="badge bg-info">Mahasiswa</div></td>
                                    <td>
                                        <?php if ((int)$u['status'] === 1): ?>
                                            <div class="badge bg-success">Aktif</div>
                                        <?php else: ?>
                                            <div class="badge bg-danger">Non-Aktif</div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center align-middle">
                                        <button type="button" class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#gambar<?=$u['id_user'];?>">
                                            <i class="fas fa-image"></i>
                                        </button>
                                    </td>
                                    <td class="text-center align-middle">
                                        <?php if ($this->session->userdata('id') != $u['id_user']) : ?>
                                            <a href="<?=base_url('admin/users/detail/' . $u['id_user']);?>" class="btn btn-outline-info btn-sm"><i class="fas fa-eye"></i></a>
                                            <a href="<?=base_url('admin/users/edit/' . $u['id_user']);?>" class="btn btn-outline-warning btn-sm"><i class="fas fa-edit"></i></a>
                                            <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#hapus<?=$u['id_user'];?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        <?php else: ?>
                                            <a href="<?=base_url('admin/users/detail/' . $u['id_user']);?>" class="btn btn-outline-info btn-sm"><i class="fas fa-eye"></i></a>
                                            <a href="<?=base_url('admin/users/edit/' . $u['id_user']);?>" class="btn btn-outline-warning btn-sm"><i class="fas fa-edit"></i></a>
                                        <?php endif;?>
                                    </td>
                                </tr>
                            <?php endforeach;?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div><!-- /tab-content -->
        </div><!-- /card-body -->
    </div><!-- /card -->
</section>

<!-- Modal Foto -->
<?php foreach ($users as $u): ?>
<div class="modal fade" id="gambar<?=$u['id_user'];?>" tabindex=" -1" role="dialog" aria-labelledby="modalTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Foto
                </h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <i data-feather="x"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-center align-items-center">
                <?php if ($u['photo'] == null): ?>
                    <img class="img-fluid" style="width: 250px;
                                    height: 250px;
                                    object-fit: cover;
                                    object-position: center;
                                    border-radius: 10px;
                                    padding: 5px;
                                    border: 2px solid #ddd;"
                        src="<?=base_url('assets/img/default-profile.jpg');?>" alt="Foto">
                <?php else: ?>
                    <img class="img-fluid" style="width: 250px;
                                    height: 250px;
                                    object-fit: cover;
                                    object-position: center;
                                    border-radius: 10px;
                                    padding: 5px;
                                    border: 2px solid #ddd;"
                        src="<?=base_url('uploads/photo/');?><?=$u['photo'];?>" alt="Foto">
                <?php endif;?>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                    <i class="bx bx-x d-block d-sm-none"></i>
                    <span class="d-none d-sm-block">Tutup</span>
                </button>
            </div>
        </div>
    </div>
</div>
<?php endforeach;?>
<!-- End Modal Foto -->

<!-- Modal Hapus -->
<?php foreach ($users as $u): ?>
<div class="modal fade" id="hapus<?=$u['id_user'];?>" tabindex=" -1" role="dialog" aria-labelledby="modalTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Hapus Data
                </h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <i data-feather="x"></i>
                </button>
            </div>
            <div class="modal-body">
                <h6>Apakah kamu yakin ingin menghapus data user ini?</h6>
            </div>
            <div class="modal-footer">
                <a href="<?=base_url('admin/users/delete/' . $u['id_user']);?>" class="btn btn-danger ms-1">
                    <i class="bx bx-check d-block d-sm-none"></i>
                    <span class="d-none d-sm-block">Hapus</span>
                </a>
                <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                    <i class="bx bx-x d-block d-sm-none"></i>
                    <span class="d-none d-sm-block">Tutup</span>
                </button>
            </div>
        </div>
    </div>
</div>
<?php endforeach;?>
<!-- End Modal Hapus -->