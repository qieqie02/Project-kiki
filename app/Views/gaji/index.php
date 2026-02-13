<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <!-- 1. HEADER & ACTION BUTTONS -->
    <div class="row align-items-center mb-4">
        <div class="col-md-5">
            <h4 class="fw-bold text-primary mb-0">
                <i class="fas fa-money-check-alt me-2"></i>Manajemen Jasa & Slip Gaji
            </h4>
            <p class="text-muted small mb-0">Kelola rincian jasa pelayanan dan pengiriman slip via email.</p>
        </div>
        <div class="col-md-7 text-md-end mt-3 mt-md-0">
            <div class="btn-group shadow-sm">
                <a href="<?= base_url('gaji/cetakBatch') ?>" id="btnCetakBatch" target="_blank" class="btn btn-danger">
                    <i class="fas fa-print me-1"></i> Cetak PDF
                </a>
                <button type="button" id="btnEmailBatchTrigger" class="btn btn-warning fw-bold text-dark">
                    <i class="fas fa-paper-plane me-1"></i> Kirim Email Massal
                </button>
                <a href="<?= base_url('gaji/import') ?>" class="btn btn-success text-white">
                    <i class="fas fa-file-import me-1"></i> Import Excel
                </a>
            </div>
        </div>
    </div>

    <!-- 2. RINGKASAN STATISTIK -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-primary text-white p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-25 p-3 rounded me-3"><i class="fas fa-hand-holding-dollar fa-2x"></i></div>
                    <div>
                        <small class="text-uppercase opacity-75 d-block">Total Jasa Bruto</small>
                        <h4 class="fw-bold mb-0">Rp <?= number_format(array_sum(array_column($gaji, 'jasa_bruto')), 0, ',', '.') ?></h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-danger text-white p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-25 p-3 rounded me-3"><i class="fas fa-file-invoice-dollar fa-2x"></i></div>
                    <div>
                        <small class="text-uppercase opacity-75 d-block">Total Potongan</small>
                        <h4 class="fw-bold mb-0">Rp <?= number_format(array_sum(array_column($gaji, 'total_potongan')), 0, ',', '.') ?></h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-success text-white p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-25 p-3 rounded me-3"><i class="fas fa-wallet fa-2x"></i></div>
                    <div>
                        <small class="text-uppercase opacity-75 d-block">Total Bersih (Netto)</small>
                        <h4 class="fw-bold mb-0">Rp <?= number_format(array_sum(array_column($gaji, 'jumlah_bersih')), 0, ',', '.') ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. MASTER FILTER & PENCARIAN -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-5">
                    <label class="small fw-bold text-muted mb-1">Cari Nama / Rekening / Bank</label>
                    <div class="input-group shadow-sm border rounded">
                        <span class="input-group-text bg-white border-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" id="customSearch" class="form-control border-0" placeholder="Ketik nama atau nomor rekening...">
                        <button class="btn btn-primary px-4 fw-bold" type="button" id="btnCari">OK</button>
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="small fw-bold text-muted mb-1">Filter Periode</label>
                    <select id="filterPeriode" class="form-select border-primary shadow-sm fw-bold text-primary">
                        <option value="">Semua Periode</option>
                        <?php 
                        $periodes = array_unique(array_column($gaji, 'periode_bulan'));
                        sort($periodes);
                        foreach($periodes as $p): ?>
                            <option value="<?= $p ?>" <?= ($periode_filter == $p) ? 'selected' : '' ?>><?= $p ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="small fw-bold text-muted mb-1">Filter Kategori Staf</label>
                    <select id="filterKategori" class="form-select border-success shadow-sm fw-bold text-success">
                        <option value="">Semua Kategori</option>
                        <option value="Administrasi ASN">Administrasi ASN</option>
                        <option value="Administrasi Non ASN">Administrasi Non ASN</option>
                        <option value="Medis ASN">Medis ASN</option>
                        <option value="Medis Non ASN">Medis Non ASN</option>
                        <option value="Paramedis ASN">Paramedis ASN</option>
                        <option value="Paramedis Non ASN">Paramedis Non ASN</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. TABEL UTAMA -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="tableGaji" class="table table-hover mb-0 align-middle" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th>Periode</th>
                            <th>Nama Pegawai</th>
                            <th>Kategori</th>
                            <th class="text-end">Bruto</th>
                            <th class="text-end text-danger">Potongan</th>
                            <th class="text-end text-success fw-bold">Netto</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($gaji as $g) : ?>
                        <tr>
                            <td><span class="badge bg-secondary"><?= $g['periode_bulan'] ?></span></td>
                            <td>
                                <div class="fw-bold text-dark"><?= esc($g['nama_pegawai']) ?></div>
                                <small class="text-muted"><?= esc($g['nama_bank']) ?>: <?= esc($g['nomor_rekening']) ?></small>
                            </td>
                            <td><small class="badge bg-light text-dark border"><?= $g['kategori_staf'] ?></small></td>
                            <td class="text-end">Rp <?= number_format($g['jasa_bruto'], 0, ',', '.') ?></td>
                            <td class="text-end text-danger"><?= number_format($g['total_potongan'], 0, ',', '.') ?></td>
                            <td class="text-end fw-bold text-success"><?= number_format($g['jumlah_bersih'], 0, ',', '.') ?></td>
                            <td class="text-center">
                                <div class="btn-group shadow-sm border rounded">
                                    <button onclick='viewDetail(<?= json_encode($g) ?>)' class="btn btn-sm btn-white text-primary" title="Detail"><i class="fas fa-eye"></i></button>
                                    <a href="<?= base_url('gaji/kirimEmail/'.$g['id']) ?>" class="btn btn-sm btn-white text-warning btn-proses-loader" title="Kirim Email"><i class="fas fa-envelope"></i></a>
                                    <a href="<?= base_url('gaji/cetakSlip/'.$g['id']) ?>" target="_blank" class="btn btn-sm btn-white text-danger" title="Cetak"><i class="fas fa-print"></i></a>
                                    <button onclick="confirmHapus(<?= $g['id'] ?>)" class="btn btn-sm btn-white text-muted" title="Hapus"><i class="fas fa-trash-alt"></i></button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- 5. MODAL DETAIL (12 POTONGAN) -->
