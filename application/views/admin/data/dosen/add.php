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
                    <h4 class="card-title">Silakan isi form di bawah ini!</h4>
                </div>
                <div class="card-body">
                    <form action="<?=base_url('admin/dosen/add');?>" method="POST" class="form form-vertical">
                        <div class="form-body">

                            <!-- DATA DOSEN -->
                            <div class="form-group">
                                <label for="nama">Nama Dosen</label>
                                <input type="text" class="form-control" id="nama" name="nama"
                                    placeholder="Masukkan nama lengkap dosen" value="<?=set_value('nama')?>">
                                <div class="text-danger"><?=form_error('nama');?></div>
                            </div>

                            <div class="form-group">
                                <label for="nidn">NIDN</label>
                                <input type="text" class="form-control" id="nidn" name="nidn"
                                    placeholder="Masukkan NIDN dosen" value="<?=set_value('nidn')?>">
                                <div class="text-danger"><?=form_error('nidn');?></div>
                            </div>

                            <!-- DATA PRIBADI -->
                            <div class="form-group">
                                <label for="jenis_kelamin">Jenis Kelamin</label>
                                <select name="jenis_kelamin" id="jenis_kelamin" class="form-control">
                                    <option value="">- Pilih Jenis Kelamin -</option>
                                    <option value="Laki-laki" <?=set_select('jenis_kelamin', 'Laki-laki')?>>Laki-laki
                                    </option>
                                    <option value="Perempuan" <?=set_select('jenis_kelamin', 'Perempuan')?>>Perempuan
                                    </option>
                                </select>
                                <div class="text-danger"><?=form_error('jenis_kelamin');?></div>
                            </div>

                            <div class="form-group">
                                <label for="prodi">Program Studi</label>
                                <?php if (count($prodi) == 1): ?>
                                <!-- Jika admin punya 1 prodi -->
                                <input type="hidden" name="prodi" value="<?=$prodi[0]['nama_prodi'];?>">
                                <input type="text" class="form-control"
                                    value="<?=$prodi[0]['kode_prodi']?> - <?=$prodi[0]['nama_prodi']?>" readonly>
                                <?php else: ?>
                                <!-- Kalau superadmin -->
                                <select name="prodi" id="prodi" class="form-control">
                                    <option value="">- Pilih Program Studi -</option>
                                    <?php foreach ($prodi as $p): ?>
                                    <option value="<?=$p['nama_prodi']?>" <?=set_select('prodi', $p['nama_prodi'])?>>
                                        <?=$p['kode_prodi']?> - <?=$p['nama_prodi']?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php endif; ?>
                                <div class="text-danger"><?=form_error('prodi');?></div>
                            </div>
                            <div class="form-group">
                                <label for="tipe_pembimbing">Tipe Pembimbing</label>
                                <select name="tipe_pembimbing" id="tipe_pembimbing" class="form-control">
                                    <option value="">- Pilih Tipe Pembimbing -</option>
                                    <option value="1" <?=set_select('tipe_pembimbing', '1')?>>Utama</option>
                                    <option value="2" <?=set_select('tipe_pembimbing', '2')?>>Pendamping</option>
                                </select>
                                <div class="text-danger"><?=form_error('tipe_pembimbing');?></div>
                            </div>

                            <div class="form-group">
                                <label for="bidang_keahlian">Bidang Keahlian</label>
                                <input name="bidang_keahlian" id="bidang_keahlian" class="form-control"
                                    placeholder="Masukkan beberapa bidang keahlian"
                                    value="<?=set_value('bidang_keahlian');?>" />
                                <div class="text-danger"><?=form_error('bidang_keahlian');?></div>
                                <div class="mt-3 badge bg-info">
                                    <strong>Catatan!</strong> Pisahkan bidang keahlian dengan koma ( , ).
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="jabatan">Jabatan</label>
                                <select name="jabatan" id="jabatan" class="form-control">
                                    <option value="">- Pilih Jabatan Fungsional -</option>
                                    <option value="Profesor" <?=set_select('jabatan', 'Profesor')?>>Profesor</option>
                                    <option value="Lektor Kepala" <?=set_select('jabatan', 'Lektor Kepala')?>>Lektor
                                        Kepala</option>
                                    <option value="Lektor" <?=set_select('jabatan', 'Lektor')?>>Lektor</option>
                                    <option value="Asisten Ahli" <?=set_select('jabatan', 'Asisten Ahli')?>>Asisten Ahli
                                    </option>
                                </select>
                                <div class="text-danger"><?=form_error('jabatan');?></div>
                            </div>

                            <div class="form-group">
                                <label for="alamat">Alamat</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="3"
                                    placeholder="Masukkan alamat lengkap"><?=set_value('alamat')?></textarea>
                                <div class="text-danger"><?=form_error('alamat');?></div>
                            </div>

                            <div class="form-group">
                                <label for="kontak">Kontak</label>
                                <input type="text" class="form-control" id="kontak" name="kontak"
                                    placeholder="Masukkan nomor HP / WA dosen" value="<?=set_value('kontak')?>">
                                <div class="text-danger"><?=form_error('kontak');?></div>
                            </div>

                            <!-- AKUN LOGIN -->
                            <hr class="mt-4 mb-3">
                            <h6 class="mb-3 fw-bold text-primary">Akun Login Dosen</h6>
                            <div class="form-group">
                                <label for="username">Username</label>
                                <input type="text" class="form-control" id="username" name="username"
                                    placeholder="Masukkan username untuk login" value="<?=set_value('username')?>">
                                <div class="text-danger"><?=form_error('username');?></div>
                            </div>
                            <div class="form-group">
                                <label for="password">Password</label>
                                <input type="password" class="form-control" id="password" name="password"
                                    placeholder="Masukkan password untuk login">
                                <div class="text-danger"><?=form_error('password');?></div>
                            </div>
                            <hr class="mt-4 mb-3">

                            <div class="mt-3 col-12 d-flex justify-content-end">
                                <button type="submit" class="mb-1 btn btn-primary me-1">Tambah</button>
                                <a href="<?=base_url('admin/dosen');?>"
                                    class="mb-1 btn btn-light-secondary me-1">Batal</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>