<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container mt-4">
    <div class="card shadow col-md-8 mx-auto">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="fas fa-file-csv me-2"></i> Import Data CSV</h5>
        </div>
        <div class="card-body">

            <!-- Menampilkan Pesan Sukses/Gagal dari Controller -->
            <?php if (session()->getFlashdata('pesan')) : ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i> <?= session()->getFlashdata('pesan') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-times-circle me-2"></i> <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Petunjuk Format -->
            <div class="alert alert-info small border-info">
                <strong><i class="fas fa-info-circle"></i> Petunjuk Format File:</strong><br>
                1. Gunakan file Excel lalu <b>Save As CSV (Comma delimited)</b>.<br>
                2. Pastikan urutan kolom sebagai berikut:<br>
                <ul class="mb-1">
                    <li><b>Kolom A:</b> Nomor SEP</li>
                    <li><b>Kolom B:</b> Biaya RS (Real Hospital)</li>
                    <li><b>Kolom C:</b> Biaya INACBG (Klaim)</li>
                </ul>
                <small class="text-muted">* Sistem otomatis melewatkan baris pertama (Header).</small>
            </div>

            <!-- Form Upload -->
            <!-- action mengarah ke function upload di Controller Import -->
            <form action="<?= base_url('import/upload') ?>" method="POST" enctype="multipart/form-data" class="p-3 border rounded bg-light">
                
                <div class="mb-4">
                    <label for="filecsv" class="form-label fw-bold">Pilih File CSV</label>
                    <input type="file" name="filecsv" id="filecsv" class="form-control" required accept=".csv">
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success fw-bold"><i class="fas fa-upload me-2"></i> Upload Sekarang</button>
                    <a href="<?= base_url('/') ?>" class="btn btn-outline-secondary">Batal / Kembali</a>
                </div>

            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>