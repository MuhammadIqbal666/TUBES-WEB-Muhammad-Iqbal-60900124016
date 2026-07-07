<?php
// =============================================
// NetDrop - Halaman Beranda (Landing Page)
// =============================================
$pageTitle = 'Beranda';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/header.php';

// Ambil Pinned Match jika ada cookie
$pinnedMatch = null;
if (isset($_COOKIE['pinned_match']) && is_numeric($_COOKIE['pinned_match'])) {
    $stmt = $pdo->prepare("
        SELECT p.*, 
               a.nama_tim as tim_a, a.kategori as kat_a,
               b.nama_tim as tim_b, b.kategori as kat_b
        FROM pertandingan p
        LEFT JOIN peserta a ON p.id_peserta_a = a.id_peserta
        LEFT JOIN peserta b ON p.id_peserta_b = b.id_peserta
        WHERE p.id_pertandingan = ?
    ");
    $stmt->execute([$_COOKIE['pinned_match']]);
    $pinnedMatch = $stmt->fetch();
}

// Ambil Statistik
$stats = [
    'peserta' => $pdo->query("SELECT COUNT(*) FROM peserta")->fetchColumn(),
    'pertandingan' => $pdo->query("SELECT COUNT(*) FROM pertandingan")->fetchColumn(),
    'selesai' => $pdo->query("SELECT COUNT(*) FROM pertandingan WHERE status = 'selesai'")->fetchColumn()
];

// Helper badge status
function statusBadge($status) {
    if ($status === 'live') {
        return '<span class="badge-custom badge-live"><span class="pulse-indicator"></span> LIVE</span>';
    } elseif ($status === 'selesai') {
        return '<span class="badge-custom badge-selesai">SELESAI</span>';
    }
    return '<span class="badge-custom badge-pending">PENDING</span>';
}
?>

<!-- BACKGROUND DECORATIONS -->
<div class="glow-emerald" style="top: -10%; left: -10%; width: 50vw; height: 50vw; opacity: 0.15;"></div>
<div class="glow-cyan" style="bottom: -10%; right: -10%; width: 50vw; height: 50vw; opacity: 0.15;"></div>

<!-- HERO SECTION -->
<div class="container-fluid px-0 mb-5 position-relative z-1">
    <div class="row align-items-center py-5 mt-3 mt-md-5">
        <div class="col-lg-8 mx-auto text-center animate-slide-up" style="animation-delay: 0.1s;">
            <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill mb-4" style="background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.2);">
                <span class="pulse-indicator" style="background-color: var(--emerald-400);"></span>
                <span class="text-emerald fw-bold small text-uppercase tracking-tight" style="letter-spacing: 1px;">Turnamen Internal 2026</span>
            </div>
            
            <h1 class="display-3 fw-black text-light mb-4 tracking-tight" style="line-height: 1.1;">
                Elevasi Game Anda.<br>
                <span class="text-gradient-hero">Sistem Badminton Terpadu</span>
            </h1>
            
            <p class="lead text-slate mb-5 mx-auto" style="font-size: 1.15rem; line-height: 1.7; max-width: 700px;">
                Platform manajemen turnamen profesional. Pantau jadwal, saksikan pembaruan skor secara langsung, dan analisis kemajuan setiap peserta melalui bagan interaktif kami yang canggih.
            </p>
            
            <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                <a href="<?= BASE_URL ?>/bagan.php" class="btn btn-primary btn-lg px-5 py-3 fw-bold rounded-pill shadow-lg d-flex align-items-center justify-content-center gap-2" style="letter-spacing: 0.5px; transition: transform 0.3s ease;">
                    Lihat Bagan Turnamen
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
                </a>
                <a href="<?= BASE_URL ?>/jadwal.php" class="btn btn-outline btn-lg px-5 py-3 fw-bold rounded-pill d-flex align-items-center justify-content-center gap-2 glass-light text-light" style="letter-spacing: 0.5px;">
                    Jadwal & Skor
                </a>
            </div>
        </div>
    </div>
</div>

