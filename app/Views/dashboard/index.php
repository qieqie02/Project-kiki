<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

    <!-- BARIS 1: STATISTIK UTAMA -->
    <div class="row g-4 mb-4">
        <!-- Card 1: Total Pasien -->
        <div class="col-md-3">
            <div class="card bg-info text-white h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1 opacity-75">Pasien Bulan Ini</h6>
                            <h2 class="fw-bold mb-0"><?= number_format($stat['total_pasien'],0,',','.') ?></h2>
                        </div>
                        <div class="fs-1 opacity-50"><i class="fas fa-users"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 2: Total INACBG -->
        <div class="col-md-3">
            <div class="card bg-primary text-white h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1 opacity-75">Pendapatan (INACBG)</h6>
                            <h4 class="fw-bold mb-0">Rp <?= number_format($stat['total_inacbg'],0,',','.') ?></h4>
                        </div>
                        <div class="fs-1 opacity-50"><i class="fas fa-wallet"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 3: Total Biaya RS -->
        <div class="col-md-3">
            <div class="card bg-secondary text-white h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1 opacity-75">Biaya Riil RS</h6>
                            <h4 class="fw-bold mb-0">Rp <?= number_format($stat['total_rs'],0,',','.') ?></h4>
                        </div>
                        <div class="fs-1 opacity-50"><i class="fas fa-file-invoice-dollar"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 4: Selisih -->
        <?php $bg_selisih = ($stat['total_selisih'] >= 0) ? 'bg-success' : 'bg-danger'; ?>
        <div class="col-md-3">
            <div class="card <?= $bg_selisih ?> text-white h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1 opacity-75">Estimasi Keuntungan</h6>
                            <h4 class="fw-bold mb-0">Rp <?= number_format($stat['total_selisih'],0,',','.') ?></h4>
                        </div>
                        <div class="fs-1 opacity-50"><i class="fas fa-chart-line"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- NOTIFIKASI DATA PENDING -->
    <?php if ($pending['jum_pending'] > 0) : ?>
    <div class="alert alert-warning border-start border-warning border-5 shadow-sm d-flex align-items-center mb-4" role="alert">
        <i class="fas fa-exclamation-triangle fa-2x me-3 text-warning"></i>
        <div>
            <h5 class="alert-heading fw-bold mb-0">Perhatian!</h5>
            <p class="mb-0">Terdapat <strong><?= $pending['jum_pending'] ?> Data SEP</strong> bulan ini yang biaya RS-nya masih 0 atau belum diimport.</p>
            <a href="<?= base_url('laporan/pending') ?>" class="btn btn-sm btn-warning fw-bold mt-1">Perbaiki Sekarang &rarr;</a>
        </div>
    </div>
    <?php endif; ?>

    <!-- TABEL GRAFIK BULANAN -->
    <div class="card shadow-sm mb-5">
        <div class="card-header bg-white py-3">
            <h6 class="m-0 fw-bold text-primary"><i class="fas fa-chart-bar me-2"></i> Rekapitulasi 12 Bulan Terakhir</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead class="bg-light text-center">
                        <tr>
                            <th>Periode Bulan</th>
                            <th>Jml Pasien</th>
                            <th>Total Pendapatan</th>
                            <th>Total Biaya RS</th>
                            <th>Total Laba/Rugi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($grafik)): foreach($grafik as $row): 
                            $selisih = $row['total_selisih'];
                            $warna_angka = ($selisih >= 0) ? 'text-success' : 'text-danger';
                            $badge = ($selisih >= 0) ? '<span class="badge bg-success">Untung</span>' : '<span class="badge bg-danger">Rugi</span>';
                        ?>
                        <tr>
                            <td class="text-center fw-bold"><?= $row['bln'] . " / " . $row['thn'] ?></td>
                            <td class="text-center"><?= number_format($row['jml_pasien'],0,',','.') ?></td>
                            <td class="text-end text-muted"><?= number_format($row['total_inacbg'],0,',','.') ?></td>
                            <td class="text-end text-muted"><?= number_format($row['total_rs'],0,',','.') ?></td>
                            <td class="text-end fw-bold <?= $warna_angka ?>">Rp <?= number_format($selisih,0,',','.') ?></td>
                            <td class="text-center"><?= $badge ?></td>
                        </tr>
                        <?php endforeach; else: ?>
                            <tr><td colspan="6" class="text-center py-4">Belum ada data transaksi.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<?= $this->endSection() ?>