<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SISKOMDAT - Monitoring RS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #0d47a1;
            --accent-color: #00c853;
            --glass-bg: rgba(255, 255, 255, 0.9);
        }

        body {
            background: url('https://img.freepik.com/free-photo/abstract-blur-hospital-corridor_74190-7456.jpg') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            font-family: 'Inter', 'Segoe UI', sans-serif;
            margin: 0;
            overflow-x: hidden;
        }

        /* Overlay Background */
        body::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(135deg, rgba(13, 71, 161, 0.8), rgba(66, 165, 245, 0.6));
            z-index: -1;
        }

        /* Navbar & Login Section */
        .top-nav {
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .brand-section {
            display: flex;
            align-items: center;
            color: white;
            text-decoration: none;
        }

        .brand-section i {
            font-size: 2rem;
            margin-right: 12px;
        }

        .login-compact {
            background: var(--glass-bg);
            padding: 15px;
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.2);
            width: 320px;
        }

        /* Hero Section */
        .hero-text {
            text-align: center;
            color: white;
            margin: 50px 0 30px;
        }

        .hero-text h1 {
            font-weight: 800;
            font-size: 2.8rem;
            text-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        /* Grid Layout */
        .monitoring-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .menu-card {
            background: var(--glass-bg);
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            text-decoration: none;
            color: #333;
            border: 1px solid rgba(255, 255, 255, 0.3);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .menu-card:hover {
            transform: translateY(-10px);
            background: white;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            color: var(--primary-color);
        }

        .icon-circle {
            width: 70px;
            height: 70px;
            background: #f0f4ff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            font-size: 1.8rem;
            transition: 0.3s;
        }

        .menu-card:hover .icon-circle {
            background: var(--primary-color);
            color: white;
        }

        .menu-card h5 {
            font-weight: 700;
            margin-bottom: 5px;
        }

        .menu-card p {
            font-size: 0.85rem;
            color: #777;
            margin: 0;
        }

        .footer-text {
            text-align: center;
            color: white;
            padding: 40px;
            font-size: 0.9rem;
            opacity: 0.8;
        }

        /* Responsive Mobile */
        @media (max-width: 768px) {
            .top-nav { flex-direction: column; padding: 10px; }
            .login-compact { width: 100%; margin-top: 15px; }
            .hero-text h1 { font-size: 2rem; }
        }
    </style>
</head>
<body>

    <!-- NAVBAR & LOGIN BOX -->
    <nav class="top-nav">
        <a href="#" class="brand-section">
            <i class="fas fa-hospital-alt"></i>
            <div>
                <h4 class="mb-0 fw-bold">SISKOMDAT</h4>
                <small>Hospital Data Monitoring</small>
            </div>
        </a>

        <!-- LOGIN KECIL DI KANAN ATAS -->
        <div class="login-compact">
            <?php if(session()->getFlashdata('msg')): ?>
                <div class="alert alert-danger py-1 px-2 mb-2" style="font-size: 0.75rem;">
                    <?= session()->getFlashdata('msg') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('login/auth') ?>" method="post" class="row g-2">
                <?= csrf_field() ?>
                <div class="col-12">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input type="text" name="username" class="form-control" placeholder="Username" required>
                    </div>
                </div>
                <div class="col-8">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>
                </div>
                <div class="col-4">
                    <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold">LOGIN</button>
                </div>
            </form>
        </div>
    </nav>

    <!-- HERO TEXT -->
    <div class="hero-text">
        <h1>Layanan Monitoring Publik</h1>
        <p class="lead">Akses informasi data operasional rumah sakit secara real-time</p>
    </div>

    <!-- MAIN GRID MENU -->
    <div class="monitoring-grid">
        <a href="<?= base_url('tidak-bergerak') ?>" class="menu-card">
            <div class="icon-circle text-dark"><i class="fas fa-archive"></i></div>
            <h5>Dead Stock</h5>
            <p>Analisis obat tidak bergerak</p>
        </a>

        <a href="<?= base_url('darurat-stok') ?>" class="menu-card">
            <div class="icon-circle text-danger"><i class="fas fa-exclamation-triangle"></i></div>
            <h5>Darurat Stok</h5>
            <p>Obat di bawah batas minimal</p>
        </a>
        <a href="<?= base_url('antrian') ?>" class="menu-card">
            <div class="icon-circle text-info"><i class="fas fa-desktop"></i></div>
            <h5>Antrian Loket</h5>
            <p>Display antrian pendaftaran</p>
        </a>

        <a href="<?= base_url('informasi-bed') ?>" class="menu-card">
            <div class="icon-circle text-success"><i class="fas fa-bed"></i></div>
            <h5>Informasi Bed</h5>
            <p>Cek ketersediaan kamar inap</p>
        </a>

        <a href="<?= base_url('antrian-farmasi') ?>" class="menu-card">
            <div class="icon-circle text-primary"><i class="fas fa-pills"></i></div>
            <h5>Antrian Farmasi</h5>
            <p>Status pengambilan resep</p>
        </a>

        <a href="<?= base_url('monitoring-poli') ?>" class="menu-card">
            <div class="icon-circle text-warning"><i class="fas fa-users-cog"></i></div>
            <h5>Registrasi Poli</h5>
            <p>Monitoring kedatangan pasien</p>
        </a>
    </div>

    <div class="footer-text">
        <p>&copy; <?= date('Y') ?> IT Support Rumah Sakit - System Comparison Data</p>
    </div>

</body>
</html>