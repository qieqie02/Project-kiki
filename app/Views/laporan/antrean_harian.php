<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<style>
    /* Styling Statistik mirip Dashboard Java */
    .stat-box { 
        border-left: 5px solid; 
        background: #fff; 
        padding: 12px; 
        border-radius: 8px; 
        box-shadow: 0 2px 5px rgba(0,0,0,0.05); 
        margin-bottom: 10px; 
        transition: transform 0.2s;
    }
    .stat-box:hover { transform: translateY(-3px); }
    .stat-label { font-size: 0.8em; font-weight: bold; color: #666; text-transform: uppercase; display: block; margin-bottom: 5px; }
    .stat-value { font-size: 1.4em; font-weight: 800; color: #333; }
    
    /* Warna Kategori */
    .c-blue { border-color: #0d6efd; }      /* SEP */
    .c-orange { border-color: #fd7e14; }    /* Total Belum */
    .c-green { border-color: #198754; }     /* Total Selesai */
    .c-olive { border-color: #808000; }     /* JKN */
    .c-mjkn { border-color: #006400; }      /* Mobile JKN (Hijau Tua) */
    .c-teal { border-color: #20c997; }      /* Non JKN */
    
    /* Link Kode Booking */
    .booking-link { cursor: pointer; color: #0d6efd; text-decoration: none; font-weight: bold; }
    .booking-link:hover { text-decoration: underline; color: #004085; }
</style>

<div class="card shadow mb-4">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-calendar-check me-2"></i> Monitoring Antrean Per Tanggal (MJKN)</h5>
        <small class="bg-white text-success px-2 py-1 rounded fw-bold">Live Bridging</small>
    </div>
    <div class="card-body">

        <!-- FILTER FORM -->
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
                <button class="btn btn-success w-100 fw-bold shadow-sm" onclick="getData()">
                    <i class="fas fa-search me-1"></i> Tampilkan
                </button>
            </div>
            <div class="col-md-4 text-end">
                <div id="loading" style="display:none;" class="text-primary fw-bold">
                    <div class="spinner-border spinner-border-sm me-1" role="status"></div> 
                    <span id="loading_text">Mengambil data BPJS...</span>
                </div>
            </div>
        </div>

        <!-- PANEL STATISTIK (BARIS 1: UMUM) -->
        <div class="row g-2 mb-2">
            <div class="col-6 col-md-2">
                <div class="stat-box c-blue">
                    <span class="stat-label">SEP Terbit (Lokal)</span>
                    <span class="stat-value text-primary" id="val_sep">0</span>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="stat-box c-orange">
                    <span class="stat-label">Total Belum</span>
                    <span class="stat-value text-warning" id="val_tot_belum">0</span>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="stat-box c-green">
                    <span class="stat-label">Total Selesai</span>
                    <span class="stat-value text-success" id="val_tot_selesai">0</span>
                </div>
            </div>
        </div>

        <!-- PANEL STATISTIK (BARIS 2: DETAIL) -->
        <div class="row g-2 mb-4">
            <!-- JKN -->
            <div class="col-6 col-md-2">
                <div class="stat-box c-olive">
                    <span class="stat-label" style="color: #808000;">JKN Belum</span>
                    <span class="stat-value" id="val_jkn_belum">0</span>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="stat-box c-olive">
                    <span class="stat-label" style="color: #808000;">JKN Selesai</span>
                    <span class="stat-value" id="val_jkn_selesai">0</span> 
                    <small id="pct_jkn" class="fw-bold text-muted ms-1 small">(0%)</small>
                </div>
            </div>
            
            <!-- MOBILE JKN -->
            <div class="col-6 col-md-2">
                <div class="stat-box c-mjkn">
                    <span class="stat-label" style="color: #006400;">MJKN Belum</span>
                    <span class="stat-value" id="val_mjkn_belum">0</span>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="stat-box c-mjkn">
                    <span class="stat-label" style="color: #006400;">MJKN Selesai</span>
                    <span class="stat-value" id="val_mjkn_selesai">0</span>
                    <small id="pct_mjkn" class="fw-bold text-muted ms-1 small">(0%)</small>
                </div>
            </div>

            <!-- NON JKN -->
            <div class="col-6 col-md-2">
                <div class="stat-box c-teal">
                    <span class="stat-label" style="color: #20c997;">Non JKN Belum</span>
                    <span class="stat-value" id="val_non_belum">0</span>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="stat-box c-teal">
                    <span class="stat-label" style="color: #20c997;">Non JKN Selesai</span>
                    <span class="stat-value" id="val_non_selesai">0</span>
                </div>
            </div>
        </div>

        <!-- TABEL DATA -->
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle small" id="tableData">
                <thead class="table-dark text-center">
                    <tr>
                        <th width="3%">No</th>
                        <th>Kode Booking</th>
                        <th>Tanggal</th>
                        <th>Poli</th>
                        <th>Dokter</th>
                        <th>No RM</th>
                        <th>No HP</th>
                        <th>Sumber</th>
                        <th width="5%">JKN?</th>
                        <th width="5%">Antrean</th>
                        <th>Est. Layani</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td colspan="12" class="text-center py-5 text-muted">Silahkan pilih periode tanggal dan klik Tampilkan.</td></tr>
                </tbody>
            </table>
        </div>
        <div class="mt-2 text-muted small d-flex justify-content-between">
            <span>Menampilkan data: <span id="total_record" class="fw-bold text-dark">0</span> Baris</span>
            <span>* Klik Kode Booking untuk melihat Detail Task ID</span>
        </div>
    </div>
</div>

<!-- MODAL DETAIL TASK ID -->
<<!-- MODAL DETAIL TASK ID & UPDATE MANUAL -->
<div class="modal fade" id="modalTask" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-list-ul me-2"></i> Detail & Update Task ID</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body">
                <!-- Info Kode Booking -->
                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                    <span class="fs-5">Booking: <span id="view_kodebooking" class="fw-bold text-primary"></span></span>
                    <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#formManual">
                        <i class="fas fa-edit me-1"></i> Input Manual
                    </button>
                </div>

                <!-- FORM UPDATE MANUAL (Hidden by default) -->
                <div class="collapse mb-3" id="formManual">
                    <div class="card card-body bg-light border-primary">
                        <h6 class="fw-bold text-primary mb-2">Kirim Task ID Manual</h6>
                        <div class="row g-2 align-items-end">
                            <div class="col-md-4">
                                <label class="small fw-bold">Pilih Task ID</label>
                                <select id="input_taskid" class="form-select form-select-sm">
                                    <option value="1">1 - Check In</option>
                                    <option value="2">2 - Panggil Poli</option>
                                    <option value="3">3 - Mulai Periksa</option>
                                    <option value="4">4 - Selesai Periksa</option>
                                    <option value="5">5 - Mulai Farmasi</option>
                                    <option value="6">6 - Selesai Farmasi</option>
                                    <option value="7">7 - Ambil Obat</option>
                                    <option value="99">99 - Batal</option>
                                </select>
                            </div>
                            <div class="col-md-5">
                                <label class="small fw-bold">Waktu (WIB)</label>
                                <!-- Default value diisi JS -->
                                <input type="datetime-local" id="input_waktu" class="form-control form-control-sm">
                            </div>
                            <div class="col-md-3">
                                <button onclick="sendTaskManual()" id="btn_send_manual" class="btn btn-primary btn-sm w-100 fw-bold">
                                    <i class="fas fa-paper-plane me-1"></i> Kirim
                                </button>
                            </div>
                        </div>
                        <div id="msg_manual" class="mt-2 small fw-bold"></div>
                    </div>
                </div>

                <!-- TABEL RIWAYAT (Hasil AJAX) -->
                <div id="modal_content_task">
                    <!-- Loading state -->
                </div>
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
    // ... (Variabel stats dan fungsi resetUI, updateStatsUI, getData biarkan tetap sama seperti sebelumnya) ...
    // ... (Hanya tambahkan/update bagian ViewTask dan SendTaskManual di bawah ini) ...

    // FUNGSI BUKA MODAL
    function viewTask(kodebooking) {
        $('#view_kodebooking').text(kodebooking);
        
        // Reset Form Manual
        $('#formManual').collapse('hide');
        $('#msg_manual').html('');
        $('#input_taskid').val('3'); // Default task 3
        
        // Set Default Waktu ke Sekarang
        let now = new Date();
        now.setMinutes(now.getMinutes() - now.getTimezoneOffset()); // Adjust timezone local
        $('#input_waktu').val(now.toISOString().slice(0,16));

        // Loading
        $('#modal_content_task').html(`
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status"></div>
                <p class="mt-2 text-muted">Sedang mengambil riwayat Task ID...</p>
            </div>
        `);

        var myModal = new bootstrap.Modal(document.getElementById('modalTask'));
        myModal.show();

        loadTaskDetail(kodebooking);
    }

    // LOAD DETAIL (Dipisah agar bisa direfresh)
    function loadTaskDetail(kodebooking) {
        $.post('<?= base_url("laporan/get_task_detail") ?>', { kodebooking: kodebooking })
            .done(function(data) {
                $('#modal_content_task').html(data);
            })
            .fail(function() {
                $('#modal_content_task').html('<div class="alert alert-danger">Gagal menghubungi server lokal.</div>');
            });
    }

    // FUNGSI KIRIM MANUAL
    function sendTaskManual() {
        let kode = $('#view_kodebooking').text();
        let task = $('#input_taskid').val();
        let waktu = $('#input_waktu').val();
        let btn = $('#btn_send_manual');

        if(kode === '' || waktu === '') {
            alert('Data tidak lengkap'); return;
        }

        // Loading Button
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
        $('#msg_manual').html('');

        $.post('<?= base_url("laporan/update_task_bpjs") ?>', { 
            kodebooking: kode, 
            taskid: task, 
            waktu: waktu 
        })
        .done(function(res) {
            if(res.status === 'success') {
                $('#msg_manual').html('<span class="text-success"><i class="fas fa-check"></i> '+res.message+'</span>');
                // Refresh Tabel Riwayat di bawahnya
                loadTaskDetail(kode);
            } else {
                $('#msg_manual').html('<span class="text-danger"><i class="fas fa-times"></i> '+res.message+'</span>');
            }
        })
        .fail(function() {
            $('#msg_manual').html('<span class="text-danger">Gagal koneksi server.</span>');
        })
        .always(function() {
            btn.prop('disabled', false).html('<i class="fas fa-paper-plane me-1"></i> Kirim');
        });
    }
    

<!-- JAVASCRIPT -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // --- 1. VARIABEL GLOBAL STATISTIK ---
    let stats = {
        sep: 0, tot_belum: 0, tot_selesai: 0,
        jkn_belum: 0, jkn_selesai: 0,
        mjkn_belum: 0, mjkn_selesai: 0,
        non_belum: 0, non_selesai: 0
    };

    // --- 2. FUNGSI RESET TAMPILAN ---
    function resetUI() {
        stats = { sep: 0, tot_belum: 0, tot_selesai: 0, jkn_belum: 0, jkn_selesai: 0, mjkn_belum: 0, mjkn_selesai: 0, non_belum: 0, non_selesai: 0 };
        updateStatsUI();
        $('#tableData tbody').html('');
        $('#total_record').text('0');
    }

    // --- 3. FUNGSI UPDATE ANGKA STATISTIK ---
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

        // Hitung % Capaian (Pembagi adalah Jumlah SEP Lokal)
        // Rumus: (Jumlah Selesai / Jumlah SEP) * 100
        let pct_jkn = (stats.sep > 0) ? (stats.jkn_selesai / stats.sep * 100).toFixed(0) : 0;
        let pct_mjkn = (stats.sep > 0) ? (stats.mjkn_selesai / stats.sep * 100).toFixed(0) : 0;

        $('#pct_jkn').text('(' + pct_jkn + '%)');
        $('#pct_mjkn').text('(' + pct_mjkn + '%)');
    }

    // --- 4. FUNGSI UTAMA (LOOPING TANGGAL) ---
    async function getData() {
        let tgl1 = $('#tgl_awal').val();
        let tgl2 = $('#tgl_akhir').val();
        let statusFilter = $('#status_filter').val();

        if (tgl1 > tgl2) {
            alert('Tanggal awal tidak boleh lebih besar dari tanggal akhir');
            return;
        }

        $('#loading').show();
        resetUI();

        // A. Ambil Total SEP Dulu (Sekali saja)
        try {
            const sepRes = await $.post('<?= base_url("laporan/get_total_sep") ?>', { tgl_awal: tgl1, tgl_akhir: tgl2 });
            stats.sep = parseInt(sepRes.total_sep);
            updateStatsUI();
        } catch (error) {
            console.error("Gagal ambil SEP", error);
        }

        // B. Loop Tanggal (Recursive Async)
        let currentDt = new Date(tgl1);
        let endDt = new Date(tgl2);
        let globalNo = 1;

        async function processDate(dt) {
            // Cek jika sudah lewat tanggal akhir
            if (dt > endDt) {
                $('#loading').hide();
                if(globalNo == 1) {
                    $('#tableData tbody').html('<tr><td colspan="12" class="text-center py-4 text-muted">Tidak ada data ditemukan pada periode ini.</td></tr>');
                }
                return;
            }

            let dateStr = dt.toISOString().split('T')[0];
            $('#loading_text').text('Mengambil data tanggal ' + dateStr + '...');
            
            try {
                const res = await $.post('<?= base_url("laporan/get_antrean_harian") ?>', { 
                    tanggal: dateStr, 
                    status: statusFilter 
                });

                // Cek Error Metadata
                if(res.metadata && res.metadata.code != 200) {
                    console.warn(`BPJS Error [${dateStr}]: ${res.metadata.message}`);
                }

                // Update Statistik
                if (res.stats) {
                    stats.tot_belum += res.stats.tot_belum;
                    stats.tot_selesai += res.stats.tot_selesai;
                    stats.jkn_belum += res.stats.jkn_belum;
                    stats.jkn_selesai += res.stats.jkn_selesai;
                    stats.mjkn_belum += res.stats.mjkn_belum;
                    stats.mjkn_selesai += res.stats.mjkn_selesai;
                    stats.non_belum += res.stats.umum_belum;
                    stats.non_selesai += res.stats.umum_selesai;
                    updateStatsUI();
                }

                // Render Baris Tabel
                if (res.rows && Array.isArray(res.rows) && res.rows.length > 0) {
                    let rowsHtml = '';
                    res.rows.forEach(r => {
                        let colorClass = '';
                        if(r.status === 'Belum dilayani') colorClass = 'text-danger fw-bold';
                        else if(r.status === 'Sedang dilayani') colorClass = 'text-primary fw-bold';
                        else if(r.status === 'Selesai dilayani') colorClass = 'text-success fw-bold';
                        else if(r.status === 'Batal') colorClass = 'text-muted text-decoration-line-through';

                        rowsHtml += `<tr>
                            <td class="text-center">${globalNo++}</td>
                            <td>
                                <a class="booking-link" onclick="viewTask('${r.kodebooking}')">
                                    ${r.kodebooking} <i class="fas fa-search small"></i>
                                </a>
                            </td>
                            <td class="text-center">${r.tanggal}</td>
                            <td>${r.kodepoli}</td>
                            <td>${r.kodedokter}</td>
                            <td>${r.norekammedis}</td>
                            <td>${r.nohp}</td>
                            <td>${r.sumberdata}</td>
                            <td class="text-center">${r.ispeserta}</td>
                            <td class="text-center fw-bold fs-5">${r.noantrean}</td>
                            <td class="text-center">${r.estimasidilayani}</td>
                            <td class="${colorClass}">${r.status}</td>
                        </tr>`;
                    });
                    $('#tableData tbody').append(rowsHtml);
                    $('#total_record').text((globalNo - 1));
                }

            } catch (err) {
                console.error("Error fetching date: " + dateStr, err);
            }

            // Lanjut ke hari berikutnya
            dt.setDate(dt.getDate() + 1);
            processDate(dt);
        }

        // Mulai Proses
        processDate(currentDt);
    }

    // --- 5. FUNGSI MENAMPILKAN MODAL TASK ID ---
    function viewTask(kodebooking) {
        $('#view_kodebooking').text(kodebooking);
        
        // Tampilkan Loading di dalam Modal
        $('#modal_content_task').html(`
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status"></div>
                <p class="mt-2 text-muted">Sedang mengambil riwayat Task ID...</p>
            </div>
        `);

        // Buka Modal
        var myModal = new bootstrap.Modal(document.getElementById('modalTask'));
        myModal.show();

        // Request AJAX ke Controller
        $.post('<?= base_url("laporan/get_task_detail") ?>', { kodebooking: kodebooking })
            .done(function(data) {
                $('#modal_content_task').html(data);
            })
            .fail(function() {
                $('#modal_content_task').html('<div class="alert alert-danger">Gagal menghubungi server lokal.</div>');
            });
    }
</script>

<?= $this->endSection() ?>