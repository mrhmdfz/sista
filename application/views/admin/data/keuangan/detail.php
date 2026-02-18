<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12">
                <h4 class="fw-bold text-primary">
                    <i class="bi bi-wallet2"></i> Detail Keuangan Dosen
                </h4>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="p-3 rounded mb-3">
                    <h5 class="mb-1"><?= $keuangan->nama ?></h5>
                    <div><span class="badge bg-info">NIDN : <?= $keuangan->nidn ?></span> <span
                            class="badge bg-success"><?= $keuangan->jabatan ?></span></div>
                </div>

                <ul class="nav nav-tabs" id="keuanganTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active fw-semibold text-success" id="proposal-tab" data-bs-toggle="tab"
                            href="#proposal" role="tab">
                            Seminar Proposal
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold text-info" id="kompre-tab" data-bs-toggle="tab" href="#kompre"
                            role="tab">
                            Seminar Komprehensif
                        </a>
                    </li>
                </ul>

                <div class="tab-content mt-3">
                    <!-- Seminar Proposal -->
                    <div class="tab-pane fade show active" id="proposal" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle">
                                <thead class="table-success">
                                    <tr>
                                        <th colspan="2" class="text-center">Rincian Honor Seminar Proposal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <th width="40%">Total Bimbingan</th>
                                        <td><?= $keuangan->total_bimbing ?> mahasiswa</td>
                                    </tr>
                                    <tr>
                                        <th>Honor Bimbingan</th>
                                        <td>Rp <?= number_format($keuangan->honor_bimbing,0,',','.') ?></td>
                                    </tr>
                                    <tr>
                                        <th>Total Penguji Proposal</th>
                                        <td><?= $keuangan->total_uji_proposal ?> kali</td>
                                    </tr>
                                    <tr>
                                        <th>Honor Penguji Proposal</th>
                                        <td>Rp <?= number_format($keuangan->honor_uji_proposal,0,',','.') ?></td>
                                    </tr>
                                    <tr class="table-light">
                                        <th class="fw-bold text-success">Total Honor Proposal</th>
                                        <td class="fw-bold text-success">
                                            Rp <?= number_format(
                                                ($keuangan->total_bimbing * $keuangan->honor_bimbing) +
                                                ($keuangan->total_uji_proposal * $keuangan->honor_uji_proposal), 0, ',', '.'
                                            ) ?>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <a href="<?= base_url('admin/keuangan/cetak_proposal/'.$keuangan->id_dosen); ?>" target="_blank"
                            class="btn btn-success btn-sm">
                            Cetak Seminar Proposal
                        </a>
                    </div>

                    <!-- Seminar Komprehensif -->
                    <div class="tab-pane fade" id="kompre" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle">
                                <thead class="table-info">
                                    <tr>
                                        <th colspan="2" class="text-center">Rincian Honor Seminar Komprehensif</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <th width="40%">Total Bimbingan</th>
                                        <td><?= $keuangan->total_bimbing ?> mahasiswa</td>
                                    </tr>
                                    <tr>
                                        <th>Honor Bimbingan</th>
                                        <td>Rp <?= number_format($keuangan->honor_bimbing,0,',','.') ?></td>
                                    </tr>
                                    <tr>
                                        <th>Total Penguji Komprehensif</th>
                                        <td><?= $keuangan->total_uji_kompre ?> kali</td>
                                    </tr>
                                    <tr>
                                        <th>Honor Penguji Komprehensif</th>
                                        <td>Rp <?= number_format($keuangan->honor_uji_kompre,0,',','.') ?></td>
                                    </tr>
                                    <tr class="table-light">
                                        <th class="fw-bold text-primary">Total Honor Komprehensif</th>
                                        <td class="fw-bold text-primary">
                                            Rp <?= number_format(
                                                ($keuangan->total_bimbing * $keuangan->honor_bimbing) +
                                                ($keuangan->total_uji_kompre * $keuangan->honor_uji_kompre), 0, ',', '.'
                                            ) ?>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <a href="<?= base_url('admin/keuangan/cetak_kompre/'.$keuangan->id_dosen); ?>" target="_blank"
                            class="btn btn-primary btn-sm">
                            Cetak Honor Komprehensif
                        </a>
                    </div>
                </div>

                <hr>
                <div class="d-flex justify-content-end gap-2">
                    <a href="<?= base_url('admin/keuangan/edit/'.$keuangan->id_keuangan) ?>" class="btn btn-primary">
                        <i class="bi bi-pencil"></i> Ubah
                    </a>
                    <a href="<?= base_url('admin/keuangan') ?>" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>