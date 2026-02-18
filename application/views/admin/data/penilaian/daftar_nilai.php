<section class="section">
    <div class="card">
        <div class="card-body">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title">Daftar Nilai Mahasiswa</h5>
                <a href="<?= base_url('admin/penilaian'); ?>" class="btn btn-secondary btn-sm">
                    <i class="bi bi-arrow-left-circle"></i> Kembali
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-striped table-bordered" id="table_daftar_nilai">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Proposal</th>
                            <th>Hasil</th>
                            <th>Komprehensif</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach($mahasiswa_nilai as $m): 
            // ambil nilai per tipe (jika ada)
            $proposal = $this->Nilai_model->getByMahasiswaAndTipe($m['id_mahasiswa'], 1);
            $hasil = $this->Nilai_model->getByMahasiswaAndTipe($m['id_mahasiswa'], 2);
            $komp = $this->Nilai_model->getByMahasiswaAndTipe($m['id_mahasiswa'], 4);
            // gunakan MAX total_nilai atau rata2 evaluator
            $get_avg = function($arr){
                if(empty($arr)) return '-';
                $sum=0;$c=0; foreach($arr as $r){ $sum += $r['total_nilai']; $c++; }
                return number_format($sum/$c,2);
            };
          ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $m['nim']; ?></td>
                            <td><?= $m['nama']; ?></td>
                            <td class="text-center"><?= $get_avg($proposal); ?></td>
                            <td class="text-center"><?= $get_avg($hasil); ?></td>
                            <td class="text-center"><?= $get_avg($komp); ?></td>
                            <td class="text-center">
                                <a href="<?= base_url('admin/penilaian/detail_nilai/'.$m['id_mahasiswa']); ?>"
                                    class="btn btn-sm btn-outline-primary">Detail</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>