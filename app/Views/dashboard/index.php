<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    
    <!-- HEADER WELCOME -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex align-items-center justify-content-between bg-white p-4 rounded shadow-sm">
                <div>
                    <h4 class="fw-bold mb-1">Selamat Datang, <?= session()->get('nama') ?>!</h4>
                    <p class="text-muted mb-0">Monitor aktivitas rumah sakit hari ini: <strong><?= date('d M Y') ?></strong></p>
                </div>
                <div class="text-end d-none d-md-block">
                    <i class="fas fa-hospital-user fa-3x text-primary opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- CARDS STATISTIK HARI INI -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body">
                    <h6 class="text-white-50 small text-uppercase fw-bold">Total Registrasi</h6>
                    <h2 class="fw-bold"><?= number_format($today['total'] ?? 0) ?></h2>
                    <i class="fas fa-users position-absolute end-0 top-0 m-3 opacity-25 fa-2x"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-white">
                <div class="card-body">
                    <h6 class="text-muted small text-uppercase fw-bold">Rawat Jalan</h6>
                    <h2 class="fw-bold text-success"><?= number_format($today['ralan'] ?? 0) ?></h2>
                    <div class="progress mt-2" style="height: 4px;">
                        <div class="progress-bar bg-success" style="width: 70%"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-white">
                <div class="card-body">
                    <h6 class="text-muted small text-uppercase fw-bold">Rawat Inap</h6>
                    <h2 class="fw-bold text-info"><?= number_format($today['ranap'] ?? 0) ?></h2>
                    <div class="progress mt-2" style="height: 4px;">
                        <div class="progress-bar bg-info" style="width: 40%"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-white border-start border-danger border-4">
                <div class="card-body">
                    <h6 class="text-muted small text-uppercase fw-bold">Batal / Cancel</h6>
                    <h2 class="fw-bold text-danger"><?= number_format($today['batal'] ?? 0) ?></h2>
                    <i class="fas fa-times-circle position-absolute end-0 top-0 m-3 text-danger opacity-25 fa-2x"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- GRAFIK TREN -->
        <div class="col-md-8 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-chart-line me-2 text-primary"></i>Tren Kunjungan 7 Hari Terakhir</h6>
                </div>
                <div class="card-body">
                    <canvas id="chartTrend" height="300"></canvas>
                </div>
            </div>
        </div>

        <!-- TOP POLIKLINIK -->
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-star me-2 text-warning"></i>Poliklinik Teramai (Hari Ini)</h6>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <?php foreach($topPoli as $p): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <span><?= $p['nm_poli'] ?></span>
                            <span class="badge bg-primary rounded-pill"><?= $p['jumlah'] ?> Pasien</span>
                        </li>
                        <?php endforeach; ?>
                        <?php if(empty($topPoli)): ?>
                            <li class="list-group-item text-center text-muted py-5">Belum ada data kunjungan</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- KHUSUS ADMIN: DATA FINANSIAL (Ditempatkan di bawah atau tab berbeda) -->
    <?php if ($role == 'admin' && $finance): ?>
    <div class="row mt-2">
        <div class="col-12">
            <div class="alert alert-light border shadow-sm d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-wallet me-2 text-dark"></i> 
                    <strong>Estimasi Klaim Inacbg (Bulan Ini):</strong> 
                    <span class="text-primary fs-5 ms-2">Rp <?= number_format($finance['total_inacbg'], 0, ',', '.') ?></span>
                </div>
                <a href="<?= base_url('klaim') ?>" class="btn btn-sm btn-outline-dark">Detail Keuangan <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
    <?php endif; ?>

</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('chartTrend').getContext('2d');
    const chartTrend = new Chart(ctx, {
        type: 'line',
        data: {
            labels: [<?php foreach($trend as $t) echo "'" . date('d/m', strtotime($t['tgl_registrasi'])) . "',"; ?>],
            datasets: [{
                label: 'Jumlah Pasien',
                data: [<?php foreach($trend as $t) echo $t['jumlah'] . ","; ?>],
                borderColor: '#0d47a1',
                backgroundColor: 'rgba(13, 71, 161, 0.1)',
                fill: true,
                tension: 0.4,
                pointRadius: 5,
                pointBackgroundColor: '#0d47a1'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true, grid: { display: false } },
                x: { grid: { display: false } }
            }
        }
    });
</script>
<?= $this->endSection() ?>