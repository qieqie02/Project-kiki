<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<style>
    .monitor-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 15px;
        padding: 15px;
    }
    
    .status-card {
        background: #fff;
        border-top: 5px solid #ddd; 
        border-radius: 6px;
        padding: 15px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        position: relative;
    }

    .status-card.success { border-top-color: #28a745; background: #f0fff4; } 
    .status-card.warning { border-top-color: #ffc107; background: #fffdf0; } 
    .status-card.danger  { border-top-color: #dc3545; background: #fff5f5; } 

    .card-title { font-weight: bold; color: #333; margin-bottom: 5px; }
    .info-row { font-size: 13px; color: #555; margin-bottom: 3px; }
    .text-msg { font-size: 11px; font-style: italic; color: #777; margin-top: 5px; display: block; }
    
    /* Animasi loading */
    .refresh-loader { animation: spin 1s linear infinite; display: none; }
    @keyframes spin { 100% { transform: rotate(360deg); } }
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mt-3 mx-3">
        <div>
            <h4 class="fw-bold mb-0">Bridging Status Monitor</h4>
            <small class="text-muted">Auto-refresh setiap 60 detik</small>
        </div>
        <div>
            <span id="timer-badge" class="badge bg-secondary me-2">60s</span>
            <button onclick="manualRefresh()" class="btn btn-primary btn-sm">
                <i class="fas fa-sync" id="btn-icon"></i> Refresh Now
            </button>
        </div>
    </div>

    <div id="grid-container" class="monitor-grid">
        </div>
</div>

<script>
    let countdown = 60;
    let refreshInterval;

    document.addEventListener("DOMContentLoaded", function() {
        loadStatus();
        startTimer();
    });

    function startTimer() {
        clearInterval(refreshInterval);
        refreshInterval = setInterval(() => {
            countdown--;
            document.getElementById('timer-badge').innerText = countdown + "s";
            
            if (countdown <= 0) {
                loadStatus();
                countdown = 60;
            }
        }, 1000);
    }

    function manualRefresh() {
        countdown = 60;
        loadStatus();
    }

    function loadStatus() {
        const container = document.getElementById('grid-container');
        const icon = document.getElementById('btn-icon');
        
        container.style.opacity = '0.6';
        icon.classList.add('refresh-loader');
        icon.classList.remove('fa-sync');
        icon.classList.add('fa-spinner');
        icon.style.display = 'inline-block';

        fetch('<?= base_url('bridging-monitor/get-status') ?>')
            .then(response => response.json())
            .then(data => {
                container.innerHTML = '';
                container.style.opacity = '1';
                
                // Stop loading icon
                icon.classList.remove('refresh-loader', 'fa-spinner');
                icon.classList.add('fa-sync');

                data.forEach(item => {
                    let statusColor = 'text-danger';
                    if(item.class === 'success') statusColor = 'text-success';
                    if(item.class === 'warning') statusColor = 'text-warning';

                    const cardHtml = `
                        <div class="status-card ${item.class}">
                            <div class="card-title">${item.label}</div>
                            <div class="info-row">
                                Status: <span class="fw-bold ${statusColor}">${item.status}</span>
                            </div>
                            <div class="info-row">
                                Response: <strong>${item.time} ms</strong>
                            </div>
                             <div class="info-row text-muted">
                                Last Check: ${item.updated}
                            </div>
                            <span class="text-msg border-top pt-2 mt-2">
                                <i class="fas fa-info-circle"></i> Info: ${item.msg}
                            </span>
                        </div>
                    `;
                    container.innerHTML += cardHtml;
                });
            })
            .catch(error => {
                console.error('Error:', error);
                container.innerHTML = `<div class="alert alert-danger">Gagal terhubung ke server lokal. Cek console log.</div>`;
                icon.classList.remove('refresh-loader', 'fa-spinner');
                icon.classList.add('fa-sync');
            });
    }
</script>
<?= $this->endSection(); ?>