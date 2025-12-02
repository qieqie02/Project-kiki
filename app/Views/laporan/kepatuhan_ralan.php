<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="card shadow mb-4">
    <div class="card-header bg-purple text-white d-flex justify-content-between align-items-center" style="background: #6f42c1;">
        <h5 class="mb-0"><i class="fas fa-clipboard-check me-2"></i> Kepatuhan Input SOAP (Rawat Jalan)</h5>
    </div>
    <div class="card-body">
        
        <!-- FORM FILTER -->
        <form action="" method="GET" class="p-3 bg-light border rounded mb-4">
            <div class="row g-2">
                <div class="col-md-2">
                    <label class="form-label fw-bold small">Dari Tanggal</label>
                    <input type="date" name="tgl_awal" class="form-control" value="<?= $filter['tgl_awal'] ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold small">Sampai Tanggal</label>
                    <input type="date" name="tgl_akhir" class="form-control" value="<?= $filter['tgl_akhir'] ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold small">Filter Dokter</label>
                    <select name="kd_dokter" class="form-select">
                        <option value="">-- Semua Dokter --</option>
                        <?php foreach($list_dokter as $d): ?>
                            <option value="<?= $d['kd_dokter'] ?>" <?= ($filter['kd_dokter'] == $d['kd_dokter']) ? 'selected' : '' ?>>
                                <?= $d['nm_dokter'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold small">Filter Poliklinik</label>
                    <select name="kd_poli" class="form-select">
                        <option value="">-- Semua Poliklinik --</option>
                        <?php foreach($list_poli as $p): ?>
                            <option value="<?= $p['kd_poli'] ?>" <?= ($filter['kd_poli'] == $p['kd_poli']) ? 'selected' : '' ?>>
                                <?= $p['nm_poli'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-primary w-100 fw-bold" style="background-color: #6f42c1; border-color: #6f42c1;" type="submit">
                        <i class="fas fa-search me-1"></i> Cek Data
                    </button>
                </div>
            </div>
        </form>

        <div class="row">
            <!-- GRAFIK -->
            <div class="col-lg-12 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <canvas id="complianceChart" height="80"></canvas>
                    </div>
                </div>
            </div>

            <!-- TABEL DATA -->
            <div class="col-lg-12">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama Dokter</th>
                                <th>Poliklinik</th>
                                <th width="10%">Total Pasien</th>
                                <th width="10%">Input SOAP</th>
                                <th width="10%">Belum Input</th>
                                <th width="20%">Persentase Kepatuhan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            // Variabel Grand Total
                            $gt_pasien = 0; $gt_soap = 0;

                            if(!empty($kepatuhan)): 
                                foreach($kepatuhan as $row): 
                                    $pasien = $row['total_pasien'];
                                    $soap   = $row['total_soap'];
                                    $belum  = $pasien - $soap;
                                    
                                    // Hitung Persentase
                                    $persen = ($pasien > 0) ? ($soap / $pasien) * 100 : 0;
                                    
                                    // Tentukan Warna Progress Bar
                                    if ($persen >= 80) {
                                        $bg_bar = 'bg-success'; // Hijau
                                        $text_color = 'text-success';
                                    } elseif ($persen >= 50) {
                                        $bg_bar = 'bg-warning'; // Kuning
                                        $text_color = 'text-warning';
                                    } else {
                                        $bg_bar = 'bg-danger'; // Merah
                                        $text_color = 'text-danger';
                                    }

                                    // Akumulasi
                                    $gt_pasien += $pasien;
                                    $gt_soap   += $soap;
                            ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td class="fw-bold"><?= $row['nm_dokter'] ?></td>
                                <td><?= $row['nm_poli'] ?></td>
                                <td class="text-center fw-bold"><?= number_format($pasien) ?></td>
                                <td class="text-center text-success fw-bold"><?= number_format($soap) ?></td>
                                <td class="text-center text-danger fw-bold"><?= number_format($belum) ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1 me-2" style="height: 15px;">
                                            <div class="progress-bar <?= $bg_bar ?>" role="progressbar" style="width: <?= $persen ?>%"></div>
                                        </div>
                                        <span class="fw-bold small <?= $text_color ?>"><?= number_format($persen, 1) ?>%</span>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            
                            <!-- FOOTER TOTAL -->
                            <?php 
                                $gt_persen = ($gt_pasien > 0) ? ($gt_soap / $gt_pasien) * 100 : 0;
                                $gt_bg = ($gt_persen >= 80) ? 'bg-success' : (($gt_persen >= 50) ? 'bg-warning' : 'bg-danger');
                            ?>
                            <tr class="table-secondary fw-bold border-top border-dark">
                                <td colspan="3" class="text-end text-uppercase">RATA-RATA KEPATUHAN RS</td>
                                <td class="text-center"><?= number_format($gt_pasien) ?></td>
                                <td class="text-center text-success"><?= number_format($gt_soap) ?></td>
                                <td class="text-center text-danger"><?= number_format($gt_pasien - $gt_soap) ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1 me-2" style="height: 15px; border: 1px solid #999;">
                                            <div class="progress-bar <?= $gt_bg ?>" role="progressbar" style="width: <?= $gt_persen ?>%"></div>
                                        </div>
                                        <span class="fw-bold"><?= number_format($gt_persen, 1) ?>%</span>
                                    </div>
                                </td>
                            </tr>

                            <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    Data kunjungan rawat jalan tidak ditemukan pada periode ini.
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPT CHART -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('complianceChart').getContext('2d');
    const labels = <?= $chart_labels ?>;
    const dataRate = <?= $chart_rate ?>;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Persentase Kepatuhan (%)',
                data: dataRate,
                backgroundColor: dataRate.map((value) => {
                    if (value >= 80) return 'rgba(25, 135, 84, 0.7)'; // Hijau
                    if (value >= 50) return 'rgba(255, 193, 7, 0.7)'; // Kuning
                    return 'rgba(220, 53, 69, 0.7)'; // Merah
                }),
                borderColor: '#333',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                title: { display: true, text: 'Grafik Kepatuhan 10 Dokter Teratas', font: { size: 16 } }
            },
            scales: {
                y: { 
                    beginAtZero: true,
                    max: 100,
                    title: { display: true, text: 'Persen (%)' }
                }
            }
        }
    });
</script>

<?= $this->endSection() ?>