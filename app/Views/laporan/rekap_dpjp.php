<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="card shadow mb-4">
    <div class="card-header bg-gradient-primary text-white bg-primary">
        <h5 class="mb-0"><i class="fas fa-user-md me-2"></i> Rekapitulasi Kinerja DPJP</h5>
    </div>
    <div class="card-body">
        
        <!-- FORM FILTER -->
        <form action="" method="GET" class="p-3 bg-light border rounded mb-4">
            
            <!-- Baris 1: Tanggal -->
            <div class="row g-2 mb-2">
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
            </div>

            <!-- Baris 2: Kategori, Dokter, Tombol -->
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-bold small">Kategori Pelayanan</label>
                    <select name="kategori" class="form-select">
                        <option value="">-- Semua Kategori --</option>
                        <option value="1" <?= (isset($filter['kategori']) && $filter['kategori'] == '1') ? 'selected' : '' ?>>Rawat Inap</option>
                        <option value="2" <?= (isset($filter['kategori']) && $filter['kategori'] == '2') ? 'selected' : '' ?>>Rawat Jalan</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold small">Filter Nama Dokter</label>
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

                <div class="col-md-2">
                    <button class="btn btn-primary w-100 fw-bold" type="submit">Tampilkan</button>
                </div>
                
                <div class="col-md-2">
                     <a href="<?= base_url('laporan/rekap') ?>" class="btn btn-outline-secondary w-100">Reset</a>
                </div>
            </div>
        </form>

        <!-- TABEL REKAP -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Dokter DPJP</th>
                        <th width="10%">Kategori</th>
                        <th width="10%">Jml Pasien</th>
                        <th>Total INACBG</th>
                        <th>Total Biaya RS</th>
                        <th>Total Selisih</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $gt_pasien = 0; 
                    $gt_inacbg = 0; 
                    $gt_rs = 0; 
                    $gt_selisih = 0;

                    if (!empty($rekap)) :
                        foreach ($rekap as $row) :
                            // Hitung Total Bawah
                            $gt_pasien += $row['jumlah_pasien'];
                            $gt_inacbg += $row['total_inacbg'];
                            $gt_rs += $row['total_rs'];
                            $gt_selisih += $row['total_selisih'];

                            // Styling Warna
                            $text_class = ($row['total_selisih'] >= 0) ? "text-success fw-bold" : "text-danger fw-bold";

                            // Label Kategori
                            $badge = ($row['jnspelayanan'] == '1') 
                                ? '<span class="badge bg-primary">Rawat Inap</span>' 
                                : '<span class="badge bg-success">Rawat Jalan</span>';
                            ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td class="fw-bold"><?= $row['nmdpdjp'] ?></td>
                                <td class="text-center"><?= $badge ?></td>
                                <td class="text-center"><?= number_format($row['jumlah_pasien'], 0, ',', '.') ?></td>
                                <td class="text-end"><?= number_format($row['total_inacbg'], 0, ',', '.') ?></td>
                                <td class="text-end"><?= number_format($row['total_rs'], 0, ',', '.') ?></td>
                                <td class="text-end <?= $text_class ?>"><?= number_format($row['total_selisih'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                        
                        <!-- BARIS GRAND TOTAL -->
                        <tr class="table-secondary fw-bold" style="border-top: 2px solid #333; font-size: 1.1em;">
                            <td colspan="3" class="text-center">GRAND TOTAL PERIODE INI</td>
                            <td class="text-center"><?= number_format($gt_pasien, 0, ',', '.') ?></td>
                            <td class="text-end"><?= number_format($gt_inacbg, 0, ',', '.') ?></td>
                            <td class="text-end"><?= number_format($gt_rs, 0, ',', '.') ?></td>
                            <td class="text-end <?= ($gt_selisih >= 0) ? 'text-success' : 'text-danger' ?>">
                                <?= number_format($gt_selisih, 0, ',', '.') ?>
                            </td>
                        </tr>

                    <?php else : ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                Tidak ada data pada periode dan kriteria ini.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
             <small class="text-muted">
                * Data dikelompokkan berdasarkan Nama Dokter dan Jenis Pelayanan.
             </small>
        </div>

    </div>
</div>

<?= $this->endSection() ?>