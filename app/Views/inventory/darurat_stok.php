<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { --primary-color: #0d47a1; --accent-color: #ff5252; }
        body { background-color: #f4f7fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .header-gradient { background: linear-gradient(45deg, #0d47a1, #42a5f5); color: white; border-radius: 10px 10px 0 0; }
        .card { border: none; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .stok-kritis { color: #d32f2f; font-weight: bold; background: #ffebee; padding: 2px 8px; border-radius: 5px; }
        .stok-kosong { color: white; font-weight: bold; background: #d32f2f; padding: 2px 8px; border-radius: 5px; }
        .btn-filter { background-color: var(--primary-color); color: white; }
        .btn-filter:hover { background-color: #0b3d8c; color: white; }
    </style>
</head>
<body class="p-4">

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <h3 class="fw-bold text-dark"><i class="fas fa-boxes-stacked me-2 text-primary"></i> Darurat Stok Obat & BHP</h3>
            <p class="text-muted">Daftar item dengan stok di bawah batas minimal</p>
        </div>
        <div class="col-md-6 text-end">
            <button onclick="window.location.reload()" class="btn btn-white shadow-sm border"><i class="fas fa-sync"></i> Refresh Data</button>
            <a href="<?= base_url('login') ?>" class="btn btn-danger shadow-sm"><i class="fas fa-sign-out-alt"></i> Kembali</a>
        </div>
    </div>

    <!-- PANEL FILTER -->
    <div class="card mb-4">
        <div class="card-body bg-white border-bottom shadow-sm">
            <form action="" method="get" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold small text-uppercase">Pilih Lokasi / Depo</label>
                    <select name="kd_bangsal" class="form-select select2" onchange="this.form.submit()">
                        <option value="">-- Semua Depo (Total Stok) --</option>
                        <?php foreach($daftar_depo as $depo): ?>
                            <option value="<?= $depo['kd_bangsal'] ?>" <?= ($sel_depo == $depo['kd_bangsal']) ? 'selected' : '' ?>>
                                <?= $depo['nm_bangsal'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-bold small text-uppercase">Cari Nama Barang</label>
                    <div class="input-group">
                        <input type="text" name="keyword" class="form-control" placeholder="Ketik nama obat..." value="<?= $keyword ?>">
                        <button class="btn btn-filter" type="submit"><i class="fas fa-search"></i> Cari</button>
                    </div>
                </div>
                <div class="col-md-3 text-end d-flex align-items-end">
                    <button type="button" class="btn btn-outline-secondary w-100" onclick="window.print()">
                        <i class="fas fa-print"></i> Cetak Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- TABEL DATA -->
    <div class="card">
        <div class="card-header header-gradient py-3">
            <div class="row align-items-center">
                <div class="col">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-list"></i> Detail Data Stok</h5>
                </div>
                <div class="col text-end">
                    <span class="badge bg-white text-primary fw-bold">Total Item: <?= count($stok) ?></span>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="tabelStok" class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Satuan</th>
                            <th>Jenis</th>
                            <th class="text-center">Min. Stok</th>
                            <th class="text-center">Stok Saat Ini</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($stok as $row): ?>
                        <tr>
                            <td class="ps-3 fw-bold text-secondary small"><?= $row['kode_brng'] ?></td>
                            <td>
                                <div class="fw-bold text-dark"><?= $row['nama_brng'] ?></div>
                            </td>
                            <td><span class="badge border text-dark font-weight-normal"><?= $row['satuan'] ?></span></td>
                            <td class="small text-muted"><?= $row['jenis_nama'] ?></td>
                            <td class="text-center fw-bold text-primary"><?= number_format($row['stokminimal'], 0) ?></td>
                            <td class="text-center">
                                <?php if($row['stok_saat_ini'] <= 0): ?>
                                    <span class="stok-kosong">0</span>
                                <?php else: ?>
                                    <span class="stok-kritis"><?= number_format($row['stok_saat_ini'], 0) ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if($row['stok_saat_ini'] <= 0): ?>
                                    <span class="badge bg-danger rounded-pill">HABIS</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark rounded-pill">KRITIS</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#tabelStok').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json"
            },
            "pageLength": 25,
            "order": [[ 5, "asc" ]] // Urutkan dari stok terkecil
        });
    });
</script>

</body>
</html>