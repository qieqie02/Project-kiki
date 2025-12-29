<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .table-xs td, .table-xs th { font-size: 0.8rem; padding: 0.4rem; vertical-align: middle; }
        .bg-orange { background-color: #ffc107 !important; } 
        .bg-green { background-color: #198754 !important; color: white; }
        .bg-verified { background-color: #d1e7dd; } 
        tr { cursor: pointer; transition: background-color 0.2s; }
        tr:hover { background-color: #f1f1f1; }
    </style>
</head>
<body class="bg-light">

<div class="container-fluid mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-file-earmark-medical"></i> List Klaim Pasien JKN</h5>
            <small>Data Klaim & Status Berkas</small>
        </div>
        
        <div class="card-body">
            <form action="" method="get" class="row g-3 mb-4">
                <input type="hidden" name="tab" value="<?= $tab ?>">
                <div class="col-md-2">
                    <label class="form-label">Tgl Awal</label>
                    <input type="date" name="tgl_awal" class="form-control form-control-sm" value="<?= $tgl_awal ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Tgl Akhir</label>
                    <input type="date" name="tgl_akhir" class="form-control form-control-sm" value="<?= $tgl_akhir ?>">
                </div>
                <?php if($tab == 'ralan'): ?>
                <div class="col-md-2">
                    <label class="form-label">Poliklinik</label>
                    <select name="kd_poli" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        <?php foreach($list_poli as $poli): ?>
                            <option value="<?= $poli['kd_poli'] ?>" <?= $kd_poli == $poli['kd_poli'] ? 'selected' : '' ?>>
                                <?= $poli['nm_poli'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>
                <div class="col-md-3">
                    <label class="form-label">Keyword (No.RM/Nama/SEP)</label>
                    <input type="text" name="keyword" class="form-control form-control-sm" value="<?= $keyword ?>" placeholder="Cari...">
                </div>
                <div class="col-md-1">
                    <label class="form-label">Limit</label>
                    <select name="limit" class="form-select form-select-sm">
                        <option value="50" <?= $limit == 50 ? 'selected' : '' ?>>50</option>
                        <option value="100" <?= $limit == 100 ? 'selected' : '' ?>>100</option>
                        <option value="Semua" <?= $limit == 'Semua' ? 'selected' : '' ?>>Semua</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-search"></i> Cari Data</button>
                </div>
            </form>

            <ul class="nav nav-tabs mb-3">
                <li class="nav-item">
                    <a class="nav-link <?= $tab == 'ralan' ? 'active' : '' ?>" href="?tab=ralan&tgl_awal=<?= $tgl_awal ?>&tgl_akhir=<?= $tgl_akhir ?>">Rawat Jalan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $tab == 'ranap' ? 'active' : '' ?>" href="?tab=ranap&tgl_awal=<?= $tgl_awal ?>&tgl_akhir=<?= $tgl_akhir ?>">Rawat Inap</a>
                </li>
            </ul>

            <div class="table-responsive">
                <table class="table table-bordered table-hover table-xs table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th width="5%" class="text-center">Aksi</th> 
                            <th>No</th>
                            <th>No. Rawat</th>
                            <th>No. RM</th>
                            <th>Nama Pasien</th>
                            <th><?= $tab == 'ralan' ? 'Poliklinik' : 'Bangsal/Kamar' ?></th>
                            <th>No. SEP</th>
                            <th>Tgl SEP</th>
                            <th>Status Verif</th>
                            <th class="text-center">SEP</th>
                            <th class="text-center">Resume</th>
                            <th class="text-center">Lab</th>
                            <th class="text-center">Rad</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $dataList = ($tab == 'ralan') ? $ralan : $ranap;
                        if(empty($dataList)): 
                        ?>
                            <tr><td colspan="13" class="text-center py-3">Data tidak ditemukan</td></tr>
                        <?php else: 
                            $no = 1;
                            foreach($dataList as $row):
                                $rowClass = ($row['status_verif'] == 'Sudah Verifikasi') ? "bg-verified" : "";
                        ?>
                            <tr class="<?= $rowClass ?>" ondblclick="bukaDetailKlaim('<?= $row['no_rawat'] ?>')">
                                
                                <td class="text-center">
                                    <button class="btn btn-primary btn-sm py-0 px-2" 
                                            onclick="bukaDetailKlaim('<?= $row['no_rawat'] ?>')" 
                                            title="Buka Detail Klaim">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                </td>

                                <td><?= $no++ ?></td>
                                <td><?= $row['no_rawat'] ?></td>
                                <td><?= $row['no_rkm_medis'] ?></td>
                                <td><?= $row['nm_pasien'] ?></td>
                                <td><?= ($tab == 'ralan') ? $row['nm_poli'] : $row['nm_bangsal'] ?></td>
                                <td><?= $row['no_sep'] ?></td>
                                <td><?= $row['tglsep'] ?></td>
                                <td>
                                    <?php if($row['status_verif'] == 'Sudah Verifikasi'): ?>
                                        <span class="badge bg-success">Sudah Verif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Belum</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center"><?= $row['file_sep'] > 0 ? '<i class="bi bi-check-circle-fill text-success"></i>' : '<i class="bi bi-dash text-muted"></i>' ?></td>
                                <td class="text-center"><?= $row['file_resume'] > 0 ? '<i class="bi bi-check-circle-fill text-success"></i>' : '<i class="bi bi-dash text-muted"></i>' ?></td>
                                <td class="text-center"><?= $row['file_lab'] > 0 ? '<i class="bi bi-check-circle-fill text-success"></i>' : '<i class="bi bi-dash text-muted"></i>' ?></td>
                                <td class="text-center"><?= $row['file_rad'] > 0 ? '<i class="bi bi-check-circle-fill text-success"></i>' : '<i class="bi bi-dash text-muted"></i>' ?></td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="mt-2 text-muted small">
                Total Data: <strong><?= count($dataList) ?></strong> record.
                <span class="float-end">Double click baris atau klik tombol biru untuk detail.</span>
            </div>

        </div>
    </div>
</div>

<script>
    function bukaDetailKlaim(noRawat) {
        // Mengubah garis miring (/) menjadi underscore (_) agar URL aman
        const safeNoRawat = noRawat.replace(/\//g, '_');
        
        // URL tujuan
        const url = "<?= base_url('detailklaim') ?>/" + safeNoRawat;
        
        // UBAH DI SINI: Gunakan location.href untuk buka di tab yang sama
        window.location.href = url;
    }
</script>

</body>
</html>