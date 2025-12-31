<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Poli</title>
    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .card-poli { border-radius: 15px; border: none; transition: 0.3s; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .card-poli:hover { transform: translateY(-5px); box-shadow: 0 8px 15px rgba(0,0,0,0.1); }
        .progress { height: 10px; border-radius: 5px; background-color: #e9ecef; }
        .bg-gradient-primary { background: linear-gradient(135deg, #0d47a1, #42a5f5); color: white; }
    </style>
</head>
<body>

<div class="container-fluid p-4">
    <!-- Header -->
    <div class="row mb-4 align-items-center bg-white p-3 shadow-sm rounded">
        <div class="col-md-6">
            <h3 class="fw-bold text-primary mb-0"><i class="fas fa-desktop me-2"></i>Monitoring Antrean Poli</h3>
            <p class="text-muted mb-0">Data Registrasi & SOAP Dokter Hari Ini (NIP DR)</p>
        </div>
        <div class="col-md-6">
            <div class="d-flex gap-2 justify-content-md-end">
                <input type="date" id="tgl_filter" class="form-control w-auto" value="<?= date('Y-m-d') ?>">
                <button type="button" class="btn btn-primary" onclick="loadData()">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
                <a href="<?= base_url('login') ?>" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- Statistik Ringkas -->
    <div id="summary-stats" class="row mb-4"></div>

    <!-- Kontainer Data Poli -->
    <div class="row" id="container-monitoring">
        <div class="col-12 text-center py-5">
            <div class="spinner-border text-primary" role="status"></div>
            <p class="mt-2">Memuat Data...</p>
        </div>
    </div>
</div>

<!-- JS: Load jQuery dahulu, baru script buatan sendiri -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    function loadData(isFirstLoad = false) {
        const tgl = $('#tgl_filter').val();
        const container = $('#container-monitoring');
        
        // Hanya tampilkan spinner saat pertama kali buka halaman
        if (isFirstLoad) {
            container.html('<div class="col-12 text-center py-5"><div class="spinner-border text-primary"></div><p>Sinkronisasi Awal...</p></div>');
        }

        $.ajax({
            url: '<?= base_url('monitoring-poli/get-data') ?>',
            type: 'POST',
            data: { tanggal: tgl },
            dataType: 'json',
            success: function(data) {
                let html = '';
                let totalRS = 0;
                let sudahRS = 0;

                if (data.length > 0) {
                    data.forEach(function(row) {
                        let total = parseInt(row.total_reg) || 0;
                        let sudah = parseInt(row.sudah_periksa) || 0;
                        let belum = parseInt(row.belum_periksa) || 0;
                        let persen = total > 0 ? Math.round((sudah / total) * 100) : 0;
                        
                        totalRS += total;
                        sudahRS += sudah;

                        html += `
                        <div class="col-xl-3 col-md-4 col-sm-6 mb-4">
                            <div class="card card-poli h-100 shadow-sm border-0">
                                <div class="card-body">
                                    <h6 class="fw-bold text-dark mb-3 text-truncate" title="${row.nm_poli}">
                                        <i class="fas fa-clinic-medical text-primary me-2"></i>${row.nm_poli}
                                    </h6>
                                    <div class="d-flex justify-content-between mb-1">
                                        <small class="text-muted">Total Daftar</small>
                                        <span class="fw-bold">${total}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-1">
                                        <small class="text-muted">Selesai</small>
                                        <span class="fw-bold text-success">${sudah}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <small class="text-muted">Sisa</small>
                                        <span class="fw-bold text-danger">${belum}</span>
                                    </div>
                                    <div class="progress mb-2" style="height: 8px;">
                                        <div class="progress-bar bg-success" style="width: ${persen}%"></div>
                                    </div>
                                    <div class="text-center small text-muted">${persen}% Progres</div>
                                </div>
                            </div>
                        </div>`;
                    });

                    // GANTI ISI CONTAINER TANPA MENGHAPUS TERLEBIH DAHULU (Silent Update)
                    container.html(html);
                    
                    // Update Summary Total
                    $('#summary-stats').html(`
                        <div class="col-md-6 mb-2">
                            <div class="card bg-primary text-white border-0 shadow-sm">
                                <div class="card-body text-center p-2">
                                    <h5 class="mb-0 small text-uppercase">Total Pasien RS</h5>
                                    <h3 class="mb-0 fw-bold">${totalRS}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-2">
                            <div class="card bg-success text-white border-0 shadow-sm">
                                <div class="card-body text-center p-2">
                                    <h5 class="mb-0 small text-uppercase">Total Selesai Periksa</h5>
                                    <h3 class="mb-0 fw-bold">${sudahRS}</h3>
                                </div>
                            </div>
                        </div>
                    `);
                } else {
                    container.html('<div class="col-12 text-center py-5"><div class="alert alert-info">Tidak ada data untuk tanggal ini.</div></div>');
                    $('#summary-stats').empty();
                }
            },
            error: function(xhr) {
                console.log(xhr.responseText);
            }
        });
    }

    $(document).ready(function() {
        // Load pertama kali dengan spinner
        loadData(true);

        // Sinkronisasi di belakang layar setiap 60 detik (1 menit)
        setInterval(function() {
            console.log("Sinkronisasi otomatis dijalankan...");
            loadData(false); 
        }, 60000); 
    });
</script>

</body>
</html>