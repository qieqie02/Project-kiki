<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
    
    <!-- Kartu Statistik (Sesuaikan variabel $stat['total_pasien'] dll) -->
    <div class="row g-4 mb-4">
        <!-- Card 1 -->
        <div class="col-md-3">
            <div class="card bg-info text-white h-100">
                <div class="card-body">
                    <h6>Pasien Bulan Ini</h6>
                    <h2><?= number_format($stat['total_pasien'],0,',','.') ?></h2>
                </div>
            </div>
        </div>
        <!-- Lanjutkan card lainnya sesuai desain asli, gunakan variabel $stat ... -->
    </div>

    <!-- Alert Pending -->
    <?php if ($pending['jum_pending'] > 0) : ?>
        <div class="alert alert-warning">
             Ada <?= $pending['jum_pending'] ?> Data SEP belum ada biaya RS. 
             <a href="<?= base_url('laporan/pending') ?>">Cek Disini</a>
        </div>
    <?php endif; ?>

    <!-- Grafik Tabel -->
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5>Rekap 12 Bulan Terakhir</h5>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Periode</th>
                        <th>Jml Pasien</th>
                        <th>Total Selisih</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($grafik)): foreach($grafik as $row): ?>
                    <tr>
                        <td><?= $row['bln'] . " " . $row['thn'] ?></td>
                        <td><?= number_format($row['jml_pasien']) ?></td>
                        <td><?= number_format($row['total_selisih']) ?></td>
                        <td>
                            <?= ($row['total_selisih'] >= 0) ? '<span class="badge bg-success">Untung</span>' : '<span class="badge bg-danger">Rugi</span>' ?>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                        <tr><td colspan="4">Tidak ada data</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

<?= $this->endSection() ?>