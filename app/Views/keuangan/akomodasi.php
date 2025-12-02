<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid mt-3">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-bed me-2"></i>Laporan Pendapatan Akomodasi (Kamar)</h5>
        </div>
        <div class="card-body">
            
            <!-- Filter -->
            <!-- Filter -->
            <form id="filterForm" class="row g-3 mb-4 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-bold">Tanggal Awal (Keluar)</label> <!-- Label Diubah -->
                    <input type="date" class="form-control" id="tgl_awal" value="<?= $tgl_awal ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Tanggal Akhir (Keluar)</label> <!-- Label Diubah -->
                    <input type="date" class="form-control" id="tgl_akhir" value="<?= $tgl_akhir ?>">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-success w-100" onclick="loadData()">
                        <i class="fas fa-filter me-1"></i> Tampilkan
                    </button>
                </div>
                <div class="col-md-2">
                     <button type="button" class="btn btn-outline-success w-100" onclick="exportExcel()">
                        <i class="fas fa-file-excel me-1"></i> Export Excel
                    </button>
                </div>
            </form>

            <!-- Tabel Laporan -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped" id="tableAkomodasi">
                    <thead class="table-dark text-center align-middle">
                        <tr>
                            <th width="5%">NO</th>
                            <th class="text-start">RUANGAN</th>
                            <th width="20%">BPJS</th>
                            <th width="20%">NON BPJS</th>
                            <th width="20%">TOTAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Data via AJAX -->
                    </tbody>
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="2" class="text-center">TOTAL KESELURUHAN</td>
                            <td class="text-end" id="foot_bpjs">0</td>
                            <td class="text-end" id="foot_non_bpjs">0</td>
                            <td class="text-end" id="foot_total">0</td>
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

        let btn = $('.btn-success');
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Loading...');
        
        // Loading state di tabel
        $('#tableAkomodasi tbody').html('<tr><td colspan="5" class="text-center py-4">Sedang memuat data...</td></tr>');

        $.ajax({
            url: '<?= base_url("akomodasi/getdata") ?>',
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
                btn.prop('disabled', false).html('<i class="fas fa-filter me-1"></i> Tampilkan');
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
                $('#tableAkomodasi tbody').html('<tr><td colspan="5" class="text-center text-danger">Gagal memuat data.</td></tr>');
                btn.prop('disabled', false).html('<i class="fas fa-filter me-1"></i> Tampilkan');
            }
        });
    }

    function renderTable(data) {
        let tbody = '';
        let sumBpjs = 0;
        let sumNonBpjs = 0;
        let sumTotal = 0;

        if (!data || data.length === 0) {
            tbody = '<tr><td colspan="5" class="text-center fw-bold text-muted py-4">Tidak ada data pada periode ini.</td></tr>';
        } else {
            data.forEach((row, index) => {
                let bpjs = parseFloat(row.total_bpjs);
                let nonBpjs = parseFloat(row.total_non_bpjs);
                let total = parseFloat(row.total_semua);

                sumBpjs += bpjs;
                sumNonBpjs += nonBpjs;
                sumTotal += total;

                tbody += `<tr>
                    <td class="text-center">${index + 1}</td>
                    <td class="fw-bold text-primary">${row.nm_bangsal}</td>
                    <td class="text-end">${formatRupiah(bpjs)}</td>
                    <td class="text-end">${formatRupiah(nonBpjs)}</td>
                    <td class="text-end fw-bold bg-light">${formatRupiah(total)}</td>
                </tr>`;
            });
        }

        $('#tableAkomodasi tbody').html(tbody);
        
        // Update Footer
        $('#foot_bpjs').text(formatRupiah(sumBpjs));
        $('#foot_non_bpjs').text(formatRupiah(sumNonBpjs));
        $('#foot_total').text(formatRupiah(sumTotal));
    }

    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID', { style: 'decimal', minimumFractionDigits: 0 }).format(angka);
    }

    function exportExcel() {
        // Fitur export sederhana (bisa dikembangkan menggunakan library PHPSpreadsheet di controller)
        let table = document.getElementById("tableAkomodasi");
        let html = table.outerHTML;
        let url = 'data:application/vnd.ms-excel,' + escape(html); 
        let link = document.createElement("a");
        link.href = url;
        link.download = "Laporan_Akomodasi_" + $('#tgl_awal').val() + ".xls";
        link.click();
    }
</script>
<?= $this->endSection() ?>