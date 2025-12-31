<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            background-color: #f8f9fa; 
            overflow: hidden; /* Menghilangkan scroll bar manual */
            height: 100vh;
        }
        .header-nav { 
            background: #fff; 
            padding: 15px 30px; 
            border-bottom: 3px solid #0d6efd; 
            position: fixed; top: 0; width: 100%; z-index: 1000;
        }
        /* Container untuk Scroll */
        #scroll-container {
            margin-top: 100px; /* Jarak dari header */
            height: calc(100vh - 120px);
            overflow: hidden;
            position: relative;
        }
        #scroll-content {
            position: absolute;
            width: 100%;
            transition: transform 0.5s ease-out;
        }
        .card-bed {
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            text-align: center;
        }
        .val-kosong { font-size: 2.5rem; font-weight: 800; color: #198754; line-height: 1; }
        .val-full { font-size: 2.5rem; font-weight: 800; color: #dc3545; line-height: 1; }
        .room-name { font-weight: 700; color: #333; font-size: 1.1rem; }
        .summary-pill { font-weight: 800; font-size: 1.2rem; margin-left: 20px; }
    </style>
</head>
<body>

<div class="header-nav d-flex justify-content-between align-items-center shadow-sm">
    <h3 class="m-0 fw-bold text-primary"><i class="fas fa-bed"></i> KETERSEDIAAN TEMPAT TIDUR RSUD Dr. ADJIDARMO</h3>
    <div class="d-flex align-items-center">
        <span class="summary-pill text-dark">TOTAL BED: <?= $summary['total']; ?></span>
        <span class="summary-pill text-danger">PASIEN: <?= $summary['pasien']; ?></span>
        <span class="summary-pill text-muted small ms-4">Update: <?= date('H:i'); ?></span>
    </div>
</div>

<div id="scroll-container">
    <div id="scroll-content" class="container-fluid">
        <div class="row px-3">
        <?php foreach ($rekap as $row): ?>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                <div class="card-bed shadow-sm border-0">
                    <small class="text-uppercase fw-bold text-muted" style="font-size: 0.7rem;"><?= $row['kelas']; ?></small>
                    <div class="room-name text-uppercase mb-2 text-primary"><?= $row['nama_bangsal']; ?></div>
                    
                    <div class="py-2">
                        <?php if($row['tampil_tersedia'] <= 0): ?>
                            <div class="val-full text-danger" style="font-size: 2.2rem; font-weight: 800;">PENUH</div>
                            <small class="fw-bold text-muted">TERISI PENUH</small>
                        <?php else: ?>
                            <div class="val-kosong text-success" style="font-size: 2.8rem; font-weight: 800; line-height: 1;">
                                <?= $row['tampil_tersedia']; ?>
                            </div>
                            <small class="fw-bold text-muted">TERSEDIA</small>
                        <?php endif; ?>
                    </div>

                    <div class="mt-3 border-top pt-2 d-flex justify-content-between small fw-bold text-secondary">
                        <span>Pasien: <?= $row['tampil_pasien']; ?></span>
                        <span>Kapasitas: <?= $row['total_kapasitas']; ?></span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
<script>
    const content = document.getElementById('scroll-content');
    const container = document.getElementById('scroll-container');
    let scrollPos = 0;
    let direction = 1; // 1 untuk turun, -1 untuk naik

    function autoScroll() {
        const contentHeight = content.offsetHeight;
        const containerHeight = container.offsetHeight;

        // Hanya scroll jika konten lebih panjang dari layar
        if (contentHeight > containerHeight) {
            scrollPos += direction * 1; // Kecepatan scroll (1 pixel)

            if (scrollPos >= (contentHeight - containerHeight + 50)) {
                // Tunggu sebentar di bawah sebelum naik lagi
                direction = 0;
                setTimeout(() => { 
                    direction = -1; // Mulai naik kembali
                }, 3000); 
            } else if (scrollPos <= 0) {
                // Tunggu sebentar di atas sebelum turun lagi
                direction = 0;
                setTimeout(() => { 
                    direction = 1; // Mulai turun kembali
                }, 3000);
            }

            content.style.transform = `translateY(-${scrollPos}px)`;
        }
    }

    // Jalankan auto scroll setiap 50ms
    setInterval(autoScroll, 50);

    // Refresh data dari server setiap 5 menit
    setTimeout(function() {
        location.reload();
    }, 60000);
</script>

</body>
</html>