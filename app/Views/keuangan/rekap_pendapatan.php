<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid mt-3">
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0"><i class="fas fa-money-check-alt me-2"></i>Rekapitulasi Pendapatan Total</h5>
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
                        <i class="fas fa-sync me-1"></i> Proses
                    </button>
                </div>
                <div class="col-md-2">
                     <button type="button" class="btn btn-success w-100" onclick="exportExcel()">
                        <i class="fas fa-file-excel me-1"></i> Export
                    </button>
                </div>
            </form>

            <!-- Tabel -->
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="tableRekap">
                    <thead class="table-secondary text-center align-middle">
                        <tr>
                            <th width="5%">NO</th>
                            <th class="text-start">POS PENDAPATAN</th>
                            <th width="20%">BPJS</th>
                            <th width="20%">NON BPJS</th>
                            <th width="20%" class="bg-warning">TOTAL</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                    <tfoot class="fw-bold bg-light">
                        <tr>
                            <td colspan="2" class="text-center">TOTAL KESELURUHAN</td>
                            <td class="text-end" id="foot_bpjs">0</td>
                            <td class="text-end" id="foot_non">0</td>
                            <td class="text-end bg-warning" id="foot_total">0</td>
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

        $('#tableRekap tbody').html('<tr><td colspan="5" class="text-center py-4"><i class="fas fa-spinner fa-spin"></i> Sedang menghitung data... (Mohon tunggu)</td></tr>');

        $.ajax({
            url: '<?= base_url("rekap_pendapatan/getdata") ?>',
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
                $('#tableRekap tbody').html('<tr><td colspan="5" class="text-center text-danger">Gagal memuat data.</td></tr>');
            }
        });
    }

    function renderTable(data) {
        let tbody = '';
        let sumBpjs = 0;
        let sumNon = 0;
        let sumTotal = 0;

        // Urutan baris yang diinginkan (Sesuai Excel)
        const orderPOS = [
            'Akomodasi/kamar', 
            'Ambulance', 
            'Apotik/Obat', 
            'Bedah/Operasi', 
            'Laboratorium', 
            'Pendaftaran/Registrasi',
            'Radiologi',
            'Tindakan Ranap',
            'IGD Tindakan',
            'IGD Dokter',
            'IGM Tindakan',
            'IGM Dokter',
            'Poli Tindakan',
            'Poli Dokter'
        ];

        // Convert array data ke object map agar mudah dipanggil
        let dataMap = {};
        if(data) {
            data.forEach(row => {
                dataMap[row.POS] = {
                    bpjs: parseFloat(row.bpjs),
                    non: parseFloat(row.non_bpjs)
                };
            });
        }

        // Loop render sesuai urutan
        orderPOS.forEach((pos, index) => {
            let val = dataMap[pos] || { bpjs: 0, non: 0 };
            let rowTotal = val.bpjs + val.non;

            sumBpjs += val.bpjs;
            sumNon += val.non;
            sumTotal += rowTotal;

            tbody += `<tr>
                <td class="text-center">${index + 1}</td>
                <td class="fw-bold">${pos}</td>
                <td class="text-end">${formatRupiah(val.bpjs)}</td>
                <td class="text-end">${formatRupiah(val.non)}</td>
                <td class="text-end fw-bold bg-warning bg-opacity-10">${formatRupiah(rowTotal)}</td>
            </tr>`;
        });

        $('#tableRekap tbody').html(tbody);
        $('#foot_bpjs').text(formatRupiah(sumBpjs));
        $('#foot_non').text(formatRupiah(sumNon));
        $('#foot_total').text(formatRupiah(sumTotal));
    }

    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID', { style: 'decimal', minimumFractionDigits: 0 }).format(angka);
    }

    function exportExcel() {
        let table = document.getElementById("tableRekap");
        let html = table.outerHTML;
        let url = 'data:application/vnd.ms-excel,' + escape(html); 
        let link = document.createElement("a");
        link.href = url;
        link.download = "Rekap_Pendapatan_Total_" + $('#tgl_awal').val() + ".xls";
        link.click();
    }
</script>
<?= $this->endSection() ?>