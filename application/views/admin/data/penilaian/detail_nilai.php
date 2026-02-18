<section class="section">
    <div class="card">
        <div class="card-body">
            <h5>Mahasiswa: <strong><?= $mahasiswa['nama']; ?> (<?= $mahasiswa['nim']; ?>)</strong></h5>
            <p>Program Studi: <?= $mahasiswa['prodi'] ?? '-' ?></p>
            <div class="gap-2 alert alert-info">
                Gunakan "Dapat dilihat mahasiswa" untuk mengatur visibilitas nilai mahasiswa yang bersangkutan di halaman mahasiswa.
            </div>
            <?php foreach($nilai_grouped as $id_tipe => $g): ?>
            <div class="mb-3 card">
                <div class="card-header d-flex justify-content-between">
                    <div><strong><?= $g['tipe']; ?></strong></div>
                    <div class="gap-2 d-flex">
                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse"
                            data-bs-target="#tipe-<?= $id_tipe; ?>">Toggle</button>
                        <a target="_blank" href="<?= base_url('admin/penilaian/export_pdf_admin/'.$mahasiswa['id_mahasiswa'].'/'.$id_tipe); ?>"
                            class="btn btn-success btn-sm">
                            <i class="bi bi-printer"></i> Cetak <?= $g['tipe']; ?>
                        </a>
                       <?php
                        $visible = 0;
                        foreach($g['evaluators'] as $eval){
                            if(isset($eval['visible_to_student'])){
                                $visible = $eval['visible_to_student'];
                                break; // ambil dari evaluator pertama
                            }
                        }
                        ?>
                        <form method="post" action="<?= base_url('admin/penilaian/toggle_visibility/'.$mahasiswa['id_mahasiswa'].'/'.$id_tipe); ?>">
                            <button type="submit" class="btn btn-sm <?= $visible ? 'btn-success' : 'btn-secondary'; ?>">
                                Dapat dilihat mahasiswa: <?= $visible ? 'Ya' : 'Tidak'; ?>
                            </button>
                        </form>
                    </div>
                </div>
                
                <div id="tipe-<?= $id_tipe; ?>" class="collapse show card-body">
                    <?php foreach($g['evaluators'] as $eval): ?>
                    <div class="p-2 mt-3 border rounded">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="fw-bold"><?= $eval['nama_dosen']; ?></h6>
                            </div>
                            <div>
                                <span class="badge bg-info">Nilai Huruf: <?= $eval['nilai_huruf'] ?></span>
                                <span class="badge bg-success"><?= number_format($eval['total_nilai'],2) ?></span>
                            </div>
                        </div>
                        <div class="mt-2">
                            <?php $details = $this->Nilaidetail_model->getByNilai($eval['id_nilai']); ?>
                            <div class="table-responsive">
                                <table class="table mb-0 table-sm table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Aspek</th>
                                            <th class="text-center">Bobot (%)</th>
                                            <th class="text-center">Nilai</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($details as $d): ?>
                                        <tr>
                                            <td><?= $d['nama_aspek']; ?></td>
                                            <td class="text-center"><?= $d['persentase']; ?></td>
                                            <td class="text-center"><?= $d['nilai']; ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>