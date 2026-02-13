<!doctype html>
<html lang="id">
<head>
    <title><?= $title; ?></title>
    <link rel="icon" href="<?= base_url('assets/img/rs.png') ?>" type="image/x-icon">
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;800&family=Orbitron:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    
    <style type="text/css">
        :root {
            --primary-dark: #0f172a;
            --accent-blue: #2563eb;
            --accent-teal: #0d9488;
            --glass-bg: rgba(255, 255, 255, 0.88);
            --glass-border: rgba(255, 255, 255, 0.5);
        }

        html, body {
            height: 100%; margin: 0; padding: 0;
            font-family: 'Montserrat', sans-serif;
            overflow: hidden; /* Mencegah scrollbar muncul di layar utama */
            color: #1e293b;
        }
        
        body {
            background-image: url('<?= base_url('assets/img/bg-rs.jpg') ?>');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .bg-overlay {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.8) 0%, rgba(59, 130, 246, 0.4) 100%);
            z-index: -1;
        }
        
        /* Modern Header */
        header {
            background: var(--primary-dark);
            height: 90px;
            display: flex;
            align-items: center;
            padding: 0 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.4);
            border-bottom: 4px solid var(--accent-blue);
        }

        .header-content { display: flex; justify-content: space-between; width: 100%; align-items: center; }
        .brand { display: flex; align-items: center; color: white; }
        .brand i { font-size: 3.5rem; margin-right: 15px; color: #22d3ee; }
        .brand .main-title { font-size: 1.8rem; font-weight: 800; letter-spacing: 1px; display: block; text-transform: uppercase; }
        .brand .sub-title { font-size: 0.9rem; color: #94a3b8; font-weight: 400; }
        .header-clock { text-align: right; color: white; }
        #jam { font-family: 'Orbitron', sans-serif; font-size: 2.5rem; color: #22d3ee; display: block; line-height: 1; }
        #tanggal { font-size: 1rem; color: #cbd5e1; font-weight: 500; }

        /* Layout Main */
        main {
            padding: 15px 20px;
            height: calc(100% - 90px - 45px); /* Potong Header & Footer */
            display: flex;
        }

        .row-full { margin: 0; width: 100%; height: 100%; display: flex; gap: 20px; }
        
        /* Glassmorphism Card Container */
        .queue-container {
            flex: 1;
            background: var(--glass-bg);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }

        .container-header {
            padding: 15px; text-align: center; color: white; font-weight: 800;
            font-size: 1.5rem; text-transform: uppercase; letter-spacing: 2px;
        }
        .container-header.non-racikan { background: linear-gradient(90deg, #1e40af, #3b82f6); }
        .container-header.racikan { background: linear-gradient(90deg, #0f766e, #14b8a6); }

        /* === PERBAIKAN TABEL AGAR TIDAK TERPOTONG === */
        table.table-layout {
            width: 100% !important;
            table-layout: fixed; /* KUNCI: Kolom tidak akan meluas keluar container */
            border-collapse: collapse;
        }

        .table-fixed-header { background: rgba(255,255,255,0.95); border-bottom: 2px solid #cbd5e1; }
        .table-fixed-header th {
            padding: 12px 8px; text-transform: uppercase; font-size: 0.85rem; color: #475569; text-align: center;
        }

        .scrollable-content { flex: 1; overflow-y: hidden; padding: 0 10px; }

        /* Modern Row Styling */
        table.modern-table { border-collapse: separate; border-spacing: 0 10px; width: 100%; }
        table.modern-table tr { background: white; box-shadow: 0 3px 5px rgba(0,0,0,0.05); }
        table.modern-table td { 
            padding: 10px 5px; text-align: center; border: none; vertical-align: middle; 
            overflow: hidden; text-overflow: ellipsis; white-space: nowrap; /* Cegah teks panjang merusak tabel */
        }
        table.modern-table td:first-child { border-radius: 12px 0 0 12px; }
        table.modern-table td:last-child { border-radius: 0 12px 12px 0; }

        /* Queue Number & Status Styling */
        .queue-number {
            font-family: 'Orbitron', sans-serif; font-weight: 700; font-size: 1.1rem;
            color: var(--accent-blue); background: #f1f5f9; padding: 6px 10px; border-radius: 8px;
        }

        .status-badge {
            padding: 10px 5px; border-radius: 10px; font-size: 1.1rem; font-weight: 800;
            display: flex; align-items: center; justify-content: center; color: white;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.2); width: 100%;
        }
        .status-proses { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); animation: pulse-orange 2s infinite; }
        .status-siap { background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: 1px solid #fff; animation: glow-green 1.5s infinite alternate; }

        @keyframes pulse-orange { 0% { opacity: 0.9; transform: scale(0.97); } 50% { opacity: 1; transform: scale(1); } 100% { opacity: 0.9; transform: scale(0.97); } }
        @keyframes glow-green { from { box-shadow: 0 0 5px #10b981; transform: scale(1); } to { box-shadow: 0 0 15px #10b981; transform: scale(1.03); } }

        /* Running Text Footer */
        footer { height: 45px; background: var(--primary-dark); color: white; display: flex; align-items: center; overflow: hidden; border-top: 2px solid #334155; }
        .marquee { white-space: nowrap; animation: marquee 60s linear infinite; font-size: 1.1rem; }
        @keyframes marquee { 0% { transform: translateX(100%); } 100% { transform: translateX(-100%); } }

        .msg-empty { height: 100%; display: flex; align-items: center; justify-content: center; color: #94a3b8; font-style: italic; }
    </style>
</head>
<body>
    <div class="bg-overlay"></div>

    <header>
        <div class="header-content">
            <div class="brand">
                <i class="material-icons">local_pharmacy</i>
                <div class="title-text">
                    <span class="main-title">RSUD Dr. ADJIDARMO</span>
                    <span class="sub-title">Sistem Informasi Antrian Farmasi Digital</span>
                </div>
            </div>
            <div class="header-clock">
                <span id="jam">00:00:00</span>
                <span id="tanggal">
                    <?php 
                        $a_hari = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
                        $a_bulan = ["", "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
                        echo $a_hari[date("w")].", ".date("j")." ".$a_bulan[date("n")]." ".date("Y");
                    ?>
                </span>
            </div>
        </div>
    </header>
    
    <main>
        <div class="row-full">
            <!-- Kolom Non Racikan -->
            <div class="queue-container">
                <div class="container-header non-racikan">RESEP NON RACIKAN</div>
                <table class="table-layout table-fixed-header">
                    <thead>
                        <tr>
                            <th width="18%">No. RM</th>
                            <th width="57%">Nama Pasien & Dokter</th>
                            <th width="25%">Status</th>
                        </tr>
                    </thead>
                </table>
                <div id="data-nonracikan" class="scrollable-content">
                    <div class="msg-empty">Memuat data...</div>
                </div>
            </div>
            
            <!-- Kolom Racikan -->
            <div class="queue-container racikan">
                <div class="container-header racikan">RESEP RACIKAN</div>
                <table class="table-layout table-fixed-header">
                    <thead>
                        <tr>
                            <th width="18%">No. RM</th>
                            <th width="57%">Nama Pasien & Dokter</th>
                            <th width="25%">Status</th>
                        </tr>
                    </thead>
                </table>
                <div id="data-racikan" class="scrollable-content">
                    <div class="msg-empty">Memuat data...</div>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <div class="marquee">
            • Utamakan budaya antri demi kenyamanan bersama • Periksalah kembali nama dan dosis obat Anda sebelum meninggalkan loket Farmasi • RSUD Dr. Adjidarmo melayani dengan sepenuh hati • Tetap patuhi protokol kesehatan di lingkungan rumah sakit •
        </div>
    </footer>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type="text/javascript">
       function updateClock() {
            var d = new Date(), h, m, s;
            h = set(d.getHours()); m = set(d.getMinutes()); s = set(d.getSeconds());
            document.getElementById('jam').innerHTML = h +':'+ m +':'+ s;
            setTimeout(updateClock, 1000);
       }
       function set(e) { return e < 10 ? '0'+ e : e; }
       
       function loadData(elementId, url) {
            var $el = $(elementId);
            $.ajax({
                url: url,
                cache: false,
                success: function(html) {
                    $el.html(html);
                    // Tambahkan class agar mengikuti layout fixed
                    $el.find('table').addClass('table-layout modern-table');
                    
                    setTimeout(function() {
                        handleScroll($el, elementId, url);
                    }, 1000); 
                },
                error: function() {
                    $el.html('<div class="msg-empty">Koneksi Terputus...</div>');
                    setTimeout(function() { loadData(elementId, url); }, 5000);
                }
            });
       }

       function handleScroll($el, elementId, url) {
            $el.stop(true, true);
            $el.scrollTop(0);
            var scrollHeight = $el.get(0).scrollHeight;
            var clientHeight = $el.get(0).clientHeight;

            if (scrollHeight > clientHeight) {
                var scrollDistance = scrollHeight - clientHeight;
                var durationDown = (scrollDistance / 30) * 1000; 

                $el.animate({ scrollTop: scrollDistance }, durationDown, 'linear', function() {
                    setTimeout(function() {
                        $el.animate({ scrollTop: 0 }, 1500, 'swing', function() {
                            loadData(elementId, url);
                        });
                    }, 4000); 
                });
            } else {
                setTimeout(function() { loadData(elementId, url); }, 10000); 
            }
       }

       $(document).ready(function(){
            updateClock();
            loadData('#data-nonracikan', "<?= site_url('antrian-farmasi/get-non-racikan') ?>");
            setTimeout(function(){
                loadData('#data-racikan', "<?= site_url('antrian-farmasi/get-racikan') ?>");
            }, 1500);
       });
    </script>
</body>
</html>