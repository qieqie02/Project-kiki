<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-flask me-2"></i>Koreksi Dokter Perujuk Lab</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-bold">Tgl Registrasi</label>
                    <input type="date" id="filter_tgl" class="form-control" value="<?= date('Y-m-d') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">No. RM (Opsional)</label>
                    <input type="text" id="filter_rm" class="form-control" placeholder="No. RM Pasien...">
                </div>
                <div class="col-md-2 align-self-end">
                    <button class="btn btn-primary w-100" id="btn-cari"><i class="fas fa-search me-1"></i> Tampilkan</button>
                </div>
            </div>
        </div>
    </div>

    <div id="result-area" style="display:none;">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">No. Permintaan / Tgl</th>
                                <th>Pasien</th>
                                <th>Dokter DPJP (Reg)</th>
                                <th>Dokter Perujuk (Lab)</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="list-data"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Update -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Ubah Dokter Perujuk</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="form-update">
                <div class="modal-body">
                    <input type="hidden" name="no_permintaan" id="edit_no">
                    <div class="mb-3">
                        <label class="form-label">Nomor Permintaan Lab</label>
                        <input type="text" id="display_no" class="form-control bg-light" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Dokter Perujuk Baru</label>
                        <select name="kd_dokter_baru" id="kd_dokter_baru" class="form-select select2-dokter" style="width: 100%"></select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary w-100">Simpan Perubahan</button>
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
        const payload = { tanggal: $('#filter_tgl').val(), no_rkm_medis: $('#filter_rm').val() };
        $.post('<?= base_url('permintaan-lab/search') ?>', payload, function(res) {
            if(res.status === 'success') {
                $('#result-area').show();
                let html = '';
                res.data.forEach(r => {
                    const isBeda = (r.kd_lab != r.kd_reg);
                    html += `<tr class="${isBeda ? 'table-danger' : ''}">
                        <td class="ps-3 border-start border-4 ${isBeda ? 'border-danger' : 'border-success'}">
                            <b>${r.no_permintaan}</b><br><small>${r.tgl_permintaan}</small>
                        </td>
                        <td><b>${r.nm_pasien}</b><br><small>${r.no_rkm_medis}</small></td>
                        <td><span class="badge bg-light text-dark border">${r.nm_reg}</span></td>
                        <td><span class="badge ${isBeda ? 'bg-danger' : 'bg-success'}">${r.nm_lab}</span></td>
                        <td class="text-center"><button class="btn btn-sm btn-primary" onclick="editData('${r.no_permintaan}')">Ubah</button></td>
                    </tr>`;
                });
                $('#list-data').html(html);
            } else {
                $('#result-area').hide();
                Swal.fire('Info', res.message, 'info');
            }
        });
    });

    $('.select2-dokter').select2({
        dropdownParent: $('#modalEdit'),
        ajax: {
            url: '<?= base_url('permintaan-lab/get-dokter') ?>',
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
        $.post('<?= base_url('permintaan-lab/update') ?>', $(this).serialize(), function(res) {
            if(res.status === 'success') {
                Swal.fire('Berhasil', res.message, 'success');
                $('#modalEdit').modal('hide');
                $('#btn-cari').click();
            }
        });
    });
});

function editData(no) {
    $('#edit_no').val(no);
    $('#display_no').val(no);
    $('#modalEdit').modal('show');
}
</script>
<style>.table-danger { background-color: #fff5f5 !important; }</style>
<?= $this->endSection() ?>