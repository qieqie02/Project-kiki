<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid p-4">
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h4 class="fw-bold text-primary mb-3"><?= $title ?></h4>
            <form action="" method="get" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Tanggal Awal</label>
                    <input type="date" name="tgl_awal" class="form-control" value="<?= $filter['tgl_awal'] ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Akhir</label>
                    <input type="date" name="tgl_akhir" class="form-control" value="<?= $filter['tgl_akhir'] ?>">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i> Tampilkan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-header bg-light fw-bold">Data Dasar</div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Total Tempat Tidur</span>
                        <span class="fw-bold"><?= number_format($indikator['total_bed']) ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Periode Hari</span>
                        <span class="fw-bold"><?= $indikator['periode_hari'] ?> Hari</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Hari Perawatan</span>
                        <span class="fw-bold"><?= number_format($raw['hari_perawatan']) ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Pasien Keluar (H+M)</span>
                        <span class="fw-bold"><?= number_format($raw['pasien_keluar']) ?></span>
                    </li>
                     <li class="list-group-item d-flex justify-content-between">
                        <span>Total Meninggal</span>
                        <span class="fw-bold"><?= number_format($raw['total_mati']) ?></span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-md-8">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="card bg-primary text-white text-center p-3 h-100">
                        <h3><?= number_format($indikator['bor'], 2) ?> %</h3>
                        <small>BOR (Bed Occupancy Rate)</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-success text-white text-center p-3 h-100">
                        <h3><?= number_format($indikator['alos'], 2) ?> Hari</h3>
                        <small>AVLOS (Avg Length of Stay)</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-warning text-dark text-center p-3 h-100">
                        <h3><?= number_format($indikator['toi'], 2) ?> Hari</h3>
                        <small>TOI (Turn Over Interval)</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-info text-white text-center p-3 h-100">
                        <h3><?= number_format($indikator['bto'], 2) ?> x</h3>
                        <small>BTO (Bed Turn Over)</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-danger text-white text-center p-3 h-100">
                        <h3><?= number_format($indikator['ndr'], 2) ?> ‰</h3>
                        <small>NDR (Net Death Rate)</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-dark text-white text-center p-3 h-100">
                        <h3><?= number_format($indikator['gdr'], 2) ?> ‰</h3>
                        <small>GDR (Gross Death Rate)</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>