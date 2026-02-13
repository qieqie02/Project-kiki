<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="mb-4">
    <h4 class="fw-bold text-dark">Dashboard Eksekutif</h4>
    <p class="text-muted">Ringkasan klaim periode <strong><?= date('F Y', mktime(0, 0, 0, $bulan_ini, 10)) ?></strong></p>
</div>

<!-- Alert Pending -->
<?php if ($pending['jum_pending'] > 0) : ?>
    <div class="alert alert-warning border-0 shadow-sm d-flex align-items-center mb-4" role="alert">
        <i class="fas fa-exclamation-triangle me-3 fs-4"></i>
        <div>
            Ada <strong><?= number_format($pending['jum_pending'], 0, ',', '.') ?> Berkas SEP</strong> yang belum memiliki data biaya rumah sakit (belum di-upload/pending).
            <a href="<?= base_url('remun/klaim') ?>" class="alert-link ms-2">Lakukan Sinkronisasi Sekarang &rarr;</a>
        </div>
    </div>
<?php endif; ?>

<!-- Kartu Statistik Utama -->
<div class="row g-3 mb-4">
    <!-- Total Pasien -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-primary text-white">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-white-50">Total Pasien (SEP)</small>
                        <h3 class="fw-bold mb-0"><?= number_format($stat['total_pasien'], 0, ',', '.') ?></h3>
                    </div>
                    <div class="bg-white bg-opacity-25 p-2 rounded">
                        <i class="fas fa-users fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total INACBG -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-success text-white">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-white-50">Total Klaim INACBG</small>
                        <h3 class="fw-bold mb-0">Rp <?= number_format($stat['total_inacbg'], 0, ',', '.') ?></h3>
                    </div>
                    <div class="bg-white bg-opacity-25 p-2 rounded">
                        <i class="fas fa-file-invoice-dollar fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Biaya RS -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-info text-white">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-white-50">Total Riil RS</small>
                        <h3 class="fw-bold mb-0">Rp <?= number_format($stat['total_rs'], 0, ',', '.') ?></h3>
                    </div>
                    <div class="bg-white bg-opacity-25 p-2 rounded">
                        <i class="fas fa-hospital-user fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Selisih -->
    <div class="col-md-3">
        <?php $isMinus = $stat['total_selisih'] < 0; ?>
        <div class="card border-0 shadow-sm <?= $isMinus ? 'bg-danger' : 'bg-dark' ?> text-white">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-white-50">Total Selisih (Margin)</small>
                        <h3 class="fw-bold mb-0">Rp <?= number_format($stat['total_selisih'], 0, ',', '.') ?></h3>
                    </div>
                    <div class="bg-white bg-opacity-25 p-2 rounded">
                        <i class="fas <?= $isMinus ? 'fa-arrow-down' : 'fa-chart-line' ?> fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Tabel Grafik Rekap Bulanan -->
    <div class="col-md-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="fas fa-history me-2 text-primary"></i>Tren Kinerja 12 Bulan Terakhir
                    </h6>
                    <span class="badge bg-light text-dark">Berdasarkan Tanggal SEP</span>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Periode</th>
                                <th class="text-center">Jml Pasien</th>
                                <th class="text-end">Total INACBG (Rp)</th>
                                <th class="text-end">Total RS (Rp)</th>
                                <th class="text-end">Selisih (Rp)</th>
                                <th class="text-center">Efisiensi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if(!empty($grafik)): 
                                // Balikkan array jika di controller tadi di-reverse, atau sesuaikan urutan
                                foreach(array_reverse($grafik) as $row): 
                                    $nama_bulan = date('F', mktime(0, 0, 0, $row['bln'], 10));
                                    $margin_persen = ($row['total_inacbg'] > 0) ? ($row['total_selisih'] / $row['total_inacbg']) * 100 : 0;
                            ?>
                            <tr>
                                <td class="ps-4">
                                    <span class="fw-bold"><?= $nama_bulan ?></span> <small class="text-muted"><?= $row['thn'] ?></small>
                                </td>
                                <td class="text-center"><?= number_format($row['jml_pasien'], 0, ',', '.') ?></td>
                                <td class="text-end"><?= number_format($row['total_inacbg'], 0, ',', '.') ?></td>
                                <td class="text-end"><?= number_format($row['total_rs'], 0, ',', '.') ?></td>
                                <td class="text-end fw-bold <?= ($row['total_selisih'] < 0) ? 'text-danger' : 'text-success' ?>">
                                    <?= number_format($row['total_selisih'], 0, ',', '.') ?>
                                </td>
                                <td class="text-center">
                                    <?php if($row['total_selisih'] >= 0): ?>
                                        <span class="badge rounded-pill bg-success-soft text-success">
                                            <i class="fas fa-caret-up me-1"></i> <?= round($margin_persen, 1) ?>%
                                        </span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill bg-danger-soft text-danger">
                                            <i class="fas fa-caret-down me-1"></i> <?= round(abs($margin_persen), 1) ?>%
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">Belum ada data klaim yang tersedia.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Tambahan style agar tampilan lebih modern */
    .bg-success-soft { background-color: #e1fcef; }
    .bg-danger-soft { background-color: #fde8e8; }
    .table thead th { font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; }
    .card { border-radius: 10px; }
</style>

<?= $this->endSection() ?>