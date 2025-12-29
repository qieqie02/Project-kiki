<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sinkronisasi Aplicare BPJS</title>
    <!-- Load Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Load Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    
    <style>
        .log-area {
            background-color: #1e1e1e;
            color: #00ff00;
            font-family: 'Consolas', 'Courier New', monospace;
            height: 350px;
            overflow-y: scroll;
            padding: 15px;
            border-radius: 5px;
            font-size: 13px;
            border: 1px solid #444;
        }
        .status-box {
            font-weight: bold;
            font-size: 1.1em;
        }
    </style>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-hospital"></i> Bridge Aplicare BPJS (V3.0)</h5>
            <small>Siskomdat Module</small>
        </div>
        <div class="card-body">
            
            <!-- Tombol Kontrol -->
            <div class="row mb-3 align-items-center">
                <div class="col-md-8">
                    <span id="lblStatus" class="status-box text-secondary">Status: Siap (Idle)</span>
                </div>
                <div class="col-md-4 text-end">
                    <button id="btnMulai" class="btn btn-success fw-bold" type="button">
                        <i class="bi bi-play-circle-fill"></i> MULAI KIRIM
                    </button>
                    <a href="<?= base_url() ?>" class="btn btn-outline-secondary">Keluar</a>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="progress mb-3" style="height: 25px;">
                <div id="progressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-info" 
                     role="progressbar" style="width: 0%; color:black; font-weight:bold;">
                    0%
                </div>
            </div>

            <!-- Log Area -->
            <label class="form-label fw-bold">Log Aktivitas (Realtime):</label>
            <div class="log-area" id="logArea">
                <div>[System] Halaman dimuat. Menunggu perintah...</div>
            </div>

        </div>
        <div class="card-footer text-muted small">
            Pastikan IP Server terdaftar di BPJS (untuk Mode Production) atau gunakan VPN/Network yang sesuai.
        </div>
    </div>
</div>

<!-- SCRIPT LOGIC -->
<script>
    // Definisikan URL dasar controller
    const BASE_URL = "<?= base_url('aplicare') ?>";
    
    let isRunning = false;

    // Event Listener untuk Tombol Mulai
    document.addEventListener('DOMContentLoaded', function() {
        const btn = document.getElementById('btnMulai');
        if(btn) {
            btn.addEventListener('click', startSync);
        } else {
            console.error("Tombol btnMulai tidak ditemukan!");
        }
    });

    // Fungsi Menulis Log
    function logActivity(message, type = 'normal') {
        const now = new Date();
        const timeString = now.toLocaleTimeString('en-US', { hour12: false });
        const logArea = document.getElementById('logArea');
        
        const div = document.createElement('div');
        div.innerHTML = `<span class="text-secondary">[${timeString}]</span> ${message}`;
        
        if(type === 'error') div.style.color = '#ff4444'; // Merah
        if(type === 'success') div.style.color = '#00ff00'; // Hijau

        logArea.appendChild(div);
        logArea.scrollTop = logArea.scrollHeight;
    }

    async function startSync() {
        if (isRunning) return;
        
        console.log("Tombol diklik, memulai proses..."); // Debug Console
        
        isRunning = true;
        const btn = document.getElementById('btnMulai');
        const lbl = document.getElementById('lblStatus');
        const pBar = document.getElementById('progressBar');

        // Reset UI
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Sedang Proses...';
        lbl.innerText = "Status: Mengambil Data Kamar...";
        lbl.className = "status-box text-primary";
        pBar.style.width = "0%";
        pBar.className = "progress-bar progress-bar-striped progress-bar-animated bg-info";
        
        logActivity("=== MEMULAI PROSES SINKRONISASI ===");
        logActivity("Menghubungi server untuk mengambil daftar kamar...", 'normal');

        try {
            // 1. Fetch Daftar Kamar
            const urlList = `${BASE_URL}/get_kamar_list`;
            console.log("Request ke: " + urlList);

            const response = await fetch(urlList);
            
            if (!response.ok) {
                throw new Error(`HTTP Error! Status: ${response.status}`);
            }

            const rooms = await response.json();
            console.log("Data kamar diterima:", rooms);

            if (!rooms || rooms.length === 0) {
                logActivity("PERINGATAN: Data kamar kosong atau tidak ditemukan.", 'error');
                alert("Tidak ada data kamar yang ditemukan di database.");
                resetUI();
                return;
            }

            logActivity(`Ditemukan ${rooms.length} kamar. Mulai mengirim data ke BPJS...`);
            
            // 2. Loop Kirim Data
            const total = rooms.length;
            let successCount = 0;
            let failCount = 0;

            for (let i = 0; i < total; i++) {
                const room = rooms[i];
                
                // Update Progress UI
                const percent = Math.round(((i + 1) / total) * 100);
                pBar.style.width = `${percent}%`;
                pBar.innerText = `${percent}%`;
                lbl.innerText = `Mengirim: ${room.nm_bangsal} (${i + 1}/${total})`;

                try {
                    const formData = new FormData();
                    for (const key in room) {
                        formData.append(key, room[key]);
                    }

                    // Request Kirim per Kamar
                    const resSync = await fetch(`${BASE_URL}/sync_single_room`, {
                        method: 'POST',
                        body: formData
                    });
                    
                    // Cek jika server error (500)
                    if (!resSync.ok) {
                        const textErr = await resSync.text();
                        throw new Error(`Server Error (${resSync.status}): ${textErr.substring(0, 50)}...`);
                    }

                    const result = await resSync.json();

                    // Tangkap pesan
                    let msg = result.bpjs_msg;
                    if(!msg || msg === 'undefined') msg = "No response message";

                    if (result.status === 'success') {
                        logActivity(`[OK] ${room.nm_bangsal}: ${msg} (${result.data_sent})`, 'success');
                        successCount++;
                    } else {
                        logActivity(`[GAGAL] ${room.nm_bangsal}: (Code ${result.code}) - ${msg}`, 'error');
                        failCount++;
                    }

                } catch (err) {
                    console.error(err);
                    logActivity(`[ERROR SYSTEM] ${room.nm_bangsal}: ${err.message}`, 'error');
                    failCount++;
                }

                // Delay sedikit agar tidak spamming (opsional)
                await new Promise(r => setTimeout(r, 100)); 
            }

            // Selesai
            logActivity(`=== SELESAI ===`);
            logActivity(`Sukses: ${successCount}, Gagal: ${failCount}`);
            
            lbl.innerText = "Status: Selesai";
            lbl.className = "status-box text-success";
            pBar.className = "progress-bar bg-success";
            pBar.innerText = "Selesai 100%";

        } catch (error) {
            console.error("Fatal Error:", error);
            logActivity("FATAL ERROR: " + error.message, 'error');
            alert("Terjadi kesalahan sistem: " + error.message);
            
            lbl.innerText = "Status: Terhenti (Error)";
            lbl.className = "status-box text-danger";
            pBar.className = "progress-bar bg-danger";
        } finally {
            resetUI();
        }
    }

    function resetUI() {
        isRunning = false;
        const btn = document.getElementById('btnMulai');
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-play-circle-fill"></i> Mulai Kirim Lagi';
    }
</script>

</body>
</html>