<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Meta CSRF untuk AJAX POST agar tidak Error 403 -->
    <meta name="<?= csrf_token() ?>" content="<?= csrf_hash() ?>" id="csrf_token_header">
    <title><?= $title ?? 'SISKOMDAT' ?></title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-color: #0d47a1;
            --sidebar-width: 280px;
            --sidebar-bg: #ffffff;
            --content-bg: #f4f7fa;
        }

        body { font-family: 'Inter', sans-serif; background-color: var(--content-bg); overflow-x: hidden; }

        /* Sidebar Styling */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: var(--sidebar-bg);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1030;
            border-right: 1px solid #e0e6ed;
            overflow-y: auto;
        }

        #sidebar.collapsed { left: calc(var(--sidebar-width) * -1); }
        .sidebar-header { padding: 20px; border-bottom: 1px solid #f0f0f0; display: flex; align-items: center; justify-content: space-between; }

        /* Menu Items */
        .nav-link-custom {
            padding: 12px 20px;
            display: flex;
            align-items: center;
            color: #555;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: 0.2s;
            border-radius: 8px;
            margin: 4px 12px;
        }

        .nav-link-custom i { width: 25px; font-size: 1.1rem; color: #888; transition: 0.2s; }
        .nav-link-custom:hover { background: #f0f4ff; color: var(--primary-color); }
        .nav-link-custom:hover i { color: var(--primary-color); }
        .nav-link-custom.active { background: var(--primary-color); color: white; }
        .nav-link-custom.active i { color: white; }

        /* Dropdown Sidebar */
        .menu-dropdown { cursor: pointer; }
        .sub-menu { background: #f9fafb; padding: 5px 0; list-style: none; margin: 0; }
        .sub-menu .nav-link-custom { padding-left: 50px; font-size: 0.85rem; margin: 2px 12px; }
        .rotate-icon { transition: 0.3s; }
        .collapsed .rotate-icon { transform: rotate(-90deg); }

        /* Main Content */
        #main-wrapper {
            margin-left: var(--sidebar-width);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        #main-wrapper.expanded { margin-left: 0; }

        /* Topbar */
        .topbar {
            background: #fff;
            height: 70px;
            padding: 0 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #e0e6ed;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .user-profile img { width: 35px; height: 35px; object-fit: cover; border-radius: 50%; }

        @media (max-width: 992px) {
            #sidebar { left: calc(var(--sidebar-width) * -1); }
            #sidebar.show { left: 0; }
            #main-wrapper { margin-left: 0; }
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<nav id="sidebar">
    <div class="sidebar-header">
        <span class="fs-5 fw-bold text-primary"><i class="fas fa-hospital-alt me-2"></i> SISKOMDAT</span>
        <button class="btn btn-sm d-lg-none" onclick="toggleSidebar()"><i class="fas fa-times"></i></button>
    </div>
    
    <div class="py-3">
        <!-- Dashboard -->
        <a href="<?= base_url('dashboard') ?>" class="nav-link-custom <?= current_url() == base_url('dashboard') ? 'active' : '' ?>">
            <i class="fas fa-columns"></i> <span>Dashboard</span>
        </a>

        <!-- Menu Laporan -->
        <div>
            <a class="nav-link-custom menu-dropdown collapsed" data-bs-toggle="collapse" href="#menuLaporan">
                <i class="fas fa-file-alt"></i> <span class="flex-grow-1">Laporan</span>
                <i class="fas fa-chevron-down small rotate-icon"></i>
            </a>
            <div class="collapse" id="menuLaporan">
                <ul class="sub-menu text-small">
                    <?php if(has_access('Top 10 Penyakit')): ?><li><a class="nav-link-custom" href="<?= base_url('laporan/penyakit') ?>">Top 10 Penyakit</a></li><?php endif; ?>
                    <?php if(has_access('Monitoring Kunjungan')): ?><li><a class="nav-link-custom" href="<?= base_url('laporan/kunjungan') ?>">Monitoring Kunjungan</a></li><?php endif; ?>
                    <?php if(has_access('Kunjungan Per Poli')): ?><li><a class="nav-link-custom" href="<?= base_url('kunjungan_poli') ?>">Kunjungan Per Poli</a></li><?php endif; ?>
                    <?php if(has_access('Cara Bayar')): ?><li><a class="nav-link-custom" href="<?= base_url('kunjungan_bayar') ?>">Cara Bayar</a></li><?php endif; ?>
                    <?php if(has_access('Laporan Kepatuhan')): ?><li><a class="nav-link-custom" href="<?= base_url('laporan/kepatuhan') ?>">Laporan Kepatuhan</a></li><?php endif; ?>
                    <?php if(has_access('Monitoring Task ID')): ?><li><a class="nav-link-custom" href="<?= base_url('laporan/taskid') ?>">Monitoring Task ID</a></li><?php endif; ?>
                    <?php if(has_access('Antrean Harian')): ?><li><a class="nav-link-custom" href="<?= base_url('laporan/antrean_harian') ?>">Antrean Harian</a></li><?php endif; ?>
                    <?php if(has_access('Fix Task ID')): ?><li><a class="nav-link-custom" href="<?= base_url('laporan/monitor_task') ?>">Fix Task ID</a></li><?php endif; ?>
                    <?php if(has_access('Waktu Tunggu (SPM)')): ?><li><a class="nav-link-custom" href="<?= base_url('waktu_tunggu') ?>">Waktu Tunggu (SPM)</a></li><?php endif; ?>
                </ul>
            </div>
        </div>

        <!-- Menu Keuangan -->
        <div>
            <a class="nav-link-custom menu-dropdown collapsed" data-bs-toggle="collapse" href="#menuKeuangan">
                <i class="fas fa-hand-holding-dollar"></i> <span class="flex-grow-1">Keuangan</span>
                <i class="fas fa-chevron-down small rotate-icon"></i>
            </a>
            <div class="collapse" id="menuKeuangan">
                <ul class="sub-menu">
                    <?php if(has_access('Rekap DPJP')): ?><li><a class="nav-link-custom" href="<?= base_url('laporan/rekap') ?>">Rekap DPJP</a></li><?php endif; ?>
                    <?php if(has_access('Rekap Pendapatan')): ?><li><a class="nav-link-custom" href="<?= base_url('rekap_pendapatan') ?>">Rekap Pendapatan Total</a></li><?php endif; ?>
                    <?php if(has_access('Detail Tindakan')): ?><li><a class="nav-link-custom" href="<?= base_url('detailtindakan') ?>">Detail Tindakan</a></li><?php endif; ?>
                    <?php if(has_access('Akomodasi Kamar')): ?><li><a class="nav-link-custom" href="<?= base_url('akomodasi') ?>">Akomodasi Kamar</a></li><?php endif; ?>
                    <?php if(has_access('Pendapatan POS')): ?><li><a class="nav-link-custom" href="<?= base_url('pendapatan_rajal') ?>">Pendapatan POS</a></li><?php endif; ?>
                    <?php if(has_access('Cek Ganda Billing')): ?><li><a class="nav-link-custom" href="<?= base_url('cekdouble') ?>">Cek Ganda Billing</a></li><?php endif; ?>
                    <?php if(has_access('List Klaim BPJS')): ?><li><a class="nav-link-custom" href="<?= base_url('klaim') ?>">List Klaim BPJS</a></li><?php endif; ?>
                    <?php if(has_access('Master Pegawai Jasa')): ?><li><a class="nav-link-custom" href="<?= base_url('pegawai') ?>">Master Pegawai Jasa</a></li><?php endif; ?>
                    <?php if(has_access('Manajemen Gaji')): ?><li><a class="nav-link-custom" href="<?= base_url('gaji') ?>">Manajemen Gaji</a></li><?php endif; ?>
                </ul>
            </div>
        </div>

        <?php if(has_access('Laporan Pending')): ?>
        <a href="<?= base_url('laporan/pending') ?>" class="nav-link-custom">
            <i class="fas fa-exclamation-circle text-warning"></i> <span>Laporan Pending</span>
        </a>
        <?php endif; ?>

        <?php if(has_access('Aplicare BPJS')): ?>
        <a href="<?= base_url('aplicare') ?>" class="nav-link-custom">
            <i class="fas fa-bed"></i> <span>Aplicare BPJS</span>
        </a>
        <?php endif; ?>

        <!-- Menu Lab -->
        <?php if(has_access('Booking Lab')): ?>
        <div>
            <a class="nav-link-custom menu-dropdown collapsed" data-bs-toggle="collapse" href="#menuLab">
                <i class="fas fa-flask"></i> <span class="flex-grow-1">Laboratorium</span>
                <i class="fas fa-chevron-down small rotate-icon"></i>
            </a>
            <div class="collapse" id="menuLab">
                <ul class="sub-menu text-small">
                    <li><a class="nav-link-custom" href="<?= base_url('lab/booking') ?>">Booking Lab</a></li>
                </ul>
            </div>
        </div>
        <?php endif; ?>

        <!-- Menu Monitoring -->
        <div>
            <a class="nav-link-custom menu-dropdown collapsed" data-bs-toggle="collapse" href="#menuMonitor">
                <i class="fas fa-desktop"></i> <span class="flex-grow-1">Monitoring</span>
                <i class="fas fa-chevron-down small rotate-icon"></i>
            </a>
            <div class="collapse" id="menuMonitor">
                <ul class="sub-menu">
                    <?php if(has_access('Dashboard BPJS')): ?><li><a class="nav-link-custom" href="<?= base_url('dashboardbpjs') ?>">Dashboard BPJS</a></li><?php endif; ?>
                    <?php if(has_access('Server Monitor')): ?><li><a class="nav-link-custom" href="<?= base_url('server-monitor') ?>">Server Monitor</a></li><?php endif; ?>
                </ul>
            </div>
        </div>

        <!-- Bagian Perbaikan Data (KOREKSI) -->
        <div class="px-3 mt-3 mb-2 text-muted small fw-bold text-uppercase ls-1">TOOLS PERBAIKAN</div>

        <?php if(has_access('Ubah No Rawat SEP')): ?>
        <a href="<?= base_url('bridging-sep') ?>" class="nav-link-custom <?= current_url() == base_url('bridging-sep') ? 'active' : '' ?>">
            <i class="fas fa-link-slash text-danger"></i> <span>Ubah No. Rawat SEP</span>
        </a>
        <?php endif; ?>

        <?php if(has_access('Ubah Dokter Resep')): ?>
        <a href="<?= base_url('resep-obat') ?>" class="nav-link-custom <?= current_url() == base_url('resep-obat') ? 'active' : '' ?>">
            <i class="fas fa-pills text-warning"></i> <span>Koreksi Dokter Resep</span>
        </a>
        <?php endif; ?>

        <?php if(has_access('Ubah Dokter Lab')): ?>
        <a href="<?= base_url('permintaan-lab') ?>" class="nav-link-custom <?= current_url() == base_url('permintaan-lab') ? 'active' : '' ?>">
            <i class="fas fa-flask text-info"></i> <span>Koreksi Dokter Lab</span>
        </a>
        <?php endif; ?>

        <!-- Bagian SIRS (RL) -->
        <?php if(has_access('Laporan RL')): ?>
        <div class="px-3 mt-3 mb-2 text-muted small fw-bold text-uppercase ls-1">PELAPORAN SIRS</div>
        <div>
            <a class="nav-link-custom menu-dropdown collapsed" data-bs-toggle="collapse" href="#menuRL">
                <i class="fas fa-hospital-symbol"></i> <span class="flex-grow-1">Laporan RL</span>
                <i class="fas fa-chevron-down small rotate-icon"></i>
            </a>
            <div class="collapse" id="menuRL">
                <ul class="sub-menu">
                    <li><a class="nav-link-custom" href="<?= base_url('laporan_rl/rl1_1') ?>">RL 1 - 5 (SIRS)</a></li>
                </ul>
            </div>
        </div>
        <?php endif; ?>

        <?php if(has_access('Import Data System')): ?>
        <a href="<?= base_url('import') ?>" class="nav-link-custom">
            <i class="fas fa-upload"></i> <span>Import Data System</span>
        </a>
        <?php endif; ?>

        <?php if(has_access('Manajemen User')): ?>
        <a href="<?= base_url('setting/users') ?>" class="nav-link-custom">
            <i class="fas fa-users-cog"></i> <span>Manajemen User</span>
        </a>
        <?php endif; ?>
    </div>
</nav>

<!-- MAIN CONTENT WRAPPER -->
<div id="main-wrapper">
    <!-- TOPBAR -->
    <header class="topbar shadow-sm">
        <div class="d-flex align-items-center">
            <button class="btn btn-light me-3" id="toggleBtn" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <h6 class="mb-0 d-none d-md-block fw-semibold text-secondary"><?= $title ?? 'Dashboard' ?></h6>
        </div>

        <div class="user-profile dropdown">
            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark" data-bs-toggle="dropdown">
                <div class="text-end me-2 d-none d-sm-block">
                    <div class="fw-bold lh-1 small"><?= session()->get('nama') ?></div>
                    <small class="text-muted" style="font-size: 10px;"><?= strtoupper(session()->get('role')) ?></small>
                </div>
                <img src="https://ui-avatars.com/api/?name=<?= session()->get('nama') ?>&background=0d47a1&color=fff" alt="User">
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3">
                <li><span class="dropdown-item-text small text-muted">Signed in as <b><?= session()->get('username') ?></b></span></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i> Profil</a></li>
                <li><a class="dropdown-item text-danger fw-bold" href="<?= base_url('logout') ?>"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
            </ul>
        </div>
    </header>

    <!-- CONTENT AREA -->
    <main class="p-4">
        <?= $this->renderSection('content') ?>
    </main>

    <footer class="mt-auto py-3 px-4 bg-white border-top text-center">
        <small class="text-muted">&copy; <?= date('Y') ?> SIMRS Khanza - SISKOMDAT v2.0</small>
    </footer>
</div>

<!-- SCRIPTS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const wrapper = document.getElementById('main-wrapper');
        if (window.innerWidth > 992) {
            sidebar.classList.toggle('collapsed');
            wrapper.classList.toggle('expanded');
        } else {
            sidebar.classList.toggle('show');
        }
    }
</script>

<?= $this->renderSection('scripts') ?>
</body>
</html>