<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid mt-3">
    
    <!-- Summary Cards (Sama seperti sebelumnya) -->
    <div class="row mb-3">
        <div class="col-md-6">
            <div class="card bg-primary text-white shadow-sm">
                <div class="card-body text-center">
                    <h6>Rata-rata Tunggu Dokter</h6>
                    <h2 id="avg_dokter">0 Menit</h2>
                    <small>Target SPM: ≤ 60 Menit</small>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card bg-success text-white shadow-sm">
                <div class="card-body text-center">
                    <h6>Rata-rata Tunggu Obat</h6>
                    <h2 id="avg_farmasi">0 Menit</h2>
                    <small>Target SPM: Racikan ≤ 60, Non ≤ 30</small>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0"><i class="fas fa-stopwatch me-2 text-warning"></i>Detail Waktu Pelayanan</h5>
        </div>
        <div class="card-body">
            <form id="filterForm" class="row g-3 mb-4 align-items-end">
                <!-- Baris 1 -->
                <div class="col-md-2">
                    <label class="form-label fw-bold">Tanggal Awal</label>
                    <input type="date" class="form-control" id="tgl_awal" value="<?= $tgl_awal ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold">Tanggal Akhir</label>
                    <input type="date" class="form-control" id="tgl_akhir" value="<?= $tgl_akhir ?>">
                </div>
                
                <!-- INPUT BARU: POLI & DOKTER -->
                <div class="col-md-3">
                    <label class="form-label fw-bold">Poliklinik</label>
                    <!-- Jika ingin dinamis, bisa loop data poli di controller -->
                    <input type="text" class="form-control" id="nm_poli" placeholder="Ketik nama poli...">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Dokter</label>
                    <input type="text" class="form-control" id="nm_dokter" placeholder="Ketik nama dokter...">
                </div>
                <!-- END INPUT BARU -->

                <div class="col-md-2">
                    <button type="button" class="btn btn-primary w-100" onclick="loadData()">
                        <i class="fas fa-sync me-1"></i> Proses
                    </button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover table-sm" id="tableWaktu" style="font-size: 12px;">
                    <thead class="table-light text-center align-middle">
                        <tr>
                            <th rowspan="2">No</th>
                            <th rowspan="2">No.Rawat</th>
                            <th rowspan="2">Pasien</th>
                            <th rowspan="2">Poli</th>
                            <th rowspan="2">Dokter</th> <!-- Tambahan Kolom Dokter -->
                            <th colspan="4" class="bg-info text-white">WAKTU (JAM:MENIT)</th>
                            <th colspan="2" class="bg-warning text-dark">DURASI (MENIT)</th>
                        </tr>
                        <tr>
                            <th>Daftar</th>
                            <th>Perawat</th>
                            <th>Dokter</th>
                            <th>Farmasi (Selesai)</th>
                            <th>Tunggu Dr</th>
                            <th>Tunggu Obat</th>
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
<script>
    let csrfName = '<?= csrf_token() ?>';
    let csrfHash = '<?= csrf_hash() ?>';

    $(document).ready(function() {
        loadData();
    });

    function loadData() {
        let tgl_awal = $('#tgl_awal').val();
        let tgl_akhir = $('#tgl_akhir').val();
        let nm_poli = $('#nm_poli').val();    // Ambil input poli
        let nm_dokter = $('#nm_dokter').val(); // Ambil input dokter

        $('#tableWaktu tbody').html('<tr><td colspan="11" class="text-center py-4"><i class="fas fa-spinner fa-spin"></i> Loading...</td></tr>');

        $.ajax({
            url: '<?= base_url("waktu_tunggu/getdata") ?>',
            method: 'POST',
            data: {
                [csrfName]: csrfHash,
                tgl_awal: tgl_awal,
                tgl_akhir: tgl_akhir,
                nm_poli: nm_poli,      // Kirim ke controller
                nm_dokter: nm_dokter   // Kirim ke controller
            },
            dataType: 'json',
            success: function(response) {
                if(response.token) csrfHash = response.token;
                
                $('#avg_dokter').text(response.avg.dokter + ' Menit');
                $('#avg_farmasi').text(response.avg.farmasi + ' Menit');
                
                renderTable(response.data);
            },
            error: function(xhr) {
                console.error(xhr);
                $('#tableWaktu tbody').html('<tr><td colspan="11" class="text-center text-danger">Gagal memuat data.</td></tr>');
            }
        });
    }

    function renderTable(data) {
        let tbody = '';
        if (!data || data.length === 0) {
            tbody = '<tr><td colspan="11" class="text-center text-muted">Tidak ada data.</td></tr>';
        } else {
            data.forEach((row, index) => {
                let jamReg = row.jam_reg ? row.jam_reg.substring(0,5) : '-';
                let jamPr = row.jam_perawat ? row.jam_perawat.substring(0,5) : '-';
                let jamDr = row.jam_dokter ? row.jam_dokter.substring(0,5) : '-';
                let jamFar = row.jam_penyerahan_obat ? row.jam_penyerahan_obat.substring(0,5) : '-';
                
                let colorDr = (row.tunggu_dokter > 60) ? 'text-danger fw-bold' : 'text-success';
                let colorFar = (row.tunggu_farmasi > 60) ? 'text-danger fw-bold' : 'text-success';

                tbody += `<tr>
                    <td class="text-center">${index + 1}</td>
                    <td>${row.no_rawat}</td>
                    <td>${row.nm_pasien}</td>
                    <td>${row.nm_poli}</td>
                    <td>${row.nm_dokter}</td> <!-- Tampilkan Dokter -->
                    <td class="text-center">${jamReg}</td>
                    <td class="text-center">${jamPr}</td>
                    <td class="text-center">${jamDr}</td>
                    <td class="text-center">${jamFar}</td>
                    <td class="text-center ${colorDr}">${row.tunggu_dokter || 0} mnt</td>
                    <td class="text-center ${colorFar}">${row.tunggu_farmasi || 0} mnt</td>
                </tr>`;
            });
        }
        $('#tableWaktu tbody').html(tbody);
    }
</script>
<?= $this->endSection() ?>