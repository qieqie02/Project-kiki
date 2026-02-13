<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Antrian BPJS - Fullscreen</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700;900&family=Montserrat:wght@600;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-blue: #00529b;
            --secondary-blue: #003366;
            --accent-yellow: #ffcc00;
            --bg-dark: #001529;
            --header-height: 80px;
            --footer-height: 60px;
        }

        body, html {
            margin: 0;
            padding: 0;
            height: 100vh;
            width: 100vw;
            background-color: var(--bg-dark);
            color: white;
            font-family: 'Montserrat', sans-serif;
            overflow: hidden; /* Mencegah scroll */
        }

        /* Layout Container */
        .app-wrapper {
            display: flex;
            flex-direction: column;
            height: 100vh;
        }

        /* Header */
        .header-panel {
            height: var(--header-height);
            background: linear-gradient(90deg, var(--secondary-blue), var(--primary-blue));
            border-bottom: 4px solid var(--accent-yellow);
            display: flex;
            align-items: center;
            padding: 0 30px;
            flex-shrink: 0;
        }

        /* Main Content Area */
        .content-area {
            display: flex;
            flex: 1; /* Mengambil sisa ruang antara header dan footer */
            padding: 15px;
            gap: 15px;
            overflow: hidden;
        }

        /* Kolom Kiri: Video */
        .video-column {
            flex: 1.2; /* Lebih lebar */
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .video-box {
            flex: 1;
            background: #000;
            border-radius: 15px;
            overflow: hidden;
            border: 2px solid rgba(255,255,255,0.1);
        }

        /* Kolom Tengah: Panggilan Utama */
        .main-column {
            flex: 1.3;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .main-card {
            flex: 1;
            background: #fff;
            color: var(--secondary-blue);
            border-radius: 20px;
            border-top: 10px solid var(--accent-yellow);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            text-align: center;
        }

        .label-loket {
            background: var(--primary-blue);
            color: white;
            padding: 5px 40px;
            border-radius: 50px;
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .no-loket {
            font-family: 'Orbitron', sans-serif;
            font-size: 6rem;
            line-height: 1;
            font-weight: 900;
            color: var(--primary-blue);
        }

        .no-antrian-utama {
            font-family: 'Orbitron', sans-serif;
            font-size: 13rem; /* Sangat Besar */
            line-height: 0.9;
            font-weight: 900;
            margin: 10px 0;
            color: var(--secondary-blue);
            text-shadow: 4px 4px 0px #eee;
        }

        /* Kolom Kanan: Riwayat */
        .history-column {
            flex: 0.8;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .history-item {
            background: rgba(255, 255, 255, 0.08);
            border-left: 5px solid var(--accent-yellow);
            border-radius: 10px;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex: 1; /* Membuat item riwayat membagi rata tinggi kolom */
        }

        .hist-label { font-size: 1.2rem; color: #ccc; font-weight: bold; }
        .hist-no { font-family: 'Orbitron', sans-serif; font-size: 2.2rem; color: var(--accent-yellow); }

        /* Footer */
        .footer-panel {
            height: var(--footer-height);
            background: var(--accent-yellow);
            color: var(--secondary-blue);
            display: flex;
            align-items: center;
            font-size: 1.8rem;
            font-weight: 800;
            flex-shrink: 0;
        }

        .clock-box {
            font-family: 'Orbitron', sans-serif;
            font-size: 2.5rem;
            color: var(--accent-yellow);
        }

        /* Info Sisa & Tanggal */
        .info-row {
            display: flex;
            gap: 15px;
            height: 100px;
        }
        .info-box {
            flex: 1;
            border-radius: 15px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="app-wrapper">
    <!-- HEADER -->
    <div class="header-panel">
        <div class="flex-grow-1">
            <h1 class="m-0 fw-bold" style="letter-spacing: 2px;">ANTRIAN RSUD Dr. ADJIDARMO KAB. LEBAK</h1>
        </div>
        <div class="clock-box" id="clock">00:00:00</div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="content-area">
        
        <!-- 1. VIDEO (KIRI) -->
        <div class="video-column">
            <div class="video-box">
                <!-- Video YouTube Live -->
                <iframe width="100%" height="100%" 
                    src="https://www.youtube.com/embed/AUE5iHINUIw?autoplay=1&mute=1&loop=1&playlist=AUE5iHINUIw" 
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen>
                </iframe>
            </div>
            <div class="bg-primary p-3 rounded-4 text-center">
                <h4 class="m-0">PENGUMUMAN</h4>
                <small>Silahkan Untuk Melihat Jam Praktek Dokter Pada Display Jadwal Dokter</small>
            </div>
        </div>

        <!-- 2. ANTRIAN UTAMA (TENGAH) -->
        <div class="main-column">
            <div class="main-card">
                <div class="label-loket">LOKET</div>
                <div class="no-loket" id="main-loket">-</div>
                <div class="w-75"><hr></div>
                <div class="h3 fw-bold text-uppercase m-0">Nomor Antrian</div>
                <div class="no-antrian-utama" id="main-no">---</div>
                <div class="h3 text-secondary fw-bold">SILAHKAN MENUJU LOKET</div>
            </div>
            
            <div class="info-row">
                <div class="info-box bg-success">
                    <small>SISA ANTRIAN</small>
                    <h2 class="fw-bold m-0" id="sisa-antrian">0</h2>
                </div>
                <div class="info-box bg-danger">
                    <small>TANGGAL</small>
                    <h3 class="fw-bold m-0"><?= date('d/m/Y') ?></h3>
                </div>
            </div>
        </div>

        <!-- 3. RIWAYAT (KANAN) -->
        <div class="history-column">
            <div class="text-center py-2 bg-secondary rounded-top">
                <h5 class="m-0 text-uppercase">Riwayat Panggilan</h5>
            </div>
            <div id="container-riwayat" class="d-flex flex-column gap-2 h-100">
                <!-- Data 8 baris via AJAX -->
            </div>
        </div>

    </div>

    <!-- FOOTER -->
    <div class="footer-panel">
        <marquee scrollamount="10">
            Selamat Datang di RSUD Dr. Adjidarmo Kabupaten Lebak. Gunakan Masker dan Jaga Jarak Aman. | Pendaftaran Poliklinik Dapat Melalui Aplikasi Mobile JKN BPJS dan WhatsApp Dengan Nomor 0811 1844 661  | Pastikan Nomor Antrian Anda Sesuai.
        </marquee>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function updateClock() {
        const now = new Date();
        document.getElementById('clock').textContent = now.getHours().toString().padStart(2, '0') + ":" + 
            now.getMinutes().toString().padStart(2, '0') + ":" + 
            now.getSeconds().toString().padStart(2, '0');
    }
    setInterval(updateClock, 1000);

    function loadDataAntrian() {
        $.ajax({
            url: "<?= base_url('antrian/ambilDataJson') ?>",
            type: "GET",
            dataType: "json",
            success: function(response) {
                let riwayatHtml = "";
                
                if (response.terbaru.length > 0) {
                    response.terbaru.forEach((item, index) => {
                        if (index === 0) {
                            $('#main-loket').text(item.loket);
                            $('#main-no').text(item.noantrian);
                        } else {
                            riwayatHtml += `
                                <div class="history-item">
                                    <div class="hist-label">LOKET ${item.loket}</div>
                                    <div class="hist-no">${item.noantrian}</div>
                                </div>
                            `;
                        }
                    });
                }
                $('#container-riwayat').html(riwayatHtml);
                $('#sisa-antrian').text(response.sisa);
            }
        });
    }

    $(document).ready(function() {
        loadDataAntrian();
        setInterval(loadDataAntrian, 5000);
    });
</script>
</body>
</html>