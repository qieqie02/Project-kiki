<!DOCTYPE html>
<html lang="id">
<head>
    <title>Laporan Jasa Medis Ralan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container-fluid mt-4">
    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h5>Laporan Jasa Medis Poliklinik (Skema Khusus)</h5>
        </div>
        <div class="card-body">
            <form class="row g-3 mb-4">
                <div class="col-auto">
                    <input type="date" name="tgl_awal" class="form-control" value="<?= $tgl_awal ?>">
                </div>
                <div class="col-auto">
                    <input type="date" name="tgl_akhir" class="form-control" value="<?= $tgl_akhir ?>">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">Filter Data</button>
                </div>
            </form>

            <table class="table table-bordered bg-white">
                <thead class="table-secondary">
                    <tr>
                        <th>No. Rawat / Pasien</th>
                        <th>DPJP Utama</th>
                        <th>Tarif INA-CBG</th>
                        <th>Rincian Jasa Dokter (Per Tindakan)</th>
                        <th>Total Jasa</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($laporan as $l): ?>
                    <tr>
                        <td>
                            <strong><?= $l['no_rawat'] ?></strong><br>
                            <small><?= $l['nm_pasien'] ?> (<?= $l['png_jawab'] ?>)</small>
                        </td>
                        <td><?= $l['dpjp_utama'] ?></td>
                        <td class="text-end text-success fw-bold">
                            Rp <?= number_format($l['tarif_inacbg'], 0, ',', '.') ?>
                        </td>
                        <td>
                            <table class="table table-sm table-borderless mb-0">
                                <?php $totalPasien = 0; foreach($l['rincian'] as $r): $totalPasien += $r['nominal']; ?>
                                <tr>
                                    <td><small><?= $r['nm_dokter'] ?> <br> <i class="text-muted"><?= $r['nm_perawatan'] ?></i></small></td>
                                    <td><span class="badge bg-info text-dark"><?= $r['skema'] ?></span></td>
                                    <td class="text-end">Rp <?= number_format($r['nominal'], 0, ',', '.') ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </table>
                        </td>
                        <td class="text-end fw-bold text-primary">
                            Rp <?= number_format($totalPasien, 0, ',', '.') ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>