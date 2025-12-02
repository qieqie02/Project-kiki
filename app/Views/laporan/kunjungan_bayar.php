<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid mt-3">
    <div class="card shadow-sm">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0"><i class="fas fa-users me-2"></i>Kunjungan Pasien Berdasarkan Cara Bayar</h5>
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
                    <label class="form-label fw-bold">Jenis Rawat</label>
                    <select class="form-select" id="jenis_rawat">
                        <option value="semua">Semua (Ralan + Ranap)</option>
                        <option value="ralan">Rawat Jalan</option>
                        <option value="ranap">Rawat Inap</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="button" class="btn btn-info text-white w-100 fw-bold" onclick="loadData()">
                        <i class="fas fa-sync me-1"></i> Tampilkan Data
                    </button>
                </div>
            </form>

            <div class="row">
                <!-- Tabel -->
                <div class="col-md-6">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped" id="tableData">
                            <thead class="table-dark text-center">
                                <tr>
                                    <th width="10%">No</th>
                                    <th>Cara Bayar / Jaminan</th>
                                    <th width="25%">Jumlah Pasien</th>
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
                <div class="col-md-6">
                    <div class="card border-0">
                        <div class="card-body">
                            <canvas id="myChart" style="max-height: 400px;"></canvas>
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
    let myChart = null; // Variabel global chart

    $(document).ready(function() {
        loadData();
    });

    function loadData() {
        let tgl_awal = $('#tgl_awal').val();
        let tgl_akhir = $('#tgl_akhir').val();
        let jenis = $('#jenis_rawat').val();

        $('#tableData tbody').html('<tr><td colspan="3" class="text-center py-3">Loading...</td></tr>');

        $.ajax({
            url: '<?= base_url("kunjungan_bayar/getdata") ?>',
            method: 'POST',
            data: {
                [csrfName]: csrfHash,
                tgl_awal: tgl_awal,
                tgl_akhir: tgl_akhir,
                jenis_rawat: jenis
            },
            dataType: 'json',
            success: function(response) {
                if(response.token) csrfHash = response.token;
                renderTable(response.data);
                renderChart(response.chart);
            },
            error: function(xhr) {
                console.error(xhr);
                $('#tableData tbody').html('<tr><td colspan="3" class="text-center text-danger">Gagal memuat data.</td></tr>');
            }
        });
    }

    function renderTable(data) {
        let tbody = '';
        let total = 0;

        if (!data || data.length === 0) {
            tbody = '<tr><td colspan="3" class="text-center text-muted py-3">Tidak ada data.</td></tr>';
        } else {
            data.forEach((row, index) => {
                let jml = parseInt(row.jumlah);
                total += jml;

                tbody += `<tr>
                    <td class="text-center">${index + 1}</td>
                    <td class="fw-bold text-primary">${row.cara_bayar}</td>
                    <td class="text-center fw-bold">${jml.toLocaleString()}</td>
                </tr>`;
            });
        }

        $('#tableData tbody').html(tbody);
        $('#total_pasien').text(total.toLocaleString());
    }

    function renderChart(chartData) {
        const ctx = document.getElementById('myChart').getContext('2d');
        
        // Hapus chart lama jika ada
        if (myChart) {
            myChart.destroy();
        }

        myChart = new Chart(ctx, {
            type: 'doughnut', // Bisa ganti 'pie' atau 'bar'
            data: chartData,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    },
                    title: {
                        display: true,
                        text: 'Persentase Kunjungan per Cara Bayar'
                    }
                }
            }
        });
    }
</script>
<?= $this->endSection() ?>