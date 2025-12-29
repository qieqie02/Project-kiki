<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<style>
    /* Styling Dot Indikator */
    .dot {
        height: 24px; width: 24px;
        background-color: #e9ecef; /* Abu-abu default */
        border-radius: 50%;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 11px; font-weight: bold; color: #6c757d;
        margin: 0 2px; border: 1px solid #ced4da;
    }
    .dot.exist { background-color: #198754; color: white; border-color: #146c43; } /* Hijau */
    .dot.missing { background-color: #dc3545; color: white; border-color: #b02a37; } /* Merah */
    
    /* Styling Baris Tabel */
    tr.is-checked { background-color: #ffffff; }
    tr.is-incomplete { background-color: #fff3cd !important; } /* Kuning: Perlu Perhatian */
    tr.is-complete { background-color: #d1e7dd !important; } /* Hijau Muda: Aman */
    
    /* Sticky Header */
    .table-responsive { max-height: 65vh; overflow-y: auto; border: 1px solid #ddd; }
    thead tr th { position: sticky; top: 0; background-color: #212529; color: white; z-index: 10; }
</style>

<div class="card shadow mb-4">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-tools me-2"></i> Monitoring & Perbaikan Task ID (Bolong)</h5>
        <small class="bg-white text-primary px-2 py-1 rounded fw-bold">Live Check</small>
    </div>
    <div class="card-body">
        
        <!-- BAGIAN 1: INPUT TANGGAL & LOAD DATA -->
        <div class="row g-2 mb-3 align-items-end border-bottom pb-3">
            <div class="col-md-3">
                <label class="fw-bold small">Tanggal Pelayanan</label>
                <input type="date" id="tgl_filter" class="form-control" value="<?= $tgl_awal ?>">
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100 fw-bold shadow-sm" onclick="loadData()">
                    <i class="fas fa-download me-1"></i> 1. Muat Data
                </button>
            </div>
             <div class="col-md-7">
                <div class="alert alert-secondary py-1 px-3 mb-0 small">
                    <i class="fas fa-info-circle me-1"></i> 
                    <b>Alur:</b> Muat Data &rarr; Cek Otomatis &rarr; Filter "Hanya yang Bolong" &rarr; Klik Fix.
                </div>
            </div>
        </div>

        <!-- BAGIAN 2: PANEL FILTER & AKSI (MUNCUL SETELAH LOAD DATA) -->
        <div id="panelFilter" style="display:none;">
            <div class="row g-2 mb-2 bg-light p-2 rounded border mx-0">
                <!-- PENCARIAN -->
                <div class="col-md-3">
                    <label class="small fw-bold">Cari (Nama / No. Booking)</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" id="searchInput" class="form-control" placeholder="Ketik nama pasien..." autocomplete="off">
                    </div>
                </div>

                <!-- FILTER STATUS -->
                <div class="col-md-3">
                    <label class="small fw-bold">Filter Status Cek</label>
                    <select id="statusFilter" class="form-select form-select-sm">
                        <option value="all">Semua Data</option>
                        <option value="unchecked">Belum Dicek</option>
                        <option value="checked">Sudah Dicek (All)</option>
                        <option value="incomplete" class="fw-bold text-danger">⚠️ Bermasalah (Bolong)</option>
                        <option value="complete" class="fw-bold text-success">✅ Lengkap (Aman)</option>
                    </select>
                </div>

                <!-- FILTER SPESIFIK -->
                <div class="col-md-3">
                    <label class="small fw-bold">Filter Task Hilang</label>
                    <select id="taskFilter" class="form-select form-select-sm">
                        <option value="all">Semua Kondisi</option>
                        <option value="missing_3">Hilang Task 3 (Admisi)</option>
                        <option value="missing_4">Hilang Task 4 (Layan Poli)</option>
                        <option value="missing_5">Hilang Task 5 (Layan Poli)</option>
                        <option value="missing_6">Hilang Task 6 (Farmasi)</option>
                        <option value="missing_7">Hilang Task 7 (Pulang)</option>
                    </select>
                </div>

                <!-- TOMBOL CEK BATCH -->
                <div class="col-md-3 d-flex align-items-end">
                    <button class="btn btn-danger btn-sm w-100 fw-bold shadow-sm" onclick="autoCheck()">
                        <i class="fas fa-sync me-1"></i> 2. Cek Otomatis (Batch)
                    </button>
                </div>
            </div>

            <!-- COUNTER INFO -->
            <div class="d-flex justify-content-between align-items-center mb-2 px-1">
                <span class="small fw-bold text-muted">
                    Total Tampil: <span id="cnt_visible" class="text-dark">0</span> 
                    (<span class="text-danger">Merah: <span id="cnt_red">0</span></span>, 
                    <span class="text-success">Hijau: <span id="cnt_green">0</span></span>)
                </span>
                <span class="badge bg-secondary" id="loading_indicator" style="display:none;">Sedang memproses...</span>
            </div>
        </div>

        <!-- TABEL DATA -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle table-sm" id="tableMonitor">
                <thead class="text-center">
                    <tr>
                        <th width="4%">No</th>
                        <th width="12%">Kode Booking</th>
                        <th>Identitas Pasien</th>
                        <th width="22%">Status Task (3-4-5-6-7)</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td colspan="5" class="text-center py-5 text-muted">Silahkan klik tombol <b>Muat Data</b> terlebih dahulu.</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- JAVASCRIPT LOGIC -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // Event Listener untuk Pencarian & Filter (Realtime)
        $('#searchInput').on('keyup search input', function() { runFilter(); });
        $('#statusFilter, #taskFilter').on('change', function() { runFilter(); });
    });

    // --- 1. LOAD DATA DARI DATABASE LOKAL ---
    function loadData() {
        let tgl = $('#tgl_filter').val();
        
        // Reset UI
        $('#tableMonitor tbody').html('<tr><td colspan="5" class="text-center py-5"><div class="spinner-border text-primary"></div><br>Sedang mengambil data registrasi...</td></tr>');
        $('#panelFilter').hide(); 

        $.post('<?= base_url("laporan/get_monitor_data") ?>', { tanggal: tgl }, function(data) {
            let html = '';
            
            if(data.length === 0) {
                html = '<tr><td colspan="5" class="text-center py-4 text-danger fw-bold">Tidak ada data pasien dengan status "Sudah" pada tanggal ini.</td></tr>';
            } else {
                $.each(data, function(i, v) {
                    // Sanitasi Data untuk Pencarian & Atribut HTML
                    // Kita gabungkan booking dan nama jadi satu string lowercase
                    let searchStr = (v.kodebooking + " " + v.nm_pasien).toLowerCase();
                    let safeName = v.nm_pasien.replace(/"/g, "&quot;"); 

                    // Render Baris
                    // Class 'status-unchecked' menandakan belum dicek ke BPJS
                    html += `<tr class="data-row status-unchecked" 
                                id="row_${v.kodebooking}" 
                                data-search="${searchStr}" 
                                data-status="unchecked"
                                data-m3="0" data-m4="0" data-m5="0" data-m6="0" data-m7="0">
                                
                        <td class="text-center">${i+1}</td>
                        <td class="fw-bold text-primary text-center select-all">${v.kodebooking}</td>
                        <td>
                            <div class="fw-bold text-dark">${safeName}</div>
                            <div class="small text-muted" style="font-size:11px;">${v.nm_poli} <i class="fas fa-caret-right mx-1"></i> ${v.nm_dokter}</div>
                        </td>
                        <td class="text-center">
                            <div id="ind_${v.kodebooking}" class="d-flex justify-content-center mb-1">
                                <span class="dot" id="d3_${v.kodebooking}">3</span>
                                <span class="dot" id="d4_${v.kodebooking}">4</span>
                                <span class="dot" id="d5_${v.kodebooking}">5</span>
                                <span class="dot" id="d6_${v.kodebooking}">6</span>
                                <span class="dot" id="d7_${v.kodebooking}">7</span>
                            </div>
                            <div id="txt_${v.kodebooking}" class="small text-muted fst-italic" style="font-size:10px;">Belum dicek</div>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-primary btn-action" onclick="cekBPJS('${v.kodebooking}')" title="Cek Status BPJS">
                                <i class="fas fa-sync-alt"></i> Cek
                            </button>
                            <button class="btn btn-sm btn-warning fw-bold text-dark btn-fix ms-1" id="btnFix_${v.kodebooking}" onclick="perbaiki('${v.kodebooking}')" style="display:none;" title="Perbaiki Otomatis">
                                <i class="fas fa-wrench"></i> Fix
                            </button>
                        </td>
                    </tr>`;
                });
                
                $('#panelFilter').slideDown(); // Tampilkan Filter
            }
            $('#tableMonitor tbody').html(html);
            
            // Inisialisasi Filter & Counter
            runFilter(); 
        });
    }

    // --- 2. CEK STATUS KE BPJS (SINGLE) ---
    function cekBPJS(kode, isAuto = false) {
        return new Promise((resolve) => {
            // UI Loading state
            $(`#ind_${kode} .dot`).css('opacity', '0.4');
            if(!isAuto) $(`#txt_${kode}`).text('Checking...');
            
            $.post('<?= base_url("laporan/cek_status_task_lengkap") ?>', { kodebooking: kode }, function(res) {
                // Restore UI
                $(`#ind_${kode} .dot`).css('opacity', '1');
                
                let row = $(`#row_${kode}`);
                let exist_count = 0;
                
                // Reset Class Baris
                row.removeClass('status-unchecked is-complete is-incomplete');
                
                // Loop Cek Task 3 s/d 7
                [3, 4, 5, 6, 7].forEach(function(id) {
                    let dot = $(`#d${id}_${kode}`);
                    dot.removeClass('exist missing');
                    
                    if (res[id].status == 1) {
                        // ADA (Hijau)
                        dot.addClass('exist').attr('title', 'Waktu: ' + res[id].waktu);
                        row.attr(`data-m${id}`, "0"); // Set data attribute missing = 0
                        exist_count++;
                    } else {
                        // HILANG (Merah)
                        dot.addClass('missing').attr('title', 'Task Hilang');
                        row.attr(`data-m${id}`, "1"); // Set data attribute missing = 1
                    }
                });

                // Tentukan Status Akhir Baris (Lengkap / Bolong)
                if (exist_count < 5) {
                    // Bermasalah
                    $(`#btnFix_${kode}`).show();
                    $(`#txt_${kode}`).html('<span class="text-danger fw-bold">Bermasalah!</span>');
                    
                    row.addClass('is-incomplete'); // Warna Kuning
                    row.attr('data-status', 'incomplete'); // Update Data Attribute
                } else {
                    // Sempurna
                    $(`#btnFix_${kode}`).hide();
                    $(`#txt_${kode}`).html('<span class="text-success fw-bold"><i class="fas fa-check-circle"></i> Lengkap</span>');
                    
                    row.addClass('is-complete'); // Warna Hijau Muda
                    row.attr('data-status', 'complete'); // Update Data Attribute
                }
                
                // Refresh Filter jika manual click (agar counter update)
                if(!isAuto) runFilter();
                
                resolve(true); // Selesai Promise
            });
        });
    }

    // --- 3. FILTERING LOGIC (DIPERBAIKI) ---
    function runFilter() {
        let keyword = $('#searchInput').val().toLowerCase().trim();
        let status  = $('#statusFilter').val();
        let task    = $('#taskFilter').val();

        let visible = 0;
        let red     = 0;
        let green   = 0;

        // Loop semua baris data
        $('.data-row').each(function() {
            let row = $(this);
            
            // Ambil data langsung dari atribut HTML (Source of Truth)
            let rowSearch   = row.attr('data-search'); // String gabungan nama+booking
            let rowStatus   = row.attr('data-status'); // unchecked, incomplete, complete
            
            let show = true;

            // 1. FILTER KEYWORD
            if (keyword !== "" && !rowSearch.includes(keyword)) {
                show = false;
            }

            // 2. FILTER STATUS
            if (show) {
                if (status === 'unchecked' && rowStatus !== 'unchecked') show = false;
                if (status === 'checked' && rowStatus === 'unchecked') show = false;
                if (status === 'incomplete' && rowStatus !== 'incomplete') show = false;
                if (status === 'complete' && rowStatus !== 'complete') show = false;
            }

            // 3. FILTER SPESIFIK TASK (Hanya berlaku jika status != unchecked)
            if (show && task !== 'all' && rowStatus !== 'unchecked') {
                let tid = task.split('_')[1]; // Ambil angka task (3,4,5..)
                // Cek atribut data-mX. Jika "1" berarti missing.
                if (row.attr(`data-m${tid}`) !== "1") show = false;
            }

            // EKSEKUSI
            if (show) {
                row.show();
                visible++;
                if(rowStatus === 'incomplete') red++;
                if(rowStatus === 'complete') green++;
            } else {
                row.hide();
            }
        });

        // Update Counter
        $('#cnt_visible').text(visible);
        $('#cnt_red').text(red);
        $('#cnt_green').text(green);
    }

    // --- 4. CEK OTOMATIS (BATCH) ---
    var isRunning = false;
    async function autoCheck() {
        if(isRunning) return;
        
        // Ambil baris yang TAMPIL dan BELUM DICEK
        let rows = $('.data-row.status-unchecked:visible'); 
        
        if(rows.length === 0) {
            alert("Tidak ada data 'Belum Dicek' yang sedang tampil. Silahkan reset filter.");
            return;
        }

        if(!confirm(`Akan mengecek ${rows.length} data ke BPJS. Proses ini membutuhkan waktu beberapa saat. Lanjutkan?`)) return;

        isRunning = true;
        $('#loading_indicator').show();
        
        // Proses Loop Sequential (Satu per satu)
        for (let i = 0; i < rows.length; i++) {
            let row = rows[i];
            let kode = $(row).attr('id').replace('row_', ''); 
            
            // Scroll otomatis agar user tau progress
            row.scrollIntoView({behavior: "smooth", block: "center"});
            
            // Tunggu sampai request selesai baru lanjut ke baris berikutnya
            await cekBPJS(kode, true); 
        }
        
        isRunning = false;
        $('#loading_indicator').hide();
        
        // Auto filter ke yang bermasalah agar user mudah memperbaiki
        $('#statusFilter').val('incomplete').trigger('change');
        alert("Pengecekan Selesai! Filter otomatis diatur ke 'Bermasalah'.");
    }

    // --- 5. FUNGSI PERBAIKI (SMART FILL) ---
    function perbaiki(kode) {
        let tgl = $('#tgl_filter').val();
        if(!confirm('Jalankan Smart Fill (Isi Task Bolong) untuk booking ini?')) return;

        let btn = $(`#btnFix_${kode}`);
        let icon = btn.html(); // Simpan icon lama
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

        $.post('<?= base_url("laporan/paksa_selesai_ajax") ?>', { kodebooking: kode, tanggal: tgl }, function(res) {
            if(res.status == 'success') {
                // Cek ulang otomatis agar visual jadi hijau
                cekBPJS(kode).then(() => {
                   // alert(res.message); // Optional alert
                }); 
            } else {
                alert('Gagal: ' + res.message);
                btn.prop('disabled', false).html(icon);
            }
        });
    }
</script>

<?= $this->endSection() ?>