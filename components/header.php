<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'PT Catalyst Development Partners' ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- CSS Kustom CDP -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');

        :root {
            --cdp-primary: #0F4C81;
            /* Royal Academic Blue */
            --cdp-secondary: #00A6A6;
            /* Digital Teal */
            --cdp-accent: #F5A623;
            /* Innovation Gold */
            --cdp-bg: #F8FAFC;
            --cdp-text: #1E293B;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--cdp-bg);
            color: var(--cdp-text);
        }

        .text-primary-cdp {
            color: var(--cdp-primary) !important;
        }

        .bg-primary-cdp {
            background-color: var(--cdp-primary) !important;
        }

        .text-secondary-cdp {
            color: var(--cdp-secondary) !important;
        }

        .text-accent-cdp {
            color: var(--cdp-accent) !important;
        }

        .bg-accent-cdp {
            background-color: var(--cdp-accent) !important;
        }

        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .hero-section {
            background: linear-gradient(135deg, var(--cdp-primary) 0%, #0a365c 100%);
            color: white;
            padding: 100px 0;
        }

        .card-service {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
            border-radius: 12px;
        }

        .card-service:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(15, 76, 129, 0.1);
        }
    </style>
</head>

<body>

    <!-- Navigasi -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top py-3">
        <div class="container">
            <!-- Asumsi logo disimpan di folder assets -->
            <a class="navbar-brand fw-bold text-primary-cdp d-flex align-items-center" href="index.php">
                <i class="bi bi-layers-fill fs-3 text-secondary-cdp me-2"></i>
                CATALYST
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto fw-semibold">
                    <li class="nav-item"><a class="nav-link px-3" href="index.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="services.php">Layanan</a></li>

                    <!-- Navigasi Baru: Rumah Jurnal -->
                    <li class="nav-item">
                        <a class="nav-link px-3 text-secondary-cdp" href="https://digibrand.cdpjournal.com" target="_blank">
                            Rumah Jurnal <i class="bi bi-box-arrow-up-right ms-1" style="font-size: 0.75rem;"></i>
                        </a>
                    </li>

                    <li class="nav-item"><a class="nav-link px-3" href="contact.php">Kontak</a></li>
                </ul>
                <a href="contact.php" class="btn bg-accent-cdp text-white fw-bold ms-lg-3 px-4 rounded-pill">Hubungi Kami</a>
            </div>
        </div>
    </nav>