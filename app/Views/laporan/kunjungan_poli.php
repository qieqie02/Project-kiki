<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid mt-3">
    <div class="card shadow-sm">
        <div class="card-header bg-purple text-white" style="background-color: #6f42c1;">
            <h5 class="mb-0"><i class="fas fa-clinic-medical me-2"></i>Laporan Kunjungan Per Poli / Ruangan</h5>
        </div>
        <div class="card-body">
            
            <!-- Filter -->
            <form id="filterForm" class="row g-3 mb-4 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-bold">Tanggal Awal</label>
                    <input type="date" class="form-control" id="tgl_awal" value="<?= $tgl_awal ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Tanggal Akhir</label>
                    <input type="date" class="form-control" id="tgl_akhir" value="<?= $tgl_akhir ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Jenis Layanan</label>
                    <select class="form-select" id="jenis">
                        <option value="ralan">Rawat Jalan (Per Poli)</option>
                        <option value="ranap">Rawat Inap (Per Ruangan)</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="button" class="btn btn-primary w-100 fw-bold" onclick="loadData()">
                        <i class="fas fa-sync me-1"></i> Tampilkan Data
                    </button>
                </div>
            </form>

            <div class="row">
                <!-- Tabel -->
                <div class="col-md-5">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped" id="tableData">
                            <thead class="table-dark text-center">
                                <tr>
                                    <th width="10%">No</th>
                                    <th id="th_unit">Nama Poli / Ruangan</th>
                                    <th width="25%">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                            <tfoot class="fw-bold bg-light">
                                <tr>
                                    <td colspan="2" class="text-end">TOTAL</td>
                                    <td class="text-center" id="total_pasien">0</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- Grafik -->
                <div class="col-md-7">
                    <div class="card border-0">
                        <div class="card-body">
                            <canvas id="myChart" style="max-height: 450px;"></canvas>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let csrfName = '<?= csrf_token() ?>';
    let csrfHash = '<?= csrf_hash() ?>';
    let myChart = null;

    $(document).ready(function() {
        loadData();
    });

    function loadData() {
        let tgl_awal = $('#tgl_awal').val();
        let tgl_akhir = $('#tgl_akhir').val();
        let jenis = $('#jenis').val();

        // Update Header Tabel
        $('#th_unit').text(jenis === 'ralan' ? 'Nama Poliklinik' : 'Nama Ruangan/Bangsal');
        $('#tableData tbody').html('<tr><td colspan="3" class="text-center py-3">Loading...</td></tr>');

        $.ajax({
            url: '<?= base_url("kunjungan_poli/getdata") ?>',
            method: 'POST',
            data: {
                [csrfName]: csrfHash,
                tgl_awal: tgl_awal,
                tgl_akhir: tgl_akhir,
                jenis: jenis
            },
            dataType: 'json',
            success: function(response) {
                if(response.token) csrfHash = response.token;
                renderTable(response.data, jenis);
                renderChart(response.chart, jenis);
            },
            error: function(xhr) {
                console.error(xhr);
                $('#tableData tbody').html('<tr><td colspan="3" class="text-center text-danger">Gagal memuat data.</td></tr>');
            }
        });
    }

    function renderTable(data, jenis) {
        let tbody = '';
        let total = 0;

        if (!data || data.length === 0) {
            tbody = '<tr><td colspan="3" class="text-center text-muted py-3">Tidak ada data.</td></tr>';
        } else {
            data.forEach((row, index) => {
                let jml = parseInt(row.jumlah);
                total += jml;
                let namaUnit = (jenis === 'ralan') ? row.nm_poli : row.nm_bangsal;

                tbody += `<tr>
                    <td class="text-center">${index + 1}</td>
                    <td class="fw-bold text-dark">${namaUnit}</td>
                    <td class="text-center fw-bold">${jml.toLocaleString()}</td>
                </tr>`;
            });
        }

        $('#tableData tbody').html(tbody);
        $('#total_pasien').text(total.toLocaleString());
    }

    function renderChart(chartData, jenis) {
        const ctx = document.getElementById('myChart').getContext('2d');
        
        if (myChart) {
            myChart.destroy();
        }

        myChart = new Chart(ctx, {
            type: 'bar', 
            data: chartData,
            options: {
                indexAxis: 'y', // Horizontal Bar Chart agar nama poli panjang tetap terbaca
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    title: {
                        display: true,
                        text: 'Statistik Kunjungan ' + (jenis === 'ralan' ? 'Rawat Jalan' : 'Rawat Inap')
                    }
                }
            }
        });
    }
</script>
<?= $this->endSection() ?>