<!-- PINNED MATCH WIDGET -->
<?php if ($pinnedMatch): ?>
<div class="container-fluid px-0 mb-5 py-3 animate-slide-up" style="animation-delay: 0.5s;">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
        <h2 class="h4 fw-bold text-light mb-0 d-flex align-items-center gap-2">
            <span class="text-warning fs-3">📌</span> Sorotan Utama
        </h2>
        <button onclick="unpinMatch()" class="btn btn-outline btn-sm rounded-pill px-4 text-slate">
            Lepas Sorotan ✕
        </button>
    </div>

    <div class="glass-card position-relative overflow-hidden p-0 border-0 shadow-lg">
        <!-- Decoration -->
        <div class="position-absolute bg-warning" style="width: 300px; height: 300px; filter: blur(80px); opacity: 0.15; top: -100px; right: -100px; pointer-events: none;"></div>
        
        <div class="row g-0">
            <!-- Info Sidebar -->
            <div class="col-md-3 p-4 d-flex flex-column justify-content-center" style="background: rgba(15, 23, 42, 0.8); border-right: 1px solid rgba(71, 85, 105, 0.4);">
                <span class="badge-custom badge-pending bg-transparent text-slate mb-3 w-100 justify-content-center py-2" style="border: 1px solid rgba(100, 116, 139, 0.4); font-size: 0.85rem;">
                    <?= labelBabak($pinnedMatch['babak']) ?>
                </span>
                
                <div class="text-center mb-4">
                    <?= statusBadge($pinnedMatch['status']) ?>
                </div>
                
                <div class="text-center">
                    <div class="small fw-bold text-slate text-uppercase mb-1">Jadwal</div>
                    <div class="fw-medium text-light">
                        <?php if($pinnedMatch['waktu_mulai']): ?>
                            <?= date('d M Y', strtotime($pinnedMatch['waktu_mulai'])) ?><br>
                            <span class="text-cyan"><?= date('H:i', strtotime($pinnedMatch['waktu_mulai'])) ?> WIB</span>
                        <?php else: ?>
                            TBD
                        <?php endif; ?>
                    </div>
                    <?php if($pinnedMatch['lapangan']): ?>
                    <div class="mt-3 pt-3" style="border-top: 1px solid rgba(71, 85, 105, 0.4);">
                        <div class="small fw-bold text-slate text-uppercase mb-1">Lapangan</div>
                        <div class="fw-medium text-emerald"><?= htmlspecialchars($pinnedMatch['lapangan']) ?></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Match Content -->
            <div class="col-md-9 p-4 p-lg-5 position-relative z-1">
                <div class="row align-items-center text-center h-100">
                    <!-- Tim A -->
                    <div class="col-12 col-sm-4 mb-4 mb-sm-0">
                        <div class="p-4 rounded-4 <?= $pinnedMatch['id_pemenang'] == $pinnedMatch['id_peserta_a'] ? 'border' : '' ?>" style="<?= $pinnedMatch['id_pemenang'] == $pinnedMatch['id_peserta_a'] ? 'background: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.3) !important;' : '' ?>">
                            <div class="text-slate small fw-bold text-uppercase mb-2"><?= htmlspecialchars($pinnedMatch['kat_a'] ?? '') ?></div>
                            <h3 class="h3 fw-bold mb-0 <?= $pinnedMatch['id_pemenang'] == $pinnedMatch['id_peserta_a'] ? 'text-emerald' : 'text-light' ?>">
                                <?= htmlspecialchars($pinnedMatch['tim_a'] ?? 'TBD') ?>
                            </h3>
                            <?php if($pinnedMatch['id_pemenang'] == $pinnedMatch['id_peserta_a']): ?>
                                <div class="mt-3 badge text-slate-900 rounded-pill px-3 py-1" style="background-color: var(--emerald-500); font-size: 0.75rem;">WINNER</div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Skor 3 Set -->
                    <div class="col-12 col-sm-4 d-flex flex-column gap-3 justify-content-center align-items-center">
                        <div class="text-slate fw-bold tracking-tight mb-2">VS</div>
                        <?php 
                        $hasScore = false;
                        for($i=1; $i<=3; $i++): 
                            if (isset($pinnedMatch["skor_a_$i"]) && ($pinnedMatch["skor_a_$i"] !== null || $pinnedMatch["skor_b_$i"] !== null)):
                                $hasScore = true;
                        ?>
                        <div class="d-flex align-items-center gap-3 px-4 py-2 rounded-pill shadow-sm w-100 justify-content-center" style="background: rgba(30, 41, 59, 0.7); border: 1px solid rgba(71, 85, 105, 0.5);">
                            <span class="small text-slate fw-bold">S<?= $i ?></span>
                            <span class="h4 fw-bold mb-0 <?= ($pinnedMatch["skor_a_$i"] > $pinnedMatch["skor_b_$i"]) ? 'text-emerald' : 'text-light' ?>"><?= $pinnedMatch["skor_a_$i"] ?></span>
                            <span class="fw-bold text-slate opacity-50">-</span>
                            <span class="h4 fw-bold mb-0 <?= ($pinnedMatch["skor_b_$i"] > $pinnedMatch["skor_a_$i"]) ? 'text-cyan' : 'text-light' ?>"><?= $pinnedMatch["skor_b_$i"] ?></span>
                        </div>
                        <?php 
                            endif;
                        endfor; 
                        ?>
                        
                        <?php if (!$hasScore && $pinnedMatch['status'] == 'pending'): ?>
                            <div class="px-4 py-3 rounded-4 w-100" style="background: rgba(30, 41, 59, 0.7); border: 1px solid rgba(71, 85, 105, 0.5);">
                                <span class="text-slate small fst-italic">Menunggu pertandingan...</span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Tim B -->
                    <div class="col-12 col-sm-4 mt-4 mt-sm-0">
                        <div class="p-4 rounded-4 <?= $pinnedMatch['id_pemenang'] == $pinnedMatch['id_peserta_b'] ? 'border' : '' ?>" style="<?= $pinnedMatch['id_pemenang'] == $pinnedMatch['id_peserta_b'] ? 'background: rgba(6, 182, 212, 0.1); border-color: rgba(6, 182, 212, 0.3) !important;' : '' ?>">
                            <div class="text-slate small fw-bold text-uppercase mb-2"><?= htmlspecialchars($pinnedMatch['kat_b'] ?? '') ?></div>
                            <h3 class="h3 fw-bold mb-0 <?= $pinnedMatch['id_pemenang'] == $pinnedMatch['id_peserta_b'] ? 'text-cyan' : 'text-light' ?>">
                                <?= htmlspecialchars($pinnedMatch['tim_b'] ?? 'TBD') ?>
                            </h3>
                            <?php if($pinnedMatch['id_pemenang'] == $pinnedMatch['id_peserta_b']): ?>
                                <div class="mt-3 badge text-slate-900 rounded-pill px-3 py-1" style="background-color: var(--cyan-500); font-size: 0.75rem;">WINNER</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- FEATURES SECTION (NEW) -->
