<?php
// =============================================
// NetDrop - Match Schedule (BWF Style)
// =============================================
$pageTitle = 'Jadwal Pertandingan';
require_once __DIR__ . '/includes/auth.php';

// Ambil data jadwal dari database
$stmt = $pdo->query("
    SELECT 
        p.id_pertandingan, p.babak, p.status, p.waktu_mulai, p.lapangan, p.match_order,
        a.nama_tim AS tim_a, a.kategori AS kategori_a,
        b.nama_tim AS tim_b, b.kategori AS kategori_b
    FROM pertandingan p
    LEFT JOIN peserta a ON p.id_peserta_a = a.id_peserta
    LEFT JOIN peserta b ON p.id_peserta_b = b.id_peserta
    WHERE p.waktu_mulai IS NOT NULL
    ORDER BY DATE(p.waktu_mulai) ASC, p.waktu_mulai ASC, p.lapangan ASC
");
$matches = $stmt->fetchAll();

// Mengelompokkan berdasarkan Tanggal (Hari, Tanggal Bulan Tahun)
$groupedMatches = [];
$matchCounter = 1;

foreach ($matches as $match) {
    $dateKey = date('Y-m-d', strtotime($match['waktu_mulai']));
    
    // Konversi hari dan bulan ke Bahasa Indonesia
    $englishDays = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    $indoDays = ['MINGGU', 'SENIN', 'SELASA', 'RABU', 'KAMIS', 'JUMAT', 'SABTU'];
    $englishMonths = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
    $indoMonths = ['JANUARI', 'FEBRUARI', 'MARET', 'APRIL', 'MEI', 'JUNI', 'JULI', 'AGUSTUS', 'SEPTEMBER', 'OKTOBER', 'NOVEMBER', 'DESEMBER'];
    
    $dayName = str_replace($englishDays, $indoDays, date('l', strtotime($match['waktu_mulai'])));
    $monthName = str_replace($englishMonths, $indoMonths, date('F', strtotime($match['waktu_mulai'])));
    
    $formattedDate = $dayName . ', ' . date('d', strtotime($match['waktu_mulai'])) . ' ' . $monthName . ' ' . date('Y', strtotime($match['waktu_mulai']));
    
    if (!isset($groupedMatches[$formattedDate])) {
        $groupedMatches[$formattedDate] = [];
    }
    
    $groupedMatches[$formattedDate][] = $match;
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="mb-4 d-flex justify-content-between align-items-center animate-slide-up">
    <div>
        <h1 class="h3 fw-bold text-light mb-1">Jadwal Pertandingan</h1>
        <p class="text-slate small mb-0">Jadwal lengkap turnamen NetDrop.</p>
    </div>
</div>

<?php if (empty($groupedMatches)): ?>
    <div class="glass-panel text-center py-5 animate-slide-up">
        <div class="display-3 mb-3">📅</div>
        <h3 class="h4 fw-bold text-light mb-2">Belum Ada Jadwal</h3>
        <p class="text-slate">Jadwal pertandingan belum ditentukan. Admin dapat mengaturnya melalui menu Update Skor.</p>
    </div>
<?php else: ?>

    <?php foreach ($groupedMatches as $date => $dayMatches): ?>
    <div class="glass-card mb-5 overflow-hidden animate-slide-up" style="border: 1px solid rgba(51, 65, 85, 0.5);">
        
        <!-- HEADER -->
        <div class="p-4 position-relative overflow-hidden" style="background: rgba(15, 23, 42, 0.8);">
            <!-- Dekorasi Garis Melengkung -->
            <div class="position-absolute opacity-25" style="top:0; left:0; right:0; bottom:0; pointer-events:none;">
                <svg viewBox="0 0 1000 300" preserveAspectRatio="none" class="w-100 h-100" style="color: var(--emerald-500);">
                    <path fill="currentColor" d="M0,50 Q250,150 500,50 T1000,50 L1000,300 L0,300 Z"></path>
                    <path fill="currentColor" d="M0,0 Q300,200 600,0 T1000,0 L1000,300 L0,300 Z" opacity="0.3"></path>
                </svg>
            </div>
            
            <div class="position-relative z-1 text-center d-flex flex-column align-items-center">
                <h2 class="h5 fw-bold text-light text-uppercase tracking-tight mb-0" style="letter-spacing: 2px;">
                    <?= htmlspecialchars($date) ?>
                </h2>
            </div>
        </div>

        <!-- LIST PERTANDINGAN -->
        <div style="background: rgba(30, 41, 59, 0.4);">
            <?php foreach ($dayMatches as $index => $match): ?>
                
                <div class="d-flex flex-column flex-md-row align-items-stretch border-bottom border-secondary" style="min-height: 80px;">
                    
                    <!-- Kategori (Kiri) -->
                    <div class="d-flex flex-column align-items-center justify-content-center p-3 border-end border-secondary" style="width: 100px; background: rgba(15, 23, 42, 0.4);">
                        <?php 
                            $kat = ($match['kategori_a'] === 'ganda') ? 'MD' : 'MS'; 
                        ?>
                        <span class="h4 fw-black text-light mb-0"><?= $kat ?></span>
                        <span class="text-slate small text-uppercase text-center lh-1 mt-1" style="font-size: 10px; font-weight: 600; letter-spacing: 1px;">
                            <?= str_replace('_', ' ', $match['babak']) ?>
                        </span>
                    </div>

                    <!-- Detail Pertandingan -->
                    <div class="flex-grow-1 d-flex flex-column">
                        <!-- Court & Time -->
                        <div class="d-flex justify-content-between align-items-center px-3 py-1 border-bottom border-secondary" style="background: rgba(15, 23, 42, 0.2);">
                            <span class="text-emerald small fw-bold text-uppercase" style="letter-spacing: 1px; font-size: 11px;">
                                <?= htmlspecialchars($match['lapangan'] ?: 'COURT TBD') ?>
                            </span>
                            <span class="text-slate small fw-bold text-uppercase" style="letter-spacing: 1px; font-size: 11px;">
                                START AT <?= date('H:i', strtotime($match['waktu_mulai'])) ?> WIB
                            </span>
                        </div>
                        
                        <div class="d-flex flex-column flex-md-row h-100">
                            <!-- Tim A -->
                            <div class="w-100 w-md-50 d-flex flex-column justify-content-center px-3 py-3 border-end border-secondary position-relative">
                                <span class="fw-bold text-light text-uppercase mb-1" style="font-size: 15px;">
                                    <?= htmlspecialchars($match['tim_a'] ?? 'TBD') ?>
                                </span>
                                <span class="text-slate text-uppercase fw-semibold" style="font-size: 10px; letter-spacing: 1px;">NetDrop</span>
                                <div class="position-absolute end-0 top-50 translate-middle-y fw-black fst-italic text-slate opacity-25 me-3" style="font-size: 24px; transform: skewX(-10deg);">VS</div>
                            </div>
                            
                            <!-- Tim B -->
                            <div class="w-100 w-md-50 d-flex flex-column justify-content-center px-3 py-3 text-start text-md-end">
                                <span class="fw-bold text-light text-uppercase mb-1" style="font-size: 15px;">
                                    <?= htmlspecialchars($match['tim_b'] ?? 'TBD') ?>
                                </span>
                                <span class="text-slate text-uppercase fw-semibold" style="font-size: 10px; letter-spacing: 1px;">NetDrop</span>
                            </div>
                        </div>
                    </div>

                    <!-- Nomor Pertandingan (Kanan) -->
                    <div class="d-flex flex-column align-items-center justify-content-center p-3 border-start border-secondary" style="width: 100px; background: rgba(15, 23, 42, 0.4);">
                        <span class="text-slate text-uppercase fw-bold" style="font-size: 10px; letter-spacing: 1px;">Match</span>
                        <span class="h4 fw-black text-emerald mt-1 mb-0"><?= $matchCounter++ ?></span>
                    </div>

                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endforeach; ?>

<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
