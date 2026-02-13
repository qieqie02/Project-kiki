<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    /* --- STYLE UNTUK LAYAR HP/PC --- */
    .card-time { border: 1px solid #ddd; border-left: 5px solid #0d47a1; margin-bottom: 8px; background: #fff; border-radius: 8px; }
    .card-body { padding: 10px 15px !important; }
    .time-label { font-size: 0.65rem; color: #6c757d; text-transform: uppercase; font-weight: bold; }
    .time-value { font-size: 1.1rem; font-weight: bold; color: #0d47a1; }
    .unit-name { font-size: 0.9rem; font-weight: 700; color: #333; }

    /* --- STYLE KHUSUS CETAK (PRINT) - PERBAIKAN TOTAL --- */
    @media print {
        /* 1. Paksa semua container untuk memiliki tinggi otomatis (TIDAK BOLEH 100% / 100VH) */
        html, body, 
        #main-wrapper, 
        .content-body, 
        .container-fluid, 
        #container-waktu {
            height: auto !important;
            min-height: auto !important;
            overflow: visible !important;
            display: block !important;
            position: relative !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        /* 2. Sembunyikan Sidebar, Topbar, dan Tombol Filter */
        #sidebar, 
        .topbar, 
        .header, 
        .nav-header, 
        .btn-filter-group, 
        .btn-detail, 
        footer,
        .modal-backdrop,
        .modal { 
            display: none !important; 
        }

        /* 3. Pengaturan Kertas F4 */
        @page {
            size: 215mm 330mm; /* F4 / Folio */
            margin: 15mm 10mm;
        }

        /* 4. Tampilan Judul Laporan */
        .print-header { 
            display: block !important; 
            text-align: center; 
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }

        /* 5. Tampilan Baris Klinik */
        .card-time { 
            display: block !important;
            width: 100% !important;
            border: 1px solid #333 !important; 
            margin-bottom: 8px !important; 
            break-inside: avoid !important; /* Mencegah terpotong di tengah halaman */
            page-break-inside: avoid !important;
            box-shadow: none !important;
        }

        /* Paksa Kolom Bootstrap tetap Horizontal saat Print */
        .row { 
            display: flex !important; 
            flex-direction: row !important; 
            flex-wrap: nowrap !important; 
            margin: 0 !important;
            width: 100% !important;
        }
        
        .col-md-3 { width: 30% !important; flex: 0 0 30% !important; }
        .col-md-2 { width: 16% !important; flex: 0 0 16% !important; }
        .col-md-1 { width: 5% !important; flex: 0 0 5% !important; }
        
        .border-end, .border-start { border-color: #666 !important; }
        .time-value { font-size: 1rem !important; color: #000 !important; }
        .unit-name { font-size: 0.9rem !important; }
        .text-success { color: #000 !important; font-weight: bold !important; }
    }

    /* Sembunyikan Header Cetak di Layar Biasa */
    .print-header { display: none; }
</style>

<div class="container-fluid">
    <!-- Header khusus cetak (hanya muncul saat print) -->
    <div class="print-header">
        <h4 class="mb-0">LAPORAN MONITORING WAKTU PELAYANAN PASIEN</h4>
        <h5 class="mb-0" id="print-periode">Periode: -</h5>
        <small>Dicetak pada: <?= date('d/m/Y H:i') ?></small>
    </div>

    <!-- Filter Group (Hanya muncul di layar) -->
    <div class="row mb-3 align-items-center bg-white p-3 shadow-sm rounded btn-filter-group">
        <div class="col-md-4">
            <h4 class="fw-bold text-primary mb-0"><i class="fas fa-history me-2"></i>Waktu Pelayanan</h4>
        </div>
        <div class="col-md-8 text-end">
            <div class="d-inline-flex gap-2">
                <div class="input-group input-group-sm">
                    <span class="input-group-text">Dari</span>
                    <input type="date" id="tgl_awal" class="form-control" value="<?= date('Y-m-d') ?>">
                    <span class="input-group-text">Sampai</span>
                    <input type="date" id="tgl_akhir" class="form-control" value="<?= date('Y-m-d') ?>">
                </div>
                <button class="btn btn-sm btn-primary px-3" onclick="loadData()">
                    <i class="fas fa-sync-alt me-1"></i> Filter
                </button>
                <button class="btn btn-sm btn-success px-3" onclick="window.print()">
                    <i class="fas fa-print me-1"></i> Cetak F4
                </button>
            </div>
        </div>
    </div>

    <!-- Area Data Pasien -->
    <div id="container-waktu" class="row">
        <div class="col-12 text-center p-5">
            <div class="spinner-border text-primary"></div>
            <p class="mt-2">Mengambil data pelayanan...</p>
        </div>
    </div>
</div>

<!-- Modal Detail (Tetap ada namun otomatis tersembunyi saat print) -->
<div class="modal fade" id="modalDetail" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white py-2">
                <h6 class="modal-title" id="titlePoli">Detail Waktu</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <table class="table table-sm table-bordered mb-0" style="font-size: 0.75rem;">
                    <thead class="bg-light text-center">
                        <tr>
                            <th>No.Rawat</th>
                            <th>Nama Pasien</th>
                            <th>Reg</th>
                            <th>Prwt</th>
                            <th>Dktr</th>
                            <th>Validasi</th>
                            <th>Selesai</th>
                        </tr>
                    </thead>
                    <tbody id="isiDetail"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    /**
     * Mengambil data rata-rata per Poliklinik
     */
    function loadData() {
        const tgl1 = $('#tgl_awal').val();
        const tgl2 = $('#tgl_akhir').val();
        
        $('#print-periode').text(`Periode: ${tgl1} s/d ${tgl2}`);
        $('#container-waktu').html('<div class="col-12 text-center p-5"><div class="spinner-border text-primary"></div></div>');

        $.post('<?= base_url('monitoring-waktu/get-data') ?>', { 
            tgl_awal: tgl1, 
            tgl_akhir: tgl2 
        }, function(data) {
            let html = '';
            if (data && data.length > 0) {
                data.forEach(function(row) {
                    html += `
                    <div class="col-12">
                        <div class="card card-time">
                            <div class="card-body">
                                <div class="row align-items-center text-center">
                                    <div class="col-md-3 text-start border-end">
                                        <div class="unit-name">${row.nm_poli}</div>
                                        <div style="font-size:0.75rem;" class="text-muted">
                                            ${row.jumlah_pasien} Pasien 
                                            <button class="btn btn-link btn-sm p-0 btn-detail text-decoration-none" onclick="showDetail('${row.kd_poli}', '${row.nm_poli}')">
                                                <i class="fas fa-search small"></i> Detail
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="time-label">Reg ⮕ Prwt</div>
                                        <div class="time-value">${Math.round(row.avg_ke_perawat || 0)} <small class="fw-normal" style="font-size:0.6rem">mnt</small></div>
                                    </div>
                                    <div class="col-md-1 d-none d-md-block text-muted opacity-50"><i class="fas fa-chevron-right"></i></div>
                                    <div class="col-md-2">
                                        <div class="time-label">Prwt ⮕ Dktr</div>
                                        <div class="time-value">${Math.round(row.avg_ke_dokter || 0)} <small class="fw-normal" style="font-size:0.6rem">mnt</small></div>
                                    </div>
                                    <div class="col-md-1 d-none d-md-block text-muted opacity-50"><i class="fas fa-chevron-right"></i></div>
                                    <div class="col-md-1">
                                        <div class="time-label">Dktr ⮕ Validasi</div>
                                        <div class="time-value">${Math.round(row.avg_ke_validasi || 0)} <small class="fw-normal" style="font-size:0.6rem">mnt</small></div>
                                    </div>
                                    <div class="col-md-2 border-start">
                                        <div class="time-label">Proses Obat</div>
                                        <div class="time-value text-success">${Math.round(row.avg_obat_selesai || 0)} <small class="fw-normal" style="font-size:0.6rem">mnt</small></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>`;
                });
                $('#container-waktu').html(html);
            } else {
                $('#container-waktu').html('<div class="col-12 text-center p-5"><div class="alert alert-warning">Tidak ada data pelayanan pada rentang tanggal ini.</div></div>');
            }
        });
    }

    /**
     * Menampilkan Modal Detail Pasien
     */
    function showDetail(kd_poli, nm_poli) {
        const t1 = $('#tgl_awal').val();
        const t2 = $('#tgl_akhir').val();
        $('#titlePoli').text('Detail: ' + nm_poli);
        $('#isiDetail').html('<tr><td colspan="7" class="text-center py-3"><div class="spinner-border spinner-border-sm text-primary"></div> Memuat...</td></tr>');
        
        var modalDetail = new bootstrap.Modal(document.getElementById('modalDetail'));
        modalDetail.show();

        $.post('<?= base_url('monitoring-waktu/get-detail') ?>', { 
            tgl_awal: t1, 
            tgl_akhir: t2, 
            kd_poli: kd_poli 
        }, function(data) {
            let hDetail = '';
            if(data && data.length > 0) {
                data.forEach(p => {
                    hDetail += `
                    <tr class="text-center">
                        <td><code>${p.no_rawat}</code></td>
                        <td class="text-start">${p.nm_pasien}</td>
                        <td>${p.jam_reg ? p.jam_reg.substring(0,5) : '-'}</td>
                        <td>${p.jam_perawat ? p.jam_perawat.substring(0,5) : '-'}</td>
                        <td>${p.jam_dokter ? p.jam_dokter.substring(0,5) : '-'}</td>
                        <td>${p.jam_resep ? p.jam_resep.substring(0,5) : '-'}</td>
                        <td>${p.jam_penyerahan ? p.jam_penyerahan.substring(0,5) : '-'}</td>
                    </tr>`;
                });
            } else {
                hDetail = '<tr><td colspan="7" class="text-center">Data tidak ditemukan.</td></tr>';
            }
            $('#isiDetail').html(hDetail);
        });
    }

    // Inisialisasi data saat halaman pertama kali dibuka
    $(document).ready(function() {
        loadData();
    });
</script>
<?= $this->endSection() ?>