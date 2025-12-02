<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="card shadow mb-4">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-user-md me-2"></i> Monitoring Pasien Per Dokter</h5>
        <span class="badge bg-white text-success fw-bold">Status: Sudah Periksa</span>
    </div>
    <div class="card-body">
        
        <!-- FORM FILTER -->
        <form action="" method="GET" class="p-3 bg-light border rounded mb-4">
            <div class="row g-2">
                <!-- Tanggal -->
                <div class="col-md-2">
                    <label class="form-label fw-bold small">Dari Tanggal</label>
                    <input type="date" name="tgl_awal" class="form-control" value="<?= $filter['tgl_awal'] ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold small">Sampai Tanggal</label>
                    <input type="date" name="tgl_akhir" class="form-control" value="<?= $filter['tgl_akhir'] ?>">
                </div>

                <!-- Dropdown Dokter -->
                <div class="col-md-3">
                    <label class="form-label fw-bold small">Filter Dokter</label>
                    <select name="kd_dokter" class="form-select select2">
                        <option value="">-- Semua Dokter --</option>
                        <?php foreach($list_dokter as $d): ?>
                            <option value="<?= $d['kd_dokter'] ?>" <?= ($filter['kd_dokter'] == $d['kd_dokter']) ? 'selected' : '' ?>>
                                <?= $d['nm_dokter'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Dropdown Poli -->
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

                <!-- Tombol -->
                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-success w-100 fw-bold" type="submit">
                        <i class="fas fa-search me-1"></i> Tampilkan
                    </button>
                </div>
            </div>
        </form>

        <div class="row">
            <!-- GRAFIK -->
            <div class="col-lg-12 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <canvas id="dokterChart" height="80"></canvas>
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
                                <th width="15%">Jumlah Pasien</th>
                                <th width="20%">Progress Kinerja</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            $total_seluruh = 0;
                            
                            // Hitung total dulu untuk persentase baris
                            $max_val = 0;
                            foreach($kunjungan as $k) {
                                if($k['jumlah_pasien'] > $max_val) $max_val = $k['jumlah_pasien'];
                            }

                            if(!empty($kunjungan)): 
                                foreach($kunjungan as $row): 
                                    $total_seluruh += $row['jumlah_pasien'];
                                    // Hitung persentase bar visual (dibandingkan dengan nilai tertinggi di tabel)
                                    $width = ($max_val > 0) ? ($row['jumlah_pasien'] / $max_val) * 100 : 0;
                            ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td class="fw-bold text-primary"><?= $row['nm_dokter'] ?></td>
                                <td><?= $row['nm_poli'] ?></td>
                                <td class="text-center fw-bold fs-5"><?= number_format($row['jumlah_pasien']) ?></td>
                                <td>
                                    <div class="progress" style="height: 10px;">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: <?= $width ?>%"></div>
                                    </div>
                                    <small class="text-muted"><?= number_format($width, 1) ?>% dari capaian tertinggi</small>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            
                            <!-- FOOTER TOTAL -->
                            <tr class="table-secondary fw-bold border-top border-dark">
                                <td colspan="3" class="text-end text-uppercase">Total Pasien Terlayani</td>
                                <td class="text-center fs-4 text-success"><?= number_format($total_seluruh) ?></td>
                                <td></td>
                            </tr>

                            <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="fas fa-user-slash fa-3x mb-3"></i><br>
                                    Tidak ada data kunjungan (status 'Sudah') pada kriteria ini.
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
    const ctx = document.getElementById('dokterChart').getContext('2d');
    const chartLabels = <?= $chart_labels ?>;
    const chartData = <?= $chart_data ?>;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: chartLabels,
            datasets: [{
                label: 'Jumlah Pasien Selesai',
                data: chartData,
                backgroundColor: 'rgba(25, 135, 84, 0.6)', // Warna Success Bootstrap
                borderColor: 'rgba(25, 135, 84, 1)',
                borderWidth: 1,
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                title: { display: true, text: 'Top 10 Dokter Tersibuk (Periode Ini)', font: { size: 16 } }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>

<?= $this->endSection() ?>