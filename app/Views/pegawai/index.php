<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <!-- 1. HEADER HALAMAN -->
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h4 class="fw-bold text-primary mb-0">
                <i class="fas fa-users-cog me-2"></i>Master Data Pegawai
            </h4>
            <p class="text-muted small mb-0">Kelola informasi rekening dan email pegawai untuk pengiriman slip jasa.</p>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <button type="button" class="btn btn-primary shadow-sm px-4" onclick="openAddModal()">
                <i class="fas fa-plus-circle me-1"></i> Tambah Pegawai
            </button>
        </div>
    </div>

    <!-- 2. TABEL DATA PEGAWAI -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="tablePegawai" class="table table-hover align-middle mb-0" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Nama Pegawai</th>
                            <th>Nomor Rekening</th>
                            <th>Bank</th>
                            <th>Kategori Staf</th>
                            <th>Email</th>
                            <th>Golongan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($pegawai as $p) : ?>
                        <tr>
                            <td class="ps-3">
                                <div class="fw-bold text-dark"><?= esc($p['nama_pegawai']) ?></div>
                            </td>
                            <td><code class="fw-bold text-primary"><?= esc($p['nomor_rekening']) ?></code></td>
                            <td><?= esc($p['nama_bank']) ?></td>
                            <td>
                                <span class="badge bg-light text-primary border border-primary small">
                                    <?= esc($p['kategori_staf']) ?>
                                </span>
                            </td>
                            <td><?= esc($p['email'] ?? '-') ?></td>
                            <td><small class="text-muted"><?= esc($p['golongan_status']) ?></small></td>
                            <td class="text-center">
                                <div class="btn-group shadow-sm border rounded">
                                    <button onclick='openEditModal(<?= json_encode($p) ?>)' class="btn btn-sm btn-white text-primary" title="Edit Data">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <!-- Menggunakan nomor_rekening (string) sebagai parameter hapus -->
                                    <button onclick="confirmHapusPegawai('<?= $p['nomor_rekening'] ?>', '<?= addslashes($p['nama_pegawai']) ?>')" class="btn btn-sm btn-white text-danger" title="Hapus">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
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

<!-- 3. MODAL FORM (TAMBAH / EDIT) -->
<div class="modal fade" id="modalPegawai" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white p-3">
                <h5 class="modal-title fw-bold" id="modalTitle">Tambah Pegawai</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <!-- FORM MULAI -->
            <form id="formPegawai" action="<?= base_url('pegawai/save') ?>" method="POST">
                <!-- PERBAIKAN: CSRF TOKEN UNTUK MENCEGAH ERROR 403 -->
                <?= csrf_field() ?>

                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nomor Rekening (Sebagai ID Unik)</label>
                        <input type="text" name="nomor_rekening" id="nomor_rekening" class="form-control" required placeholder="Masukkan nomor rekening...">
                        <div id="rekeningNote" class="form-text italic small text-danger" style="display:none;">Nomor rekening tidak dapat diubah saat mode edit.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Lengkap</label>
                        <input type="text" name="nama_pegawai" id="nama_pegawai" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-bold">Nama Bank</label>
                            <input type="text" name="nama_bank" id="nama_bank" class="form-control" placeholder="BJB / BRI / Mandiri">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-bold">Golongan / Status</label>
                            <input type="text" name="golongan_status" id="golongan_status" class="form-control" placeholder="Contoh: IV/a atau BLUD">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kategori Staf</label>
                        <select name="kategori_staf" id="kategori_staf" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Administrasi ASN">Administrasi ASN</option>
                            <option value="Administrasi Non ASN">Administrasi Non ASN</option>
                            <option value="Medis ASN">Medis ASN</option>
                            <option value="Medis Non ASN">Medis Non ASN</option>
                            <option value="Paramedis ASN">Paramedis ASN</option>
                            <option value="Paramedis Non ASN">Paramedis Non ASN</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Email Aktif (Untuk Kirim Slip)</label>
                        <input type="email" name="email" id="email" class="form-control" placeholder="nama@email.com">
                    </div>
                </div>
                <div class="modal-footer bg-light p-3">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 shadow-sm">Simpan Data</button>
                </div>
            </form>
            <!-- FORM SELESAI -->
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- Library CSS & JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    // A. Inisialisasi DataTable
    $('#tablePegawai').DataTable({
        pageLength: 10,
        ordering: true,
        language: {
            search: "Cari:",
            lengthMenu: "_MENU_ data",
            paginate: { previous: "<", next: ">" }
        }
    });

    // B. Notifikasi Flashdata
    <?php if (session()->getFlashdata('success')) : ?>
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: '<?= session()->getFlashdata('success') ?>', timer: 2500, showConfirmButton: false });
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')) : ?>
        Swal.fire({ icon: 'error', title: 'Gagal', text: '<?= session()->getFlashdata('error') ?>' });
    <?php endif; ?>
});

// C. Logic Modal Tambah
function openAddModal() {
    $('#modalTitle').text('Tambah Pegawai Baru');
    $('#formPegawai').attr('action', '<?= base_url('pegawai/save') ?>');
    
    // Reset Form
    $('#formPegawai')[0].reset();
    $('#nomor_rekening').prop('readonly', false);
    $('#rekeningNote').hide();
    
    $('#modalPegawai').modal('show');
}

// D. Logic Modal Edit
function openEditModal(data) {
    $('#modalTitle').text('Update Data Pegawai');
    $('#formPegawai').attr('action', '<?= base_url('pegawai/update') ?>');
    
    // Isi field dengan data yang ada
    $('#nomor_rekening').val(data.nomor_rekening).prop('readonly', true);
    $('#rekeningNote').show();
    
    $('#nama_pegawai').val(data.nama_pegawai);
    $('#nama_bank').val(data.nama_bank);
    $('#golongan_status').val(data.golongan_status);
    $('#kategori_staf').val(data.kategori_staf);
    $('#email').val(data.email);
    
    $('#modalPegawai').modal('show');
}

// E. Logic Konfirmasi Hapus
function confirmHapusPegawai(rekening, nama) {
    Swal.fire({
        title: 'Hapus Pegawai?',
        html: `Anda akan menghapus data <b>${nama}</b>.<br><small class="text-danger">Histori transaksi terkait rekening ${rekening} akan ikut terhapus.</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // Pengalihan ke fungsi delete di controller dengan ID rekening
            window.location.href = "<?= base_url('pegawai/delete') ?>/" + rekening;
        }
    });
}
</script>
<?= $this->endSection() ?>