<div class="modal fade" id="modalDetail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow" id="detailContent"></div>
    </div>
</div>

<!-- 6. MODAL PROGRESS BATCH EMAIL -->
<div class="modal fade" id="modalBatchEmail" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-dark text-white p-3">
                <h5 class="modal-title fw-bold"><i class="fas fa-paper-plane me-2"></i>Pengiriman Massal</h5>
                <span class="badge bg-primary ms-auto" id="batchCounter">0 / 0</span>
            </div>
            <div class="modal-body p-4">
                <div class="progress mb-3" style="height: 25px;">
                    <div id="batchProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: 0%">0%</div>
                </div>
                <div id="batchStatusText" class="text-center small fw-bold text-muted mb-3">Menganalisa data...</div>
                
                <div class="small fw-bold mb-1 mt-3">Detail Proses:</div>
                <div id="batchLog" class="border rounded bg-light p-2 shadow-inner" style="height: 180px; overflow-y: auto; font-family: 'Courier New', Courier, monospace; font-size: 11px;">
                    <div class="text-muted">Menunggu perintah...</div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" id="btnBatalBatch" class="btn btn-sm btn-outline-danger" onclick="location.reload()">Hentikan & Refresh</button>
                <button type="button" id="btnSelesaiBatch" class="btn btn-sm btn-primary d-none" onclick="location.reload()">Selesai & Refresh</button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    // A. Notifikasi dari Flashdata
    const flashSuccess = <?= json_encode(session()->getFlashdata('success')) ?>;
    const flashError = <?= json_encode(session()->getFlashdata('error')) ?>;
    if(flashSuccess) Swal.fire({ icon: 'success', title: 'Berhasil', text: flashSuccess });
    if(flashError) Swal.fire({ icon: 'warning', title: 'Perhatian', text: flashError });

    // B. Inisialisasi DataTable
    var table = $('#tableGaji').DataTable({
        dom: 'rtip', 
        pageLength: 25,
        language: { paginate: { previous: "<", next: ">" } }
    });

    // C. Sinkronisasi Filter & Tombol Cetak
    function syncFilters() {
        let p = $('#filterPeriode').val();
        let k = $('#filterKategori').val();
        table.column(0).search(p).column(2).search(k).draw();
        
        let params = new URLSearchParams({ periode: p, kategori: k }).toString();
        $('#btnCetakBatch').attr('href', "<?= base_url('gaji/cetakBatch?') ?>" + params);
    }
    $('#btnCari').on('click', function() { table.search($('#customSearch').val()).draw(); });
    $('#filterPeriode, #filterKategori').on('change', syncFilters);

    // D. LOGIKA KIRIM EMAIL MASSAL (AJAX BATCH)
    $('#btnEmailBatchTrigger').on('click', async function() {
        let periode = $('#filterPeriode').val();
        let kategori = $('#filterKategori').val();

        if(!periode) {
            Swal.fire('Pilih Periode', 'Anda harus memilih periode bulan terlebih dahulu.', 'warning');
            return;
        }

        const confirm = await Swal.fire({
            title: 'Mulai Kirim Massal?',
            text: `Slip gaji periode ${periode} akan dikirim ke email masing-masing pegawai.`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Mulai!',
            cancelButtonText: 'Batal'
        });

        if (!confirm.isConfirmed) return;

        // 1. Ambil daftar ID yang harus dikirim
        $('#modalBatchEmail').modal('show');
        $('#batchLog').html('<div class="text-primary">Mengambil daftar penerima...</div>');
        
        try {
            const resp = await $.get("<?= base_url('gaji/getBatchIds') ?>", { periode, kategori });
            if(!resp.status || resp.ids.length === 0) {
                $('#batchLog').append('<div class="text-danger">Gagal: Tidak ada data pegawai dengan email aktif.</div>');
                $('#btnSelesaiBatch').removeClass('d-none');
                return;
            }

            const ids = resp.ids;
            const total = ids.length;
            $('#batchCounter').text(`0 / ${total}`);
            $('#batchLog').append(`<div class="text-success">Ditemukan ${total} data. Memulai pengiriman...</div>`);

            let sukses = 0;
            let gagal = 0;

            // 2. Loop Kirim satu per satu
            for (let i = 0; i < total; i++) {
                let currentId = ids[i];
                let progress = Math.round(((i + 1) / total) * 100);

                $('#batchProgressBar').css('width', progress + '%').text(progress + '%');
                $('#batchCounter').text(`${i + 1} / ${total}`);

                // Worker AJAX ke Controller
                try {
                    const res = await $.ajax({
                        url: "<?= base_url('gaji/kirimEmailAjax') ?>/" + currentId,
                        method: 'GET',
                        dataType: 'json'
                    });

                    if(res.status) {
                        sukses++;
                        $('#batchLog').append(`<div class="text-dark">[OK] ${res.nama} (${res.email})</div>`);
                    } else {
                        gagal++;
                        $('#batchLog').append(`<div class="text-danger">[FAIL] ${res.nama} - ${res.message || 'Error'}</div>`);
                    }
                } catch (err) {
                    gagal++;
                    $('#batchLog').append(`<div class="text-danger">[ERROR] Terjadi kesalahan jaringan.</div>`);
                }

                // Auto Scroll Log
                $('#batchLog').scrollTop($('#batchLog')[0].scrollHeight);
            }

            // 3. Selesai
            $('#batchStatusText').html(`<span class="text-success">Selesai! ${sukses} Terkirim, ${gagal} Gagal.</span>`);
            $('#btnSelesaiBatch').removeClass('d-none');
            $('#btnBatalBatch').addClass('d-none');

        } catch (e) {
            $('#batchLog').append('<div class="text-danger">Koneksi ke server terputus.</div>');
            $('#btnSelesaiBatch').removeClass('d-none');
        }
    });

    // E. Global Loader untuk tombol tunggal
    $(document).on('click', '.btn-proses-loader', function() {
        Swal.fire({ title: 'Menghubungkan Server...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
    });
});

