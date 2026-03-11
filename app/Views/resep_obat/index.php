<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-calendar-check me-2"></i>Koreksi Dokter Resep Berdasarkan Registrasi</h5>
        </div>
        <div class="card-body">
            <!-- Row Filter -->
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-bold">Tanggal Registrasi</label>
                    <input type="date" id="filter_tanggal" class="form-control" value="<?= date('Y-m-d') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">No. Rekam Medis (Opsional)</label>
                    <input type="text" id="search_rm" class="form-control" placeholder="Masukkan No. RM...">
                </div>
                <div class="col-md-2">
                    <label class="form-label d-none d-md-block">&nbsp;</label>
                    <button class="btn btn-primary w-100" id="btn-cari">
                        <i class="fas fa-search me-1"></i> Tampilkan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div id="result-area" style="display:none;">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Tgl Registrasi</th>
                                <th>Info Resep & Rawat</th>
                                <th>Pasien</th>
                                <th>Dokter DPJP (Reg)</th>
                                <th>Dokter Resep</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="list-resep"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Update (Sama Seperti Sebelumnya) -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Perbaiki Dokter Resep</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="form-update">
                <div class="modal-body">
                    <input type="hidden" name="no_resep" id="edit_no_resep">
                    <div class="mb-3">
                        <label class="form-label fw-bold">No. Resep</label>
                        <input type="text" id="display_no_resep" class="form-control bg-light" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Dokter Baru</label>
                        <select name="kd_dokter_baru" id="kd_dokter_baru" class="form-select select2-dokter" style="width: 100%"></select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary w-100">Update Dokter Resep</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    
    $('#btn-cari').click(function() {
        const rm = $('#search_rm').val();
        const tgl = $('#filter_tanggal').val();

        // Validasi minimal salah satu harus diisi
        if(!rm && !tgl) {
            return Swal.fire('Perhatian', 'Pilih tanggal atau masukkan No RM', 'warning');
        }

        Swal.fire({ title: 'Memuat data...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });

        $.post('<?= base_url('resep-obat/search') ?>', { 
            no_rkm_medis: rm,
            tanggal: tgl 
        }, function(res) {
            Swal.close();
            if(res.status === 'success') {
                $('#result-area').show();
                let html = '';
                res.data.forEach(row => {
                    const isSama = (row.kd_dokter_reg === row.kd_dokter_resep);
                    const rowClass = isSama ? '' : 'table-danger-light';
                    const badgeClass = isSama ? 'bg-success' : 'bg-danger';

                    html += `
                        <tr class="${rowClass}">
                            <td class="ps-3 border-start border-4 ${isSama ? 'border-success' : 'border-danger'}">
                                <b>${row.tgl_registrasi}</b><br>
                                <small class="text-muted">Resep: ${row.tgl_peresepan}</small>
                            </td>
                            <td>
                                <b>${row.no_resep}</b><br>
                                <small class="text-muted">${row.no_rawat}</small>
                            </td>
                            <td><b>${row.nm_pasien}</b><br><small>${row.no_rkm_medis}</small></td>
                            <td><span class="badge bg-light text-dark border">${row.nm_dokter_reg}</span></td>
                            <td><span class="badge ${badgeClass}">${row.nm_dokter_resep}</span></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary" onclick="editDokter('${row.no_resep}')">
                                    <i class="fas fa-user-md"></i> Ubah
                                </button>
                            </td>
                        </tr>
                    `;
                });
                $('#list-resep').html(html);
            } else {
                $('#result-area').hide();
                Swal.fire('Kosong', res.message, 'info');
            }
        });
    });

    // CSS Tambahan
    $("<style>").prop("type", "text/css").html(`
        .table-danger-light { background-color: #fff8f8 !important; }
    `).appendTo("head");

    // Select2 & Update logic tetap sama seperti sebelumnya...
    $('.select2-dokter').select2({
        dropdownParent: $('#modalEdit'),
        ajax: {
            url: '<?= base_url('resep-obat/get-dokter') ?>',
            type: 'POST',
            dataType: 'json',
            delay: 250,
            data: function (params) { return { search: params.term }; },
            processResults: function (data) {
                return { results: $.map(data, function (item) { return { id: item.kd_dokter, text: item.nm_dokter }; }) };
            }
        },
        placeholder: 'Cari Nama Dokter...',
        minimumInputLength: 3
    });

    $('#form-update').submit(function(e) {
        e.preventDefault();
        $.post('<?= base_url('resep-obat/update') ?>', $(this).serialize(), function(res) {
            if(res.status === 'success') {
                Swal.fire('Berhasil', res.message, 'success');
                $('#modalEdit').modal('hide');
                $('#btn-cari').click();
            }
        });
    });
});

function editDokter(noResep) {
    $('#edit_no_resep').val(noResep);
    $('#display_no_resep').val(noResep);
    $('#modalEdit').modal('show');
}
</script>
<?= $this->endSection() ?>