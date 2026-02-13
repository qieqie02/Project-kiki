<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<style>
    /* Custom Styles for Dashboard */
    .status-dot { height: 12px; width: 12px; border-radius: 50%; display: inline-block; margin-right: 5px; position: relative; }
    .bg-online { background-color: #00c853; box-shadow: 0 0 10px #00c853; animation: pulse-green 2s infinite; }
    .bg-offline { background-color: #ff1744; box-shadow: 0 0 10px #ff1744; }
    
    @keyframes pulse-green {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(0, 200, 83, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(0, 200, 83, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(0, 200, 83, 0); }
    }

    .card-bridging { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: 0.3s; }
    .card-bridging:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
    
    .progress { border-radius: 10px; background-color: #f1f5f9; }
    .progress-bar { border-radius: 10px; }
    
    .icon-box { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 15px; }
    .bg-soft-primary { background-color: #eef2ff; color: #4338ca; }
    .bg-soft-success { background-color: #f0fdf4; color: #15803d; }
    .bg-soft-warning { background-color: #fffbeb; color: #b45309; }
    .bg-soft-info { background-color: #f0f9ff; color: #0369a1; }
</style>

<div class="container-fluid pb-5">
    <!-- Header Section -->
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h3 class="fw-bold"><i class="fas fa-network-wired me-2 text-primary"></i> Monitoring Interoperabilitas</h3>
            <p class="text-muted mb-0">Status bridging pihak ketiga & kepatuhan SatuSehat RME</p>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <button onclick="window.location.reload()" class="btn btn-white shadow-sm border rounded-pill px-4">
                <i class="fas fa-sync-alt me-2"></i> Refresh Status
            </button>
        </div>
    </div>

    <!-- Main KPIs Row -->
    <div class="row g-4 mb-4">
        <!-- BPJS VCLAIM -->
        <div class="col-md-3">
            <div class="card card-bridging h-100 p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="icon-box bg-soft-primary"><i class="fas fa-file-medical"></i></div>
                    <span class="badge rounded-pill <?= ($ping_bpjs == 'Online') ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?> border px-3 py-2">
                        <span class="status-dot <?= ($ping_bpjs == 'Online') ? 'bg-online' : 'bg-offline' ?>"></span> <?= $ping_bpjs ?>
                    </span>
                </div>
                <h6 class="text-muted small fw-bold text-uppercase">BPJS V-CLAIM</h6>
                <h2 class="fw-bold mb-1"><?= number_format($vclaim->total ?? 0, 0, ',', '.') ?></h2>
                <p class="text-muted small mb-0">SEP Terbit Hari Ini</p>
            </div>
        </div>

        <!-- ANTREAN ONLINE -->
        <div class="col-md-3">
            <div class="card card-bridging h-100 p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="icon-box bg-soft-warning"><i class="fas fa-mobile-screen-button"></i></div>
                    <i class="fas fa-circle-nodes text-muted opacity-25 fa-2x"></i>
                </div>
                <h6 class="text-muted small fw-bold text-uppercase">ANTREAN ONLINE</h6>
                <?php $total_antri = array_sum(array_column($antrean, 'jumlah')); ?>
                <h2 class="fw-bold mb-1"><?= $total_antri ?></h2>
                <div class="d-flex gap-1 flex-wrap mt-2">
                    <?php foreach($antrean as $a): ?>
                        <span class="badge bg-light text-dark border small" style="font-size: 0.65rem;"><?= $a['status'] ?>: <?= $a['jumlah'] ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- SATU SEHAT PING -->
        <div class="col-md-3">
            <div class="card card-bridging h-100 p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="icon-box bg-soft-info"><i class="fas fa-cloud-arrow-up"></i></div>
                    <span class="badge rounded-pill <?= ($ping_kemkes == 'Online') ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?> border px-3 py-2">
                        <span class="status-dot <?= ($ping_kemkes == 'Online') ? 'bg-online' : 'bg-offline' ?>"></span> <?= $ping_kemkes ?>
                    </span>
                </div>
                <h6 class="text-muted small fw-bold text-uppercase">SATU SEHAT API</h6>
                <h2 class="fw-bold mb-1"><?= $satusehat['encounter']['sukses'] ?? 0 ?></h2>
                <p class="text-muted small mb-0">Encounter Sukses</p>
            </div>
        </div>

        <!-- LIS INTEGRATION -->
        <div class="col-md-3">
            <div class="card card-bridging h-100 p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="icon-box bg-soft-success"><i class="fas fa-microscope"></i></div>
                    <i class="fas fa-check-double text-success opacity-25 fa-2x"></i>
                </div>
                <h6 class="text-muted small fw-bold text-uppercase">LIS INTEGRATION</h6>
                <h2 class="fw-bold mb-1"><?= $lis_count ?></h2>
                <p class="text-muted small mb-0">Hasil Lab Masuk Hari Ini</p>
            </div>
        </div>
    </div>

    <!-- SATU SEHAT PILLARS MONITORING -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card card-bridging p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold m-0"><i class="fas fa-heartbeat text-danger me-2"></i> Kepatuhan RME SatuSehat (Kemenkes)</h5>
                    <span class="badge bg-light text-dark border"><i class="fas fa-clock me-1"></i> Data Real-time</span>
                </div>
                
                <div class="row g-4">
                    <?php 
                    $pillars = [
                        ['label' => 'ENCOUNTER (KUNJUNGAN)', 'key' => 'encounter', 'color' => 'bg-primary'],
                        ['label' => 'OBSERVATIONS (TTV)', 'key' => 'observation', 'color' => 'bg-success'],
                        ['label' => 'CLINICAL (DIAGNOSIS)', 'key' => 'clinical', 'color' => 'bg-warning'],
                        ['label' => 'MEDICATIONS (RESEP)', 'key' => 'medication', 'color' => 'bg-info'],
                    ];
                    
                    foreach ($pillars as $p): 
                        $total = $satusehat[$p['key']]['total'] ?? 0;
                        $sukses = $satusehat[$p['key']]['sukses'] ?? 0;
                        $pct = ($total > 0) ? ($sukses / $total) * 100 : 0;
                    ?>
                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded-4 border">
                            <small class="text-muted fw-bold d-block mb-2"><?= $p['label'] ?></small>
                            <div class="d-flex justify-content-between align-items-end mb-2">
                                <h3 class="fw-bold m-0"><?= number_format($pct, 1) ?>%</h3>
                                <small class="fw-bold"><?= $sukses ?> / <?= $total ?></small>
                            </div>
                            <div class="progress" style="height: 10px;">
                                <div class="progress-bar <?= $p['color'] ?>" style="width: <?= $pct ?>%"></div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="mt-4 p-3 bg-primary-subtle rounded-4 border border-primary-subtle text-primary">
                    <div class="d-flex">
                        <i class="fas fa-lightbulb me-3 fs-3"></i>
                        <small>
                            <strong>Info Teknis:</strong> Pengiriman data SatuSehat mengikuti hierarki. 
                            Pastikan <strong>Encounter</strong> sukses terkirim terlebih dahulu sebelum pilar lainnya. 
                            Jika persentase rendah, cek log pada tabel <code>satu_sehat_observation_lab</code> atau pilar terkait lainnya.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Troubleshooting Section -->
    <div class="row">
        <div class="col-md-12">
            <div class="card card-bridging overflow-hidden">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold m-0"><i class="fas fa-tools me-2"></i> Panduan IT Support / NOC</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small fw-bold">
                                <tr>
                                    <th class="ps-4">SISTEM</th>
                                    <th>INDIKATOR</th>
                                    <th>PENYEBAB UMUM</th>
                                    <th class="pe-4">TINDAKAN PERBAIKAN</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                <tr>
                                    <td class="ps-4 fw-bold">BPJS V-Claim</td>
                                    <td><span class="badge bg-danger">Offline</span></td>
                                    <td>Internet Down / URL API Berubah</td>
                                    <td>Cek koneksi server ke BPJS, update Secret Key di SIMRS.</td>
                                </tr>
                                <tr>
                                    <td class="ps-4 fw-bold">SatuSehat</td>
                                    <td>Persentase < 50%</td>
                                    <td>NIK Pasien Kosong / Mapping Gagal</td>
                                    <td>Cek mapping lokasi, mapping obat, dan sinkronisasi NIK Dukcapil.</td>
                                </tr>
                                <tr>
                                    <td class="ps-4 fw-bold">LIS Lab</td>
                                    <td>Data 0 Hari Ini</td>
                                    <td>Middleware LIS Mati</td>
                                    <td>Restart servis Middleware LIS atau cek tabel <code>periksa_lab</code>.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>