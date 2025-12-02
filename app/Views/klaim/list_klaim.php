<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid mt-3">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-file-invoice-dollar me-2"></i>List Klaim BPJS</h5>
        </div>
        <div class="card-body">
            
            <!-- Filter -->
            <form id="filterForm" class="row g-3 mb-4 align-items-end">
                <div class="col-md-2">
                    <label class="form-label fw-bold">Tanggal Awal</label>
                    <input type="date" class="form-control" id="tgl_awal" value="<?= $tgl_awal ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold">Tanggal Akhir</label>
                    <input type="date" class="form-control" id="tgl_akhir" value="<?= $tgl_akhir ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Kata Kunci</label>
                    <input type="text" class="form-control" id="keyword" placeholder="No.Rawat / RM / Nama / SEP">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold">Limit Data</label>
                    <select class="form-select" id="limit">
                        <option value="50">50</option>
                        <option value="100" selected>100</option>
                        <option value="500">500</option>
                        <option value="Semua">Semua</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-success w-100" onclick="loadData()">
                        <i class="fas fa-search me-1"></i> Cari
                    </button>
                </div>
            </form>

            <!-- Tabs -->
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active tab-btn text-success fw-bold" data-tab="ralan" type="button">Rawat Jalan</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link tab-btn text-success fw-bold" data-tab="ranap" type="button">Rawat Inap</button>
                </li>
            </ul>

            <!-- Tabel -->
            <div class="table-responsive mt-3">
                <table class="table table-bordered table-hover table-striped table-sm" id="dataTable" style="font-size: 12px;">
                    <thead class="table-dark text-center align-middle">
                        <tr>
                            <th>No</th>
                            <th>No.Rawat</th>
                            <th>No.SEP</th>
                            <th>Pasien</th>
                            <th>Poli/Bangsal</th>
                            <th>Tgl SEP</th>
                            <th>Tgl Pulang</th>
                            <th>Status Verif</th>
                            <th>Status Koding</th>
                            <th>Status Kirim</th>
                            <th>Berkas</th>
                            <th style="width: 80px;">Aksi</th>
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
    let currentTab = 'ralan';

    $(document).ready(function() {
        loadData();

        $('.tab-btn').on('click', function() {
            $('.tab-btn').removeClass('active');
            $(this).addClass('active');
            currentTab = $(this).data('tab');
            loadData();
        });
    });

    function loadData() {
        let postData = {
            tab: currentTab,
            tgl_awal: $('#tgl_awal').val(),
            tgl_akhir: $('#tgl_akhir').val(),
            keyword: $('#keyword').val(),
            limit: $('#limit').val()
        };
        
        // PENTING: Masukkan token CSRF ke payload
        postData[csrfName] = csrfHash;

        // Ubah colspan menjadi 12 sesuai jumlah kolom
        $('#dataTable tbody').html('<tr><td colspan="12" class="text-center py-4"><i class="fas fa-spinner fa-spin"></i> Loading...</td></tr>');

        $.ajax({
            url: '<?= base_url("listklaim/getdata") ?>',
            method: 'POST',
            data: postData,
            dataType: 'json',
            success: function(response) {
                // Update Token untuk request selanjutnya
                if(response.token) csrfHash = response.token;
                
                renderTable(response.data);
            },
            error: function(xhr) {
                console.error(xhr);
                $('#dataTable tbody').html('<tr><td colspan="12" class="text-center text-danger">Gagal memuat data.</td></tr>');
            }
        });
    }

    function renderTable(data) {
        let tbody = '';
        if (!data || data.length === 0) {
            tbody = '<tr><td colspan="12" class="text-center text-muted py-3">Tidak ada data ditemukan.</td></tr>';
        } else {
            data.forEach((row, index) => {
                let unit = (currentTab === 'ralan') ? row.nm_poli : row.nm_bangsal;
                
                // --- DEFINISI VARIABEL berkasHtml DI SINI ---
                let berkasHtml = '';
                // Indikator SEP
                if(row.file_sep > 0) {
                    berkasHtml += '<span class="badge bg-primary me-1">SEP</span>';
                } else {
                    berkasHtml += '<span class="badge bg-secondary me-1 opacity-50">SEP</span>';
                }
                
                // Indikator Resume
                if(row.file_resume > 0) {
                    berkasHtml += '<span class="badge bg-success me-1">RES</span>';
                } else {
                    berkasHtml += '<span class="badge bg-secondary me-1 opacity-50">RES</span>';
                }
                // ---------------------------------------------

                // Logic Warna Status Verifikasi
                let stVerif = row.status_verif || 'Belum';
                let bgVerif = (stVerif === 'Sudah') ? 'bg-success' : 'bg-danger';

                // URL ENCODE No.Rawat agar aman di URL (karena mengandung slash '/')
                // Ganti semua tanda '/' menjadi '_' agar dibaca sebagai satu segmen oleh CI4
                let encodedNoRawat = row.no_rawat.replace(/\//g, '_');
                
                tbody += `<tr>
                    <td class="text-center">${index + 1}</td>
                    <td>${row.no_rawat} <br> <small class="text-muted">${row.no_rkm_medis}</small></td>
                    <td class="fw-bold text-primary">${row.no_sep}</td>
                    <td>${row.nm_pasien}</td>
                    <td>${unit}</td>
                    <td class="text-center">${row.tglsep}</td>
                    <td class="text-center">${row.tglpulang || '-'}</td>
                    <td class="text-center"><span class="badge ${bgVerif}">${stVerif}</span></td>
                    <td class="text-center">${row.status_koding || '-'}</td>
                    <td class="text-center">${row.status_kirim || '-'}</td>
                    
                    <!-- Kolom Berkas (Sekarang variabel ini sudah didefinisikan) -->
                    <td class="text-center">${berkasHtml}</td>
                    
                    <!-- KOLOM AKSI (TOMBOL DETAIL) -->
                    <td class="text-center">
                        <a href="<?= base_url('detailklaim') ?>/${encodedNoRawat}" class="btn btn-sm btn-primary" title="Buka Detail Klaim">
                            <i class="fas fa-folder-open"></i> Detail
                        </a>
                    </td>
                </tr>`;
            });
        }
        $('#dataTable tbody').html(tbody);
    }
</script>
<?= $this->endSection() ?>