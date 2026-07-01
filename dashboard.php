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
    'match_live'    => $pdo->query("SELECT COUNT(*) FROM pertandingan WHERE status = 'live'")->fetchColumn(),
    'match_selesai' => $pdo->query("SELECT COUNT(*) FROM pertandingan WHERE status = 'selesai'")->fetchColumn(),
];
?>
<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-white mb-2">Dashboard Admin</h1>
    <p class="text-slate-400">Selamat datang kembali, <?= htmlspecialchars($currentUser['username']) ?>. Kelola turnamen Anda dari sini.</p>
</div>

<!-- STATISTIK KARTU -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-10">
    <div class="glass p-5 rounded-2xl border-l-4 border-blue-500">
        <p class="text-slate-400 text-sm font-medium mb-1">Total Peserta</p>
        <p class="text-3xl font-bold text-white"><?= $stats['total_peserta'] ?> <span class="text-sm font-normal text-slate-500">/ <?= $stats['peserta_aktif'] ?> Aktif</span></p>
    </div>
    <div class="glass p-5 rounded-2xl border-l-4 border-amber-500">
        <p class="text-slate-400 text-sm font-medium mb-1">Match Pending</p>
        <p class="text-3xl font-bold text-white"><?= $stats['match_pending'] ?></p>
    </div>
    <div class="glass p-5 rounded-2xl border-l-4 border-emerald-500">
        <p class="text-slate-400 text-sm font-medium mb-1">Match Live</p>
        <p class="text-3xl font-bold text-emerald-400"><?= $stats['match_live'] ?></p>
    </div>
    <div class="glass p-5 rounded-2xl border-l-4 border-slate-500">
        <p class="text-slate-400 text-sm font-medium mb-1">Match Selesai</p>
        <p class="text-3xl font-bold text-white"><?= $stats['match_selesai'] ?></p>
    </div>
</div>

<!-- MENU MANAJEMEN -->
<div class="grid md:grid-cols-2 gap-6">
    
    <!-- Kelola Peserta -->
    <div class="glass p-6 rounded-2xl hover:border-emerald-500/50 transition-colors group">
        <div class="w-12 h-12 bg-emerald-500/20 text-emerald-400 rounded-xl flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition-transform">
            👥
        </div>
        <h2 class="text-xl font-bold text-white mb-2">Kelola Peserta</h2>
        <p class="text-slate-400 text-sm mb-6 min-h-[40px]">Tambah peserta baru, lihat daftar peserta aktif, edit, atau diskualifikasi peserta.</p>
        
        <div class="flex gap-3">
            <a href="<?= BASE_URL ?>/peserta/list.php" class="flex-1 text-center py-2 px-4 rounded-xl bg-slate-800 hover:bg-slate-700 text-sm font-medium text-white transition">Lihat Daftar</a>
            <a href="<?= BASE_URL ?>/peserta/tambah.php" class="flex-1 text-center py-2 px-4 rounded-xl bg-emerald-500/20 hover:bg-emerald-500/30 text-emerald-400 ring-1 ring-emerald-500/30 text-sm font-medium transition">Tambah Baru</a>
        </div>
    </div>

    <!-- Kelola Pertandingan -->
    <div class="glass p-6 rounded-2xl hover:border-cyan-500/50 transition-colors group">
        <div class="w-12 h-12 bg-cyan-500/20 text-cyan-400 rounded-xl flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition-transform">
            🏸
        </div>
        <h2 class="text-xl font-bold text-white mb-2">Kelola Pertandingan & Skor</h2>
        <p class="text-slate-400 text-sm mb-6 min-h-[40px]">Update skor pertandingan langsung, tentukan pemenang, dan atur status (live/selesai).</p>
        
        <div class="flex gap-3">
            <a href="<?= BASE_URL ?>/index.php" class="flex-1 text-center py-2 px-4 rounded-xl bg-cyan-500/20 hover:bg-cyan-500/30 text-cyan-400 ring-1 ring-cyan-500/30 text-sm font-medium transition">Update via Bagan</a>
        </div>
    </div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
