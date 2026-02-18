<div class="page-heading">
    <header class="py-2">
        <div class="container-fluid">
            <div class="flex-wrap gap-3 d-flex align-items-center justify-content-between">

                <!-- Tombol Menu (mobile) -->
                <a href="#" class="burger-btn d-md-none d-block">
                    <i class="bi bi-list fs-3"></i>
                </a>

                <!-- Judul Halaman -->
                <h3 class="mb-0 text-center flex-grow-1 text-md-start"><?=$title?></h3>

                <!-- User Menu -->
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="dropdownUser"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="user-name text-end me-2 d-none d-sm-block">
                            <h6 style="color: <?=$warna;?>" class="mb-0 fw-semibold">
                                <?=$this->session->userdata('fullname');?></h6>
                            <small class="text-muted">
                                <?php if($this->session->userdata('role') === "1") { ?>
                                Admin
                                <?php } else if($this->session->userdata('role') === "2") { ?>
                                Dosen
                                <?php } else if($this->session->userdata('role') === "3") { ?>
                                Mahasiswa
                                <?php } ?>
                            </small>
                        </div>
                        <div class="user-img">
                            <?php $photo = $this->session->userdata('photo');
                            if ($photo === null) { ?>
                            <img src="<?=base_url('assets/img/default-profile.jpg');?>" alt="Foto Profile"
                                class="border rounded-circle" style="height: 40px; width: 40px; object-fit: cover;">
                            <?php } else { ?>
                            <img src="<?=base_url('uploads/photo/'.$this->session->userdata('photo'));?>"
                                alt="Foto Profile" class="border rounded-circle"
                                style="height: 40px; width: 40px; object-fit: cover;">
                            <?php } ?>
                        </div>
                    </a>

                    <ul class="mt-2 shadow dropdown-menu dropdown-menu-end" aria-labelledby="dropdownUser"
                        style="min-width: 11rem;">
                        <li>
                            <h6 class="dropdown-header">Halo,
                                <?=$this->session->userdata('fullname');?>!</h6>
                        </li>
                        <li>
                            <?php $is_bendahara = strtolower($this->session->userdata('username')) == "bendahara"; ?>
                            <?php if (!$is_bendahara): ?>
                            <a class="dropdown-item"
                                href="<?=base_url('admin/users/detail/' . $this->session->userdata('id'));?>">
                                <i class="bi bi-person me-2"></i> Ubah Pengguna
                            </a>
                            <?php endif;?>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <a class="dropdown-item text-danger" href="<?=base_url('auth/logout');?>">
                                <i class="bi bi-box-arrow-left me-2"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </header>
</div>