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
                    <h4 class="card-title">Silakan ubah data mahasiswa di bawah ini!</h4>
                </div>
                <div class="card-body">
                    <form action="<?=base_url('admin/mahasiswa/update');?>" method="POST" class="form form-vertical">
                        <div class="form-body">
                            <div class="form-group">
                                <label for="nim">NIM</label>
                                <input type="hidden" name="id_mahasiswa" value="<?=$mahasiswa['id_mahasiswa'];?>">
                                <input type="text" class="form-control" id="nim" name="nim"
                                    placeholder="Masukkan NIM mahasiswa"
                                    value="<?=set_value('nim', $mahasiswa['nim']);?>">
                                <div class="text-danger"><?=form_error('nim');?></div>
                            </div>
                            <div class="form-group">
                                <label for="nama">Nama Mahasiswa</label>
                                <input type="text" class="form-control" id="nama" name="nama"
                                    placeholder="Masukkan nama lengkap mahasiswa"
                                    value="<?=set_value('nama', $mahasiswa['nama']);?>">
                                <div class="text-danger"><?=form_error('nama');?></div>
                            </div>
                            <div class="form-group">
                                <label for="tempat_lahir">Tempat Lahir</label>
                                <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir"
                                    placeholder="Contoh: Yogyakarta"
                                    value="<?=set_value('tempat_lahir', $mahasiswa['tempat_lahir'])?>">
                                <div class="text-danger"><?=form_error('tempat_lahir');?></div>
                            </div>
                            <div class="form-group">
                                <label for="tanggal_lahir">Tanggal Lahir</label>
                                <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir"
                                    value="<?=set_value('tanggal_lahir', $mahasiswa['tanggal_lahir'])?>">
                                <div class="text-danger"><?=form_error('tanggal_lahir');?></div>
                            </div>
                            <div class="form-group">
                                <label for="jenis_kelamin">Jenis Kelamin</label>
                                <select name="jenis_kelamin" id="jenis_kelamin" class="form-control">
                                    <option value="">- Pilih Jenis Kelamin -</option>
                                    <option value="Laki-laki"
                                        <?=set_select('jenis_kelamin', 'Laki-laki', ($mahasiswa['jenis_kelamin']=='Laki-laki'))?>>
                                        Laki-laki</option>
                                    <option value="Perempuan"
                                        <?=set_select('jenis_kelamin', 'Perempuan', ($mahasiswa['jenis_kelamin']=='Perempuan'))?>>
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
                                        <?=set_select('prodi', $p['nama_prodi'], ($mahasiswa['prodi'] == $p['nama_prodi']))?>>
                                        <?=$p['kode_prodi']?> - <?=$p['nama_prodi']?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php endif; ?>
                                <div class="text-danger"><?=form_error('prodi');?></div>
                            </div>
                            <div class="form-group">
                                <label for="konsentrasi">Konsentrasi</label>
                                <select name="konsentrasi" id="konsentrasi" class="form-control">
                                    <option value="" selected disabled>- Pilih Konsentrasi -</option>
                                    <?php foreach ($konsentrasi as $k): ?>
                                    <option value="<?=$k['konsentrasi']?>"
                                        <?=set_select('konsentrasi', $k['konsentrasi'], (trim($mahasiswa['konsentrasi']) == $k['konsentrasi']))?>>
                                        <?=$k['konsentrasi']?> - <?=$k['prodi']?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="text-danger"><?=form_error('konsentrasi');?></div>
                            </div>
                            <div class="form-group">
                                <label for="alamat">Alamat</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="3"
                                    placeholder="Masukkan alamat lengkap"><?=set_value('alamat', $mahasiswa['alamat']);?></textarea>
                                <div class="text-danger"><?=form_error('alamat');?></div>
                            </div>
                            <div class="form-group">
                                <label for="kontak">Kontak</label>
                                <input type="text" class="form-control" id="kontak" name="kontak"
                                    placeholder="Masukkan nomor HP / WA mahasiswa"
                                    value="<?=set_value('kontak', $mahasiswa['kontak']);?>">
                                <div class="text-danger"><?=form_error('kontak');?></div>
                            </div>
                            <div class="mt-3 col-12 d-flex justify-content-end">
                                <button type="submit" class="mb-1 btn btn-primary me-1">Simpan</button>
                                <a href="<?=base_url('admin/mahasiswa');?>"
                                    class="mb-1 btn btn-light-secondary me-1">Batal</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>