<div class="container-fluid px-0 mb-5 py-5 animate-slide-up" style="animation-delay: 0.6s;">
    <div class="text-center mb-5">
        <h2 class="h3 fw-bold text-light mb-2">Kenapa NetDrop?</h2>
        <p class="text-slate">Dirancang khusus untuk menghadirkan pengalaman turnamen tingkat profesional.</p>
    </div>
    
    <div class="row g-4">
        <div class="col-md-4">
            <div class="glass-card p-4 h-100 text-center" style="transition: transform 0.3s ease;">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px; font-size: 2.5rem; background: rgba(30, 41, 59, 0.8); border: 1px solid rgba(71, 85, 105, 0.6); box-shadow: inset 0 0 20px rgba(0,0,0,0.5);">
                    ⚡
                </div>
                <h4 class="h5 fw-bold text-light mb-3">Live Update</h4>
                <p class="text-slate small mb-0" style="line-height: 1.6;">Skor dan status pertandingan terupdate secara real-time. Tidak perlu lagi merefresh halaman berkali-kali untuk melihat skor terbaru saat laga sedang panas.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card p-4 h-100 text-center" style="transition: transform 0.3s ease;">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px; font-size: 2.5rem; background: rgba(30, 41, 59, 0.8); border: 1px solid rgba(71, 85, 105, 0.6); box-shadow: inset 0 0 20px rgba(0,0,0,0.5);">
                    🌳
                </div>
                <h4 class="h5 fw-bold text-light mb-3">Bagan Cerdas</h4>
                <p class="text-slate small mb-0" style="line-height: 1.6;">Bagan turnamen otomatis dan responsif. Pemenang akan langsung melaju ke babak berikutnya di pohon turnamen tanpa campur tangan manual.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card p-4 h-100 text-center" style="transition: transform 0.3s ease;">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px; font-size: 2.5rem; background: rgba(30, 41, 59, 0.8); border: 1px solid rgba(71, 85, 105, 0.6); box-shadow: inset 0 0 20px rgba(0,0,0,0.5);">
                    📱
                </div>
                <h4 class="h5 fw-bold text-light mb-3">Responsif Penuh</h4>
                <p class="text-slate small mb-0" style="line-height: 1.6;">Pantau dan kelola jalannya turnamen dengan nyaman dari layar smartphone, tablet, maupun layar desktop besar Anda.</p>
            </div>
        </div>
    </div>
</div>

<script>
// Pin Match Logic
function unpinMatch() {
    document.cookie = "pinned_match=; path=/; expires=Thu, 01 Jan 1970 00:00:00 UTC;";
    location.reload();
}

// Auto refresh untuk live score Pinned Match setiap 30 detik (jika ada)
<?php if ($pinnedMatch && $pinnedMatch['status'] === 'live'): ?>
setTimeout(() => {
    window.location.reload();
}, 30000);
<?php endif; ?>
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
