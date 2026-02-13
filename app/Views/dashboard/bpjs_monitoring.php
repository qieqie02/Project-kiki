<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<style>
    .monitor-card { background: #1e1e2f; color: #fff; border-radius: 8px; border: 1px solid #333; }
    .latency-val { font-size: 2.5rem; font-weight: bold; }
    .status-dot { height: 15px; width: 15px; background-color: #bbb; border-radius: 50%; display: inline-block; }
    .status-online { background-color: #00e676; box-shadow: 0 0 10px #00e676; }
    .status-slow { background-color: #ffea00; box-shadow: 0 0 10px #ffea00; }
    .status-offline { background-color: #ff1744; box-shadow: 0 0 10px #ff1744; }
    .text-neon { color: #00e676; }
</style>

<div class="container-fluid p-4" style="background: #f4f6f9; min-height: 100vh;">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-dark"><i class="fas fa-network-wired"></i> BPJS Network Monitor</h4>
        <div class="text-muted">Last Update: <span id="last-update" class="fw-bold">-</span></div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="monitor-card p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="m-0"><i class="fas fa-file-medical"></i> VClaim Bridging</h5>
                    <div id="dot-vclaim" class="status-dot"></div>
                </div>
                <div class="d-flex align-items-end gap-2">
                    <span id="lat-vclaim" class="latency-val">0</span>
                    <span class="mb-2">ms</span>
                </div>
                <div class="progress mt-2" style="height: 5px; background: #333;">
                    <div id="bar-vclaim" class="progress-bar bg-success" style="width: 0%"></div>
                </div>
                <small id="stat-vclaim" class="text-muted mt-2 d-block">Waiting for ping...</small>
            </div>
        </div>

        <div class="col-md-6">
            <div class="monitor-card p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="m-0"><i class="fas fa-users"></i> Antrean Online</h5>
                    <div id="dot-antrean" class="status-dot"></div>
                </div>
                <div class="d-flex align-items-end gap-2">
                    <span id="lat-antrean" class="latency-val">0</span>
                    <span class="mb-2">ms</span>
                </div>
                <div class="progress mt-2" style="height: 5px; background: #333;">
                    <div id="bar-antrean" class="progress-bar bg-success" style="width: 0%"></div>
                </div>
                <small id="stat-antrean" class="text-muted mt-2 d-block">Waiting for ping...</small>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h6 class="m-0 fw-bold text-primary">Latency History (Real-time Heartbeat)</h6>
        </div>
        <div class="card-body">
            <canvas id="latencyChart" style="max-height: 350px;"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let latencyChart;

    document.addEventListener("DOMContentLoaded", function() {
        initChart();
        runPing();
        // Ping setiap 10 detik (Jangan terlalu cepat agar tidak dianggap spam oleh BPJS)
        setInterval(runPing, 10000); 
    });

    function initChart() {
        const ctx = document.getElementById('latencyChart').getContext('2d');
        latencyChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: [],
                datasets: [
                    {
                        label: 'VClaim (ms)',
                        borderColor: '#00e676',
                        backgroundColor: 'rgba(0, 230, 118, 0.1)',
                        data: [],
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Antrean (ms)',
                        borderColor: '#2979ff',
                        backgroundColor: 'rgba(41, 121, 255, 0.1)',
                        data: [],
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                animation: false, // Matikan animasi agar update terlihat real-time
                interaction: { mode: 'index', intersect: false },
                scales: {
                    x: { display: true },
                    y: { 
                        display: true, 
                        title: { display: true, text: 'Latency (ms)' },
                        suggestedMax: 2000 
                    }
                }
            }
        });
    }

    function runPing() {
        fetch('<?= base_url('dashboardbpjs/ping_realtime') ?>')
            .then(res => res.json())
            .then(data => {
                updateCard('vclaim', data.vclaim);
                updateCard('antrean', data.antrean);
                document.getElementById('last-update').innerText = data.timestamp;

                // Update Chart
                addDataToChart(data.timestamp, data.vclaim.latency, data.antrean.latency);
            })
            .catch(err => {
                console.error("Ping Failed", err);
                document.getElementById('stat-vclaim').innerText = "Connection Failed / Offline";
                document.getElementById('stat-antrean').innerText = "Connection Failed / Offline";
            });
    }

    function updateCard(type, data) {
        const lat = data.latency;
        const code = data.code;
        const status = data.status;

        // Update Angka
        document.getElementById(`lat-${type}`).innerText = lat;
        document.getElementById(`stat-${type}`).innerText = `HTTP ${code} - ${status}`;

        // Tentukan Warna & Status
        let colorClass = 'bg-success';
        let dotClass = 'status-online';

        if (code != 200 && code != 1) {
            colorClass = 'bg-danger';
            dotClass = 'status-offline';
        } else if (lat > 2000) { // Diatas 2 detik dianggap lambat
            colorClass = 'bg-warning';
            dotClass = 'status-slow';
        }

        // Update UI Visual
        const dot = document.getElementById(`dot-${type}`);
        dot.className = `status-dot ${dotClass}`;

        const bar = document.getElementById(`bar-${type}`);
        bar.className = `progress-bar ${colorClass}`;
        
        // Bar width logic (Max 3000ms = 100%)
        let width = (lat / 3000) * 100;
        if(width > 100) width = 100;
        bar.style.width = width + "%";
    }

    function addDataToChart(label, valV, valA) {
        // Tambah data baru ke kanan
        latencyChart.data.labels.push(label);
        latencyChart.data.datasets[0].data.push(valV);
        latencyChart.data.datasets[1].data.push(valA);

        // Hapus data lama jika lebih dari 20 titik (biar chart jalan terus)
        if (latencyChart.data.labels.length > 20) {
            latencyChart.data.labels.shift();
            latencyChart.data.datasets[0].data.shift();
            latencyChart.data.datasets[1].data.shift();
        }

        latencyChart.update();
    }
</script>
<?= $this->endSection(); ?>