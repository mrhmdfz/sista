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
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Silakan ubah data dosen di bawah ini!</h4>
                </div>
                <div class="card-body">
                    <form action="<?=base_url('admin/dosen/update');?>" method="POST" class="form form-vertical">
                        <input type="hidden" name="id_dosen" value="<?=$dosen['id_dosen'];?>">
                        <div class="form-body">

                            <!-- DATA DOSEN -->
                            <div class="form-group">
                                <label for="nama">Nama Dosen</label>
                                <input type="text" class="form-control" id="nama" name="nama"
                                    placeholder="Masukkan nama lengkap dosen"
                                    value="<?=set_value('nama', $dosen['nama'])?>">
                                <div class="text-danger"><?=form_error('nama');?></div>
                            </div>

                            <div class="form-group">
                                <label for="nidn">NIDN</label>
                                <input type="text" class="form-control" id="nidn" name="nidn"
                                    placeholder="Masukkan NIDN dosen" value="<?=set_value('nidn', $dosen['nidn'])?>">
                                <div class="text-danger"><?=form_error('nidn');?></div>
                            </div>

                            <div class="form-group">
                                <label for="jenis_kelamin">Jenis Kelamin</label>
                                <select name="jenis_kelamin" id="jenis_kelamin" class="form-control">
                                    <option value="">- Pilih Jenis Kelamin -</option>
                                    <option value="Laki-laki"
                                        <?=set_select('jenis_kelamin', 'Laki-laki', ($dosen['jenis_kelamin']=='Laki-laki'))?>>
                                        Laki-laki</option>
                                    <option value="Perempuan"
                                        <?=set_select('jenis_kelamin', 'Perempuan', ($dosen['jenis_kelamin']=='Perempuan'))?>>
                                        Perempuan</option>
                                </select>
                                <div class="text-danger"><?=form_error('jenis_kelamin');?></div>
                            </div>

                            <div class="form-group">
                                <label for="prodi">Program Studi</label>
                                <?php if (count($prodi) == 1): ?>
                                <input type="hidden" name="prodi" value="<?=$prodi[0]['nama_prodi'];?>">
                                <input type="text" class="form-control"
                                    value="<?=$prodi[0]['kode_prodi']?> - <?=$prodi[0]['nama_prodi']?>" readonly>
                                <?php else: ?>
                                <select name="prodi" id="prodi" class="form-control">
                                    <option value="">- Pilih Program Studi -</option>
                                    <?php foreach ($prodi as $p): ?>
                                    <option value="<?=$p['nama_prodi']?>"
                                        <?=set_select('prodi', $p['nama_prodi'], ($dosen['prodi'] == $p['nama_prodi']))?>>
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
                                    <option value="1"
                                        <?=set_select('tipe_pembimbing', '1', ($dosen['tipe_pembimbing']=='1'))?>>Utama
                                    </option>
                                    <option value="2"
                                        <?=set_select('tipe_pembimbing', '2', ($dosen['tipe_pembimbing']=='2'))?>>
                                        Pendamping
                                    </option>
                                </select>
                                <div class="text-danger"><?=form_error('tipe_pembimbing');?></div>
                            </div>

                            <div class="form-group">
                                <label for="bidang_keahlian">Bidang Keahlian</label>
                                <input id="bidang_keahlian" name="bidang_keahlian" class="form-control"
                                    placeholder="Masukkan beberapa bidang keahlian"
                                    value="<?= htmlspecialchars($dosen['bidang_keahlian']); ?>">
                                <div class="text-danger"><?= form_error('bidang_keahlian'); ?></div>
                                <small class="mt-1 text-muted d-block">
                                    Contoh: <em>Data Sains, Pemrograman Web, Multimedia</em>
                                </small>
                            </div>

                            <div class="form-group">
                                <label for="jabatan">Jabatan</label>
                                <select name="jabatan" id="jabatan" class="form-control">
                                    <option value="">- Pilih Jabatan Fungsional -</option>
                                    <option value="Profesor"
                                        <?=set_select('jabatan', 'Profesor', ($dosen['jabatan']=='Profesor'))?>>Profesor
                                    </option>
                                    <option value="Lektor Kepala"
                                        <?=set_select('jabatan', 'Lektor Kepala', ($dosen['jabatan']=='Lektor Kepala'))?>>
                                        Lektor Kepala
                                    </option>
                                    <option value="Lektor"
                                        <?=set_select('jabatan', 'Lektor', ($dosen['jabatan']=='Lektor'))?>>Lektor
                                    </option>
                                    <option value="Asisten Ahli"
                                        <?=set_select('jabatan', 'Asisten Ahli', ($dosen['jabatan']=='Asisten Ahli'))?>>
                                        Asisten Ahli</option>
                                </select>
                                <div class="text-danger"><?=form_error('jabatan');?></div>
                            </div>

                            <div class="form-group">
                                <label for="alamat">Alamat</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="3"
                                    placeholder="Masukkan alamat lengkap"><?=set_value('alamat', $dosen['alamat'])?></textarea>
                                <div class="text-danger"><?=form_error('alamat');?></div>
                            </div>

                            <div class="form-group">
                                <label for="kontak">Kontak</label>
                                <input type="text" class="form-control" id="kontak" name="kontak"
                                    placeholder="Masukkan nomor HP / WA dosen"
                                    value="<?=set_value('kontak', $dosen['kontak'])?>">
                                <div class="text-danger"><?=form_error('kontak');?></div>
                            </div>

                            <!-- AKUN LOGIN -->
                            <hr class="mt-4 mb-3">
                            <h6 class="mb-3 fw-bold text-primary">Akun Login Dosen</h6>

                            <div class="form-group">
                                <label for="username">Username</label>
                                <input type="text" class="form-control" id="username" name="username"
                                    placeholder="Masukkan username untuk login"
                                    value="<?=set_value('username', isset($dosen['username']) ? $dosen['username'] : '');?>">
                                <div class="text-danger"><?=form_error('username');?></div>
                                <small class="mt-1 text-muted d-block">
                                    Jika dikosongkan, username lama tidak akan berubah.
                                </small>
                            </div>

                            <div class="form-group">
                                <label for="password">Password Baru (Opsional)</label>
                                <input type="password" class="form-control" id="password" name="password"
                                    placeholder="Isi untuk mengganti password">
                                <div class="text-danger"><?=form_error('password');?></div>
                                <small class="mt-1 text-muted d-block">
                                    Kosongkan jika tidak ingin mengubah password.
                                </small>
                            </div>

                            <div class="mt-3 col-12 d-flex justify-content-end">
                                <button type="submit" class="mb-1 btn btn-primary me-1">Simpan</button>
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