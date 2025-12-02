<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <a href="<?= base_url('/') ?>" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali ke Dashboard</a>
    </div>
    <h4 class="text-danger fw-bold"><i class="fas fa-exclamation-triangle"></i> Data SEP Tanpa Biaya RS</h4>
</div>

<div class="card shadow border-danger mb-5">
    <div class="card-header bg-danger text-white">
        <h5 class="mb-0">Daftar SEP Belum Ada Biaya RS (Pending)</h5>
    </div>
    <div class="card-body">
        
        <!-- FILTER FORM -->
        <form action="" method="GET" class="row g-2 mb-4 align-items-end p-2 border rounded bg-light">
            <div class="col-md-3">
                <label class="form-label fw-bold small">Dari Tanggal</label>
                <input type="date" name="tgl_awal" class="form-control" 
                       value="<?= $filter['tgl_awal'] ?? date('Y-m-01') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold small">Sampai Tanggal</label>
                <input type="date" name="tgl_akhir" class="form-control" 
                       value="<?= $filter['tgl_akhir'] ?? date('Y-m-d') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold small">Filter Kategori</label>
                <select name="kategori" class="form-select">
                    <option value="">-- Semua --</option>
                    <option value="1" <?= (isset($filter['kategori']) && $filter['kategori'] == '1') ? 'selected' : '' ?>>Rawat Inap</option>
                    <option value="2" <?= (isset($filter['kategori']) && $filter['kategori'] == '2') ? 'selected' : '' ?>>Rawat Jalan</option>
                </select>
            </div>
            <div class="col-md-3">
                <button class="btn btn-danger w-100 fw-bold" type="submit">Cek Data Pending</button>
            </div>
        </form>

        <!-- TABEL DATA -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-secondary text-center">
                    <tr>
                        <th>No</th>
                        <th>Tgl SEP</th>
                        <th>No SEP</th>
                        <th>No Rawat</th>
                        <th>Kategori</th>
                        <th>Pasien</th>
                        <th>Dokter DPJP</th>
                        <th>Status Masalah</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    if (!empty($pending)) :
                        foreach ($pending as $row) :
                            
                            // Tentukan Label Kategori
                            $badge = ($row['jnspelayanan'] == '1') 
                                ? '<span class="badge bg-primary">Ranap</span>' 
                                : '<span class="badge bg-success">Rajal</span>';

                            // Tentukan Status Masalah
                            // cek_sep_klaim diambil dari Controller (alias dari dk.no_sep)
                            if (empty($row['cek_sep_klaim'])) {
                                // Tidak ada di tabel data_klaim
                                $status = '<span class="badge bg-danger">Belum Import Excel</span>';
                            } else {
                                // Ada di tabel, tapi biaya 0
                                $status = '<span class="badge bg-warning text-dark">Biaya RS Nol (0)</span>';
                            }
                            ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td class="text-center"><?= date('d-m-Y', strtotime($row['tglsep'])) ?></td>
                                <td class="small"><?= $row['no_sep'] ?></td>
                                <td class="small"><?= $row['no_rawat'] ?></td>
                                <td class="text-center"><?= $badge ?></td>
                                <td><?= $row['nama_pasien'] ?></td>
                                <td><?= $row['nmdpdjp'] ?></td>
                                <td class="text-center"><?= $status ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="8" class="text-center py-5 text-success fw-bold">
                                <i class="fas fa-check-circle fa-3x mb-3"></i><br>
                                Semua Data Lengkap!<br>
                                Tidak ada data pending pada periode ini.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="mt-2 text-muted small">
            * Data yang muncul adalah No SEP yang belum terdaftar di Excel atau Nilai Biaya RS-nya 0.
        </div>
    </div>
</div>

<?= $this->endSection() ?>