// F. FUNGSI DETAIL (MODAL)
function viewDetail(data) {
    const f = new Intl.NumberFormat('id-ID');
    let content = `
        <div class="modal-header bg-primary text-white p-3">
            <h5 class="modal-title fw-bold"><i class="fas fa-file-invoice me-2"></i>Rincian Jasa Pelayanan</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body p-4 bg-light">
            <div class="row g-3 text-dark">
                <div class="col-md-5 border-end border-2">
                    <h6 class="fw-bold text-primary border-bottom pb-2 mb-3 text-uppercase small">Profil Pegawai</h6>
                    <table class="table table-sm table-borderless small">
                        <tr><td>Nama:</td><td class="fw-bold">${data.nama_pegawai}</td></tr>
                        <tr><td>Kategori:</td><td class="fw-bold">${data.kategori_staf}</td></tr>
                        <tr><td>Rekening:</td><td class="fw-bold">${data.nomor_rekening} (${data.nama_bank})</td></tr>
                        <tr><td>Periode:</td><td><span class="badge bg-primary">${data.periode_bulan}</span></td></tr>
                    </table>
                    <div class="card border-0 shadow-sm mt-3 bg-primary text-white text-center p-3">
                        <small class="text-uppercase opacity-75 small">Total Jasa Bruto</small>
                        <h4 class="fw-bold mb-0">Rp ${f.format(data.jasa_bruto)}</h4>
                    </div>
                </div>
                <div class="col-md-7">
                    <h6 class="fw-bold text-danger border-bottom pb-2 mb-3 text-uppercase small">Rincian 12 Kewajiban</h6>
                    <div class="table-responsive" style="max-height: 300px;">
                        <table class="table table-sm small table-striped table-borderless">
                            <tr><td>1. Pajak PPh 21</td><td class="text-end">Rp ${f.format(data.pajak_pph21)}</td></tr>
                            <tr><td>2. Pot. Bank BJB</td><td class="text-end">Rp ${f.format(data.pot_bank_bjb)}</td></tr>
                            <tr><td>3. Pot. Koperasi</td><td class="text-end">Rp ${f.format(data.pot_koperasi)}</td></tr>
                            <tr><td>4. Pot. Lainnya</td><td class="text-end">Rp ${f.format(data.pot_lainnya)}</td></tr>
                            <tr><td>5. Pot. Bendahara</td><td class="text-end">Rp ${f.format(data.pot_bendahara)}</td></tr>
                            <tr><td>6. Sharing Penerimaan (1%)</td><td class="text-end">Rp ${f.format(data.sharing_penerimaan)}</td></tr>
                            <tr><td>7. Pot. LKM</td><td class="text-end">Rp ${f.format(data.pot_lkm)}</td></tr>
                            <tr><td>8. Pot. Ambulance</td><td class="text-end">Rp ${f.format(data.pot_ambulance)}</td></tr>
                            <tr><td>9. Pot. Kas IDI</td><td class="text-end">Rp ${f.format(data.pot_kas_idi)}</td></tr>
                            <tr><td>10. Pot. BPJS 1%</td><td class="text-end">Rp ${f.format(data.pot_bpjs_1persen)}</td></tr>
                            <tr><td>11. Pot. BPR / LPK</td><td class="text-end">Rp ${f.format(data.pot_bpr_lpk)}</td></tr>
                            <tr><td>12. Jasa Sudah Diambil</td><td class="text-end text-danger border-top">Rp ${f.format(data.jasa_diambil)}</td></tr>
                            <tr class="table-dark fw-bold"><td>TOTAL POTONGAN</td><td class="text-end">Rp ${f.format(data.total_potongan)}</td></tr>
                        </table>
                    </div>
                </div>
                <div class="col-12 mt-4 text-center">
                    <div class="bg-dark text-white p-3 rounded shadow">
                        <small class="text-uppercase text-muted d-block small mb-1">Diterima Bersih (Netto)</small>
                        <h2 class="fw-bold text-success mb-0">Rp ${f.format(data.jumlah_bersih)}</h2>
                        <small class="text-muted italic">${data.keterangan || '-'}</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer bg-white border-0">
            <a href="<?= base_url('gaji/cetakSlip') ?>/${data.id}" target="_blank" class="btn btn-danger btn-sm px-3 shadow-sm"><i class="fas fa-print me-1"></i> Cetak PDF</a>
            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
        </div>
    `;
    $('#detailContent').html(content);
    $('#modalDetail').modal('show');
}

function confirmHapus(id) {
    Swal.fire({ 
        title: 'Hapus Transaksi?', 
        text: "Data ini akan dihapus permanen.", 
        icon: 'warning', 
        showCancelButton: true, 
        confirmButtonColor: '#d33', 
        confirmButtonText: 'Ya, Hapus!' 
    }).then((result) => { if (result.isConfirmed) window.location.href = "<?= base_url('gaji/delete') ?>/" + id; });
}
</script>
<?= $this->endSection() ?>