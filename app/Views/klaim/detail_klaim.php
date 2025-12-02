<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid mt-3 mb-5">
    
    <!-- Header Info Pasien -->
    <div class="card shadow-sm mb-3">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Detail Klaim: <?= $pasien['no_sep'] ?></h5>
        </div>
        <div class="card-body py-2" style="font-size: 0.9rem;">
            <!-- Baris 1: Identitas -->
            <div class="row mb-2">
                <div class="col-md-3"><strong>No. Rawat:</strong> <span id="val_no_rawat" class="text-primary fw-bold"><?= $pasien['no_rawat'] ?></span></div>
                <div class="col-md-3"><strong>No. RM:</strong> <?= $pasien['no_rkm_medis'] ?></div>
                <div class="col-md-3"><strong>Nama:</strong> <?= $pasien['nm_pasien'] ?></div>
                <div class="col-md-3"><strong>JK/Tgl Lahir:</strong> <?= $pasien['jk'] ?> / <?= $pasien['tgl_lahir'] ?></div>
            </div>

            <!-- Baris 2: Pelayanan (Editable) -->
            <div class="row align-items-center bg-light p-2 rounded border">
                <div class="col-md-3">
                    <label class="fw-bold mb-0 d-block">No. Kartu:</label>
                    <span id="val_no_kartu"><?= $pasien['no_peserta'] ?></span>
                </div>
                
                <div class="col-md-3">
                    <label class="fw-bold mb-0 d-block">Tgl Masuk:</label>
                    <span id="val_tgl_masuk"><?= $pasien['tgl_registrasi'].' '.$pasien['jam_reg'] ?></span>
                </div>
                
                <!-- TGL PULANG (EDITABLE) -->
                <div class="col-md-3">
                    <label class="fw-bold mb-0">Tgl Pulang:</label>
                    <?php 
                        $tgl_jam = explode(' ', $pasien['tgl_pulang_real'] ?? date('Y-m-d H:i:s'));
                        $tgl_plg = $tgl_jam[0] ?? date('Y-m-d');
                        $jam_plg = $tgl_jam[1] ?? '00:00:00';
                    ?>
                    <div class="input-group input-group-sm mt-1">
                        <input type="date" class="form-control" id="edit_tgl_pulang" value="<?= $tgl_plg ?>">
                        <input type="time" class="form-control" id="edit_jam_pulang" value="<?= $jam_plg ?>" step="1">
                    </div>
                </div>

                <!-- DOKTER DPJP (EDITABLE DROPDOWN) -->
                <div class="col-md-3">
                    <label class="fw-bold mb-0">DPJP:</label>
                    <div class="input-group input-group-sm mt-1">
                        <select class="form-select" id="kd_dokter_select">
                            <option value="" disabled>Pilih Dokter</option>
                            <?php foreach($list_dokter as $dok): ?>
                                <?php 
                                    // Auto select jika nama sama
                                    $selected = (trim($dok['nm_dokter']) == trim($pasien['nm_dokter'])) ? 'selected' : ''; 
                                ?>
                                <option value="<?= $dok['nm_dokter'] ?>" <?= $selected ?>>
                                    <?= $dok['nm_dokter'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="row mt-2">
                 <div class="col-12">
                     <strong>Status Pelayanan:</strong> <span id="val_status_lanjut" class="badge bg-info text-dark"><?= $pasien['status_lanjut'] ?></span>
                 </div>
            </div>
        </div>
    </div>

    <!-- Hidden Fields -->
    <input type="hidden" id="nik_coder" value="<?= $nik_coder ?>">
    <input type="hidden" id="nm_poli" value="<?= $pasien['ruang_rawat'] ?>">
    
    <!-- Status Bar -->
    <div id="statusProses" class="alert alert-secondary py-2 px-3 mb-3 fw-bold text-center" style="display:none;"></div>

    <div class="row">
        <!-- Kolom Kiri: Form Tarif -->
        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <span class="fw-bold">Data Pelayanan & Tarif</span>
                    <button class="btn btn-sm btn-warning" onclick="hitungBillingLocal()"><i class="fas fa-sync-alt"></i> Refresh Billing</button>
                </div>
                <div class="card-body overflow-auto" style="max-height: 750px;">
                    <!-- Data Klinis -->
                    <h6 class="text-primary border-bottom pb-1 mb-2">Data Klinis</h6>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="small fw-bold">Cara Pulang</label>
                            <select class="form-select form-select-sm" id="cara_pulang">
                                <option value="1">Atas persetujuan dokter</option>
                                <option value="2">Dirujuk</option>
                                <option value="3">Atas permintaan sendiri</option>
                                <option value="4">Meninggal</option>
                                <option value="5">Lain-lain</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="small fw-bold">Cara Masuk</label>
                            <select class="form-select form-select-sm" id="cara_masuk">
                                <option value="gp">Rujukan FKTP</option>
                                <option value="emd">Dari IGD</option>
                                <option value="outp">Dari Rawat Jalan</option>
                                <option value="inp">Dari Rawat Inap</option>
                            </select>
                        </div>
                        <div class="col-4">
                            <label class="small fw-bold">Berat Lahir (gr)</label>
                            <input type="number" class="form-control form-control-sm" id="berat_lahir" value="0">
                        </div>
                        <div class="col-4">
                            <label class="small fw-bold">Sistole</label>
                            <input type="number" class="form-control form-control-sm" id="sistole" value="120">
                        </div>
                        <div class="col-4">
                            <label class="small fw-bold">Diastole</label>
                            <input type="number" class="form-control form-control-sm" id="diastole" value="80">
                        </div>
                    </div>

                    <!-- Rincian Biaya -->
                    <h6 class="text-primary border-bottom pb-1 mb-2">Rincian Biaya (Billing)</h6>
                    <form id="formTarif">
                        <?php 
                        $fields = [
                            'tf_non_bedah' => 'Prosedur Non Bedah',
                            'tf_bedah' => 'Prosedur Bedah',
                            'tf_konsultasi' => 'Konsultasi',
                            'tf_tenaga_ahli' => 'Tenaga Ahli',
                            'tf_keperawatan' => 'Keperawatan',
                            'tf_penunjang' => 'Penunjang',
                            'tf_radiologi' => 'Radiologi',
                            'tf_laboratorium' => 'Laboratorium',
                            'tf_darah' => 'Pelayanan Darah',
                            'tf_rehabilitasi' => 'Rehabilitasi',
                            'tf_kamar' => 'Kamar / Akomodasi',
                            'tf_intensif' => 'Rawat Intensif',
                            'tf_obat' => 'Obat',
                            'tf_alkes' => 'Alkes',
                            'tf_bmhp' => 'BMHP',
                            'tf_sewa_alat' => 'Sewa Alat'
                        ];
                        foreach($fields as $id => $label): ?>
                        <div class="row g-2 align-items-center mb-1">
                            <label class="col-5 small text-muted"><?= $label ?></label>
                            <div class="col-7"><input type="number" class="form-control form-control-sm tarif-input text-end" id="<?= $id ?>" value="0"></div>
                        </div>
                        <?php endforeach; ?>
                    </form>

                    <div class="mt-3 p-2 bg-success bg-opacity-10 border border-success rounded text-end">
                        <strong>Total: Rp. <span id="total_billing" class="fs-5 text-success">0</span></strong>
                    </div>

                    <div class="d-grid gap-2 mt-3">
                        <button class="btn btn-primary fw-bold" onclick="actionClaim('create')"><i class="fas fa-save me-1"></i> SIMPAN / UPDATE KLAIM</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Coding & Result -->
        <div class="col-lg-7">
            <!-- Tabs -->
            <ul class="nav nav-tabs nav-justified" id="claimTabs" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active fw-bold" id="coding-tab" data-bs-toggle="tab" data-bs-target="#coding" type="button">Coding (ICD-10/9)</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link fw-bold" id="result-tab" data-bs-toggle="tab" data-bs-target="#result" type="button">Hasil Grouping</button>
                </li>
            </ul>

            <div class="tab-content border border-top-0 p-3 bg-white shadow-sm" style="min-height: 600px;">
                <!-- TAB 1: CODING -->
                <div class="tab-pane fade show active" id="coding">
                    <!-- Tabel Diagnosa -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="fw-bold text-success"><i class="fas fa-stethoscope"></i> Diagnosa (ICD-10)</label>
                            <button class="btn btn-sm btn-success" onclick="openModal('diagnosa')"><i class="fas fa-plus"></i> Tambah</button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm table-hover" id="tableDiagnosa">
                                <thead class="table-light">
                                    <tr>
                                        <th width="15%">Kode</th>
                                        <th>Deskripsi</th>
                                        <th width="15%" class="text-center">Prioritas</th>
                                        <th width="10%" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(empty($diagnosa)): ?>
                                        <tr><td colspan="4" class="text-center text-muted">Belum ada diagnosa</td></tr>
                                    <?php else: ?>
                                        <?php foreach($diagnosa as $d): ?>
                                        <tr>
                                            <td class="fw-bold"><?= $d['kode'] ?></td>
                                            <td><?= $d['deskripsi'] ?></td>
                                            <td class="text-center"><?= $d['prioritas'] == 1 ? '<span class="badge bg-danger">Utama</span>' : '<span class="badge bg-secondary">Sekunder</span>' ?></td>
                                            <td class="text-center"><button class="btn btn-xs btn-danger" onclick="hapusItem('<?= $d['kode'] ?>', 'diagnosa')"><i class="fas fa-trash"></i></button></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tabel Prosedur -->
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="fw-bold text-primary"><i class="fas fa-procedures"></i> Prosedur (ICD-9 CM)</label>
                            <button class="btn btn-sm btn-primary" onclick="openModal('prosedur')"><i class="fas fa-plus"></i> Tambah</button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm table-hover" id="tableProsedur">
                                <thead class="table-light">
                                    <tr>
                                        <th width="15%">Kode</th>
                                        <th>Deskripsi</th>
                                        <th width="15%" class="text-center">Prioritas</th>
                                        <th width="10%" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(empty($prosedur)): ?>
                                        <tr><td colspan="4" class="text-center text-muted">Belum ada prosedur</td></tr>
                                    <?php else: ?>
                                        <?php foreach($prosedur as $p): ?>
                                        <tr>
                                            <td class="fw-bold"><?= $p['kode'] ?></td>
                                            <td><?= $p['deskripsi'] ?></td>
                                            <td class="text-center"><?= $p['prioritas'] ?></td>
                                            <td class="text-center"><button class="btn btn-xs btn-danger" onclick="hapusItem('<?= $p['kode'] ?>', 'prosedur')"><i class="fas fa-trash"></i></button></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 mt-5">
                        <button class="btn btn-lg btn-success shadow" onclick="actionClaim('grouping')"><i class="fas fa-calculator me-2"></i> GROUPING INACBG</button>
                    </div>
                </div>

                <!-- TAB 2: HASIL -->
                <div class="tab-pane fade" id="result">
                    <div id="result_container" class="text-center py-5 text-muted">
                        <i class="fas fa-info-circle fa-3x mb-3 text-secondary opacity-50"></i><br>
                        Belum ada hasil grouping.<br>Silahkan lakukan <strong>Grouping INACBG</strong> terlebih dahulu.
                    </div>

                    <div id="result_content" style="display:none;">
                        <div class="alert alert-success border-success">
                            <h3 class="alert-heading fw-bold mb-0" id="cbg_code"></h3>
                            <p class="lead mb-0" id="cbg_desc"></p>
                            <hr>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-uppercase fw-bold">Tarif INACBG:</span>
                                <h2 class="fw-bold text-success mb-0">Rp. <span id="cbg_tarif">0</span></h2>
                            </div>
                        </div>

                        <div class="card mb-3">
                            <div class="card-header bg-light">Special CMG</div>
                            <div class="card-body" id="special_cmg_panel">
                                <p class="text-muted small fst-italic mb-0">Tidak ada Special CMG.</p>
                            </div>
                        </div>

                        <div class="row g-2 mt-4">
                            <div class="col-6">
                                <button class="btn btn-danger w-100 py-2 fw-bold" onclick="actionClaim('final')"><i class="fas fa-lock me-1"></i> FINAL KLAIM</button>
                            </div>
                            <div class="col-6">
                                <button class="btn btn-secondary w-100 py-2 fw-bold" onclick="actionClaim('edit')"><i class="fas fa-edit me-1"></i> EDIT ULANG</button>
                            </div>
                            <div class="col-12 mt-2">
                                <button class="btn btn-info w-100 text-white py-2 fw-bold" onclick="actionClaim('cetak')"><i class="fas fa-print me-1"></i> CETAK KLAIM (PDF)</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Pencarian -->
<div class="modal fade" id="modalCari" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white py-2">
                <h5 class="modal-title fs-6" id="modalTitle">Cari Data</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="text" class="form-control" id="keyword_cari" placeholder="Ketik Kode atau Nama Penyakit/Tindakan (Otomatis cari...)">
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-striped table-sm" style="font-size: 0.85rem;">
                        <thead class="table-light">
                            <tr>
                                <th width="20%">Kode</th>
                                <th>Deskripsi</th>
                                <th width="10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tabel_hasil_cari">
                            <tr><td colspan="3" class="text-center text-muted py-3">Mulai mengetik untuk mencari...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const noRawat = $('#val_no_rawat').text();
    const noSep = '<?= $pasien['no_sep'] ?>';
    const statusLanjut = $('#val_status_lanjut').text(); 
    
    const csrfTokenName = '<?= csrf_token() ?>'; 
    let csrfHash = '<?= csrf_hash() ?>';
    
    let currentSearchType = ''; 
    let searchTimer;

    $(document).ready(function() {
        hitungBillingLocal();
        
        if('<?= $pasien['final_klaim'] ?>' === 'true') {
            $('#result-tab').tab('show');
        }

        $('#modalCari').on('shown.bs.modal', function () {
            $('#keyword_cari').focus();
        });

        $('#modalCari').on('hidden.bs.modal', function () {
            $('#keyword_cari').val('');
            $('#tabel_hasil_cari').html('<tr><td colspan="3" class="text-center text-muted py-3">Mulai mengetik untuk mencari...</td></tr>');
        });

        $('#keyword_cari').on('input', function () {
            clearTimeout(searchTimer);
            let keyword = $(this).val();

            if(keyword.length < 2) {
                $('#tabel_hasil_cari').html('<tr><td colspan="3" class="text-center text-muted">Ketik minimal 2 karakter...</td></tr>');
                return;
            }

            $('#tabel_hasil_cari').html('<tr><td colspan="3" class="text-center text-primary"><i class="fas fa-spinner fa-spin"></i> Mencari...</td></tr>');

            searchTimer = setTimeout(function() {
                cariData(keyword);
            }, 500); 
        });
    });

    function openModal(type) {
        currentSearchType = type;
        if(type === 'diagnosa') {
            $('#modalTitle').html('<i class="fas fa-stethoscope me-2"></i> Cari Diagnosa (ICD-10)');
        } else {
            $('#modalTitle').html('<i class="fas fa-procedures me-2"></i> Cari Prosedur (ICD-9 CM)');
        }
        var modal = new bootstrap.Modal(document.getElementById('modalCari'));
        modal.show();
    }

    function hitungBillingLocal() {
        let postData = {
            no_rawat: noRawat,
            status_lanjut: statusLanjut
        };
        postData[csrfTokenName] = csrfHash;

        $.post('<?= base_url("detailklaim/hitung_billing") ?>', postData, function(res) {
            if(res.token) csrfHash = res.token; 
            
            $('#tf_non_bedah').val(Math.floor(res.non_bedah || 0));
            $('#tf_bedah').val(Math.floor(res.bedah || 0));
            $('#tf_konsultasi').val(Math.floor(res.konsultasi || 0));
            $('#tf_keperawatan').val(Math.floor(res.keperawatan || 0));
            $('#tf_radiologi').val(Math.floor(res.radiologi || 0));
            $('#tf_laboratorium').val(Math.floor(res.laborat || 0));
            $('#tf_obat').val(Math.floor(res.obat || 0));
            $('#tf_kamar').val(Math.floor(res.kamar_inap || 0));
            $('#tf_intensif').val(Math.floor(res.intensif || 0));
            $('#tf_alkes').val(Math.floor(res.alkes || 0));
            $('#tf_bmhp').val(Math.floor(res.bmhp || 0));
            $('#tf_sewa_alat').val(Math.floor(res.sewa_alat || 0));
            $('#tf_tenaga_ahli').val(Math.floor(res.tenaga_ahli || 0));
            $('#tf_penunjang').val(Math.floor(res.penunjang || 0));
            $('#tf_darah').val(Math.floor(res.darah || 0));
            $('#tf_rehabilitasi').val(Math.floor(res.rehabilitasi || 0));
            
            hitungTotalUI();
        }, 'json');
    }

    function hitungTotalUI() {
        let total = 0;
        $('.tarif-input').each(function() {
            total += parseFloat($(this).val()) || 0;
        });
        $('#total_billing').text(new Intl.NumberFormat('id-ID').format(total));
    }

    $('.tarif-input').on('input', function() {
        hitungTotalUI();
    });

    function cariData(keyword) {
        let postData = {
            type: currentSearchType,
            keyword: keyword
        };
        postData[csrfTokenName] = csrfHash;

        $.post('<?= base_url("detailklaim/cari_icd") ?>', postData, function(response) {
            if(response.token) csrfHash = response.token;

            let html = '';
            if(!response.data || response.data.length === 0) {
                html = '<tr><td colspan="3" class="text-center text-danger">Data tidak ditemukan</td></tr>';
            } else {
                response.data.forEach(item => {
                    let code = item.kode; 
                    let name = item.deskripsi.replace(/'/g, "\\'"); 

                    html += `<tr>
                        <td class="fw-bold font-monospace">${code}</td>
                        <td>${item.deskripsi}</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-success" onclick="simpanItem('${code}', '${name}')">
                                <i class="fas fa-check"></i> Pilih
                            </button>
                        </td>
                    </tr>`;
                });
            }
            $('#tabel_hasil_cari').html(html);

        }, 'json');
    }

    function simpanItem(code, name) {
        let postData = {
            no_rawat: noRawat,
            type: currentSearchType,
            code: code,
            status: statusLanjut
        };
        postData[csrfTokenName] = csrfHash;

        var modalEl = document.getElementById('modalCari');
        var modal = bootstrap.Modal.getInstance(modalEl);
        if(modal) modal.hide();

        $.post('<?= base_url("detailklaim/tambah_item") ?>', postData, function(response) {
            if(response.token) csrfHash = response.token;

            if(response.status === 'success') {
                location.reload(); 
            } else {
                alert('Gagal: ' + response.message);
                if(modal) modal.show(); 
            }
        }, 'json');
    }

    function hapusItem(code, type) {
        if(!confirm('Hapus item ini?')) return;

        let postData = {
            no_rawat: noRawat,
            type: type,
            code: code
        };
        postData[csrfTokenName] = csrfHash;

        $.post('<?= base_url("detailklaim/hapus_item") ?>', postData, function(response) {
            if(response.token) csrfHash = response.token;
            location.reload();
        }, 'json');
    }

    function actionClaim(actionType) {
        let act = '';
        let payload = {};

        if (actionType === 'create') {
            act = 'createClaim'; 
            let tglPulangFull = $('#edit_tgl_pulang').val() + ' ' + $('#edit_jam_pulang').val();

            payload = {
                no_sep: noSep,
                no_reg: noRawat,
                nama_pasien: '<?= $pasien['nm_pasien'] ?>',
                tgl_lahir: '<?= $pasien['tgl_lahir'] ?>',
                jk: '<?= $pasien['jk'] ?>',
                dokter: $('#kd_dokter_select').val(), // Ambil dari Dropdown
                kamar: $('#nm_poli').val(),
                
                non_bedah: $('#tf_non_bedah').val(),
                bedah: $('#tf_bedah').val(),
                konsultasi: $('#tf_konsultasi').val(),
                obat: $('#tf_obat').val(),
                keperawatan: $('#tf_keperawatan').val(),
                radiologi: $('#tf_radiologi').val(),
                laboratorium: $('#tf_laboratorium').val(),
                pelayanan_darah: $('#tf_darah').val(),
                rehabilitasi: $('#tf_rehabilitasi').val(),
                kamar: $('#tf_kamar').val(),
                rawat_intensif: $('#tf_intensif').val(),
                alkes: $('#tf_alkes').val(),
                bmhp: $('#tf_bmhp').val(),
                sewa_alat: $('#tf_sewa_alat').val(),
                tenaga_ahli: $('#tf_tenaga_ahli').val(),
                penunjang: $('#tf_penunjang').val(),

                cara_masuk: $('#cara_masuk').val(),
                discharge_status: $('#cara_pulang').val(),
                jenis: (statusLanjut === 'Ralan' ? '2' : '1'),
                
                tgl_awal: $('#val_tgl_masuk').text().trim(),
                tgl_akhir: tglPulangFull 
            };
        } 
        else if (actionType === 'grouping') {
            act = 'grouping'; 
            payload = { no_sep: noSep };
        }
        else if (actionType === 'final') {
            act = 'finalKlaim';
            payload = { no_sep: noSep };
        }
        else if (actionType === 'cetak') {
            act = 'cetakKlaim';
            payload = { no_sep: noSep };
        }

        showLoading(true);

        let bridgeData = {
            act: act,
            nik_coder: $('#nik_coder').val(),
            payload: JSON.stringify(payload)
        };
        bridgeData[csrfTokenName] = csrfHash;

        $.post('<?= base_url("detailklaim/bridge_request") ?>', bridgeData, function(response) {
            showLoading(false);
            if(response.token) csrfHash = response.token;

            if (response.metadata && response.metadata.code === 200) {
                if (actionType === 'create') {
                    showStatus('Data Klaim Berhasil Disimpan', 'success');
                } else if (actionType === 'grouping') {
                    showStatus('Grouping Berhasil', 'success');
                    displayResult(response.response_inacbg);
                    $('#result-tab').tab('show');
                } else if (actionType === 'final') {
                    showStatus('Klaim Final!', 'success');
                    location.reload();
                }
            } else {
                let msg = response.metadata ? response.metadata.message : 'Terjadi kesalahan server';
                showStatus('Error: ' + msg, 'danger');
            }
        }, 'json').fail(function() {
            showLoading(false);
            showStatus('Gagal terhubung ke server bridging', 'danger');
        });
    }

    function displayResult(data) {
        $('#result_container').hide();
        $('#result_content').show();
        if(data && data.cbg) {
            $('#cbg_code').text(data.cbg.code);
            $('#cbg_desc').text(data.cbg.description);
            $('#cbg_tarif').text(new Intl.NumberFormat('id-ID').format(data.tariff));
        }
    }

    function showStatus(msg, type) {
        $('#statusProses').removeClass('alert-success alert-danger alert-secondary')
                          .addClass('alert-' + type)
                          .text(msg)
                          .show()
                          .delay(5000).fadeOut();
    }

    function showLoading(show) {
        if(show) {
            $('#statusProses').removeClass('alert-success alert-danger').addClass('alert-secondary').html('<i class="fas fa-circle-notch fa-spin me-2"></i> Sedang memproses...').show();
        } else {
            $('#statusProses').hide();
        }
    }
</script>
<?= $this->endSection() ?>