<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid mt-3">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-file-invoice-dollar me-2"></i>Detail Tindakan Pasien</h5>
        </div>
        <div class="card-body">
            <!-- Filter Form -->
            <form id="filterForm" class="row g-3 mb-4">
                <!-- Baris 1: Tanggal & Status -->
                <div class="col-md-3">
                    <label class="form-label fw-bold">Tanggal Awal</label>
                    <input type="datetime-local" class="form-control form-control-sm" id="tgl1" value="<?= date('Y-m-d\T00:00') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Tanggal Akhir</label>
                    <input type="datetime-local" class="form-control form-control-sm" id="tgl2" value="<?= date('Y-m-d\T23:59') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Status Bayar</label>
                    <select class="form-select form-select-sm" id="status">
                        <option value="Semua">Semua</option>
                        <option value="Piutang Belum Lunas">Piutang Belum Lunas</option>
                        <option value="Piutang Sudah Lunas">Piutang Sudah Lunas</option>
                        <option value="Sudah Bayar Non Piutang">Sudah Bayar Non Piutang</option>
                        <option value="Belum Terclosing Kasir">Belum Terclosing Kasir</option>
                    </select>
                </div>
                 <div class="col-md-3">
                    <label class="form-label fw-bold">Cara Bayar</label>
                    <!-- Ganti dengan select dinamis jika ada data penjab dari controller -->
                    <input type="text" class="form-control form-control-sm" id="kd_penjab" placeholder="Cari Cara Bayar (BPJS/Umum)...">
                </div>

                <!-- Baris 2: Filter Spesifik -->
                <div class="col-md-3">
                    <label class="form-label fw-bold">Dokter</label>
                    <input type="text" class="form-control form-control-sm" id="kd_dokter" placeholder="Nama Dokter...">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Poli/Unit</label>
                    <input type="text" class="form-control form-control-sm" id="kd_poli" placeholder="Nama Poli...">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Kata Kunci Umum</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" id="keyword" placeholder="No.Rawat / RM / Pasien">
                    </div>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="button" class="btn btn-success btn-sm w-100" onclick="loadData()"><i class="fas fa-filter me-1"></i> Tampilkan Data</button>
                </div>
            </form>

            <!-- ... (Tabs dan Table sama seperti sebelumnya) ... -->
             <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active tab-btn" data-tab="ralan_gabung" data-bs-toggle="tab" data-bs-target="#tab-content" type="button">Ralan Dokter & Paramedis</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link tab-btn" data-tab="operasi" data-bs-toggle="tab" data-bs-target="#tab-content" type="button">Operasi & VK</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link tab-btn" data-tab="ranap_gabung" data-bs-toggle="tab" data-bs-target="#tab-content" type="button">Ranap Dokter & Paramedis</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link tab-btn" data-tab="radiologi" data-bs-toggle="tab" data-bs-target="#tab-content" type="button">Radiologi</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link tab-btn" data-tab="laborat" data-bs-toggle="tab" data-bs-target="#tab-content" type="button">Laborat</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link tab-btn" data-tab="detail_laborat" data-bs-toggle="tab" data-bs-target="#tab-content" type="button">Detail Laborat</button>
                </li>
            </ul>

            <div class="tab-content mt-3">
                <div class="tab-pane fade show active" id="tab-content">
                    <div class="table-responsive" style="max-height: 550px;">
                        <table class="table table-bordered table-striped table-hover table-sm" id="dataTable" style="font-size: 11px;">
                            <thead class="table-light sticky-top" style="z-index: 1;"></thead>
                            <tbody></tbody>
                        </table>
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

    // ... (Kode $(document).ready sama) ...
     $(document).ready(function() {
        loadData();
        $('.tab-btn').on('click', function() {
            currentTab = $(this).data('tab');
            $('#dataTable tbody').html('<tr><td colspan="20" class="text-center">Memuat data...</td></tr>');
            loadData();
        });
    });
    let currentTab = 'ralan_gabung';

    function loadData() {
        let tgl1 = $('#tgl1').val().replace('T', ' ') + ':00';
        let tgl2 = $('#tgl2').val().replace('T', ' ') + ':59';
        let btn = $('.btn-success');
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Loading...');

        // Ambil value filter baru
        let postData = {
            tab: currentTab,
            tgl1: tgl1,
            tgl2: tgl2,
            status: $('#status').val(),
            keyword: $('#keyword').val(),
            kd_dokter: $('#kd_dokter').val(), // Filter Dokter
            kd_poli: $('#kd_poli').val(),     // Filter Poli
            kd_penjab: $('#kd_penjab').val()  // Filter Cara Bayar
        };
        postData[csrfName] = csrfHash;

        $.ajax({
            url: '<?= base_url("detailtindakan/getdata") ?>',
            method: 'POST',
            data: postData,
            dataType: 'json',
            success: function(response) {
                if(response.token) csrfHash = response.token;
                let tableData = response.data ? response.data : response;
                renderTable(tableData);
                btn.prop('disabled', false).html('<i class="fas fa-filter me-1"></i> Tampilkan');
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
                alert("Gagal memuat data: " + error);
                btn.prop('disabled', false).html('<i class="fas fa-filter me-1"></i> Tampilkan');
            }
        });
    }

    // ... (Fungsi renderTable dan formatRupiah sama persis dengan sebelumnya) ...
     function renderTable(data) {
        let thead = '';
        let tbody = '';
        let grandTotal = 0;
        
        $('#dataTable thead').empty();
        $('#dataTable tbody').empty();

        if (currentTab === 'ralan_gabung') {
            thead = `<tr>
                <th>No</th><th>No.Rawat</th><th>No.RM</th><th>Pasien</th><th>Tindakan</th>
                <th>Dokter</th><th>Petugas</th><th>Waktu</th><th>Cara Bayar</th><th>Poli</th>
                <th>Jasa Sarana</th><th>BHP</th><th>JM Dr</th><th>JM Pr</th><th>KSO</th><th>Manajemen</th><th>Total</th>
            </tr>`;
        } 
        else if (currentTab === 'ranap_gabung') {
            thead = `<tr>
                <th>No</th><th>No.Rawat</th><th>No.RM</th><th>Pasien</th><th>Tindakan</th>
                <th>Dokter</th><th>Petugas</th><th>Waktu</th><th>Cara Bayar</th><th>Ruangan</th>
                <th>Jasa Sarana</th><th>BHP</th><th>JM Dr</th><th>JM Pr</th><th>KSO</th><th>Manajemen</th><th>Total</th>
            </tr>`;
        }
        else if (currentTab === 'operasi') {
            thead = `<tr>
                <th>No</th><th>No.Rawat</th><th>No.RM</th><th>Pasien</th><th>Paket Operasi</th>
                <th>Tgl Operasi</th><th>Cara Bayar</th><th>Ruangan</th><th>Operator 1</th>
                <th>Total Biaya</th>
            </tr>`;
        } 
        else if (currentTab === 'radiologi' || currentTab === 'laborat') {
            thead = `<tr>
                <th>No</th><th>No.Rawat</th><th>Pasien</th><th>Pemeriksaan</th>
                <th>Dokter PJ</th><th>Petugas</th><th>Perujuk</th><th>Waktu</th>
                <th>Cara Bayar</th><th>Ruangan</th><th>Jasa RS</th><th>BHP</th>
                <th>JM Dr</th><th>JM Petugas</th><th>JM Perujuk</th><th>KSO</th><th>Manajemen</th><th>Total</th>
            </tr>`;
        } 
        else if (currentTab === 'detail_laborat') {
            thead = `<tr>
                <th>No</th><th>No.Rawat</th><th>Pasien</th><th>Item Pemeriksaan</th>
                <th>Dokter PJ</th><th>Petugas</th><th>Waktu</th><th>Cara Bayar</th><th>Ruangan</th>
                <th>Jasa RS</th><th>BHP</th><th>Bag.Dr</th><th>Bag.Lab</th><th>Bag.Perujuk</th><th>KSO</th><th>Manajemen</th><th>Biaya Item</th>
            </tr>`;
        }

        $('#dataTable thead').html(thead);

        if (!data || data.length === 0) {
            tbody = '<tr><td colspan="20" class="text-center fw-bold text-muted py-3">Data tidak ditemukan</td></tr>';
        } else {
            data.forEach((row, index) => {
                let totalRow = 0;
                
                if (currentTab === 'ralan_gabung' || currentTab === 'ranap_gabung') {
                    totalRow = parseFloat(row.biaya_rawat || 0);
                    let ruangPoli = (currentTab === 'ralan_gabung') ? row.nm_poli : row.ruang;
                    
                    tbody += `<tr>
                        <td>${index + 1}</td>
                        <td>${row.no_rawat}</td>
                        <td>${row.no_rkm_medis}</td>
                        <td>${row.nm_pasien}</td>
                        <td>${row.nm_perawatan}</td>
                        <td>${row.nm_dokter}</td>
                        <td>${row.nama}</td>
                        <td>${row.tgl_perawatan} ${row.jam_rawat}</td>
                        <td>${row.png_jawab}</td>
                        <td>${ruangPoli}</td>
                        <td align="right">${formatRupiah(row.material)}</td>
                        <td align="right">${formatRupiah(row.bhp)}</td>
                        <td align="right">${formatRupiah(row.tarif_tindakandr)}</td>
                        <td align="right">${formatRupiah(row.tarif_tindakanpr)}</td>
                        <td align="right">${formatRupiah(row.kso)}</td>
                        <td align="right">${formatRupiah(row.menejemen)}</td>
                        <td align="right" class="fw-bold">${formatRupiah(totalRow)}</td>
                    </tr>`;
                } 
                else if (currentTab === 'operasi') {
                    totalRow = parseFloat(row.total_biaya || 0);
                    tbody += `<tr>
                        <td>${index + 1}</td>
                        <td>${row.no_rawat}</td>
                        <td>${row.no_rkm_medis}</td>
                        <td>${row.nm_pasien}</td>
                        <td>${row.nm_perawatan}</td>
                        <td>${row.tgl_operasi}</td>
                        <td>${row.png_jawab}</td>
                        <td>${row.ruangan}</td>
                        <td>${row.operator1}</td>
                        <td align="right" class="fw-bold">${formatRupiah(totalRow)}</td>
                    </tr>`;
                }
                else if (currentTab === 'radiologi' || currentTab === 'laborat') {
                    totalRow = parseFloat(row.biaya || 0);
                    tbody += `<tr>
                        <td>${index + 1}</td>
                        <td>${row.no_rawat}</td>
                        <td>${row.nm_pasien}</td>
                        <td>${row.nm_perawatan}</td>
                        <td>${row.nm_dokter}</td>
                        <td>${row.nama}</td>
                        <td>${row.perujuk}</td>
                        <td>${row.tgl_periksa} ${row.jam}</td>
                        <td>${row.png_jawab}</td>
                        <td>${row.ruangan}</td>
                        <td align="right">${formatRupiah(row.bagian_rs)}</td>
                        <td align="right">${formatRupiah(row.bhp)}</td>
                        <td align="right">${formatRupiah(row.tarif_tindakan_dokter)}</td>
                        <td align="right">${formatRupiah(row.tarif_tindakan_petugas)}</td>
                        <td align="right">${formatRupiah(row.tarif_perujuk)}</td>
                        <td align="right">${formatRupiah(row.kso)}</td>
                        <td align="right">${formatRupiah(row.menejemen)}</td>
                        <td align="right" class="fw-bold">${formatRupiah(totalRow)}</td>
                    </tr>`;
                }
                else if (currentTab === 'detail_laborat') {
                    totalRow = parseFloat(row.biaya_item || 0);
                    tbody += `<tr>
                        <td>${index + 1}</td>
                        <td>${row.no_rawat}</td>
                        <td>${row.nm_pasien}</td>
                        <td>${row.Pemeriksaan}</td>
                        <td>${row.nm_dokter}</td>
                        <td>${row.nama}</td>
                        <td>${row.tgl_periksa} ${row.jam}</td>
                        <td>${row.png_jawab}</td>
                        <td>${row.ruangan}</td>
                        <td align="right">${formatRupiah(row.bagian_rs)}</td>
                        <td align="right">${formatRupiah(row.bhp)}</td>
                        <td align="right">${formatRupiah(row.bagian_dokter)}</td>
                        <td align="right">${formatRupiah(row.bagian_laborat)}</td>
                        <td align="right">${formatRupiah(row.bagian_perujuk)}</td>
                        <td align="right">${formatRupiah(row.kso)}</td>
                        <td align="right">${formatRupiah(row.menejemen)}</td>
                        <td align="right" class="fw-bold">${formatRupiah(totalRow)}</td>
                    </tr>`;
                }

                grandTotal += totalRow;
            });

            // Grand Total Row
            let colspan = 16;
            if (currentTab === 'operasi') colspan = 9;
            else if (currentTab === 'radiologi' || currentTab === 'laborat') colspan = 17;

            tbody += `<tr class="table-dark text-white">
                <td colspan="${colspan}" class="text-end fw-bold">TOTAL KESELURUHAN</td>
                <td align="right" class="fw-bold">${formatRupiah(grandTotal)}</td>
            </tr>`;
        }

        $('#dataTable tbody').html(tbody);
    }

    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID').format(angka);
    }
</script>
<?= $this->endSection() ?>