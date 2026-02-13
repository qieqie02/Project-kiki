<?php
// Fungsi kustom untuk menghitung selisih waktu
if (!function_exists('time_ago')) {
    function time_ago($date) {
        $timestamp = strtotime($date);
        $strTime = array("detik", "menit", "jam", "hari", "bulan", "tahun");
        $length = array("60","60","24","30","12","10");

        $currentTime = time();
        if($currentTime >= $timestamp) {
            $diff     = time()- $timestamp;
            for($i = 0; $diff >= $length[$i] && $i < count($length)-1; $i++) {
                $diff = $diff / $length[$i];
            }

            $diff = round($diff);
            return $diff . " " . $strTime[$i] . " lalu";
        }
        return "Baru saja";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .card { border-radius: 15px; border: none; }
        .nav-pills .nav-link.active { background-color: #0d47a1; }
        .badge-dead { background-color: #212121; color: white; }
    </style>
</head>
<body class="bg-light p-4">

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-7">
            <h3 class="fw-bold"><i class="fas fa-chart-line text-primary me-2"></i> Analisis Pergerakan Stok</h3>
            <p class="text-muted">Mendeteksi obat yang tidak laku atau jarang diresepkan dalam periode tertentu.</p>
        </div>
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-body p-2">
                    <form action="" method="get" class="d-flex align-items-center">
                        <label class="me-2 small fw-bold text-nowrap">Periode Analisis:</label>
                        <select name="bulan" class="form-select form-select-sm me-2" onchange="this.form.submit()">
                            <option value="1" <?= $bulan == 1 ? 'selected' : '' ?>>1 Bulan Terakhir</option>
                            <option value="3" <?= $bulan == 3 ? 'selected' : '' ?>>3 Bulan Terakhir</option>
                            <option value="6" <?= $bulan == 6 ? 'selected' : '' ?>>6 Bulan Terakhir</option>
                            <option value="12" <?= $bulan == 12 ? 'selected' : '' ?>>1 Tahun Terakhir</option>
                        </select>
                        <a href="<?= base_url('login') ?>" class="btn btn-sm btn-outline-danger">Keluar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- TABS -->
    <ul class="nav nav-pills mb-3 shadow-sm bg-white p-2 rounded" id="pills-tab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-bold" id="dead-tab" data-bs-toggle="pill" data-bs-target="#dead" type="button">
                <i class="fas fa-snail me-2"></i> Slow Moving (<?= count($slow_moving ?? []) ?>)
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold" id="slow-tab" data-bs-toggle="pill" data-bs-target="#slow" type="button">
                <i class="fas fa-snail me-2"></i> Slow Moving (<?= count($slow_moving) ?>)
            </button>
        </li>
    </ul>

    <div class="tab-content" id="pills-tabContent">
        <!-- TAB DEAD STOCK -->
        <div class="tab-pane fade show active" id="dead" role="tabpanel">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white fw-bold">Daftar Obat Tidak Ada Penjualan Sama Sekali (<?= $bulan ?> Bln)</div>
                <div class="card-body">
                    <div class="alert alert-warning small">
                        <i class="fas fa-info-circle"></i> <strong>Peringatan:</strong> Obat di bawah ini memiliki stok fisik tetapi <strong>tidak ada transaksi sama sekali</strong>. Segera cek tanggal kadaluarsa atau pertimbangkan untuk retur ke supplier.
                    </div>
                    <table class="table table-hover table-bordered datatable">
                        <thead class="table-dark text-nowrap">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Satuan</th>
                            <th class="text-center">Stok</th>
                            <th class="text-end">Nilai Aset</th>
                            <th class="text-center">Terakhir Bergerak</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                        <tbody>
                            <?php foreach($dead_stock as $row): ?>
                            <tr>
                                <td class="small"><?= $row['kode_brng'] ?></td>
                                <td class="fw-bold"><?= $row['nama_brng'] ?></td>
                                <td class="small"><?= $row['satuan'] ?></td>
                                <td class="text-center fw-bold"><?= number_format($row['stok_sekarang'], 0) ?></td>
                                <td class="text-end text-danger fw-bold"><?= number_format($row['nilai_aset'], 0, ',', '.') ?></td>
                                <td class="text-center">
                                    <?php if($row['tgl_terakhir']): ?>
                                        <span class="text-dark"><?= date('d/m/Y', strtotime($row['tgl_terakhir'])) ?></span>
                                        <br><small class="text-muted">(<?= time_ago($row['tgl_terakhir']) ?>)</small>
                                    <?php else: ?>
                                        <span class="text-muted italic">Tidak pernah bergerak</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php 
                                        // Hitung selisih hari untuk label
                                        $tgl = $row['tgl_terakhir'] ? strtotime($row['tgl_terakhir']) : strtotime('-5 years');
                                        $diff = (time() - $tgl) / (60 * 60 * 24);
                                        
                                        if($diff > 365) echo '<span class="badge bg-dark">Sangat Lama</span>';
                                        else if($diff > 180) echo '<span class="badge bg-danger">Mati</span>';
                                        else echo '<span class="badge bg-warning text-dark">Mengendap</span>';
                                    ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB SLOW MOVING -->
        <div class="tab-pane fade" id="slow" role="tabpanel">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white fw-bold">Daftar Obat Pergerakan Lambat (Keluar < 5x)</div>
                <div class="card-body">
                    <table class="table table-hover table-bordered datatable w-100">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Barang</th>
                                <th class="text-center">Stok Saat Ini</th>
                                <th class="text-center">Frekuensi Keluar</th>
                                <th class="text-center">Total Item Keluar</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($slow_moving as $s): ?>
                            <tr>
                                <td class="fw-bold"><?= $s['nama_brng'] ?></td>
                                <td class="text-center fw-bold"><?= number_format($s['stok_sekarang'], 0) ?></td>
                                <td class="text-center"><?= $s['frekuensi_keluar'] ?> Kali</td>
                                <td class="text-center text-primary fw-bold"><?= number_format($s['total_item_keluar'], 0) ?></td>
                                <td class="text-center">
                                    <span class="badge bg-info text-dark">Slow Moving</span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('.datatable').DataTable({
            "pageLength": 10,
            "language": { "url": "//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json" }
        });
    });
</script>
</body>
</html>