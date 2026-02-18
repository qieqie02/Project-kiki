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

    /* Gaya Visualisasi Task 3-7 */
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
    .task-dot.loading { background-color: #ffc107; border-color: #ffc107; animation: blinker 1s linear infinite; }
    @keyframes blinker { 50% { opacity: 0.5; } }

    .task-time { font-size: 9px; font-weight: bold; color: #6c757d; line-height: 1; margin-top: 2px; }
    .task-dot.active + .task-time { color: #198754; }
    .task-label-num { font-size: 8px; color: #999; margin-bottom: 2px; font-weight: bold; }

    .booking-link { cursor: pointer; color: #0d6efd; text-decoration: none; font-weight: bold; }
    .console-log {
        background-color: #1e1e1e; color: #00ff00;
        font-family: 'Courier New', Courier, monospace; font-size: 0.85rem;
        padding: 10px; border-radius: 5px; height: 300px;
        overflow-y: auto; border: 1px solid #444; text-align: left;
    }
    .console-line { margin-bottom: 4px; border-bottom: 1px solid #333; padding-bottom: 2px; }
</style>

<div class="card shadow mb-4">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-calendar-check me-2"></i> Monitoring Antrean & Alur Task ID</h5>
        <div>
            <span id="queue_status" class="badge bg-light text-dark me-2" style="display:none">Antrean Cek: 0</span>
            <span id="counter_select" class="badge bg-warning text-dark me-2" style="display:none">0 Dipilih</span>
        </div>
    </div>
    <div class="card-body">
        <!-- PANEL KONTROL AUTO-PILOT -->
        <div class="row g-2 mb-4">
            <div class="col-md-8">
                <div class="card border-primary shadow-sm">
                    <div class="card-header bg-primary text-white py-1 d-flex justify-content-between align-items-center">
                        <small class="fw-bold"><i class="fas fa-robot me-1"></i> Live Auto-Pilot Activity (Today)</small>
                        <span class="badge bg-light text-primary" id="last_cron_check">Terakhir dicek: -</span>
                    </div>
                    <div class="card-body p-2">
                        <div id="cron_live_feed" style="height: 60px; overflow-y: auto; font-size: 0.75rem;" class="text-muted">Menunggu aktivitas...</div>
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
                        <a href="<?= base_url('laporan/view_logs') ?>" class="btn btn-sm btn-outline-dark fw-bold"><i class="fas fa-external-link-alt"></i><br>FULL LOG</a>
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
                </select>
            </div>
            <div class="col-md-2">
                <label class="small fw-bold mb-1">Capaian Task</label>
                <select id="task_filter" class="form-select">
                    <option value="Semua">Semua Tahap</option>
                    <option value="min_task_3">Min. Task 3 (Poli)</option>
                    <option value="task_7">Task 7 (Selesai)</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-success w-100 fw-bold shadow-sm" onclick="startFetching()">
                    <i class="fas fa-search me-1"></i> Tampilkan
                </button>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-secondary w-100 fw-bold shadow-sm" onclick="confirmBatch()">
                    <i class="fas fa-layer-group me-1"></i> Batch Auto
                </button>
            </div>
        </div>
        
        <!-- PANEL STATISTIK JUMLAH (DENGAN PERSENTASE) -->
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
            <div class="col-md-3"><div class="stat-box c-purple"><span class="stat-label">Avg. Total (T1-T7)</span><span class="stat-value text-purple" id="avg_total">0m</span></div></div>
        </div>

        <!-- TABEL DATA -->
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle small" id="tableData">
                <thead class="table-dark text-center">
                    <tr>
                        <th width="3%"><input type="checkbox" id="checkAll"></th>
                        <th width="3%">No</th>
                        <th>Kode Booking</th>
                        <th>Tanggal</th>
                        <th>Poli</th>
                        <th>Dokter</th>
                        <th>RM</th>
                        <th width="8%">Sumber</th>
                        <th width="4%">JKN?</th>
                        <th width="4%">Antrean</th>
                        <th width="15%">Waktu Detail (3-7)</th>
                        <th>Status</th>
                        <th width="10%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td colspan="13" class="text-center py-5 text-muted">Tentukan filter dan klik Tampilkan.</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL PROCESS (CONSOLE) -->
<div class="modal fade" id="modalProcess" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white py-2">
                <h6 class="modal-title">Sinkronisasi Task ID</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body bg-secondary p-2">
                <div id="console_log" class="console-log"></div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL DETAIL TASK RAW -->
<div class="modal fade" id="modalTask" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white py-2"><h6 class="modal-title">Log Task ID BPJS</h6><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
            <div class="modal-body"><div id="modal_content_task"></div></div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    let stats = { sep:0, tot_belum:0, tot_selesai:0, jkn_belum:0, jkn_selesai:0, mjkn_belum:0, mjkn_selesai:0, non_belum:0, non_selesai:0 };
    let timeAccumulator = { tunggu: [], poli: [], farmasi: [], total: [] };
    
    let taskQueue = [];
    let maxConcurrent = 3; 
    let activeRequests = 0;
    let globalNo = 1;

    $(document).ready(function() {
        $('#checkAll').click(function() {
            $('.check-item').prop('checked', this.checked);
            updateSelectedCount();
        });
        updateCronDashboard();
        setInterval(updateCronDashboard, 60000);
    });

    function updateSelectedCount() {
        let n = $('.check-item:checked').length;
        n > 0 ? $('#counter_select').text(n + ' Dipilih').show() : $('#counter_select').hide();
    }

    async function startFetching() {
        let tgl1 = $('#tgl_awal').val(), tgl2 = $('#tgl_akhir').val();
        if (tgl1 > tgl2) return alert('Rentang tanggal salah!');

        // Reset UI & Stats
        globalNo = 1; taskQueue = []; activeRequests = 0;
        stats = { sep:0, tot_belum:0, tot_selesai:0, jkn_belum:0, jkn_selesai:0, mjkn_belum:0, mjkn_selesai:0, non_belum:0, non_selesai:0 };
        timeAccumulator = { tunggu: [], poli: [], farmasi: [], total: [] };
        $('#tableData tbody').empty();
        updateStatsUI(); updateTimeUI();

        // Load SEP Lokal
        $.post('<?= base_url("laporan/get_total_sep") ?>', { tgl_awal: tgl1, tgl_akhir: tgl2 }, res => {
            stats.sep = parseInt(res.total_sep);
            updateStatsUI();
        });

        let start = new Date(tgl1), end = new Date(tgl2);
        while(start <= end) {
            await fetchByDate(start.toISOString().split('T')[0]);
            start.setDate(start.getDate() + 1);
        }
        processQueue();
    }

    async function fetchByDate(dateStr) {
        let statusFilter = $('#status_filter').val();
        let taskFilter = $('#task_filter').val();

        try {
            const res = await $.post('<?= base_url("laporan/get_antrean_harian") ?>', { tanggal: dateStr });
            if (res.rows) {
                res.rows.forEach(r => {
                    // Filter Status & Task
                    if (statusFilter !== "Semua" && r.status !== statusFilter) return;
                    if (taskFilter === "min_task_3" && r.status === "Belum dilayani") return;
                    if (taskFilter === "task_7" && r.status !== "Selesai dilayani") return;

                    // Statistik
                    let isSelesai = (r.status === 'Selesai dilayani');
                    let isPeserta = (r.ispeserta === 'Ya' || r.ispeserta === true || r.ispeserta === 'true');
                    
                    if(isSelesai) stats.tot_selesai++; else stats.tot_belum++;
                    if (r.sumberdata === "Mobile JKN") { 
                        if(isSelesai) stats.mjkn_selesai++; else stats.mjkn_belum++; 
                    } else if (isPeserta) { 
                        if(isSelesai) stats.jkn_selesai++; else stats.jkn_belum++; 
                    } else { 
                        if(isSelesai) stats.non_selesai++; else stats.non_belum++; 
                    }

                    taskQueue.push(r.kodebooking);
                    let safe = r.kodebooking.replace(/\//g, '_');
                    let badge = r.status === 'Selesai dilayani' ? 'bg-success' : (r.status === 'Sedang dilayani' ? 'bg-warning text-dark' : 'bg-danger');

                    let row = `<tr>
                        <td class="text-center"><input type="checkbox" class="check-item" value="${r.kodebooking}" data-tgl="${r.tanggal}" data-stts="${r.status}" onchange="updateSelectedCount()"></td>
                        <td class="text-center">${globalNo++}</td>
                        <td><a class="booking-link" onclick="viewTask('${r.kodebooking}')">${r.kodebooking}</a></td>
                        <td class="text-center">${r.tanggal}</td>
                        <td>${r.kodepoli}</td>
                        <td><small>${r.kodedokter}</small></td>
                        <td>${r.norekammedis}</td>
                        <td>${r.sumberdata}</td>
                        <td class="text-center">${r.ispeserta}</td>
                        <td class="text-center fw-bold">${r.noantrean}</td>
                        <td>
                            <div class="task-container">
                                ${[3,4,5,6,7].map(n => `<div class="task-item"><span class="task-label-num">T${n}</span><span class="task-dot" id="dot_${safe}_${n}"></span><span class="task-time" id="time_${safe}_${n}">...</span></div>`).join('')}
                            </div>
                        </td>
                        <td class="text-center"><span class="badge ${badge}">${r.status}</span></td>
                        <td>
                            ${!isSelesai ? `<button class="btn btn-sm btn-outline-primary py-0" onclick="fixTask('${r.kodebooking}','${r.tanggal}')">FIX</button>` : `<i class="fas fa-check-circle text-success"></i>`}
                        </td>
                    </tr>`;
                    $('#tableData tbody').append(row);
                });
                updateStatsUI();
            }
        } catch (e) {}
    }

    function processQueue() {
        if (taskQueue.length === 0 || activeRequests >= maxConcurrent) {
            $('#queue_status').hide(); return;
        }
        $('#queue_status').text('Antrean Cek: ' + taskQueue.length).show();
        while (activeRequests < maxConcurrent && taskQueue.length > 0) {
            let kbook = taskQueue.shift();
            activeRequests++;
            fetchTaskStatus(kbook);
        }
    }

    function fetchTaskStatus(kbook) {
        let safe = kbook.replace(/\//g, '_');
        for(let i=3; i<=7; i++) $(`#dot_${safe}_${i}`).addClass('loading');

        $.post('<?= base_url("laporan/cek_status_task_lengkap") ?>', { kodebooking: kbook })
        .done(res => {
            // Hitung Waktu untuk Average
            if(res[3].status && res[4].status) timeAccumulator.tunggu.push(diffMinutes(res[3].waktu, res[4].waktu));
            if(res[4].status && res[5].status) timeAccumulator.poli.push(diffMinutes(res[4].waktu, res[5].waktu));
            if(res[5].status && res[7].status) timeAccumulator.farmasi.push(diffMinutes(res[5].waktu, res[7].status ? res[7].waktu : res[6].waktu));
            
            for (let id in res) {
                let dot = $(`#dot_${safe}_${id}`), time = $(`#time_${safe}_${id}`);
                dot.removeClass('loading');
                if (res[id].status === 1) {
                    dot.addClass('active');
                    time.text(res[id].waktu).addClass('text-success');
                } else {
                    time.text('--:--').addClass('text-muted');
                }
            }
            updateTimeUI();
        })
        .always(() => { activeRequests--; processQueue(); });
    }

    function diffMinutes(t1, t2) {
        if(!t1 || !t2 || t1=='-' || t2=='-') return 0;
        let d1 = new Date("2000-01-01 " + t1), d2 = new Date("2000-01-01 " + t2);
        let diff = (d2 - d1) / 60000;
        return diff > 0 ? diff : 0;
    }

    function fixTask(kode, tgl) {
        if(!confirm('Fix Task ID secara otomatis?')) return;
        new bootstrap.Modal('#modalProcess').show();
        logToConsole(`Memulai: ${kode}`);
        $.post('<?= base_url("laporan/paksa_selesai_ajax") ?>', { kodebooking: kode, tanggal: tgl }, res => {
            if(res.status === 'success') { logToConsole(`SUKSES: ${kode}`, 'success'); fetchTaskStatus(kode); }
            else { logToConsole(`GAGAL: ${res.message}`, 'error'); }
        });
    }

    async function confirmBatch() {
        let selected = $('.check-item:checked');
        if(selected.length === 0) return alert('Pilih data!');
        if(!confirm(`Proses ${selected.length} data?`)) return;
        new bootstrap.Modal('#modalProcess').show();
        for (let i = 0; i < selected.length; i++) {
            let k = $(selected[i]).val(), t = $(selected[i]).data('tgl');
            logToConsole(`Batch [${i+1}/${selected.length}] : ${k}`);
            const res = await $.post('<?= base_url("laporan/paksa_selesai_ajax") ?>', { kodebooking: k, tanggal: t });
            if(res.status === 'success') { logToConsole(`OK`, 'success'); fetchTaskStatus(k); }
            else { logToConsole(`Gagal`, 'error'); }
        }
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
        const avg = arr => {
            let valid = arr.filter(v => v > 0);
            return valid.length ? valid.reduce((a, b) => a + b, 0) / valid.length : 0;
        };
        $('#avg_tunggu_poli').text(Math.round(avg(timeAccumulator.tunggu)) + 'm');
        $('#avg_layanan_poli').text(Math.round(avg(timeAccumulator.poli)) + 'm');
        $('#avg_farmasi').text(Math.round(avg(timeAccumulator.farmasi)) + 'm');
        let total = avg(timeAccumulator.tunggu) + avg(timeAccumulator.poli) + avg(timeAccumulator.farmasi);
        $('#avg_total').text(Math.round(total) + 'm');
    }

    function logToConsole(msg, type = 'info') {
        let color = type === 'success' ? '#00ff00' : (type === 'error' ? '#ff4444' : '#00ff00');
        $('#console_log').append(`<div class="console-line" style="color:${color}">[${new Date().toLocaleTimeString()}] ${msg}</div>`);
        $('#console_log').scrollTop($('#console_log')[0].scrollHeight);
    }

    function viewTask(kode) {
        new bootstrap.Modal('#modalTask').show();
        $('#modal_content_task').html('<div class="text-center p-3"><div class="spinner-border"></div></div>');
        $.post('<?= base_url("laporan/get_task_detail_ajax") ?>', { kodebooking: kode }, d => $('#modal_content_task').html(d));
    }

    function updateCronDashboard() {
        $.post('<?= base_url("laporan/get_cron_summary_ajax") ?>', res => {
            $('#cron_stat_success').text(res.success); $('#cron_stat_error').text(res.error);
            $('#last_cron_check').text('Update: ' + new Date().toLocaleTimeString());
            let feed = res.recent.map(l => `<div class="mb-1 border-bottom pb-1"><span class="fw-bold">[${l.created_at.split(' ')[1]}]</span> Booking ${l.kodebooking}: <span class="${l.hasil_sync=='success'?'text-success':'text-danger'}">${l.hasil_sync.toUpperCase()}</span></div>`).join('');
            $('#cron_live_feed').html(feed || 'Belum ada aktivitas hari ini.');
        });
    }
</script>

<?= $this->endSection() ?>