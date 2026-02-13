<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid mt-3">
    <div class="card shadow-sm border-danger">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Cek Tindakan Dokter Double Input</h5>
        </div>
        <div class="card-body">
            
            <div class="alert alert-light border-start border-danger border-5" role="alert">
                <strong>Petunjuk:</strong> Gunakan fitur ini untuk membersihkan data ganda. Klik tombol <strong>Revisi</strong> untuk melihat detail jam input dan menghapus salah satunya.
            </div>

            <!-- Filter Form -->
                <form id="filterForm" class="row g-3 mb-4 align-items-end">
            <div class="col-md-2">
                <label class="form-label fw-bold">Tanggal</label>
                <div class="input-group">
                    <input type="date" class="form-control form-control-sm" id="tgl1" value="<?= $tgl_awal ?>">
                    <input type="date" class="form-control form-control-sm" id="tgl2" value="<?= $tgl_akhir ?>">
                </div>
            </div>
            <!-- INPUT BARU: No. RM / No. Rawat -->
            <div class="col-md-3">
                <label class="form-label fw-bold">Pasien (RM / No. Rawat)</label>
                <input type="text" class="form-control form-control-sm" id="search_pasien" placeholder="Masukkan No. RM atau No. Rawat">
            </div>
            <div class="col-md-5">
                <label class="form-label fw-bold">Tindakan (Kode / Nama)</label>
                <textarea class="form-control form-control-sm" id="kd_tindakan" rows="1" placeholder="Masukkan Kode atau Nama Tindakan"></textarea>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger btn-sm w-100" onclick="loadData()">
                    <i class="fas fa-search me-1"></i> Cari
                </button>
            </div>
        </form>

            <!-- Tabs -->
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active tab-btn text-danger fw-bold" data-tab="ralan" type="button">Rawat Jalan</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link tab-btn text-danger fw-bold" data-tab="ranap" type="button">Rawat Inap</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link tab-btn text-primary fw-bold" data-tab="radiologi" type="button">Radiologi</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link tab-btn text-primary fw-bold" data-tab="laborat" type="button">Laboratorium</button>
                </li>
            </ul>

            <!-- Table Utama -->
            <div class="tab-content mt-3">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-sm" id="dataTable">
                        <thead class="table-secondary text-center">
                            <tr>
                                <th>No</th>
                                <th>No. Rawat</th>
                                <th>Pasien</th>
                                <th>Dokter</th>
                                <th>Tindakan</th>
                                <th>Tanggal</th>
                                <th>Biaya</th>
                                <th>Jml Input</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL DETAIL & HAPUS -->
