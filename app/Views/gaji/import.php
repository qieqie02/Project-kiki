<?= $this->extend('layout/main') ?> <!-- Sesuaikan dengan nama layout utama Anda -->

<?= $this->section('content') ?>
<div class="container-fluid">
    <!-- Header & Breadcrumb -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-primary mb-0"><i class="fas fa-file-import me-2"></i>Olah Data & Import Jasa</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mt-2">
                    <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('gaji') ?>">Manajemen Gaji</a></li>
                    <li class="breadcrumb-item active">Import</li>
                </ol>
            </nav>
        </div>
        <a href="<?= base_url('gaji') ?>" class="btn btn-secondary shadow-sm">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="row justify-content-center">
        <!-- Kolom Kiri: Form Import -->
        <div class="col-md-7">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold text-success"><i class="fas fa-file-excel me-2"></i>Upload File Excel</h5>
                </div>
                <div class="card-body">
                    <!-- Alert Notifikasi -->
                    <?php if (session()->getFlashdata('success')) : ?>
                        <div class="alert alert-success border-0 shadow-sm mb-4">
                            <i class="fas fa-check-circle me-2"></i> <?= session()->getFlashdata('success') ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('gaji/process-import') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>

                        <!-- Dropdown Periode -->
                        <div class="row mb-4">
                            <div class="col-md-7">
                                <label class="form-label fw-bold">Pilih Bulan</label>
                                <select name="bulan" class="form-select form-select-lg" required>
                                    <option value="" disabled selected>-- Pilih Bulan --</option>
                                    <?php
                                    $months = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
                                    foreach ($months as $m) : ?>
                                        <option value="<?= $m ?>"><?= $m ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label fw-bold">Pilih Tahun</label>
                                <select name="tahun" class="form-select form-select-lg" required>
                                    <?php
                                    $currentYear = date('Y');
                                    for ($i = $currentYear - 1; $i <= $currentYear + 2; $i++) : ?>
                                        <option value="<?= $i ?>" <?= ($i == $currentYear) ? 'selected' : '' ?>><?= $i ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>

                        <!-- Input File -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Pilih File Excel (.xlsx)</label>
                            <input type="file" name="file_excel" class="form-control form-control-lg" accept=".xlsx" required>
                            <div class="form-text mt-2 text-muted">
                                <i class="fas fa-exclamation-triangle me-1"></i> Pastikan format file sesuai dengan template 21 kolom.
                            </div>
                        </div>

                        <!-- Tombol Submit -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg shadow-sm">
                                <i class="fas fa-upload me-2"></i>Proses Import Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Panduan & Danger Zone -->
        <div class="col-md-5">
            <!-- Card Panduan -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-info-circle me-2"></i>Panduan Import</h5>
                </div>
                <div class="card-body">
                    <ol class="small mb-0">
                        <li class="mb-2">Gunakan file <strong>Excel (.xlsx)</strong> terbaru.</li>
                        <li class="mb-2">Sistem secara otomatis akan melewati baris pertama (Header).</li>
                        <li class="mb-2"><strong>Format Angka:</strong> Jangan gunakan tanda titik, koma, atau simbol Rp (Contoh: 15000000).</li>
                        <li class="mb-2">Pastikan urutan kolom sesuai (Nama, Rekening, Bank, Golongan, s.d Keterangan).</li>
                        <li>Pastikan periode bulan dan tahun sudah benar sebelum mengklik upload.</li>
                    </ol>
                </div>
            </div>

            <!-- Danger Zone -->
            <div class="card border-0 shadow-sm border-start border-danger border-4">
                <div class="card-body">
                    <h6 class="fw-bold text-danger mb-2"><i class="fas fa-exclamation-circle me-2"></i>Zona Bahaya</h6>
                    <p class="text-muted small">Fitur ini akan menghapus <strong>SELURUH</strong> data jasa di database. Gunakan hanya jika Anda ingin mengulang import periode baru secara bersih.</p>
                    <button onclick="confirmReset()" class="btn btn-outline-danger btn-sm w-100 mt-2">
                        <i class="fas fa-trash-alt me-2"></i>Kosongkan Database Gaji
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPTS: SweetAlert2 & JS Logic -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmReset() {
        Swal.fire({
            title: 'Apakah Anda Yakin?',
            text: "Seluruh data pembayaran jasa akan dihapus secara permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus Semua!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "<?= base_url('gaji/truncate') ?>";
            }
        });
    }

    // Tampilkan loading saat proses upload dimulai
    document.querySelector('form').addEventListener('submit', function() {
        Swal.fire({
            title: 'Sedang Memproses...',
            text: 'Harap tunggu, sistem sedang membaca data Excel Anda.',
            allowOutsideClick: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    });
</script>
<?= $this->endSection() ?>