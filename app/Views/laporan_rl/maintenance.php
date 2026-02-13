<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid p-5 text-center">
    <div class="py-5">
        <i class="fas fa-tools fa-4x text-muted mb-3"></i>
        <h2 class="fw-bold text-secondary">Sedang Dalam Pengembangan</h2>
        <p class="lead">Laporan <strong><?= $title ?></strong> belum tersedia saat ini.</p>
        <a href="<?= base_url('dashboard') ?>" class="btn btn-primary mt-3">Kembali ke Dashboard</a>
    </div>
</div>
<?= $this->endSection(); ?>