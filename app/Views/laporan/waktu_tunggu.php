<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    :root {
        --primary-grad: linear-gradient(135deg, #0d47a1 0%, #42a5f5 100%);
        --success-grad: linear-gradient(135deg, #1b5e20 0%, #66bb6a 100%);
        --info-grad: linear-gradient(135deg, #006064 0%, #00acc1 100%);
    }
    .card { border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
    .stat-card { color: white; padding: 1.5rem; position: relative; overflow: hidden; }
    .stat-icon { position: absolute; right: 10px; bottom: 10px; font-size: 3rem; opacity: 0.2; }
    
    .chart-scroll-container { max-height: 500px; overflow-y: auto; overflow-x: hidden; border: 1px solid #f1f5f9; border-radius: 8px; }

    .table-detail thead th { 
        background-color: #f1f5f9; 
        font-size: 10px; 
        text-transform: uppercase; 
        text-align: center;
        padding: 12px 5px;
        color: #475569;
        position: sticky; top: 0; z-index: 10;
    }
    .table-detail tbody td { font-size: 11px; padding: 10px 5px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; }
    .badge-time { font-family: 'Consolas', monospace; font-weight: bold; color: #1e293b; background: #e2e8f0; padding: 2px 6px; border-radius: 4px; }
    .late-text { color: #dc2626; font-weight: 800; }
    .ontime-text { color: #16a34a; font-weight: 700; }
</style>

<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold text-dark mb-0">Dashboard Efisiensi Pelayanan 21 Poliklinik</h4>
        <div class="badge bg-primary px-3 py-2" id="status_filter">Menampilkan: Semua Data Poli Utama</div>
    </div>

    <!-- FILTER SECTION -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body py-3">
            <form id="filterForm" class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Tgl Awal</label>
                    <input type="date" class="form-control form-control-sm" id="tgl_awal" value="<?= $tgl_awal ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Tgl Akhir</label>
                    <input type="date" class="form-control form-control-sm" id="tgl_akhir" value="<?= $tgl_akhir ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Poliklinik</label>
                    <select class="form-select form-select-sm select2" id="kd_poli">
                        <option value="ALL">-- Seluruh Poli Utama --</option>
                        <?php foreach($list_poli as $p): ?>
                            <?php if(in_array($p['kd_poli'], ['KPSK','PAKU','PANAK','PBEDA','PBM','PFISI','PGIGI','PGIHI','PGIZI','PGTR','PJANT','PJIWA','PMATA','POBGY','PPARU','PSARA','PSPD','PSPK','PTHT','PTULA','PVCT'])): ?>
                                <option value="<?= $p['kd_poli'] ?>"><?= $p['nm_poli'] ?></option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Dokter</label>
                    <select class="form-select form-select-sm select2" id="kd_dokter">
                        <option value="">Semua Dokter</option>
                        <?php foreach($list_dokter as $d): ?>
                            <option value="<?= $d['nm_dokter'] ?>"><?= $d['nm_dokter'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-dark btn-sm w-100 fw-bold" onclick="loadData()">
                        <i class="fas fa-filter me-1"></i> PROSES
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- SUMMARY -->
    <div class="row g-3 mb-4 text-center">
        <div class="col-md-4">
            <div class="card stat-card" style="background: var(--primary-grad);">
                <div class="stat-label">Rerata Tunggu Dokter</div>
                <div class="stat-value" id="avg_dokter">0</div>
                <i class="fas fa-user-md stat-icon"></i>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card" style="background: var(--success-grad);">
                <div class="stat-label">Rerata Validasi Farmasi</div>
                <div class="stat-value" id="avg_farmasi">0</div>
                <i class="fas fa-pills stat-icon"></i>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card" style="background: var(--info-grad);">
                <div class="stat-label">Total Pasien Terlayani</div>
                <div class="stat-value" id="total_records">0</div>
                <i class="fas fa-users stat-icon"></i>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3 border-0">
                    <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-chart-bar me-2 text-primary"></i>Grafik Performa Dokter</h6>
                </div>
                <div class="card-body">
                    <div class="chart-scroll-container">
                        <div id="doctorChart"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3 border-0">
                    <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-list-ol me-2 text-success"></i>Rank Rerata Pelayanan</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive" style="max-height: 480px;">
                        <table class="table table-hover mb-0" id="tableBreakdown">
                            <thead class="sticky-top bg-light small">
                                <tr>
                                    <th class="ps-3">Nama Dokter</th>
                                    <th class="text-center">Dr</th>
                                    <th class="text-center">Far</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- DETAIL TABLE -->
    <div class="card shadow-sm">
        <div class="card-header bg-white py-3 border-0">
            <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-history me-2 text-info"></i>Log Pelayanan Pasien Detail</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive" style="max-height: 600px;">
                <table class="table table-detail mb-0" id="tableWaktu">
                    <thead>
                        <tr>
                            <th class="text-start ps-3">Nama Pasien / Poliklinik</th>
                            <th>Reg</th>
                            <th>Prwat</th>
                            <th>Dokter</th>
                            <th>Resep</th>
                            <th>Valid</th>
                            <th class="bg-light">Wait Dr</th>
                            <th class="bg-light">Wait Far</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
    var csrfName = '<?= csrf_token() ?>';
    var csrfHash = '<?= csrf_hash() ?>';
    var doctorChart;

    const allowedPoliCodes = ['KPSK','PAKU','PANAK','PBEDA','PBM','PFISI','PGIGI','PGIHI','PGIZI','PGTR','PJANT','PJIWA','PMATA','POBGY','PPARU','PSARA','PSPD','PSPK','PTHT','PTULA','PVCT'];

    $(document).ready(function() {
        $('.select2').select2({ theme: 'bootstrap-5', width: '100%' });
        initChart();
        loadData();
    });

    // FUNGSI KONVERSI MENIT KE JAM
    function formatTime(minutes) {
        if (!minutes || minutes === 0) return "0 m";
        minutes = parseInt(minutes);
        if (minutes < 60) return minutes + " m";
        let h = Math.floor(minutes / 60);
        let m = minutes % 60;
        return h + "j " + (m > 0 ? m + "m" : "");
    }

    function initChart() {
        const options = {
            series: [],
            chart: { type: 'bar', height: 400, toolbar: { show: false } },
            plotOptions: { bar: { horizontal: true, borderRadius: 3, barHeight: '70%' } },
            colors: ['#0d47a1', '#10b981'],
            dataLabels: { enabled: true, formatter: (val) => val + 'm', style: { fontSize: '9px' } },
            xaxis: { categories: [] },
            legend: { position: 'top' }
        };
        doctorChart = new ApexCharts(document.querySelector("#doctorChart"), options);
        doctorChart.render();
    }

    function loadData() {
        $('#tableWaktu tbody').html('<tr><td colspan="8" class="text-center py-5"><div class="spinner-border text-primary"></div></td></tr>');
        
        let selPoli = $('#kd_poli').val();
        let selDokter = $('#kd_dokter').val();

        $.ajax({
            url: '<?= base_url("waktu_tunggu/getdata") ?>',
            method: 'POST',
            data: {
                [csrfName]: csrfHash,
                tgl_awal: $('#tgl_awal').val(),
                tgl_akhir: $('#tgl_akhir').val(),
                kd_poli: selPoli === 'ALL' ? '' : selPoli,
                kd_dokter: selDokter
            },
            dataType: 'json',
            success: function(res) {
                if(res.token) csrfHash = res.token;

                // --- LOGIKA FILTERING KETAT ---
                let filteredData = res.data.filter(item => {
                    // 1. Cek apakah poli termasuk 21 poli utama
                    let isAllowed = false;
                    if(item.kd_poli) {
                        isAllowed = allowedPoliCodes.includes(item.kd_poli);
                    } else {
                        // Fallback jika backend tidak kirim kd_poli
                        let name = item.nm_poli.toUpperCase();
                        isAllowed = !name.includes("GAWAT DARURAT") && !name.includes("PENUNJANG") && !name.includes("AMBULANCE");
                    }

                    // 2. Cek filter pilihan user (Poli & Dokter)
                    let matchPoli = (selPoli === 'ALL' || item.kd_poli === selPoli);
                    let matchDokter = (selDokter === '' || item.nm_dokter === selDokter);

                    return isAllowed && matchPoli && matchDokter;
                });

                renderAll(filteredData);
            }
        });
    }

    function renderAll(data) {
        if(data.length === 0) {
            $('#avg_dokter, #avg_farmasi').text('0');
            $('#total_records').text('0');
            $('#tableWaktu tbody, #tableBreakdown tbody').html('<tr><td colspan="10" class="text-center">Tidak ada data</td></tr>');
            doctorChart.updateSeries([]);
            return;
        }

        // 1. Statistik Per Dokter (Grouping)
        let docGroup = {};
        data.forEach(i => {
            if(!docGroup[i.nm_dokter]) docGroup[i.nm_dokter] = { dr: [], far: [] };
            docGroup[i.nm_dokter].dr.push(parseInt(i.tunggu_dokter) || 0);
            docGroup[i.nm_dokter].far.push(parseInt(i.tunggu_farmasi) || 0);
        });

        let breakdownHtml = '';
        let chartCats = []; let chartDr = []; let chartFar = [];

        Object.keys(docGroup).sort().forEach(name => {
            let s = docGroup[name];
            let aDr = Math.round(s.dr.reduce((a,b)=>a+b,0) / s.dr.length);
            let aFar = Math.round(s.far.reduce((a,b)=>a+b,0) / s.far.length);

            breakdownHtml += `<tr>
                <td class="ps-3 fw-bold text-dark">${name}</td>
                <td class="text-center ${aDr > 60 ? 'late-text' : 'ontime-text'}">${formatTime(aDr)}</td>
                <td class="text-center text-info">${formatTime(aFar)}</td>
            </tr>`;

            chartCats.push(name.substring(0, 15)); chartDr.push(aDr); chartFar.push(aFar);
        });

        // 2. Update UI Global & Chart
        $('#total_records').text(data.length);
        $('#tableBreakdown tbody').html(breakdownHtml);
        
        let dynamicHeight = Math.max(400, chartCats.length * 40);
        doctorChart.updateOptions({ xaxis: { categories: chartCats }, chart: { height: dynamicHeight } });
        doctorChart.updateSeries([{ name: 'Tunggu Dr', data: chartDr }, { name: 'Wait Far', data: chartFar }]);

        // 3. Update Summary Cards (Global Average)
        let gAvgDr = Math.round(data.reduce((a,b)=>a+(parseInt(b.tunggu_dokter)||0),0) / data.length);
        let gAvgFar = Math.round(data.reduce((a,b)=>a+(parseInt(b.tunggu_farmasi)||0),0) / data.length);
        $('#avg_dokter').html(formatTime(gAvgDr));
        $('#avg_farmasi').html(formatTime(gAvgFar));

        // 4. Render Detail Table
        let detailHtml = '';
        data.forEach(row => {
            detailHtml += `<tr>
                <td class="ps-3">
                    <div class="fw-bold text-dark">${row.nm_pasien}</div>
                    <div class="badge-poli">${row.nm_poli.replace('KLINIK SPS ', '')}</div>
                </td>
                <td class="text-center"><span class="badge-time">${row.jam_reg.substring(0,5)}</span></td>
                <td class="text-center"><span class="badge-time">${row.jam_perawat ? row.jam_perawat.substring(0,5) : '-'}</span></td>
                <td class="text-center"><span class="badge-time">${row.jam_dokter ? row.jam_dokter.substring(0,5) : '-'}</span></td>
                <td class="text-center"><span class="badge-time">${row.jam_resep_masuk ? row.jam_resep_masuk.substring(0,5) : '-'}</span></td>
                <td class="text-center"><span class="badge-time">${row.jam_penyerahan_obat ? row.jam_penyerahan_obat.substring(0,5) : '-'}</span></td>
                <td class="text-center ${parseInt(row.tunggu_dokter) > 60 ? 'late-text' : 'ontime-text'}">${formatTime(row.tunggu_dokter)}</td>
                <td class="text-center ${parseInt(row.tunggu_farmasi) > 45 ? 'late-text' : 'ontime-text'}">${formatTime(row.tunggu_farmasi)}</td>
            </tr>`;
        });
        $('#tableWaktu tbody').html(detailHtml);
    }
</script>
<?= $this->endSection() ?>