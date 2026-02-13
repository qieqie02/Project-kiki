<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root { --primary: #1e293b; --accent: #3b82f6; --success: #10b981; }
        body { background-color: #f1f5f9; font-family: 'Inter', sans-serif; }
        .card-hw { background: linear-gradient(135deg, #1e293b, #334155); color: white; border-radius: 15px; }
        .stat-card { background: white; border-radius: 15px; border: 1px solid #e2e8f0; }
        .net-badge { font-size: 0.75rem; padding: 4px 10px; border-radius: 20px; }
        canvas { max-height: 220px; }
    </style>
</head>
<body class="p-4">

<div class="container-fluid">
    <div class="row g-4">
        <!-- HEADER & HARDWARE INFO -->
        <div class="col-md-12">
            <div class="card-hw p-4 shadow-sm d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="fw-bold m-0"><i class="fas fa-server me-2"></i> Core Infrastructure Monitoring</h3>
                    <p class="m-0 opacity-75 small"><?= $hw['cpu_name'] ?> | <?= $hw['cores'] ?> Cores | Total RAM <?= $hw['ram_total'] ?> GB</p>
                </div>
                <a href="<?= base_url('/') ?>" class="btn btn-outline-light btn-sm rounded-pill px-4">Kembali</a>
            </div>
        </div>

        <!-- CPU & RAM DETAILS -->
        <div class="col-md-3">
            <div class="stat-card p-4 mb-4">
                <h6 class="text-muted fw-bold small"><i class="fas fa-microchip me-2"></i> CPU LOAD</h6>
                <div class="d-flex align-items-end">
                    <h2 class="fw-black m-0" id="cpu-text">0%</h2>
                </div>
                <div class="progress mt-3" style="height: 8px;">
                    <div id="cpu-bar" class="progress-bar bg-accent" style="width: 0%"></div>
                </div>
            </div>

            <div class="stat-card p-4">
                <h6 class="text-muted fw-bold small"><i class="fas fa-memory me-2"></i> RAM DETAIL</h6>
                <h2 class="fw-black m-0 text-primary" id="ram-pct">0%</h2>
                <div class="mt-3 small">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Digunakan:</span> <span class="fw-bold" id="ram-used">0 GB</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Tersedia:</span> <span class="fw-bold text-success" id="ram-free">0 GB</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- GRAPHS -->
        <div class="col-md-6">
            <div class="stat-card p-4 h-100">
                <ul class="nav nav-pills mb-3 small fw-bold" id="pills-tab" role="tablist">
                    <li class="nav-item"><button class="nav-link active py-1" data-bs-toggle="pill" data-bs-target="#tab-cpu">Resources</button></li>
                    <li class="nav-item"><button class="nav-link py-1" data-bs-toggle="pill" data-bs-target="#tab-net">Network Traffic</button></li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="tab-cpu">
                        <canvas id="chartResources"></canvas>
                    </div>
                    <div class="tab-pane fade" id="tab-net">
                        <div class="mb-2">
                            <span class="net-badge bg-primary-subtle text-primary border border-primary"><i class="fas fa-download me-1"></i> IN: <span id="net-rx-text">0</span> KBps</span>
                            <span class="net-badge bg-success-subtle text-success border border-success"><i class="fas fa-upload me-1"></i> OUT: <span id="net-tx-text">0</span> KBps</span>
                        </div>
                        <canvas id="chartNet"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- DATABASE & DISK -->
        <div class="col-md-3">
            <div class="stat-card p-4 mb-4 bg-primary text-white">
                <h6 class="small fw-bold opacity-75">DATABASE SIZE</h6>
                <h3 class="fw-bold m-0"><?= number_format($db_size, 2) ?> MB</h3>
                <i class="fas fa-database opacity-25 fa-2x float-end" style="margin-top: -30px;"></i>
            </div>
            <div class="stat-card p-4 border-start border-4 border-success">
                <h6 class="text-muted fw-bold small">DISK STORAGE</h6>
                <h4 class="fw-bold m-0"><?= $disk_free ?> GB <small class="fw-normal fs-6 text-muted">Free</small></h4>
                <div class="progress mt-2" style="height: 5px;">
                    <div class="progress-bar bg-success" style="width: <?= ($disk_free/$disk_total)*100 ?>%"></div>
                </div>
            </div>
        </div>

        <!-- HEAVY TABLES -->
        <div class="col-md-12">
            <div class="stat-card overflow-hidden">
                <div class="p-3 border-bottom bg-light fw-bold small"><i class="fas fa-table me-2 text-danger"></i> 10 TABEL DATA TERBESAR</div>
                <div class="table-responsive">
                    <table class="table table-sm table-hover m-0 small">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Nama Tabel</th>
                                <th class="text-end">Jumlah Baris</th>
                                <th class="text-end pe-3">Ukuran Data</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($heavy_tabs as $t): ?>
                            <tr>
                                <td class="ps-3 text-danger fw-bold"><code><?= $t['table_name'] ?></code></td>
                                <td class="text-end"><?= number_format($t['table_rows'], 0, ',', '.') ?></td>
                                <td class="text-end pe-3 fw-bold"><?= number_format($t['size_mb'], 2) ?> MB</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Inisialisasi Chart
    const opt = { responsive: true, maintainAspectRatio: false, animation: false, scales: { y: { beginAtZero: true } } };
    
    const ctxRes = document.getElementById('chartResources').getContext('2d');
    const chartRes = new Chart(ctxRes, {
        type: 'line',
        data: { labels: Array(20).fill(''), datasets: [
            { label: 'CPU %', data: Array(20).fill(0), borderColor: '#3b82f6', tension: 0.4 },
            { label: 'RAM %', data: Array(20).fill(0), borderColor: '#1e293b', tension: 0.4 }
        ]}, options: opt
    });

    const ctxNet = document.getElementById('chartNet').getContext('2d');
    const chartNet = new Chart(ctxNet, {
        type: 'line',
        data: { labels: Array(20).fill(''), datasets: [
            { label: 'RX (KBps)', data: Array(20).fill(0), borderColor: '#3b82f6', backgroundColor: 'rgba(59,130,246,0.1)', fill: true },
            { label: 'TX (KBps)', data: Array(20).fill(0), borderColor: '#10b981', backgroundColor: 'rgba(16,185,129,0.1)', fill: true }
        ]}, options: opt
    });

    function updateStats() {
        fetch('<?= base_url('server-monitor/realtime') ?>')
            .then(r => r.json())
            .then(d => {
                document.getElementById('cpu-text').innerText = d.cpu + '%';
                document.getElementById('cpu-bar').style.width = d.cpu + '%';
                document.getElementById('ram-pct').innerText = d.ram_pct + '%';
                document.getElementById('ram-used').innerText = d.ram_used + ' GB';
                document.getElementById('ram-free').innerText = d.ram_free + ' GB';
                document.getElementById('net-rx-text').innerText = d.net_rx;
                document.getElementById('net-tx-text').innerText = d.net_tx;

                // Update Charts
                [chartRes, chartNet].forEach((c, i) => {
                    c.data.datasets[0].data.shift();
                    c.data.datasets[1].data.shift();
                    if(i==0) { 
                        c.data.datasets[0].data.push(d.cpu); 
                        c.data.datasets[1].data.push(d.ram_pct); 
                    } else { 
                        c.data.datasets[0].data.push(d.net_rx); 
                        c.data.datasets[1].data.push(d.net_tx); 
                    }
                    c.update();
                });
            });
    }

    setInterval(updateStats, 3000);
</script>
</body>
</html>