<?php
// =============================================
// NetDrop - Dashboard Admin
// =============================================
$pageTitle = 'Dashboard Admin';
require_once __DIR__ . '/includes/auth.php';
requireRole(['admin']);
require_once __DIR__ . '/includes/header.php';

// Ambil statistik cepat
$stats = [
    'total_peserta' => $pdo->query("SELECT COUNT(*) FROM peserta")->fetchColumn(),
    'peserta_aktif' => $pdo->query("SELECT COUNT(*) FROM peserta WHERE is_active = 1")->fetchColumn(),
    'match_pending' => $pdo->query("SELECT COUNT(*) FROM pertandingan WHERE status = 'pending'")->fetchColumn(),
    'match_live' => $pdo->query("SELECT COUNT(*) FROM pertandingan WHERE status = 'live'")->fetchColumn(),
    'match_selesai' => $pdo->query("SELECT COUNT(*) FROM pertandingan WHERE status = 'selesai'")->fetchColumn(),
];
?>
<div class="mb-4 animate-slide-up">
    <h1 class="h3 fw-bold text-light mb-2">Dashboard Admin</h1>
    <p class="text-slate">Selamat datang kembali, <?= htmlspecialchars($currentUser['username']) ?>. Kelola turnamen
        Anda dari sini.</p>
</div>

<!-- STATISTIK KARTU -->
<div class="row g-4 mb-5 animate-slide-up" style="animation-delay: 0.1s;">
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="glass-card h-100 p-4">
            <p class="text-slate small fw-medium mb-1">Total Peserta</p>
            <p class="h3 fw-bold text-light mb-0"><?= $stats['total_peserta'] ?> <span
                    class="small fw-normal text-slate fs-6">/ <?= $stats['peserta_aktif'] ?> Aktif</span></p>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="glass-card h-100 p-4">
            <p class="text-slate small fw-medium mb-1">Match Pending</p>
            <p class="h3 fw-bold text-light mb-0"><?= $stats['match_pending'] ?></p>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="glass-card h-100 p-4">
            <p class="text-slate small fw-medium mb-1">Match Live</p>
            <p class="h3 fw-bold text-emerald mb-0 d-flex align-items-center gap-2">
                <?= $stats['match_live'] ?>
                <?php if ($stats['match_live'] > 0): ?>
                    <span class="pulse-indicator"></span>
                <?php endif; ?>
            </p>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="glass-card h-100 p-4">
            <p class="text-slate small fw-medium mb-1">Match Selesai</p>
            <p class="h3 fw-bold text-light mb-0"><?= $stats['match_selesai'] ?></p>
        </div>
    </div>
</div>

<!-- MENU MANAJEMEN -->
<div class="row g-4 animate-slide-up" style="animation-delay: 0.2s;">

    <!-- Kelola Peserta -->
    <div class="col-12 col-md-6">
        <div class="glass-card h-100 p-4">
            <div class="stat-icon emerald mb-3">👥</div>
            <h2 class="h5 fw-bold text-light mb-2">Kelola Peserta</h2>
            <p class="text-slate small mb-4" style="min-height: 40px;">Tambah peserta baru, lihat daftar peserta aktif,
                edit, atau diskualifikasi peserta.</p>

            <div class="d-flex gap-2">
                <a href="<?= BASE_URL ?>/peserta/list.php" class="btn btn-outline flex-fill">Lihat Daftar</a>
                <a href="<?= BASE_URL ?>/peserta/tambah.php" class="btn btn-primary flex-fill">Tambah Baru</a>
            </div>
        </div>
    </div>

    <!-- Kelola Pertandingan -->
    <div class="col-12 col-md-6">
        <div class="glass-card h-100 p-4">
            <div class="stat-icon cyan mb-3">🏸</div>
            <h2 class="h5 fw-bold text-light mb-2">Kelola Pertandingan & Skor</h2>
            <p class="text-slate small mb-4" style="min-height: 40px;">Update skor pertandingan langsung, tentukan
                pemenang, dan atur status (live/selesai).</p>

            <div class="d-flex gap-2">
                <a href="<?= BASE_URL ?>/bagan.php" class="btn btn-outline flex-fill text-cyan border-info">Update via
                    Bagan</a>
            </div>
        </div>
    </div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>