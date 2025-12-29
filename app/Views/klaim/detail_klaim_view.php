<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<style>
    /* Styling agar mirip dengan screenshot */
    .eklaim-container { font-family: Arial, sans-serif; font-size: 13px; color: #333; }
    .table-detail { border: 1px solid #dee2e6; margin-bottom: 20px; width: 100%; }
    .table-detail td { padding: 8px 12px; border: 1px solid #dee2e6; vertical-align: middle; }
    .label-cell { background-color: #fcfcfc; width: 15%; text-align: right; font-weight: normal; color: #555; }
    .value-cell { width: 35%; background-color: #fff; font-weight: 500; }
    
    /* Grid Billing */
    .billing-grid { border-top: 1px solid #ddd; padding-top: 20px; }
    .billing-item { display: flex; align-items: center; justify-content: flex-end; margin-bottom: 10px; }
    .billing-label { flex-grow: 1; display: flex; align-items: center; justify-content: flex-end; padding-right: 15px; color: #555; }
    .billing-input { width: 140px; text-align: right; border-radius: 15px !important; background-color: #fff !important; border: 1px solid #ced4da; padding: 4px 12px; }
    
    /* Icon help biru (?) */
    .btn-help { 
        display: inline-block; width: 16px; height: 16px; background-color: #4da3ff; 
        color: white; border-radius: 4px; text-align: center; 
        line-height: 16px; font-size: 10px; margin-right: 8px; cursor: pointer;
    }
    
    .total-header { font-size: 16px; text-align: center; margin-bottom: 20px; color: #333; }
    .total-amount { font-weight: bold; font-size: 18px; }
</style>

<div class="container-fluid eklaim-container px-4 mt-3">
    
    <!-- 1. HEADER RINGKASAN (BAGIAN ATAS) -->
    <div class="row text-muted small text-center mb-3">
        <div class="col"><i>Tanggal Masuk</i><br><b><?= date('d M Y', strtotime($pasien['tgl_registrasi'])) ?></b></div>
        <div class="col"><i>Tanggal Pulang</i><br><b><?= $pasien['tglpulang'] ? date('d M Y', strtotime($pasien['tglpulang'])) : '-' ?></b></div>
        <div class="col"><i>Jaminan</i><br><b>JKN</b></div>
        <div class="col"><i>No. SEP</i><br><b><?= $pasien['no_sep'] ?></b></div>
        <div class="col"><i>Tipe</i><br><b>RJ</b></div>
        <div class="col"><i>CBG</i><br><b>Q-5-44-0</b></div>
        <div class="col"><i>Status</i><br><span class="text-success">Terkirim</span></div>
        <div class="col"><i>Petugas</i><br><b><?= session()->get('nm_petugas') ?? 'Coder' ?></b></div>
    </div>

    <hr>

    <!-- 2. DATA KLINIS (GRID TABLE) -->
    <table class="table-detail">
        <tr>
            <td class="label-cell">Jaminan / Cara Bayar</td>
            <td class="value-cell" colspan="3"><b>JKN</b></td>
        </tr>
        <tr>
            <td class="label-cell">Jenis Rawat</td>
            <td class="value-cell">Jalan / Kelas Reguler</td>
            <td class="label-cell">Kelas Hak</td>
            <td class="value-cell">-</td>
        </tr>
        <tr>
            <td class="label-cell">Tanggal Rawat</td>
            <td class="value-cell">Masuk : <?= date('d M Y 00:00', strtotime($pasien['tgl_registrasi'])) ?></td>
            <td class="label-cell">Pulang : <?= $pasien['tglpulang'] ? date('d M Y 00:00', strtotime($pasien['tglpulang'])) : '-' ?></td>
            <td class="value-cell">Umur : 49 Tahun</td>
        </tr>
        <tr>
            <td class="label-cell">Cara Masuk</td>
            <td class="value-cell">Rujukan FKTP</td>
            <td colspan="2" class="value-cell text-center text-muted">( 00:00 jam )</td>
        </tr>
        <tr>
            <td class="label-cell">LOS</td>
            <td class="value-cell">1 hari</td>
            <td class="label-cell">Berat Lahir <small>(gram)</small></td>
            <td class="value-cell">-</td>
        </tr>
        <tr>
            <td class="label-cell">ADL Score</td>
            <td class="value-cell">Sub Acute : - &nbsp;&nbsp;&nbsp;&nbsp; Chronic : -</td>
            <td class="label-cell">Cara Pulang</td>
            <td class="value-cell">Atas Persetujuan Dokter</td>
        </tr>
        <tr>
            <td class="label-cell">DPJP</td>
            <td class="value-cell"><?= $pasien['nm_dokter'] ?></td>
            <td class="label-cell">Jenis Tarif</td>
            <td class="value-cell">TARIF RS KELAS B PEMERINTAH</td>
        </tr>
        <tr>
            <td class="label-cell">Pasien TB</td>
            <td class="value-cell" colspan="3"><input type="checkbox"> Ya</td>
        </tr>
    </table>

    <!-- 3. RINCIAN BIAYA RS (GRID 3 KOLOM) -->
    <div class="total-header">
        <span class="btn-help">?</span> Tarif Rumah Sakit : Rp <span class="total-amount" id="totalTarifDisplay">0</span>
    </div>

    <div class="row billing-grid">
        <!-- KOLOM 1 -->
        <div class="col-md-4">
            <div class="billing-item">
                <div class="billing-label"><span class="btn-help">?</span> Prosedur Non Bedah</div>
                <input type="number" name="prosedur_non_bedah" class="billing-input tarif-item" value="0">
            </div>
            <div class="billing-item">
                <div class="billing-label"><span class="btn-help">?</span> Tenaga Ahli</div>
                <input type="number" name="tenaga_ahli" class="billing-input tarif-item" value="0">
            </div>
            <div class="billing-item">
                <div class="billing-label"><span class="btn-help">?</span> Radiologi</div>
                <input type="number" name="radiologi" class="billing-input tarif-item" value="0">
            </div>
            <div class="billing-item">
                <div class="billing-label"><span class="btn-help">?</span> Rehabilitasi</div>
                <input type="number" name="rehabilitasi" class="billing-input tarif-item" value="0">
            </div>
            <div class="billing-item">
                <div class="billing-label"><span class="btn-help">?</span> Obat</div>
                <input type="number" name="obat" class="billing-input tarif-item" value="0">
            </div>
            <div class="billing-item">
                <div class="billing-label"><span class="btn-help">?</span> Alkes</div>
                <input type="number" name="alkes" class="billing-input tarif-item" value="0">
            </div>
        </div>

        <!-- KOLOM 2 -->
        <div class="col-md-4">
            <div class="billing-item">
                <div class="billing-label"><span class="btn-help">?</span> Prosedur Bedah</div>
                <input type="number" name="prosedur_bedah" class="billing-input tarif-item" value="0">
            </div>
            <div class="billing-item">
                <div class="billing-label"><span class="btn-help">?</span> Keperawatan</div>
                <input type="number" name="keperawatan" class="billing-input tarif-item" value="0">
            </div>
            <div class="billing-item">
                <div class="billing-label"><span class="btn-help">?</span> Laboratorium</div>
                <input type="number" name="laboratorium" class="billing-input tarif-item" value="0">
            </div>
            <div class="billing-item">
                <div class="billing-label"><span class="btn-help">?</span> Kamar / Akomodasi</div>
                <input type="number" name="kamar" class="billing-input tarif-item" value="<?= $billing['kamar'] ?? 0 ?>">
            </div>
            <div class="billing-item">
                <div class="billing-label"><span class="btn-help">?</span> Obat Kronis</div>
                <input type="number" name="obat_kronis" class="billing-input tarif-item" value="0">
            </div>
            <div class="billing-item">
                <div class="billing-label"><span class="btn-help">?</span> BMHP</div>
                <input type="number" name="bmhp" class="billing-input tarif-item" value="0">
            </div>
        </div>

        <!-- KOLOM 3 -->
        <div class="col-md-4">
            <div class="billing-item">
                <div class="billing-label"><span class="btn-help">?</span> Konsultasi</div>
                <input type="number" name="konsultasi" class="billing-input tarif-item" value="0">
            </div>
            <div class="billing-item">
                <div class="billing-label"><span class="btn-help">?</span> Penunjang</div>
                <input type="number" name="penunjang" class="billing-input tarif-item" value="0">
            </div>
            <div class="billing-item">
                <div class="billing-label"><span class="btn-help">?</span> Pelayanan Darah</div>
                <input type="number" name="pelayanan_darah" class="billing-input tarif-item" value="0">
            </div>
            <div class="billing-item">
                <div class="billing-label"><span class="btn-help">?</span> Rawat Intensif</div>
                <input type="number" name="rawat_intensif" class="billing-input tarif-item" value="0">
            </div>
            <div class="billing-item">
                <div class="billing-label"><span class="btn-help">?</span> Obat Kemoterapi</div>
                <input type="number" name="obat_kemoterapi" class="billing-input tarif-item" value="0">
            </div>
            <div class="billing-item">
                <div class="billing-label"><span class="btn-help">?</span> Sewa Alat</div>
                <input type="number" name="sewa_alat" class="billing-input tarif-item" value="0">
            </div>
        </div>
    </div>

    <div class="text-center mt-3 mb-5">
        <label class="small text-muted">
            <input type="checkbox" checked disabled> Menyatakan benar bahwa data tarif yang tersebut di atas adalah benar sesuai dengan kondisi yang sesungguhnya.
        </label>
    </div>

</div>

        <!-- SECTION DATA KLINIS (TEKANAN DARAH) -->
<div class="text-center mb-4">
    <h6 class="text-muted small border-bottom pb-2 mb-3">Data Klinis</h6>
    <div class="d-flex justify-content-center gap-3">
        <div class="text-center">
            <p class="small text-muted mb-1"><i>Tekanan Darah (mmHg):</i></p>
            <div class="d-flex gap-2">
                <div>
                    <input type="number" id="sistole" class="form-control text-center" style="width: 70px; background-color: #fdfde0; border-radius: 8px;" value="0">
                    <label class="small text-muted mt-1">Sistole</label>
                </div>
                <div>
                    <input type="number" id="diastole" class="form-control text-center" style="width: 70px; background-color: #fdfde0; border-radius: 8px;" value="0">
                    <label class="small text-muted mt-1">Diastole</label>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODUL iDRG (Sesuai Gambar) -->
<div class="card shadow-sm mb-5">
    <div class="card-header bg-white p-0">
        <ul class="nav nav-tabs border-bottom-0">
            <li class="nav-item">
                <a class="nav-link active px-4" style="border-radius: 0; border-top: 2px solid #007bff; background: #fff;">iDRG</a>
            </li>
        </ul>
    </div>
    <div class="card-body p-4">
        <!-- Input Diagnosa -->
        <div class="row mb-3 align-items-center">
            <div class="col-md-2 small fw-bold">Diagnosa <span class="text-muted">(ICD-10)</span>:</div>
            <div class="col-md-10 input-wrapper">
                <i class="fas fa-search" style="position: absolute; left: 25px; top: 12px; color: #aaa; z-index: 5;"></i>
                <input type="text" class="form-control form-control-sm rounded-pill ps-5" style="background-color: #fdfde0;" placeholder="Cari Diagnosa..." onkeyup="setupSearch(this, '#dropIDRGDiag', 'diagnosa', 'iDRG')">
                <div id="dropIDRGDiag" class="dropdown-menu shadow w-100"></div>
            </div>
        </div>

        <!-- Input Prosedur -->
        <div class="row mb-3 align-items-center">
            <div class="col-md-2 small fw-bold">Prosedur <span class="text-muted">(ICD-9-CM)</span>:</div>
            <div class="col-md-10 input-wrapper">
                <i class="fas fa-search" style="position: absolute; left: 25px; top: 12px; color: #aaa; z-index: 5;"></i>
                <input type="text" class="form-control form-control-sm rounded-pill ps-5" style="background-color: #fdfde0;" placeholder="Cari Prosedur..." onkeyup="setupSearch(this, '#dropIDRGProc', 'prosedur', 'iDRG')">
                <div id="dropIDRGProc" class="dropdown-menu shadow w-100"></div>
            </div>
        </div>

        <!-- Tabel Hasil Pilihan (Diagnosa/Prosedur iDRG) -->
        <div class="row">
            <div class="col-md-12">
                <table class="table table-sm table-bordered small" id="tableListIDRG">
                    <tbody id="listIDRGItem">
                        <!-- Data Diagnosa/Prosedur iDRG muncul di sini -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tombol Grouping (Kanan Bawah Box) -->
        <div class="text-end mt-2">
            <button class="btn btn-dark btn-sm px-4 fw-bold" style="background-color: #2c3e50;" onclick="prosesGroupingIDRG()">Grouping</button>
        </div>
    </div>
</div>

<!-- FOOTER BAR (Hapus Klaim & Simpan) -->
<div class="fixed-bottom bg-secondary bg-opacity-25 border-top p-2">
    <div class="container-fluid d-flex justify-content-between">
        <button class="btn btn-light btn-sm border px-4" onclick="hapusKlaim()">Hapus Klaim</button>
        <button class="btn btn-light btn-sm border px-4" onclick="setDataKlaim()">Simpan</button>
    </div>
</div>

        <!-- MODUL INACBG -->
        <div class="col-md-12">
            <div class="card border-start border-4 border-primary">
                <div class="card-header bg-primary text-white py-2">MODUL INACBG (DATA KLAIM)</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6 border-end">
                            <label class="small fw-bold">Diagnosa INACBG:</label>
                            <div class="input-wrapper mb-2"><i class="fas fa-search"></i><input type="text" class="form-control form-control-sm search-khanza" placeholder="Cari Diagnosa..." onkeyup="setupSearch(this, '#dropInaDiag', 'diagnosa', 'INACBG')"><div id="dropInaDiag" class="dropdown-menu shadow w-100"></div></div>
                            <table class="table table-sm table-bordered table-coding" id="tableInaDiag"><thead><tr class="table-primary text-center"><th>Kode</th><th>Penyakit</th><th width="40">#</th></tr></thead><tbody></tbody></table>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold">Prosedur INACBG:</label>
                            <div class="input-wrapper mb-2"><i class="fas fa-search"></i><input type="text" class="form-control form-control-sm search-khanza" placeholder="Cari Prosedur..." onkeyup="setupSearch(this, '#dropInaProc', 'prosedur', 'INACBG')"><div id="dropInaProc" class="dropdown-menu shadow w-100"></div></div>
                            <table class="table table-sm table-bordered table-coding" id="tableInaProc"><thead><tr class="table-info text-center"><th>Kode</th><th>Deskripsi</th><th width="40">#</th></tr></thead><tbody></tbody></table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- HASIL GROUPING -->
        <div class="col-md-12">
            <div class="card bg-primary text-white shadow-lg">
                <div class="card-body py-4">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center border-end"><small class="d-block opacity-75">CBG CODE</small><h1 class="fw-bold mb-0" id="res_code">--</h1></div>
                        <div class="col-md-7 px-4"><small class="d-block opacity-75">DESKRIPSI GROUPING</small><h4 class="fw-bold mb-0" id="res_desc">Menunggu Grouping...</h4></div>
                        <div class="col-md-3 text-center border-start"><small class="d-block opacity-75">TARIF E-KLAIM</small><h2 class="fw-bold mb-0" id="res_tariff">Rp 0</h2></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FOOTER ACTION BAR -->
<div class="action-bar border-top">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <div class="small fw-bold text-muted"><i class="fas fa-user-edit me-1"></i> CODER: <?= session()->get('nik') ?></div>
        <div class="d-flex gap-2">
            <button class="btn btn-warning px-4 fw-bold" onclick="setDataKlaim()"><i class="fas fa-cloud-upload-alt me-2"></i> SET DATA KLAIM</button>
            <button class="btn btn-info px-4 fw-bold text-white" onclick="importCoding()"><i class="fas fa-file-import me-2"></i> IMPORT iDRG</button>
            <button class="btn btn-primary px-5 fw-bold shadow" onclick="prosesGrouping()"><i class="fas fa-sync-alt me-2"></i> GROUPING</button>
            <button class="btn btn-success px-4 fw-bold" id="btnFinal" disabled onclick="finalisasi()"><i class="fas fa-check-double me-2"></i> FINAL KLAIM</button>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<script>
    const BASE_URL = '<?= base_url() ?>';
    const NO_RAWAT = $('#no_rawat').val();
    const NO_SEP = $('#no_sep').val();

    $(document).ready(() => {
        calculateTotal();
        loadAllTables();
        $('.tarif-item').on('input', calculateTotal);
    });

    function calculateTotal() {
        let total = 0;
        $('.tarif-item').each(function() { total += Number($(this).val()) || 0; });
        $('#totalTarifDisplay').text(new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(total));
    }

    function setupSearch(input, dropId, type, source) {
        let keyword = $(input).val();
        if(keyword.length < 3) return $(dropId).removeClass('show');
        $.post(BASE_URL + '/detailklaim/cari_icd', { type, source, keyword }, (res) => {
            let html = '';
            if(res.data) {
                res.data.forEach(item => {
                    html += `<a class="dropdown-item border-bottom py-2" href="javascript:void(0)" onclick="tambahItem('${item.kode || item.code}', '${type}', '${source}', '${item.validcode || 1}', '${item.accpdx || 'Y'}')">
                        <span class="badge bg-secondary me-2">${item.kode || item.code}</span> ${item.description}</a>`;
                });
            }
            $(dropId).html(html || '<div class="p-2 text-danger">Tidak ditemukan</div>').addClass('show');
        });
    }

    function tambahItem(kode, type, source, validcode, accpdx) {
        $.post(BASE_URL + '/detailklaim/tambah_item', { no_rawat: NO_RAWAT, kode, type, source, validcode, accpdx }, (res) => {
            $('.dropdown-menu').removeClass('show');
            $('.search-khanza').val('');
            if(res.status == 'success') { loadAllTables(); } 
            else { Swal.fire('Error', res.message, 'error'); }
        });
    }

    function loadAllTables() {
        $.get(BASE_URL + '/detailklaim/get_coding_data/' + NO_RAWAT.replaceAll('/', '_'), (res) => {
            renderTable('#tableIDRGDiag tbody', res.diagnosa_idrg, 'idrg_diag');
            renderTable('#tableIDRGProc tbody', res.prosedur_idrg, 'idrg_proc');
            renderTable('#tableInaDiag tbody', res.diagnosa, 'ina_diag');
            renderTable('#tableInaProc tbody', res.prosedur, 'ina_proc');
        });
    }

    function renderTable(selector, data, modul) {
        let html = '';
        data.forEach(d => {
            let prio = d.prioritas == 1 ? '<span class="badge bg-primary badge-prio">Primary</span>' : '<span class="badge bg-secondary badge-prio">Secondary</span>';
            html += `<tr><td class="text-center fw-bold">${d.code || d.kode}</td><td>${d.nm_penyakit || d.deskripsi_pendek} ${prio}</td><td class="text-center"><i class="fas fa-trash text-muted cursor-pointer" onclick="hapus('${d.code || d.kode}', '${modul}')"></i></td></tr>`;
        });
        $(selector).html(html || '<tr><td colspan="3" class="text-center text-muted small py-3">Kosong</td></tr>');
    }

    function hapus(kode, modul) {
        $.post(BASE_URL + '/detailklaim/hapus_item', { no_rawat: NO_RAWAT, kode, modul }, () => loadAllTables());
    }

    /**
 * 1. Simpan (Kirim Data Klaim)
 * Implementasi dari Java: kirimKlaim() & updateDataClaim()
 */
    async function setDataKlaim() {
        Swal.fire({ title: 'Menyimpan Data...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
        
        let payload = {
            no_sep: NO_SEP,
            no_reg: NO_RAWAT,
            tgl_awal: $('#tgl_masuk').val() + ' ' + $('#jam_masuk').val(),
            tgl_akhir: $('#tgl_pulang').val() + ' ' + $('#jam_pulang').val(),
            cara_masuk: $('#cara_masuk').val(),
            discharge_status: $('#discharge_status').val(),
            sistole: $('#sistole').val(),
            diastole: $('#diastole').val(),
            birth_weight: $('#berat_lahir').val(),
            // Ambil semua tarif dari input billing
            kamar: $('input[name="kamar"]').val(),
            obat: $('input[name="obat"]').val(),
            lab: $('input[name="laboratorium"]').val(),
            radiologi: $('input[name="radiologi"]').val(),
            non_bedah: $('input[name="prosedur_non_bedah"]').val(),
            bedah: $('input[name="prosedur_bedah"]').val(),
            konsultasi: $('input[name="konsultasi"]').val(),
            keperawatan: $('input[name="keperawatan"]').val(),
            tenaga_ahli: $('input[name="tenaga_ahli"]').val(),
            penunjang: $('input[name="penunjang"]').val(),
            obat_kronis: $('input[name="obat_kronis"]').val(),
            alkes: $('input[name="alkes"]').val(),
            bmhp: $('input[name="bmhp"]').val(),
            sewa_alat: $('input[name="sewa_alat"]').val(),
        };

        try {
            // bridge_request_internal di Controller akan menangani Create/Update otomatis
            const res = await $.post(BASE_URL + '/detailklaim/create_or_update_claim', payload);
            Swal.close();
            if (res.metadata.code == 200) {
                Swal.fire('Berhasil', 'Data Klaim Berhasil Disimpan.', 'success');
            } else {
                Swal.fire('Error', res.metadata.message, 'error');
            }
        } catch (e) {
            Swal.fire('Error', 'Gagal terhubung ke server bridging.', 'error');
        }
    }

    /**
     * 2. Grouping iDRG
     * Implementasi dari Java: setDRG()
     */
    async function prosesGroupingIDRG() {
        Swal.fire({ title: 'Proses Grouping iDRG...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
        
        // Ambil daftar diagnosa & prosedur iDRG dari database lokal
        $.get(BASE_URL + '/detailklaim/get_coding_data/' + NO_RAWAT.replaceAll('/', '_'), async function(res) {
            let diagStr = res.diagnosa_idrg.map(d => d.code).join('#');
            let procStr = res.prosedur_idrg.map(p => p.kode).join('#');

            const groupingRes = await $.post(BASE_URL + '/detailklaim/bridge_proxy', {
                act: 'setDiagnosaIDRG',
                json_data: JSON.stringify({
                    no_sep: NO_SEP,
                    diagnosa: diagStr,
                    prosedure: procStr
                })
            });

            Swal.close();
            if (groupingRes.metadata.code == 200) {
                Swal.fire('Sukses', 'Grouping iDRG Berhasil.', 'success');
                // Update UI hasil grouping jika diperlukan (mdc_number, drg_code, dll)
            } else {
                Swal.fire('Gagal Grouping', groupingRes.metadata.message, 'error');
            }
        });
    }

    /**
     * 3. Hapus Klaim (Batal Final / Edit Mode)
     * Implementasi dari Java: editKlaim() / editINACBG()
     */
    function hapusKlaim() {
        Swal.fire({
            title: 'Batalkan Finalisasi?',
            text: "Klaim akan kembali ke status Normal (Bisa diedit).",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Batalkan!',
            cancelButtonText: 'Tidak'
        }).then(async (result) => {
            if (result.isConfirmed) {
                Swal.fire({ title: 'Memproses...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
                const res = await $.post(BASE_URL + '/detailklaim/bridge_proxy', {
                    act: 'editKlaim',
                    json_data: JSON.stringify({ no_sep: NO_SEP })
                });
                Swal.close();
                if (res.metadata.code == 200) {
                    Swal.fire('Berhasil', 'Status klaim telah dikembalikan ke Normal.', 'success');
                } else {
                    Swal.fire('Gagal', res.metadata.message, 'error');
                }
            }
        });
    }

    async function importCoding() {
        Swal.fire({ title: 'Import iDRG...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
        const res = await $.post(BASE_URL + '/detailklaim/import_coding', { no_sep: NO_SEP, no_rawat: NO_RAWAT });
        Swal.close();
        if(res.status == 'success') { loadAllTables(); Swal.fire('Sukses', 'Coding iDRG masuk ke INACBG', 'success'); }
        else Swal.fire('Gagal', res.message, 'error');
    }

    async function prosesGrouping() {
        Swal.fire({ title: 'Grouping...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
        const res = await $.post(BASE_URL + '/detailklaim/bridge_proxy', { act: 'setGroupingINACBG', json_data: JSON.stringify({ no_sep: NO_SEP }) });
        Swal.close();
        if(res.metadata.code == 200) {
            $('#res_code').text(res.response_inacbg.cbg.code);
            $('#res_desc').text(res.response_inacbg.cbg.description);
            $('#res_tariff').text(new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(res.response_inacbg.tariff));
            $('#btnFinal').prop('disabled', false);
        } else { Swal.fire('Gagal', res.metadata.message, 'error'); }
    }
</script>
<?= $this->endSection(); ?>