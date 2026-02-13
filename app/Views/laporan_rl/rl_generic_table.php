<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold text-primary"><?= $title ?></h4>
        
        <?php if(isset($filter)): ?>
        <form action="" method="get" class="d-flex gap-2">
            <input type="date" name="tgl_awal" class="form-control form-control-sm" value="<?= $filter['tgl_awal'] ?>">
            <input type="date" name="tgl_akhir" class="form-control form-control-sm" value="<?= $filter['tgl_akhir'] ?>">
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
        </form>
        <?php endif; ?>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th width="5%">No</th>
                            <?php foreach($headers as $h): ?>
                                <th><?= $h ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($data)): ?>
                            <tr><td colspan="<?= count($headers) + 1 ?>" class="text-center py-3">Tidak ada data</td></tr>
                        <?php else: ?>
                            <?php $no = 1; foreach($data as $row): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <?php foreach($columns as $col): ?>
                                    <td><?= $row[$col] ?? '-' ?></td>
                                <?php endforeach; ?>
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