<div class="modal fade" id="modalDetail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl"> <!-- Ubah ke modal-xl -->
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title fw-bold"><i class="fas fa-edit"></i> Revisi Data Ganda</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info py-2">
                    <small><i class="fas fa-info-circle"></i> Periksa <b>Hasil Pemeriksaan</b> untuk memastikan data mana yang benar-benar ganda. Hapus salah satu dan sisakan 1 data valid.</small>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0" id="tableDetail">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>Jam Input</th>
                                <th>NIP Petugas</th>
                                <th>Hasil / Detail Pemeriksaan</th> <!-- Kolom Baru -->
                                <th>Biaya</th>
                                <th width="10%">Opsi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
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
    const defaultCodes = "P000000001, P000000034, P000000271, P000000279, P000000311, P000000334, P000000343, P000000349, P000000358, P000000387, P000000419, P000000444, P000000975, P000001026, P000005128, P000005796, P000005872, P000005966";

    // Inisialisasi Modal Global agar tidak double instance
    let myModal;

    $(document).ready(function() {
        $('#kd_tindakan').val(defaultCodes);
        
        // Inisialisasi objek modal bootstrap
        myModal = new bootstrap.Modal(document.getElementById('modalDetail'), {
            backdrop: 'static', // User harus klik tombol tutup
            keyboard: false
        });

        loadData();

        $('.tab-btn').on('click', function() {
            $('.tab-btn').removeClass('active');
            $(this).addClass('active');
            currentTab = $(this).data('tab');
            loadData();
        });
    });

    function loadData() {
    // Ambil nilai dari input teks
        let medrekVal = $('#search_pasien').val();
        
        let postData = {
            tab: currentTab,
            tgl1: $('#tgl1').val(),
            tgl2: $('#tgl2').val(),
            kd_tindakan: $('#kd_tindakan').val(),
            search_pasien: medrekVal // Pastikan nama key ini sama dengan di Controller
        };
        postData[csrfName] = csrfHash;

        $('#dataTable tbody').html('<tr><td colspan="9" class="text-center py-3"><i class="fas fa-spinner fa-spin"></i> Memuat data...</td></tr>');

        $.ajax({
            url: '<?= base_url("cekdouble/getdata") ?>',
            method: 'POST',
            data: postData,
            dataType: 'json',
            success: function(response) {
                if(response.token) csrfHash = response.token;
                renderTable(response.data);
            }
        });
    }

    function renderTable(data) {
        let tbody = '';
        let totalPotensi = 0;

        if (!data || data.length === 0) {
            tbody = '<tr><td colspan="9" class="text-center fw-bold text-success py-4"><i class="fas fa-check-circle fa-2x mb-2"></i><br>Tidak ditemukan data ganda.</td></tr>';
        } else {
            data.forEach((row, index) => {
                let biaya = (row.biaya_rawat !== undefined) ? row.biaya_rawat : row.biaya;
                let excessCount = parseInt(row.jumlah_input) - 1;
                let loss = parseFloat(biaya) * excessCount;
                totalPotensi += loss;

                let btnDetail = `<button class="btn btn-sm btn-warning fw-bold text-dark" 
                    onclick="showDetail('${row.no_rawat}', '${row.kd_jenis_prw}', '${row.kd_dokter}', '${row.tgl_perawatan}')">
                    <i class="fas fa-edit"></i> Revisi
                </button>`;

                tbody += `<tr>
                    <td class="text-center">${index + 1}</td>
                    <td>${row.no_rawat} <br> <small class="text-muted">${row.no_rkm_medis}</small></td>
                    <td>${row.nm_pasien}</td>
                    <td>${row.nm_dokter}</td>
                    <td>${row.nm_perawatan} <br><span class="badge bg-light text-dark border">${row.kd_jenis_prw}</span></td>
                    <td class="text-center">${row.tgl_perawatan}</td>
                    <td class="text-end">${formatRupiah(biaya)}</td>
                    <td class="text-center fw-bold bg-danger text-white">${row.jumlah_input}x</td>
                    <td class="text-center">${btnDetail}</td>
                </tr>`;
            });
             tbody += `<tr class="table-dark"><td colspan="8" class="text-end fw-bold">TOTAL POTENSI KERUGIAN</td><td class="text-end fw-bold text-warning">${formatRupiah(totalPotensi)}</td></tr>`;
        }
        $('#dataTable tbody').html(tbody);
    }

    function showDetail(no_rawat, kd_tindakan, kd_dokter, tanggal) {
    // 1. Siapkan data POST
    let postData = {
        tab: currentTab,
        no_rawat: no_rawat,
        kd_tindakan: kd_tindakan,
        kd_dokter: kd_dokter,
        tanggal: tanggal
    };

    // 2. Masukkan CSRF Token
    postData[csrfName] = csrfHash;

    // 3. Tampilkan loading dengan colspan="5" (sesuai jumlah kolom baru)
    $('#tableDetail tbody').html('<tr><td colspan="5" class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x"></i><br>Memuat detail pemeriksaan...</td></tr>');
    
    // 4. Buka Modal
    myModal.show();

    // 5. Eksekusi AJAX
    $.ajax({
        // Gunakan URL yang konsisten dengan route
        url: '<?= base_url("cekdouble/getDetail") ?>', 
        method: 'POST',
        data: postData,
        dataType: 'json',
        success: function(response) {
            // PENTING: Selalu perbarui CSRF Hash setiap kali mendapat respon dari server
            if(response.token) {
                csrfHash = response.token;
            }
            
            // Panggil fungsi render tabel detail
            renderDetailTable(response.data);
        },
        error: function(xhr) {
            // Jika error 404, cek console log untuk melihat URL mana yang dipanggil
            console.error("Status:", xhr.status);
            console.error("Response:", xhr.responseText);
            
            $('#tableDetail tbody').html(`<tr><td colspan="5" class="text-center text-danger">
                <i class="fas fa-exclamation-circle"></i> Gagal mengambil detail (Error ${xhr.status}).<br>
                <small>${xhr.statusText}</small>
            </td></tr>`);
        }
    });
}

    function renderDetailTable(data) {
        let html = '';
        if(!data || data.length === 0) {
            html = '<tr><td colspan="5" class="text-center text-muted">Data tidak ditemukan.</td></tr>';
        } else {
            if(data.length === 1) {
                $('#tableDetail tbody').html('<tr><td colspan="5" class="text-center text-success fw-bold bg-light p-3"><i class="fas fa-check"></i> Data sudah bersih (Tersisa 1).</td></tr>');
                setTimeout(() => { loadData(); }, 1000); 
                return;
            }

            data.forEach(row => {
                let params = {
                    no_rawat: row.no_rawat,
                    kd_jenis_prw: row.kd_jenis_prw,
                    kd_dokter: row.kd_dokter,
                    tgl_perawatan: row.tgl_input,
                    jam_rawat: row.jam_input,
                    nip: row.nip
                };
                let jsonParams = JSON.stringify(params).replace(/"/g, "&quot;");

                // Logika tampilan kolom hasil
                let infoDetail = '-';
                if (currentTab === 'laborat' || currentTab === 'radiologi') {
                    if (row.hasil_pemeriksaan) {
                        // Jika radiologi, buat teksnya scrollable jika terlalu panjang
                        infoDetail = (currentTab === 'radiologi') 
                            ? `<div style="max-height:150px; overflow-y:auto; font-size:0.8rem; white-space:pre-wrap;">${row.hasil_pemeriksaan}</div>`
                            : `<div style="font-size:0.85rem;">${row.hasil_pemeriksaan}</div>`;
                    } else {
                        infoDetail = '<span class="text-danger small"><i class="fas fa-times"></i> Belum ada hasil inputan</span>';
                    }
                }

                html += `<tr>
                    <td class="text-center fw-bold align-middle">${row.jam_input}</td>
                    <td class="text-center align-middle">${row.nip}</td>
                    <td class="align-middle">${infoDetail}</td>
                    <td class="text-end align-middle">${formatRupiah(row.biaya_final)}</td>
                    <td class="text-center align-middle">
                        <button class="btn btn-outline-danger btn-sm" onclick="hapusItem(this, ${jsonParams})">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </td>
                </tr>`;
            });
        }
        $('#tableDetail tbody').html(html);
    }

    function hapusItem(btnElement, params) {
        if(!confirm('Yakin ingin menghapus item ini?')) return;

        let btn = $(btnElement);
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

        params['tab'] = currentTab;
        params[csrfName] = csrfHash; // Pakai hash yang terbaru

        $.ajax({
            url: '<?= base_url("cekdouble/deleteItem") ?>', // Gunakan deleteItem sesuai route
            method: 'POST',
            data: params,
            dataType: 'json',
            success: function(response) {
                if(response.token) csrfHash = response.token; // Update hash lagi
                
                if(response.status === 'success') {
                    // Refresh modal detail
                    showDetail(params.no_rawat, params.kd_jenis_prw, params.kd_dokter, params.tgl_perawatan);
                } else {
                    alert('Gagal: ' + response.message);
                    btn.prop('disabled', false).html('<i class="fas fa-trash"></i> Hapus');
                }
            },
            error: function(xhr) {
                alert('Kesalahan server saat menghapus.');
                btn.prop('disabled', false).html('<i class="fas fa-trash"></i> Hapus');
            }
        });
    }

    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(angka);
    }
</script>
<?= $this->endSection() ?>