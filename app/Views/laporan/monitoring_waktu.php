<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Waktu Pelayanan - SISKOMDAT</title>
    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .card-time { border-radius: 12px; border: none; margin-bottom: 15px; transition: 0.3s; border-left: 5px solid #0d47a1; }
        .card-time:hover { box-shadow: 0 8px 15px rgba(0,0,0,0.1); transform: translateY(-2px); }
        .time-label { font-size: 0.7rem; color: #6c757d; text-transform: uppercase; font-weight: bold; margin-bottom: 2px; }
        .time-value { font-size: 1.1rem; font-weight: bold; color: #0d47a1; }
        .step-arrow { color: #dee2e6; font-size: 1.2rem; display: flex; align-items: center; justify-content: center; }
        .bg-gradient-primary { background: linear-gradient(135deg, #0d47a1, #42a5f5); color: white; }
        .table-detail th { font-size: 0.75rem; text-transform: uppercase; background-color: #f8f9fa; }
        .badge-time { font-size: 0.85rem; padding: 5px 10px; }
    </style>
</head>
<body>

<div class="container-fluid p-4">
    <!-- Header Section -->
    <div class="row mb-4 align-items-center bg-white p-3 shadow-sm rounded">
        <div class="col-md-7">
            <h3 class="fw-bold text-primary mb-0"><i class="fas fa-clock me-2"></i>Waktu Pelayanan Pasien</h3>
            <p class="text-muted mb-0 small">Rata-rata durasi antar tahapan pelayanan (Satuan Menit)</p>
        </div>
        <div class="col-md-5">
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

    <!-- Main Content Area -->
    <div class="row" id="container-waktu">
        <div class="col-12 text-center py-5">
            <div class="spinner-border text-primary" role="status"></div>
            <p class="mt-2">Menganalisis Waktu Pelayanan...</p>
        </div>
    </div>
</div>

<!-- Modal Detail Pasien -->
<div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="modalDetailLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title" id="titlePoli"><i class="fas fa-users me-2"></i>Detail Pasien</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 table-detail">
                        <thead class="sticky-top">
                            <tr class="text-center">
                                <th width="150">No. Rawat</th>
                                <th>Nama Pasien</th>
                                <th class="bg-light">Reg</th>
                                <th class="bg-light">Perawat</th>
                                <th class="bg-light">Dokter</th>
                                <th class="bg-light">Input Resep</th>
                                <th class="bg-light">Serah Obat</th>
                            </tr>
                        </thead>
                        <tbody id="isiDetail">
                            <!-- Data akan diisi via AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-light p-2">
                <small class="text-muted">Warna merah <span class="text-danger fw-bold">--:--</span> menandakan tahapan belum selesai dilakukan.</small>
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    /**
     * Mengambil data rata-rata per Poliklinik
     */
    function loadData(isFirstLoad = false) {
        const tgl = $('#tgl_filter').val();
        const container = $('#container-waktu');
        
        if (isFirstLoad) {
            container.html('<div class="col-12 text-center py-5"><div class="spinner-border text-primary"></div><p>Sinkronisasi...</p></div>');
        }

        $.post('<?= base_url('monitoring-waktu/get-data') ?>', { tanggal: tgl }, function(data) {
            let html = ''; // Perbaikan: definisikan variabel html di sini
            
            // Perbaikan: Tambahkan pengecekan IF dan loop FOREACH yang sebelumnya hilang
            if (data && data.length > 0) {
                data.forEach(function(row) {
                    html += `
                    <div class="col-12">
                        <div class="card card-time shadow-sm">
                            <div class="card-body py-3">
                                <div class="row align-items-center text-center">
                                    <div class="col-md-3 text-start border-end">
                                        <h6 class="fw-bold text-dark mb-1">${row.nm_poli}</h6>
                                        <button class="btn btn-sm btn-outline-primary py-0 px-2 fw-bold" 
                                                style="font-size:0.7rem;" 
                                                onclick="showDetail('${row.kd_poli}', '${row.nm_poli}')">
                                            <i class="fas fa-search me-1"></i>DETAIL ${row.jumlah_pasien} PASIEN
                                        </button>
                                    </div>
                                    
                                    <div class="col-md-2">
                                        <div class="time-label">Reg ⮕ Perawat</div>
                                        <div class="time-value">${Math.round(row.avg_ke_perawat || 0)} <small class="text-muted small">mnt</small></div>
                                    </div>
                                    <div class="col-md-1 step-arrow d-none d-md-flex"><i class="fas fa-chevron-right"></i></div>
                                    
                                    <div class="col-md-2">
                                        <div class="time-label">Perawat ⮕ Dokter</div>
                                        <div class="time-value">${Math.round(row.avg_ke_dokter || 0)} <small class="text-muted small">mnt</small></div>
                                    </div>
                                    <div class="col-md-1 step-arrow d-none d-md-flex"><i class="fas fa-chevron-right"></i></div>

                                    <div class="col-md-1">
                                        <div class="time-label">Dokter ⮕ Resep</div>
                                        <div class="time-value">${Math.round(row.avg_ke_resep || 0)} <small class="text-muted small">mnt</small></div>
                                    </div>
                                    
                                    <div class="col-md-2 border-start">
                                        <div class="time-label">Proses Farmasi</div>
                                        <div class="time-value text-success">${Math.round(row.avg_obat_selesai || 0)} <small class="text-muted small">mnt</small></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>`;
                }); // Penutup forEach
                container.html(html);
            } else {
                container.html('<div class="col-12 text-center py-5"><div class="alert alert-info d-inline-block">Tidak ada data pelayanan ralan pada tanggal ini.</div></div>');
            }
        });
    }

    /**
     * Menampilkan Modal Detail Pasien per Poli
     */
    function showDetail(kd_poli, nm_poli) {
        const tgl = $('#tgl_filter').val();
        $('#titlePoli').html('<i class="fas fa-clinic-medical me-2"></i>Detail Waktu: ' + nm_poli);
        $('#isiDetail').html('<tr><td colspan="7" class="text-center py-4"><div class="spinner-border spinner-border-sm text-primary"></div> Mengambil data...</td></tr>');
        
        var modalEl = document.getElementById('modalDetail');
        var myModal = bootstrap.Modal.getOrCreateInstance(modalEl);
        myModal.show();

        $.post('<?= base_url('monitoring-waktu/get-detail') ?>', { tanggal: tgl, kd_poli: kd_poli }, function(data) {
            let htmlDetail = '';
            if (data && data.length > 0) {
                data.forEach(function(p) {
                    htmlDetail += `
                    <tr class="text-center small">
                        <td><code>${p.no_rawat}</code></td>
                        <td class="text-start fw-bold">${p.nm_pasien}</td>
                        <td class="bg-light">${p.jam_reg}</td>
                        <td class="bg-light ${!p.jam_perawat ? 'text-danger fw-bold' : ''}">${p.jam_perawat || '--:--'}</td>
                        <td class="bg-light ${!p.jam_dokter ? 'text-danger fw-bold' : ''}">${p.jam_dokter || '--:--'}</td>
                        <td class="bg-light ${!p.jam_resep ? 'text-danger fw-bold' : ''}">${p.jam_resep || '--:--'}</td>
                        <td class="bg-light ${(!p.jam_penyerahan || p.jam_penyerahan == '00:00:00') ? 'text-danger fw-bold' : ''}">
                            ${(p.jam_penyerahan && p.jam_penyerahan != '00:00:00') ? p.jam_penyerahan : '--:--'}
                        </td>
                    </tr>`;
                });
            } else {
                htmlDetail = '<tr><td colspan="7" class="text-center">Tidak ada data detail ditemukan.</td></tr>';
            }
            $('#isiDetail').html(htmlDetail);
        });
    }

    /**
     * Initialization
     */
    $(document).ready(function() {
        loadData(true);
    });
</script>

</body>
</html>