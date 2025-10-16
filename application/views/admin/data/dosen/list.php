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
                <a class="btn btn-outline-primary btn-sm" href="<?=base_url('admin/dosen/add');?>">
                    <i class="fas fa-plus"></i> Tambah Data
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover" id="table_dosen">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 50px;">No</th>
                            <th>NIDN</th>
                            <th>Nama Dosen</th>
                            <th>Program Studi</th>
                            <th>Kontak</th>
                            <th style="width: 120px;" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($dosen as $d): ?>
                        <tr>
                            <td class="text-center"><?=$no++;?></td>
                            <td><div class="badge bg-info"><?=$d['nidn'];?></div></td>
                            <td><?=$d['nama'];?></td>
                            <td><?=$d['prodi'];?></td>
                            <td><?=$d['kontak'];?></td>
                            <td class="text-center">
                                <a href="<?=base_url('admin/dosen/detail/' . $d['id_dosen']);?> "
                                    class="btn btn-outline-success btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="<?=base_url('admin/dosen/edit/' . $d['id_dosen']);?>"
                                    class="btn btn-outline-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#hapus<?=$d['id_dosen'];?>">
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
<?php foreach ($dosen as $d): ?>
<div class="modal fade" id="hapus<?=$d['id_dosen'];?>" tabindex="-1" role="dialog" aria-labelledby="modalTitle"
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
                <h6>Apakah kamu yakin ingin menghapus data dosen <strong><?=$d['nama'];?></strong> (<?=$d['nidn'];?>)?</h6>
            </div>
            <div class="modal-footer">
                <a href="<?=base_url('admin/dosen/delete/' . $d['id_dosen']);?>"
                    class="btn btn-danger ms-1">Hapus</a>
                <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<?php endforeach;?>
