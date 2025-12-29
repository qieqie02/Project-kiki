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
    /* Warna baru untuk waktu */
    .c-purple { border-color: #6f42c1; }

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
    .console-info { color: #0dcaf0; }
</style>

<div class="card shadow mb-4">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-calendar-check me-2"></i> Monitoring Antrean Per Tanggal (MJKN)</h5>
        <div>
            <span id="counter_select" class="badge bg-warning text-dark me-2" style="display:none">0 Dipilih</span>
            <small class="bg-white text-success px-2 py-1 rounded fw-bold">Live Bridging</small>
        </div>
    </div>
    <div class="card-body">

        <!-- FORM FILTER DATA (Tetap Sama) -->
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
                <label class="small fw-bold mb-1">Capaian Task ID</label>
                <select id="task_filter" class="form-select">
                    <option value="Semua">Semua Tahap</option>
                    <option value="min_task_3">Min. Task 3 (Sudah Poli)</option>
                    <option value="only_task_3">Hanya Task 3-6 (Proses)</option>
                    <option value="task_7">Sudah Task 7 (Selesai)</option>
                    <option value="no_task_3">Belum Task 3 (Admisi)</option>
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

        <!-- PANEL STATISTIK JUMLAH (Sesuai Rincian Sebelumnya) -->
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

        <!-- PANEL STATISTIK RATA-RATA WAKTU (TAMBAHAN BARU) -->
        <div class="row g-2 mb-4">
            <div class="col-md-3">
                <div class="stat-box c-purple">
                    <span class="stat-label">Avg. Tunggu Poli (T3-T4)</span>
                    <span class="stat-value text-purple" id="avg_tunggu_poli">0m</span>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box c-purple">
                    <span class="stat-label">Avg. Layanan Dokter (T4-T5)</span>
                    <span class="stat-value text-purple" id="avg_layanan_poli">0m</span>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box c-purple">
                    <span class="stat-label">Avg. Farmasi (T5-T7)</span>
                    <span class="stat-value text-purple" id="avg_farmasi">0m</span>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box c-purple">
                    <span class="stat-label">Avg. Total Layanan (T1-T7)</span>
                    <span class="stat-value text-purple" id="avg_total">0m</span>
                </div>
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
                        <th width="5%">JKN?</th>
                        <th width="5%">Antrean</th>
                        <th>Est. Layani</th>
                        <th>Status</th>
                        <th width="12%">Aksi Cepat</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td colspan="13" class="text-center py-5 text-muted">Silahkan pilih periode tanggal dan klik Tampilkan.</td></tr>
                </tbody>
            </table>
        </div>
        <div class="mt-2 text-muted small d-flex justify-content-between">
            <span>Menampilkan data: <span id="total_record" class="fw-bold text-dark">0</span> Baris</span>
            <span>* Klik Kode Booking untuk melihat Detail Task ID</span>
        </div>
    </div>
</div>

<!-- SEMUA MODAL TETAP DIFAIR (Process, Batch, Detail Task) -->
<div class="modal fade" id="modalProcess" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title"><i class="fas fa-terminal me-2"></i> Proses Sinkronisasi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" id="btnCloseProcess"></button>
            </div>
            <div class="modal-body bg-secondary p-2">
                <div class="d-flex justify-content-between text-white mb-2 px-2">
                    <span id="proc_title">Memproses Booking...</span>
                    <div id="proc_spinner" class="spinner-border spinner-border-sm text-warning" role="status"></div>
                </div>
                <div id="console_log" class="console-log">
                    <div class="console-line">Ready...</div>
                </div>
            </div>
            <div class="modal-footer bg-light py-1">
                <button type="button" class="btn btn-sm btn-primary" data-bs-dismiss="modal" id="btnOkProcess" disabled>Tutup</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalBatch" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-layer-group me-2"></i> Proses Batch Antrean</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body bg-light">
                <div class="progress mb-2" style="height: 25px;">
                    <div id="progressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-danger" role="progressbar" style="width: 0%">0%</div>
                </div>
                <p id="progressText" class="mb-2 fw-bold text-muted text-center">Menunggu Konfirmasi...</p>
                <div id="batchConsole" class="console-log text-start">
                    <div class="console-line">Ready to start...</div>
                </div>
            </div>
            <div class="modal-footer justify-content-center" id="btnFinishBatch" style="display:none;">
                <button type="button" class="btn btn-primary w-100" data-bs-dismiss="modal" onclick="getData()">Selesai & Refresh Data</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTask" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-list-ul me-2"></i> Detail Task ID</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="fs-5 mb-3 border-bottom pb-2">Booking: <span id="view_kodebooking" class="fw-bold text-primary"></span></div>
                <div id="modal_content_task"></div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- JAVASCRIPT -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    let stats = { sep: 0, tot_belum: 0, tot_selesai: 0, jkn_belum: 0, jkn_selesai: 0, mjkn_belum: 0, mjkn_selesai: 0, non_belum: 0, non_selesai: 0 };
    
    // Penampung data waktu (dalam menit)
    let timeAccumulator = { tunggu: [], poli: [], farmasi: [], total: [] };

    function toggleAll() {
        let isChecked = $('#checkAll').prop('checked');
        $('.check-item').prop('checked', isChecked);
        countSelected();
    }
    $(document).on('change', '.check-item', function() { countSelected(); });
    function countSelected() {
        let count = $('.check-item:checked').length;
        if(count > 0) $('#counter_select').text(count + ' Dipilih').show();
        else $('#counter_select').hide();
    }

    // Fungsi Helper Waktu
    function diffMinutes(start, end) {
        if (!start || !end || start == 0 || end == 0) return null;

        // Jika formatnya angka (milliseconds dari BPJS)
        let s = isNaN(start) ? new Date(start.replace(" ", "T")).getTime() : parseInt(start);
        let e = isNaN(end) ? new Date(end.replace(" ", "T")).getTime() : parseInt(end);

        if (isNaN(s) || isNaN(e)) return null;

        let diff = (e - s) / 1000 / 60; // Konversi ke menit
        return (diff > 0 && diff < 1440) ? diff : null; // Abaikan jika lebih dari 24 jam (eror data)
    }

    function formatTime(val) {
        if(val <= 0 || isNaN(val)) return "0m";
        let h = Math.floor(val / 60);
        let m = Math.round(val % 60);
        return (h > 0 ? h + "j " : "") + m + "m";
    }

    // --- GET DATA ---
    async function getData() {
        let tgl1 = $('#tgl_awal').val();
        let tgl2 = $('#tgl_akhir').val();
        let statusFilter = $('#status_filter').val();
        let taskFilter   = $('#task_filter').val();

        if (tgl1 > tgl2) { alert('Tanggal awal tidak boleh lebih besar dari tanggal akhir'); return; }

        $('#loading').show();
        $('#checkAll').prop('checked', false);
        $('#counter_select').hide();
        resetUI();

        try {
            const sepRes = await $.post('<?= base_url("laporan/get_total_sep") ?>', { tgl_awal: tgl1, tgl_akhir: tgl2 });
            stats.sep = parseInt(sepRes.total_sep);
            updateStatsUI();
        } catch (error) {}

        let currentDt = new Date(tgl1);
        let endDt = new Date(tgl2);
        let globalNo = 1;

        async function processDate(dt) {
            if (dt > endDt) {
                $('#loading').hide();
                if(globalNo == 1) $('#tableData tbody').html('<tr><td colspan="13" class="text-center py-4 text-muted">Tidak ada data.</td></tr>');
                updateTimeUI(); // Hitung rata-rata akhir
                return;
            }

            let dateStr = dt.toISOString().split('T')[0];
            $('#loading_text').text('Processing ' + dateStr + '...');
            
            try {
                const res = await $.post('<?= base_url("laporan/get_antrean_harian") ?>', { tanggal: dateStr, status: 'Semua' });

                if (res.rows && Array.isArray(res.rows)) {
                    res.rows.forEach(r => {
                        console.log(r);
                        let stts = r.status;
                        let isSelesai = (stts === 'Selesai dilayani');
                        let isPeserta = (r.ispeserta === 'Ya' || r.ispeserta === true || r.ispeserta === 'true');
                        let sumber    = r.sumberdata;

                        // LOGIKA HITUNG WAKTU (Asumsi field tersedia di return JSON)
                        // Ganti nama field r.waktu_taskX sesuai dengan kolom yang dikirim dari controller
                        // Di dalam loop res.rows.forEach:
                        let t_tunggu = diffMinutes(r.waktutask3, r.waktutask4); // Sesuaikan nama field dari server
                        let t_poli   = diffMinutes(r.waktutask4, r.waktutask5);
                        let t_farmasi = diffMinutes(r.waktutask5, r.waktutask7);
                        let t_total   = diffMinutes(r.waktutask1, r.waktutask7);

                        if (t_tunggu !== null) timeAccumulator.tunggu.push(t_tunggu);
                        if (t_poli !== null)   timeAccumulator.poli.push(t_poli);
                        if (t_farmasi !== null) timeAccumulator.farmasi.push(t_farmasi);
                        if (t_total !== null)   timeAccumulator.total.push(t_total);

                        // Stats Calculation
                        if(isSelesai) stats.tot_selesai++; else stats.tot_belum++;
                        if (sumber === "Mobile JKN") { if(isSelesai) stats.mjkn_selesai++; else stats.mjkn_belum++; } 
                        else if (sumber === "Bridging Antrean" && isPeserta) { if(isSelesai) stats.jkn_selesai++; else stats.jkn_belum++; } 
                        else { if(isSelesai) stats.non_selesai++; else stats.non_belum++; }
                        
                        // Filtering
                        let passStatus = (statusFilter === "Semua") || (stts === statusFilter);
                        let passTask = false;
                        if (taskFilter === "Semua") passTask = true;
                        else if (taskFilter === "min_task_3" && (stts === "Sedang dilayani" || stts === "Selesai dilayani")) passTask = true;
                        else if (taskFilter === "only_task_3" && stts === "Sedang dilayani") passTask = true;
                        else if (taskFilter === "task_7" && stts === "Selesai dilayani") passTask = true;
                        else if (taskFilter === "no_task_3" && stts === "Belum dilayani") passTask = true;

                        if (passStatus && passTask) {
                            let badgeStatus = stts === 'Belum dilayani' ? 'bg-danger' : 
                                              stts === 'Sedang dilayani' ? 'bg-warning text-dark' : 
                                              stts === 'Selesai dilayani' ? 'bg-success' : 'bg-secondary';

                            let btnAction = '';
                            if (stts === 'Selesai dilayani' || stts === 'Batal') {
                                btnAction = '<span class="text-success"><i class="fas fa-check-circle"></i> OK</span>';
                            } 
                            else if (stts === 'Belum dilayani') {
                                btnAction = `<button class="btn btn-sm btn-danger fw-bold py-1 w-100 mb-1" id="btn_single_${r.kodebooking}" onclick="completeTaskFull('${r.kodebooking}', '${r.tanggal}')"><i class="fas fa-magic"></i> Fix Awal</button>`;
                            }
                            else if (stts === 'Sedang dilayani') {
                                btnAction = `<button class="btn btn-sm btn-warning text-dark fw-bold py-1 w-100 mb-1" id="btn_single_${r.kodebooking}" onclick="completeTaskPartial('${r.kodebooking}', '${r.tanggal}')"><i class="fas fa-forward"></i> Lanjut</button>`;
                            }

                            let rowHtml = `<tr id="tr_${r.kodebooking}">
                                <td class="text-center"><input type="checkbox" class="check-item" value="${r.kodebooking}" data-tgl="${r.tanggal}" data-stts="${stts}"></td>
                                <td class="text-center">${globalNo++}</td>
                                <td><a class="booking-link" onclick="viewTask('${r.kodebooking}', '${r.tanggal}')">${r.kodebooking} <i class="fas fa-search small"></i></a></td>
                                <td class="text-center">${r.tanggal}</td>
                                <td>${r.kodepoli}</td>
                                <td>${r.kodedokter}</td>
                                <td>${r.norekammedis}</td>
                                <td>${r.sumberdata}</td>
                                <td class="text-center">${r.ispeserta}</td>
                                <td class="text-center fw-bold fs-5">${r.noantrean}</td>
                                <td class="text-center">${r.estimasidilayani}</td>
                                <td class="text-center"><span class="badge ${badgeStatus} status-badge">${stts}</span></td>
                                <td class="text-center">${btnAction}</td>
                            </tr>`;
                            $('#tableData tbody').append(rowHtml);
                        }
                    });
                    updateStatsUI();
                    $('#total_record').text((globalNo - 1));
                }
            } catch (err) {}

            dt.setDate(dt.getDate() + 1);
            processDate(dt);
        }
        processDate(currentDt);
    }

    // --- FUNGSI PROSES (TETAP SAMA) ---
    function completeTaskFull(kode, tgl) {
        if(!confirm('Gunakan untuk pasien BELUM DILAYANI.\nIni akan mengirim ulang Task 3 s/d 7.\nLanjutkan?')) return;
        runProcess(kode, tgl, 'laporan/selesai_full_ajax', 'Fix Awal (Full)');
    }

    function completeTaskPartial(kode, tgl) {
        if(!confirm('Gunakan untuk pasien SEDANG DILAYANI.\nIni akan men-skip Task 3 & 4 (jika ada) dan mengirim sisanya.\nLanjutkan?')) return;
        runProcess(kode, tgl, 'laporan/selesai_partial_ajax', 'Lanjut (Partial)');
    }

    function runProcess(kode, tgl, url, label) {
        $('#proc_title').text('Booking: ' + kode + ' [' + label + ']');
        $('#console_log').html('<div class="console-line">> Memulai proses...</div>');
        $('#proc_spinner').show();
        $('#btnOkProcess').prop('disabled', true);
        var modalLog = new bootstrap.Modal(document.getElementById('modalProcess'));
        modalLog.show();
        $.post('<?= base_url() ?>' + '/' + url, { kodebooking: kode, tanggal: tgl })
        .done(function(res) {
            $('#proc_spinner').hide();
            $('#btnOkProcess').prop('disabled', false);
            if(res.status === 'success') {
                logToConsole("HASIL: Sukses!", 'console_log', 'success');
                updateRowSuccess(kode);
            } else {
                logToConsole("ERROR: " + res.message, 'console_log', 'error');
            }
        });
    }

    async function confirmBatch() {
        let selected = $('.check-item:checked');
        if(selected.length === 0) { alert("Pilih data dulu!"); return; }
        if(!confirm(`Proses ${selected.length} data terpilih?`)) return;
        let modalBatch = new bootstrap.Modal(document.getElementById('modalBatch'));
        modalBatch.show();
        $('#batchConsole').html('<div class="console-line">Batch Started...</div>');
        $('#btnFinishBatch').hide();
        for (let i = 0; i < selected.length; i++) {
            let el = $(selected[i]), kode = el.val(), tgl = el.data('tgl'), stts = el.data('stts');
            let url = (stts === 'Sedang dilayani') ? 'laporan/selesai_partial_ajax' : 'laporan/selesai_full_ajax';
            let percent = Math.round(((i+1) / selected.length) * 100);
            $('#progressBar').css('width', percent + '%').text(percent + '%');
            try {
                const res = await $.post('<?= base_url() ?>' + '/' + url, { kodebooking: kode, tanggal: tgl });
                if(res.status==='success') { logToConsole(`[${kode}] SUCCESS`, 'batchConsole', 'success'); updateRowSuccess(kode); }
                else { logToConsole(`[${kode}] FAILED: ${res.message}`, 'batchConsole', 'error'); }
            } catch (err) { logToConsole(`[${kode}] ERROR`, 'batchConsole', 'error'); }
        }
        $('#btnFinishBatch').show();
    }

    // --- UI HELPERS ---
    function logToConsole(msg, targetId, type = 'normal') {
        let time = new Date().toLocaleTimeString();
        let css = type === 'error' ? 'console-error' : (type === 'success' ? 'console-success' : '');
        $('#' + targetId).append(`<div class="console-line ${css}"><span class="console-time">[${time}]</span> ${msg}</div>`);
        $('#' + targetId).scrollTop($('#' + targetId)[0].scrollHeight);
    }

    function updateRowSuccess(kode) {
        $(`#btn_single_${kode}`).removeClass('btn-danger btn-warning').addClass('btn-success').html('<i class="fas fa-check"></i>').prop('disabled', true);
        $(`#tr_${kode} .status-badge`).removeClass('bg-danger bg-warning').addClass('bg-success').text('Selesai dilayani');
    }

    function resetUI() {
        stats = { sep: 0, tot_belum: 0, tot_selesai: 0, jkn_belum: 0, jkn_selesai: 0, mjkn_belum: 0, mjkn_selesai: 0, non_belum: 0, non_selesai: 0 };
        timeAccumulator = { tunggu: [], poli: [], farmasi: [], total: [] };
        updateStatsUI();
        updateTimeUI();
        $('#tableData tbody').html('');
    }

    function updateStatsUI() {
        $('#val_sep').text(stats.sep);
        $('#val_tot_belum').text(stats.tot_belum);
        $('#val_tot_selesai').text(stats.tot_selesai);
        $('#val_jkn_belum').text(stats.jkn_belum);
        $('#val_jkn_selesai').text(stats.jkn_selesai);
        $('#val_mjkn_belum').text(stats.mjkn_belum);
        $('#val_mjkn_selesai').text(stats.mjkn_selesai);
        $('#val_non_belum').text(stats.non_belum);
        $('#val_non_selesai').text(stats.non_selesai);
        let pjkn = (stats.sep > 0) ? (stats.jkn_selesai / stats.sep * 100).toFixed(1) : 0;
        let pmjkn = (stats.sep > 0) ? (stats.mjkn_selesai / stats.sep * 100).toFixed(1) : 0;
        $('#pct_jkn').text('(' + pjkn + '%)');
        $('#pct_mjkn').text('(' + pmjkn + '%)');
    }

    function updateTimeUI() {
        const getAvg = arr => arr.length ? arr.reduce((a, b) => a + b, 0) / arr.length : 0;
        $('#avg_tunggu_poli').text(formatTime(getAvg(timeAccumulator.tunggu)));
        $('#avg_layanan_poli').text(formatTime(getAvg(timeAccumulator.poli)));
        $('#avg_farmasi').text(formatTime(getAvg(timeAccumulator.farmasi)));
        $('#avg_total').text(formatTime(getAvg(timeAccumulator.total)));
    }

    function viewTask(kodebooking, tgl_poli) {
        $('#view_kodebooking').text(kodebooking);
        $('#modal_content_task').html('<div class="text-center py-5"><div class="spinner-border text-primary"></div></div>');
        var myModal = new bootstrap.Modal(document.getElementById('modalTask'));
        myModal.show();
        $.post('<?= base_url("laporan/get_task_detail") ?>', { kodebooking: kodebooking })
            .done(function(data) { $('#modal_content_task').html(data); });
    }
</script>

<?= $this->endSection() ?>