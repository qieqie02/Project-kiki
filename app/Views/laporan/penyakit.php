<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="card shadow mb-4">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-notes-medical me-2"></i> 10 Besar Penyakit (Diagnosa)</h5>
    </div>
    <div class="card-body">
        
        <!-- FORM FILTER -->
        <form action="" method="GET" class="row g-2 mb-4 p-3 bg-light border rounded align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-bold small">Dari Tanggal</label>
                <input type="date" name="tgl_awal" class="form-control" value="<?= $filter['tgl_awal'] ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold small">Sampai Tanggal</label>
                <input type="date" name="tgl_akhir" class="form-control" value="<?= $filter['tgl_akhir'] ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold small">Filter Spesifik</label>
                <select name="kategori" class="form-select">
                    <option value="">-- Gabungan (RI & RJ) --</option>
                    <option value="1" <?= ($filter['kategori'] == '1') ? 'selected' : '' ?>>Hanya Rawat Inap</option>
                    <option value="2" <?= ($filter['kategori'] == '2') ? 'selected' : '' ?>>Hanya Rawat Jalan</option>
                </select>
            </div>
            <div class="col-md-3">
                <button class="btn btn-primary w-100 fw-bold" type="submit">
                    <i class="fas fa-filter me-1"></i> Tampilkan Laporan
                </button>
            </div>
        </form>

        <div class="row">
            <!-- KOLOM KIRI: GRAFIK -->
            <div class="col-lg-12 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <canvas id="diagnosaChart" height="100"></canvas>
                    </div>
                </div>
            </div>

            <!-- KOLOM BAWAH: TABEL -->
            <div class="col-lg-12">
                <h6 class="fw-bold text-secondary mb-3">Tabel Detail Data</h6>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle table-hover">
                        <thead class="table-dark text-center">
                            <tr>
                                <th width="5%">Ranking</th>
                                <th width="10%">Kode ICD</th>
                                <th>Nama Diagnosa</th>
                                <th width="15%">Rawat Inap</th>
                                <th width="15%">Rawat Jalan</th>
                                <th width="15%" class="bg-warning text-dark">Total Kasus</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            if(!empty($top_penyakit)): 
                                foreach($top_penyakit as $row): 
                                    // Hitung persentase baris (opsional visual)
                                    $percent = ($row['jumlah'] > 0) ? ($row['jumlah'] / $top_penyakit[0]['jumlah']) * 100 : 0;
                            ?>
                            <tr>
                                <td class="text-center fw-bold h5">#<?= $no++ ?></td>
                                <td class="text-center fw-bold text-primary"><?= $row['diagawal'] ?></td>
                                <td>
                                    <?= $row['nmdiagnosa'] ?>
                                    <div class="progress mt-1" style="height: 4px;">
                                        <div class="progress-bar bg-info" role="progressbar" style="width: <?= $percent ?>%"></div>
                                    </div>
                                </td>
                                <td class="text-center"><?= number_format($row['ranap']) ?></td>
                                <td class="text-center"><?= number_format($row['rajal']) ?></td>
                                <td class="text-center fw-bold bg-warning-subtle h6"><?= number_format($row['jumlah']) ?></td>
                            </tr>
                            <?php endforeach; else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">Data tidak ditemukan pada periode ini.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPT CHART.JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('diagnosaChart').getContext('2d');
    
    // Ambil data dari PHP Controller
    const labels = <?= $chart_labels ?>;
    const dataValues = <?= $chart_data ?>;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Kasus',
                data: dataValues,
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1,
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                title: {
                    display: true,
                    text: 'Grafik 10 Besar Penyakit Terbanyak',
                    font: { size: 16 }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: { display: true, text: 'Jumlah Pasien' }
                },
                x: {
                    ticks: {
                        autoSkip: false,
                        maxRotation: 45,
                        minRotation: 45
                    }
                }
            }
        }
    });
</script>

<?= $this->endSection() ?>