<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid mt-3">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Laporan Pendapatan Rajal per POS</h5>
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
                <div class="col-md-2">
                    <button type="button" class="btn btn-primary w-100" onclick="loadData()">
                        <i class="fas fa-filter me-1"></i> Proses
                    </button>
                </div>
                <div class="col-md-2">
                     <button type="button" class="btn btn-success w-100" onclick="exportExcel()">
                        <i class="fas fa-file-excel me-1"></i> Excel
                    </button>
                </div>
            </form>

            <!-- Tabel -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="tablePOS">
                    <thead class="table-dark text-center">
                        <tr>
                            <th rowspan="2" class="align-middle">POS</th>
                            <th colspan="3">RAJAL</th>
                        </tr>
                        <tr>
                            <th>BPJS</th>
                            <th>NON BPJS</th>
                            <th class="bg-warning text-dark">TOTAL</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                    <tfoot class="fw-bold bg-light">
                        <tr>
                            <td class="text-center">TOTAL KESELURUHAN</td>
                            <td class="text-end" id="foot_bpjs">0</td>
                            <td class="text-end" id="foot_non">0</td>
                            <td class="text-end bg-warning text-dark" id="foot_total">0</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let csrfName = '<?= csrf_token() ?>';
    let csrfHash = '<?= csrf_hash() ?>';

    $(document).ready(function() {
        loadData();
    });

    function loadData() {
        let tgl_awal = $('#tgl_awal').val();
        let tgl_akhir = $('#tgl_akhir').val();

        $('#tablePOS tbody').html('<tr><td colspan="4" class="text-center py-3">Memuat data...</td></tr>');

        $.ajax({
            url: '<?= base_url("pendapatan_rajal/getdata") ?>',
            method: 'POST',
            data: {
                [csrfName]: csrfHash,
                tgl_awal: tgl_awal,
                tgl_akhir: tgl_akhir
            },
            dataType: 'json',
            success: function(response) {
                if(response.token) csrfHash = response.token;
                renderTable(response.data);
            },
            error: function(xhr) {
                console.error(xhr);
                $('#tablePOS tbody').html('<tr><td colspan="4" class="text-center text-danger">Gagal memuat data.</td></tr>');
            }
        });
    }

    function renderTable(data) {
        let tbody = '';
        let sumBpjs = 0;
        let sumNon = 0;
        let sumTotal = 0;

        // List POS yang wajib muncul (meski 0) agar tabel rapi sesuai format
        const requiredPOS = [
                'IGD Tindakan', 'IGD Dokter', 
            'IGM Tindakan', 'IGM Dokter', 
            'Poli Tindakan', 'Poli Dokter'
        ];

        // Map data dari database ke object agar mudah diakses
        let dataMap = {};
        if(data) {
            data.forEach(row => {
                dataMap[row.POS] = {
                    bpjs: parseFloat(row.bpjs),
                    non: parseFloat(row.non_bpjs)
                };
            });
        }

        // Loop berdasarkan POS wajib
        requiredPOS.forEach(pos => {
            let val = dataMap[pos] || { bpjs: 0, non: 0 };
            let rowTotal = val.bpjs + val.non;

            sumBpjs += val.bpjs;
            sumNon += val.non;
            sumTotal += rowTotal;

            tbody += `<tr>
                <td class="fw-bold">${pos}</td>
                <td class="text-end">${formatRupiah(val.bpjs)}</td>
                <td class="text-end">${formatRupiah(val.non)}</td>
                <td class="text-end fw-bold bg-warning bg-opacity-25">${formatRupiah(rowTotal)}</td>
            </tr>`;
        });

        $('#tablePOS tbody').html(tbody);
        $('#foot_bpjs').text(formatRupiah(sumBpjs));
        $('#foot_non').text(formatRupiah(sumNon));
        $('#foot_total').text(formatRupiah(sumTotal));
    }

    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID', { style: 'decimal', minimumFractionDigits: 0 }).format(angka);
    }

    function exportExcel() {
        let table = document.getElementById("tablePOS");
        let html = table.outerHTML;
        let url = 'data:application/vnd.ms-excel,' + escape(html); 
        let link = document.createElement("a");
        link.href = url;
        link.download = "Pendapatan_Rajal_" + $('#tgl_awal').val() + ".xls";
        link.click();
    }
</script>
<?= $this->endSection() ?>