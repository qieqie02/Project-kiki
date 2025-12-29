<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'SIMRS Bridging E-Klaim'; ?></title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome (Ikon) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f6;
        }

        .navbar {
            border-bottom: 3px solid #0d6efd;
        }

        .card {
            border-radius: 10px;
            border: none;
        }

        .btn-xs {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
        }

        /* Menghilangkan panah pada input number */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .nav-tabs .nav-link {
            color: #495057;
            font-weight: 600;
            padding: 12px 20px;
        }

        .nav-tabs .nav-link.active {
            color: #0d6efd !important;
            border-bottom: 3px solid #0d6efd !important;
            background: transparent;
            border: none;
        }
    </style>
</head>

<body>

    <!-- Simple Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-3 shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">
                <i class="fas fa-hospital-alt me-2 text-info"></i> BRIDGING E-KLAIM
            </a>
            <div class="navbar-nav ms-auto">
                <span class="nav-item nav-link text-white small">
                    <i class="fas fa-user-circle me-1"></i> Coder: <?= session()->get('nm_user') ?? 'User SIMRS' ?>
                </span>
            </div>
        </div>
    </nav>

    <!-- Tempat Konten Utama (detail_klaim_view.php akan masuk ke sini) -->
    <div class="main-content">
        <?= $this->renderSection('content'); ?>
    </div>

    <footer class="footer mt-5 py-3 bg-white border-top">
        <div class="container text-center">
            <span class="text-muted small">© <?= date('Y') ?> SIMRS Khanza Bridging INACBG 6.0 - Berbasis Web (CI4)</span>
        </div>
    </footer>

    <!-- JQuery (Wajib untuk AJAX) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- SweetAlert2 (Untuk Notifikasi Cantik) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Tempat Script Tambahan dari View -->
    <?= $this->renderSection('scripts'); ?>

</body>

</html>