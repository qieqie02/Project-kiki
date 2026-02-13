<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold text-primary"><?= $title ?></h4>
        
        <form action="" method="get" class="d-flex gap-2">
            <input type="date" name="tgl_awal" class="form-control form-control-sm" value="<?= $filter['tgl_awal'] ?>">
            <input type="date" name="tgl_akhir" class="form-control form-control-sm" value="<?= $filter['tgl_akhir'] ?>">
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
        </form>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th width="5%">No</th>
                            <th width="10%">Kode ICD</th>
                            <th>Nama Penyakit</th>
                            <th width="10%" class="text-center">Laki-Laki</th>
                            <th width="10%" class="text-center">Perempuan</th>
                            <th width="10%" class="text-center">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($data)): ?>
                            <tr><td colspan="6" class="text-center py-3">Tidak ada data ditemukan</td></tr>
                        <?php else: ?>
                            <?php $no = 1; foreach($data as $row): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td class="fw-bold"><?= $row['kd_penyakit'] ?></td>
                                <td><?= $row['nm_penyakit'] ?></td>
                                <td class="text-center"><?= number_format($row['jk_l']) ?></td>
                                <td class="text-center"><?= number_format($row['jk_p']) ?></td>
                                <td class="text-center fw-bold bg-light"><?= number_format($row['jumlah_kasus']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>