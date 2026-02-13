<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<style>
    /* Styling Statistik Asli */
    .stat-box { border-left: 5px solid; background: #fff; padding: 12px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); margin-bottom: 10px; transition: transform 0.2s; }
    .stat-box:hover { transform: translateY(-3px); }
    .stat-label { font-size: 0.8em; font-weight: bold; color: #666; text-transform: uppercase; display: block; margin-bottom: 5px; }
    .stat-value { font-size: 1.4em; font-weight: 800; color: #333; }
    
    /* Warna Indikator Asli */
    .c-blue { border-color: #0d6efd; }
    .c-orange { border-color: #fd7e14; }
    .c-green { border-color: #198754; }
    .c-olive { border-color: #808000; }
    .c-mjkn { border-color: #006400; }
    .c-teal { border-color: #20c997; }
    .c-purple { border-color: #6f42c1; }

    /* Gaya Baru Visualisasi Task 3-7 */
    .task-container { display: flex; gap: 8px; justify-content: center; align-items: flex-start; }
    .task-item { display: flex; flex-direction: column; align-items: center; min-width: 42px; }
    .task-dot { 
        width: 14px; height: 14px; border-radius: 50%; 
        background-color: #dee2e6; border: 1px solid #adb5bd; 
        position: relative; margin-bottom: 2px;
    }
    .task-dot.active { 
        background-color: #198754; border-color: #146c43; 
        box-shadow: 0 0 4px rgba(25, 135, 84, 0.5); 
    }
    .task-time { font-size: 9px; font-weight: bold; color: #6c757d; line-height: 1; margin-top: 2px; }
    .task-dot.active + .task-time { color: #198754; }
    .task-label-num { font-size: 8px; color: #999; margin-bottom: 2px; font-weight: bold; }

    /* Link Kode Booking */
    .booking-link { cursor: pointer; color: #0d6efd; text-decoration: none; font-weight: bold; }
    .booking-link:hover { text-decoration: underline; color: #004085; }

    /* CONSOLE LOG STYLE */
    .console-log {
        background-color: #1e1e1e; color: #00ff00;
        font-family: 'Courier New', Courier, monospace; font-size: 0.85rem;
        padding: 10px; border-radius: 5px; height: 300px;
        overflow-y: auto; border: 1px solid #444; text-align: left;
    }
    .console-line { margin-bottom: 4px; border-bottom: 1px solid #333; padding-bottom: 2px; }
    .console-time { color: #888; margin-right: 8px; font-size: 0.8rem; }
    .console-error { color: #ff4444; }
    .console-success { color: #00ff00; font-weight: bold; }
</style>

<div class="card shadow mb-4">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-calendar-check me-2"></i> Monitoring Antrean & Alur Task ID (3-7)</h5>
        <div>
            <span id="counter_select" class="badge bg-warning text-dark me-2" style="display:none">0 Dipilih</span>
            <small class="bg-white text-success px-2 py-1 rounded fw-bold">Live Bridging API</small>
        </div>
    </div>
    <div class="card-body">
        <!-- PANEL KONTROL AUTO-PILOT (BARU) -->
<div class="row g-2 mb-4">
    <div class="col-md-8">
        <div class="card border-primary shadow-sm">
            <div class="card-header bg-primary text-white py-1 d-flex justify-content-between align-items-center">
                <small class="fw-bold"><i class="fas fa-robot me-1"></i> Live Auto-Pilot Activity (Today)</small>
                <span class="badge bg-light text-primary" id="last_cron_check">Terakhir dicek: -</span>
            </div>
            <div class="card-body p-2">
                <div id="cron_live_feed" style="height: 60px; overflow-y: auto; font-size: 0.75rem;" class="text-muted">
                    Menunggu aktivitas...
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-dark shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-around p-2 text-center">
                <div>
                    <div class="small fw-bold text-success">AUTO SUCCESS</div>
                    <div class="h4 mb-0 fw-bold" id="cron_stat_success">0</div>
                </div>
                <div class="vr"></div>
                <div>
                    <div class="small fw-bold text-danger">AUTO ERROR</div>
                    <div class="h4 mb-0 fw-bold" id="cron_stat_error">0</div>
                </div>
                <div class="vr"></div>
                <a href="<?= base_url('laporan/view_logs') ?>" class="btn btn-sm btn-outline-dark fw-bold">
                    <i class="fas fa-external-link-alt"></i><br>FULL LOG
                </a>
            </div>
        </div>
    </div>
</div>

        <!-- FILTER DATA -->
        <div class="row g-2 mb-4 p-3 bg-light border rounded align-items-end">
            <div class="col-md-2">
                <label class="small fw-bold mb-1">Dari Tanggal</label>
                <input type="date" id="tgl_awal" class="form-control" value="<?= date('Y-m-d') ?>">
            </div>
            <div class="col-md-2">
                <label class="small fw-bold mb-1">Sampai Tanggal</label>
                <input type="date" id="tgl_akhir" class="form-control" value="<?= date('Y-m-d') ?>">
            </div>
            <div class="col-md-2">
                <label class="small fw-bold mb-1">Status Antrean</label>
                <select id="status_filter" class="form-select">
                    <option value="Semua">Semua Status</option>
                    <option value="Belum dilayani">Belum dilayani</option>
                    <option value="Sedang dilayani">Sedang dilayani</option>
                    <option value="Selesai dilayani">Selesai dilayani</option>
                    <option value="Batal">Batal</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="small fw-bold mb-1">Capaian Task</label>
                <select id="task_filter" class="form-select">
                    <option value="Semua">Semua Tahap</option>
                    <option value="min_task_3">Min. Task 3 (Poli)</option>
                    <option value="only_task_3">Hanya Task 3-6</option>
                    <option value="task_7">Task 7 (Selesai)</option>
                    <option value="no_task_3">Belum Task 3</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-success w-100 fw-bold shadow-sm" onclick="getData()">
                    <i class="fas fa-search me-1"></i> Tampilkan
                </button>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-secondary w-100 fw-bold shadow-sm" onclick="confirmBatch()">
                    <i class="fas fa-layer-group me-1"></i> Batch Auto
                </button>
            </div>
        </div>
        
        <!-- LOADING SPINNER -->
        <div id="loading" style="display:none;" class="mb-3 text-center text-primary fw-bold small">
            <div class="spinner-border spinner-border-sm me-1" role="status"></div> 
            <span id="loading_text">Loading...</span>
        </div>

        <!-- PANEL STATISTIK JUMLAH -->
        <div class="row g-2 mb-2">
            <div class="col-6 col-md-2"><div class="stat-box c-blue"><span class="stat-label">SEP Terbit (Lokal)</span><span class="stat-value text-primary" id="val_sep">0</span></div></div>
            <div class="col-6 col-md-2"><div class="stat-box c-orange"><span class="stat-label">Total Belum</span><span class="stat-value text-warning" id="val_tot_belum">0</span></div></div>
            <div class="col-6 col-md-2"><div class="stat-box c-green"><span class="stat-label">Total Selesai</span><span class="stat-value text-success" id="val_tot_selesai">0</span></div></div>
            <div class="col-6 col-md-2"><div class="stat-box c-olive"><span class="stat-label" style="color: #808000;">JKN Belum</span><span class="stat-value" id="val_jkn_belum">0</span></div></div>
            <div class="col-6 col-md-2"><div class="stat-box c-olive"><span class="stat-label" style="color: #808000;">JKN Selesai</span><span class="stat-value" id="val_jkn_selesai">0</span> <small id="pct_jkn" class="fw-bold text-muted ms-1 small">(0%)</small></div></div>
        </div>

        <div class="row g-2 mb-2">
            <div class="col-6 col-md-2"><div class="stat-box c-mjkn"><span class="stat-label" style="color: #006400;">MJKN Belum</span><span class="stat-value" id="val_mjkn_belum">0</span></div></div>
            <div class="col-6 col-md-2"><div class="stat-box c-mjkn"><span class="stat-label" style="color: #006400;">MJKN Selesai</span><span class="stat-value" id="val_mjkn_selesai">0</span> <small id="pct_mjkn" class="fw-bold text-muted ms-1 small">(0%)</small></div></div>
            <div class="col-6 col-md-2"><div class="stat-box c-teal"><span class="stat-label" style="color: #20c997;">Non JKN Belum</span><span class="stat-value" id="val_non_belum">0</span></div></div>
            <div class="col-6 col-md-2"><div class="stat-box c-teal"><span class="stat-label" style="color: #20c997;">Non JKN Selesai</span><span class="stat-value" id="val_non_selesai">0</span></div></div>
        </div>

        

        <!-- PANEL RATA-RATA WAKTU -->
        <div class="row g-2 mb-4">
            <div class="col-md-3"><div class="stat-box c-purple"><span class="stat-label">Avg. Tunggu Poli (T3-T4)</span><span class="stat-value text-purple" id="avg_tunggu_poli">0m</span></div></div>
            <div class="col-md-3"><div class="stat-box c-purple"><span class="stat-label">Avg. Layanan Dokter (T4-T5)</span><span class="stat-value text-purple" id="avg_layanan_poli">0m</span></div></div>
            <div class="col-md-3"><div class="stat-box c-purple"><span class="stat-label">Avg. Farmasi (T5-T7)</span><span class="stat-value text-purple" id="avg_farmasi">0m</span></div></div>
            <div class="col-md-3"><div class="stat-box c-purple"><span class="stat-label">Avg. Total Layanan (T1-T7)</span><span class="stat-value text-purple" id="avg_total">0m</span></div></div>
        </div>

        <!-- KETERANGAN TASK ID -->
        <div class="alert alert-info py-2 mb-3">
            <small class="fw-bold"><i class="fas fa-info-circle me-1"></i> Progress Task ID Pelayanan (3-7):</small>
            <div class="d-flex flex-wrap gap-3 mt-1" style="font-size: 0.75rem;">
                <span><b class="text-dark">T3:</b> Selesai Admisi</span>
                <span><b class="text-dark">T4:</b> Mulai Poli</span>
                <span><b class="text-dark">T5:</b> Selesai Poli</span>
                <span><b class="text-dark">T6:</b> Mulai Farmasi</span>
                <span><b class="text-dark">T7:</b> Selesai Farmasi</span>
            </div>
        </div>

        <!-- TABEL DATA -->
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle small" id="tableData">
                <thead class="table-dark text-center sticky-top">
                    <tr>
                        <th width="3%"><input type="checkbox" id="checkAll" onclick="toggleAll()"></th>
                        <th width="3%">No</th>
                        <th>Kode Booking</th>
                        <th>Tanggal</th>
                        <th>Poli</th>
                        <th>Dokter</th>
                        <th>No RM</th>
                        <th>Sumber</th>
                        <th width="4%">JKN?</th>
                        <th width="4%">No.Antrean</th>
                        <th width="15%">Waktu Detail (T3 - T7)</th>
                        <th>Status</th>
                        <th width="12%">Aksi Cepat</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td colspan="13" class="text-center py-5 text-muted">Silahkan tentukan filter dan klik Tampilkan.</td></tr>
                </tbody>
            </table>
        </div>
        <div class="mt-2 text-muted small d-flex justify-content-between">
            <span>Menampilkan data: <span id="total_record" class="fw-bold text-dark">0</span> Baris</span>
            <span>* Klik Kode Booking untuk Detail Log Raw</span>
        </div>
    </div>
</div>

<!-- MODAL PROCESS (CONSOLE) -->
<div class="modal fade" id="modalProcess" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title"><i class="fas fa-terminal me-2"></i> Sinkronisasi Task ID</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" id="btnCloseProcess"></button>
            </div>
            <div class="modal-body bg-secondary p-2">
                <div class="d-flex justify-content-between text-white mb-2 px-2">
                    <span id="proc_title">Initializing...</span>
                    <div id="proc_spinner" class="spinner-border spinner-border-sm text-warning" role="status"></div>
                </div>
                <div id="console_log" class="console-log"></div>
            </div>
            <div class="modal-footer bg-light py-1">
                <button type="button" class="btn btn-sm btn-primary" data-bs-dismiss="modal" id="btnOkProcess" disabled>Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL BATCH -->
<div class="modal fade" id="modalBatch" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-layer-group me-2"></i> Batch Auto-Fix</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="progress mb-2" style="height: 25px;">
                    <div id="progressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-danger" style="width: 0%">0%</div>
                </div>
                <div id="batchConsole" class="console-log"></div>
            </div>
            <div class="modal-footer" id="btnFinishBatch" style="display:none;">
                <button type="button" class="btn btn-primary w-100" data-bs-dismiss="modal" onclick="getData()">Selesai & Refresh</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL DETAIL TASK RAW -->
<div class="modal fade" id="modalTask" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-list-ul me-2"></i> Log Task ID BPJS</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="fs-5 mb-3 border-bottom pb-2">Kode Booking: <span id="view_kodebooking" class="fw-bold text-primary"></span></div>
                <div id="modal_content_task"></div>
            </div>
        </div>
    </div>
</div>

<!-- JQUERY HARUS DIATAS SCRIPT LAIN -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    // --- 1. VARIABEL GLOBAL ---
    let stats = { sep: 0, tot_belum: 0, tot_selesai: 0, jkn_belum: 0, jkn_selesai: 0, mjkn_belum: 0, mjkn_selesai: 0, non_belum: 0, non_selesai: 0 };
    let timeAccumulator = { tunggu: [], poli: [], farmasi: [], total: [] };

    // --- 2. FUNGSI LOAD DATA JAM DARI BPJS (FIXED) ---
    function loadActualTimesFromBPJS() {
        $('.task-time:contains("...")').each(function() {
            let el = $(this);
            // Menggunakan .attr() agar dipastikan STRING, bukan NUMBER
            let kbookAsli = el.attr('data-booking'); 
            
            if (!kbookAsli) return;

            // Pastikan aman untuk ID (ganti / jadi _)
            let safeBooking = String(kbookAsli).replace(/\//g, '_');
            
            if(el.data('loading-started')) return;
            el.data('loading-started', true);

            $.post('<?= base_url("laporan/cek_status_task_lengkap") ?>', { kodebooking: kbookAsli })
            .done(function(res) {
                for (let num in res) {
                    let dotEl = $(`#dot_${safeBooking}_${num}`);
                    let timeEl = $(`#time_${safeBooking}_${num}`);
                    
                    if (res[num] && res[num].status === 1) {
                        dotEl.addClass('active');
                        timeEl.text(res[num].waktu).addClass('text-success').removeClass('text-muted');
                    } else {
                        dotEl.removeClass('active');
                        timeEl.text('--:--').addClass('text-muted').removeClass('text-success');
                    }
                }
            })
            .fail(function() {
                el.data('loading-started', false);
            });
        });
    }

    // --- 3. HELPER SELEKSI & WAKTU ---
    function toggleAll() {
        $('.check-item').prop('checked', $('#checkAll').prop('checked'));
        countSelected();
    }
    
    $(document).on('change', '.check-item', function() { countSelected(); });
    
    function countSelected() {
        let count = $('.check-item:checked').length;
        if(count > 0) $('#counter_select').text(count + ' Dipilih').show();
        else $('#counter_select').hide();
    }

    function formatTime(val) {
        if(val <= 0 || isNaN(val)) return "0m";
        let h = Math.floor(val / 60), m = Math.round(val % 60);
        return (h > 0 ? h + "j " : "") + m + "m";
    }

    // --- 4. FUNGSI AMBIL DATA UTAMA (FIXED RECURSION) ---
    async function getData() {
        let tgl1 = $('#tgl_awal').val();
        let tgl2 = $('#tgl_akhir').val();
        let statusFilter = $('#status_filter').val();
        let taskFilter   = $('#task_filter').val();

        if (tgl1 > tgl2) { alert('Tanggal awal tidak boleh lebih besar'); return; }

        $('#loading').show();
        $('#checkAll').prop('checked', false);
        $('#counter_select').hide();
        $('#tableData tbody').html('');
        resetUI();

        try {
            const sepRes = await $.post('<?= base_url("laporan/get_total_sep") ?>', { tgl_awal: tgl1, tgl_akhir: tgl2 });
            stats.sep = parseInt(sepRes.total_sep);
            updateStatsUI();
        } catch (e) {}

        let currentDt = new Date(tgl1);
        let endDt = new Date(tgl2);
        let globalNo = 1;

        async function processDate(dt) {
            if (dt > endDt) {
                $('#loading').hide();
                if(globalNo == 1) {
                    $('#tableData tbody').html('<tr><td colspan="13" class="text-center py-5 text-muted">Tidak ada data.</td></tr>');
                } else {
                    loadActualTimesFromBPJS();
                }
                updateTimeUI();
                return;
            }

            let dateStr = dt.toISOString().split('T')[0];
            $('#loading_text').text('Memproses: ' + dateStr + '...');
            
            try {
                const res = await $.post('<?= base_url("laporan/get_antrean_harian") ?>', { tanggal: dateStr, status: 'Semua' });
                if (res.rows) {
                    res.rows.forEach(r => {
                        let stts = r.status;
                        let isSelesai = (stts === 'Selesai dilayani');
                        let isPeserta = (r.ispeserta === 'Ya' || r.ispeserta === true || r.ispeserta === 'true');
                        
                        // Hitung Statistik
                        if(isSelesai) stats.tot_selesai++; else stats.tot_belum++;
                        if (r.sumberdata === "Mobile JKN") { 
                            if(isSelesai) stats.mjkn_selesai++; else stats.mjkn_belum++; 
                        } else if (r.sumberdata === "Bridging Antrean" && isPeserta) { 
                            if(isSelesai) stats.jkn_selesai++; else stats.jkn_belum++; 
                        } else { 
                            if(isSelesai) stats.non_selesai++; else stats.non_belum++; 
                        }

                        // Filter
                        let passStatus = (statusFilter === "Semua") || (stts === statusFilter);
                        if (passStatus) {
                            let safeBooking = r.kodebooking.replace(/\//g, '_');
                            let taskHtml = '<div class="task-container">';
                            [3,4,5,6,7].forEach(num => {
                                taskHtml += `<div class="task-item">
                                    <span class="task-label-num">T${num}</span>
                                    <span class="task-dot" id="dot_${safeBooking}_${num}"></span>
                                    <span class="task-time" id="time_${safeBooking}_${num}" data-booking="${r.kodebooking}">...</span>
                                </div>`;
                            });
                            taskHtml += '</div>';

                            let btnAction = '';
                            if (isSelesai || stts === 'Batal') {
                                btnAction = '<span class="text-success small fw-bold"><i class="fas fa-check-circle"></i> SINKRON</span>';
                            } else if (stts === 'Belum dilayani') {
                                btnAction = `<button class="btn btn-sm btn-danger py-1 w-100" id="btn_${safeBooking}" onclick="completeTaskFull('${r.kodebooking}', '${r.tanggal}')">Fix Awal</button>`;
                            } else {
                                btnAction = `<button class="btn btn-sm btn-warning py-1 w-100" id="btn_${safeBooking}" onclick="completeTaskPartial('${r.kodebooking}', '${r.tanggal}')">Lanjut</button>`;
                            }

                            let rowHtml = `<tr>
                                <td class="text-center"><input type="checkbox" class="check-item" value="${r.kodebooking}" data-tgl="${r.tanggal}" data-stts="${stts}"></td>
                                <td class="text-center">${globalNo++}</td>
                                <td><a class="booking-link" onclick="viewTask('${r.kodebooking}')">${r.kodebooking}</a></td>
                                <td>${r.tanggal}</td>
                                <td>${r.kodepoli}</td>
                                <td>${r.kodedokter}</td>
                                <td>${r.norekammedis}</td>
                                <td>${r.sumberdata}</td>
                                <td class="text-center">${r.ispeserta}</td>
                                <td class="text-center fw-bold">${r.noantrean}</td>
                                <td>${taskHtml}</td>
                                <td class="text-center"><span class="badge ${isSelesai?'bg-success':(stts=='Sedang dilayani'?'bg-warning text-dark':'bg-danger')}">${stts}</span></td>
                                <td class="text-center">${btnAction}</td>
                            </tr>`;
                            $('#tableData tbody').append(rowHtml);
                        }
                    });
                    updateStatsUI();
                    $('#total_record').text(globalNo - 1);
                }
            } catch (err) {}

            dt.setDate(dt.getDate() + 1);
            processDate(dt);
        }
        processDate(currentDt);
    }

    // --- 5. FUNGSI AKSI (FIX, BATCH, DLL) ---
    function completeTaskFull(kode, tgl) {
        if(!confirm('Lengkapi Task 3-7 secara otomatis?')) return;
        runProcess(kode, tgl, 'laporan/selesai_full_ajax', 'Fix Awal Full');
    }

    function completeTaskPartial(kode, tgl) {
        if(!confirm('Lanjutkan sisa Task ID yang belum?')) return;
        runProcess(kode, tgl, 'laporan/selesai_partial_ajax', 'Lanjut Pelayanan');
    }

    function runProcess(kode, tgl, url, label) {
        $('#proc_title').text(kode + ' (' + label + ')');
        $('#console_log').html('<div class="console-line">> Memulai Sinkronisasi...</div>');
        $('#proc_spinner').show(); 
        $('#btnOkProcess').prop('disabled', true);
        new bootstrap.Modal(document.getElementById('modalProcess')).show();

        $.post('<?= base_url() ?>/' + url, { kodebooking: kode, tanggal: tgl })
        .done(function(res) {
            $('#proc_spinner').hide(); 
            $('#btnOkProcess').prop('disabled', false);
            if(res.status === 'success') {
                logToConsole("HASIL: Berhasil Sync!", 'console_log', 'success');
                updateRowSuccess(kode);
                refreshTaskStatus(kode);
            } else {
                logToConsole("ERROR: " + res.message, 'console_log', 'error');
            }
        });
    }

    async function confirmBatch() {
        let selected = $('.check-item:checked');
        if(selected.length === 0) return alert("Pilih data dulu!");
        if(!confirm(`Proses ${selected.length} data terpilih?`)) return;
        
        new bootstrap.Modal(document.getElementById('modalBatch')).show();
        $('#batchConsole').html(''); $('#btnFinishBatch').hide();

        for (let i = 0; i < selected.length; i++) {
            let el = $(selected[i]), kode = el.val(), tgl = el.data('tgl'), stts = el.data('stts');
            let url = (stts === 'Sedang dilayani') ? 'laporan/selesai_partial_ajax' : 'laporan/selesai_full_ajax';
            let percent = Math.round(((i+1) / selected.length) * 100);
            $('#progressBar').css('width', percent + '%').text(percent + '%');

            try {
                const res = await $.post('<?= base_url() ?>/' + url, { kodebooking: kode, tanggal: tgl });
                if(res.status === 'success') { 
                    logToConsole(`[${kode}] SUCCESS`, 'batchConsole', 'success'); 
                    updateRowSuccess(kode); 
                    refreshTaskStatus(kode);
                } else { 
                    logToConsole(`[${kode}] FAILED: ${res.message}`, 'batchConsole', 'error'); 
                }
            } catch (err) { 
                logToConsole(`[${kode}] API Error`, 'batchConsole', 'error'); 
            }
        }
        $('#btnFinishBatch').show();
    }

    // --- 6. UI TOOLS ---
    function logToConsole(msg, targetId, type = 'normal') {
        let time = new Date().toLocaleTimeString();
        let css = type === 'error' ? 'console-error' : (type === 'success' ? 'console-success' : '');
        $('#' + targetId).append(`<div class="console-line ${css}"><span class="console-time">[${time}]</span> ${msg}</div>`);
        $('#' + targetId).scrollTop($('#' + targetId)[0].scrollHeight);
    }

    function updateRowSuccess(kode) {
        let safe = String(kode).replace(/\//g, '_');
        $(`#btn_${safe}`).replaceWith('<span class="text-success small fw-bold"><i class="fas fa-check-circle"></i> UPDATED</span>');
    }

    function refreshTaskStatus(kodebooking) {
        let safe = String(kodebooking).replace(/\//g, '_');
        $(`[id^="time_${safe}_"]`).text('sync..');
        $.post('<?= base_url("laporan/cek_status_task_lengkap") ?>', { kodebooking: kodebooking })
        .done(function(res) {
            for (let num in res) {
                let dotEl = $(`#dot_${safe}_${num}`);
                let timeEl = $(`#time_${safe}_${num}`);
                if (res[num].status === 1) {
                    dotEl.addClass('active');
                    timeEl.text(res[num].waktu).addClass('text-success').removeClass('text-muted');
                }
            }
        });
    }

    function resetUI() {
        stats = { sep: 0, tot_belum: 0, tot_selesai: 0, jkn_belum: 0, jkn_selesai: 0, mjkn_belum: 0, mjkn_selesai: 0, non_belum: 0, non_selesai: 0 };
        updateStatsUI();
    }

    function updateStatsUI() {
        $('#val_sep').text(stats.sep); $('#val_tot_belum').text(stats.tot_belum); $('#val_tot_selesai').text(stats.tot_selesai);
        $('#val_jkn_belum').text(stats.jkn_belum); $('#val_jkn_selesai').text(stats.jkn_selesai);
        $('#val_mjkn_belum').text(stats.mjkn_belum); $('#val_mjkn_selesai').text(stats.mjkn_selesai);
        $('#val_non_belum').text(stats.non_belum); $('#val_non_selesai').text(stats.non_selesai);
        let pjkn = stats.sep > 0 ? (stats.jkn_selesai / stats.sep * 100).toFixed(1) : 0;
        let pmjkn = stats.sep > 0 ? (stats.mjkn_selesai / stats.sep * 100).toFixed(1) : 0;
        $('#pct_jkn').text(`(${pjkn}%)`); $('#pct_mjkn').text(`(${pmjkn}%)`);
    }

    function updateTimeUI() {
        const avg = arr => arr.length ? arr.reduce((a, b) => a + b, 0) / arr.length : 0;
        $('#avg_tunggu_poli').text(formatTime(avg(timeAccumulator.tunggu)));
        $('#avg_layanan_poli').text(formatTime(avg(timeAccumulator.poli)));
        $('#avg_farmasi').text(formatTime(avg(timeAccumulator.farmasi)));
        $('#avg_total').text(formatTime(avg(timeAccumulator.total)));
    }

    function viewTask(kode) {
    let kbook = String(kode).trim();
    $('#view_kodebooking').text(kbook);
    $('#modal_content_task').html('<div class="text-center p-5"><div class="spinner-border text-primary"></div></div>');
    new bootstrap.Modal(document.getElementById('modalTask')).show();

    // TAMBAHKAN _ajax DI BELAKANGNYA
    $.post('<?= base_url("laporan/get_task_detail_ajax") ?>', { 
        kodebooking: kbook 
    })
    .done(function(d) {
        $('#modal_content_task').html(d);
    })
    .fail(function() {
        $('#modal_content_task').html('<div class="alert alert-danger">Error 404: Endpoint tidak ditemukan.</div>');
    });
}

    function updateCronDashboard() {
        $.post('<?= base_url("laporan/get_cron_summary") ?>', function(res) {
            $('#cron_stat_success').text(res.success);
            $('#cron_stat_error').text(res.error);
            $('#last_cron_check').text('Terakhir dicek: ' + new Date().toLocaleTimeString());
            let feedHtml = '';
            if (res.recent && res.recent.length > 0) {
                res.recent.forEach(log => {
                    let color = log.hasil_sync === 'success' ? 'text-success' : 'text-danger';
                    feedHtml += `<div class="mb-1 border-bottom pb-1 small">
                        <span class="fw-bold">[${log.created_at.split(' ')[1]}]</span> 
                        Booking <b>${log.kodebooking}</b>: <span class="${color}">${log.hasil_sync.toUpperCase()}</span>
                    </div>`;
                });
            } else {
                feedHtml = '<div class="text-center py-2">Tidak ada aktivitas otomatis hari ini.</div>';
            }
            $('#cron_live_feed').html(feedHtml);
        });
    }

    // --- 7. INITIALIZATION ---
    $(document).ready(function() {
        updateCronDashboard();
        setInterval(updateCronDashboard, 60000);
    });
</script>

<?= $this->endSection() ?>