<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="card shadow mb-4">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Laporan Komparasi Detail</h5>
        <div>
            <a href="<?= base_url('laporan/rekap') ?>" class="btn btn-warning btn-sm fw-bold"><i class="fas fa-chart-pie"></i> Rekap DPJP</a>
        </div>
    </div>
    <div class="card-body">
        
        <!-- FORM FILTER -->
        <form action="" method="GET" class="p-3 bg-light border rounded mb-4">
            <div class="row g-2">
                <!-- Tgl Awal -->
                <div class="col-md-2">
                    <label class="form-label fw-bold small">Dari Tanggal</label>
                    <!-- Perbaikan: Gunakan ?? untuk mencegah error jika key tidak ada -->
                    <input type="date" name="tgl_awal" class="form-control" 
                           value="<?= $filter['tgl_awal'] ?? date('Y-m-01') ?>">
                </div>

                <!-- Tgl Akhir -->
                <div class="col-md-2">
                    <label class="form-label fw-bold small">Sampai Tanggal</label>
                    <input type="date" name="tgl_akhir" class="form-control" 
                           value="<?= $filter['tgl_akhir'] ?? date('Y-m-d') ?>">
                </div>

                <!-- Kategori -->
                <div class="col-md-2">
                    <label class="form-label fw-bold small">Kategori</label>
                    <select name="kategori" class="form-select">
                        <option value="">-- Semua --</option>
                        <option value="1" <?= (isset($filter['kategori']) && $filter['kategori'] == '1') ? 'selected' : '' ?>>Rawat Inap</option>
                        <option value="2" <?= (isset($filter['kategori']) && $filter['kategori'] == '2') ? 'selected' : '' ?>>Rawat Jalan</option>
                    </select>
                </div>

                <!-- Dokter -->
                <div class="col-md-3">
                    <label class="form-label fw-bold small">Dokter DPJP</label>
                    <select name="dokter" class="form-select">
                        <option value="">-- Semua Dokter --</option>
                        <?php if(!empty($list_dok)): foreach($list_dok as $d): ?>
                            <option value="<?= $d['nmdpdjp'] ?>" 
                                <?= (isset($filter['dokter']) && $filter['dokter'] == $d['nmdpdjp']) ? 'selected' : '' ?>>
                                <?= $d['nmdpdjp'] ?>
                            </option>
                        <?php endforeach; endif; ?>
                    </select>
                </div>

                <!-- Pencarian & Tombol -->
                <div class="col-md-3">
                    <label class="form-label fw-bold small">Kata Kunci</label>
                    <div class="input-group">
                        <input type="text" name="keyword" class="form-control" placeholder="No SEP / Nama..." 
                               value="<?= $filter['keyword'] ?? '' ?>">
                        <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                        <a href="<?= base_url('laporan') ?>" class="btn btn-secondary" title="Reset"><i class="fas fa-sync"></i></a>
                    </div>
                </div>
            </div>
        </form>

        <!-- TABEL DATA -->
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>No</th>
                        <th>Tgl SEP</th>
                        <th>No SEP</th>
                        <th>No Rawat</th>
                        <th>Kategori</th>
                        <th>Pasien</th>
                        <th>Dokter DPJP</th>
                        <th>Biaya INACBG</th>
                        <th>Biaya RS</th>
                        <th>Selisih</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    $gt_inacbg = 0; 
                    $gt_rs = 0; 
                    $gt_selisih = 0;

                    if(!empty($laporan)): 
                        foreach($laporan as $row): 
                            // Hitung Selisih
                            $inacbg = $row['biaya_inacbg'];
                            $rs     = $row['biaya_rs'];
                            $selisih = $inacbg - $rs;

                            // Akumulasi Total
                            $gt_inacbg += $inacbg;
                            $gt_rs += $rs;
                            $gt_selisih += $selisih;

                            // Styling
                            $cls_selisih = ($selisih >= 0) ? 'text-success fw-bold' : 'text-danger fw-bold';
                            $badge = ($row['jnspelayanan'] == '1') 
                                ? '<span class="badge bg-primary">Ranap</span>' 
                                : '<span class="badge bg-success">Rajal</span>';
                    ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td class="text-center"><?= date('d-m-Y', strtotime($row['tglsep'])) ?></td>
                        <td class="small"><?= $row['no_sep'] ?></td>
                        <td class="small"><?= $row['no_rawat'] ?></td>
                        <td class="text-center"><?= $badge ?></td>
                        <td><?= $row['nama_pasien'] ?></td>
                        <td><?= $row['nmdpdjp'] ?></td>
                        <td class="text-end"><?= number_format($inacbg, 0, ',', '.') ?></td>
                        <td class="text-end"><?= number_format($rs, 0, ',', '.') ?></td>
                        <td class="text-end <?= $cls_selisih ?>"><?= number_format($selisih, 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <!-- FOOTER TOTAL -->
                    <tr class="table-secondary fw-bold" style="border-top: 2px solid #333;">
                        <td colspan="7" class="text-center">TOTAL PERIODE INI</td>
                        <td class="text-end"><?= number_format($gt_inacbg, 0, ',', '.') ?></td>
                        <td class="text-end"><?= number_format($gt_rs, 0, ',', '.') ?></td>
                        <td class="text-end <?= ($gt_selisih >= 0) ? 'text-success' : 'text-danger' ?>">
                            <?= number_format($gt_selisih, 0, ',', '.') ?>
                        </td>
                    </tr>

                    <?php else: ?>
                    <tr>
                        <td colspan="10" class="text-center py-5 text-muted">
                            <i class="fas fa-folder-open fa-3x mb-3"></i><br>
                            Data tidak ditemukan pada periode/kriteria ini.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<?= $this->endSection() ?>