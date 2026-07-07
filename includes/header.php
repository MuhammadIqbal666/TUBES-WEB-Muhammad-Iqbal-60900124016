<?php
// =============================================
// NetDrop - Header Template
// Include file ini di awal setiap halaman
// Sebelum include, set variabel: $pageTitle
// =============================================

// auth.php sudah include database.php dan start session
require_once __DIR__ . '/auth.php';

$currentUser = getCurrentUser();
$flashSuccess = getFlash('success');
$flashError   = getFlash('error');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'NetDrop') ?> — NetDrop Tournament</title>
    <meta name="description" content="NetDrop - Sistem Manajemen Turnamen Badminton Internal. Pantau skor, bracket, dan jadwal pertandingan secara real-time.">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Custom Pure Vanilla CSS (No Tailwind) -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    
</head>
<body class="bg-gradient-dark">

    <div class="glow-emerald" style="top: -100px; left: -100px; width: 400px; height: 400px;"></div>
    <div class="glow-cyan" style="bottom: -100px; right: -100px; width: 500px; height: 500px;"></div>

    <!-- ========== NAVBAR ========== -->
    <nav class="glass sticky-top mb-4">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center py-3">
                <!-- Logo -->
                <a href="<?= BASE_URL ?>/index.php" class="d-flex align-items-center gap-2 text-decoration-none">
                    <span class="fs-4">🏸</span>
                    <span class="fs-5 fw-bold tracking-tight">
                        <span class="text-gradient">Net</span><span class="text-light">Drop</span>
                    </span>
                </a>

                <!-- Desktop Nav -->
                <div class="d-none d-md-flex align-items-center gap-3">
                    <a href="<?= BASE_URL ?>/index.php" class="nav-link-custom">Beranda</a>
                    <a href="<?= BASE_URL ?>/bagan.php" class="nav-link-custom">Bagan</a>
                    <a href="<?= BASE_URL ?>/jadwal.php" class="nav-link-custom">Jadwal</a>

                    <?php if ($currentUser): ?>
                        <?php if (isAdmin()): ?>
                            <a href="<?= BASE_URL ?>/dashboard.php" class="nav-link-custom">Dashboard</a>
                        <?php endif; ?>

                        <div class="d-flex align-items-center gap-3 ms-3 ps-3 border-start border-secondary">
                            <span class="text-slate small fw-medium"><?= htmlspecialchars($currentUser['username']) ?></span>
                            <span class="badge-custom <?= $currentUser['role'] === 'admin' ? 'badge-live' : 'badge-selesai' ?>">
                                <?= $currentUser['role'] ?>
                            </span>
                            <a href="<?= BASE_URL ?>/logout.php" class="btn btn-sm btn-outline text-danger border-danger">Logout</a>
                        </div>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>/login.php" class="btn btn-primary btn-sm">Login</a>
                        <a href="<?= BASE_URL ?>/register.php" class="nav-link-custom">Daftar</a>
                    <?php endif; ?>
                </div>

                <!-- Mobile Hamburger -->
                <button class="d-md-none btn btn-outline-light border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mobileMenu">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
            
            <!-- Mobile Menu -->
            <div class="collapse d-md-none pb-3" id="mobileMenu">
                <div class="d-flex flex-column gap-2">
                    <a href="<?= BASE_URL ?>/index.php" class="nav-link-custom">🏠 Beranda</a>
                    <a href="<?= BASE_URL ?>/bagan.php" class="nav-link-custom">🏆 Bagan</a>
                    <a href="<?= BASE_URL ?>/jadwal.php" class="nav-link-custom">📅 Jadwal</a>
                    <?php if ($currentUser): ?>
                        <?php if (isAdmin()): ?>
                            <a href="<?= BASE_URL ?>/dashboard.php" class="nav-link-custom">📊 Dashboard</a>
                        <?php endif; ?>
                        <div class="border-top border-secondary pt-2 mt-2">
                            <div class="d-flex align-items-center gap-2 px-3 py-2">
                                <span class="text-slate small"><?= htmlspecialchars($currentUser['username']) ?></span>
                                <span class="badge-custom <?= $currentUser['role'] === 'admin' ? 'badge-live' : 'badge-selesai' ?>"><?= $currentUser['role'] ?></span>
                            </div>
                            <a href="<?= BASE_URL ?>/logout.php" class="nav-link-custom text-danger">🚪 Logout</a>
                        </div>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>/login.php" class="nav-link-custom text-emerald">🔑 Login</a>
                        <a href="<?= BASE_URL ?>/register.php" class="nav-link-custom">📝 Daftar Akun</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- ========== FLASH MESSAGES ========== -->
    <?php if ($flashSuccess): ?>
    <div class="container mt-3 animate-slide-up">
        <div class="alert-custom alert-success">
            <span>✅</span>
            <span class="flex-grow-1"><?= htmlspecialchars($flashSuccess) ?></span>
            <button type="button" class="btn-close btn-close-white" onclick="this.parentElement.parentElement.remove()"></button>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($flashError): ?>
    <div class="container mt-3 animate-slide-up">
        <div class="alert-custom alert-danger">
            <span>❌</span>
            <span class="flex-grow-1"><?= htmlspecialchars($flashError) ?></span>
            <button type="button" class="btn-close btn-close-white" onclick="this.parentElement.parentElement.remove()"></button>
        </div>
    </div>
    <?php endif; ?>

    <!-- ========== MAIN CONTENT ========== -->
    <main class="container py-4 position-relative z-1">
