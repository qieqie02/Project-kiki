<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-sync-alt me-2"></i>Koreksi Data Hubungan SEP - No. Rawat</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="input-group">
                                <input type="text" id="no_sep_search" class="form-control" placeholder="Masukkan Nomor SEP...">
                                <button class="btn btn-primary" id="btn-cari"><i class="fas fa-search me-1"></i> Cari</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hasil Pencarian -->
            <div id="result-area" style="display: none;">
                <div class="row">
                    <!-- SISI BPJS (Tabel Bridging SEP) -->
                    <div class="col-md-5">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-info text-white fw-bold">Data Bridging SEP (BPJS)</div>
                            <div class="card-body">
                                <table class="table table-sm table-borderless">
                                    <tr><th width="35%">No. SEP</th><td>: <span id="view_no_sep" class="fw-bold"></span></td></tr>
                                    <tr><th>Nama Pasien</th><td>: <span id="view_nama_bpjs"></span></td></tr>
                                    <tr><th>No. Kartu</th><td>: <span id="view_kartu"></span></td></tr>
                                    <tr><th>No. RM</th><td>: <span id="view_nomr_bpjs"></span></td></tr>
                                    <tr><th>Tgl. SEP</th><td>: <span id="view_tgl_sep"></span></td></tr>
                                    <tr><th>No. Rawat</th><td>: <span id="view_no_rawat_sep" class="badge bg-danger"></span></td></tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- SISI SIMRS (Tabel Reg Periksa & Pasien) -->
                    <div class="col-md-7">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-success text-white fw-bold">Data Registrasi & Pasien (SIMRS)</div>
                            <div class="card-body">
                                <div id="reg-info">
                                    <div class="row">
                                        <div class="col-md-6 border-end">
                                            <small class="text-muted fw-bold text-uppercase">Informasi Kunjungan</small>
                                            <table class="table table-sm table-borderless mt-2">
                                                <tr><th>No. Reg</th><td>: <span id="view_no_reg"></span></td></tr>
                                                <tr><th>Tgl. Daftar</th><td>: <span id="view_tgl_reg"></span></td></tr>
                                                <tr><th>Layanan</th><td>: <span id="view_lanjut"></span></td></tr>
                                                <tr><th>Status</th><td>: <span id="view_stts"></span></td></tr>
                                            </table>
                                        </div>
                                        <div class="col-md-6">
                                            <small class="text-muted fw-bold text-uppercase">Detail Pasien SIMRS</small>
                                            <table class="table table-sm table-borderless mt-2">
                                                <tr><th>No. RM</th><td>: <b id="view_rm_simrs"></b></td></tr>
                                                <tr><th>Nama</th><td>: <span id="view_nama_simrs"></span></td></tr>
                                                <tr><th>L/P</th><td>: <span id="view_jk"></span></td></tr>
                                                <tr><th>Tgl Lahir</th><td>: <span id="view_tgl_lahir"></span></td></tr>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="bg-light p-2 rounded mt-2">
                                        <small class="text-muted">Alamat: </small><br>
                                        <small id="view_alamat">-</small>
                                    </div>
                                </div>
                                <div id="reg-not-found" class="text-center py-4" style="display:none;">
                                    <i class="fas fa-user-slash fa-3x text-light mb-2"></i>
                                    <p class="text-muted">No. Rawat ini tidak terdeteksi di database SIMRS.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Update -->
                <div class="card border-primary shadow mt-4 mb-5">
                    <div class="card-body p-4">
                        <form id="form-update-sep">
                            <input type="hidden" name="no_sep" id="input_no_sep">
                            <div class="row align-items-center justify-content-center">
                                <div class="col-md-6 text-center">
                                    <label class="form-label fw-bold">Ubah ke Nomor Rawat Baru :</label>
                                    <input type="text" name="no_rawat_baru" id="no_rawat_baru" class="form-control form-control-lg text-center border-primary" placeholder="YYYY/MM/DD/000001" required>
                                    <div class="form-text text-danger">Pastikan No. Rawat tujuan sudah benar.</div>
                                    <button type="submit" class="btn btn-primary btn-lg w-100 mt-3"><i class="fas fa-save me-2"></i>Simpan Perubahan</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    
    $('#btn-cari').click(function() {
        const noSep = $('#no_sep_search').val();
        if(!noSep) return Swal.fire('Error', 'Isi No SEP!', 'warning');

        Swal.fire({ title: 'Mencari...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });

        $.post('<?= base_url('bridging-sep/search') ?>', { no_sep: noSep }, function(res) {
            Swal.close();
            if (res.status === 'success') {
                $('#result-area').fadeIn();
                const d = res.data;

                // Sisi BPJS
                $('#view_no_sep').text(d.no_sep);
                $('#view_nama_bpjs').text(d.nama_pasien);
                $('#view_kartu').text(d.no_kartu);
                $('#view_nomr_bpjs').text(d.nomr);
                $('#view_tgl_sep').text(d.tglsep);
                $('#view_no_rawat_sep').text(d.no_rawat);

                // Sisi SIMRS
                if (d.no_reg) {
                    $('#reg-info').show();
                    $('#reg-not-found').hide();
                    $('#view_no_reg').text(d.no_reg);
                    $('#view_tgl_reg').text(d.tgl_registrasi);
                    $('#view_lanjut').text(d.status_lanjut);
                    $('#view_stts').text(d.stts);
                    
                    // Detail Pasien
                    $('#view_rm_simrs').text(d.no_rkm_medis);
                    $('#view_nama_simrs').text(d.nm_pasien);
                    $('#view_jk').text(d.jk === 'L' ? 'Laki-laki' : 'Perempuan');
                    $('#view_tgl_lahir').text(d.tgl_lahir);
                    $('#view_alamat').text(d.alamat);
                } else {
                    $('#reg-info').hide();
                    $('#reg-not-found').show();
                }

                $('#input_no_sep').val(d.no_sep);
                $('#no_rawat_baru').val(d.no_rawat);

            } else {
                $('#result-area').hide();
                Swal.fire('Gagal', res.message, 'error');
            }
        });
    });

    $('#form-update-sep').submit(function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Update Data?',
            text: "Pastikan No. Rawat baru sudah sesuai dengan pendaftaran pasien.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Update'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post('<?= base_url('bridging-sep/update') ?>', $(this).serialize(), function(res) {
                    if (res.status === 'success') {
                        Swal.fire('Berhasil', res.message, 'success').then(() => { $('#btn-cari').click(); });
                    } else {
                        Swal.fire('Gagal', res.message, 'error');
                    }
                });
            }
        });
    });
});
</script>
<?= $this->endSection() ?>