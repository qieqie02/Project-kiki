<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'SISKOMDAT - Sistem Komparasi Data' ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta name="X-CSRF-TOKEN" content="<?= csrf_hash() ?>">
    
    <style>
        body { background-color: #f0f4f8; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar-custom { background: linear-gradient(90deg, #0d47a1, #1976d2); }
        .card { border: none; border-radius: 10px; }
        .selisih-plus { color: #198754; font-weight: bold; }
        .selisih-minus { color: #dc3545; font-weight: bold; }
    </style>
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom shadow-sm mb-4 sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= base_url('/') ?>">
                <i class="fas fa-hospital-alt me-2"></i> SISKOMDAT
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    
                    <!-- Menu Dashboard -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('/') ?>">
                            <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                        </a>
                    </li>

                    <!-- Menu Laporan -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-folder-open me-1"></i> Laporan
                        </a>
                        <ul class="dropdown-menu shadow border-0">
                            <li><a class="dropdown-item" href="<?= base_url('laporan/penyakit') ?>">Top 10 Penyakit</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('laporan/kunjungan') ?>">Monitoring Kunjungan</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('kunjungan_poli') ?>">Kunjungan Per Poli/Ruangan</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('kunjungan_bayar') ?>">Kunjungan Cara Bayar</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('laporan/kepatuhan') ?>">Kepatuhan Rawat Jalan</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?= base_url('laporan/taskid') ?>">Monitoring Task ID</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('laporan/antrean_harian') ?>">Monitoring Antrean Harian</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('laporan/monitor_task') ?>">Monitor & Fix Task</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('waktu_tunggu') ?>">Waktu Tunggu (SPM)</a></li>
                        </ul>
                    </li>

                    <!-- Menu Keuangan -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-money-bill-wave me-1"></i> Keuangan
                        </a>
                        <ul class="dropdown-menu shadow border-0">
                            <li><a class="dropdown-item" href="<?= base_url('laporan') ?>">Data Detail Komparasi</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('laporan/rekap') ?>">Rekap Kinerja DPJP</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?= base_url('detailtindakan') ?>">Detail Tindakan</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('akomodasi') ?>">Laporan Akomodasi</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('pendapatan_rajal') ?>">Pendapatan Rajal (POS)</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('rekap_pendapatan') ?>">Rekap Total Pendapatan</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?= base_url('cekdouble') ?>">Cek Tindakan Ganda</a></li>
                            <li><a class="dropdown-item fw-bold text-primary" href="<?= base_url('klaim') ?>">
                                    <i class="fas fa-file-medical-alt me-2"></i> List Klaim (Bridging)
                                </a></li>
                        </ul>
                    </li>
                    
                    <!-- Menu Monitoring Pending -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('laporan/pending') ?>">
                            <i class="fas fa-exclamation-triangle me-1"></i> Pending
                        </a>
                    </li>

                    <!-- === MENU BARU: APLICARE BPJS === -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('aplicare') ?>">
                            <i class="fas fa-bed me-1"></i> Aplicare
                        </a>
                    </li>
                    <!-- ================================ -->

                    <!-- === MENU BARU: LAB === -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-flask me-1"></i> Lab
                        </a>
                        <ul class="dropdown-menu shadow border-0">
                            <li>
                                <a class="dropdown-item" href="<?= base_url('lab/booking') ?>">
                                    <i class="fas fa-notes-medical me-2 text-primary"></i> Booking Pemeriksaan
                                </a>
                            </li>
                            <!-- Anda bisa menambahkan sub-menu lain di sini nanti, misal: Riwayat Booking -->
                        </ul>
                    </li>
                    <!-- ================================ -->

                    <!-- Menu Import -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('import') ?>">
                            <i class="fas fa-file-upload me-1"></i> Import
                        </a>
                    </li>
                    
                    <!-- MENU SETTING (Hanya Admin) -->
                    <?php if(session()->get('role') == 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('setting/users') ?>">
                            <i class="fas fa-cogs me-1"></i> Setting
                        </a>
                    </li>
                    <?php endif; ?>

                </ul>

                <!-- MENU PROFIL & LOGOUT (Kanan) -->
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white fw-bold" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle fa-lg me-1"></i> <?= session()->get('nama') ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <li><a class="dropdown-item disabled" href="#">Role: <?= strtoupper(session()->get('role')) ?></a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger fw-bold" href="<?= base_url('logout') ?>">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>

            </div>
        </div>
    </nav>

    <!-- CONTENT WRAPPER -->
    <div class="container flex-grow-1">
        <?= $this->renderSection('content') ?>
    </div>

    <!-- FOOTER -->
    <footer class="bg-white text-center py-4 mt-5 shadow-sm border-top">
        <div class="container">
            <small class="text-muted">
                &copy; <?= date('Y') ?> <strong>SIMRS Khanza</strong>. CodeIgniter 4.<br>
            </small>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <?= $this->renderSection('scripts') ?>

</body>
</html>