<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SISKOMDAT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #0d47a1, #42a5f5);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card-login {
            width: 100%;
            max-width: 400px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        .card-header {
            background: #fff;
            padding: 2rem 1rem 1rem;
            text-align: center;
            border-bottom: none;
        }
        .logo-icon {
            font-size: 3rem;
            color: #0d47a1;
            margin-bottom: 10px;
        }
        .btn-login {
            background: #0d47a1;
            border: none;
            padding: 10px;
            font-weight: bold;
        }
        .btn-login:hover {
            background: #0b3d8c;
        }
        /* Style tambahan untuk tombol info bed */
        .btn-bed {
            border: 2px solid #198754;
            color: #198754;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-bed:hover {
            background: #198754;
            color: #fff;
        }
        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            color: #ccc;
            margin: 20px 0;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #eee;
        }
        .divider:not(:empty)::before { margin-right: .5em; }
        .divider:not(:empty)::after { margin-left: .5em; }
    </style>
</head>
<body>

    <div class="card card-login bg-white">
        <div class="card-header">
            <i class="fas fa-hospital-alt logo-icon"></i>
            <h4 class="fw-bold text-primary">SISKOMDAT</h4>
            <p class="text-muted small mb-0">Sistem Komparasi Data RS</p>
        </div>
        <div class="card-body p-4">
            
            <?php if(session()->getFlashdata('msg')): ?>
                <div class="alert alert-danger text-center shadow-sm border-0">
                    <?= session()->getFlashdata('msg') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('login/auth') ?>" method="post">
                <?= csrf_field() ?>
                
                <div class="mb-3">
                    <label class="form-label fw-bold text-secondary">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-primary"></i></span>
                        <input type="text" name="username" class="form-control border-start-0 bg-light" placeholder="Masukkan Username" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold text-secondary">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-primary"></i></span>
                        <input type="password" name="password" class="form-control border-start-0 bg-light" placeholder="Masukkan Password" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 btn-login text-white shadow-sm mb-2">
                    MASUK <i class="fas fa-sign-in-alt ms-2"></i>
                </button>
            </form>

            <!-- TOMBOL LAYANAN PUBLIK -->
            <div class="divider">Layanan Publik</div>

            <div class="d-grid gap-2">
                <!-- Tombol Bed -->
                <a href="<?= base_url('informasi-bed') ?>" class="btn btn-outline-success shadow-sm py-2 fw-bold">
                    <i class="fas fa-bed me-2"></i> CEK KETERSEDIAAN BED
                </a>
                
                <!-- Tombol Farmasi -->
                <a href="<?= base_url('antrian-farmasi') ?>" class="btn btn-outline-primary shadow-sm py-2 fw-bold">
                    <i class="fas fa-pills me-2"></i> MONITOR ANTRIAN FARMASI
                </a>

                <!-- TOMBOL BARU: Monitoring Poli -->
                <a href="<?= base_url('monitoring-poli') ?>" class="btn btn-outline-warning shadow-sm py-2 fw-bold text-dark">
                    <i class="fas fa-users-cog me-2"></i> MONITORING REGISTRASI POLI
                </a>
                <a href="<?= base_url('monitoring-waktu') ?>" class="btn btn-outline-danger shadow-sm py-2 fw-bold text-dark">
                    <i class="fas fa-history me-2"></i> MONITORING WAKTU LAYANAN
                </a>
            </div>

        </div>
        <div class="card-footer text-center py-3 bg-light border-0">
            <small class="text-muted">&copy; <?= date('Y') ?> IT Rumah Sakit</small>
        </div>

  </body>
</html>