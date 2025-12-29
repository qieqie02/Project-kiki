<!doctype html>
<html lang="id">
<head>
    <title><?= $title; ?></title>
    <link rel="icon" href="<?= base_url('assets/img/rs.png') ?>" type="image/x-icon">
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    
    <!-- CDN Libraries -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    
    <style type="text/css">
        html, body {
            height: 100%; margin: 0; padding: 0;
            font-family: 'Roboto', sans-serif;
            overflow: hidden; 
        }
        
        /* === BACKGROUND IMAGE === */
        body {
            background-image: url('<?= base_url('assets/img/bg-rs.jpg') ?>');
            background-position: center center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-size: cover;
        }

        /* Overlay tipis agar gambar gedung tetap terlihat jelas tapi tidak mengganggu teks */
        .bg-overlay {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            /* Putih Transparan 60% (Lebih bening dari sebelumnya) */
            background-color: rgba(255, 255, 255, 0.60); 
            z-index: -1;
        }
        
        /* Navbar Semi Transparan */
        nav {
            background: rgba(13, 71, 161, 0.85); /* Biru Transparan */
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            height: 70px; line-height: 70px;
            backdrop-filter: blur(5px); /* Efek kaca buram */
        }
        
        .header-title { font-size: 1.8rem; font-weight: 500; display: flex; align-items: center; }
        .header-title i { margin-right: 15px; font-size: 2.5rem; }
        .header-info { display: flex; align-items: center; height: 100%; font-size: 1.1rem; margin-right: 20px; }
        .header-info span { margin: 0 15px 0 5px; font-weight: 400; }

        main {
            padding: 15px;
            height: calc(100% - 70px); 
            display: flex; flex-direction: column;
        }

        .row-full { margin-bottom: 0; height: 100%; display: flex; width: 100%; }
        .col-full { height: 100%; display: flex; flex-direction: column; padding: 0 10px !important; }

        /* === KARTU ANTRIAN TRANSPARAN === */
        .custom-card {
            display: flex; flex-direction: column;
            height: 100%;
            /* Putih Transparan 75% - Gambar gedung akan terlihat samar di belakang tabel */
            background: rgba(255, 255, 255, 0.75); 
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.4);
            backdrop-filter: blur(3px); /* Efek blur di belakang kartu */
        }

        .card-header-blue {
            /* Gradient Biru Semi Transparan */
            background: linear-gradient(45deg, rgba(21, 101, 192, 0.9), rgba(66, 165, 245, 0.9));
            color: white; padding: 15px; text-align: center;
            font-weight: 500; font-size: 1.4rem; letter-spacing: 1px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            z-index: 10;
        }

        .scrollable-content {
            flex: 1; height: 100%; overflow-y: hidden; position: relative; padding-bottom: 20px;
        }

        /* === TABEL TRANSPARAN === */
        .data-table { width: 100%; border-collapse: collapse; }
        
        .data-table th { 
            position: sticky; top: 0; 
            /* Header Tabel Biru Muda Transparan */
            background-color: rgba(227, 242, 253, 0.9); 
            color: #0d47a1; font-weight: 700; z-index: 5; 
            padding: 15px 10px; border-bottom: 2px solid rgba(144, 202, 249, 0.5);
        }
        
        .data-table td { 
            padding: 12px 10px; font-size: 1.1rem; 
            border-bottom: 1px solid rgba(0,0,0,0.05); /* Garis pemisah tipis */
            color: #212121; /* Warna teks hitam pekat agar tetap terbaca */
            text-shadow: 0px 0px 1px rgba(255,255,255,0.5); /* Shadow putih agar teks kontras */
        }

        /* Baris selang-seling (Zebra) dibuat sangat transparan */
        .data-table tr:nth-child(even) { background-color: rgba(255, 255, 255, 0.3); }
        .data-table tr:nth-child(odd) { background-color: rgba(255, 255, 255, 0.1); }
        
        .msg-empty { display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; }
        .msg-error { text-align: center; padding: 20px; color: #d32f2f; font-weight: bold; background: rgba(255,255,255,0.8); }
    </style>
</head>
<body>
    <div class="bg-overlay"></div>

    <header>
        <nav>
            <div class="nav-wrapper">
                <div class="left" style="padding-left: 20px;">
                    <span class="header-title">
                        <i class="material-icons">local_pharmacy</i> ANTRIAN FARMASI RSUD Dr. ADJIDARMO KABUPATEN LEBAK
                    </span>
                </div>
                <div class="right hide-on-med-and-down header-info">
                    <i class="material-icons">event</i>
                    <span>
                        <?php 
                            $a_hari=["Minggu","Senin","Selasa","Rabu","Kamis","Jumat","Sabtu"];
                            $hari=$a_hari[date("w")];
                            $tanggal=date("j");
                            $a_bulan=["","Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember"];
                            $bulan=$a_bulan[date("n")];
                            $tahun=date("Y");
                            echo "$hari, $tanggal $bulan $tahun";
                        ?>
                    </span>
                    <i class="material-icons">access_time</i>  
                    <span id="jam" style="font-weight: bold; font-family: monospace; font-size: 1.3rem;">00:00:00</span>
                </div>
            </div>
        </nav>
    </header>
    
    <main>
        <div class="row row-full">
            <div class="col s12 m6 col-full">
                <div class="custom-card">
                    <div class="card-header-blue">RESEP NON RACIKAN</div>
                    <div id="data-nonracikan" class="scrollable-content">
                        <div class="msg-empty">Memuat data...</div>
                    </div>
                </div>
            </div>
            
            <div class="col s12 m6 col-full">
                <div class="custom-card">
                    <div class="card-header-blue">RESEP RACIKAN</div>
                    <div id="data-racikan" class="scrollable-content">
                        <div class="msg-empty">Memuat data...</div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <!-- Load Library -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>

    <script type="text/javascript">
       // === 1. JAM DIGITAL ===
       function jam() {
            var e = document.getElementById('jam'), d = new Date(), h, m, s;
            h = set(d.getHours()); m = set(d.getMinutes()); s = set(d.getSeconds());
            e.innerHTML = h +':'+ m +':'+ s;
            setTimeout(jam, 1000);
       }
       function set(e) { return e < 10 ? '0'+ e : e; }
       
       // === 2. FUNGSI LOGIKA PER KOLOM (INDEPENDENT) ===
       // Fungsi ini menangani satu kolom secara mandiri dari Awal sampai Akhir lalu Ulangi
       function processColumn(elementId, url) {
            var $el = $(elementId);
            
            // A. Load Data
            $.ajax({
                url: url,
                success: function(html) {
                    $el.html(html);

                    // Beri jeda 0.5 detik agar browser selesai menggambar tabel
                    setTimeout(function() {
                        handleScroll($el, elementId, url);
                    }, 500); 
                },
                error: function() {
                    // Jika error, coba lagi dalam 5 detik
                    $el.html('<div class="msg-error">Gagal memuat data.</div>');
                    setTimeout(function() { processColumn(elementId, url); }, 5000);
                }
            });
       }

       // === 3. FUNGSI SCROLL ===
       function handleScroll($el, elementId, url) {
            // Stop animasi lama jika ada
            $el.stop(true, true);
            $el.scrollTop(0); // Reset ke atas

            var scrollHeight = $el.get(0).scrollHeight; // Tinggi total konten
            var clientHeight = $el.get(0).clientHeight; // Tinggi kotak terlihat

            // Cek apakah perlu scroll?
            if (scrollHeight > clientHeight) {
                // -- KASUS: DATA BANYAK (PERLU SCROLL) --
                var scrollDistance = scrollHeight - clientHeight;
                var scrollSpeed = 40; // Pixel per detik
                var durationDown = (scrollDistance / scrollSpeed) * 1000;
                var pauseBottom = 3000; // Jeda di bawah
                var durationUp = 1000;  // Kecepatan naik kembali

                // 1. Animasi Turun
                $el.animate({ scrollTop: scrollDistance }, durationDown, 'linear', function() {
                    // 2. Diam di Bawah
                    setTimeout(function() {
                        // 3. Animasi Naik
                        $el.animate({ scrollTop: 0 }, durationUp, 'swing', function() {
                            // 4. SELESAI -> ULANGI LOAD DATA
                            processColumn(elementId, url);
                        });
                    }, pauseBottom);
                });

            } else {
                // -- KASUS: DATA SEDIKIT (TIDAK PERLU SCROLL) --
                // Diam selama 10 detik, lalu refresh data
                setTimeout(function() {
                    processColumn(elementId, url);
                }, 10000); 
            }
       }

       // === 4. JALANKAN SAAT LOAD ===
       $(document).ready(function(){
            jam();

            // Jalankan Kolom KIRI (Non-Racikan)
            processColumn('#data-nonracikan', "<?= site_url('antrian-farmasi/get-non-racikan') ?>");

            // Jalankan Kolom KANAN (Racikan) - Secara Terpisah
            // Beri jeda sedikit (500ms) agar request server tidak bentrok persis
            setTimeout(function(){
                processColumn('#data-racikan', "<?= site_url('antrian-farmasi/get-racikan') ?>");
            }, 500);
       });
    </script>
</body>
</html>