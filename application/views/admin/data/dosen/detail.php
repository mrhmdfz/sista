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
                    <?php if (empty($dosen['photo'])) : ?>
                    <img style="
                            width: 250px;
                            height: 250px;
                            object-fit: cover;
                            border-radius: 10px;
                            border: 2px solid #ddd;
                        " src="<?=base_url('assets/img/default-profile.jpg');?>" alt="Foto Dosen">
                    <?php else : ?>
                    <img style="
                            width: 250px;
                            height: 250px;
                            object-fit: cover;
                            border-radius: 10px;
                            border: 2px solid #ddd;
                        " src="<?=base_url('uploads/photo/').$dosen['photo'];?>" alt="Foto Dosen">
                    <?php endif;?>
                </div>

                <div class="card-body">
                    <div class="form-body">
                        <div class="form-group">
                            <label for="nama">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama" readonly value="<?=$dosen['nama'];?>">
                            </input>

                            <div class="form-group">
                                <label for="nidn">NIDN</label>
                                <input type="text" class="form-control" id="nidn" readonly value="<?=$dosen['nidn'];?>">
                            </div>

                            <div class="form-group">
                                <label for="jenis_kelamin">Jenis Kelamin</label>
                                <input type="text" class="form-control" id="jenis_kelamin" readonly
                                    value="<?=$dosen['jenis_kelamin'];?>">
                            </div>

                            <div class="form-group">
                                <label for="prodi">Program Studi</label>
                                <input type="text" class="form-control" id="prodi" readonly
                                    value="<?=$dosen['prodi'];?>">
                            </div>

                            <div class="form-group">
                                <label for="tipe_pembimbing">Tipe Pembimbing</label>
                                <?php if ($dosen['tipe_pembimbing'] == 1) {
                                    $dosen['tipe_pembimbing'] = 'Pembimbing Utama';
                                } elseif ($dosen['tipe_pembimbing'] == 2) {
                                    $dosen['tipe_pembimbing'] = 'Pembimbing Pendamping';
                                } ?>
                                <input type="text" class="form-control" id="tipe_pembimbing" readonly
                                    value="<?=$dosen['tipe_pembimbing'];?>">
                            </div>

                            <div class="form-group">
                                <label for="bidang_keahlian">Bidang Keahlian</label>
                                <div class="d-flex flex-wrap my-2">
                                    <?php 
                                $bidang_keahlian = explode(',', $dosen['bidang_keahlian']);
                                foreach ($bidang_keahlian as $bidang) : ?>
                                    <span class="badge bg-info me-1 mb-1"><?=$bidang;?></span>
                                    <?php endforeach;?>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="jabatan">Jabatan</label>
                                <input type="text" class="form-control" id="jabatan" readonly
                                    value="<?=$dosen['jabatan'];?>">
                            </div>

                            <div class="form-group">
                                <label for="alamat">Alamat</label>
                                <textarea class="form-control" id="alamat" rows="3"
                                    readonly><?=$dosen['alamat'];?></textarea>
                            </div>

                            <div class="form-group">
                                <label for="kontak">Kontak</label>
                                <input type="text" class="form-control" id="kontak" readonly
                                    value="<?=$dosen['kontak'];?>">
                            </div>
                        </div>

                        <div class="mt-4 col-12 d-flex justify-content-center">
                            <a href="<?=base_url('admin/dosen/edit/' . $dosen['id_dosen']);?>"
                                class="btn btn-primary me-1">Ubah</a>
                            <a href="<?=base_url('admin/dosen');?>" class="btn btn-outline-primary">Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</section>