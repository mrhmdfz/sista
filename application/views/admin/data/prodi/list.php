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
        <div class="card-header d-flex justify-content-between">
            <h5 class="card-title">
                Daftar Data <?=$title;?>
            </h5>
            <div>
                <a class="btn btn-outline-primary btn-sm" href="<?=base_url('admin/prodi/add');?>">
                    <i class="fas fa-plus"></i> Tambah Data
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover" id="table_prodi">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 50px;">No</th>
                            <th>Kode</th>
                            <th>Program Studi</th>
                            <th>Ketua Program Studi</th>
                            <th>NIDN</th>
                            <th style="width: 120px;" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($prodi as $i): ?>
                        <tr>
                            <td class="text-center"><?=$no++;?></td>
                            <td><div class="badge bg-info"><?=$i['kode_prodi'];?></div></td>
                            <td><?=$i['nama_prodi'];?></td>
                            <td><?=$i['ketua_prodi'];?></td>
                            <td><?=$i['nidn_ketua_prodi'];?></td>
                            <td class="text-center">
                                <a href="<?=base_url('admin/prodi/edit/' . $i['id_prodi']);?>"
                                    class="btn btn-outline-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#hapus<?=$i['id_prodi'];?>">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach;?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- Modal Hapus Per Baris -->
<?php foreach ($prodi as $i): ?>
<div class="modal fade" id="hapus<?=$i['id_prodi'];?>" tabindex="-1" role="dialog" aria-labelledby="modalTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hapus Data</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <i data-feather="x"></i>
                </button>
            </div>
            <div class="modal-body">
                <h6>Apakah kamu yakin ingin menghapus data program studi <strong><?=$i['nama_prodi'];?></strong>?</h6>
            </div>
            <div class="modal-footer">
                <a href="<?=base_url('admin/prodi/delete/' . $i['id_prodi']);?>"
                    class="btn btn-danger ms-1">Hapus</a>
                <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<?php endforeach;?>